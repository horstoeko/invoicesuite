<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\tests\testcases\documentproviders;

use DateTime;
use DateTimeInterface;
use horstoeko\invoicesuite\documents\providers\ctcfr\InvoiceSuiteCtcFrUBLCreditNoteProvider;
use horstoeko\invoicesuite\documents\providers\ctcfr\InvoiceSuiteCtcFrUBLCreditNoteProviderBuilder;
use horstoeko\invoicesuite\documents\providers\peppol\models\main\CreditNote;
use horstoeko\invoicesuite\InvoiceSuiteBuiltInProviders;
use horstoeko\invoicesuite\InvoiceSuiteDocumentBuilder;
use horstoeko\invoicesuite\tests\TestCase;
use horstoeko\invoicesuite\tests\traits\HandlesXmlTests;

final class CtcFrUBLCreditNoteProviderBuilderTest extends TestCase
{
    use HandlesXmlTests;

    private const CUSTOMIZATION_ID = 'urn:cen.eu:en16931:2017#conformant#urn.cpro.gouv.fr:1p0:extended-ctc-fr';

    public static function setUpBeforeClass(): void
    {
        static::$document = new InvoiceSuiteCtcFrUBLCreditNoteProviderBuilder(new InvoiceSuiteCtcFrUBLCreditNoteProvider());
    }

    public function testHasCurrentDocumentProvider(): void
    {
        $this->assertTrue(static::$document->hasCurrentDocumentFormatProvider());
        $this->assertFalse(static::$document->hasNotCurrentDocumentFormatProvider());
        $this->assertInstanceOf(InvoiceSuiteCtcFrUBLCreditNoteProvider::class, static::$document->getCurrentDocumentFormatProvider());
    }

    public function testInitDocumentRootObject(): void
    {
        static::$document->initDocumentRootObject();

        $this->assertInstanceOf(CreditNote::class, static::$document->getDocumentRootObject());
    }

    /**
     * The provider supplies no business process, so BT-23 must be absent from the document
     * instead of being emitted as an empty cbc:ProfileID element
     */
    public function testDocumentProfileOmitsBusinessProcess(): void
    {
        // Establish the state this test is about, so it does not depend on the order in
        // which PHPUnit runs the methods sharing static::$document
        static::$document->initDocumentRootObject();

        $this->assertXPathValue('/ns:CreditNote/cbc:CustomizationID', self::CUSTOMIZATION_ID);
        $this->assertXPathNotExists('(/ns:CreditNote/cbc:CustomizationID)[2]');
        $this->assertXPathNotExists('/ns:CreditNote/cbc:ProfileID');
    }

    /**
     * Building a document without a business process is a legitimate state here, so it must not
     * raise a warning in the message bag
     */
    public function testInitDocumentRootObjectRaisesNoWarning(): void
    {
        $this->assertTrue(static::$document->hasInfoMessagesInMessageBag());
        $this->assertFalse(static::$document->hasWarningMessagesInMessageBag());
        $this->assertFalse(static::$document->hasErrorMessagesInMessageBag());
    }

    public function testSetContextParameterWritesBusinessProcess(): void
    {
        static::$document->setContextParameter(self::CUSTOMIZATION_ID, 'B1');

        $this->assertXPathValue('/ns:CreditNote/cbc:ProfileID', 'B1');
        $this->assertXPathNotExists('(/ns:CreditNote/cbc:ProfileID)[2]');
        $this->assertXPathValue('/ns:CreditNote/cbc:CustomizationID', self::CUSTOMIZATION_ID);
        $this->assertXPathNotExists('(/ns:CreditNote/cbc:CustomizationID)[2]');
    }

    public function testSetContextParameterClearsBusinessProcess(): void
    {
        static::$document->setContextParameter(self::CUSTOMIZATION_ID, 'S1');

        $this->assertXPathValue('/ns:CreditNote/cbc:ProfileID', 'S1');

        static::$document->setContextParameter(self::CUSTOMIZATION_ID, '');

        $this->assertXPathNotExists('/ns:CreditNote/cbc:ProfileID');
        $this->assertXPathValue('/ns:CreditNote/cbc:CustomizationID', self::CUSTOMIZATION_ID);
    }

    /**
     * UBL-CR-026: a CTC-FR document must not carry the BillingReference DocumentTypeCode,
     * which is what 'AllowInvoiceDocumentReferenceDocumentType' => false suppresses
     */
    public function testDocumentInvoiceReferenceCarriesNoDocumentTypeCode(): void
    {
        static::$document->addDocumentInvoiceReference('REF-1', new DateTime('2026-01-10'), '380');

        $this->assertXPathValue('/ns:CreditNote/cac:BillingReference/cac:InvoiceDocumentReference/cbc:ID', 'REF-1');
        $this->assertXPathNotExists('/ns:CreditNote/cac:BillingReference/cac:InvoiceDocumentReference/cbc:DocumentTypeCode');
    }

