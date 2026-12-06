# SI-UBL 2.0 / NLCIUS

The invoice and credit note providers implement the UBL 2.1 binding of NLCIUS 1.0.3. They reuse the existing UBL models, fluent builder methods, readers and serializers.

The provider classes use the namespace `horstoeko\invoicesuite\documents\providers\peppolciusnl` and the class prefix `InvoiceSuitePeppol30CiusNl`.

## Creating and reading documents

```php
use horstoeko\invoicesuite\InvoiceSuiteBuiltInProviders;
use horstoeko\invoicesuite\InvoiceSuiteDocumentBuilder;
use horstoeko\invoicesuite\InvoiceSuiteDocumentReader;

$invoice = InvoiceSuiteDocumentBuilder::createByProviderUniqueId(
    InvoiceSuiteBuiltInProviders::PEPPOL_30_CIUS_NL_GOV_INVOICE
);

$creditNote = InvoiceSuiteDocumentBuilder::createByProviderUniqueId(
    InvoiceSuiteBuiltInProviders::PEPPOL_30_CIUS_NL_GOV_CREDIT_NOTE
);

$reader = InvoiceSuiteDocumentReader::createFromFile('invoice.xml');
$rebuiltInvoice = $reader->copyToBuilder();
```

Fill new documents with the normal builder methods. For Dutch suppliers, invoice type codes are `380`, `384` or `389`; credit notes use `381` and the `CreditNote` root. A corrective invoice (`384`) must reference the preceding invoice.

For an existing checkout, copy the updated files first. Then run the cleanup script from the library root and refresh automatic provider discovery:

```powershell
.\Remove-Obsolete-NlciusFiles.ps1 -WhatIf
.\Remove-Obsolete-NlciusFiles.ps1
composer dump-autoload
```

The cleanup script checks that replacement files exist before removing the explicitly listed old provider and test files. It retains other files and removes the old provider directory only when empty.

## Profile and Dutch data

The specification identifier is:

```text
urn:cen.eu:en16931:2017#compliant#urn:fdc:nen.nl:nlcius:v1.0
```

The builder defaults to billing process `urn:fdc:peppol.eu:2017:poacc:billing:01:1.0`, as in the official minimal example. The business process (`ProfileID`) is optional in SI-UBL and does not determine format recognition. Use `setContextParameterProfileID('')` to omit it, or supply the process required by the receiving party.

Supply Dutch legal identifiers through the existing API:

```php
$invoice
    ->setDocumentSellerLegalOrganisation('0106', '12345678')
    ->setDocumentBuyerLegalOrganisation('0190', '00000001003214345000');
```

Scheme `0106` identifies a KVK number; `0190` identifies an OIN. Electronic addresses use their appropriate scheme separately, for example `0106`, `0190` or `9944` for a Dutch VAT identifier.

Dutch suppliers must also supply the required address fields, a buyer or order reference, and payment instructions when the invoice amount is payable to the supplier. Allowed Dutch payment codes are `30`, `48`, `49`, `57`, `58` and `59`. These conditional requirements belong to business-rule validation; format recognition does not validate invoice contents.

Payment references remain associated with their respective payment means during DTO conversion. NLCIUS does not synthesize payment-means descriptions from the code list: these texts are discouraged and multiple generated descriptions can violate EN 16931. Explicitly supplied descriptions remain available.

## Validation and scope

`InvoiceSuiteXsdDocumentValidator` uses the existing UBL 2.1 invoice or credit note schema. It validates XML structure, not the additional NLCIUS business rules. Apply the Netherlands Peppol Authority's official validation artefacts for that check.

The implementation was checked with release `2026-05-21`, SI-UBL validation version `2.0.3.13`, using its published XSLT with Saxon. Checks include invoices, credit notes, optional business processes, corrective and self-billed invoices, negative amounts, KVK and OIN identifiers, multiple bank accounts, and negative examples with invalid identifiers or payment codes.

Native model serialization retains UBL fields and declared attachment metadata. DTO conversion maps the common InvoiceSuite data model and uses the existing attachment content detection; it is not a lossless representation of every native field or arbitrary attachment declaration. In particular, the official full example contains placeholder attachment data declared as PDF. Native serialization retains that declaration; DTO conversion detects the placeholder's actual content type. Use actual PDF data when testing a PDF attachment through the DTO path.

Serialization also follows the configured InvoiceSuite decimal precision. For unit-price allowances requiring more decimals, set a specific precision with `InvoiceSuiteSettings::addSpecialDecimalPlacesMap()` for `/*/cac:InvoiceLine/cac:Price/cac:AllowanceCharge/cbc:Amount` and `/*/cac:InvoiceLine/cac:Price/cac:AllowanceCharge/cbc:BaseAmount`. Use `CreditNoteLine` in these paths for credit notes. This preserves the separate precision settings for document amounts.

The separate Dutch G-account extension and NLCIUS-CII are outside these providers. Documents declaring the G-account extension are not automatically classified as the base SI-UBL profile. Peppol transmission is handled separately from invoice generation.

## Test fixtures

`tests/assets/SI-UBL-2.0_ok_minimal.xml` is the official minimal invoice from the Netherlands Peppol Authority's [testset repository](https://github.com/peppolautoriteit-nl/testset/blob/master/SI-UBL-2.0/SI-UBL-2.0_ok_minimal.xml).

The fixture is distributed under the MIT license below. It is used unchanged to test automatic recognition, DTO rebuilding, Dutch legal identifiers, payment references and UBL schema validation. Credit notes are built from its invoice data through the public builder API.

`tests/assets/02_technical_xml_nlcius_ubl_invoice.xml` and `tests/assets/02_technical_xml_nlcius_ubl_creditnote.xml` are copies of InvoiceSuite's existing technical UBL fixtures with the NLCIUS customization identifier. They exercise the complete reader API with deliberately artificial values; they are not examples of invoices compliant with the NLCIUS business rules.

### Official test fixture license

```text
MIT License

Copyright (c) 2017 Stichting Simplerinvoicing

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

## Official references

- [Netherlands Peppol Authority: technical specifications](https://www.peppolautoriteit.nl/technische-specificaties)
- [Official validation release used for verification](https://github.com/peppolautoriteit-nl/validation/tree/2026-05-21)
- [Official invoice test set](https://github.com/peppolautoriteit-nl/testset/tree/master/SI-UBL-2.0)
- [Differences between NLCIUS and Peppol BIS Billing](https://github.com/peppolautoriteit-nl/publications/tree/master/NLCIUS-PEPPOLBIS-Differences)
