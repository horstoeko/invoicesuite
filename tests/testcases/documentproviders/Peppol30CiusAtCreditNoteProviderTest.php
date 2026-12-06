<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\tests\testcases\documentproviders;

use horstoeko\invoicesuite\documents\providers\peppol\InvoiceSuitePeppol30CreditNoteProvider;
use horstoeko\invoicesuite\documents\providers\peppol\models\main\CreditNote;
use horstoeko\invoicesuite\documents\providers\peppolciusat\InvoiceSuitePeppol30CiusAtCreditNoteProvider;
use horstoeko\invoicesuite\documents\providers\peppolciusat\InvoiceSuitePeppol30CiusAtCreditNoteProviderBuilder;
use horstoeko\invoicesuite\documents\providers\peppolciusat\InvoiceSuitePeppol30CiusAtCreditNoteProviderReader;
use horstoeko\invoicesuite\documents\providers\peppolciusat\InvoiceSuitePeppol30CiusAtCreditNoteSerializerHandler;
use horstoeko\invoicesuite\documents\providers\peppolciusat\InvoiceSuitePeppol30CiusAtInvoiceProvider;
use horstoeko\invoicesuite\InvoiceSuiteBuiltInProviders;
use horstoeko\invoicesuite\tests\TestCase;
use horstoeko\invoicesuite\utils\InvoiceSuiteContentType;

final class Peppol30CiusAtCreditNoteProviderTest extends TestCase
{
    public function testGetUniqueId(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();
        $this->assertSame('peppol30ciusatcreditnote', $provider->getUniqueId());
    }

    public function testGetDescription(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();
        $this->assertNotEmpty($provider->getDescription());
    }

    public function testGetParameters(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();

        $this->assertArrayNotHasKey('ContextParameter', $provider->getParameters());
        $this->assertArrayNotHasKey('AlternativeContextParameters', $provider->getParameters());
        $this->assertArrayNotHasKey('BusinessProcess', $provider->getParameters());
        $this->assertArrayHasKey('CustomizationId', $provider->getParameters());
        $this->assertArrayHasKey('ProfileId', $provider->getParameters());

        $this->assertIsString($provider->getParameters()['CustomizationId']);
        $this->assertSame('urn:cen.eu:en16931:2017#compliant#urn:erechnung.gv.at:CIUS-AT-NAT:1.0.0#compliant#urn:erechnung.gv.at:CIUS-AT-GOV:1.1.0', $provider->getParameters()['CustomizationId']);
        $this->assertIsString($provider->getParameters()['ProfileId']);
        $this->assertSame('', $provider->getParameters()['ProfileId']);

        $this->assertArrayNotHasKey('PdfXmpName', $provider->getParameters());
        $this->assertArrayNotHasKey('PdfXmpVersion', $provider->getParameters());
    }

    public function testPdfParameters(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();

        $this->assertFalse($provider->getIsPdfSupportAvailable());
        $this->assertEmpty($provider->getPdfAllowedAttachmentFilenames());
        $this->assertSame('', $provider->getPdfDefaultAttachmentFilename());
        $this->assertSame('', $provider->getPdfConstructorClassName());
    }

    public function testGetSerializerMetadataDirectories(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();

        $this->assertEmpty($provider->getSerializerMetadataDirectories());
    }

    public function testGetSerializerHandlers(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();

        $this->assertCount(1, $provider->getSerializerHandlers());
        $this->assertContains(InvoiceSuitePeppol30CiusAtCreditNoteSerializerHandler::class, $provider->getSerializerHandlers());
    }

    public function testGetSerializerListeners(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();

        $this->assertEmpty($provider->getSerializerListeners());
    }

    public function testGetSerializerSubscribers(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();

        $this->assertEmpty($provider->getSerializerSubscribers());
    }

    public function testGetSerializerGroups(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();

        $this->assertCount(1, $provider->getSerializerGroups());
        $this->assertContains('ubl', $provider->getSerializerGroups());
    }

