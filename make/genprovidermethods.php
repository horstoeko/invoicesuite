<?php

declare(strict_types=1);

use PhpParser\BuilderHelpers;
use PhpParser\ConstExprEvaluator;
use PhpParser\Node;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\NullableType;
use PhpParser\Node\Param;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\Expression;
use PhpParser\Node\Stmt\Function_;
use PhpParser\Node\Stmt\Namespace_;
use PhpParser\Node\Stmt\Return_;
use PhpParser\Node\Stmt\Use_;
use PhpParser\Node\Stmt\While_;
use PhpParser\Node\UnionType;
use PhpParser\NodeFinder;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor\NameResolver;
use PhpParser\Parser;
use PhpParser\ParserFactory;
use PhpParser\PhpVersion;
use PhpParser\PrettyPrinter\Standard;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\SingleCommandApplication;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Process\Process;

require __DIR__ . '/../vendor/autoload.php';

/**
 * Generate new abstract methods, public API methods and provider stubs.
 * Existing source code is preserved; new methods are inserted into the public method block.
 */
class ProviderMethodGenerator
{
    private const ABSTRACTS = 'src/documents/abstracts/';
    private const NAMESPACE = 'horstoeko\invoicesuite\documents\abstracts\\';

    private Parser $parser;
    private Standard $printer;

    public function __construct()
    {
        $this->parser = (new ParserFactory())->createForVersion(PhpVersion::fromString('8.2'));
        $this->printer = new Standard();
    }

    /**
     * @return array{changes: array<string, array{original: ?string, code: string, methods: string}>, dtoDefinitions: array<string, list<string>>}
     */
    public function generate(
        string $name,
        string $readerMode,
        string $parameterList,
        ?string $readerParameterList,
        string $description,
        ?string $builderAfter = null,
        ?string $readerAfter = null,
        array $dtoOptions = []
    ): array {
        if (1 !== preg_match('/^Document[A-Za-z0-9]+$/D', $name)) {
            throw new InvalidArgumentException('Use a method name without a prefix, e.g. DocumentPositionExample.');
        }

        if (!in_array($readerMode, ['get', 'iterator'], true)) {
            throw new InvalidArgumentException('The reader mode must be get or iterator.');
        }

        if (str_contains($description, '*/') || 1 === preg_match('/[\r\n]/', $description)) {
            throw new InvalidArgumentException('The description must be a single line of text.');
        }

        $classes = [];

        foreach (['Builder', 'Reader'] as $kind) {
            foreach ([self::ABSTRACTS . 'InvoiceSuiteAbstractDocumentBase' . $kind . '.php', self::ABSTRACTS . 'InvoiceSuiteAbstractDocumentFormat' . $kind . '.php', 'src/InvoiceSuiteDocument' . $kind . '.php'] as $file) {
                $class = $this->readClass($file);
                $classes[$class['name']] = $class;
            }
        }

        $files = (new Finder())->files()->in(__DIR__ . '/../src/documents/providers')->name(['*ProviderBuilder.php', '*ProviderReader.php'])->sortByName();

        foreach ($files as $file) {
            $class = $this->readClass('src/documents/providers/' . str_replace('\\', '/', $file->getRelativePathname()));
            $classes[$class['name']] = $class;
        }

        $builderBase = self::NAMESPACE . 'InvoiceSuiteAbstractDocumentBaseBuilder';
        $readerBase = self::NAMESPACE . 'InvoiceSuiteAbstractDocumentBaseReader';
        $builderParameters = $this->parseParameters($parameterList, $classes[$builderBase]['imports']);
        $readerParameters = null === $readerParameterList
            ? $this->createReaderParameters($builderParameters)
            : $this->parseParameters($readerParameterList, $classes[$readerBase]['imports']);

        foreach ($builderParameters as $parameter) {
            if ($parameter->byRef) {
                throw new InvalidArgumentException('Builder parameters must not be passed by reference.');
            }
        }

        foreach ($readerParameters as $parameter) {
            if ($parameter->byRef && !$this->allowsNull($parameter->type)) {
                throw new InvalidArgumentException('Reader output parameters must allow null.');
            }
        }

        $changes = [];

        foreach ($classes as $class) {
            $kind = $this->inheritsFrom($class, $classes, $builderBase) ? 'Builder' : ($this->inheritsFrom($class, $classes, $readerBase) ? 'Reader' : null);

            if (null === $kind) {
                continue;
            }

            $prefixes = 'Builder' === $kind ? ['set', 'add'] : ('iterator' === $readerMode ? ['first', 'next', 'get'] : ['get']);

            foreach ($prefixes as $prefix) {
                foreach ($class['node']->getMethods() as $method) {
                    if (0 === strcasecmp($prefix . $name, $method->name->toString())) {
                        throw new RuntimeException(sprintf('Method %s%s already exists in %s. No files have been changed.', $prefix, $name, $class['file']));
                    }
                }
            }

            $isBase = in_array($class['name'], [$builderBase, $readerBase], true);
            $isFacade = 'src/InvoiceSuiteDocument' . $kind . '.php' === $class['file'];

            if (!$isBase && !$isFacade && (!str_starts_with($class['file'], 'src/documents/providers/') || [] === $class['node']->getMethods())) {
                continue;
            }

            $methods = [];

            foreach ($prefixes as $prefix) {
                $parameters = match ($prefix) {
                    'set', 'add' => $builderParameters,
                    'get' => $readerParameters,
                    default => [],
                };
                $methods[] = $this->createMethod($prefix, $name, $description, $parameters, $class['imports'], $isBase, $isFacade, $kind);
            }

            $lineEnding = str_contains($class['code'], "\r\n") ? "\r\n" : "\n";
            $methods = str_replace("\n", $lineEnding, implode("\n\n", $methods));
            $publicMethods = array_filter($class['node']->getMethods(), static fn ($method): bool => $method->isPublic());
            $after = 'Builder' === $kind ? $builderAfter : $readerAfter;

            if (null !== $after) {
                $publicMethods = array_filter($publicMethods, static fn ($method): bool => 0 === strcasecmp($method->name->toString(), $after));

                if ([] === $publicMethods) {
                    throw new RuntimeException(sprintf('Public method %s not found in %s. No files have been changed.', $after, $class['file']));
                }
            }

            if ([] !== $publicMethods) {
                $position = end($publicMethods)->getEndFilePos() + 1;
                $insertion = $lineEnding . $lineEnding . $methods;
            } else {
                // A provider with only non-public methods receives its new public methods first.
                $firstMethod = $class['node']->getMethods()[0];
                $position = $firstMethod->getDocComment()?->getStartFilePos() ?? $firstMethod->getStartFilePos();
                $position = strrpos(substr($class['code'], 0, $position), "\n") + 1;
                $insertion = $methods . $lineEnding . $lineEnding;
            }

            $changes[$class['file']] = [
                'original' => $class['code'],
                'code' => substr_replace($class['code'], $insertion, $position, 0),
                'methods' => $methods,
            ];
        }

        if ([] !== $dtoOptions) {
            return (new ProviderDtoMethodGenerator($this->parser))->generate($changes, $name, $readerMode, $builderParameters, $readerParameters, $description, $dtoOptions);
        }

        return ['changes' => $changes, 'dtoDefinitions' => []];
    }

    /**
     * @return array{name: string, parent: ?string, file: string, code: string, node: Class_, imports: array<string, string>}
     */
    private function readClass(
        string $file
    ): array {
        $code = file_get_contents(__DIR__ . '/../' . $file);
        $nodes = $this->parser->parse($code);
        $nodes = (new NodeTraverser(new NameResolver()))->traverse($nodes);
        $imports = [];

        foreach ($nodes as $namespace) {
            if (!$namespace instanceof Namespace_) {
                continue;
            }

            foreach ($namespace->stmts as $statement) {
                if ($statement instanceof Use_ && Use_::TYPE_NORMAL === $statement->type) {
                    foreach ($statement->uses as $use) {
                        $imports[$use->getAlias()->toString()] = $use->name->toString();
                    }
                }

                if ($statement instanceof Class_) {
                    return [
                        'name' => $statement->namespacedName->toString(),
                        'parent' => $statement->extends?->toString(),
                        'file' => $file,
                        'code' => $code,
                        'node' => $statement,
                        'imports' => $imports,
                    ];
                }
            }
        }

        throw new RuntimeException('No class found in ' . $file);
    }

    private function inheritsFrom(
        array $class,
        array $classes,
        string $base
    ): bool {
        while (true) {
            if ($base === $class['name']) {
                return true;
            }

            if (!isset($classes[$class['parent']])) {
                return false;
            }

            $class = $classes[$class['parent']];
        }
    }

