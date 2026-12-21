<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\tests\testcases\documentreadbuild;

use DateTimeInterface;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteAddressDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteAllowanceChargeDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteCommunicationDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteContactDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteDateRangeDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteDocumentHeaderDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteDocumentPositionDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteIdDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteMeasureDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteNoteDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteOrganisationDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePartyDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePaymentMeanDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePaymentTermDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePriceGrossDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePriceNetDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteProductCharacteristicDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteProductClassificationDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteProductDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteProjectDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteQuantityDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteReferenceDocumentDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteReferenceDocumentExtDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteReferenceDocumentLineDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteSummationDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitesummationLineDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteTaxDTO;
use horstoeko\invoicesuite\InvoiceSuiteDocumentBuilder;
use horstoeko\invoicesuite\InvoiceSuiteDocumentReader;
use horstoeko\invoicesuite\tests\TestCase;
use horstoeko\invoicesuite\utils\InvoiceSuiteAttachment;
use horstoeko\invoicesuite\utils\InvoiceSuitePathUtils;

final class XRechnungCIIInvoiceReaderTest extends TestCase
{
    /**
     * The reader
     *
     * @var InvoiceSuiteDocumentReader
     */
    private static $document;

    public static function setUpBeforeClass(): void
    {
        static::$document = InvoiceSuiteDocumentReader::createFromFile(
            InvoiceSuitePathUtils::combinePathWithFile(
                InvoiceSuitePathUtils::combineAllPaths(__DIR__, '..', '..', 'assets'),
                '02_technical_xml_zffx_xrechnung.xml'
            )
        );
    }

    public function testDocumentCurrentFormatProvider(): void
    {
        $this->assertInstanceOf(InvoiceSuiteDocumentReader::class, static::$document);
        $this->assertSame('xrechnungcii', static::$document->getCurrentDocumentFormatProvider()->getUniqueId());
    }

    public function testGetDocumentNo(): void
    {
        static::$document->getDocumentNo($newDocumentNo);

        $this->assertSame('2025-04-000001', $newDocumentNo);
    }

    public function testGetDocumentType(): void
    {
        static::$document->getDocumentType($newDocumentType);

        $this->assertSame('380', $newDocumentType);
    }

    public function testGetDocumentDescription(): void
    {
        static::$document->getDocumentDescription($newDocumentDescription);

        $this->assertNull($newDocumentDescription);
    }

    public function testGetDocumentLanguage(): void
    {
        static::$document->getDocumentLanguage($newDocumentLanguage);

        $this->assertNull($newDocumentLanguage);
    }

    public function testGetDocumentDate(): void
    {
        static::$document->getDocumentDate($newDocumentDate);

        $this->assertInstanceOf(DateTimeInterface::class, $newDocumentDate);
        $this->assertSame('19700101', $newDocumentDate?->format('Ymd'));
    }

    public function testGetDocumentCompleteDate(): void
    {
        static::$document->getDocumentCompleteDate($newCompleteDate);

        $this->assertNotInstanceOf(DateTimeInterface::class, $newCompleteDate);
    }

    public function testGetDocumentCurrency(): void
    {
        static::$document->getDocumentCurrency($newDocumentCurrency);

        $this->assertSame('EUR', $newDocumentCurrency);
    }

    public function testGetDocumentTaxCurrency(): void
    {
        static::$document->getDocumentTaxCurrency($newDocumentTaxCurrency);

        $this->assertSame('GBP', $newDocumentTaxCurrency);
    }

    public function testGetDocumentIsCopy(): void
    {
        static::$document->getDocumentIsCopy($newDocumentIsCopy);

        $this->assertNull($newDocumentIsCopy);
    }

    public function testGetDocumentIsTest(): void
    {
        static::$document->getDocumentIsTest($newDocumentIsTest);

        $this->assertNull($newDocumentIsTest);
    }

    public function testFirstNextGetDocumentNote(): void
    {
        $this->assertTrue(static::$document->firstDocumentNote());

        static::$document->getDocumentNote($newContent, $newContentCode, $newSubjectCode);

        $this->assertSame('Some content', $newContent);
        $this->assertNull($newContentCode);
        $this->assertSame('SC00', $newSubjectCode);

        $this->assertTrue(static::$document->nextDocumentNote());

        static::$document->getDocumentNote($newContent, $newContentCode, $newSubjectCode);

        $this->assertSame('Some other content', $newContent);
        $this->assertNull($newContentCode);
        $this->assertSame('SC99', $newSubjectCode);

        $this->assertFalse(static::$document->nextDocumentNote());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentNote($newContent, $newContentCode, $newSubjectCode);
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentBillingPeriod(): void
    {
        $this->assertTrue(static::$document->firstDocumentBillingPeriod());

        static::$document->getDocumentBillingPeriod($newStartDate, $newEndDate, $newDescription);

        $this->assertSame('19700101', $newStartDate?->format('Ymd'));
        $this->assertSame('19700131', $newEndDate?->format('Ymd'));
        $this->assertNull($newDescription);

        $this->assertFalse(static::$document->nextDocumentBillingPeriod());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBillingPeriod($newStartDate, $newEndDate, $newDescription);
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentPostingReference(): void
    {
        $this->assertTrue(static::$document->firstDocumentPostingReference());

        static::$document->getDocumentPostingReference($newType, $newAccountId);

        $this->assertNull($newType);
        $this->assertSame('PREF-1', $newAccountId);

        $this->assertFalse(static::$document->nextDocumentPostingReference());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentPostingReference($newType, $newAccountId);
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentSellerOrderReference(): void
    {
        $this->assertTrue(static::$document->firstDocumentSellerOrderReference());

        static::$document->getDocumentSellerOrderReference($newReferenceNumber, $newReferenceDate);

        $this->assertSame('SO-1', $newReferenceNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);

        $this->assertFalse(static::$document->nextDocumentSellerOrderReference());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSellerOrderReference($newReferenceNumber, $newReferenceDate);
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentBuyerOrderReference(): void
    {
        $this->assertTrue(static::$document->firstDocumentBuyerOrderReference());

        static::$document->getDocumentBuyerOrderReference($newReferenceNumber, $newReferenceDate);

        $this->assertSame('BO-1', $newReferenceNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);

        $this->assertFalse(static::$document->nextDocumentBuyerOrderReference());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerOrderReference($newReferenceNumber, $newReferenceDate);
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentQuotationReference(): void
    {
        $this->assertFalse(static::$document->firstDocumentQuotationReference());

        static::$document->getDocumentQuotationReference($newReferenceNumber, $newReferenceDate);

        $this->assertNull($newReferenceNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);

        $this->assertFalse(static::$document->nextDocumentQuotationReference());
    }

    public function testFirstNextGetDocumentContractReference(): void
    {
        $this->assertTrue(static::$document->firstDocumentContractReference());

        static::$document->getDocumentContractReference($newReferenceNumber, $newReferenceDate);

        $this->assertSame('CON-1', $newReferenceNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);

        $this->assertFalse(static::$document->nextDocumentContractReference());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentContractReference($newReferenceNumber, $newReferenceDate);
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentAdditionalReference(): void
    {
        $this->assertTrue(static::$document->firstDocumentAdditionalReference());

        static::$document->getDocumentAdditionalReference(
            $newReferenceNumber,
            $newReferenceDate,
            $newTypeCode,
            $newReferenceTypeCode,
            $newDescription,
            $newInvoiceSuiteAttachment
        );

        $this->assertSame('ADD-1', $newReferenceNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);
        $this->assertSame('typecode', $newTypeCode);
        $this->assertSame('reftypecode', $newReferenceTypeCode);
        $this->assertSame('description', $newDescription);
        $this->assertNotInstanceOf(InvoiceSuiteAttachment::class, $newInvoiceSuiteAttachment);

        $this->assertTrue(static::$document->nextDocumentAdditionalReference());

        static::$document->getDocumentAdditionalReference(
            $newReferenceNumber,
            $newReferenceDate,
            $newTypeCode,
            $newReferenceTypeCode,
            $newDescription,
            $newInvoiceSuiteAttachment
        );

        $this->assertSame('ADD-2', $newReferenceNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);
        $this->assertSame('typecode2', $newTypeCode);
        $this->assertSame('reftypecode2', $newReferenceTypeCode);
        $this->assertSame('description2', $newDescription);
        $this->assertNotInstanceOf(InvoiceSuiteAttachment::class, $newInvoiceSuiteAttachment);

        $this->assertFalse(static::$document->nextDocumentAdditionalReference());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentAdditionalReference(
                $newReferenceNumber,
                $newReferenceDate,
                $newTypeCode,
                $newReferenceTypeCode,
                $newDescription,
                $newInvoiceSuiteAttachment
            );
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentInvoiceReference(): void
    {
        $this->assertTrue(static::$document->firstDocumentInvoiceReference());

        static::$document->getDocumentInvoiceReference($newReferenceNumber, $newReferenceDate, $newTypeCode);

        $this->assertSame('INVREF-1', $newReferenceNumber);
        $this->assertSame('19700101', $newReferenceDate?->format('Ymd'));
        $this->assertNull($newTypeCode);

        $this->assertTrue(static::$document->nextDocumentInvoiceReference());

        static::$document->getDocumentInvoiceReference($newReferenceNumber, $newReferenceDate, $newTypeCode);

        $this->assertSame('INVREF-2', $newReferenceNumber);
        $this->assertSame('19700102', $newReferenceDate?->format('Ymd'));
        $this->assertNull($newTypeCode);

        $this->assertFalse(static::$document->nextDocumentInvoiceReference());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentInvoiceReference($newReferenceNumber, $newReferenceDate, $newTypeCode);
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentProjectReference(): void
    {
        $this->assertTrue(static::$document->firstDocumentProjectReference());

        static::$document->getDocumentProjectReference($newReferenceNumber, $newName);

        $this->assertSame('PROJECT-1', $newReferenceNumber);
        $this->assertSame('Project 1', $newName);

        $this->assertFalse(static::$document->nextDocumentProjectReference());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentProjectReference($newReferenceNumber, $newName);
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentUltimateCustomerOrderReference(): void
    {
        $this->assertFalse(static::$document->firstDocumentUltimateCustomerOrderReference());

        static::$document->getDocumentUltimateCustomerOrderReference($newReferenceNumber, $newReferenceDate);

        $this->assertNull($newReferenceNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);

        $this->assertFalse(static::$document->nextDocumentUltimateCustomerOrderReference());

        static::$document->getDocumentUltimateCustomerOrderReference($newReferenceNumber, $newReferenceDate);

        $this->assertNull($newReferenceNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);

        $this->assertFalse(static::$document->nextDocumentUltimateCustomerOrderReference());
    }

    public function testFirstNextGetDocumentDespatchAdviceReference(): void
    {
        $this->assertTrue(static::$document->firstDocumentDespatchAdviceReference());

        static::$document->getDocumentDespatchAdviceReference($newReferenceNumber, $newReferenceDate);

        $this->assertSame('DESPADV-1', $newReferenceNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);

        $this->assertFalse(static::$document->nextDocumentDespatchAdviceReference());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentDespatchAdviceReference($newReferenceNumber, $newReferenceDate);
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentReceivingAdviceReference(): void
    {
        $this->assertTrue(static::$document->firstDocumentReceivingAdviceReference());

        static::$document->getDocumentReceivingAdviceReference($newReferenceNumber, $newReferenceDate);

        $this->assertSame('RECADV-1', $newReferenceNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);

        $this->assertFalse(static::$document->nextDocumentReceivingAdviceReference());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentReceivingAdviceReference($newReferenceNumber, $newReferenceDate);
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentDeliveryNoteReference(): void
    {
        $this->assertFalse(static::$document->firstDocumentDeliveryNoteReference());

        static::$document->getDocumentDeliveryNoteReference($newReferenceNumber, $newReferenceDate);

        $this->assertNull($newReferenceNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);

        $this->assertFalse(static::$document->nextDocumentDeliveryNoteReference());
    }

    public function testGetDocumentSupplyChainEvent(): void
    {
        static::$document->getDocumentSupplyChainEvent($newDate);

        $this->assertSame('19700101', $newDate?->format('Ymd'));
    }

    public function testGetDocumentBuyerReference(): void
    {
        static::$document->getDocumentBuyerReference($newBuyerReference);

        $this->assertSame('LEITWEGID', $newBuyerReference);
    }

    public function testGetDocumentDeliveryTerms(): void
    {
        static::$document->getDocumentDeliveryTerms($newCode);

        $this->assertNull($newCode);
    }

    public function testDocumentSeller(): void
    {
        // Name

        static::$document->getDocumentSellerName($newName);

        $this->assertSame('Lieferant GmbH', $newName);

        // Description

        static::$document->getDocumentSellerDescription($newDescription);

        $this->assertSame('Lieferant GmbH Description', $newDescription);

        // Role code

        static::$document->getDocumentSellerRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        // ID

        $this->assertTrue(static::$document->firstDocumentSellerId());

        static::$document->getDocumentSellerId($newId);

        $this->assertSame('0815-4711', $newId);

        $this->assertTrue(static::$document->nextDocumentSellerId());

        static::$document->getDocumentSellerId($newId);

        $this->assertSame('0815-4712', $newId);

        $this->assertFalse(static::$document->nextDocumentSellerId());

        // Global ID

        $this->assertTrue(static::$document->firstDocumentSellerGlobalId());

        static::$document->getDocumentSellerGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('11111', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertTrue(static::$document->nextDocumentSellerGlobalId());

        static::$document->getDocumentSellerGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('22222', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentSellerGlobalId());

        // Tax Registration

        $this->assertTrue(static::$document->firstDocumentSellerTaxRegistration());

        static::$document->getDocumentSellerTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('893489787987', $newTaxRegistrationId);
        $this->assertSame('VA', $newTaxRegistrationType);

        $this->assertTrue(static::$document->nextDocumentSellerTaxRegistration());

        static::$document->getDocumentSellerTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('893489787987-X', $newTaxRegistrationId);
        $this->assertSame('FC', $newTaxRegistrationType);

        $this->assertTrue(static::$document->nextDocumentSellerTaxRegistration());

        static::$document->getDocumentSellerTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('893489787987-AA', $newTaxRegistrationId);
        $this->assertSame('VA', $newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentSellerTaxRegistration());

        // Address

        $this->assertTrue(static::$document->firstDocumentSellerAddress());

        static::$document->getDocumentSellerAddress(
            $newAddressLine1,
            $newAddressLine2,
            $newAddressLine3,
            $newPostcode,
            $newCity,
            $newCountryId,
            $newSubDivision
        );

        $this->assertSame('Line 1', $newAddressLine1);
        $this->assertSame('Line 2', $newAddressLine2);
        $this->assertSame('Line 3', $newAddressLine3);
        $this->assertSame('06108', $newPostcode);
        $this->assertSame('City', $newCity);
        $this->assertSame('DE', $newCountryId);
        $this->assertSame('Bavaria', $newSubDivision);

        $this->assertFalse(static::$document->nextDocumentSellerAddress());

        // Legal Organisation

        $this->assertTrue(static::$document->firstDocumentSellerLegalOrganisation());

        static::$document->getDocumentSellerLegalOrganisation($newType, $newId, $newName);

        $this->assertSame('8884', $newType);
        $this->assertSame('3874837489237', $newId);
        $this->assertSame('Lieferant AG', $newName);

        $this->assertFalse(static::$document->nextDocumentSellerLegalOrganisation());

        // Contact

        $this->assertTrue(static::$document->firstDocumentSellerContact());

        static::$document->getDocumentSellerContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertSame('Horst Meier', $newPersonName);
        $this->assertSame('Buchhaltung', $newDepartmentName);
        $this->assertSame('0815-4711', $newPhoneNumber);
        $this->assertNull($newFaxNumber);
        $this->assertSame('horst.meier@lieferant.de', $newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentSellerContact());

        // Communication

        $this->assertTrue(static::$document->firstDocumentSellerCommunication());

        static::$document->getDocumentSellerCommunication($newType, $newUri);

        $this->assertSame('EM', $newType);
        $this->assertSame('info@lieferant.de', $newUri);

        $this->assertFalse(static::$document->nextDocumentSellerCommunication());

        // Finals

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSellerId($newId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSellerGlobalId($newGlobalId, $newGlobalIdType);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSellerTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSellerAddress(
                $newAddressLine1,
                $newAddressLine2,
                $newAddressLine3,
                $newPostcode,
                $newCity,
                $newCountryId,
                $newSubDivision
            );
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSellerLegalOrganisation($newType, $newId, $newName);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSellerContact(
                $newPersonName,
                $newDepartmentName,
                $newPhoneNumber,
                $newFaxNumber,
                $newEmailAddress
            );
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSellerCommunication($newType, $newUri);
        }, '/Undefined (array key|index)/');
    }

    public function testDocumentBuyer(): void
    {
        // Name

        static::$document->getDocumentBuyerName($newName);

        $this->assertSame('Kunde GmbH', $newName);

        // Description

        static::$document->getDocumentBuyerDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentBuyerRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        // ID

        $this->assertTrue(static::$document->firstDocumentBuyerId());

        static::$document->getDocumentBuyerId($newId);

        $this->assertSame('0815-4711', $newId);

        $this->assertFalse(static::$document->nextDocumentBuyerId());

        // Global ID

        $this->assertTrue(static::$document->firstDocumentBuyerGlobalId());

        static::$document->getDocumentBuyerGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('11111', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertTrue(static::$document->nextDocumentBuyerGlobalId());

        static::$document->getDocumentBuyerGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('22222', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentBuyerGlobalId());

        // Tax Registration

        $this->assertTrue(static::$document->firstDocumentBuyerTaxRegistration());

        static::$document->getDocumentBuyerTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('893489787987', $newTaxRegistrationId);
        $this->assertSame('VA', $newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentBuyerTaxRegistration());

        // Address

        $this->assertTrue(static::$document->firstDocumentBuyerAddress());

        static::$document->getDocumentBuyerAddress(
            $newAddressLine1,
            $newAddressLine2,
            $newAddressLine3,
            $newPostcode,
            $newCity,
            $newCountryId,
            $newSubDivision
        );

        $this->assertSame('Line 1', $newAddressLine1);
        $this->assertSame('Line 2', $newAddressLine2);
        $this->assertSame('Line 3', $newAddressLine3);
        $this->assertSame('06108', $newPostcode);
        $this->assertSame('City', $newCity);
        $this->assertSame('DE', $newCountryId);
        $this->assertSame('Bavaria', $newSubDivision);

        $this->assertFalse(static::$document->nextDocumentBuyerAddress());

        // Legal Organisation

        $this->assertTrue(static::$document->firstDocumentBuyerLegalOrganisation());

        static::$document->getDocumentBuyerLegalOrganisation($newType, $newId, $newName);

        $this->assertSame('8884', $newType);
        $this->assertSame('3874837489237', $newId);
        $this->assertSame('Kunde AG', $newName);

        $this->assertFalse(static::$document->nextDocumentBuyerLegalOrganisation());

        // Contact

        $this->assertTrue(static::$document->firstDocumentBuyerContact());

        static::$document->getDocumentBuyerContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertSame('Horst Meier', $newPersonName);
        $this->assertSame('Buchhaltung', $newDepartmentName);
        $this->assertSame('0815-4711', $newPhoneNumber);
        $this->assertNull($newFaxNumber);
        $this->assertSame('horst.meier@kunde.de', $newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentBuyerContact());

        // Communication

        $this->assertTrue(static::$document->firstDocumentBuyerCommunication());

        static::$document->getDocumentBuyerCommunication($newType, $newUri);

        $this->assertSame('EM', $newType);
        $this->assertSame('info@kunde.de', $newUri);

        $this->assertFalse(static::$document->nextDocumentBuyerCommunication());

        // Finals

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerId($newId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerGlobalId($newGlobalId, $newGlobalIdType);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerAddress(
                $newAddressLine1,
                $newAddressLine2,
                $newAddressLine3,
                $newPostcode,
                $newCity,
                $newCountryId,
                $newSubDivision
            );
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerLegalOrganisation($newType, $newId, $newName);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerContact(
                $newPersonName,
                $newDepartmentName,
                $newPhoneNumber,
                $newFaxNumber,
                $newEmailAddress
            );
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerCommunication($newType, $newUri);
        }, '/Undefined (array key|index)/');
    }

    public function testDocumentBuyerRequisitioner(): void
    {
        // Name

        static::$document->getDocumentBuyerRequisitionerName($newName);

        $this->assertNull($newName);

        // Description

        static::$document->getDocumentBuyerRequisitionerDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentBuyerRequisitionerRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        // ID

        $this->assertFalse(static::$document->firstDocumentBuyerRequisitionerId());

        static::$document->getDocumentBuyerRequisitionerId($newId);

        $this->assertNull($newId);

        $this->assertFalse(static::$document->nextDocumentBuyerRequisitionerId());

        // Global ID

        $this->assertFalse(static::$document->firstDocumentBuyerRequisitionerGlobalId());

        static::$document->getDocumentBuyerRequisitionerGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentBuyerRequisitionerGlobalId());

        static::$document->getDocumentBuyerRequisitionerGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentBuyerRequisitionerGlobalId());

        // Tax Registration

        $this->assertFalse(static::$document->firstDocumentBuyerRequisitionerTaxRegistration());

        static::$document->getDocumentBuyerRequisitionerTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertNull($newTaxRegistrationId);
        $this->assertNull($newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentBuyerRequisitionerTaxRegistration());

        // Address

        $this->assertFalse(static::$document->firstDocumentBuyerRequisitionerAddress());

        static::$document->getDocumentBuyerRequisitionerAddress(
            $newAddressLine1,
            $newAddressLine2,
            $newAddressLine3,
            $newPostcode,
            $newCity,
            $newCountryId,
            $newSubDivision
        );

        $this->assertNull($newAddressLine1);
        $this->assertNull($newAddressLine2);
        $this->assertNull($newAddressLine3);
        $this->assertNull($newPostcode);
        $this->assertNull($newCity);
        $this->assertNull($newCountryId);
        $this->assertNull($newSubDivision);

        $this->assertFalse(static::$document->nextDocumentBuyerRequisitionerAddress());

        // Legal Organisation

        $this->assertFalse(static::$document->firstDocumentBuyerRequisitionerLegalOrganisation());

        static::$document->getDocumentBuyerRequisitionerLegalOrganisation($newType, $newId, $newName);

        $this->assertNull($newType);
        $this->assertNull($newId);
        $this->assertNull($newName);

        $this->assertFalse(static::$document->nextDocumentBuyerRequisitionerLegalOrganisation());

        // Contact

        $this->assertFalse(static::$document->firstDocumentBuyerRequisitionerContact());

        static::$document->getDocumentBuyerRequisitionerContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertNull($newPersonName);
        $this->assertNull($newDepartmentName);
        $this->assertNull($newPhoneNumber);
        $this->assertNull($newFaxNumber);
        $this->assertNull($newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentBuyerRequisitionerContact());

        // Communication

        $this->assertFalse(static::$document->firstDocumentBuyerRequisitionerCommunication());

        static::$document->getDocumentBuyerRequisitionerCommunication($newType, $newUri);

        $this->assertNull($newType);
        $this->assertNull($newUri);

        $this->assertFalse(static::$document->nextDocumentBuyerRequisitionerCommunication());
    }

    public function testDocumentSellerTaxRepresentative(): void
    {
        // Name

        static::$document->getDocumentSellerTaxRepresentativeName($newName);

        $this->assertSame('Tax GmbH', $newName);

        // Description

        static::$document->getDocumentSellerTaxRepresentativeDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentSellerTaxRepresentativeRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        // ID

        $this->assertFalse(static::$document->firstDocumentSellerTaxRepresentativeId());

        static::$document->getDocumentSellerTaxRepresentativeId($newId);

        $this->assertNull($newId);

        $this->assertFalse(static::$document->nextDocumentSellerTaxRepresentativeId());

        // Global ID

        $this->assertFalse(static::$document->firstDocumentSellerTaxRepresentativeGlobalId());

        static::$document->getDocumentSellerTaxRepresentativeGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentSellerTaxRepresentativeGlobalId());

        static::$document->getDocumentSellerTaxRepresentativeGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentSellerTaxRepresentativeGlobalId());

        // Tax Registration

        $this->assertTrue(static::$document->firstDocumentSellerTaxRepresentativeTaxRegistration());

        static::$document->getDocumentSellerTaxRepresentativeTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('893489787987', $newTaxRegistrationId);
        $this->assertSame('VA', $newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentSellerTaxRepresentativeTaxRegistration());

        // Address

        $this->assertTrue(static::$document->firstDocumentSellerTaxRepresentativeAddress());

        static::$document->getDocumentSellerTaxRepresentativeAddress(
            $newAddressLine1,
            $newAddressLine2,
            $newAddressLine3,
            $newPostcode,
            $newCity,
            $newCountryId,
            $newSubDivision
        );

        $this->assertSame('Line 1', $newAddressLine1);
        $this->assertSame('Line 2', $newAddressLine2);
        $this->assertSame('Line 3', $newAddressLine3);
        $this->assertSame('06108', $newPostcode);
        $this->assertSame('City', $newCity);
        $this->assertSame('DE', $newCountryId);
        $this->assertSame('Bavaria', $newSubDivision);

        $this->assertFalse(static::$document->nextDocumentSellerTaxRepresentativeAddress());

        // Legal Organisation

        $this->assertFalse(static::$document->firstDocumentSellerTaxRepresentativeLegalOrganisation());

        static::$document->getDocumentSellerTaxRepresentativeLegalOrganisation($newType, $newId, $newName);

        $this->assertNull($newType);
        $this->assertNull($newId);
        $this->assertNull($newName);

        $this->assertFalse(static::$document->nextDocumentSellerTaxRepresentativeLegalOrganisation());

        // Contact

        $this->assertFalse(static::$document->firstDocumentSellerTaxRepresentativeContact());

        static::$document->getDocumentSellerTaxRepresentativeContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertNull($newPersonName);
        $this->assertNull($newDepartmentName);
        $this->assertNull($newPhoneNumber);
        $this->assertNull($newFaxNumber);
        $this->assertNull($newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentSellerTaxRepresentativeContact());

        // Communication

        $this->assertFalse(static::$document->firstDocumentSellerTaxRepresentativeCommunication());

        static::$document->getDocumentSellerTaxRepresentativeCommunication($newType, $newUri);

        $this->assertNull($newType);
        $this->assertNull($newUri);

        $this->assertFalse(static::$document->nextDocumentSellerTaxRepresentativeCommunication());
    }

    public function testDocumentBuyerTaxRepresentative(): void
    {
        // Name

        static::$document->getDocumentBuyerTaxRepresentativeName($newName);

        $this->assertNull($newName);

        // Description

        static::$document->getDocumentBuyerTaxRepresentativeDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentBuyerTaxRepresentativeRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        // ID

        $this->assertFalse(static::$document->firstDocumentBuyerTaxRepresentativeId());

        static::$document->getDocumentBuyerTaxRepresentativeId($newId);

        $this->assertNull($newId);

        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeId());

        // Global ID

        $this->assertFalse(static::$document->firstDocumentBuyerTaxRepresentativeGlobalId());

        static::$document->getDocumentBuyerTaxRepresentativeGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeGlobalId());

        static::$document->getDocumentBuyerTaxRepresentativeGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeGlobalId());

        // Tax Registration

        $this->assertFalse(static::$document->firstDocumentBuyerTaxRepresentativeTaxRegistration());

        static::$document->getDocumentBuyerTaxRepresentativeTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertNull($newTaxRegistrationId);
        $this->assertNull($newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeTaxRegistration());

        // Address

        $this->assertFalse(static::$document->firstDocumentBuyerTaxRepresentativeAddress());

        static::$document->getDocumentBuyerTaxRepresentativeAddress(
            $newAddressLine1,
            $newAddressLine2,
            $newAddressLine3,
            $newPostcode,
            $newCity,
            $newCountryId,
            $newSubDivision
        );

        $this->assertNull($newAddressLine1);
        $this->assertNull($newAddressLine2);
        $this->assertNull($newAddressLine3);
        $this->assertNull($newPostcode);
        $this->assertNull($newCity);
        $this->assertNull($newCountryId);
        $this->assertNull($newSubDivision);

        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeAddress());

        // Legal Organisation

        $this->assertFalse(static::$document->firstDocumentBuyerTaxRepresentativeLegalOrganisation());

        static::$document->getDocumentBuyerTaxRepresentativeLegalOrganisation($newType, $newId, $newName);

        $this->assertNull($newType);
        $this->assertNull($newId);
        $this->assertNull($newName);

        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeLegalOrganisation());

        // Contact

        $this->assertFalse(static::$document->firstDocumentBuyerTaxRepresentativeContact());

        static::$document->getDocumentBuyerTaxRepresentativeContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertNull($newPersonName);
        $this->assertNull($newDepartmentName);
        $this->assertNull($newPhoneNumber);
        $this->assertNull($newFaxNumber);
        $this->assertNull($newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeContact());

        // Communication

        $this->assertFalse(static::$document->firstDocumentBuyerTaxRepresentativeCommunication());

        static::$document->getDocumentBuyerTaxRepresentativeCommunication($newType, $newUri);

        $this->assertNull($newType);
        $this->assertNull($newUri);

        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeCommunication());
    }

    public function testDocumentSalesAgent(): void
    {
        // Name

        static::$document->getDocumentSalesAgentName($newName);

        $this->assertNull($newName);

        // Description

        static::$document->getDocumentSalesAgentDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentSalesAgentRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        // ID

        $this->assertFalse(static::$document->firstDocumentSalesAgentId());

        static::$document->getDocumentSalesAgentId($newId);

        $this->assertNull($newId);

        $this->assertFalse(static::$document->nextDocumentSalesAgentId());

        // Global ID

        $this->assertFalse(static::$document->firstDocumentSalesAgentGlobalId());

        static::$document->getDocumentSalesAgentGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentSalesAgentGlobalId());

        static::$document->getDocumentSalesAgentGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentSalesAgentGlobalId());