    public function testIsSatisfiableBy(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();

        $xml = <<<'XML_WRAP'
        <?xml version="1.0" encoding="UTF-8"?>
        <CreditNote xmlns:cac="urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2" xmlns:cbc="urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2" xmlns="urn:oasis:names:specification:ubl:schema:xsd:CreditNote-2">
            <cbc:CustomizationID>urn:cen.eu:en16931:2017#compliant#urn:erechnung.gv.at:CIUS-AT-NAT:1.0.0#compliant#urn:erechnung.gv.at:CIUS-AT-GOV:1.1.0</cbc:CustomizationID>
            <cbc:ProfileID>urn:fdc:peppol.eu:2017:poacc:billing:01:1.0</cbc:ProfileID>
            <cbc:ID>Snippet1</cbc:ID>
            <cbc:IssueDate>2017-11-13</cbc:IssueDate>
            <cbc:DueDate>2017-12-01</cbc:DueDate>
            <cbc:CreditNoteTypeCode>381</cbc:CreditNoteTypeCode>
            <cbc:DocumentCurrencyCode>EUR</cbc:DocumentCurrencyCode>
            <cbc:AccountingCost>4025:123:4343</cbc:AccountingCost>
            <cbc:BuyerReference>0150abc</cbc:BuyerReference>
        </CreditNote>
        XML_WRAP;

        $this->assertTrue($provider->getIsSatisfiableBySerializedContent($xml));

        $xml = <<<'XML_WRAP'
        <?xml version="1.0" encoding="UTF-8"?>
        <CreditNote xmlns:cac="urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2" xmlns:cbc="urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2" xmlns="urn:oasis:names:specification:ubl:schema:xsd:CreditNote-2">
            <cbc:CustomizationID>urn:cen.eu:en16931:2017</cbc:CustomizationID>
            <cbc:ProfileID>urn:fdc:peppol.eu:2017:poacc:billing:01:1.0</cbc:ProfileID>
            <cbc:ID>Snippet1</cbc:ID>
            <cbc:IssueDate>2017-11-13</cbc:IssueDate>
            <cbc:DueDate>2017-12-01</cbc:DueDate>
            <cbc:CreditNoteTypeCode>381</cbc:CreditNoteTypeCode>
            <cbc:DocumentCurrencyCode>EUR</cbc:DocumentCurrencyCode>
            <cbc:AccountingCost>4025:123:4343</cbc:AccountingCost>
            <cbc:BuyerReference>0150abc</cbc:BuyerReference>
        </CreditNote>
        XML_WRAP;

        $this->assertFalse($provider->getIsSatisfiableBySerializedContent($xml));

        $xml = <<<'XML_WRAP'
        <?xml version="1.0" encoding="UTF-8"?>
        <rsm:CrossIndustryInvoice xmlns:rsm="urn:un:unece:uncefact:data:standard:CrossIndustryInvoice:100" xmlns:qdt="urn:un:unece:uncefact:data:standard:QualifiedDataType:100" xmlns:ram="urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100" xmlns:xs="http://www.w3.org/2001/XMLSchema" xmlns:udt="urn:un:unece:uncefact:data:standard:UnqualifiedDataType:100" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
            <rsm:ExchangedDocumentContext>
                <ram:TestIndicator>
                    <udt:Indicator>true</udt:Indicator>
                </ram:TestIndicator>
                <ram:BusinessProcessSpecifiedDocumentContextParameter>
                    <ram:ID>urn:fdc:peppol.eu:2017:poacc:billing:01:1.0</ram:ID>
                </ram:BusinessProcessSpecifiedDocumentContextParameter>
                <ram:GuidelineSpecifiedDocumentContextParameter>
                    <ram:ID>urn:cen.eu:en16931:2017#conformant#urn:factur-x.eu:1p0:extended</ram:ID>
                </ram:GuidelineSpecifiedDocumentContextParameter>
            </rsm:ExchangedDocumentContext>
        </rsm:CrossIndustryInvoice>
        XML_WRAP;

        $this->assertFalse($provider->getIsSatisfiableBySerializedContent($xml));

        $xml = <<<'XML'
    Dummy
    XML;

        $this->assertFalse($provider->getIsSatisfiableBySerializedContent($xml));
    }

    public function testGetRootClassName(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();

        $this->assertsame(CreditNote::class, $provider->getRootClassName());
    }

    public function testGetReaderClassName(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();

        $this->assertsame(InvoiceSuitePeppol30CiusAtCreditNoteProviderReader::class, $provider->getReaderClassName());
    }

    public function testGetBuilderClassName(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();

        $this->assertsame(InvoiceSuitePeppol30CiusAtCreditNoteProviderBuilder::class, $provider->getBuilderClassName());
    }

    public function testCiusAtGovCreditNoteProvider(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();

        $this->assertSame(InvoiceSuiteBuiltInProviders::PEPPOL_30_CIUS_AT_GOV_CREDIT_NOTE, $provider->getUniqueId());
        $this->assertContains($provider->getUniqueId(), InvoiceSuiteBuiltInProviders::all());
        $this->assertSame('urn:cen.eu:en16931:2017#compliant#urn:erechnung.gv.at:CIUS-AT-NAT:1.0.0#compliant#urn:erechnung.gv.at:CIUS-AT-GOV:1.1.0', $provider->getParameters()['CustomizationId']);
        $this->assertSame('', $provider->getParameters()['ProfileId']);
        $this->assertFalse($provider->getParameters()['AllowInvoiceDocumentReferenceDocumentType']);
        $this->assertFalse($provider->getParameters()['AllowBuyerOrderReferenceIssueDate']);
        $this->assertFalse($provider->getParameters()['UseDefaultPaymentMeansCodeName']);
        $this->assertSame(CreditNote::class, $provider->getRootClassName());
        $this->assertSame(InvoiceSuitePeppol30CiusAtCreditNoteProviderReader::class, $provider->getReaderClassName());
        $this->assertSame(InvoiceSuitePeppol30CiusAtCreditNoteProviderBuilder::class, $provider->getBuilderClassName());
        $this->assertSame([InvoiceSuitePeppol30CiusAtCreditNoteSerializerHandler::class], $provider->getSerializerHandlers());
        $this->assertSame((new InvoiceSuitePeppol30CreditNoteProvider())->getValidationXsdFilename(), $provider->getValidationXsdFilename());
    }