    /**
     * @param  array<string, string> $imports
     * @return Param[]
     */
    private function parseParameters(
        string $parameterList,
        array $imports
    ): array {
        $nodes = $this->parser->parse('<?php function generated(' . $parameterList . ') {}');

        if (1 !== count($nodes) || !$nodes[0] instanceof Function_ || 'generated' !== $nodes[0]->name->toString() || [] !== $nodes[0]->stmts) {
            throw new InvalidArgumentException('Invalid PHP parameter list.');
        }

        $names = [];
        $hasOptionalParameter = false;
        $evaluator = new ConstExprEvaluator();

        foreach ($nodes[0]->params as $parameter) {
            if (null === $parameter->type || $parameter->variadic || [] !== $parameter->attrGroups || 0 !== $parameter->flags || [] !== $parameter->hooks || !is_string($parameter->var->name)) {
                throw new InvalidArgumentException('Use ordinary typed parameters without attributes or variadics.');
            }

            if (in_array($parameter->var->name, $names, true)) {
                throw new InvalidArgumentException('Duplicate parameter $' . $parameter->var->name);
            }

            $names[] = $parameter->var->name;
            $parameter->type = $this->resolveType($parameter->type, $imports);

            if (null !== $parameter->default) {
                // Resolve only context-independent constant expressions, never execute PHP code.
                $default = $evaluator->evaluateSilently($parameter->default);

                if (null === $default && !$this->allowsNull($parameter->type)) {
                    throw new InvalidArgumentException('A null default requires an explicitly nullable type.');
                }

                $parameter->default = BuilderHelpers::normalizeValue($default);
                $hasOptionalParameter = true;
            } elseif ($hasOptionalParameter) {
                throw new InvalidArgumentException('Required parameters must precede optional parameters.');
            }
        }

        return $nodes[0]->params;
    }

    private function resolveType(
        Node $type,
        array $imports
    ): Node {
        if ($type instanceof NullableType) {
            return new NullableType($this->resolveType($type->type, $imports));
        }

        if ($type instanceof UnionType) {
            return new UnionType(array_map(fn ($item) => $this->resolveType($item, $imports), $type->types));
        }

        if ($type instanceof Name) {
            if (in_array(strtolower($type->toString()), ['self', 'parent', 'static'], true)) {
                throw new InvalidArgumentException('Use a concrete class name instead of self, parent or static.');
            }

            return $type instanceof FullyQualified ? $type : new FullyQualified($imports[$type->toString()] ?? $type->toString());
        }

        if (!$type instanceof Identifier || !in_array($type->toString(), ['string', 'int', 'float', 'bool', 'array', 'object', 'iterable', 'mixed', 'null', 'true', 'false'], true)) {
            throw new InvalidArgumentException('Unsupported parameter type.');
        }

        return $type;
    }

    private function allowsNull(
        Node $type
    ): bool {
        return $type instanceof NullableType
            || ($type instanceof Identifier && in_array($type->toString(), ['mixed', 'null'], true))
            || ($type instanceof UnionType && in_array('null', array_map(static fn ($item) => (string) $item, $type->types), true));
    }

    /**
     * @param  Param[] $parameters
     * @return Param[]
     */
    private function createReaderParameters(
        array $parameters
    ): array {
        return array_map(function (Param $parameter): Param {
            $parameter = clone $parameter;
            $parameter->byRef = true;
            $parameter->default = null;

            if (!$this->allowsNull($parameter->type)) {
                $parameter->type = $parameter->type instanceof UnionType
                    ? new UnionType([...$parameter->type->types, new Identifier('null')])
                    : new NullableType($parameter->type);
            }

            return $parameter;
        }, $parameters);
    }

    private function mapType(
        Node $type,
        array $imports
    ): Node {
        if ($type instanceof NullableType) {
            return new NullableType($this->mapType($type->type, $imports));
        }

        if ($type instanceof UnionType) {
            return new UnionType(array_map(fn ($item) => $this->mapType($item, $imports), $type->types));
        }

        if ($type instanceof FullyQualified) {
            $alias = array_search($type->toString(), $imports, true);

            return false === $alias ? $type : new Name($alias);
        }

        return $type;
    }

    /**
     * @param Param[]              $parameters
     * @param array<string,string> $imports
     */
    private function createMethod(
        string $prefix,
        string $name,
        string $description,
        array $parameters,
        array $imports,
        bool $isBase,
        bool $isFacade,
        string $kind
    ): string {
        $methodName = $prefix . $name;
        $iterator = in_array($prefix, ['first', 'next'], true);
        $returnType = $iterator ? 'bool' : 'static';
        $summary = match ($prefix) {
            'first' => 'Go to the first ' . $description,
            'next' => 'Go to the next ' . $description,
            default => ucfirst($prefix) . ' ' . $description,
        };
        $lines = ['    /**', '     * ' . $summary, '     *'];
        $arguments = [];
        $declarations = [];
        $docs = [];
        $outputs = [];

        foreach ($parameters as $parameter) {
            $parameter = clone $parameter;
            $parameter->type = $this->mapType($parameter->type, $imports);
            $argument = '$' . $parameter->var->name;
            $arguments[] = $argument;
            $declarations[] = $this->printer->prettyPrint([$parameter]);
            $type = $this->printer->prettyPrint([$parameter->type]);
            $type = str_starts_with($type, '?') ? 'null|' . substr($type, 1) : $type;
            $type = preg_replace('/(?<![\\\\\w])(?:array|iterable)(?![\\\\\w])/', '$0<mixed>', $type);
            $docs[$argument] = $type;

            if ($parameter->byRef) {
                $outputs[$argument] = $type;
            }
        }

        foreach ($docs as $argument => $type) {
            $lines[] = sprintf('     * @param  %-*s %s', max(array_map(strlen(...), $docs)), $type, $argument);
        }

        $lines[] = '     * @return ' . $returnType;

        if ([] !== $outputs) {
            $lines[] = '     *';

            foreach ($outputs as $argument => $type) {
                $lines[] = sprintf('     * @param-out %-*s %s', max(array_map(strlen(...), $outputs)), $type, $argument);
            }
        }

        $lines[] = '     */';
        $signature = '    ' . ($isBase ? 'abstract ' : '') . 'public function ' . $methodName . '(';
        $signature .= [] === $declarations ? '' : "\n        " . implode(",\n        ", $declarations) . "\n    ";
        $signature .= '): ' . $returnType;

        if ($isBase) {
            return implode("\n", [...$lines, $signature . ';']);
        }

        if ([] === $declarations) {
            $lines[] = $signature;
            $lines[] = '    {';
        } else {
            $lines[] = $signature . ' {';
        }

        if ($isFacade) {
            $call = '$this->getCurrentDocumentFormatProvider()->get' . $kind . '()->' . $methodName . '(' . implode(', ', $arguments) . ');';
            $lines[] = '        ' . ($iterator ? 'return ' : '') . $call;
        } elseif ($iterator) {
            $lines[] = '        return false;';
        } else {
            $lines[] = '        $this->traceMethodEnter(__METHOD__);';
            $lines[] = '';

            foreach ($outputs as $argument => $type) {
                $lines[] = '        ' . $argument . ' = null;';
            }

            if ([] !== $outputs) {
                $lines[] = '';
            }

            $lines[] = '        $this->traceMethodExit(__METHOD__);';
        }

        if (!$iterator) {
            $lines[] = '';
            $lines[] = '        return $this;';
        }

        $lines[] = '    }';

        return implode("\n", $lines);
    }
}

/**
 * Generate DTO classes and conversion blocks, and print suggestions for the DTO definitions.
 */
class ProviderDtoMethodGenerator
{
    private const DTO_NAMESPACE = 'horstoeko\invoicesuite\documents\dto\\';
    private const DTO_TESTS = 'tests/testcases/documentdto/';

    private NodeFinder $finder;
    private Standard $printer;

    public function __construct(private readonly Parser $parser)
    {
        $this->finder = new NodeFinder();
        $this->printer = new Standard();
    }

