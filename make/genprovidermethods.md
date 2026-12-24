# Provider method generator

The `genprovidermethods.php` development tool generates new document methods in the abstract builder and reader classes, the public API, and the corresponding provider implementations. It uses the dependencies already declared in `composer.json` and requires an installed Composer development environment.

## Usage

Run the following commands from the repository root. The examples use PowerShell. Enclose PHP parameter lists in single quotes to prevent variable expansion by PowerShell.

Display the available options:

```powershell
php .\make\genprovidermethods.php --help
```

Generate a `set`, `add` and `get` method (preview only):

```powershell
php .\make\genprovidermethods.php DocumentPositionExample --reader=get --parameters='?string $newValue = null' --description='position example value'
```

Generate a `set`, `add`, `first`, `next` and `get` method (preview only):

```powershell
php .\make\genprovidermethods.php DocumentPositionExample --reader=iterator --parameters='?string $newValue = null' --description='position example value'
```

Apply the changes after reviewing the preview:

```powershell
php .\make\genprovidermethods.php DocumentPositionExample --reader=iterator --parameters='?string $newValue = null' --description='position example value' --apply
```

## Arguments and options

| Argument or option | Description | Default |
| --- | --- | --- |
| `name` | Short PascalCase name (e.g. `ExampleReference`) with `--scope`, or full name starting with `Document` for methods only. | - |
| `--scope` | `document` or `position`: enable API and DTO class generation, DTO conversion calls and definition suggestions. | Methods only (legacy invocation) |
| `--reader=get` | Generate a getter only. | `get` |
| `--reader=iterator` | Generate `first`, `next` and `get` methods. | - |
| `--parameters` | PHP parameter list for the builder's `set` and `add` methods. | Nullable string in combined mode; no parameters in methods-only mode |
| `--reader-parameters` | Separate PHP parameter list for the getter, if needed. | Derived from builder parameters |
| `--description` | Single-line description used to generate method PHPDocs. | Derived from name |
| `--builder-after` | Insert new builder methods after this existing public method. | End of public block in methods-only mode; required in combined mode |
| `--reader-after` | Insert new reader methods after this existing public method. | End of public block in methods-only mode; required in combined mode |
| `--apply` | Write the proposed API, provider, DTO class and DTO test changes. Only the changes to `gendto.php` remain suggestions. | Preview only |
| `--help` | Display command-line help. | - |

## Parameter definitions

Use ordinary PHP parameter syntax, including types and optional default values. For example:

```powershell
php .\make\genprovidermethods.php DocumentPositionExample --reader=iterator --parameters='?string $newId = null, ?DateTimeInterface $newDate = null' --description='position example value'
```

When `--reader-parameters` is omitted, the getter uses the same parameter names and types, made nullable where necessary, passed by reference and without default values:

```php
public function getDocumentPositionExample(
    ?string &$newId,
    ?DateTimeInterface &$newDate
): static
```

If the reader needs different parameters, define them explicitly. In the following example, `$newId` is an input parameter and `$newValue` is an output parameter:

```powershell
php .\make\genprovidermethods.php DocumentPositionExample --reader=get --parameters='string $newId, ?string $newValue = null' --reader-parameters='string $newId, ?string &$newValue' --description='position example value'
```

Builder parameters must not be passed by reference. Getter output parameters must allow `null`. Existing type imports are reused where possible; use fully qualified class names for other class types.

The generator supports ordinary typed parameters, nullable types, union types and context-independent constant default expressions. Variadic parameters, parameter attributes and intersection types are not supported.

## Generated methods and affected classes

- `src/documents/abstracts/InvoiceSuiteAbstractDocumentBaseBuilder.php`: abstract `set` and `add` declarations.
- `src/documents/abstracts/InvoiceSuiteAbstractDocumentBaseReader.php`: abstract `get` declaration and, in iterator mode, `first` and `next` declarations.
- `src/InvoiceSuiteDocumentBuilder.php`: explicit delegates to the current provider builder.
- `src/InvoiceSuiteDocumentReader.php`: explicit delegates to the current provider reader, preserving reference parameters.
- `src/documents/providers/`: matching provider builder and reader classes that declare at least one method of their own. Classes that inherit all their methods are left unchanged.

The generated methods are inserted at the selected position or, by default, at the end of the public method block without changing the order or contents of existing methods. The common abstract format builder and reader classes are not modified.

### Method insertion order

Use `--builder-after` and `--reader-after` to control the insertion positions independently. For example:

```powershell
php .\make\genprovidermethods.php DocumentBuyerExample --reader=iterator --parameters='?string $newValue = null' --builder-after=addDocumentBuyerCommunication --reader-after=getDocumentBuyerCommunication
```

The new `set` and `add` methods are inserted as a group directly after `addDocumentBuyerCommunication`. The new `first`, `next` and `get` methods are inserted as a group directly after `getDocumentBuyerCommunication`. The same positions are used in the corresponding abstract base classes, public API classes and provider implementations.

Each option is optional and can be used independently. An omitted option retains the default insertion position for that side. The named anchor must be declared as a public method in every class that is to be modified on that side. If an anchor is missing, generation stops before writing any file. Inherited-only provider classes remain excluded.