        // Tax Registration

        $this->assertFalse(static::$document->firstDocumentSalesAgentTaxRegistration());

        static::$document->getDocumentSalesAgentTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertNull($newTaxRegistrationId);
        $this->assertNull($newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentSalesAgentTaxRegistration());

        // Address

        $this->assertFalse(static::$document->firstDocumentSalesAgentAddress());

        static::$document->getDocumentSalesAgentAddress(
            $newAddressLine1,
            $newAddressLine2,
            $newAddressLine3,
            $newPostcode,
            $newCity,
            $newCountryId,
            $newSubDivision
        );

        $this->assertNull($newAddressLine1);
        $this->assertNull($newAddressLine2);
        $this->assertNull($newAddressLine3);
        $this->assertNull($newPostcode);
        $this->assertNull($newCity);
        $this->assertNull($newCountryId);
        $this->assertNull($newSubDivision);

        $this->assertFalse(static::$document->nextDocumentSalesAgentAddress());

        // Legal Organisation

        $this->assertFalse(static::$document->firstDocumentSalesAgentLegalOrganisation());

        static::$document->getDocumentSalesAgentLegalOrganisation($newType, $newId, $newName);

        $this->assertNull($newType);
        $this->assertNull($newId);
        $this->assertNull($newName);

        $this->assertFalse(static::$document->nextDocumentSalesAgentLegalOrganisation());

        // Contact

        $this->assertFalse(static::$document->firstDocumentSalesAgentContact());

        static::$document->getDocumentSalesAgentContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertNull($newPersonName);
        $this->assertNull($newDepartmentName);
        $this->assertNull($newPhoneNumber);
        $this->assertNull($newFaxNumber);
        $this->assertNull($newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentSalesAgentContact());

        // Communication

        $this->assertFalse(static::$document->firstDocumentSalesAgentCommunication());

        static::$document->getDocumentSalesAgentCommunication($newType, $newUri);

        $this->assertNull($newType);
        $this->assertNull($newUri);