    public function generate(array $changes, string $name, string $readerMode, array $builderParameters, array $readerParameters, string $description, array $options): array
    {
        if (!$options['builderAfter'] || !$options['readerAfter']) {
            throw new InvalidArgumentException('DTO generation requires --dto-builder-after and --dto-reader-after.');
        }

        $positionLevel = 'position' === $options['scope'];
        $documentClass = $positionLevel ? 'InvoiceSuiteDocumentPositionDTO' : 'InvoiceSuiteDocumentHeaderDTO';
        $definitions = $this->readDefinitions();
        $originalDefinitions = $definitions;
        $newDefinition = null;
        $fields = [];
        $mapping = [];

        if (null !== $options['mapping']) {
            $mappingCode = file_get_contents($options['mapping']);

            if (false === $mappingCode) {
                throw new RuntimeException('Cannot read DTO mapping file: ' . $options['mapping']);
            }
            $mapping = json_decode($mappingCode, true, flags: JSON_THROW_ON_ERROR);

            if (!is_array($mapping) || array_diff(array_keys($mapping), ['properties', 'builder', 'reader']) || !is_array($mapping['properties'] ?? null) || !array_is_list($mapping['properties']) || !$this->isMappingBlock($mapping['builder'] ?? null) || !$this->isMappingBlock($mapping['reader'] ?? null)) {
                throw new InvalidArgumentException('A DTO mapping must contain properties (list), builder (PHP statements) and reader (PHP statements).');
            }
            $properties = $mapping['properties'];
        } else {
            $fields = $this->automaticFields($builderParameters, $readerParameters, $definitions, $description);
            $type = $fields[0]['definition']['type'];
            $sample = $fields[0]['sample'];

            if (count($fields) > 1) {
                $className = 'InvoiceSuite' . $options['name'] . 'DTO';
                $type = self::DTO_NAMESPACE . $className;
                $newDefinition = [
                    'todir' => __DIR__ . '/../src/documents/dto',
                    'ns' => rtrim(self::DTO_NAMESPACE, '\\'),
                    'class' => $className,
                    'purpose' => $description,
                    'properties' => [],
                ];
                foreach ($fields as $field) {
                    $newDefinition['properties'][$field['name']] = $field['definition'];
                }
                foreach ($definitions as $existing) {
                    if ($existing['ns'] . '\\' . $existing['class'] === $type) {
                        if (!$this->matchingFields($existing, $newDefinition)) {
                            throw new InvalidArgumentException('An incompatible DTO already exists: ' . $type . '. Use an explicit mapping.');
                        }
                        $newDefinition = null;
                        break;
                    }
                }

                if (null !== $newDefinition) {
                    if (file_exists(__DIR__ . '/../src/documents/dto/' . $className . '.php') || file_exists(__DIR__ . '/../' . self::DTO_TESTS . $className . 'Test.php')) {
                        throw new RuntimeException('DTO class or test already exists outside the generator definitions: ' . $className);
                    }
                    $definitions[] = $newDefinition;
                }
                $sample = 'new \\' . $type . '(' . implode(', ', array_column($fields, 'sample')) . ')';
            }

            $isArray = 'iterator' === $readerMode;
            $properties = [[
                'class' => $documentClass,
                'property' => lcfirst($options['name']),
                'type' => $type,
                'caption' => $description,
                'isarray' => $isArray,
                'autoplural' => $isArray,
                'sample' => $isArray ? '[' . $sample . ']' : $sample,
            ]];
        }

        $suggestions = [];
        $changedClasses = [];
        $newProperties = [];

        foreach ($properties as $property) {
            if (!is_array($property) || !is_string($property['class'] ?? null) || !is_string($property['property'] ?? null)) {
                throw new InvalidArgumentException('Each DTO property requires class and property names.');
            }

            $matches = array_filter($definitions, static fn (array $def): bool => in_array($property['class'], [$def['class'], $def['ns'] . '\\' . $def['class']], true));

            if (1 !== count($matches)) {
                throw new InvalidArgumentException('Unknown or ambiguous DTO class: ' . $property['class']);
            }

            $index = key($matches);
            $class = $definitions[$index]['ns'] . '\\' . $definitions[$index]['class'];

            if ($definitions[$index]['disabled'] ?? false) {
                throw new InvalidArgumentException('Cannot extend a disabled DTO: ' . $class);
            }

            // Appending a base property would move child-specific constructor parameters.
            foreach ($definitions as $other) {
                if (($other['extends'] ?? null) === $class) {
                    throw new InvalidArgumentException('DTO has derived definitions; extending its constructor requires a manual compatibility review: ' . $class);
                }
            }

            $propertyName = $property['property'];
            $definition = $this->propertyDefinition($property, $description, $definitions);

            if (isset($definitions[$index]['properties'][$propertyName])) {
                throw new InvalidArgumentException('DTO property already exists: ' . $class . '::$' . $propertyName);
            }

            $sample = $property['sample'] ?? $this->sample($definition);
            $this->validateSample($sample);
            $definitions[$index]['properties'][$propertyName] = $definition;
            $suggestions['Append to properties of ' . $class][] = $this->renderProperty($propertyName, $definition);
            $changedClasses[$class] = $index;
            $newProperties[$class][] = ['name' => $propertyName, 'definition' => $definition, 'sample' => $sample];
        }

        if (null !== $newDefinition) {
            $code = "    [\n        'todir' => __DIR__ . '/../src/documents/dto',\n";
            foreach (['ns', 'class', 'purpose'] as $key) {
                $code .= '        ' . var_export($key, true) . ' => ' . var_export($newDefinition[$key], true) . ",\n";
            }
            $code .= "        'properties' => [\n";
            foreach ($newDefinition['properties'] as $propertyName => $definition) {
                $code .= $this->renderProperty($propertyName, $definition);
            }
            $suggestions['Append to $definitions'][] = $code . "        ],\n    ],\n";
            $changedClasses[$newDefinition['ns'] . '\\' . $newDefinition['class']] = count($definitions) - 1;
        }

        $propertiesByClass = [];

        if ([] !== $changedClasses) {
            $generated = $this->renderDtoFiles($originalDefinitions, $definitions, array_keys($changedClasses));

            foreach ($changedClasses as $class => $index) {
                $definition = $definitions[$index];
                $fileName = $definition['class'] . '.php';
                $root = realpath(__DIR__ . '/..');
                $directory = realpath($definition['todir']);

                if (false === $directory || !str_starts_with(str_replace('\\', '/', $directory), str_replace('\\', '/', $root) . '/src/')) {
                    throw new RuntimeException('DTO output directory must be under src: ' . $class);
                }

                $file = str_replace('\\', '/', substr($directory, strlen($root) + 1)) . '/' . $fileName;
                $after = $generated['after/' . $fileName];

                if (null !== $newDefinition && $definition['class'] === $newDefinition['class']) {
                    $changes[$file] = ['original' => null, 'code' => $after, 'methods' => $after];
                    $this->addNewDtoTests($changes, $definition['class'], $fields, $class);

                    continue;
                }

                $original = file_get_contents(__DIR__ . '/../' . $file);
                $before = $generated['before/' . $fileName];

                if (false === $original || str_replace("\r\n", "\n", $original) !== $before) {
                    throw new RuntimeException('Existing DTO differs from its regenerated definitions: ' . $file . '. Review or synchronize gendto.php before continuing.');
                }

                $propertiesByClass[$class] = $this->checkDtoChanges($before, $after, $newProperties[$class], $definition['extends'] ?? null);
                $changes[$file] = ['original' => $original, 'code' => $after, 'methods' => $this->dtoPreview($before, $after, $propertiesByClass[$class])];
                $this->extendTests($changes, $definition['class'], $propertiesByClass[$class]);
            }
        }

        if (null === $options['mapping']) {
            [$mapping['builder'], $mapping['reader']] = $this->automaticMapping($name, $positionLevel, $propertiesByClass[self::DTO_NAMESPACE . $documentClass][0], $fields);
        }

        $counts = ['Builder' => 0, 'Reader' => 0];

        foreach ($changes as $file => $change) {
            if (!str_starts_with($file, 'src/documents/providers/') || (!str_ends_with($file, 'ProviderBuilder.php') && !str_ends_with($file, 'ProviderReader.php'))) {
                continue;
            }

            $kind = str_ends_with($file, 'ProviderBuilder.php') ? 'Builder' : 'Reader';
            $block = $this->mappingBlock($mapping[strtolower($kind)], $file);
            $this->validateMapping('Builder' === $kind ? $block : null, 'Reader' === $kind ? $block : null, $name, $readerMode);
            $anchor = $options[strtolower($kind) . 'After'];
            $changes[$file]['code'] = $this->insertMapping($change['code'], $kind, $positionLevel, $anchor, $block, $file);
            $changes[$file]['methods'] .= "\n\n" . ('Builder' === $kind ? 'createFromDTO' : 'convertToDTO') . ' (after ' . $anchor . "):\n" . $block;
            ++$counts[$kind];
        }

        if (0 === $counts['Builder'] || 0 === $counts['Reader']) {
            throw new RuntimeException('No builder or reader implementations found for DTO mapping.');
        }

        // Format only the proposed provider changes and DTO tests on temporary files.
        $sources = [];
        foreach ($changes as $file => $change) {
            if (str_starts_with($file, 'src/documents/providers/') || str_starts_with($file, self::DTO_TESTS)) {
                $sources[$file] = $change['code'];
            }
        }

        foreach ($this->formatFiles($sources) as $file => $code) {
            $changes[$file]['code'] = $code;
        }

        return ['changes' => $changes, 'dtoDefinitions' => $suggestions];
    }

