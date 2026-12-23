<?php

declare(strict_types=1);

use PhpParser\BuilderHelpers;
use PhpParser\ConstExprEvaluator;
use PhpParser\Node;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\NullableType;
use PhpParser\Node\Param;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\Function_;
use PhpParser\Node\Stmt\Namespace_;
use PhpParser\Node\Stmt\Use_;
use PhpParser\Node\UnionType;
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
     * @return array<string, array{original: string, code: string, methods: string}>
     */
    public function generate(
        string $name,
        string $readerMode,
        string $parameterList,
        ?string $readerParameterList,
        string $description,
        ?string $builderAfter = null,
        ?string $readerAfter = null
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

        return $changes;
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

(new SingleCommandApplication())
    ->setName('genprovidermethods')
    ->setDescription('Insert new document methods into the abstract classes, public API and provider implementations.')
    ->addArgument('name', InputArgument::REQUIRED, 'Method name without set/add/get, e.g. DocumentPositionExample')
    ->addOption('reader', null, InputOption::VALUE_REQUIRED, 'Reader mode: get or iterator (first/next/get)', 'get')
    ->addOption('parameters', null, InputOption::VALUE_REQUIRED, 'PHP parameter list for set/add, e.g. ?string $newValue = null', '')
    ->addOption('reader-parameters', null, InputOption::VALUE_REQUIRED, 'Optional separate PHP parameter list for get. By default builder parameters become nullable reference parameters without defaults.')
    ->addOption('description', null, InputOption::VALUE_REQUIRED, 'Description for the generated method documentation')
    ->addOption('builder-after', null, InputOption::VALUE_REQUIRED, 'Insert new builder methods after this existing public method')
    ->addOption('reader-after', null, InputOption::VALUE_REQUIRED, 'Insert new reader methods after this existing public method')
    ->addOption('apply', null, InputOption::VALUE_NONE, 'Write changes. Without this option only a preview is shown.')
    ->setCode(static function (InputInterface $input, OutputInterface $output): int {
        $changes = (new ProviderMethodGenerator())->generate(
            $input->getArgument('name'),
            $input->getOption('reader'),
            $input->getOption('parameters'),
            $input->getOption('reader-parameters'),
            $input->getOption('description') ?? $input->getArgument('name'),
            $input->getOption('builder-after'),
            $input->getOption('reader-after')
        );

        // Compile all proposed files before writing any changes.
        foreach ($changes as $file => $change) {
            $process = new Process([PHP_BINARY, '-l']);
            $process->setInput($change['code']);
            $process->run();

            if (!$process->isSuccessful()) {
                throw new RuntimeException($file . ': ' . $process->getErrorOutput() . $process->getOutput());
            }
        }

        $output->writeln('<comment>New abstract methods are a breaking change for external provider implementations.</comment>');

        if ($input->getOption('apply')) {
            foreach ($changes as $file => $change) {
                $path = __DIR__ . '/../' . $file;

                if (!is_writable($path) || $change['original'] !== file_get_contents($path)) {
                    throw new RuntimeException('File is not writable or changed during generation: ' . $file);
                }
            }
        }

        foreach ($changes as $file => $change) {
            if ($input->getOption('apply')) {
                if (false === file_put_contents(__DIR__ . '/../' . $file, $change['code'], LOCK_EX)) {
                    throw new RuntimeException('Could not write ' . $file);
                }

                $output->writeln('<info>Updated:</info> ' . $file);
            } else {
                $output->writeln('<info>Would update:</info> ' . $file);
                $output->writeln($change['methods'], OutputInterface::OUTPUT_RAW);
            }
        }

        if (!$input->getOption('apply')) {
            $output->writeln('Preview only. Use --apply to write the changes.');
        }

        return 0;
    })
    ->run();
