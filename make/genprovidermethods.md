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
| `name` | Required method name starting with `Document`, without the `set`, `add`, `first`, `next` or `get` prefix. | - |
| `--reader=get` | Generate a getter only. | `get` |
| `--reader=iterator` | Generate `first`, `next` and `get` methods. | - |
| `--parameters` | PHP parameter list for the builder's `set` and `add` methods. | No parameters |
| `--reader-parameters` | Separate PHP parameter list for the getter, if needed. | Derived from builder parameters |
| `--description` | Single-line description used to generate method PHPDocs. | Method name |
| `--builder-after` | Insert the new builder methods after this existing public method. | End of the public method block |
| `--reader-after` | Insert the new reader methods after this existing public method. | End of the public method block |
| `--apply` | Write the generated methods to the source files. | Preview only |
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

## Review and validation

Use a clean working tree and review the preview before applying changes. The generator rejects existing method names and checks the syntax of every proposed source file before writing. It does not generate DTO mappings, format-specific implementation logic, pointer handling or unit tests.

After applying the changes and implementing the methods, review and validate the changes:

```powershell
git diff
composer checkstyle:run
composer testsreal:quick
```

**Compatibility:** Adding new abstract methods requires external implementations of the abstract builder and reader contracts to implement them as well. This is a potential breaking change for external providers. The script itself does not change the public API until `--apply` is used.