    private function readDefinitions(): array
    {
        $code = file_get_contents(__DIR__ . '/gendto.php');

        if (false === $code) {
            throw new RuntimeException('Cannot read make/gendto.php.');
        }

        // Read the literal definition array without including or executing gendto.php.
        $assignments = array_filter($this->parser->parse($code), static fn (Node $node): bool => $node instanceof Expression && $node->expr instanceof Assign && $node->expr->var instanceof Variable && 'definitions' === $node->expr->var->name && $node->expr->expr instanceof Array_);

        if (1 !== count($assignments)) {
            throw new RuntimeException('Cannot identify the DTO definition array in make/gendto.php.');
        }

        $evaluator = new ConstExprEvaluator(static function (Node\Expr $expression): string {
            if ($expression instanceof Node\Scalar\MagicConst\Dir) {
                return __DIR__;
            }

            throw new RuntimeException('Unsupported expression in the DTO definitions: ' . $expression->getType());
        });

        return $evaluator->evaluateSilently(reset($assignments)->expr->expr);
    }

    private function renderDtoFiles(array $before, array $after, array $classNames): array
    {
        $code = file_get_contents(__DIR__ . '/gendto.php');

        if (false === $code) {
            throw new RuntimeException('Cannot read make/gendto.php.');
        }

        // Reuse only the renderer declarations. The original CLI entry point is never run.
        $declarations = array_filter($this->parser->parse($code), static fn (Node $node): bool => $node instanceof Use_ || $node instanceof Class_ && 'MyPsrPrinter' === $node->name?->toString() || $node instanceof Function_ && 'gendto' === $node->name->toString());

        if (1 !== count(array_filter($declarations, static fn (Node $node): bool => $node instanceof Class_)) || 1 !== count(array_filter($declarations, static fn (Node $node): bool => $node instanceof Function_))) {
            throw new RuntimeException('Cannot identify the DTO renderer declarations.');
        }

        $directory = sys_get_temp_dir() . '/invoicesuite-dto-render-' . bin2hex(random_bytes(8));

        if (!mkdir($directory, 0700)) {
            throw new RuntimeException('Cannot create temporary DTO generation directory.');
        }

        $files = [];

        try {
            // PHP basename handles namespace separators differently on Windows and Unix.
            // Normalize them only within the isolated renderer, not in make/gendto.php.
            $runner = "<?php\nnamespace InvoiceSuiteProviderDtoRendering;\n";
            $runner .= 'require ' . var_export(__DIR__ . '/../vendor/autoload.php', true) . ";\n";
            $runner .= $this->printer->prettyPrint($declarations) . "\n";
            $runner .= <<<'PHP'

function basename(string $path): string
{
    return \basename(str_replace('\\', '/', $path));
}

PHP;

            foreach (['before' => $before, 'after' => $after] as $stage => $definitions) {
                $target = $directory . '/' . $stage;

                if (!mkdir($target, 0700)) {
                    throw new RuntimeException('Cannot create temporary DTO output directory.');
                }

                foreach ($definitions as &$definition) {
                    $definition['todir'] = $target;

                    if (!in_array($definition['ns'] . '\\' . $definition['class'], $classNames, true)) {
                        $definition['disabled'] = true;
                    }
                }
                unset($definition);
                $runner .= "\ngendto(" . var_export($definitions, true) . ");\n";
            }
            $path = $directory . '/render.php';

            if (strlen($runner) !== file_put_contents($path, $runner)) {
                throw new RuntimeException('Cannot write temporary DTO renderer.');
            }

            $process = new Process([PHP_BINARY, $path], __DIR__ . '/..');
            $process->setTimeout(180);
            $process->mustRun();

            foreach (['before' => $before, 'after' => $after] as $stage => $definitions) {
                foreach ($definitions as $definition) {
                    if (!in_array($definition['ns'] . '\\' . $definition['class'], $classNames, true)) {
                        continue;
                    }
                    $file = $stage . '/' . $definition['class'] . '.php';
                    $rendered = file_get_contents($directory . '/' . $file);

                    if (false === $rendered) {
                        throw new RuntimeException('DTO renderer did not generate ' . $file);
                    }
                    $files[$file] = $rendered;
                }
            }
        } finally {
            $this->removeTemporaryDirectory($directory);
        }

        return $this->formatFiles($files);
    }

    private function renderProperty(string $name, array $definition): string
    {
        $code = '            ' . var_export($name, true) . " => [\n";
        foreach ($definition as $key => $value) {
            $code .= '                ' . var_export($key, true) . ' => ' . var_export($value, true) . ",\n";
        }

        return $code . "            ],\n";
    }

    private function read(string $file): string
    {
        $code = file_get_contents(__DIR__ . '/../' . $file);

        if (false === $code) {
            throw new RuntimeException('Cannot read ' . $file);
        }

        return $code;
    }

    private function addChange(array &$changes, string $file, string $code, string $preview): void
    {
        $changes[$file] = ['original' => $changes[$file]['original'] ?? $this->read($file), 'code' => $code, 'methods' => $preview];
    }

    private function sample(array $definition): string
    {
        $sample = match ($definition['type']) {
            'string' => "'Example Value'",
            'int' => '42',
            'float' => '12.5',
            'bool' => 'true',
            'DateTimeInterface' => "new \\DateTime('2026-01-02T09:15:00.123456+01:00')",
            default => throw new InvalidArgumentException('Specify a populated PHP sample expression for an object property.'),
        };

        return $definition['isarray'] ? '[' . $sample . ']' : $sample;
    }

    private function validateSample(mixed $sample): void
    {
        if (!is_string($sample) || '' === trim($sample)) {
            throw new InvalidArgumentException('A populated PHP sample expression is required.');
        }
        $nodes = $this->parser->parse('<?php ' . $sample . ';');

        if (1 !== count($nodes) || !$nodes[0] instanceof Expression || $this->finder->findFirstInstanceOf($nodes, Variable::class) || $nodes[0]->expr instanceof Assign) {
            throw new InvalidArgumentException('Use a self-contained PHP sample expression without variables.');
        }

        if (in_array(strtolower(trim($sample)), ['null', '[]', "''", '""'], true)) {
            throw new InvalidArgumentException('The DTO sample must contain a non-default value.');
        }
    }

    private function propertyDefinition(array $property, string $description, array $definitions): array
    {
        $allowed = ['class', 'property', 'type', 'caption', 'isarray', 'isobject', 'isnullable', 'autoplural', 'autopluralappendix', 'gettername', 'settername', 'addername', 'firstername', 'nextername', 'prevername', 'lastername', 'loopername', 'sample'];

        if (array_diff(array_keys($property), $allowed) || !preg_match('/^[a-z][A-Za-z0-9]*$/D', $property['property'])) {
            throw new InvalidArgumentException('Invalid DTO property definition: ' . $property['property']);
        }

        $type = $property['type'] ?? null;

        if (!is_string($type)) {
            throw new InvalidArgumentException('A DTO property type is required.');
        }

        $type = ltrim($type, '\\');

        if (!in_array($type, ['string', 'int', 'float', 'bool', 'DateTimeInterface'], true)) {
            $matches = array_values(array_filter($definitions, static fn (array $def): bool => $type === $def['class'] || $def['ns'] . '\\' . $def['class'] === $type));

            if (1 === count($matches)) {
                $type = $matches[0]['ns'] . '\\' . $matches[0]['class'];
            } elseif (!str_contains($type, '\\') || !class_exists($type) && !interface_exists($type)) {
                throw new InvalidArgumentException('Use a supported scalar, DateTimeInterface or an existing fully qualified DTO/object type: ' . $type);
            }
        }

        $caption = $property['caption'] ?? $description;

        if (!is_string($caption) || '' === trim($caption) || preg_match('/[\r\n]|\*\//', $caption)) {
            throw new InvalidArgumentException('A DTO caption must be single-line text.');
        }

        $result = ['type' => $type, 'caption' => $caption, 'isarray' => $property['isarray'] ?? false, 'isobject' => !in_array($type, ['string', 'int', 'float', 'bool'], true)];
        foreach (array_diff($allowed, ['class', 'property', 'type', 'caption', 'isarray', 'isobject', 'sample']) as $key) {
            if (array_key_exists($key, $property)) {
                $result[$key] = $property[$key];
            }
        }
        foreach (['isarray', 'isobject', 'isnullable', 'autoplural'] as $key) {
            if (array_key_exists($key, $result) && !is_bool($result[$key])) {
                throw new InvalidArgumentException($key . ' must be a boolean.');
            }
        }

        if (isset($property['isobject']) && $property['isobject'] !== $result['isobject']) {
            throw new InvalidArgumentException('isobject does not match the property type.');
        }
        foreach (['autopluralappendix', 'gettername', 'settername', 'addername', 'firstername', 'nextername', 'prevername', 'lastername', 'loopername'] as $key) {
            if (isset($result[$key]) && (!is_string($result[$key]) || !preg_match('/^[A-Za-z][A-Za-z0-9]*$/D', $result[$key]))) {
                throw new InvalidArgumentException('Invalid DTO naming option: ' . $key);
            }
        }

        return $result;
    }

    private function classNode(string $code): Class_
    {
        $node = $this->finder->findFirstInstanceOf($this->parser->parse($code), Class_::class);

        if (!$node instanceof Class_) {
            throw new RuntimeException('Class not found.');
        }

        return $node;
    }