        $this->assertFalse(static::$document->nextDocumentSalesAgentCommunication());
    }

    public function testDocumentBuyerAgent(): void
    {
        // Name

        static::$document->getDocumentBuyerAgentName($newName);

        $this->assertNull($newName);

        // Description

        static::$document->getDocumentBuyerAgentDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentBuyerAgentRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        // ID

        $this->assertFalse(static::$document->firstDocumentBuyerAgentId());

        static::$document->getDocumentBuyerAgentId($newId);

        $this->assertNull($newId);

        $this->assertFalse(static::$document->nextDocumentBuyerAgentId());

        // Global ID

        $this->assertFalse(static::$document->firstDocumentBuyerAgentGlobalId());

        static::$document->getDocumentBuyerAgentGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentBuyerAgentGlobalId());

        static::$document->getDocumentBuyerAgentGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentBuyerAgentGlobalId());

        // Tax Registration

        $this->assertFalse(static::$document->firstDocumentBuyerAgentTaxRegistration());

        static::$document->getDocumentBuyerAgentTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertNull($newTaxRegistrationId);
        $this->assertNull($newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentBuyerAgentTaxRegistration());

        // Address

        $this->assertFalse(static::$document->firstDocumentBuyerAgentAddress());

        static::$document->getDocumentBuyerAgentAddress(
            $newAddressLine1,
            $newAddressLine2,
            $newAddressLine3,
            $newPostcode,
            $newCity,
            $newCountryId,
            $newSubDivision
        );

        $this->assertNull($newAddressLine1);
        $this->assertNull($newAddressLine2);
        $this->assertNull($newAddressLine3);
        $this->assertNull($newPostcode);
        $this->assertNull($newCity);
        $this->assertNull($newCountryId);
        $this->assertNull($newSubDivision);

        $this->assertFalse(static::$document->nextDocumentBuyerAgentAddress());

        // Legal Organisation

        $this->assertFalse(static::$document->firstDocumentBuyerAgentLegalOrganisation());

        static::$document->getDocumentBuyerAgentLegalOrganisation($newType, $newId, $newName);

        $this->assertNull($newType);
        $this->assertNull($newId);
        $this->assertNull($newName);

        $this->assertFalse(static::$document->nextDocumentBuyerAgentLegalOrganisation());

        // Contact

        $this->assertFalse(static::$document->firstDocumentBuyerAgentContact());

        static::$document->getDocumentBuyerAgentContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertNull($newPersonName);
        $this->assertNull($newDepartmentName);
        $this->assertNull($newPhoneNumber);
        $this->assertNull($newFaxNumber);
        $this->assertNull($newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentBuyerAgentContact());

        // Communication

        $this->assertFalse(static::$document->firstDocumentBuyerAgentCommunication());

        static::$document->getDocumentBuyerAgentCommunication($newType, $newUri);

        $this->assertNull($newType);
        $this->assertNull($newUri);

        $this->assertFalse(static::$document->nextDocumentBuyerAgentCommunication());
    }

    public function testDocumentProductEndUser(): void
    {
        // Name

        static::$document->getDocumentProductEndUserName($newName);

        $this->assertNull($newName);

        // Description

        static::$document->getDocumentProductEndUserDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentProductEndUserRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        // ID

        $this->assertFalse(static::$document->firstDocumentProductEndUserId());

        static::$document->getDocumentProductEndUserId($newId);

        $this->assertNull($newId);

        $this->assertFalse(static::$document->nextDocumentProductEndUserId());

        // Global ID

        $this->assertFalse(static::$document->firstDocumentProductEndUserGlobalId());

        static::$document->getDocumentProductEndUserGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentProductEndUserGlobalId());

        static::$document->getDocumentProductEndUserGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentProductEndUserGlobalId());

        // Tax Registration

        $this->assertFalse(static::$document->firstDocumentProductEndUserTaxRegistration());

        static::$document->getDocumentProductEndUserTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertNull($newTaxRegistrationId);
        $this->assertNull($newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentProductEndUserTaxRegistration());

        // Address

        $this->assertFalse(static::$document->firstDocumentProductEndUserAddress());

        static::$document->getDocumentProductEndUserAddress(
            $newAddressLine1,
            $newAddressLine2,
            $newAddressLine3,
            $newPostcode,
            $newCity,
            $newCountryId,
            $newSubDivision
        );

        $this->assertNull($newAddressLine1);
        $this->assertNull($newAddressLine2);
        $this->assertNull($newAddressLine3);
        $this->assertNull($newPostcode);
        $this->assertNull($newCity);
        $this->assertNull($newCountryId);
        $this->assertNull($newSubDivision);

        $this->assertFalse(static::$document->nextDocumentProductEndUserAddress());

        // Legal Organisation

        $this->assertFalse(static::$document->firstDocumentProductEndUserLegalOrganisation());

        static::$document->getDocumentProductEndUserLegalOrganisation($newType, $newId, $newName);

        $this->assertNull($newType);
        $this->assertNull($newId);
        $this->assertNull($newName);

        $this->assertFalse(static::$document->nextDocumentProductEndUserLegalOrganisation());

        // Contact

        $this->assertFalse(static::$document->firstDocumentProductEndUserContact());

        static::$document->getDocumentProductEndUserContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertNull($newPersonName);
        $this->assertNull($newDepartmentName);
        $this->assertNull($newPhoneNumber);
        $this->assertNull($newFaxNumber);
        $this->assertNull($newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentProductEndUserContact());

        // Communication

        $this->assertFalse(static::$document->firstDocumentProductEndUserCommunication());

        static::$document->getDocumentProductEndUserCommunication($newType, $newUri);

        $this->assertNull($newType);
        $this->assertNull($newUri);

        $this->assertFalse(static::$document->nextDocumentProductEndUserCommunication());
    }

    public function testDocumentShipTo(): void
    {
        // Name

        static::$document->getDocumentShipToName($newName);

        $this->assertSame('Ship To GmbH', $newName);

        // Description

        static::$document->getDocumentShipToDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentShipToRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        // ID

        $this->assertTrue(static::$document->firstDocumentShipToId());

        static::$document->getDocumentShipToId($newId);

        $this->assertSame('0815-4711-SH', $newId);

        $this->assertFalse(static::$document->nextDocumentShipToId());

        // Global ID

        $this->assertTrue(static::$document->firstDocumentShipToGlobalId());

        static::$document->getDocumentShipToGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('11111-SH', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertTrue(static::$document->nextDocumentShipToGlobalId());

        static::$document->getDocumentShipToGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('22222-SH', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentShipToGlobalId());

        // Tax Registration

        $this->assertFalse(static::$document->firstDocumentShipToTaxRegistration());

        static::$document->getDocumentShipToTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertNull($newTaxRegistrationId);
        $this->assertNull($newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentShipToTaxRegistration());

        // Address

        $this->assertTrue(static::$document->firstDocumentShipToAddress());

        static::$document->getDocumentShipToAddress(
            $newAddressLine1,
            $newAddressLine2,
            $newAddressLine3,
            $newPostcode,
            $newCity,
            $newCountryId,
            $newSubDivision
        );

        $this->assertSame('Address 1', $newAddressLine1);
        $this->assertSame('Address 2', $newAddressLine2);
        $this->assertSame('Address 3', $newAddressLine3);
        $this->assertSame('99999', $newPostcode);
        $this->assertSame('Town', $newCity);
        $this->assertSame('DE', $newCountryId);
        $this->assertSame('Saxony', $newSubDivision);

        $this->assertFalse(static::$document->nextDocumentShipToAddress());

        // Legal Organisation

        $this->assertFalse(static::$document->firstDocumentShipToLegalOrganisation());

        static::$document->getDocumentShipToLegalOrganisation($newType, $newId, $newName);

        $this->assertNull($newType);
        $this->assertNull($newId);
        $this->assertNull($newName);

        $this->assertFalse(static::$document->nextDocumentShipToLegalOrganisation());

        // Contact

        $this->assertFalse(static::$document->firstDocumentShipToContact());

        static::$document->getDocumentShipToContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertNull($newPersonName);
        $this->assertNull($newDepartmentName);
        $this->assertNull($newPhoneNumber);
        $this->assertNull($newFaxNumber);
        $this->assertNull($newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentShipToContact());

        // Communication

        $this->assertFalse(static::$document->firstDocumentShipToCommunication());

        static::$document->getDocumentShipToCommunication($newType, $newUri);

        $this->assertNull($newType);
        $this->assertNull($newUri);

        $this->assertFalse(static::$document->nextDocumentShipToCommunication());
    }

    public function testDocumentUltimateShipTo(): void
    {
        // Name

        static::$document->getDocumentUltimateShipToName($newName);

        $this->assertNull($newName);

        // Description

        static::$document->getDocumentUltimateShipToDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentUltimateShipToRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        // ID

        $this->assertFalse(static::$document->firstDocumentUltimateShipToId());

        static::$document->getDocumentUltimateShipToId($newId);

        $this->assertNull($newId);

        $this->assertFalse(static::$document->nextDocumentUltimateShipToId());

        // Global ID

        $this->assertFalse(static::$document->firstDocumentUltimateShipToGlobalId());

        static::$document->getDocumentUltimateShipToGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentUltimateShipToGlobalId());

        static::$document->getDocumentUltimateShipToGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentUltimateShipToGlobalId());

        // Tax Registration

        $this->assertFalse(static::$document->firstDocumentUltimateShipToTaxRegistration());

        static::$document->getDocumentUltimateShipToTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertNull($newTaxRegistrationId);
        $this->assertNull($newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentUltimateShipToTaxRegistration());

        // Address

        $this->assertFalse(static::$document->firstDocumentUltimateShipToAddress());

        static::$document->getDocumentUltimateShipToAddress(
            $newAddressLine1,
            $newAddressLine2,
            $newAddressLine3,
            $newPostcode,
            $newCity,
            $newCountryId,
            $newSubDivision
        );

        $this->assertNull($newAddressLine1);
        $this->assertNull($newAddressLine2);
        $this->assertNull($newAddressLine3);
        $this->assertNull($newPostcode);
        $this->assertNull($newCity);
        $this->assertNull($newCountryId);
        $this->assertNull($newSubDivision);

        $this->assertFalse(static::$document->nextDocumentUltimateShipToAddress());

        // Legal Organisation

        $this->assertFalse(static::$document->firstDocumentUltimateShipToLegalOrganisation());

        static::$document->getDocumentUltimateShipToLegalOrganisation($newType, $newId, $newName);

        $this->assertNull($newType);
        $this->assertNull($newId);
        $this->assertNull($newName);

        $this->assertFalse(static::$document->nextDocumentUltimateShipToLegalOrganisation());

        // Contact

        $this->assertFalse(static::$document->firstDocumentUltimateShipToContact());

        static::$document->getDocumentUltimateShipToContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertNull($newPersonName);
        $this->assertNull($newDepartmentName);
        $this->assertNull($newPhoneNumber);
        $this->assertNull($newFaxNumber);
        $this->assertNull($newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentUltimateShipToContact());

        // Communication

        $this->assertFalse(static::$document->firstDocumentUltimateShipToCommunication());

        static::$document->getDocumentUltimateShipToCommunication($newType, $newUri);

        $this->assertNull($newType);
        $this->assertNull($newUri);

        $this->assertFalse(static::$document->nextDocumentUltimateShipToCommunication());
    }

    public function testDocumentShipFrom(): void
    {
        // Name

        static::$document->getDocumentShipFromName($newName);

        $this->assertNull($newName);

        // Description

        static::$document->getDocumentShipFromDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentShipFromRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        // ID

        $this->assertFalse(static::$document->firstDocumentShipFromId());

        static::$document->getDocumentShipFromId($newId);

        $this->assertNull($newId);

        $this->assertFalse(static::$document->nextDocumentShipFromId());

        // Global ID

        $this->assertFalse(static::$document->firstDocumentShipFromGlobalId());

        static::$document->getDocumentShipFromGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentShipFromGlobalId());

        static::$document->getDocumentShipFromGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentShipFromGlobalId());

        // Tax Registration

        $this->assertFalse(static::$document->firstDocumentShipFromTaxRegistration());

        static::$document->getDocumentShipFromTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertNull($newTaxRegistrationId);
        $this->assertNull($newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentShipFromTaxRegistration());

        // Address

        $this->assertFalse(static::$document->firstDocumentShipFromAddress());

        static::$document->getDocumentShipFromAddress(
            $newAddressLine1,
            $newAddressLine2,
            $newAddressLine3,
            $newPostcode,
            $newCity,
            $newCountryId,
            $newSubDivision
        );

        $this->assertNull($newAddressLine1);
        $this->assertNull($newAddressLine2);
        $this->assertNull($newAddressLine3);
        $this->assertNull($newPostcode);
        $this->assertNull($newCity);
        $this->assertNull($newCountryId);
        $this->assertNull($newSubDivision);

        $this->assertFalse(static::$document->nextDocumentShipFromAddress());

        // Legal Organisation

        $this->assertFalse(static::$document->firstDocumentShipFromLegalOrganisation());

        static::$document->getDocumentShipFromLegalOrganisation($newType, $newId, $newName);

        $this->assertNull($newType);
        $this->assertNull($newId);
        $this->assertNull($newName);

        $this->assertFalse(static::$document->nextDocumentShipFromLegalOrganisation());

        // Contact

        $this->assertFalse(static::$document->firstDocumentShipFromContact());

        static::$document->getDocumentShipFromContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertNull($newPersonName);
        $this->assertNull($newDepartmentName);
        $this->assertNull($newPhoneNumber);
        $this->assertNull($newFaxNumber);
        $this->assertNull($newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentShipFromContact());

        // Communication

        $this->assertFalse(static::$document->firstDocumentShipFromCommunication());

        static::$document->getDocumentShipFromCommunication($newType, $newUri);

        $this->assertNull($newType);
        $this->assertNull($newUri);

        $this->assertFalse(static::$document->nextDocumentShipFromCommunication());
    }

    public function testDocumentInvoicer(): void
    {
        // Name

        static::$document->getDocumentInvoicerName($newName);

        $this->assertNull($newName);

        // Description

        static::$document->getDocumentInvoicerDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentInvoicerRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        // ID

        $this->assertFalse(static::$document->firstDocumentInvoicerId());

        static::$document->getDocumentInvoicerId($newId);

        $this->assertNull($newId);

        $this->assertFalse(static::$document->nextDocumentInvoicerId());

        // Global ID

        $this->assertFalse(static::$document->firstDocumentInvoicerGlobalId());

        static::$document->getDocumentInvoicerGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentInvoicerGlobalId());

        static::$document->getDocumentInvoicerGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentInvoicerGlobalId());

        // Tax Registration

        $this->assertFalse(static::$document->firstDocumentInvoicerTaxRegistration());

        static::$document->getDocumentInvoicerTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertNull($newTaxRegistrationId);
        $this->assertNull($newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentInvoicerTaxRegistration());

        // Address

        $this->assertFalse(static::$document->firstDocumentInvoicerAddress());

        static::$document->getDocumentInvoicerAddress(
            $newAddressLine1,
            $newAddressLine2,
            $newAddressLine3,
            $newPostcode,
            $newCity,
            $newCountryId,
            $newSubDivision
        );

        $this->assertNull($newAddressLine1);
        $this->assertNull($newAddressLine2);
        $this->assertNull($newAddressLine3);
        $this->assertNull($newPostcode);
        $this->assertNull($newCity);
        $this->assertNull($newCountryId);
        $this->assertNull($newSubDivision);

        $this->assertFalse(static::$document->nextDocumentInvoicerAddress());

        // Legal Organisation

        $this->assertFalse(static::$document->firstDocumentInvoicerLegalOrganisation());

        static::$document->getDocumentInvoicerLegalOrganisation($newType, $newId, $newName);

        $this->assertNull($newType);
        $this->assertNull($newId);
        $this->assertNull($newName);

        $this->assertFalse(static::$document->nextDocumentInvoicerLegalOrganisation());

        // Contact

        $this->assertFalse(static::$document->firstDocumentInvoicerContact());

        static::$document->getDocumentInvoicerContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertNull($newPersonName);
        $this->assertNull($newDepartmentName);
        $this->assertNull($newPhoneNumber);
        $this->assertNull($newFaxNumber);
        $this->assertNull($newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentInvoicerContact());

        // Communication

        $this->assertFalse(static::$document->firstDocumentInvoicerCommunication());

        static::$document->getDocumentInvoicerCommunication($newType, $newUri);

        $this->assertNull($newType);
        $this->assertNull($newUri);

        $this->assertFalse(static::$document->nextDocumentInvoicerCommunication());
    }

    public function testDocumentInvoicee(): void
    {
        // Name

        static::$document->getDocumentInvoiceeName($newName);

        $this->assertNull($newName);

        // Description

        static::$document->getDocumentInvoiceeDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentInvoiceeRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        // ID

        $this->assertFalse(static::$document->firstDocumentInvoiceeId());

        static::$document->getDocumentInvoiceeId($newId);

        $this->assertNull($newId);

        $this->assertFalse(static::$document->nextDocumentInvoiceeId());

        // Global ID

        $this->assertFalse(static::$document->firstDocumentInvoiceeGlobalId());

        static::$document->getDocumentInvoiceeGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentInvoiceeGlobalId());

        static::$document->getDocumentInvoiceeGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentInvoiceeGlobalId());

        // Tax Registration

        $this->assertFalse(static::$document->firstDocumentInvoiceeTaxRegistration());

        static::$document->getDocumentInvoiceeTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertNull($newTaxRegistrationId);
        $this->assertNull($newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentInvoiceeTaxRegistration());

        // Address

        $this->assertFalse(static::$document->firstDocumentInvoiceeAddress());

        static::$document->getDocumentInvoiceeAddress(
            $newAddressLine1,
            $newAddressLine2,
            $newAddressLine3,
            $newPostcode,
            $newCity,
            $newCountryId,
            $newSubDivision
        );

        $this->assertNull($newAddressLine1);
        $this->assertNull($newAddressLine2);
        $this->assertNull($newAddressLine3);
        $this->assertNull($newPostcode);
        $this->assertNull($newCity);
        $this->assertNull($newCountryId);
        $this->assertNull($newSubDivision);

        $this->assertFalse(static::$document->nextDocumentInvoiceeAddress());

        // Legal Organisation

        $this->assertFalse(static::$document->firstDocumentInvoiceeLegalOrganisation());

        static::$document->getDocumentInvoiceeLegalOrganisation($newType, $newId, $newName);

        $this->assertNull($newType);
        $this->assertNull($newId);
        $this->assertNull($newName);

        $this->assertFalse(static::$document->nextDocumentInvoiceeLegalOrganisation());

        // Contact

        $this->assertFalse(static::$document->firstDocumentInvoiceeContact());

        static::$document->getDocumentInvoiceeContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertNull($newPersonName);
        $this->assertNull($newDepartmentName);
        $this->assertNull($newPhoneNumber);
        $this->assertNull($newFaxNumber);
        $this->assertNull($newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentInvoiceeContact());

        // Communication

        $this->assertFalse(static::$document->firstDocumentInvoiceeCommunication());

        static::$document->getDocumentInvoiceeCommunication($newType, $newUri);

        $this->assertNull($newType);
        $this->assertNull($newUri);

        $this->assertFalse(static::$document->nextDocumentInvoiceeCommunication());
    }

    public function testDocumentPayee(): void
    {
        // Name

        static::$document->getDocumentPayeeName($newName);

        $this->assertSame('Payee GmbH', $newName);

        // Description

        static::$document->getDocumentPayeeDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentPayeeRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        // ID

        $this->assertTrue(static::$document->firstDocumentPayeeId());

        static::$document->getDocumentPayeeId($newId);

        $this->assertSame('0815-4711-PEE', $newId);

        $this->assertFalse(static::$document->nextDocumentPayeeId());

        // Global ID

        $this->assertTrue(static::$document->firstDocumentPayeeGlobalId());

        static::$document->getDocumentPayeeGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('11111-PEE', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertTrue(static::$document->nextDocumentPayeeGlobalId());

        static::$document->getDocumentPayeeGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('22222-PEE', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentPayeeGlobalId());

        // Tax Registration

        $this->assertFalse(static::$document->firstDocumentPayeeTaxRegistration());

        static::$document->getDocumentPayeeTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertNull($newTaxRegistrationId);
        $this->assertNull($newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentPayeeTaxRegistration());

        // Address

        $this->assertFalse(static::$document->firstDocumentPayeeAddress());

        static::$document->getDocumentPayeeAddress(
            $newAddressLine1,
            $newAddressLine2,
            $newAddressLine3,
            $newPostcode,
            $newCity,
            $newCountryId,
            $newSubDivision
        );

        $this->assertNull($newAddressLine1);
        $this->assertNull($newAddressLine2);
        $this->assertNull($newAddressLine3);
        $this->assertNull($newPostcode);
        $this->assertNull($newCity);
        $this->assertNull($newCountryId);
        $this->assertNull($newSubDivision);

        $this->assertFalse(static::$document->nextDocumentPayeeAddress());

        // Legal Organisation

        $this->assertTrue(static::$document->firstDocumentPayeeLegalOrganisation());

        static::$document->getDocumentPayeeLegalOrganisation($newType, $newId, $newName);

        $this->assertSame('8884', $newType);
        $this->assertSame('3874837489237', $newId);
        $this->assertNull($newName);

        $this->assertFalse(static::$document->nextDocumentPayeeLegalOrganisation());

        // Contact

        $this->assertFalse(static::$document->firstDocumentPayeeContact());

        static::$document->getDocumentPayeeContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertNull($newPersonName);
        $this->assertNull($newDepartmentName);
        $this->assertNull($newPhoneNumber);
        $this->assertNull($newFaxNumber);
        $this->assertNull($newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentPayeeContact());

        // Communication

        $this->assertFalse(static::$document->firstDocumentPayeeCommunication());

        static::$document->getDocumentPayeeCommunication($newType, $newUri);

        $this->assertNull($newType);
        $this->assertNull($newUri);

        $this->assertFalse(static::$document->nextDocumentPayeeCommunication());
    }

    public function testDocumentPayer(): void
    {
        // Name

        static::$document->getDocumentPayerName($newName);

        $this->assertNull($newName);

        // Description

        static::$document->getDocumentPayerDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentPayerRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        // ID

        $this->assertFalse(static::$document->firstDocumentPayerId());

        static::$document->getDocumentPayerId($newId);

        $this->assertNull($newId);

        $this->assertFalse(static::$document->nextDocumentPayerId());

        // Global ID

        $this->assertFalse(static::$document->firstDocumentPayerGlobalId());

        static::$document->getDocumentPayerGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentPayerGlobalId());

        static::$document->getDocumentPayerGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentPayerGlobalId());

        // Tax Registration

        $this->assertFalse(static::$document->firstDocumentPayerTaxRegistration());

        static::$document->getDocumentPayerTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertNull($newTaxRegistrationId);
        $this->assertNull($newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentPayerTaxRegistration());

        // Address

        $this->assertFalse(static::$document->firstDocumentPayerAddress());

        static::$document->getDocumentPayerAddress(
            $newAddressLine1,
            $newAddressLine2,
            $newAddressLine3,
            $newPostcode,
            $newCity,
            $newCountryId,
            $newSubDivision
        );

        $this->assertNull($newAddressLine1);
        $this->assertNull($newAddressLine2);
        $this->assertNull($newAddressLine3);
        $this->assertNull($newPostcode);
        $this->assertNull($newCity);
        $this->assertNull($newCountryId);
        $this->assertNull($newSubDivision);

        $this->assertFalse(static::$document->nextDocumentPayerAddress());

        // Legal Organisation

        $this->assertFalse(static::$document->firstDocumentPayerLegalOrganisation());

        static::$document->getDocumentPayerLegalOrganisation($newType, $newId, $newName);

        $this->assertNull($newType);
        $this->assertNull($newId);
        $this->assertNull($newName);

        $this->assertFalse(static::$document->nextDocumentPayerLegalOrganisation());

        // Contact

        $this->assertFalse(static::$document->firstDocumentPayerContact());

        static::$document->getDocumentPayerContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertNull($newPersonName);
        $this->assertNull($newDepartmentName);
        $this->assertNull($newPhoneNumber);
        $this->assertNull($newFaxNumber);
        $this->assertNull($newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentPayerContact());

        // Communication

        $this->assertFalse(static::$document->firstDocumentPayerCommunication());

        static::$document->getDocumentPayerCommunication($newType, $newUri);

        $this->assertNull($newType);
        $this->assertNull($newUri);

        $this->assertFalse(static::$document->nextDocumentPayerCommunication());
    }

    public function testFirstNextGetDocumentPaymentMean(): void
    {
        $this->assertTrue(static::$document->firstDocumentPaymentMean());

        static::$document->getDocumentPaymentMean(
            $newTypeCode,
            $newName,
            $newFinancialCardId,
            $newFinancialCardHolder,
            $newBuyerIban,
            $newPayeeIban,
            $newPayeeAccountName,
            $newPayeeProprietaryId,
            $newPayeeBic,
            $newPaymentReference,
            $newMandate
        );

        $this->assertSame('typecode', $newTypeCode);
        $this->assertSame('name', $newName);
        $this->assertSame('financialCardId', $newFinancialCardId);
        $this->assertSame('financialCardHolder', $newFinancialCardHolder);
        $this->assertSame('buyeriban', $newBuyerIban);
        $this->assertSame('payeeiban', $newPayeeIban);
        $this->assertSame('payeeaccountname', $newPayeeAccountName);
        $this->assertSame('payeeProprietaryId', $newPayeeProprietaryId);
        $this->assertSame('payeeBic', $newPayeeBic);

        $this->assertTrue(static::$document->nextDocumentPaymentMean());

        static::$document->getDocumentPaymentMean(
            $newTypeCode,
            $newName,
            $newFinancialCardId,
            $newFinancialCardHolder,
            $newBuyerIban,
            $newPayeeIban,
            $newPayeeAccountName,
            $newPayeeProprietaryId,
            $newPayeeBic,
            $newPaymentReference,
            $newMandate
        );

        $this->assertSame('typecode2', $newTypeCode);
        $this->assertSame('name2', $newName);
        $this->assertSame('financialCardId2', $newFinancialCardId);
        $this->assertSame('financialCardHolder2', $newFinancialCardHolder);
        $this->assertSame('buyeriban2', $newBuyerIban);
        $this->assertSame('payeeiban2', $newPayeeIban);
        $this->assertSame('payeeaccountname2', $newPayeeAccountName);
        $this->assertSame('payeeProprietaryId2', $newPayeeProprietaryId);
        $this->assertSame('payeeBic2', $newPayeeBic);

        $this->assertFalse(static::$document->nextDocumentPaymentMean());
    }

    public function testFirstNextGetDocumentPaymentCreditorReferenceID(): void
    {
        $this->assertTrue(static::$document->firstDocumentPaymentCreditorReferenceID());

        static::$document->getDocumentPaymentCreditorReferenceID($newId);

        $this->assertSame('CREDREF-1', $newId);

        $this->assertFalse(static::$document->nextDocumentPaymentCreditorReferenceID());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentPaymentCreditorReferenceID($newId);
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentPaymentReference(): void
    {
        $this->assertTrue(static::$document->firstDocumentPaymentReference());

        static::$document->getDocumentPaymentReference($newId);

        $this->assertSame('paymentReference2', $newId);

        $this->assertFalse(static::$document->nextDocumentPaymentReference());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentPaymentReference($newId);
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentPaymentTerm(): void
    {
        // First Payment Term

        $this->assertTrue(static::$document->firstDocumentPaymentTerm());

        static::$document->getDocumentPaymentTerm($newDescription, $newDueDate, $newMandate);

        $this->assertSame('Payment Term Description 1', $newDescription);
        $this->assertSame('19700131', $newDueDate?->format('Ymd'));
        $this->assertSame('MANDATE-1', $newMandate);

        // Second Payment Term

        $this->assertFalse(static::$document->nextDocumentPaymentTerm());

        $this->assertFalse(static::$document->firstDocumentPaymentPenaltyTermsInLastPaymentTerm());

        static::$document->getDocumentPaymentPenaltyTermsInLastPaymentTerm(
            $newBaseAmount,
            $newDiscountAmount,
            $newDiscountPercent,
            $newBaseDate,
            $newBasePeriod,
            $newBasePeriodUnit
        );

        $this->assertNull($newBaseAmount);
        $this->assertNull($newDiscountAmount);
        $this->assertNull($newDiscountPercent);
        $this->assertNull($newBasePeriod);
        $this->assertNull($newBasePeriodUnit);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newBaseDate);

        $this->assertFalse(static::$document->nextDocumentPaymentPenaltyTermsInLastPaymentTerm());

        $this->assertFalse(static::$document->firstDocumentPaymentDiscountTermsInLastPaymentTerm());

        static::$document->getDocumentPaymentDiscountTermsInLastPaymentTerm(
            $newBaseAmount,
            $newDiscountAmount,
            $newDiscountPercent,
            $newBaseDate,
            $newBasePeriod,
            $newBasePeriodUnit
        );

        $this->assertNull($newBaseAmount);
        $this->assertNull($newDiscountAmount);
        $this->assertNull($newDiscountPercent);
        $this->assertNull($newBasePeriod);
        $this->assertNull($newBasePeriodUnit);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newBaseDate);

        $this->assertFalse(static::$document->nextDocumentPaymentDiscountTermsInLastPaymentTerm());
    }

    public function testFirstNextGetDocumentTax(): void
    {
        $this->assertTrue(static::$document->firstDocumentTax());

        static::$document->getDocumentTax(
            $newTaxCategory,
            $newTaxType,
            $newBasisAmount,
            $newTaxAmount,
            $newTaxPercent,
            $newExemptionReason,
            $newExemptionReasonCode,
            $newTaxDueDate,
            $newTaxDueCode
        );

        $this->assertSame('S', $newTaxCategory);
        $this->assertSame('VAT', $newTaxType);
        $this->assertEqualsWithDelta(100.0, $newBasisAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(19.0, $newTaxAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(19.0, $newTaxPercent, PHP_FLOAT_EPSILON);
        $this->assertSame('Reason', $newExemptionReason);
        $this->assertSame('ReasonCode', $newExemptionReasonCode);
        $this->assertSame('19700101', $newTaxDueDate?->format('Ymd'));
        $this->assertSame('DUECODE', $newTaxDueCode);

        $this->assertTrue(static::$document->nextDocumentTax());

        static::$document->getDocumentTax(
            $newTaxCategory,
            $newTaxType,
            $newBasisAmount,
            $newTaxAmount,
            $newTaxPercent,
            $newExemptionReason,
            $newExemptionReasonCode,
            $newTaxDueDate,
            $newTaxDueCode
        );

        $this->assertSame('S', $newTaxCategory);
        $this->assertSame('VAT', $newTaxType);
        $this->assertEqualsWithDelta(100.0, $newBasisAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(7.0, $newTaxAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(7.0, $newTaxPercent, PHP_FLOAT_EPSILON);
        $this->assertSame('Reason2', $newExemptionReason);
        $this->assertSame('ReasonCode2', $newExemptionReasonCode);
        $this->assertSame('19700102', $newTaxDueDate?->format('Ymd'));
        $this->assertSame('DUECODE2', $newTaxDueCode);

        $this->assertFalse(static::$document->nextDocumentTax());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentTax(
                $newTaxCategory,
                $newTaxType,
                $newBasisAmount,
                $newTaxAmount,
                $newTaxPercent,
                $newExemptionReason,
                $newExemptionReasonCode,
                $newTaxDueDate,
                $newTaxDueCode
            );
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentAllowanceCharge(): void
    {
        $this->assertTrue(static::$document->firstDocumentAllowanceCharge());

        static::$document->getDocumentAllowanceCharge(
            $newChargeIndicator,
            $newAllowanceChargeAmount,
            $newAllowanceChargeBaseAmount,
            $newTaxCategory,
            $newTaxType,
            $newTaxPercent,
            $newAllowanceChargeReason,
            $newAllowanceChargeReasonCode,
            $newAllowanceChargePercent
        );

        $this->assertTrue($newChargeIndicator);
        $this->assertEqualsWithDelta(10.0, $newAllowanceChargeAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(100.0, $newAllowanceChargeBaseAmount, PHP_FLOAT_EPSILON);
        $this->assertSame('S', $newTaxCategory);
        $this->assertSame('VAT', $newTaxType);
        $this->assertEqualsWithDelta(19.0, $newTaxPercent, PHP_FLOAT_EPSILON);
        $this->assertSame('Reason', $newAllowanceChargeReason);
        $this->assertSame('ReasonCode', $newAllowanceChargeReasonCode);
        $this->assertEqualsWithDelta(10.0, $newAllowanceChargePercent, PHP_FLOAT_EPSILON);

        $this->assertTrue(static::$document->nextDocumentAllowanceCharge());

        static::$document->getDocumentAllowanceCharge(
            $newChargeIndicator,
            $newAllowanceChargeAmount,
            $newAllowanceChargeBaseAmount,
            $newTaxCategory,
            $newTaxType,
            $newTaxPercent,
            $newAllowanceChargeReason,
            $newAllowanceChargeReasonCode,
            $newAllowanceChargePercent
        );

        $this->assertFalse($newChargeIndicator);
        $this->assertEqualsWithDelta(1.0, $newAllowanceChargeAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(10.0, $newAllowanceChargeBaseAmount, PHP_FLOAT_EPSILON);
        $this->assertSame('S', $newTaxCategory);
        $this->assertSame('VAT', $newTaxType);
        $this->assertEqualsWithDelta(19.0, $newTaxPercent, PHP_FLOAT_EPSILON);
        $this->assertSame('Reason2', $newAllowanceChargeReason);
        $this->assertSame('ReasonCode2', $newAllowanceChargeReasonCode);
        $this->assertEqualsWithDelta(1.00, $newAllowanceChargePercent, PHP_FLOAT_EPSILON);

        $this->assertFalse(static::$document->nextDocumentAllowanceCharge());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentAllowanceCharge(
                $newChargeIndicator,
                $newAllowanceChargeAmount,
                $newAllowanceChargeBaseAmount,
                $newTaxCategory,
                $newTaxType,
                $newTaxPercent,
                $newAllowanceChargeReason,
                $newAllowanceChargeReasonCode,
                $newAllowanceChargePercent
            );
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentLogisticServiceCharge(): void
    {
        $this->assertFalse(static::$document->firstDocumentLogisticServiceCharge());

        static::$document->getDocumentLogisticServiceCharge(
            $newChargeAmount,
            $newDescription,
            $newTaxCategory,
            $newTaxType,
            $newTaxPercent
        );

        $this->assertNull($newChargeAmount);
        $this->assertNull($newDescription);
        $this->assertNull($newTaxCategory);
        $this->assertNull($newTaxType);
        $this->assertNull($newTaxPercent);

        $this->assertFalse(static::$document->nextDocumentLogisticServiceCharge());
    }

    public function testGetDocumentSummation(): void
    {
        static::$document->getDocumentSummation(
            $newNetAmount,
            $newChargeTotalAmount,
            $newDiscountTotalAmount,
            $newTaxBasisAmount,
            $newTaxTotalAmount,
            $newTaxTotalAmount2,
            $newGrossAmount,
            $newDueAmount,
            $newPrepaidAmount,
            $newRoungingAmount
        );

        $this->assertEqualsWithDelta(1.00, $newNetAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(2.00, $newChargeTotalAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(3.00, $newDiscountTotalAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(4.00, $newTaxBasisAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(5.00, $newTaxTotalAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(6.00, $newTaxTotalAmount2, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(7.00, $newGrossAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(8.00, $newDueAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(9.00, $newPrepaidAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(10.00, $newRoungingAmount, PHP_FLOAT_EPSILON);
    }

    public function testFirstNextGetDocumentSpecifiedAdvancePayment(): void
    {
        $this->assertFalse(static::$document->firstDocumentSpecifiedAdvancePayment());

        static::$document->getDocumentSpecifiedAdvancePayment($newPaidAmount, $newReceivedDate);
        $this->assertNull($newPaidAmount);
        $this->assertNull($newReceivedDate);

        $this->assertFalse(static::$document->firstDocumentSpecifiedAdvancePaymentIncludedTradeTax());

        static::$document->getDocumentSpecifiedAdvancePaymentIncludedTradeTax(
            $newTaxCategory,
            $newTaxType,
            $newTaxAmount,
            $newTaxPercent,
            $newExemptionReason,
            $newExemptionReasonCode
        );
        $this->assertNull($newTaxCategory);
        $this->assertNull($newTaxType);
        $this->assertNull($newTaxAmount);
        $this->assertNull($newTaxPercent);
        $this->assertNull($newExemptionReason);
        $this->assertNull($newExemptionReasonCode);

        $this->assertFalse(static::$document->nextDocumentSpecifiedAdvancePaymentIncludedTradeTax());

        static::$document->getDocumentSpecifiedAdvancePaymentInvoiceSpecifiedReferencedDocument(
            $newReferenceNumber,
            $newReferenceDate,
            $newTypeCode
        );
        $this->assertNull($newReferenceNumber);
        $this->assertNull($newReferenceDate);
        $this->assertNull($newTypeCode);

        $this->assertFalse(static::$document->nextDocumentSpecifiedAdvancePayment());
    }

    public function testFirstNextGetDocumentPosition(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        static::$document->getDocumentPosition(
            $newPositionId,
            $newParentPositionId,
            $newLineStatusCode,
            $newLineStatusReasonCode
        );

        $this->assertSame('1.1', $newPositionId);
        $this->assertNull($newParentPositionId);
        $this->assertNull($newLineStatusCode);
        $this->assertNull($newLineStatusReasonCode);

        $this->assertTrue(static::$document->firstDocumentPositionNote());

        static::$document->getDocumentPositionNote(
            $newContent,
            $newContentCode,
            $newSubjectCode
        );

        $this->assertSame('CONTENT-1', $newContent);
        $this->assertNull($newContentCode);
        $this->assertNull($newSubjectCode);

        $this->assertFalse(static::$document->nextDocumentPositionNote());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testGetDocumentPositionProductDetails(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        static::$document->getDocumentPositionProductDetails(
            $newProductId,
            $newProductName,
            $newProductDescription,
            $newProductSellerId,
            $newProductBuyerId,
            $newProductGlobalId,
            $newProductGlobalIdType,
            $newProductIndustryId,
            $newProductModelId,
            $newProductBatchId,
            $newProductBrandName,
            $newProductModelName,
            $newProductOriginTradeCountry
        );

        $this->assertNull($newProductId);
        $this->assertSame('PRODUCTNAME-1', $newProductName);
        $this->assertSame('PRODUCTDESC-1', $newProductDescription);
        $this->assertSame('PRODUCTSELLERID-1', $newProductSellerId);
        $this->assertSame('PRODUCTBUYER-1', $newProductBuyerId);
        $this->assertSame('PRODUCTGLOBALID-1', $newProductGlobalId);
        $this->assertSame('PRODUCTGLOBALIDTYPE-1', $newProductGlobalIdType);
        $this->assertNull($newProductIndustryId);
        $this->assertNull($newProductModelId);
        $this->assertNull($newProductBatchId);
        $this->assertNull($newProductBrandName);
        $this->assertNull($newProductModelName);
        $this->assertSame('PRODUCTCOUNTRY-1', $newProductOriginTradeCountry);

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionProductCharacteristic(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionProductCharacteristic());

        static::$document->getDocumentPositionProductCharacteristic(
            $newProductCharacteristicDescription,
            $newProductCharacteristicValue,
            $newProductCharacteristicType,
            $newProductCharacteristicMeasureValue,
            $newProductCharacteristicMeasureUnit
        );

        $this->assertSame('PRODUCTCHARACTERISTICDESC-1', $newProductCharacteristicDescription);
        $this->assertSame('PRODUCTCHARACTERISTICVALUE-1', $newProductCharacteristicValue);
        $this->assertNull($newProductCharacteristicType);
        $this->assertNull($newProductCharacteristicMeasureValue);
        $this->assertNull($newProductCharacteristicMeasureUnit);

        $this->assertTrue(static::$document->nextDocumentPositionProductCharacteristic());

        static::$document->getDocumentPositionProductCharacteristic(
            $newProductCharacteristicDescription,
            $newProductCharacteristicValue,
            $newProductCharacteristicType,
            $newProductCharacteristicMeasureValue,
            $newProductCharacteristicMeasureUnit
        );

        $this->assertSame('PRODUCTCHARACTERISTICDESC-2', $newProductCharacteristicDescription);
        $this->assertSame('PRODUCTCHARACTERISTICVALUE-2', $newProductCharacteristicValue);
        $this->assertNull($newProductCharacteristicType);
        $this->assertNull($newProductCharacteristicMeasureValue);
        $this->assertNull($newProductCharacteristicMeasureUnit);

        $this->assertFalse(static::$document->nextDocumentPositionProductCharacteristic());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionProductClassification(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionProductClassification());

        static::$document->getDocumentPositionProductClassification(
            $newProductClassificationCode,
            $newProductClassificationListId,
            $newProductClassificationListVersionId,
            $newProductClassificationCodeClassname
        );

        $this->assertSame('PRODUCTCLASSCODE-1', $newProductClassificationCode);
        $this->assertSame('PRODUCTLISTID-1', $newProductClassificationListId);
        $this->assertSame('PRODUCTLISTVERSIONID-1', $newProductClassificationListVersionId);
        $this->assertNull($newProductClassificationCodeClassname);

        $this->assertTrue(static::$document->nextDocumentPositionProductClassification());

        static::$document->getDocumentPositionProductClassification(
            $newProductClassificationCode,
            $newProductClassificationListId,
            $newProductClassificationListVersionId,
            $newProductClassificationCodeClassname
        );

        $this->assertSame('PRODUCTCLASSCODE-2', $newProductClassificationCode);
        $this->assertSame('PRODUCTLISTID-2', $newProductClassificationListId);
        $this->assertNull($newProductClassificationListVersionId);
        $this->assertNull($newProductClassificationCodeClassname);

        $this->assertFalse(static::$document->nextDocumentPositionProductClassification());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetPositionReferencedProduct(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertFalse(static::$document->firstDocumentPositionReferencedProduct());

        static::$document->getDocumentPositionReferencedProduct(
            $newProductId,
            $newProductName,
            $newProductDescription,
            $newProductSellerId,
            $newProductBuyerId,
            $newProductGlobalId,
            $newProductGlobalIdType,
            $newProductIndustryId,
            $newProductUnitQuantity,
            $newProductUnitQuantityUnit
        );

        $this->assertNull($newProductId);
        $this->assertNull($newProductName);
        $this->assertNull($newProductDescription);
        $this->assertNull($newProductSellerId);
        $this->assertNull($newProductBuyerId);
        $this->assertNull($newProductGlobalId);
        $this->assertNull($newProductGlobalIdType);
        $this->assertNull($newProductIndustryId);
        $this->assertNull($newProductUnitQuantity);
        $this->assertNull($newProductUnitQuantityUnit);

        $this->assertFalse(static::$document->nextDocumentPositionReferencedProduct());

        static::$document->getDocumentPositionReferencedProduct(
            $newProductId,
            $newProductName,
            $newProductDescription,
            $newProductSellerId,
            $newProductBuyerId,
            $newProductGlobalId,
            $newProductGlobalIdType,
            $newProductIndustryId,
            $newProductUnitQuantity,
            $newProductUnitQuantityUnit
        );

        $this->assertNull($newProductId);
        $this->assertNull($newProductName);
        $this->assertNull($newProductDescription);
        $this->assertNull($newProductSellerId);
        $this->assertNull($newProductBuyerId);
        $this->assertNull($newProductGlobalId);
        $this->assertNull($newProductGlobalIdType);
        $this->assertNull($newProductIndustryId);
        $this->assertNull($newProductUnitQuantity);
        $this->assertNull($newProductUnitQuantityUnit);

        $this->assertFalse(static::$document->nextDocumentPositionReferencedProduct());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionSellerOrderReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertFalse(static::$document->firstDocumentPositionSellerOrderReference());

        static::$document->getDocumentPositionSellerOrderReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate
        );

        $this->assertNull($newReferenceNumber);
        $this->assertNull($newReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);

        $this->assertFalse(static::$document->nextDocumentPositionSellerOrderReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionBuyerOrderReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionBuyerOrderReference());

        static::$document->getDocumentPositionBuyerOrderReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate
        );

        $this->assertNull($newReferenceNumber);
        $this->assertSame('10', $newReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);

        $this->assertFalse(static::$document->nextDocumentPositionBuyerOrderReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionQuotationReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertFalse(static::$document->firstDocumentPositionQuotationReference());

        static::$document->getDocumentPositionQuotationReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate
        );

        $this->assertNull($newReferenceNumber);
        $this->assertNull($newReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);

        $this->assertFalse(static::$document->nextDocumentPositionQuotationReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionContractReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertFalse(static::$document->firstDocumentPositionContractReference());

        static::$document->getDocumentPositionContractReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate
        );

        $this->assertNull($newReferenceNumber);
        $this->assertNull($newReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);

        $this->assertFalse(static::$document->nextDocumentPositionContractReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionAdditionalReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertFalse(static::$document->firstDocumentPositionAdditionalReference());

        static::$document->getDocumentPositionAdditionalReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate,
            $newTypeCode,
            $newReferenceTypeCode,
            $newDescription,
            $newInvoiceSuiteAttachment
        );

        $this->assertNull($newReferenceNumber);
        $this->assertNull($newReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);
        $this->assertNull($newTypeCode);
        $this->assertNull($newReferenceTypeCode);
        $this->assertNull($newDescription);
        $this->assertNotInstanceOf(InvoiceSuiteAttachment::class, $newInvoiceSuiteAttachment);

        $this->assertFalse(static::$document->nextDocumentPositionAdditionalReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionUltimateCustomerOrderReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertFalse(static::$document->firstDocumentPositionUltimateCustomerOrderReference());

        static::$document->getDocumentPositionUltimateCustomerOrderReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate
        );

        $this->assertNull($newReferenceNumber);
        $this->assertNull($newReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);

        $this->assertFalse(static::$document->nextDocumentPositionUltimateCustomerOrderReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionDespatchAdviceReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertFalse(static::$document->firstDocumentPositionDespatchAdviceReference());

        static::$document->getDocumentPositionDespatchAdviceReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate
        );

        $this->assertNull($newReferenceNumber);
        $this->assertNull($newReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);

        $this->assertFalse(static::$document->nextDocumentPositionDespatchAdviceReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionReceivingAdviceReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertFalse(static::$document->firstDocumentPositionReceivingAdviceReference());

        static::$document->getDocumentPositionReceivingAdviceReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate
        );

        $this->assertNull($newReferenceNumber);
        $this->assertNull($newReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);

        $this->assertFalse(static::$document->nextDocumentPositionReceivingAdviceReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionDeliveryNoteReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertFalse(static::$document->firstDocumentPositionDeliveryNoteReference());

        static::$document->getDocumentPositionDeliveryNoteReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate
        );

        $this->assertNull($newReferenceNumber);
        $this->assertNull($newReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);

        $this->assertFalse(static::$document->nextDocumentPositionDeliveryNoteReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionInvoiceReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertFalse(static::$document->firstDocumentPositionInvoiceReference());

        static::$document->getDocumentPositionInvoiceReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate,
            $newTypeCode
        );

        $this->assertNull($newReferenceNumber);
        $this->assertNull($newReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newReferenceDate);
        $this->assertNull($newTypeCode);

        $this->assertFalse(static::$document->nextDocumentPositionInvoiceReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionAdditionalObjectReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionAdditionalObjectReference());

        static::$document->getDocumentPositionAdditionalObjectReference(
            $newReferenceNumber,
            $newTypeCode,
            $newReferenceTypeCode
        );

        $this->assertSame('ZZZZZZZZZ', $newReferenceNumber);
        $this->assertSame('916', $newTypeCode);
        $this->assertSame('130', $newReferenceTypeCode);

        $this->assertFalse(static::$document->nextDocumentPositionAdditionalObjectReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstGetDcumentPositionGrossPrice(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDcumentPositionGrossPrice());

        static::$document->getDocumentPositionGrossPrice(
            $newGrossPrice,
            $newGrossPriceBasisQuantity,
            $newGrossPriceBasisQuantityUnit
        );

        $this->assertEqualsWithDelta(100.0, $newGrossPrice, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(1.0, $newGrossPriceBasisQuantity, PHP_FLOAT_EPSILON);
        $this->assertSame('C62', $newGrossPriceBasisQuantityUnit);

        $this->assertTrue(static::$document->firstDocumentPositionGrossPriceAllowanceCharge());

        static::$document->getDocumentPositionGrossPriceAllowanceCharge(
            $newGrossPriceAllowanceChargeAmount,
            $newIsCharge,
            $newGrossPriceAllowanceChargePercent,
            $newGrossPriceAllowanceChargeBasisAmount,
            $newGrossPriceAllowanceChargeReason,
            $newGrossPriceAllowanceChargeReasonCode
        );

        $this->assertEqualsWithDelta(1.0, $newGrossPriceAllowanceChargeAmount, PHP_FLOAT_EPSILON);
        $this->assertFalse($newIsCharge);
        $this->assertNull($newGrossPriceAllowanceChargePercent);
        $this->assertNull($newGrossPriceAllowanceChargeBasisAmount);
        $this->assertNull($newGrossPriceAllowanceChargeReason);
        $this->assertNull($newGrossPriceAllowanceChargeReasonCode);

        $this->assertFalse(static::$document->nextDocumentPositionGrossPriceAllowanceCharge());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstGetDocumentPositionNetPrice(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionNetPrice());

        static::$document->getDocumentPositionNetPrice(
            $newNetPrice,
            $newNetPriceBasisQuantity,
            $newNetPriceBasisQuantityUnit
        );

        $this->assertEqualsWithDelta(1.0, $newNetPrice, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(2.0, $newNetPriceBasisQuantity, PHP_FLOAT_EPSILON);
        $this->assertSame('C62', $newNetPriceBasisQuantityUnit);

        $this->assertFalse(static::$document->firstDocumentPositionNetPriceTax());

        static::$document->getDocumentPositionNetPriceTax(
            $newTaxCategory,
            $newTaxType,
            $newTaxAmount,
            $newTaxPercent,
            $newExemptionReason,
            $newExemptionReasonCode
        );

        $this->assertNull($newTaxCategory);
        $this->assertNull($newTaxType);
        $this->assertNull($newTaxAmount);
        $this->assertNull($newTaxPercent);
        $this->assertNull($newExemptionReason);
        $this->assertNull($newExemptionReasonCode);

        $this->assertFalse(static::$document->nextDocumentPositionNetPriceTax());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testGetDocumentPositionQuantities(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        static::$document->getDocumentPositionQuantities(
            $newQuantity,
            $newQuantityUnit,
            $newChargeFreeQuantity,
            $newChargeFreeQuantityUnit,
            $newPackageQuantity,
            $newPackageQuantityUnit,
            $newPerPackageUnitQuantity,
            $newPerPackageUnitQuantityUnit,
            $newRequestedQuantity,
            $newRequestedQuantityUnit,
            $newAgreedQuantity,
            $newAgreedQuantityUnit
        );

        $this->assertEqualsWithDelta(1.0, $newQuantity, PHP_FLOAT_EPSILON);
        $this->assertSame('C62', $newQuantityUnit);
        $this->assertNull($newChargeFreeQuantity);
        $this->assertNull($newChargeFreeQuantityUnit);
        $this->assertNull($newPackageQuantity);
        $this->assertNull($newPackageQuantityUnit);
        $this->assertNull($newPerPackageUnitQuantity);
        $this->assertNull($newPerPackageUnitQuantityUnit);
        $this->assertNull($newRequestedQuantity);
        $this->assertNull($newRequestedQuantityUnit);
        $this->assertNull($newAgreedQuantity);
        $this->assertNull($newAgreedQuantityUnit);

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testGetDocumentPositionBuyerRequisitioner(): void
    {
        // Name

        static::$document->getDocumentPositionBuyerRequisitionerName($newName);

        $this->assertNull($newName);

        // Description

        static::$document->getDocumentPositionBuyerRequisitionerDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentPositionBuyerRequisitionerRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        // ID

        $this->assertFalse(static::$document->firstDocumentPositionBuyerRequisitionerId());

        static::$document->getDocumentPositionBuyerRequisitionerId($newId);

        $this->assertNull($newId);

        $this->assertFalse(static::$document->nextDocumentPositionBuyerRequisitionerId());

        // Global ID

        $this->assertFalse(static::$document->firstDocumentPositionBuyerRequisitionerGlobalId());

        static::$document->getDocumentPositionBuyerRequisitionerGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentPositionBuyerRequisitionerGlobalId());

        static::$document->getDocumentPositionBuyerRequisitionerGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentPositionBuyerRequisitionerGlobalId());

        // Tax Registration

        $this->assertFalse(static::$document->firstDocumentPositionBuyerRequisitionerTaxRegistration());

        static::$document->getDocumentPositionBuyerRequisitionerTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertNull($newTaxRegistrationId);
        $this->assertNull($newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentPositionBuyerRequisitionerTaxRegistration());

        // Address

        $this->assertFalse(static::$document->firstDocumentPositionBuyerRequisitionerAddress());

        static::$document->getDocumentPositionBuyerRequisitionerAddress(
            $newAddressLine1,
            $newAddressLine2,
            $newAddressLine3,
            $newPostcode,
            $newCity,
            $newCountryId,
            $newSubDivision
        );

        $this->assertNull($newAddressLine1);
        $this->assertNull($newAddressLine2);
        $this->assertNull($newAddressLine3);
        $this->assertNull($newPostcode);
        $this->assertNull($newCity);
        $this->assertNull($newCountryId);
        $this->assertNull($newSubDivision);

        $this->assertFalse(static::$document->nextDocumentPositionBuyerRequisitionerAddress());

        // Legal Organisation

        $this->assertFalse(static::$document->firstDocumentPositionBuyerRequisitionerLegalOrganisation());

        static::$document->getDocumentPositionBuyerRequisitionerLegalOrganisation($newType, $newId, $newName);

        $this->assertNull($newType);
        $this->assertNull($newId);
        $this->assertNull($newName);

        $this->assertFalse(static::$document->nextDocumentPositionBuyerRequisitionerLegalOrganisation());

        // Contact

        $this->assertFalse(static::$document->firstDocumentPositionBuyerRequisitionerContact());

        static::$document->getDocumentPositionBuyerRequisitionerContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertNull($newPersonName);
        $this->assertNull($newDepartmentName);
        $this->assertNull($newPhoneNumber);
        $this->assertNull($newFaxNumber);
        $this->assertNull($newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentPositionBuyerRequisitionerContact());

        // Communication

        $this->assertFalse(static::$document->firstDocumentPositionBuyerRequisitionerCommunication());

        static::$document->getDocumentPositionBuyerRequisitionerCommunication($newType, $newUri);

        $this->assertNull($newType);
        $this->assertNull($newUri);

        $this->assertFalse(static::$document->nextDocumentPositionBuyerRequisitionerCommunication());
    }

    public function testGetDocumentPositionShipTo(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        // Name

        static::$document->getDocumentPositionShipToName($newName);

        $this->assertNull($newName);

        // Description

        static::$document->getDocumentPositionShipToDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentPositionShipToRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        // ID

        $this->assertFalse(static::$document->firstDocumentPositionShipToId());

        static::$document->getDocumentPositionShipToId($newId);

        $this->assertNull($newId);

        $this->assertFalse(static::$document->nextDocumentPositionShipToId());

        // Global ID

        $this->assertFalse(static::$document->firstDocumentPositionShipToGlobalId());

        static::$document->getDocumentPositionShipToGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentPositionShipToGlobalId());

        static::$document->getDocumentPositionShipToGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentPositionShipToGlobalId());

        // Tax Registration

        $this->assertFalse(static::$document->firstDocumentPositionShipToTaxRegistration());

        static::$document->getDocumentPositionShipToTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertNull($newTaxRegistrationId);
        $this->assertNull($newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentPositionShipToTaxRegistration());

        // Address

        $this->assertFalse(static::$document->firstDocumentPositionShipToAddress());

        static::$document->getDocumentPositionShipToAddress(
            $newAddressLine1,
            $newAddressLine2,
            $newAddressLine3,
            $newPostcode,
            $newCity,
            $newCountryId,
            $newSubDivision
        );

        $this->assertNull($newAddressLine1);
        $this->assertNull($newAddressLine2);
        $this->assertNull($newAddressLine3);
        $this->assertNull($newPostcode);
        $this->assertNull($newCity);
        $this->assertNull($newCountryId);
        $this->assertNull($newSubDivision);

        $this->assertFalse(static::$document->nextDocumentPositionShipToAddress());

        // Legal Organisation

        $this->assertFalse(static::$document->firstDocumentPositionShipToLegalOrganisation());

        static::$document->getDocumentPositionShipToLegalOrganisation($newType, $newId, $newName);

        $this->assertNull($newType);
        $this->assertNull($newId);
        $this->assertNull($newName);

        $this->assertFalse(static::$document->nextDocumentPositionShipToLegalOrganisation());

        // Contact

        $this->assertFalse(static::$document->firstDocumentPositionShipToContact());

        static::$document->getDocumentPositionShipToContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertNull($newPersonName);
        $this->assertNull($newDepartmentName);
        $this->assertNull($newPhoneNumber);
        $this->assertNull($newFaxNumber);
        $this->assertNull($newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentPositionShipToContact());

        // Communication

        $this->assertFalse(static::$document->firstDocumentPositionShipToCommunication());

        static::$document->getDocumentPositionShipToCommunication($newType, $newUri);

        $this->assertNull($newType);
        $this->assertNull($newUri);

        $this->assertFalse(static::$document->nextDocumentPositionShipToCommunication());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testGetDocumentPositionUltimateShipTo(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        // Name

        static::$document->getDocumentPositionUltimateShipToName($newName);

        $this->assertNull($newName);

        // Description

        static::$document->getDocumentPositionUltimateShipToDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentPositionUltimateShipToRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        // ID

        $this->assertFalse(static::$document->firstDocumentPositionUltimateShipToId());

        static::$document->getDocumentPositionUltimateShipToId($newId);

        $this->assertNull($newId);

        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToId());

        // Global ID

        $this->assertFalse(static::$document->firstDocumentPositionUltimateShipToGlobalId());

        static::$document->getDocumentPositionUltimateShipToGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToGlobalId());

        static::$document->getDocumentPositionUltimateShipToGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertNull($newGlobalId);
        $this->assertNull($newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToGlobalId());

        // Tax Registration

        $this->assertFalse(static::$document->firstDocumentPositionUltimateShipToTaxRegistration());

        static::$document->getDocumentPositionUltimateShipToTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertNull($newTaxRegistrationId);
        $this->assertNull($newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToTaxRegistration());

        // Address

        $this->assertFalse(static::$document->firstDocumentPositionUltimateShipToAddress());

        static::$document->getDocumentPositionUltimateShipToAddress(
            $newAddressLine1,
            $newAddressLine2,
            $newAddressLine3,
            $newPostcode,
            $newCity,
            $newCountryId,
            $newSubDivision
        );

        $this->assertNull($newAddressLine1);
        $this->assertNull($newAddressLine2);
        $this->assertNull($newAddressLine3);
        $this->assertNull($newPostcode);
        $this->assertNull($newCity);
        $this->assertNull($newCountryId);
        $this->assertNull($newSubDivision);

        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToAddress());

        // Legal Organisation

        $this->assertFalse(static::$document->firstDocumentPositionUltimateShipToLegalOrganisation());

        static::$document->getDocumentPositionUltimateShipToLegalOrganisation($newType, $newId, $newName);

        $this->assertNull($newType);
        $this->assertNull($newId);
        $this->assertNull($newName);

        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToLegalOrganisation());

        // Contact

        $this->assertFalse(static::$document->firstDocumentPositionUltimateShipToContact());

        static::$document->getDocumentPositionUltimateShipToContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertNull($newPersonName);
        $this->assertNull($newDepartmentName);
        $this->assertNull($newPhoneNumber);
        $this->assertNull($newFaxNumber);
        $this->assertNull($newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToContact());

        // Communication

        $this->assertFalse(static::$document->firstDocumentPositionUltimateShipToCommunication());

        static::$document->getDocumentPositionUltimateShipToCommunication($newType, $newUri);

        $this->assertNull($newType);
        $this->assertNull($newUri);

        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToCommunication());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testGetDocumentPositionSupplyChainEvent(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        static::$document->getDocumentPositionSupplyChainEvent($newDate);

        $this->assertNotInstanceOf(DateTimeInterface::class, $newDate);

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionBillingPeriod(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionBillingPeriod());

        static::$document->getDocumentPositionBillingPeriod(
            $newStartDate,
            $newEndDate,
            $newDescription
        );

        $this->assertSame('19700101', $newStartDate?->format('Ymd'));
        $this->assertSame('19700131', $newEndDate?->format('Ymd'));
        $this->assertNull($newDescription);

        $this->assertFalse(static::$document->nextDocumentPositionBillingPeriod());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionTax(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionTax());

        static::$document->getDocumentPositionTax(
            $newTaxCategory,
            $newTaxType,
            $newTaxAmount,
            $newTaxPercent,
            $newExemptionReason,
            $newExemptionReasonCode,
        );

        $this->assertSame('S', $newTaxCategory);
        $this->assertSame('VAT', $newTaxType);
        $this->assertNull($newTaxAmount);
        $this->assertEqualsWithDelta(7.0, $newTaxPercent, PHP_FLOAT_EPSILON);
        $this->assertNull($newExemptionReason);
        $this->assertNull($newExemptionReasonCode);

        $this->assertFalse(static::$document->nextDocumentPositionTax());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionAllowanceCharge(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionAllowanceCharge());

        static::$document->getDocumentPositionAllowanceCharge(
            $newChargeIndicator,
            $newAllowanceChargeAmount,
            $newAllowanceChargeBaseAmount,
            $newAllowanceChargeReason,
            $newAllowanceChargeReasonCode,
            $newAllowanceChargePercent
        );

        $this->assertTrue($newChargeIndicator);
        $this->assertEqualsWithDelta(10.00, $newAllowanceChargeAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(100.00, $newAllowanceChargeBaseAmount, PHP_FLOAT_EPSILON);
        $this->assertSame('Reason', $newAllowanceChargeReason);
        $this->assertSame('ReasonCode', $newAllowanceChargeReasonCode);
        $this->assertEqualsWithDelta(10.00, $newAllowanceChargePercent, PHP_FLOAT_EPSILON);

        $this->assertTrue(static::$document->nextDocumentPositionAllowanceCharge());

        static::$document->getDocumentPositionAllowanceCharge(
            $newChargeIndicator,
            $newAllowanceChargeAmount,
            $newAllowanceChargeBaseAmount,
            $newAllowanceChargeReason,
            $newAllowanceChargeReasonCode,
            $newAllowanceChargePercent
        );

        $this->assertFalse($newChargeIndicator);
        $this->assertEqualsWithDelta(1.00, $newAllowanceChargeAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(10.00, $newAllowanceChargeBaseAmount, PHP_FLOAT_EPSILON);
        $this->assertSame('Reason2', $newAllowanceChargeReason);
        $this->assertSame('ReasonCode2', $newAllowanceChargeReasonCode);
        $this->assertEqualsWithDelta(1.00, $newAllowanceChargePercent, PHP_FLOAT_EPSILON);

        $this->assertFalse(static::$document->nextDocumentPositionAllowanceCharge());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstGetDocumentPositionSummation(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionSummation());

        static::$document->getDocumentPositionSummation(
            $newNetAmount,
            $newChargeTotalAmount,
            $newDiscountTotalAmount,
            $newTaxTotalAmount,
            $newGrossAmount
        );

        $this->assertEqualsWithDelta(100.00, $newNetAmount, PHP_FLOAT_EPSILON);
        $this->assertNull($newChargeTotalAmount);
        $this->assertNull($newDiscountTotalAmount);
        $this->assertNull($newTaxTotalAmount);
        $this->assertNull($newGrossAmount);

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionPostingReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionPostingReference());

        static::$document->getDocumentPositionPostingReference($newType, $newAccountId);

        $this->assertNull($newType);
        $this->assertSame('PREF-1', $newAccountId);

        $this->assertFalse(static::$document->nextDocumentPositionPostingReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testConvertToDTO(): void
    {
        static::$document->convertToDTO($documentDTO);

        $this->assertInstanceOf(InvoiceSuiteDocumentHeaderDTO::class, $documentDTO);

        // General information

        $this->assertSame('2025-04-000001', $documentDTO->getNumber());
        $this->assertSame('380', $documentDTO->getType());
        $this->assertNull($documentDTO->getDescription());
        $this->assertNull($documentDTO->getLanguage());
        $this->assertInstanceOf(DateTimeInterface::class, $documentDTO->getDate());
        $this->assertSame('19700101', $documentDTO->getDate()->format('Ymd'));
        $this->assertNull($documentDTO->getCompleteDate());
        $this->assertSame('EUR', $documentDTO->getCurrency());
        $this->assertSame('GBP', $documentDTO->getTaxCurrency());
        $this->assertNull($documentDTO->getIsCopy());
        $this->assertNull($documentDTO->getIsTest());

        // Supply chain events

        $this->assertCount(1, $documentDTO->getSupplyChainEvents());

        $this->assertInstanceOf(DateTimeInterface::class, $documentDTO->getSupplyChainEvents()[0]);
        $this->assertSame('19700101', $documentDTO->getSupplyChainEvents()[0]->format('Ymd'));

        // Notes

        $this->assertCount(2, $documentDTO->getNotes());

        $note = $documentDTO->getNotes()[0];

        $this->assertInstanceOf(InvoiceSuiteNoteDTO::class, $note);
        $this->assertSame('Some content', $note->getContent());
        $this->assertNull($note->getContentCode());
        $this->assertSame('SC00', $note->getSubjectCode());

        $note = $documentDTO->getNotes()[1];

        $this->assertInstanceOf(InvoiceSuiteNoteDTO::class, $note);
        $this->assertSame('Some other content', $note->getContent());
        $this->assertNull($note->getContentCode());
        $this->assertSame('SC99', $note->getSubjectCode());

        // Billing periods

        $this->assertCount(1, $documentDTO->getBillingPeriods());

        $billingPeriod = $documentDTO->getBillingPeriods()[0];

        $this->assertInstanceOf(InvoiceSuiteDateRangeDTO::class, $billingPeriod);
        $this->assertInstanceOf(DateTimeInterface::class, $billingPeriod->getStartDate());
        $this->assertSame('19700101', $billingPeriod->getStartDate()->format('Ymd'));
        $this->assertInstanceOf(DateTimeInterface::class, $billingPeriod->getEndDate());
        $this->assertSame('19700131', $billingPeriod->getEndDate()->format('Ymd'));
        $this->assertNull($billingPeriod->getDescription());

        // Posting references

        $this->assertCount(1, $documentDTO->getPostingReferences());

        $postingReference = $documentDTO->getPostingReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $postingReference);
        $this->assertSame('PREF-1', $postingReference->getId());
        $this->assertNull($postingReference->getIdType());

        // Seller order references

        $this->assertCount(1, $documentDTO->getSellerOrderReferences());

        $sellerOrderReference = $documentDTO->getSellerOrderReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentDTO::class, $sellerOrderReference);
        $this->assertSame('SO-1', $sellerOrderReference->getReferenceNumber());
        $this->assertNull($sellerOrderReference->getReferenceDate());

        // Buyer order references

        $this->assertCount(1, $documentDTO->getBuyerOrderReferences());

        $buyerOrderReference = $documentDTO->getBuyerOrderReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentDTO::class, $buyerOrderReference);
        $this->assertSame('BO-1', $buyerOrderReference->getReferenceNumber());
        $this->assertNull($buyerOrderReference->getReferenceDate());

        // Quotation references

        $this->assertSame([], $documentDTO->getQuotationReferences());

        // Contract references

        $this->assertCount(1, $documentDTO->getContractReferences());

        $contractReference = $documentDTO->getContractReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentDTO::class, $contractReference);
        $this->assertSame('CON-1', $contractReference->getReferenceNumber());
        $this->assertNull($contractReference->getReferenceDate());

        // Additional references

        $this->assertCount(2, $documentDTO->getAdditionalReferences());

        $additionalReference = $documentDTO->getAdditionalReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentExtDTO::class, $additionalReference);
        $this->assertSame('ADD-1', $additionalReference->getReferenceNumber());
        $this->assertNull($additionalReference->getReferenceDate());
        $this->assertSame('typecode', $additionalReference->getTypeCode());
        $this->assertSame('reftypecode', $additionalReference->getReferenceTypeCode());
        $this->assertSame('description', $additionalReference->getDescription());
        $this->assertNull($additionalReference->getAttachment());

        $additionalReference = $documentDTO->getAdditionalReferences()[1];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentExtDTO::class, $additionalReference);
        $this->assertSame('ADD-2', $additionalReference->getReferenceNumber());
        $this->assertNull($additionalReference->getReferenceDate());
        $this->assertSame('typecode2', $additionalReference->getTypeCode());
        $this->assertSame('reftypecode2', $additionalReference->getReferenceTypeCode());
        $this->assertSame('description2', $additionalReference->getDescription());
        $this->assertNull($additionalReference->getAttachment());

        // Invoice references

        $this->assertCount(2, $documentDTO->getInvoiceReferences());

        $invoiceReference = $documentDTO->getInvoiceReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentExtDTO::class, $invoiceReference);
        $this->assertSame('INVREF-1', $invoiceReference->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $invoiceReference->getReferenceDate());
        $this->assertSame('19700101', $invoiceReference->getReferenceDate()->format('Ymd'));
        $this->assertNull($invoiceReference->getTypeCode());
        $this->assertNull($invoiceReference->getReferenceTypeCode());
        $this->assertNull($invoiceReference->getDescription());
        $this->assertNull($invoiceReference->getAttachment());

        $invoiceReference = $documentDTO->getInvoiceReferences()[1];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentExtDTO::class, $invoiceReference);
        $this->assertSame('INVREF-2', $invoiceReference->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $invoiceReference->getReferenceDate());
        $this->assertSame('19700102', $invoiceReference->getReferenceDate()->format('Ymd'));
        $this->assertNull($invoiceReference->getTypeCode());
        $this->assertNull($invoiceReference->getReferenceTypeCode());
        $this->assertNull($invoiceReference->getDescription());
        $this->assertNull($invoiceReference->getAttachment());

        // Project references

        $this->assertCount(1, $documentDTO->getProjectReferences());

        $projectReference = $documentDTO->getProjectReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteProjectDTO::class, $projectReference);
        $this->assertSame('PROJECT-1', $projectReference->getProjectNumber());
        $this->assertSame('Project 1', $projectReference->getProjectName());

        // Ultimate customer order references

        $this->assertSame([], $documentDTO->getUltimateCustomerOrderReferences());

        // Despatch advice references

        $this->assertCount(1, $documentDTO->getDespatchAdviceReferences());

        $despatchAdviceReference = $documentDTO->getDespatchAdviceReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentDTO::class, $despatchAdviceReference);
        $this->assertSame('DESPADV-1', $despatchAdviceReference->getReferenceNumber());
        $this->assertNull($despatchAdviceReference->getReferenceDate());

        // Receiving advice references

        $this->assertCount(1, $documentDTO->getReceivingAdviceReferences());

        $receivingAdviceReference = $documentDTO->getReceivingAdviceReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentDTO::class, $receivingAdviceReference);
        $this->assertSame('RECADV-1', $receivingAdviceReference->getReferenceNumber());
        $this->assertNull($receivingAdviceReference->getReferenceDate());

        // Delivery note references

        $this->assertSame([], $documentDTO->getDeliveryNoteReferences());

        // Seller party

        $sellerParty = $documentDTO->getSellerParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $sellerParty);
        $this->assertSame(['Lieferant GmbH'], $sellerParty->getNames());
        $this->assertSame(['Lieferant GmbH Description'], $sellerParty->getDescriptions());
        $this->assertSame([], $sellerParty->getRoleCodes());

        $this->assertCount(2, $sellerParty->getIds());

        $id = $sellerParty->getIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $id);
        $this->assertSame('0815-4711', $id->getId());
        $this->assertNull($id->getIdType());

        $id = $sellerParty->getIds()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $id);
        $this->assertSame('0815-4712', $id->getId());
        $this->assertNull($id->getIdType());

        $this->assertCount(2, $sellerParty->getGlobalIds());

        $globalId = $sellerParty->getGlobalIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('11111', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $globalId = $sellerParty->getGlobalIds()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('22222', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $this->assertCount(3, $sellerParty->getTaxRegistrations());

        $taxRegistration = $sellerParty->getTaxRegistrations()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('893489787987', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());

        $taxRegistration = $sellerParty->getTaxRegistrations()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('893489787987-X', $taxRegistration->getId());
        $this->assertSame('FC', $taxRegistration->getIdType());

        $taxRegistration = $sellerParty->getTaxRegistrations()[2];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('893489787987-AA', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());

        $this->assertCount(1, $sellerParty->getAddresses());

        $address = $sellerParty->getAddresses()[0];

        $this->assertInstanceOf(InvoiceSuiteAddressDTO::class, $address);
        $this->assertSame('Line 1', $address->getAddressLine1());
        $this->assertSame('Line 2', $address->getAddressLine2());
        $this->assertSame('Line 3', $address->getAddressLine3());
        $this->assertSame('06108', $address->getPostcode());
        $this->assertSame('City', $address->getCity());
        $this->assertSame('DE', $address->getCountry());
        $this->assertSame('Bavaria', $address->getSubDivision());

        $this->assertCount(1, $sellerParty->getLegalOrganisations());

        $legalOrganisation = $sellerParty->getLegalOrganisations()[0];

        $this->assertInstanceOf(InvoiceSuiteOrganisationDTO::class, $legalOrganisation);
        $this->assertSame('3874837489237', $legalOrganisation->getId());
        $this->assertSame('8884', $legalOrganisation->getIdType());
        $this->assertSame('Lieferant AG', $legalOrganisation->getName());

        $this->assertCount(1, $sellerParty->getContacts());

        $contact = $sellerParty->getContacts()[0];

        $this->assertInstanceOf(InvoiceSuiteContactDTO::class, $contact);
        $this->assertSame('Horst Meier', $contact->getPersonName());
        $this->assertSame('Buchhaltung', $contact->getDepartmentName());
        $this->assertSame('0815-4711', $contact->getPhoneNumber());
        $this->assertNull($contact->getFaxNumber());
        $this->assertSame('horst.meier@lieferant.de', $contact->getEmailAddress());

        $this->assertCount(1, $sellerParty->getCommunications());

        $communication = $sellerParty->getCommunications()[0];

        $this->assertInstanceOf(InvoiceSuiteCommunicationDTO::class, $communication);
        $this->assertSame('info@lieferant.de', $communication->getId());
        $this->assertSame('EM', $communication->getIdType());

        // Buyer party

        $buyerParty = $documentDTO->getBuyerParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $buyerParty);
        $this->assertSame(['Kunde GmbH'], $buyerParty->getNames());
        $this->assertSame([], $buyerParty->getDescriptions());
        $this->assertSame([], $buyerParty->getRoleCodes());

        $this->assertCount(1, $buyerParty->getIds());

        $id = $buyerParty->getIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $id);
        $this->assertSame('0815-4711', $id->getId());
        $this->assertNull($id->getIdType());

        $this->assertCount(2, $buyerParty->getGlobalIds());

        $globalId = $buyerParty->getGlobalIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('11111', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $globalId = $buyerParty->getGlobalIds()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('22222', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $this->assertCount(1, $buyerParty->getTaxRegistrations());

        $taxRegistration = $buyerParty->getTaxRegistrations()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('893489787987', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());

        $this->assertCount(1, $buyerParty->getAddresses());

        $address = $buyerParty->getAddresses()[0];

        $this->assertInstanceOf(InvoiceSuiteAddressDTO::class, $address);
        $this->assertSame('Line 1', $address->getAddressLine1());
        $this->assertSame('Line 2', $address->getAddressLine2());
        $this->assertSame('Line 3', $address->getAddressLine3());
        $this->assertSame('06108', $address->getPostcode());
        $this->assertSame('City', $address->getCity());
        $this->assertSame('DE', $address->getCountry());
        $this->assertSame('Bavaria', $address->getSubDivision());

        $this->assertCount(1, $buyerParty->getLegalOrganisations());

        $legalOrganisation = $buyerParty->getLegalOrganisations()[0];

        $this->assertInstanceOf(InvoiceSuiteOrganisationDTO::class, $legalOrganisation);
        $this->assertSame('3874837489237', $legalOrganisation->getId());
        $this->assertSame('8884', $legalOrganisation->getIdType());
        $this->assertSame('Kunde AG', $legalOrganisation->getName());

        $this->assertCount(1, $buyerParty->getContacts());

        $contact = $buyerParty->getContacts()[0];

        $this->assertInstanceOf(InvoiceSuiteContactDTO::class, $contact);
        $this->assertSame('Horst Meier', $contact->getPersonName());
        $this->assertSame('Buchhaltung', $contact->getDepartmentName());
        $this->assertSame('0815-4711', $contact->getPhoneNumber());
        $this->assertNull($contact->getFaxNumber());
        $this->assertSame('horst.meier@kunde.de', $contact->getEmailAddress());

        $this->assertCount(1, $buyerParty->getCommunications());

        $communication = $buyerParty->getCommunications()[0];

        $this->assertInstanceOf(InvoiceSuiteCommunicationDTO::class, $communication);
        $this->assertSame('info@kunde.de', $communication->getId());
        $this->assertSame('EM', $communication->getIdType());

        // Seller tax representative party

        $sellerTaxRepresentativeParty = $documentDTO->getSellerTaxRepresentativeParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $sellerTaxRepresentativeParty);
        $this->assertSame(['Tax GmbH'], $sellerTaxRepresentativeParty->getNames());
        $this->assertSame([], $sellerTaxRepresentativeParty->getDescriptions());
        $this->assertSame([], $sellerTaxRepresentativeParty->getRoleCodes());
        $this->assertSame([], $sellerTaxRepresentativeParty->getIds());
        $this->assertSame([], $sellerTaxRepresentativeParty->getGlobalIds());

        $this->assertCount(1, $sellerTaxRepresentativeParty->getTaxRegistrations());

        $taxRegistration = $sellerTaxRepresentativeParty->getTaxRegistrations()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('893489787987', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());

        $this->assertCount(1, $sellerTaxRepresentativeParty->getAddresses());

        $address = $sellerTaxRepresentativeParty->getAddresses()[0];

        $this->assertInstanceOf(InvoiceSuiteAddressDTO::class, $address);
        $this->assertSame('Line 1', $address->getAddressLine1());
        $this->assertSame('Line 2', $address->getAddressLine2());
        $this->assertSame('Line 3', $address->getAddressLine3());
        $this->assertSame('06108', $address->getPostcode());
        $this->assertSame('City', $address->getCity());
        $this->assertSame('DE', $address->getCountry());
        $this->assertSame('Bavaria', $address->getSubDivision());
        $this->assertSame([], $sellerTaxRepresentativeParty->getLegalOrganisations());
        $this->assertSame([], $sellerTaxRepresentativeParty->getContacts());
        $this->assertSame([], $sellerTaxRepresentativeParty->getCommunications());

        // Buyer tax representative party

        $buyerTaxRepresentativeParty = $documentDTO->getBuyerTaxRepresentativeParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $buyerTaxRepresentativeParty);
        $this->assertSame([], $buyerTaxRepresentativeParty->getNames());
        $this->assertSame([], $buyerTaxRepresentativeParty->getDescriptions());
        $this->assertSame([], $buyerTaxRepresentativeParty->getRoleCodes());
        $this->assertSame([], $buyerTaxRepresentativeParty->getIds());
        $this->assertSame([], $buyerTaxRepresentativeParty->getGlobalIds());
        $this->assertSame([], $buyerTaxRepresentativeParty->getTaxRegistrations());
        $this->assertSame([], $buyerTaxRepresentativeParty->getAddresses());
        $this->assertSame([], $buyerTaxRepresentativeParty->getLegalOrganisations());
        $this->assertSame([], $buyerTaxRepresentativeParty->getContacts());
        $this->assertSame([], $buyerTaxRepresentativeParty->getCommunications());

        // Sales agent party

        $salesAgentParty = $documentDTO->getSalesAgentParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $salesAgentParty);
        $this->assertSame([], $salesAgentParty->getNames());
        $this->assertSame([], $salesAgentParty->getDescriptions());
        $this->assertSame([], $salesAgentParty->getRoleCodes());
        $this->assertSame([], $salesAgentParty->getIds());
        $this->assertSame([], $salesAgentParty->getGlobalIds());
        $this->assertSame([], $salesAgentParty->getTaxRegistrations());
        $this->assertSame([], $salesAgentParty->getAddresses());
        $this->assertSame([], $salesAgentParty->getLegalOrganisations());
        $this->assertSame([], $salesAgentParty->getContacts());
        $this->assertSame([], $salesAgentParty->getCommunications());

        // Buyer agent party

        $buyerAgentParty = $documentDTO->getBuyerAgentParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $buyerAgentParty);
        $this->assertSame([], $buyerAgentParty->getNames());
        $this->assertSame([], $buyerAgentParty->getDescriptions());
        $this->assertSame([], $buyerAgentParty->getRoleCodes());
        $this->assertSame([], $buyerAgentParty->getIds());
        $this->assertSame([], $buyerAgentParty->getGlobalIds());
        $this->assertSame([], $buyerAgentParty->getTaxRegistrations());
        $this->assertSame([], $buyerAgentParty->getAddresses());
        $this->assertSame([], $buyerAgentParty->getLegalOrganisations());
        $this->assertSame([], $buyerAgentParty->getContacts());
        $this->assertSame([], $buyerAgentParty->getCommunications());

        // Product end user party

        $productEndUserParty = $documentDTO->getProductEndUserParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $productEndUserParty);
        $this->assertSame([], $productEndUserParty->getNames());
        $this->assertSame([], $productEndUserParty->getDescriptions());
        $this->assertSame([], $productEndUserParty->getRoleCodes());
        $this->assertSame([], $productEndUserParty->getIds());
        $this->assertSame([], $productEndUserParty->getGlobalIds());
        $this->assertSame([], $productEndUserParty->getTaxRegistrations());
        $this->assertSame([], $productEndUserParty->getAddresses());
        $this->assertSame([], $productEndUserParty->getLegalOrganisations());
        $this->assertSame([], $productEndUserParty->getContacts());
        $this->assertSame([], $productEndUserParty->getCommunications());

        // Ship to party

        $shipToParty = $documentDTO->getShipToParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $shipToParty);
        $this->assertSame(['Ship To GmbH'], $shipToParty->getNames());
        $this->assertSame([], $shipToParty->getDescriptions());
        $this->assertSame([], $shipToParty->getRoleCodes());

        $this->assertCount(1, $shipToParty->getIds());

        $id = $shipToParty->getIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $id);
        $this->assertSame('0815-4711-SH', $id->getId());
        $this->assertNull($id->getIdType());

        $this->assertCount(2, $shipToParty->getGlobalIds());

        $globalId = $shipToParty->getGlobalIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('11111-SH', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $globalId = $shipToParty->getGlobalIds()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('22222-SH', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());
        $this->assertSame([], $shipToParty->getTaxRegistrations());

        $this->assertCount(1, $shipToParty->getAddresses());

        $address = $shipToParty->getAddresses()[0];

        $this->assertInstanceOf(InvoiceSuiteAddressDTO::class, $address);
        $this->assertSame('Address 1', $address->getAddressLine1());
        $this->assertSame('Address 2', $address->getAddressLine2());
        $this->assertSame('Address 3', $address->getAddressLine3());
        $this->assertSame('99999', $address->getPostcode());
        $this->assertSame('Town', $address->getCity());
        $this->assertSame('DE', $address->getCountry());
        $this->assertSame('Saxony', $address->getSubDivision());
        $this->assertSame([], $shipToParty->getLegalOrganisations());
        $this->assertSame([], $shipToParty->getContacts());
        $this->assertSame([], $shipToParty->getCommunications());

        // Ultimate ship to party

        $ultimateShipToParty = $documentDTO->getUltimateShipToParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $ultimateShipToParty);
        $this->assertSame([], $ultimateShipToParty->getNames());
        $this->assertSame([], $ultimateShipToParty->getDescriptions());
        $this->assertSame([], $ultimateShipToParty->getRoleCodes());
        $this->assertSame([], $ultimateShipToParty->getIds());
        $this->assertSame([], $ultimateShipToParty->getGlobalIds());
        $this->assertSame([], $ultimateShipToParty->getTaxRegistrations());
        $this->assertSame([], $ultimateShipToParty->getAddresses());
        $this->assertSame([], $ultimateShipToParty->getLegalOrganisations());
        $this->assertSame([], $ultimateShipToParty->getContacts());
        $this->assertSame([], $ultimateShipToParty->getCommunications());

        // Ship from party

        $shipFromParty = $documentDTO->getShipFromParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $shipFromParty);
        $this->assertSame([], $shipFromParty->getNames());
        $this->assertSame([], $shipFromParty->getDescriptions());
        $this->assertSame([], $shipFromParty->getRoleCodes());
        $this->assertSame([], $shipFromParty->getIds());
        $this->assertSame([], $shipFromParty->getGlobalIds());
        $this->assertSame([], $shipFromParty->getTaxRegistrations());
        $this->assertSame([], $shipFromParty->getAddresses());
        $this->assertSame([], $shipFromParty->getLegalOrganisations());
        $this->assertSame([], $shipFromParty->getContacts());
        $this->assertSame([], $shipFromParty->getCommunications());

        // Invoicer party

        $invoicerParty = $documentDTO->getInvoicerParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $invoicerParty);
        $this->assertSame([], $invoicerParty->getNames());
        $this->assertSame([], $invoicerParty->getDescriptions());
        $this->assertSame([], $invoicerParty->getRoleCodes());
        $this->assertSame([], $invoicerParty->getIds());
        $this->assertSame([], $invoicerParty->getGlobalIds());
        $this->assertSame([], $invoicerParty->getTaxRegistrations());
        $this->assertSame([], $invoicerParty->getAddresses());
        $this->assertSame([], $invoicerParty->getLegalOrganisations());
        $this->assertSame([], $invoicerParty->getContacts());
        $this->assertSame([], $invoicerParty->getCommunications());

        // Invoicee party

        $invoiceeParty = $documentDTO->getInvoiceeParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $invoiceeParty);
        $this->assertSame([], $invoiceeParty->getNames());
        $this->assertSame([], $invoiceeParty->getDescriptions());
        $this->assertSame([], $invoiceeParty->getRoleCodes());
        $this->assertSame([], $invoiceeParty->getIds());
        $this->assertSame([], $invoiceeParty->getGlobalIds());
        $this->assertSame([], $invoiceeParty->getTaxRegistrations());
        $this->assertSame([], $invoiceeParty->getAddresses());
        $this->assertSame([], $invoiceeParty->getLegalOrganisations());
        $this->assertSame([], $invoiceeParty->getContacts());
        $this->assertSame([], $invoiceeParty->getCommunications());

        // Payee party

        $payeeParty = $documentDTO->getPayeeParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $payeeParty);
        $this->assertSame(['Payee GmbH'], $payeeParty->getNames());
        $this->assertSame([], $payeeParty->getDescriptions());
        $this->assertSame([], $payeeParty->getRoleCodes());

        $this->assertCount(1, $payeeParty->getIds());

        $id = $payeeParty->getIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $id);
        $this->assertSame('0815-4711-PEE', $id->getId());
        $this->assertNull($id->getIdType());

        $this->assertCount(2, $payeeParty->getGlobalIds());

        $globalId = $payeeParty->getGlobalIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('11111-PEE', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $globalId = $payeeParty->getGlobalIds()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('22222-PEE', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());
        $this->assertSame([], $payeeParty->getTaxRegistrations());
        $this->assertSame([], $payeeParty->getAddresses());

        $this->assertCount(1, $payeeParty->getLegalOrganisations());

        $legalOrganisation = $payeeParty->getLegalOrganisations()[0];

        $this->assertInstanceOf(InvoiceSuiteOrganisationDTO::class, $legalOrganisation);
        $this->assertSame('3874837489237', $legalOrganisation->getId());
        $this->assertSame('8884', $legalOrganisation->getIdType());
        $this->assertNull($legalOrganisation->getName());
        $this->assertSame([], $payeeParty->getContacts());
        $this->assertSame([], $payeeParty->getCommunications());

        // Payer party

        $payerParty = $documentDTO->getPayerParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $payerParty);
        $this->assertSame([], $payerParty->getNames());
        $this->assertSame([], $payerParty->getDescriptions());
        $this->assertSame([], $payerParty->getRoleCodes());
        $this->assertSame([], $payerParty->getIds());
        $this->assertSame([], $payerParty->getGlobalIds());
        $this->assertSame([], $payerParty->getTaxRegistrations());
        $this->assertSame([], $payerParty->getAddresses());
        $this->assertSame([], $payerParty->getLegalOrganisations());
        $this->assertSame([], $payerParty->getContacts());
        $this->assertSame([], $payerParty->getCommunications());

        // Payment means

        $this->assertCount(2, $documentDTO->getPaymentMeans());

        $paymentMean = $documentDTO->getPaymentMeans()[0];

        $this->assertInstanceOf(InvoiceSuitePaymentMeanDTO::class, $paymentMean);
        $this->assertSame('typecode', $paymentMean->getTypeCode());
        $this->assertSame('name', $paymentMean->getName());
        $this->assertSame('financialCardId', $paymentMean->getFinancialCardId());
        $this->assertSame('financialCardHolder', $paymentMean->getFinancialCardHolder());
        $this->assertSame('buyeriban', $paymentMean->getBuyerIban());
        $this->assertSame('payeeiban', $paymentMean->getPayeeIban());
        $this->assertSame('payeeaccountname', $paymentMean->getPayeeAccountName());
        $this->assertSame('payeeProprietaryId', $paymentMean->getPayeeProprietaryId());
        $this->assertSame('payeeBic', $paymentMean->getPayeeBic());
        $this->assertSame('paymentReference2', $paymentMean->getPaymentReference());
        $this->assertSame('MANDATE-1', $paymentMean->getMandate());
        $this->assertNull($paymentMean->getBuyerAccountName());

        $paymentMean = $documentDTO->getPaymentMeans()[1];

        $this->assertInstanceOf(InvoiceSuitePaymentMeanDTO::class, $paymentMean);
        $this->assertSame('typecode2', $paymentMean->getTypeCode());
        $this->assertSame('name2', $paymentMean->getName());
        $this->assertSame('financialCardId2', $paymentMean->getFinancialCardId());
        $this->assertSame('financialCardHolder2', $paymentMean->getFinancialCardHolder());
        $this->assertSame('buyeriban2', $paymentMean->getBuyerIban());
        $this->assertSame('payeeiban2', $paymentMean->getPayeeIban());
        $this->assertSame('payeeaccountname2', $paymentMean->getPayeeAccountName());
        $this->assertSame('payeeProprietaryId2', $paymentMean->getPayeeProprietaryId());
        $this->assertSame('payeeBic2', $paymentMean->getPayeeBic());
        $this->assertSame('paymentReference2', $paymentMean->getPaymentReference());
        $this->assertSame('MANDATE-1', $paymentMean->getMandate());
        $this->assertNull($paymentMean->getBuyerAccountName());

        // Payment terms

        $this->assertCount(1, $documentDTO->getPaymentTerms());

        $paymentTerm = $documentDTO->getPaymentTerms()[0];

        $this->assertInstanceOf(InvoiceSuitePaymentTermDTO::class, $paymentTerm);
        $this->assertSame('Payment Term Description 1', $paymentTerm->getDescription());
        $this->assertInstanceOf(DateTimeInterface::class, $paymentTerm->getDueDate());
        $this->assertSame('19700131', $paymentTerm->getDueDate()->format('Ymd'));
        $this->assertSame([], $paymentTerm->getDiscountTerms());
        $this->assertSame([], $paymentTerm->getPenaltyTerms());
        $this->assertSame('MANDATE-1', $paymentTerm->getMandate());

        // Creditor references

        $this->assertCount(1, $documentDTO->getCreditorReferences());

        $creditorReference = $documentDTO->getCreditorReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $creditorReference);
        $this->assertSame('CREDREF-1', $creditorReference->getId());
        $this->assertNull($creditorReference->getIdType());

        // Payment references

        $this->assertCount(1, $documentDTO->getPaymentReferences());

        $paymentReference = $documentDTO->getPaymentReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $paymentReference);
        $this->assertSame('paymentReference2', $paymentReference->getId());
        $this->assertNull($paymentReference->getIdType());

        // Buyer references

        $this->assertCount(1, $documentDTO->getBuyerReferences());

        $buyerReference = $documentDTO->getBuyerReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $buyerReference);
        $this->assertSame('LEITWEGID', $buyerReference->getId());
        $this->assertNull($buyerReference->getIdType());

        // Positions

        $this->assertCount(1, $documentDTO->getPositions());

        $position = $documentDTO->getPositions()[0];

        $this->assertInstanceOf(InvoiceSuiteDocumentPositionDTO::class, $position);
        $this->assertSame('1.1', $position->getLineId());
        $this->assertNull($position->getParentLineId());
        $this->assertNull($position->getLineStatus());
        $this->assertNull($position->getLineStatusReason());

        $this->assertCount(1, $position->getNote());

        $note = $position->getNote()[0];

        $this->assertInstanceOf(InvoiceSuiteNoteDTO::class, $note);
        $this->assertSame('CONTENT-1', $note->getContent());
        $this->assertNull($note->getContentCode());
        $this->assertNull($note->getSubjectCode());

        $product = $position->getProduct();

        $this->assertInstanceOf(InvoiceSuiteProductDTO::class, $product);
        $this->assertNull($product->getId());
        $this->assertSame('PRODUCTNAME-1', $product->getName());
        $this->assertSame('PRODUCTDESC-1', $product->getDescription());
        $this->assertSame('PRODUCTSELLERID-1', $product->getSellerId());
        $this->assertSame('PRODUCTBUYER-1', $product->getBuyerId());

        $globalId = $product->getGlobalId();

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('PRODUCTGLOBALID-1', $globalId->getId());
        $this->assertSame('PRODUCTGLOBALIDTYPE-1', $globalId->getIdType());
        $this->assertNull($product->getIndustryId());
        $this->assertNull($product->getModelId());
        $this->assertNull($product->getBatchId());
        $this->assertNull($product->getBrandName());
        $this->assertNull($product->getModelName());
        $this->assertSame('PRODUCTCOUNTRY-1', $product->getOriginTradeCountry());

        $this->assertCount(2, $product->getCharacteristics());

        $characteristic = $product->getCharacteristics()[0];

        $this->assertInstanceOf(InvoiceSuiteProductCharacteristicDTO::class, $characteristic);
        $this->assertSame('PRODUCTCHARACTERISTICDESC-1', $characteristic->getDescription());
        $this->assertSame('PRODUCTCHARACTERISTICVALUE-1', $characteristic->getValue());
        $this->assertNull($characteristic->getType());

        $valueMeasure = $characteristic->getValueMeasure();

        $this->assertInstanceOf(InvoiceSuiteMeasureDTO::class, $valueMeasure);
        $this->assertNull($valueMeasure->getValue());
        $this->assertNull($valueMeasure->getUnit());

        $characteristic = $product->getCharacteristics()[1];

        $this->assertInstanceOf(InvoiceSuiteProductCharacteristicDTO::class, $characteristic);
        $this->assertSame('PRODUCTCHARACTERISTICDESC-2', $characteristic->getDescription());
        $this->assertSame('PRODUCTCHARACTERISTICVALUE-2', $characteristic->getValue());
        $this->assertNull($characteristic->getType());

        $valueMeasure = $characteristic->getValueMeasure();

        $this->assertInstanceOf(InvoiceSuiteMeasureDTO::class, $valueMeasure);
        $this->assertNull($valueMeasure->getValue());
        $this->assertNull($valueMeasure->getUnit());

        $this->assertCount(2, $product->getClassifications());

        $classification = $product->getClassifications()[0];

        $this->assertInstanceOf(InvoiceSuiteProductClassificationDTO::class, $classification);
        $this->assertSame('PRODUCTCLASSCODE-1', $classification->getCode());
        $this->assertNull($classification->getName());
        $this->assertSame('PRODUCTLISTID-1', $classification->getListId());
        $this->assertSame('PRODUCTLISTVERSIONID-1', $classification->getListVersionId());

        $classification = $product->getClassifications()[1];

        $this->assertInstanceOf(InvoiceSuiteProductClassificationDTO::class, $classification);
        $this->assertSame('PRODUCTCLASSCODE-2', $classification->getCode());
        $this->assertNull($classification->getName());
        $this->assertSame('PRODUCTLISTID-2', $classification->getListId());
        $this->assertNull($classification->getListVersionId());
        $this->assertSame([], $product->getReferenceProducts());
        $this->assertSame([], $position->getSellerOrderReferences());

        $this->assertCount(1, $position->getBuyerOrderReferences());

        $buyerOrderReference = $position->getBuyerOrderReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentLineDTO::class, $buyerOrderReference);
        $this->assertNull($buyerOrderReference->getReferenceNumber());
        $this->assertSame('10', $buyerOrderReference->getReferenceLineNumber());
        $this->assertNull($buyerOrderReference->getReferenceDate());
        $this->assertSame([], $position->getQuotationReferences());
        $this->assertSame([], $position->getContractReferences());
        $this->assertSame([], $position->getAdditionalReferences());
        $this->assertSame([], $position->getUltimateCustomerOrderReferences());
        $this->assertSame([], $position->getDespatchAdviceReferences());
        $this->assertSame([], $position->getReceivingAdviceReferences());
        $this->assertSame([], $position->getDeliveryNoteReferences());
        $this->assertSame([], $position->getInvoiceReferences());

        $this->assertCount(1, $position->getAdditionalObjectReferences());

        $additionalObjectReference = $position->getAdditionalObjectReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentExtDTO::class, $additionalObjectReference);
        $this->assertSame('ZZZZZZZZZ', $additionalObjectReference->getReferenceNumber());
        $this->assertNull($additionalObjectReference->getReferenceDate());
        $this->assertSame('916', $additionalObjectReference->getTypeCode());
        $this->assertSame('130', $additionalObjectReference->getReferenceTypeCode());
        $this->assertNull($additionalObjectReference->getDescription());
        $this->assertNull($additionalObjectReference->getAttachment());

        $grossPrice = $position->getGrossPrice();

        $this->assertInstanceOf(InvoiceSuitePriceGrossDTO::class, $grossPrice);
        $this->assertEqualsWithDelta(100.0, $grossPrice->getAmount(), PHP_FLOAT_EPSILON);

        $priceQuantity = $grossPrice->getPriceQuantity();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $priceQuantity);
        $this->assertEqualsWithDelta(1.0, $priceQuantity->getQuantity(), PHP_FLOAT_EPSILON);
        $this->assertSame('C62', $priceQuantity->getQuantityUnit());

        $this->assertCount(1, $grossPrice->getAllowanceCharges());

        $allowanceCharge = $grossPrice->getAllowanceCharges()[0];

        $this->assertInstanceOf(InvoiceSuiteAllowanceChargeDTO::class, $allowanceCharge);
        $this->assertFalse($allowanceCharge->getChargeIndicator());
        $this->assertEqualsWithDelta(1.0, $allowanceCharge->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertNull($allowanceCharge->getBaseAmount());
        $this->assertNull($allowanceCharge->getPercent());
        $this->assertNull($allowanceCharge->getTaxCategory());
        $this->assertNull($allowanceCharge->getTaxType());
        $this->assertNull($allowanceCharge->getTaxPercent());
        $this->assertNull($allowanceCharge->getReason());
        $this->assertNull($allowanceCharge->getReasonCode());

        $netPrice = $position->getNetPrice();

        $this->assertInstanceOf(InvoiceSuitePriceNetDTO::class, $netPrice);
        $this->assertEqualsWithDelta(1.0, $netPrice->getAmount(), PHP_FLOAT_EPSILON);

        $priceQuantity = $netPrice->getPriceQuantity();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $priceQuantity);
        $this->assertEqualsWithDelta(2.0, $priceQuantity->getQuantity(), PHP_FLOAT_EPSILON);
        $this->assertSame('C62', $priceQuantity->getQuantityUnit());

        $this->assertCount(0, $netPrice->getTaxes());

        $quantityBilled = $position->getQuantityBilled();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $quantityBilled);
        $this->assertEqualsWithDelta(1.0, $quantityBilled->getQuantity(), PHP_FLOAT_EPSILON);
        $this->assertSame('C62', $quantityBilled->getQuantityUnit());

        $quantityChargeFree = $position->getQuantityChargeFree();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $quantityChargeFree);
        $this->assertNull($quantityChargeFree->getQuantity());
        $this->assertNull($quantityChargeFree->getQuantityUnit());

        $quantityPackage = $position->getQuantityPackage();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $quantityPackage);
        $this->assertNull($quantityPackage->getQuantity());
        $this->assertNull($quantityPackage->getQuantityUnit());

        $quantityPerPackage = $position->getQuantityPerPackage();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $quantityPerPackage);
        $this->assertNull($quantityPerPackage->getQuantity());
        $this->assertNull($quantityPerPackage->getQuantityUnit());

        $quantityRequested = $position->getQuantityRequested();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $quantityRequested);
        $this->assertNull($quantityRequested->getQuantity());
        $this->assertNull($quantityRequested->getQuantityUnit());

        $quantityAgreed = $position->getQuantityAgreed();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $quantityAgreed);
        $this->assertNull($quantityAgreed->getQuantity());
        $this->assertNull($quantityAgreed->getQuantityUnit());

        $shipToParty = $position->getShipToParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $shipToParty);
        $this->assertSame([], $shipToParty->getNames());
        $this->assertSame([], $shipToParty->getDescriptions());
        $this->assertSame([], $shipToParty->getRoleCodes());
        $this->assertSame([], $shipToParty->getIds());
        $this->assertSame([], $shipToParty->getGlobalIds());
        $this->assertSame([], $shipToParty->getTaxRegistrations());
        $this->assertSame([], $shipToParty->getAddresses());
        $this->assertSame([], $shipToParty->getLegalOrganisations());
        $this->assertSame([], $shipToParty->getContacts());
        $this->assertSame([], $shipToParty->getCommunications());

        $ultimateShipToParty = $position->getUltimateShipToParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $ultimateShipToParty);
        $this->assertSame([], $ultimateShipToParty->getNames());
        $this->assertSame([], $ultimateShipToParty->getDescriptions());
        $this->assertSame([], $ultimateShipToParty->getRoleCodes());
        $this->assertSame([], $ultimateShipToParty->getIds());
        $this->assertSame([], $ultimateShipToParty->getGlobalIds());
        $this->assertSame([], $ultimateShipToParty->getTaxRegistrations());
        $this->assertSame([], $ultimateShipToParty->getAddresses());
        $this->assertSame([], $ultimateShipToParty->getLegalOrganisations());
        $this->assertSame([], $ultimateShipToParty->getContacts());
        $this->assertSame([], $ultimateShipToParty->getCommunications());
        $this->assertSame([], $position->getSupplyChainEvents());

        $this->assertCount(1, $position->getBillingPeriods());

        $billingPeriod = $position->getBillingPeriods()[0];

        $this->assertInstanceOf(InvoiceSuiteDateRangeDTO::class, $billingPeriod);
        $this->assertInstanceOf(DateTimeInterface::class, $billingPeriod->getStartDate());
        $this->assertSame('19700101', $billingPeriod->getStartDate()->format('Ymd'));
        $this->assertInstanceOf(DateTimeInterface::class, $billingPeriod->getEndDate());
        $this->assertSame('19700131', $billingPeriod->getEndDate()->format('Ymd'));
        $this->assertNull($billingPeriod->getDescription());

        $this->assertCount(1, $position->getPostingReferences());

        $postingReference = $position->getPostingReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $postingReference);
        $this->assertSame('PREF-1', $postingReference->getId());
        $this->assertNull($postingReference->getIdType());

        $this->assertCount(1, $position->getTaxes());

        $tax = $position->getTaxes()[0];

        $this->assertInstanceOf(InvoiceSuiteTaxDTO::class, $tax);
        $this->assertSame('S', $tax->getCategory());
        $this->assertSame('VAT', $tax->getType());
        $this->assertNull($tax->getBasisAmount());
        $this->assertNull($tax->getAmount());
        $this->assertEqualsWithDelta(7.0, $tax->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertNull($tax->getExemptionReason());
        $this->assertNull($tax->getExemptionReasonCode());
        $this->assertNull($tax->getDueDate());
        $this->assertNull($tax->getDueCode());

        $this->assertCount(2, $position->getAllowanceCharges());

        $allowanceCharge = $position->getAllowanceCharges()[0];

        $this->assertInstanceOf(InvoiceSuiteAllowanceChargeDTO::class, $allowanceCharge);
        $this->assertTrue($allowanceCharge->getChargeIndicator());
        $this->assertEqualsWithDelta(10.0, $allowanceCharge->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(100.0, $allowanceCharge->getBaseAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(10.0, $allowanceCharge->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertNull($allowanceCharge->getTaxCategory());
        $this->assertNull($allowanceCharge->getTaxType());
        $this->assertNull($allowanceCharge->getTaxPercent());
        $this->assertSame('Reason', $allowanceCharge->getReason());
        $this->assertSame('ReasonCode', $allowanceCharge->getReasonCode());

        $allowanceCharge = $position->getAllowanceCharges()[1];

        $this->assertInstanceOf(InvoiceSuiteAllowanceChargeDTO::class, $allowanceCharge);
        $this->assertFalse($allowanceCharge->getChargeIndicator());
        $this->assertEqualsWithDelta(1.0, $allowanceCharge->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(10.0, $allowanceCharge->getBaseAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(1.0, $allowanceCharge->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertNull($allowanceCharge->getTaxCategory());
        $this->assertNull($allowanceCharge->getTaxType());
        $this->assertNull($allowanceCharge->getTaxPercent());
        $this->assertSame('Reason2', $allowanceCharge->getReason());
        $this->assertSame('ReasonCode2', $allowanceCharge->getReasonCode());

        $summation = $position->getSummation();

        $this->assertInstanceOf(InvoiceSuitesummationLineDTO::class, $summation);
        $this->assertEqualsWithDelta(100.0, $summation->getNetAmount(), PHP_FLOAT_EPSILON);
        $this->assertNull($summation->getChargeTotalAmount());
        $this->assertNull($summation->getDiscountTotalAmount());
        $this->assertNull($summation->getTaxTotalAmount());
        $this->assertNull($summation->getGrossAmount());

        // Delivery terms

        $this->assertCount(1, $documentDTO->getDeliveryTerms());

        $deliveryTerm = $documentDTO->getDeliveryTerms()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $deliveryTerm);
        $this->assertNull($deliveryTerm->getId());
        $this->assertNull($deliveryTerm->getIdType());

        // Taxes

        $this->assertCount(2, $documentDTO->getTaxes());

        $tax = $documentDTO->getTaxes()[0];

        $this->assertInstanceOf(InvoiceSuiteTaxDTO::class, $tax);
        $this->assertSame('S', $tax->getCategory());
        $this->assertSame('VAT', $tax->getType());
        $this->assertEqualsWithDelta(100.0, $tax->getBasisAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(19.0, $tax->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(19.0, $tax->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertSame('Reason', $tax->getExemptionReason());
        $this->assertSame('ReasonCode', $tax->getExemptionReasonCode());
        $this->assertInstanceOf(DateTimeInterface::class, $tax->getDueDate());
        $this->assertSame('19700101', $tax->getDueDate()->format('Ymd'));
        $this->assertSame('DUECODE', $tax->getDueCode());

        $tax = $documentDTO->getTaxes()[1];

        $this->assertInstanceOf(InvoiceSuiteTaxDTO::class, $tax);
        $this->assertSame('S', $tax->getCategory());
        $this->assertSame('VAT', $tax->getType());
        $this->assertEqualsWithDelta(100.0, $tax->getBasisAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(7.0, $tax->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(7.0, $tax->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertSame('Reason2', $tax->getExemptionReason());
        $this->assertSame('ReasonCode2', $tax->getExemptionReasonCode());
        $this->assertInstanceOf(DateTimeInterface::class, $tax->getDueDate());
        $this->assertSame('19700102', $tax->getDueDate()->format('Ymd'));
        $this->assertSame('DUECODE2', $tax->getDueCode());

        // Allowance charges

        $this->assertCount(2, $documentDTO->getAllowanceCharges());

        $allowanceCharge = $documentDTO->getAllowanceCharges()[0];

        $this->assertInstanceOf(InvoiceSuiteAllowanceChargeDTO::class, $allowanceCharge);
        $this->assertTrue($allowanceCharge->getChargeIndicator());
        $this->assertEqualsWithDelta(10.0, $allowanceCharge->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(100.0, $allowanceCharge->getBaseAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(10.0, $allowanceCharge->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertSame('S', $allowanceCharge->getTaxCategory());
        $this->assertSame('VAT', $allowanceCharge->getTaxType());
        $this->assertEqualsWithDelta(19.0, $allowanceCharge->getTaxPercent(), PHP_FLOAT_EPSILON);
        $this->assertSame('Reason', $allowanceCharge->getReason());
        $this->assertSame('ReasonCode', $allowanceCharge->getReasonCode());

        $allowanceCharge = $documentDTO->getAllowanceCharges()[1];

        $this->assertInstanceOf(InvoiceSuiteAllowanceChargeDTO::class, $allowanceCharge);
        $this->assertFalse($allowanceCharge->getChargeIndicator());
        $this->assertEqualsWithDelta(1.0, $allowanceCharge->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(10.0, $allowanceCharge->getBaseAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(1.0, $allowanceCharge->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertSame('S', $allowanceCharge->getTaxCategory());
        $this->assertSame('VAT', $allowanceCharge->getTaxType());
        $this->assertEqualsWithDelta(19.0, $allowanceCharge->getTaxPercent(), PHP_FLOAT_EPSILON);
        $this->assertSame('Reason2', $allowanceCharge->getReason());
        $this->assertSame('ReasonCode2', $allowanceCharge->getReasonCode());

        // Service charges

        $this->assertSame([], $documentDTO->getServiceCharges());

        // Summations

        $this->assertCount(1, $documentDTO->getSummations());

        $summation = $documentDTO->getSummations()[0];

        $this->assertInstanceOf(InvoiceSuiteSummationDTO::class, $summation);
        $this->assertEqualsWithDelta(1.0, $summation->getNetAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(2.0, $summation->getChargeTotalAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(3.0, $summation->getDiscountTotalAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(4.0, $summation->getTaxBasisAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(5.0, $summation->getTaxTotalAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(6.0, $summation->getTaxTotalAmount2(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(7.0, $summation->getGrossAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(8.0, $summation->getDueAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(9.0, $summation->getPrepaidAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(10.0, $summation->getRoungingAmount(), PHP_FLOAT_EPSILON);

        // Specified advance payments

        $this->assertSame([], $documentDTO->getSpecifiedAdvancePayments());
    }

    public function testCopyToBuilder(): void
    {
        $builder = static::$document->copyToBuilder();

        $this->assertInstanceOf(InvoiceSuiteDocumentBuilder::class, $builder);
        $this->assertSame('xrechnungcii', $builder->getCurrentDocumentFormatProvider()->getUniqueId());
    }
}
