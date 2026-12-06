# Austrian CIUS-AT-GOV in UBL 2.1

The invoice and credit note providers implement the UBL 2.1 binding of CIUS-AT-GOV 1.1.0, including its underlying CIUS-AT-NAT 1.0.0 identifier. They follow the NLCIUS provider structure and reuse the Peppol UBL models, builders, readers and serializers.

## Creating and reading documents

```php
use horstoeko\invoicesuite\InvoiceSuiteBuiltInProviders;
use horstoeko\invoicesuite\InvoiceSuiteDocumentBuilder;
use horstoeko\invoicesuite\InvoiceSuiteDocumentReader;

$invoice = InvoiceSuiteDocumentBuilder::createByProviderUniqueId(
    InvoiceSuiteBuiltInProviders::PEPPOL_30_CIUS_AT_GOV_INVOICE
);

$creditNote = InvoiceSuiteDocumentBuilder::createByProviderUniqueId(
    InvoiceSuiteBuiltInProviders::PEPPOL_30_CIUS_AT_GOV_CREDIT_NOTE
);

$reader = InvoiceSuiteDocumentReader::createFromFile('invoice.xml');
$rebuiltInvoice = $reader->copyToBuilder();
```

Fill documents with the existing fluent API. The new providers have their own reader, builder and serializer-handler classes; factory creation, automatic format recognition and DTO conversion use the same paths as NLCIUS.

After adding these providers to an existing checkout, run `composer dump-autoload` to refresh automatic provider discovery.

## Specification and process identifiers

Both document types use this `CustomizationID` (BT-24):

```text
urn:cen.eu:en16931:2017#compliant#urn:erechnung.gv.at:CIUS-AT-NAT:1.0.0#compliant#urn:erechnung.gv.at:CIUS-AT-GOV:1.1.0
```

The official PDF filenames end in `1.0.1` and `1.1.1`, respectively, while the specification identifiers published inside the documents remain `1.0.0` and `1.1.0`.

CIUS-AT-GOV does not prescribe a business-process identifier. The builder therefore omits `ProfileID` by default. Supply a process required by the recipient with `setContextParameterProfileID()`. Recognition matches the UBL root namespace and the exact specification identifier independently of this optional process. Pure CIUS-AT-NAT, other government versions, extensions and standard Peppol documents are not classified as CIUS-AT-GOV 1.1.0.

## Austrian data

Use the identifiers assigned by the actual recipient:

```php
$invoice
    ->setDocumentBuyerReference('Z01:REPORT-42')
    ->setDocumentBuyerOrderReference('4700000001')
    ->setDocumentSellerId('50012345');

$invoice
    ->addDocumentPosition('1')
    ->setDocumentPositionBuyerOrderReference('4700000001', '10');
```

The values above are demonstration data. The buyer reference (BT-10) and the Austrian order reference in BT-13 are separate fields. CIUS-AT-GOV requires BT-10; e-Rechnung.gv.at uses BT-13 for the order reference. The supplier number belongs in the **first** supplier `PartyIdentification` (BT-29). Set it before any further seller identifiers.

CIUS-AT-NAT requires the applicable street, city and postcode fields, an actual delivery date or invoice period, and the specified VAT rates. CIUS-AT-GOV additionally requires buyer reference and seller contact including email, restricts payment means to `30`, `31`, `42`, `49`, `58` and `59`, and defines limits for amounts, line counts and supporting documents. A ten-digit purchase order requires an order line reference on each invoice line. Fill these values through the existing API and validate the applicable business rules.

Run `php examples/21_BuildAustrianCiusUbl.php` for a complete invoice and credit-note example.

## Peppol and validation

The CIUS-AT-GOV specification identifier is distinct from the standard Peppol BIS Billing identifier. The Peppol document types published by e-Rechnung.gv.at use the latter. For that submission route, select the existing `PEPPOL_30_INVOICE` or `PEPPOL_30_CREDIT_NOTE` provider; see the [Austrian UBL and Peppol guide](../../../../docs/austrian-peppol.md) and `examples/20_BuildAustrianPeppol.php`.

`InvoiceSuiteXsdDocumentValidator` uses the existing UBL 2.1 invoice or credit-note schema. It validates structure; it does not implement Austrian CIUS business-rule or portal-acceptance validation. Format recognition also does not validate invoice contents. Upload and webservice submissions use their own attachment mechanisms; e-Rechnung.gv.at processes embedded UBL attachments for the Peppol submission route.

The test suites cover the provider classes directly and the public document API, including readers, builders, serialization, DTO conversion and factory recognition. The `02_technical_xml_ciusatgov_ubl_*` fixtures adapt InvoiceSuite's existing technical UBL fixtures to the government specification identifier. Their artificial data exercises the complete reader API and is not an example of a business-rule-compliant invoice.

The `00_case_ciusatgov_ubl_*` fixtures are complete demonstration documents produced by the CIUS-AT-GOV example. They exercise automatic file recognition, reading, DTO rebuilding, the Austrian field mappings and UBL schema validation.

BBG-specific fields, a separate CIUS-AT-NAT-only provider, CII syntax and document transmission are outside these providers.

## Official references

- [Austrian CIUS overview](https://www.erechnung.gv.at/erb/info_en16931)
- [CIUS-AT-NAT specification](https://www.erechnung.gv.at/go/cius_at_nat)
- [CIUS-AT-GOV specification](https://www.erechnung.gv.at/go/cius_at_gov)
- [Official CIUS-to-UBL mapping](https://www.erechnung.gv.at/files/en16931/CIUS-to-UBL-Mapping.xlsx)
- [UBL field mappings](https://www.erechnung.gv.at/erb/tec_formats_ubl)
- [Peppol submission identifiers](https://www.erechnung.gv.at/erb/tec_delivery_peppol)