    private function checkDtoChanges(string $before, string $after, array $properties, ?string $parent): array
    {
        $old = $this->classNode($before);
        $new = $this->classNode($after);
        $constructor = $old->getMethod('__construct');

        if (null === $constructor && null !== $parent) {
            $parentFile = 'src/' . str_replace('\\', '/', substr($parent, strlen('horstoeko\invoicesuite\\'))) . '.php';
            $constructor = $this->classNode(file_get_contents(__DIR__ . '/../' . $parentFile))->getMethod('__construct');
        }

        if (null === $constructor) {
            throw new RuntimeException('Cannot verify the original DTO constructor.');
        }
        $oldParameters = $constructor->params;
        $newParameters = $new->getMethod('__construct')->params;
        foreach ($oldParameters as $index => $parameter) {
            if (!isset($newParameters[$index]) || $this->printer->prettyPrint([$parameter]) !== $this->printer->prettyPrint([$newParameters[$index]])) {
                throw new RuntimeException('DTO constructor compatibility check failed.');
            }
        }

        if (count($newParameters) !== count($oldParameters) + count($properties)) {
            throw new RuntimeException('Unexpected DTO constructor parameters.');
        }

        foreach ($old->getMethods() as $oldMethod) {
            $methodName = $oldMethod->name->toString();

            if ('__construct' !== $methodName && (!$new->getMethod($methodName) || $this->printer->prettyPrint([$oldMethod]) !== $this->printer->prettyPrint([$new->getMethod($methodName)]))) {
                throw new RuntimeException('Existing DTO method would change: ' . $methodName);
            }
        }
        foreach ($old->getProperties() as $oldProperty) {
            foreach ($oldProperty->props as $propertyNode) {
                $newProperty = $new->getProperty($propertyNode->name->toString());

                if (!$newProperty || $this->printer->prettyPrint([$oldProperty]) !== $this->printer->prettyPrint([$newProperty])) {
                    throw new RuntimeException('Existing DTO property would change: ' . $propertyNode->name->toString());
                }
            }
        }
        $parentClass = null === $parent ? null : new ReflectionClass($parent);

        if (null !== $parentClass) {
            foreach ($new->getMethods() as $method) {
                $methodName = $method->name->toString();

                if (!in_array($methodName, ['__construct', 'jsonSerialize'], true) && !$old->getMethod($methodName) && $parentClass->hasMethod($methodName)) {
                    throw new RuntimeException('Inherited DTO method name collision: ' . $methodName);
                }
            }
        }

        foreach ($properties as $index => &$property) {
            $actual = $newParameters[count($oldParameters) + $index]->var->name;
            $prop = $new->getProperty($actual);

            if (!$prop || $old->getProperty($actual) || $parentClass?->hasProperty($actual)) {
                throw new RuntimeException('DTO property name collision: ' . $actual);
            }
            $attribute = $this->finder->findFirst($prop->attrGroups, static fn (Node $node): bool => $node instanceof Node\Attribute && str_ends_with($node->name->toString(), 'Accessor'));

            if (null === $attribute) {
                throw new RuntimeException('Generated DTO accessor metadata missing.');
            }
            $property['actual'] = $actual;
            foreach ($attribute->args as $arg) {
                $property[$arg->name->toString()] = $arg->value->value;
            }

            if ($old->getMethod($property['getter']) || $old->getMethod($property['setter'])) {
                throw new RuntimeException('DTO method name collision: ' . $actual);
            }
        }
        unset($property);

        return $properties;
    }

    private function dtoPreview(string $before, string $after, array $properties): string
    {
        $old = $this->classNode($before);
        $new = $this->classNode($after);
        $nodes = [$new->getMethod('__construct')];
        foreach ($properties as $property) {
            $nodes[] = $new->getProperty($property['actual']);
        }
        foreach ($new->getMethods() as $method) {
            if (!$old->getMethod($method->name->toString())) {
                $nodes[] = $method;
            }
        }

        return implode("\n\n", array_map(fn (Node $node): string => $this->printer->prettyPrint([$node]), $nodes));
    }

    private function automaticFields(array $builderParams, array $readerParams, array $definitions, string $description): array
    {
        if ([] === $builderParams || count($builderParams) !== count($readerParams)) {
            throw new InvalidArgumentException('Automatic DTO mapping requires matching builder and reader parameters. Use --dto-mapping for other structures.');
        }
        $fields = [];
        foreach ($builderParams as $index => $parameter) {
            $reader = $readerParams[$index];

            if (!$parameter->type instanceof NullableType || !$reader->byRef || !$reader->type instanceof NullableType || $parameter->type->type->toString() !== $reader->type->type->toString()) {
                throw new InvalidArgumentException('Automatic DTO mapping requires matching nullable builder parameters and reader output parameters. Use --dto-mapping for other structures.');
            }
            $field = lcfirst(preg_replace('/^new(?=[A-Z])/', '', $parameter->var->name));

            if (!preg_match('/^[a-z][A-Za-z0-9]*$/D', $field) || isset($fields[$field])) {
                throw new InvalidArgumentException('Cannot derive a unique DTO property from $' . $parameter->var->name);
            }
            $caption = 1 === count($builderParams) ? $description : strtolower(preg_replace(['/([A-Z]+)([A-Z][a-z])/', '/([a-z0-9])([A-Z])/'], '$1 $2', $field));
            $definition = $this->propertyDefinition(['class' => '', 'property' => $field, 'type' => $parameter->type->type->toString(), 'caption' => $caption], $description, $definitions);
            $sample = $this->automaticSample($definition, $definitions);
            $fields[$field] = ['name' => $field, 'definition' => $definition, 'sample' => $sample];
        }

        return array_values($fields);
    }

    private function automaticSample(array $definition, array $definitions): string
    {
        $type = $definition['type'];

        if (!$definition['isobject'] || 'DateTimeInterface' === $type) {
            return $this->sample($definition);
        }
        foreach ($definitions as $existing) {
            if ($existing['ns'] . '\\' . $existing['class'] !== $type) {
                continue;
            }
            foreach ($existing['properties'] as $name => $prop) {
                if (!($prop['isarray'] ?? false) && in_array($prop['type'], ['string', 'int', 'float', 'bool', 'DateTimeInterface'], true)) {
                    $sample = $this->sample(['type' => $prop['type'], 'isarray' => false]);

                    return 'new \\' . $type . '(' . $name . ': ' . $sample . ')';
                }
            }
        }

        throw new InvalidArgumentException('Cannot derive a populated sample for ' . $type . '. Use --dto-mapping.');
    }

    private function matchingFields(array $existing, array $new): bool
    {
        if (($existing['disabled'] ?? false) || isset($existing['extends']) || array_keys($existing['properties']) !== array_keys($new['properties'])) {
            return false;
        }
        foreach ($new['properties'] as $name => $property) {
            $prior = $existing['properties'][$name];

            if ($prior['type'] !== $property['type'] || ($prior['isarray'] ?? false) || ($prior['gettername'] ?? $name) !== $name || ($prior['settername'] ?? $name) !== $name) {
                return false;
            }
        }

        return true;
    }

    private function automaticMapping(string $name, bool $position, array $property, array $fields): array
    {
        $definition = $property['definition'];
        $type = $definition['type'];
        $isArray = $definition['isarray'];
        $compound = count($fields) > 1;
        $builderDto = $position ? '$item' : '$newDocumentDTO';
        $readerDto = $position ? '$newDocumentPositionDTO' : '$newDocumentDTO';
        $suffix = ucfirst($property['name']);
        $getter = $builderDto . '->' . $property['getter'] . '()';
        $item = $position ? '$item' . $suffix : '$' . $property['name'];
        $values = [];
        $arguments = [];
        foreach ($fields as $field) {
            $values[] = '$new' . ($compound ? $this->combineNames($name, ucfirst($field['name'])) : $name);

            if ($compound) {
                $arguments[] = ($isArray ? $item . '->' : $getter . '?->') . 'get' . ucfirst($field['name']) . '()';
            } else {
                $arguments[] = $isArray ? $item : $getter;
            }
        }

        if (count($values) !== count(array_unique($values))) {
            throw new InvalidArgumentException('Cannot derive unique reader variable names. Use --dto-mapping.');
        }
        $readerCall = $this->formatCall('$this->get' . $name, $values) . ';';
        $value = $compound ? $this->formatCall('new \\' . $type, $values) : $values[0];

        if (!$isArray) {
            $assignment = $this->formatCall($readerDto . '->' . $property['setter'], [$value]) . ';';
            $builderCall = $this->formatCall('$this->set' . $name, $arguments) . ';';

            return [$builderCall, $readerCall . "\n" . $assignment];
        }
        $callbackType = $definition['isobject'] ? '\\' . $type : $type;
        $builderCall = $builderDto . '->forEach' . $suffix . '(fn (' . $callbackType . ' ' . $item . '): static => ' . $this->formatCall('$this->add' . $name, $arguments) . ');';
        $readerAdd = $this->formatCall($readerDto . '->add' . $suffix, [$value]) . ';';

        return [
            $builderCall,
            'while ($this->next' . $name . "()) {\n" . $this->indent($readerCall . "\n\n" . $readerAdd) . "\n}",
        ];
    }