    public function testCiusAtGovCreditNoteRecognition(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();
        $builder = new InvoiceSuitePeppol30CiusAtCreditNoteProviderBuilder($provider);

        $this->assertTrue($provider->getIsSatisfiableBySerializedContent($builder->getContent()));
        $this->assertFalse((new InvoiceSuitePeppol30CreditNoteProvider())->getIsSatisfiableBySerializedContent($builder->getContent()));
        $this->assertFalse((new InvoiceSuitePeppol30CiusAtInvoiceProvider())->getIsSatisfiableBySerializedContent($builder->getContent()));

        $builder->setContextParameterProfileID('');

        $this->assertTrue($provider->getIsSatisfiableBySerializedContent($builder->getContent()));

        $builder->setContextParameterProfileID('urn:example:billing');
        $builder->setContextParameterCustomizationID(' urn:cen.eu:en16931:2017#compliant#urn:erechnung.gv.at:CIUS-AT-NAT:1.0.0#compliant#urn:erechnung.gv.at:CIUS-AT-GOV:1.1.0 ');

        $this->assertTrue($provider->getIsSatisfiableBySerializedContent($builder->getContent()));

        $builder->setContextParameterCustomizationID('urn:cen.eu:en16931:2017#compliant#urn:fdc:peppol.eu:2017:poacc:billing:3.0');

        $this->assertFalse($provider->getIsSatisfiableBySerializedContent($builder->getContent()));

        $builder->setContextParameterCustomizationID('urn:cen.eu:en16931:2017#compliant#urn:erechnung.gv.at:CIUS-AT-NAT:1.0.0#compliant#urn:erechnung.gv.at:CIUS-AT-GOV:1.1.0#compliant#urn:example:cius:1.0');

        $this->assertFalse($provider->getIsSatisfiableBySerializedContent($builder->getContent()));
        $builder->setContextParameterCustomizationID('urn:cen.eu:en16931:2017#compliant#urn:erechnung.gv.at:CIUS-AT-NAT:1.0.0');

        $this->assertFalse($provider->getIsSatisfiableBySerializedContent($builder->getContent()));

        $builder->setContextParameterCustomizationID('urn:cen.eu:en16931:2017#compliant#urn:fdc:nen.nl:nlcius:v1.0');

        $this->assertFalse($provider->getIsSatisfiableBySerializedContent($builder->getContent()));

        $builder->setContextParameterCustomizationID('urn:cen.eu:en16931:2017#compliant#urn:erechnung.gv.at:CIUS-AT-NAT:1.0.0#compliant#urn:erechnung.gv.at:CIUS-AT-GOV:1.2.0');

        $this->assertFalse($provider->getIsSatisfiableBySerializedContent($builder->getContent()));

        $this->assertFalse($provider->getIsSatisfiableBySerializedContent('not XML'));
    }

    public function testGetContentType(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();

        $this->assertSame(InvoiceSuiteContentType::XML, $provider->getContentType());
    }

    public function testGetVersion(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();

        $this->assertSame('1.0.0', (string) $provider->getVersion());
    }

    public function testGetValidationXsdFilename(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();

        $this->assertTrue($provider->getValidationXsdAvailable());
        $this->assertFileIsReadable($provider->getValidationXsdFilename());
        $this->assertSame('UBL-CreditNote-2.1.xsd', basename($provider->getValidationXsdFilename()));
    }

    public function testGetReader(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();
        $reader = $provider->getReader();

        $this->assertInstanceOf(InvoiceSuitePeppol30CiusAtCreditNoteProviderReader::class, $reader);
        $this->assertSame($provider, $reader->getCurrentDocumentFormatProvider());
        $this->assertSame($reader, $provider->getReader());
    }

    public function testGetBuilder(): void
    {
        $provider = new InvoiceSuitePeppol30CiusAtCreditNoteProvider();
        $builder = $provider->getBuilder();

        $this->assertInstanceOf(InvoiceSuitePeppol30CiusAtCreditNoteProviderBuilder::class, $builder);
        $this->assertSame($provider, $builder->getCurrentDocumentFormatProvider());
        $this->assertSame($builder, $provider->getBuilder());
    }
}