    /**
     * EXT-FR-FE-197, the date of the purchase order reference BT-13, which AFNOR XP Z12-012
     * defines for EXTENDED FR only and maps to cac:OrderReference/cbc:IssueDate. It is not to be
     * confused with BT-2, the invoice issue date, which is the cbc:IssueDate on the document root.
     * 'AllowBuyerOrderReferenceIssueDate' => true is what enables it.
     */
    public function testDocumentBuyerOrderReferenceCarriesTheIssueDate(): void
    {
        static::$document->setDocumentDate(new DateTime('2026-01-15'));
        static::$document->setDocumentBuyerOrderReference('BO-1', new DateTime('2026-01-05'));

        $this->assertXPathValue('/ns:CreditNote/cac:OrderReference/cbc:ID', 'BO-1');
        $this->assertXPathValue('/ns:CreditNote/cac:OrderReference/cbc:IssueDate', '2026-01-05');

        // BT-2 is a different element carrying a different date: the cbc:IssueDate sitting on
        // the document root, not the one inside cac:OrderReference
        $this->assertXPathValue('/ns:CreditNote/cbc:IssueDate', '2026-01-15');

        static::$document->setDocumentSellerOrderReference('SO-1');

        $this->disableRenderXmlContent();

        $this->assertXPathValue('/ns:CreditNote/cac:OrderReference/cbc:ID', 'BO-1');
        $this->assertXPathValue('/ns:CreditNote/cac:OrderReference/cbc:IssueDate', '2026-01-05');
        $this->assertXPathValue('/ns:CreditNote/cac:OrderReference/cbc:SalesOrderID', 'SO-1');

        static::$document->setDocumentSellerOrderReference();

        $this->disableRenderXmlContent();

        $this->assertXPathValue('/ns:CreditNote/cac:OrderReference/cbc:ID', 'BO-1');
        $this->assertXPathValue('/ns:CreditNote/cac:OrderReference/cbc:IssueDate', '2026-01-05');
        $this->assertXPathNotExists('/ns:CreditNote/cac:OrderReference/cbc:SalesOrderID');
    }

    public function testDocumentBuyerOrderReferenceIssueDateRoundTrip(): void
    {
        $documentBuilder = InvoiceSuiteDocumentBuilder::createByProviderUniqueId(InvoiceSuiteBuiltInProviders::CTC_FR_UBL_CREDIT_NOTE);
        $documentBuilder->setDocumentNo('A-2026-000001');
        $documentBuilder->setDocumentDate(new DateTime('2026-01-15'));
        $documentBuilder->setDocumentBuyerOrderReference('BO-1', new DateTime('2026-01-05'));

        $documentReader = $documentBuilder->copyToReader();

        $this->assertTrue($documentReader->firstDocumentBuyerOrderReference());

        $documentReader->getDocumentBuyerOrderReference($newReferenceNumber, $newReferenceDate);

        $this->assertSame('BO-1', $newReferenceNumber);
        $this->assertInstanceOf(DateTimeInterface::class, $newReferenceDate);
        $this->assertSame('20260105', $newReferenceDate->format('Ymd'));
    }

    public function testBuildAndDetectRoundTrip(): void
    {
        $documentBuilder = InvoiceSuiteDocumentBuilder::createByProviderUniqueId(InvoiceSuiteBuiltInProviders::CTC_FR_UBL_CREDIT_NOTE);
        $documentBuilder->setDocumentNo('A-2026-000001');
        $documentBuilder->setDocumentDate(new DateTime('2026-01-15'));
        $documentBuilder->setDocumentCurrency('EUR');

        $documentReader = $documentBuilder->copyToReader();

        $this->assertSame('ctcfrublcreditnote', $documentReader->getCurrentDocumentFormatProvider()->getUniqueId());

        // Read the document back through the CTC-FR reader
        $documentReader->getDocumentNo($documentNo);
        $documentReader->getDocumentCurrency($documentCurrency);

        $this->assertSame('A-2026-000001', $documentNo);
        $this->assertSame('EUR', $documentCurrency);

        $documentBuilder->setContextParameter(self::CUSTOMIZATION_ID, 'B1');

        $documentReader = $documentBuilder->copyToReader();

        $this->assertSame('ctcfrublcreditnote', $documentReader->getCurrentDocumentFormatProvider()->getUniqueId());
    }

    public function testSetProfileIdDirect(): void
    {
        static::$document->setContextParameter(self::CUSTOMIZATION_ID, 'S1');

        $this->assertXPathValue('/ns:CreditNote/cbc:CustomizationID', self::CUSTOMIZATION_ID);
        $this->assertXPathValue('/ns:CreditNote/cbc:ProfileID', 'S1');

        static::$document->setContextParameterProfileID('B1');

        $this->assertXPathValue('/ns:CreditNote/cbc:CustomizationID', self::CUSTOMIZATION_ID);
        $this->assertXPathValue('/ns:CreditNote/cbc:ProfileID', 'B1');

        static::$document->setContextParameterProfileID('');

        $this->assertXPathValue('/ns:CreditNote/cbc:CustomizationID', self::CUSTOMIZATION_ID);
        $this->assertXPathNotExists('/ns:CreditNote/cbc:ProfileID');
    }