    private function combineNames(string $name, string $field): string
    {
        preg_match_all('/[A-Z]+(?=[A-Z][a-z]|$)|[A-Z][a-z0-9]*/', $field, $parts);
        $prefix = '';
        $overlap = '';
        foreach ($parts[0] as $part) {
            $prefix .= $part;

            if (str_ends_with($name, $prefix)) {
                $overlap = $prefix;
            }
        }

        return $name . substr($field, strlen($overlap));
    }

    private function indent(string $code): string
    {
        return implode("\n", array_map(static fn (string $line): string => '' === $line ? '' : '    ' . $line, explode("\n", $code)));
    }

    private function formatCall(string $call, array $arguments): string
    {
        if (1 === count($arguments) && !str_contains($arguments[0], "\n")) {
            return $call . '(' . $arguments[0] . ')';
        }

        return $call . "(\n" . $this->indent(implode(",\n", $arguments)) . "\n)";
    }

    private function calls(array|Node $nodes, string $name, bool $onlyThis = false): array
    {
        return $this->finder->find($nodes, static fn (Node $node): bool => ($node instanceof MethodCall || $node instanceof NullsafeMethodCall) && $node->name instanceof Identifier && 0 === strcasecmp($node->name->toString(), $name) && (!$onlyThis || $node->var instanceof Variable && 'this' === $node->var->name));
    }

    private function isMappingBlock(mixed $value): bool
    {
        if (is_string($value)) {
            return '' !== trim($value);
        }

        if (!is_array($value) || [] === $value) {
            return false;
        }
        foreach ($value as $class => $block) {
            if (!is_string($class) || !is_string($block) || '' === trim($block)) {
                return false;
            }
        }

        return true;
    }

    private function mappingBlock(array|string $mapping, string $file): string
    {
        if (is_string($mapping)) {
            return $mapping;
        }
        $class = basename($file, '.php');

        if (!isset($mapping[$class]) && !isset($mapping['default'])) {
            throw new InvalidArgumentException('No DTO mapping specified for ' . $class);
        }

        return $mapping[$class] ?? $mapping['default'];
    }

    private function validateMapping(?string $builder, ?string $reader, string $name, string $readerMode): void
    {
        $builderNodes = null === $builder ? [] : $this->parser->parse('<?php ' . $builder);
        $readerNodes = null === $reader ? [] : $this->parser->parse('<?php ' . $reader);

        if ((null !== $builder && !$this->calls($builderNodes, 'set' . $name, true) && !$this->calls($builderNodes, 'add' . $name, true)) || (null !== $reader && !$this->calls($readerNodes, 'get' . $name, true))) {
            throw new InvalidArgumentException('DTO mappings must call the generated builder and reader methods on $this.');
        }

        if (null !== $reader && 'iterator' === $readerMode && !$this->calls($readerNodes, 'next' . $name, true) && !$this->calls($readerNodes, 'first' . $name, true)) {
            throw new InvalidArgumentException('Iterator mappings must advance the reader before calling its getter.');
        }
        foreach ([$builderNodes, $readerNodes] as $nodes) {
            foreach ($nodes as $node) {
                if ($node instanceof Return_ || $node instanceof Stmt\Break_ || $node instanceof Stmt\Continue_ || $node instanceof Stmt\ClassLike || $node instanceof Function_ || $node instanceof Namespace_ || $node instanceof Use_) {
                    throw new InvalidArgumentException('DTO blocks must be ordinary statements within the conversion method.');
                }
            }
        }
    }

    private function insertMapping(string $code, string $kind, bool $position, string $anchor, string $block, string $file): string
    {
        $builder = 'Builder' === $kind;
        $method = $this->classNode($code)->getMethod($builder ? 'createFromDTO' : 'convertToDTO');

        if (!$method || null === $method->stmts) {
            throw new RuntimeException('Missing DTO conversion method in ' . $file);
        }
        $positionScopes = [];
        $headerScope = [];
        foreach ($method->stmts as $stmt) {
            if ($builder && $stmt instanceof Expression && $stmt->expr instanceof MethodCall && $this->calls($stmt, 'forEachPosition')) {
                foreach ($stmt->expr->args as $arg) {
                    if ($arg->value instanceof Closure) {
                        $positionScopes[] = $arg->value->stmts;
                    }
                }
            } elseif (!$builder && $stmt instanceof While_ && $this->calls($stmt->cond, 'nextDocumentPosition', true)) {
                $positionScopes[] = $stmt->stmts;
            } elseif ([] === $positionScopes) {
                $headerScope[] = $stmt;
            }
        }

        if (1 !== count($positionScopes)) {
            throw new RuntimeException('Cannot identify the position conversion block in ' . $file);
        }
        $statements = $position ? $positionScopes[0] : $headerScope;
        $matches = [];
        $anchors = explode('|', $anchor);
        foreach ($anchors as $candidate) {
            if (!preg_match('/^[A-Za-z][A-Za-z0-9]*$/D', $candidate)) {
                throw new InvalidArgumentException('Invalid DTO anchor: ' . $candidate);
            }
        }
        foreach ($statements as $index => $stmt) {
            foreach ($anchors as $candidate) {
                if ($this->calls($stmt, $candidate)) {
                    $matches[$index] = $candidate;
                }
            }
        }

        if (1 !== count($matches)) {
            throw new RuntimeException('DTO anchor ' . $anchor . ' must identify one complete statement in the selected conversion scope of ' . $file);
        }
        $index = key($matches);
        $anchor = $matches[$index];
        $statement = $statements[$index];

        if (!$builder && $statement instanceof Expression && $statement->expr instanceof MethodCall && $this->calls($statement->expr, $anchor, true) && str_starts_with(strtolower($anchor), 'get')) {
            // Include the consecutive statements consuming the reference outputs (DTO construction/assignment).
            $variables = [];
            foreach ($statement->expr->args as $arg) {
                if ($arg->value instanceof Variable && is_string($arg->value->name)) {
                    $variables[] = $arg->value->name;
                }
            }
            for ($next = $index + 1; isset($statements[$next]); ++$next) {
                $following = $statements[$next];

                if (!$following instanceof Expression || $following->getComments() || $this->calls($following, 'addPosition') || $this->finder->findFirst($following, static fn (Node $node): bool => $node instanceof MethodCall && $node->var instanceof Variable && 'this' === $node->var->name)) {
                    break;
                }
                $used = array_filter(array_map(static fn (Variable $var): mixed => $var->name, $this->finder->findInstanceOf($following, Variable::class)), 'is_string');

                if (!array_intersect($variables, $used)) {
                    break;
                }

                if ($following->expr instanceof Assign && $following->expr->var instanceof Variable && is_string($following->expr->var->name)) {
                    $variables[] = $following->expr->var->name;
                }
                $statement = $following;
            }
        }

        if ($statement instanceof Return_ || $this->calls($statement, 'addPosition') || $this->calls($statement, 'traceMethodExit', true)) {
            throw new RuntimeException('DTO anchor is after the conversion scope has finished in ' . $file);
        }
        $lineStart = strrpos(substr($code, 0, $statement->getStartFilePos()), "\n") + 1;
        $indent = substr($code, $lineStart, $statement->getStartFilePos() - $lineStart);

        if ('' !== trim($indent)) {
            throw new RuntimeException('Unexpected DTO anchor layout in ' . $file);
        }
        $eol = str_contains($code, "\r\n") ? "\r\n" : "\n";
        $block = str_replace("\r\n", "\n", trim($block));
        $separator = $eol . $eol;

        if ($builder && $statement instanceof Expression && $statement->expr instanceof MethodCall && $statement->expr->var instanceof Variable && 'this' === $statement->expr->var->name && preg_match('/^\$this->(?:set|add)[A-Za-z0-9]+\(/', $block)) {
            $separator = $eol;
        }
        $block = implode($eol, array_map(static fn (string $line): string => '' === trim($line) ? '' : $indent . $line, explode("\n", $block)));

        return substr_replace($code, $separator . $block, $statement->getEndFilePos() + 1, 0);
    }