### Default provider implementations

Builder methods contain only method tracing and `return $this`:

```php
{
    $this->traceMethodEnter(__METHOD__);

    $this->traceMethodExit(__METHOD__);

    return $this;
}
```

Provider `first` and `next` methods return `false`. Provider getters trace entry and exit, reset reference output parameters to `null` and return `$this`.

### Public API delegates

For example, the generated public getter delegates directly to the current reader:

```php
public function getDocumentPositionExample(
    ?string &$newValue
): static {
    $this->getCurrentDocumentFormatProvider()->getReader()->getDocumentPositionExample($newValue);

    return $this;
}
```

The builder delegates follow the same pattern using `getBuilder()`. The public `first` and `next` delegates return the boolean result of the corresponding provider method.

## API generation with DTO definition suggestions

Use a short name and `--scope=document` or `--scope=position`. The names of the API methods and corresponding DTO members, data types, and collection structure are derived automatically. Only the two method insertion positions are required in addition to the name and scope. No separate DTO name, type or collection flag is required. The tool reads the definitions and reuses the DTO renderer declarations from `make/gendto.php` in an isolated temporary process. Its CLI entry point is not executed and the file is never modified. The affected DTO classes are generated with the existing property, constructor, accessor, collection and JMS metadata conventions. Existing DTO and populated serializer tests are extended; new DTO classes also receive a dedicated test class and serializer fixture.

### Single value on document level

```powershell
php .\make\genprovidermethods.php ExampleCode `
    --scope=document `
    --builder-after=setDocumentDescription `
    --reader-after=getDocumentDescription
```

This produces `setDocumentExampleCode`, `addDocumentExampleCode`, `getDocumentExampleCode` and adds the nullable `exampleCode` property and its JMS attributes to `InvoiceSuiteDocumentHeaderDTO`. It also prints the definition to append to `gendto.php`:

```php
'exampleCode' => [
    'type' => 'string',
    'caption' => 'example code',
    'isarray' => false,
    'isobject' => false,
    'autoplural' => false,
],
```

Without an explicit parameter list, combined generation defaults to `?string $newExampleCode = null`. Use `--parameters` to select a different type.

The builder conversion call is inserted after the existing description builder call; the reader call is inserted after the getter and its DTO assignment:

```php
// createFromDTO
$this->setDocumentExampleCode($newDocumentDTO->getExampleCode());

// convertToDTO
$this->getDocumentExampleCode($newDocumentExampleCode);
$newDocumentDTO->setExampleCode($newDocumentExampleCode);
```

### Collection of values on position level

```powershell
php .\make\genprovidermethods.php ExampleCode `
    --scope=position `
    --reader=iterator `
    --builder-after=addDocumentPositionNote `
    --reader-after=getDocumentPositionNote
```

This generates `setDocumentPositionExampleCode`, `addDocumentPositionExampleCode`, `firstDocumentPositionExampleCode`, `nextDocumentPositionExampleCode`, `getDocumentPositionExampleCode` and generates the `exampleCodes` collection in `InvoiceSuiteDocumentPositionDTO`. The builder uses the DTO `forEach...` helper and calls `add...`; the reader uses the existing `while ($this->next...())` convention inside the position loop. The generator does not implement format-specific pointer reset or XML handling.

### Multiple parameters (new DTO class)

```powershell
php .\make\genprovidermethods.php ExampleReference `
    --scope=document `
    --reader=iterator `
    --parameters='?string $newReferenceNumber = null, ?DateTimeInterface $newReferenceDate = null' `
    --builder-after=addDocumentNote `
    --reader-after=getDocumentNote
```

This prepares:

- The API method family `DocumentExampleReference`.
- A new `InvoiceSuiteExampleReferenceDTO` with `referenceNumber` and `referenceDate` properties (the leading `new` in parameter names is removed).
- The `exampleReferences` collection in the document header, with JMS attributes and matching collection helpers.
- The corresponding `createFromDTO` and `convertToDTO` conversion blocks.
- Extensions to the DTO and serializer tests, including a new DTO test class registered in `build/phpunit.xml`.

The generated conversion calls follow the existing provider style without additional null guards. A single value is passed directly to `set...` even when it is null; optional nested objects use null-safe field access. With `--reader=get`, a nullable `exampleReference` DTO property is generated instead of a collection, and the reader directly assigns the nested DTO, even when all of its fields are null. Additional provider calls can change trace-message counts. An existing DTO class with the same name is reused only when its definition has the same fields, types and accessor names. An incompatible name collision stops generation.

The automatically derived fields use matching nullable builder parameters and reader output parameters in the same order. Supported automatic types and samples include `string`, `int`, `float`, `bool`, `DateTimeInterface` and existing DTO types with suitable populated samples. Use the explicit mapping option below for input-only getter parameters, non-nullable builder parameters, unusual types or more complex DTO structures.

### Insertion order

`--builder-after` and `--reader-after` select the exact existing public declarations in every affected class. In combined mode they also select the logical conversion blocks by default. Where a builder uses `set...` in one format and `add...` in another, both variants of the provided builder anchor are recognized automatically.