    public function testSetAddDocumentBuyerRequisitioner(): void
    {
        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentBuyerRequisitionerName('Requisitioner Name');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentBuyerRequisitionerName('Requisitioner Name');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentBuyerRequisitionerDescription('Requisitioner Description');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentBuyerRequisitionerDescription('Requisitioner Description');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentBuyerRequisitionerRoleCode('BY');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentBuyerRequisitionerRoleCode('BY');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentBuyerRequisitionerId('Requisitioner ID');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentBuyerRequisitionerId('Requisitioner ID');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentBuyerRequisitionerGlobalId('4000001000012', '0160');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentBuyerRequisitionerGlobalId('4000001000012', '0160');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentBuyerRequisitionerTaxRegistration('VA', 'DE123456789');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentBuyerRequisitionerTaxRegistration('VA', 'DE123456789');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentBuyerRequisitionerAddress('Address line 1', 'Address line 2', 'Address line 3', '12345', 'City', 'DE', 'Region');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentBuyerRequisitionerAddress('Address line 1', 'Address line 2', 'Address line 3', '12345', 'City', 'DE', 'Region');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentBuyerRequisitionerLegalOrganisation('0002', '123456789', 'Requisitioner Organisation');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentBuyerRequisitionerLegalOrganisation('0002', '123456789', 'Requisitioner Organisation');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentBuyerRequisitionerContact('Contact Person', 'Department', '+49123456', '+49123457', 'user@somewhere.all');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentBuyerRequisitionerContact('Contact Person', 'Department', '+49123456', '+49123457', 'user@somewhere.all');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentBuyerRequisitionerCommunication('EM', 'user@somewhere.all');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentBuyerRequisitionerCommunication('EM', 'user@somewhere.all');
        });
    }

    public function testSetAddDocumentPositionBuyerRequisitioner(): void
    {
        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentPositionBuyerRequisitionerName('Requisitioner Name');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentPositionBuyerRequisitionerName('Requisitioner Name');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentPositionBuyerRequisitionerDescription('Requisitioner Description');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentPositionBuyerRequisitionerDescription('Requisitioner Description');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentPositionBuyerRequisitionerRoleCode('BY');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentPositionBuyerRequisitionerRoleCode('BY');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentPositionBuyerRequisitionerId('Requisitioner ID');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentPositionBuyerRequisitionerId('Requisitioner ID');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentPositionBuyerRequisitionerGlobalId('4000001000012', '0160');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentPositionBuyerRequisitionerGlobalId('4000001000012', '0160');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentPositionBuyerRequisitionerTaxRegistration('VA', 'DE123456789');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentPositionBuyerRequisitionerTaxRegistration('VA', 'DE123456789');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentPositionBuyerRequisitionerAddress('Address line 1', 'Address line 2', 'Address line 3', '12345', 'City', 'DE', 'Region');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentPositionBuyerRequisitionerAddress('Address line 1', 'Address line 2', 'Address line 3', '12345', 'City', 'DE', 'Region');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentPositionBuyerRequisitionerLegalOrganisation('0002', '123456789', 'Requisitioner Organisation');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentPositionBuyerRequisitionerLegalOrganisation('0002', '123456789', 'Requisitioner Organisation');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentPositionBuyerRequisitionerContact('Contact Person', 'Department', '+49123456', '+49123457', 'user@somewhere.all');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentPositionBuyerRequisitionerContact('Contact Person', 'Department', '+49123456', '+49123457', 'user@somewhere.all');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentPositionBuyerRequisitionerCommunication('EM', 'user@somewhere.all');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentPositionBuyerRequisitionerCommunication('EM', 'user@somewhere.all');
        });
    }

    public function testSetAddDocumentPositionNetPriceTax(): void
    {
        static::$document->addDocumentPosition('1');

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentPositionNetPriceTax('S', 'VAT', 1.0, 19.0, 'reason', 'reasoncode');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentPositionNetPriceTax('S', 'VAT', 1.0, 19.0, 'reason', 'reasoncode');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentPositionNetPriceTax();
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentPositionNetPriceTax();
        });

        static::$document->setDocumentPositionNetPrice(3.0, 2.0, 'C62');

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentPositionNetPriceTax('S', 'VAT', 1.0, 19.0, 'reason', 'reasoncode');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentPositionNetPriceTax('S', 'VAT', 1.0, 19.0, 'reason', 'reasoncode');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentPositionNetPriceTax('E', 'VAT', 0.0, 0.0, 'Tax exempt', 'VATEX-EU-132');
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->setDocumentPositionNetPriceTax();
        });

        $this->assertXmlWasNotChanged(static function (): void {
            static::$document->addDocumentPositionNetPriceTax();
        });
    }
}