    private function extendTests(array &$changes, string $class, array $properties): void
    {
        $testFile = self::DTO_TESTS . $class . 'Test.php';
        $code = $changes[$testFile]['code'] ?? $this->read($testFile);
        $method = $this->classNode($code)->getMethod('testConstructorAndDefaults');

        if (!$method || !$method->stmts) {
            throw new RuntimeException('Missing DTO default test: ' . $testFile);
        }
        $assignments = $this->finder->find($method->stmts, static fn (Node $node): bool => $node instanceof Assign && $node->var instanceof Variable && $node->expr instanceof New_ && $node->expr->class instanceof Name && $node->expr->class->getLast() === $class);

        if (1 !== count($assignments)) {
            throw new RuntimeException('Cannot identify DTO variable in ' . $testFile);
        }
        $variable = '$' . $assignments[0]->var->name;
        $assertions = [];
        foreach ($properties as $property) {
            $assertions[] = '$this->' . ($property['definition']['isarray'] ? 'assertSame([], ' : 'assertNull(') . $variable . '->' . $property['getter'] . '());';
        }
        $code = substr_replace($code, "\n        " . implode("\n        ", $assertions), end($method->stmts)->getEndFilePos() + 1, 0);
        $this->addChange($changes, $testFile, $code, implode("\n", $assertions));

        $testFile = self::DTO_TESTS . 'InvoiceSuiteDocumentDTOSerializerTest.php';
        $code = $changes[$testFile]['code'] ?? $this->read($testFile);
        $node = $this->classNode($code);
        $fixtures = $node->getMethod('createDtoFixtures');
        $serialize = $node->getMethod('testSerialize' . substr($class, strlen('InvoiceSuite')));

        if (!$fixtures || !$serialize || !$serialize->stmts) {
            throw new RuntimeException('Missing populated serializer fixture or test for ' . $class);
        }
        $assignments = $this->finder->find($fixtures->stmts, static fn (Node $node): bool => $node instanceof Assign && $node->var instanceof Variable && $node->expr instanceof New_ && $node->expr->class instanceof Name && $node->expr->class->getLast() === $class);

        if (1 !== count($assignments)) {
            throw new RuntimeException('Cannot identify unique serializer fixture for ' . $class);
        }
        $new = $assignments[0]->expr;
        // Insert named constructor arguments after existing arguments without modifying their order.
        $arguments = [];
        $assertions = [];
        foreach ($properties as $property) {
            $arguments[] = $property['actual'] . ': ' . $property['sample'];
            $assertions[] = '$this->' . ($property['definition']['isobject'] ? 'assertEquals' : 'assertSame') . '(' . $property['sample'] . ', $dto->' . $property['getter'] . '());';
        }
        $end = $new->getEndFilePos();

        if ([] === $new->args) {
            if (')' !== $code[$end]) {
                throw new RuntimeException('Unexpected DTO fixture construction syntax.');
            }
            $fixtureEdit = [$end, implode(', ', $arguments)];
        } else {
            $last = end($new->args)->getEndFilePos() + 1;
            $multiline = str_contains(substr($code, $new->getStartFilePos(), $end - $new->getStartFilePos()), "\n");
            $separator = $multiline ? ",\n            " : ', ';

            if (str_contains(substr($code, $last, $end - $last), ',')) {
                throw new RuntimeException('Unexpected trailing comma in serializer fixture for ' . $class);
            }
            $fixtureEdit = [$last, $separator . implode($separator, $arguments)];
        }
        $serializeCalls = array_values(array_filter($serialize->stmts, static fn (Node $stmt): bool => $stmt instanceof Expression && $stmt->expr instanceof MethodCall && $stmt->expr->var instanceof Variable && 'this' === $stmt->expr->var->name && $stmt->expr->name instanceof Identifier && 'assertSerializeDto' === $stmt->expr->name->toString()));

        if (1 !== count($serializeCalls)) {
            throw new RuntimeException('Cannot identify the serializer assertion for ' . $class);
        }

        $fixtureBinding = '$dto = $this->dtoFixtures[' . $class . '::class];';
        $typedFixture = '/** @var ' . $class . ' $dto */' . "\n        " . $fixtureBinding;
        $serializeCode = str_replace("\r\n", "\n", substr($code, $serialize->getStartFilePos(), $serialize->getEndFilePos() - $serialize->getStartFilePos() + 1));
        $assertEdit = [
            $serializeCalls[0]->getStartFilePos(),
            (str_contains($serializeCode, $typedFixture) ? '' : $typedFixture . "\n\n        ") . implode("\n        ", $assertions) . "\n\n        ",
        ];
        $edits = [$fixtureEdit, $assertEdit];
        usort($edits, static fn (array $a, array $b): int => $b[0] <=> $a[0]);
        foreach ($edits as [$offset, $text]) {
            $code = substr_replace($code, $text, $offset, 0);
        }
        $this->addChange($changes, $testFile, $code, ($changes[$testFile]['methods'] ?? '') . "\n" . implode("\n", $arguments) . "\n" . $assertEdit[1]);
    }

    private function addNewDtoTests(array &$changes, string $class, array $fields, string $qualifiedClass): void
    {
        $variable = '$' . lcfirst($class);
        $classType = '\\' . $qualifiedClass;
        $defaults = [];
        $methods = [];
        foreach ($fields as $field) {
            $suffix = ucfirst($field['name']);
            $value = '$' . $field['name'] . 'Value';
            $defaults[] = '        $this->assertNull(' . $variable . '->get' . $suffix . '());';
            $methods[] = '    public function test' . $suffix . "GetterAndSetter(): void\n    {\n        " . $variable . ' = new ' . $classType . "();\n        " . $value . ' = ' . $field['sample'] . ";\n        " . $variable . '->set' . $suffix . '(' . $value . ");\n\n        " . '$this->assertSame(' . $value . ', ' . $variable . '->get' . $suffix . "());\n    }";
        }
        $code = "<?php\n\ndeclare(strict_types=1);\n\nnamespace horstoeko\\invoicesuite\\tests\\testcases\\documentdto;\n\nuse horstoeko\\invoicesuite\\tests\\TestCase;\n\nfinal class " . $class . "Test extends TestCase\n{\n    public function testConstructorAndDefaults(): void\n    {\n        " . $variable . ' = new ' . $classType . "();\n\n" . implode("\n", $defaults) . "\n    }\n\n" . implode("\n\n", $methods) . "\n}\n";
        $file = self::DTO_TESTS . $class . 'Test.php';
        $changes[$file] = ['original' => null, 'code' => $code, 'methods' => $code];
        $this->registerDtoTest($changes, $class);

        // Each new DTO gets the same individual serializer tests and populated fixture as existing DTOs.
        $file = self::DTO_TESTS . 'InvoiceSuiteDocumentDTOSerializerTest.php';
        $code = $changes[$file]['code'] ?? $this->read($file);
        $node = $this->classNode($code);
        $fixtures = $node->getMethod('createDtoFixtures');
        $returns = array_values(array_filter($fixtures->stmts ?? [], static fn (Node $stmt): bool => $stmt instanceof Return_ && $stmt->expr instanceof Array_));

        $return = $returns[0] ?? null;

        if (1 !== count($returns) || !$return instanceof Return_ || !$return->expr instanceof Array_) {
            throw new RuntimeException('Cannot locate the DTO serializer fixture array.');
        }
        $newFixture = $variable . ' = new ' . $classType . '(' . implode(', ', array_column($fields, 'sample')) . ');';
        $arrayEnd = $return->expr->getEndFilePos();
        $arrayIndent = strrpos(substr($code, 0, $arrayEnd), "\n") + 1;
        $code = substr_replace($code, '            ' . $classType . '::class => ' . $variable . ",\n", $arrayIndent, 0);
        $code = substr_replace($code, $newFixture . "\n\n        ", $return->getStartFilePos(), 0);
        $node = $this->classNode($code);
        $public = array_values(array_filter($node->getMethods(), static fn ($method): bool => $method->isPublic()));
        $suffix = substr($class, strlen('InvoiceSuite'));
        $serializerTests = '    public function testSerialize' . $suffix . "(): void\n    {\n        " . '$this->assertSerializeDto(' . $classType . "::class);\n    }\n\n    public function testDeserialize" . $suffix . "(): void\n    {\n        " . '$this->assertDeserializeDto(' . $classType . "::class);\n    }";
        $code = substr_replace($code, "\n\n" . $serializerTests, end($public)->getEndFilePos() + 1, 0);
        $this->addChange($changes, $file, $code, ($changes[$file]['methods'] ?? '') . "\n" . $newFixture . "\n" . $serializerTests);
    }

    private function registerDtoTest(array &$changes, string $class): void
    {
        $file = 'build/phpunit.xml';
        $code = $changes[$file]['code'] ?? $this->read($file);
        $anchor = '            <file>../' . self::DTO_TESTS . 'InvoiceSuiteDocumentDTOSerializerTest.php</file>';
        $entry = '            <file>../' . self::DTO_TESTS . $class . 'Test.php</file>';

        if (1 !== substr_count($code, $anchor) || str_contains($code, $entry)) {
            throw new RuntimeException('Cannot register the new DTO test uniquely in build/phpunit.xml.');
        }
        $eol = str_contains($code, "\r\n") ? "\r\n" : "\n";
        $code = str_replace($anchor, $entry . $eol . $anchor, $code);
        $document = new DOMDocument();

        if (!$document->loadXML($code, LIBXML_NONET) || 1 !== (new DOMXPath($document))->query('//testsuite[@name="dto"]/file[.="../' . self::DTO_TESTS . $class . 'Test.php"]')->length) {
            throw new RuntimeException('The generated test registration is not in the DTO test suite.');
        }
        $this->addChange($changes, $file, $code, $entry);
    }