The generator searches the proper scope (header statements before the position loop, or the body of the position callback/loop) and inserts after the whole containing statement, not inside a callback, `while` or `if`. Consecutive expressions consuming a direct reader getter's output variables are included in the anchor block. Missing or ambiguous anchors abort generation before any files are written.

### Optional overrides for exceptional mappings

Most calls do not require these options:

| Option | Purpose |
| --- | --- |
| `--dto-builder-after` | Use a different existing conversion call in `createFromDTO`. |
| `--dto-reader-after` | Use a different existing conversion call in `convertToDTO`, e.g. the final DTO assignment `setProduct` for a multi-step block. |
| `--dto-mapping` | Specify a JSON mapping file instead of automatic DTO field and conversion derivation. |

For explicit conversion anchors, a quoted `|`-separated list such as `'addDocumentNote|setDocumentNote'` is supported when provider implementations use different calls. Exactly one containing statement must match per implementation.

An explicit JSON mapping allows property definition suggestions for multiple DTO classes, references to an existing nested DTO, or mapping to existing properties without any new definitions. It is intended for exceptional cases rather than normal generation. Example `example-reference.json` using an existing DTO type:

```json
{
    "properties": [
        {
            "class": "InvoiceSuiteDocumentHeaderDTO",
            "property": "exampleReference",
            "type": "InvoiceSuiteReferenceDocumentDTO",
            "caption": "The example reference",
            "isarray": true,
            "autoplural": true,
            "sample": "[new \\horstoeko\\invoicesuite\\documents\\dto\\InvoiceSuiteReferenceDocumentDTO('REF-001', new \\DateTime('2026-01-02T09:15:00.123456+01:00'))]"
        }
    ],
    "builder": "$newDocumentDTO->forEachExampleReference(fn (\\horstoeko\\invoicesuite\\documents\\dto\\InvoiceSuiteReferenceDocumentDTO $reference): static => $this->addDocumentExampleReference($reference->getReferenceNumber(), $reference->getReferenceDate()));",
    "reader": "while ($this->nextDocumentExampleReference()) {\n    $this->getDocumentExampleReference($newDocumentExampleReferenceNumber, $newDocumentExampleReferenceDate);\n\n    $newDocumentDTO->addExampleReference(new \\horstoeko\\invoicesuite\\documents\\dto\\InvoiceSuiteReferenceDocumentDTO($newDocumentExampleReferenceNumber, $newDocumentExampleReferenceDate));\n}"
}
```

Pass `--dto-mapping=example-reference.json` to the multiple-parameter example above to reuse `InvoiceSuiteReferenceDocumentDTO` rather than create a new class. The `properties` array can be empty to use existing DTO members only. Entries accept the collection/naming flags of `gendto.php` and an optional populated, self-contained PHP `sample` expression (required for complex object properties). Statements use the existing variables `$newDocumentDTO`, `$item` (builder position) and `$newDocumentPositionDTO` (reader position). Use fully qualified names for new types. `builder` and `reader` may also be objects keyed by exact provider class name, with optional `default`, for differing profile/cardinality requirements. The generator checks PHP syntax and relevant calls; the developer must review explicit mapping semantics.

### DTO generation and definition suggestions

`--apply` writes the API, provider conversion, DTO class and DTO test changes together. The required property and class definitions for `make/gendto.php` are printed with their insertion locations in both preview and apply mode, but that tool remains unchanged. Append the printed definitions manually to keep future regeneration in sync; running `gendto.php` before updating its definitions would overwrite the new DTO members.

Existing DTO classes are regenerated in temporary directories before and after the additions. The tool verifies that the current class matches the existing definition, that all original constructor parameters, properties and methods remain intact, and that new constructor parameters are appended. If a DTO has derived definitions, extending it requires manual compatibility review. The original CLI entry point is never run. DTO output is formatted with the existing PHP-CS-Fixer configuration.

The tool extends the existing DTO default tests and adds constructor and getter/setter tests for each new property in the corresponding DTO test class. It populates the serializer fixtures with the new values without changing existing serialize or deserialize test methods. If a new DTO class is created, it also adds and registers a corresponding DTO test class with serialization and deserialization coverage. Review the generated tests and add any necessary format-specific provider tests manually. Existing trace-message count assertions may require review because the generated conversion calls do not skip null values.

Use a clean working tree and review the preview before applying changes. The generator rejects existing method names, missing or ambiguous anchors, and checks PHP syntax for all proposed source files before writing. Without `--scope` it generates methods only. It does not generate format-specific XML implementation logic, pointer handling or XML assertions.

After applying the changes, synchronizing the printed definitions, implementing the methods and reviewing the tests, validate the changes:

```powershell
git diff
composer checkstyle:run
composer testsreal:quick
```

**Compatibility:** Adding new abstract methods requires external implementations of the abstract builder and reader contracts to implement them as well. This is a potential breaking change for external providers. The script itself does not change the public API until `--apply` is used. Adding DTO properties changes the JSON structure even when empty. Review external consumers and derived DTO constructors before extending DTO contracts.