    private function formatFiles(array $files): array
    {
        if ([] === $files) {
            return [];
        }
        $directory = sys_get_temp_dir() . '/invoicesuite-dto-' . bin2hex(random_bytes(8));

        if (!mkdir($directory, 0700)) {
            throw new RuntimeException('Cannot create temporary DTO generation directory.');
        }
        $paths = [];

        try {
            foreach ($files as $file => $code) {
                $path = $directory . '/' . $file;

                if (!is_dir(dirname($path)) && !mkdir(dirname($path), 0700, true)) {
                    throw new RuntimeException('Cannot create temporary DTO file directory.');
                }

                if (strlen($code) !== file_put_contents($path, $code)) {
                    throw new RuntimeException('Cannot write temporary DTO file.');
                }
                $paths[$file] = $path;
            }
            $process = new Process([PHP_BINARY, __DIR__ . '/../vendor/bin/php-cs-fixer', 'fix', '--config=' . __DIR__ . '/../build/phpcsfixer.php', '--using-cache=no', '--no-interaction', '--sequential', ...array_values($paths)], __DIR__ . '/..');
            $process->setTimeout(180);
            $process->mustRun();
            foreach ($paths as $file => $path) {
                $files[$file] = file_get_contents($path);
            }
        } finally {
            $this->removeTemporaryDirectory($directory);
        }

        return $files;
    }

    private function removeTemporaryDirectory(string $directory): void
    {
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($iterator as $entry) {
            $entry->isDir() ? rmdir($entry->getPathname()) : unlink($entry->getPathname());
        }
        rmdir($directory);
    }
}

(new SingleCommandApplication())
    ->setName('genprovidermethods')
    ->setDescription('Insert new document methods into the abstract classes, public API and provider implementations.')
    ->addArgument('name', InputArgument::REQUIRED, 'Short name with --scope (Example), or full method name (DocumentPositionExample) for methods only')
    ->addOption('reader', null, InputOption::VALUE_REQUIRED, 'Reader mode: get or iterator (first/next/get)', 'get')
    ->addOption('parameters', null, InputOption::VALUE_REQUIRED, 'PHP parameter list for set/add, e.g. ?string $newValue = null', '')
    ->addOption('reader-parameters', null, InputOption::VALUE_REQUIRED, 'Optional separate PHP parameter list for get. By default builder parameters become nullable reference parameters without defaults.')
    ->addOption('description', null, InputOption::VALUE_REQUIRED, 'Description for the generated method documentation')
    ->addOption('builder-after', null, InputOption::VALUE_REQUIRED, 'Insert new builder methods after this existing public method')
    ->addOption('reader-after', null, InputOption::VALUE_REQUIRED, 'Insert new reader methods after this existing public method')
    ->addOption('scope', null, InputOption::VALUE_REQUIRED, 'API generation and DTO definition suggestions: document or position. Use a short name without Document prefix.')
    ->addOption('dto-mapping', null, InputOption::VALUE_REQUIRED, 'Optional explicit JSON mapping for exceptional DTO structures')
    ->addOption('dto-builder-after', null, InputOption::VALUE_REQUIRED, 'Override the DTO builder insertion anchor (default: --builder-after)')
    ->addOption('dto-reader-after', null, InputOption::VALUE_REQUIRED, 'Override the DTO reader insertion anchor (default: --reader-after)')
    ->addOption('apply', null, InputOption::VALUE_NONE, 'Write changes. Without this option only a preview is shown.')
    ->setCode(static function (InputInterface $input, OutputInterface $output): int {
        $name = $input->getArgument('name');
        $scope = $input->getOption('scope');
        $description = $input->getOption('description');
        $parameters = $input->getOption('parameters');
        $dtoOptions = [];

        if (null !== $scope) {
            if (!in_array($scope, ['document', 'position'], true) || !preg_match('/^[A-Z][A-Za-z0-9]*$/D', $name) || str_starts_with($name, 'Document')) {
                throw new InvalidArgumentException('Use --scope=document or --scope=position with a short PascalCase name, e.g. ExampleReference.');
            }

            if (null === $input->getOption('builder-after') || null === $input->getOption('reader-after')) {
                throw new InvalidArgumentException('Combined API and DTO mapping generation requires --builder-after and --reader-after.');
            }

            $builderAfter = $input->getOption('builder-after');

            if (preg_match('/^(set|add)(Document[A-Za-z0-9]+)$/D', $builderAfter, $matches)) {
                // The same logical block can be set or added depending on provider cardinality.
                $builderAfter = 'set' . $matches[2] . '|add' . $matches[2];
            }
            $dtoOptions = [
                'name' => $name,
                'scope' => $scope,
                'mapping' => $input->getOption('dto-mapping'),
                'builderAfter' => $input->getOption('dto-builder-after') ?? $builderAfter,
                'readerAfter' => $input->getOption('dto-reader-after') ?? $input->getOption('reader-after'),
            ];

            if ('' === $parameters && null === $input->getOption('dto-mapping')) {
                $parameters = '?string $new' . $name . ' = null';
            }
            $name = 'Document' . ('position' === $scope ? 'Position' : '') . $name;
            $description ??= strtolower(preg_replace(['/([A-Z]+)([A-Z][a-z])/', '/([a-z0-9])([A-Z])/'], '$1 $2', $dtoOptions['name']));
        } elseif (null !== $input->getOption('dto-mapping') || null !== $input->getOption('dto-builder-after') || null !== $input->getOption('dto-reader-after')) {
            throw new InvalidArgumentException('DTO options require --scope=document or --scope=position.');
        }

        $plan = (new ProviderMethodGenerator())->generate(
            $name,
            $input->getOption('reader'),
            $parameters,
            $input->getOption('reader-parameters'),
            $description ?? $name,
            $input->getOption('builder-after'),
            $input->getOption('reader-after'),
            $dtoOptions
        );

        $changes = $plan['changes'];

        // Compile all proposed files before writing any changes.
        foreach ($changes as $file => $change) {
            if (str_ends_with($file, '.xml')) {
                if (!(new DOMDocument())->loadXML($change['code'], LIBXML_NONET)) {
                    throw new RuntimeException('Invalid XML: ' . $file);
                }

                continue;
            }
            $process = new Process([PHP_BINARY, '-l']);
            $process->setInput($change['code']);
            $process->run();

            if (!$process->isSuccessful()) {
                throw new RuntimeException($file . ': ' . $process->getErrorOutput() . $process->getOutput());
            }
        }

        $output->writeln('<comment>New abstract methods are a breaking change for external provider implementations.</comment>');

        if ([] !== $dtoOptions) {
            $output->writeln('<comment>DTO classes and conversions are generated; make/gendto.php is unchanged and its definition changes are suggestions only.</comment>');
            $output->writeln('<comment>Review constructor compatibility and the serialized JSON structure before adding DTO properties.</comment>');
        }

        if ($input->getOption('apply')) {
            foreach ($changes as $file => $change) {
                $path = __DIR__ . '/../' . $file;

                if (null === $change['original'] ? (file_exists($path) || !is_writable(dirname($path))) : (!is_writable($path) || $change['original'] !== file_get_contents($path))) {
                    throw new RuntimeException('File is not writable or changed during generation: ' . $file);
                }
            }
        }

        foreach ($changes as $file => $change) {
            if ($input->getOption('apply')) {
                if (false === file_put_contents(__DIR__ . '/../' . $file, $change['code'], LOCK_EX)) {
                    throw new RuntimeException('Could not write ' . $file);
                }

                $output->writeln((null === $change['original'] ? '<info>Created:</info> ' : '<info>Updated:</info> ') . $file);
            } else {
                $output->writeln((null === $change['original'] ? '<info>Would create:</info> ' : '<info>Would update:</info> ') . $file);
                $output->writeln($change['methods'], OutputInterface::OUTPUT_RAW);
            }
        }

        if ([] !== $plan['dtoDefinitions']) {
            $output->writeln(['', '<info>Manual changes to make/gendto.php (not written):</info>']);
            foreach ($plan['dtoDefinitions'] as $location => $definitions) {
                $output->writeln('');
                $output->writeln($location, OutputInterface::OUTPUT_RAW);
                $output->writeln(implode('', $definitions), OutputInterface::OUTPUT_RAW);
            }
            $output->writeln('<comment>Review and add these definitions manually to keep future DTO regeneration in sync. The DTO classes are part of the generated changes; do not regenerate them from stale definitions.</comment>');
        }

        if (!$input->getOption('apply')) {
            $output->writeln('Preview only. Use --apply to write the changes.');
        }

        return 0;
    })
    ->run();
