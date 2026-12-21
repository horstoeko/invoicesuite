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
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePaymentTermDiscountDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePaymentTermDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePaymentTermPenaltyDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePeriodDTO;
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
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteReferenceDocumentLineExtDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteReferenceProductDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteServiceChargeDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteSpecifiedAdvancePaymentDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteSummationDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitesummationLineDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteTaxDTO;
use horstoeko\invoicesuite\InvoiceSuiteDocumentBuilder;
use horstoeko\invoicesuite\InvoiceSuiteDocumentReader;
use horstoeko\invoicesuite\tests\TestCase;
use horstoeko\invoicesuite\utils\InvoiceSuiteAttachment;
use horstoeko\invoicesuite\utils\InvoiceSuitePathUtils;

final class ZfFxExtendedDocumentReaderTest extends TestCase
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
                '02_technical_xml_zffx_extended.xml'
            )
        );
    }

    public function testDocumentCurrentFormatProvider(): void
    {
        $this->assertInstanceOf(InvoiceSuiteDocumentReader::class, static::$document);
        $this->assertSame('zffxextended', static::$document->getCurrentDocumentFormatProvider()->getUniqueId());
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

        $this->assertSame('Some document description', $newDocumentDescription);
    }

    public function testGetDocumentLanguage(): void
    {
        static::$document->getDocumentLanguage($newDocumentLanguage);

        $this->assertSame('de-DE', $newDocumentLanguage);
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

        $this->assertInstanceOf(DateTimeInterface::class, $newCompleteDate);
        $this->assertSame('19700102', $newCompleteDate?->format('Ymd'));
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

        $this->assertTrue($newDocumentIsCopy);
    }

    public function testGetDocumentIsTest(): void
    {
        static::$document->getDocumentIsTest($newDocumentIsTest);

        $this->assertTrue($newDocumentIsTest);
    }

    public function testFirstNextGetDocumentNote(): void
    {
        $this->assertTrue(static::$document->firstDocumentNote());

        static::$document->getDocumentNote($newContent, $newContentCode, $newSubjectCode);

        $this->assertSame('Some content', $newContent);
        $this->assertSame('CC00', $newContentCode);
        $this->assertSame('SC00', $newSubjectCode);

        $this->assertTrue(static::$document->nextDocumentNote());

        static::$document->getDocumentNote($newContent, $newContentCode, $newSubjectCode);

        $this->assertSame('Some other content', $newContent);
        $this->assertSame('CC99', $newContentCode);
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
        $this->assertSame('Some Description', $newDescription);

        $this->assertFalse(static::$document->nextDocumentBillingPeriod());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBillingPeriod($newStartDate, $newEndDate, $newDescription);
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentPostingReference(): void
    {
        $this->assertTrue(static::$document->firstDocumentPostingReference());

        static::$document->getDocumentPostingReference($newType, $newAccountId);

        $this->assertSame('PREF-1-TYPE', $newType);
        $this->assertSame('PREF-1', $newAccountId);

        $this->assertTrue(static::$document->nextDocumentPostingReference());

        static::$document->getDocumentPostingReference($newType, $newAccountId);

        $this->assertSame('PREF-2-TYPE', $newType);
        $this->assertSame('PREF-2', $newAccountId);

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
        $this->assertSame('19700101', $newReferenceDate?->format('Ymd'));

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
        $this->assertSame('19700101', $newReferenceDate?->format('Ymd'));

        $this->assertFalse(static::$document->nextDocumentBuyerOrderReference());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerOrderReference($newReferenceNumber, $newReferenceDate);
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentQuotationReference(): void
    {
        $this->assertTrue(static::$document->firstDocumentQuotationReference());

        static::$document->getDocumentQuotationReference($newReferenceNumber, $newReferenceDate);

        $this->assertSame('QU-1', $newReferenceNumber);
        $this->assertSame('19700101', $newReferenceDate?->format('Ymd'));

        $this->assertFalse(static::$document->nextDocumentQuotationReference());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentQuotationReference($newReferenceNumber, $newReferenceDate);
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentContractReference(): void
    {
        $this->assertTrue(static::$document->firstDocumentContractReference());

        static::$document->getDocumentContractReference($newReferenceNumber, $newReferenceDate);

        $this->assertSame('CON-1', $newReferenceNumber);
        $this->assertSame('19700101', $newReferenceDate?->format('Ymd'));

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
        $this->assertSame('19700101', $newReferenceDate?->format('Ymd'));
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
        $this->assertSame('19700102', $newReferenceDate?->format('Ymd'));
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
        $this->assertSame('typecode', $newTypeCode);

        $this->assertTrue(static::$document->nextDocumentInvoiceReference());

        static::$document->getDocumentInvoiceReference($newReferenceNumber, $newReferenceDate, $newTypeCode);

        $this->assertSame('INVREF-2', $newReferenceNumber);
        $this->assertSame('19700102', $newReferenceDate?->format('Ymd'));
        $this->assertSame('typecode2', $newTypeCode);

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
        $this->assertTrue(static::$document->firstDocumentUltimateCustomerOrderReference());

        static::$document->getDocumentUltimateCustomerOrderReference($newReferenceNumber, $newReferenceDate);

        $this->assertSame('UCOR-1', $newReferenceNumber);
        $this->assertSame('19700101', $newReferenceDate?->format('Ymd'));

        $this->assertTrue(static::$document->nextDocumentUltimateCustomerOrderReference());

        static::$document->getDocumentUltimateCustomerOrderReference($newReferenceNumber, $newReferenceDate);

        $this->assertSame('UCOR-2', $newReferenceNumber);
        $this->assertSame('19700102', $newReferenceDate?->format('Ymd'));

        $this->assertFalse(static::$document->nextDocumentUltimateCustomerOrderReference());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentUltimateCustomerOrderReference($newReferenceNumber, $newReferenceDate);
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentDespatchAdviceReference(): void
    {
        $this->assertTrue(static::$document->firstDocumentDespatchAdviceReference());

        static::$document->getDocumentDespatchAdviceReference($newReferenceNumber, $newReferenceDate);

        $this->assertSame('DESPADV-1', $newReferenceNumber);
        $this->assertSame('19700101', $newReferenceDate?->format('Ymd'));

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
        $this->assertSame('19700101', $newReferenceDate?->format('Ymd'));

        $this->assertFalse(static::$document->nextDocumentReceivingAdviceReference());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentReceivingAdviceReference($newReferenceNumber, $newReferenceDate);
        }, '/Undefined (array key|index)/');
    }

    public function testFirstNextGetDocumentDeliveryNoteReference(): void
    {
        $this->assertTrue(static::$document->firstDocumentDeliveryNoteReference());

        static::$document->getDocumentDeliveryNoteReference($newReferenceNumber, $newReferenceDate);

        $this->assertSame('DEVNOTE-1', $newReferenceNumber);
        $this->assertSame('19700101', $newReferenceDate?->format('Ymd'));

        $this->assertFalse(static::$document->nextDocumentDeliveryNoteReference());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentDeliveryNoteReference($newReferenceNumber, $newReferenceDate);
        }, '/Undefined (array key|index)/');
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

        $this->assertSame('devliveryterm', $newCode);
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

        $this->assertSame('DS', $newRoleCode);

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
        $this->assertSame('0815-4712', $newFaxNumber);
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

        $this->assertSame('Kunde GmbH Description', $newDescription);

        // Role code

        static::$document->getDocumentBuyerRoleCode($newRoleCode);

        $this->assertSame('DL', $newRoleCode);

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
        $this->assertSame('0815-4712', $newFaxNumber);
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

        $this->assertSame('MOP', $newRoleCode);

        // ID

        $this->assertTrue(static::$document->firstDocumentSellerTaxRepresentativeId());

        static::$document->getDocumentSellerTaxRepresentativeId($newId);

        $this->assertSame('0815-1147', $newId);

        $this->assertFalse(static::$document->nextDocumentSellerTaxRepresentativeId());

        // Global ID

        $this->assertTrue(static::$document->firstDocumentSellerTaxRepresentativeGlobalId());

        static::$document->getDocumentSellerTaxRepresentativeGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('11111-TR', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertTrue(static::$document->nextDocumentSellerTaxRepresentativeGlobalId());

        static::$document->getDocumentSellerTaxRepresentativeGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('22222-TR', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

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

        $this->assertTrue(static::$document->firstDocumentSellerTaxRepresentativeLegalOrganisation());

        static::$document->getDocumentSellerTaxRepresentativeLegalOrganisation($newType, $newId, $newName);

        $this->assertSame('8884', $newType);
        $this->assertSame('19283746555', $newId);
        $this->assertSame('Tax AG', $newName);

        $this->assertFalse(static::$document->nextDocumentSellerTaxRepresentativeLegalOrganisation());

        // Contact

        $this->assertTrue(static::$document->firstDocumentSellerTaxRepresentativeContact());

        static::$document->getDocumentSellerTaxRepresentativeContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertSame('Horst Müller', $newPersonName);
        $this->assertSame('Finance', $newDepartmentName);
        $this->assertSame('0815-4711-0', $newPhoneNumber);
        $this->assertSame('0815-4711-99', $newFaxNumber);
        $this->assertSame('horst.meier@tax.de', $newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentSellerTaxRepresentativeContact());

        // Communication

        $this->assertTrue(static::$document->firstDocumentSellerTaxRepresentativeCommunication());

        static::$document->getDocumentSellerTaxRepresentativeCommunication($newType, $newUri);

        $this->assertSame('EM', $newType);
        $this->assertSame('info@tax.de', $newUri);

        $this->assertFalse(static::$document->nextDocumentSellerTaxRepresentativeCommunication());

        // Finals

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSellerTaxRepresentativeId($newId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSellerTaxRepresentativeGlobalId($newGlobalId, $newGlobalIdType);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSellerTaxRepresentativeTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSellerTaxRepresentativeAddress(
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
            static::$document->getDocumentSellerTaxRepresentativeLegalOrganisation($newType, $newId, $newName);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSellerTaxRepresentativeContact(
                $newPersonName,
                $newDepartmentName,
                $newPhoneNumber,
                $newFaxNumber,
                $newEmailAddress
            );
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSellerTaxRepresentativeCommunication($newType, $newUri);
        }, '/Undefined (array key|index)/');
    }

    public function testDocumentBuyerTaxRepresentative(): void
    {
        // Name

        static::$document->getDocumentBuyerTaxRepresentativeName($newName);

        $this->assertSame('Tax GmbH', $newName);

        // Description

        static::$document->getDocumentBuyerTaxRepresentativeDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentBuyerTaxRepresentativeRoleCode($newRoleCode);

        $this->assertSame('AB', $newRoleCode);

        // ID

        $this->assertTrue(static::$document->firstDocumentBuyerTaxRepresentativeId());

        static::$document->getDocumentBuyerTaxRepresentativeId($newId);

        $this->assertSame('0815-1147', $newId);

        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeId());

        // Global ID

        $this->assertTrue(static::$document->firstDocumentBuyerTaxRepresentativeGlobalId());

        static::$document->getDocumentBuyerTaxRepresentativeGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('11111-TR', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertTrue(static::$document->nextDocumentBuyerTaxRepresentativeGlobalId());

        static::$document->getDocumentBuyerTaxRepresentativeGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('22222-TR', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeGlobalId());

        // Tax Registration

        $this->assertTrue(static::$document->firstDocumentBuyerTaxRepresentativeTaxRegistration());

        static::$document->getDocumentBuyerTaxRepresentativeTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('893489787987', $newTaxRegistrationId);
        $this->assertSame('VA', $newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeTaxRegistration());

        // Address

        $this->assertTrue(static::$document->firstDocumentBuyerTaxRepresentativeAddress());

        static::$document->getDocumentBuyerTaxRepresentativeAddress(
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

        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeAddress());

        // Legal Organisation

        $this->assertTrue(static::$document->firstDocumentBuyerTaxRepresentativeLegalOrganisation());

        static::$document->getDocumentBuyerTaxRepresentativeLegalOrganisation($newType, $newId, $newName);

        $this->assertSame('8884', $newType);
        $this->assertSame('19283746555', $newId);
        $this->assertSame('Tax AG', $newName);

        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeLegalOrganisation());

        // Contact

        $this->assertTrue(static::$document->firstDocumentBuyerTaxRepresentativeContact());

        static::$document->getDocumentBuyerTaxRepresentativeContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertSame('Horst Meier', $newPersonName);
        $this->assertSame('Buchhaltung', $newDepartmentName);
        $this->assertSame('0815-4711-0', $newPhoneNumber);
        $this->assertSame('0815-4712-0', $newFaxNumber);
        $this->assertSame('horst.meier@tax.de', $newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeContact());

        // Communication

        $this->assertTrue(static::$document->firstDocumentBuyerTaxRepresentativeCommunication());

        static::$document->getDocumentBuyerTaxRepresentativeCommunication($newType, $newUri);

        $this->assertSame('EM', $newType);
        $this->assertSame('info@tax.de', $newUri);

        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeCommunication());

        // Finals

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerTaxRepresentativeId($newId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerTaxRepresentativeGlobalId($newGlobalId, $newGlobalIdType);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerTaxRepresentativeTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerTaxRepresentativeAddress(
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
            static::$document->getDocumentBuyerTaxRepresentativeLegalOrganisation($newType, $newId, $newName);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerTaxRepresentativeContact(
                $newPersonName,
                $newDepartmentName,
                $newPhoneNumber,
                $newFaxNumber,
                $newEmailAddress
            );
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerTaxRepresentativeCommunication($newType, $newUri);
        }, '/Undefined (array key|index)/');
    }

    public function testDocumentSalesAgent(): void
    {
        // Name

        static::$document->getDocumentSalesAgentName($newName);

        $this->assertSame('Sales Agent GmbH', $newName);

        // Description

        static::$document->getDocumentSalesAgentDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentSalesAgentRoleCode($newRoleCode);

        $this->assertSame('DS', $newRoleCode);

        // ID

        $this->assertTrue(static::$document->firstDocumentSalesAgentId());

        static::$document->getDocumentSalesAgentId($newId);

        $this->assertSame('0815-1147', $newId);

        $this->assertFalse(static::$document->nextDocumentSalesAgentId());

        // Global ID

        $this->assertTrue(static::$document->firstDocumentSalesAgentGlobalId());

        static::$document->getDocumentSalesAgentGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('11111-SA', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertTrue(static::$document->nextDocumentSalesAgentGlobalId());

        static::$document->getDocumentSalesAgentGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('22222-SA', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentSalesAgentGlobalId());

        // Tax Registration

        $this->assertTrue(static::$document->firstDocumentSalesAgentTaxRegistration());

        static::$document->getDocumentSalesAgentTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('893489787987', $newTaxRegistrationId);
        $this->assertSame('VA', $newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentSalesAgentTaxRegistration());

        // Address

        $this->assertTrue(static::$document->firstDocumentSalesAgentAddress());

        static::$document->getDocumentSalesAgentAddress(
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

        $this->assertFalse(static::$document->nextDocumentSalesAgentAddress());

        // Legal Organisation

        $this->assertTrue(static::$document->firstDocumentSalesAgentLegalOrganisation());

        static::$document->getDocumentSalesAgentLegalOrganisation($newType, $newId, $newName);

        $this->assertSame('8884', $newType);
        $this->assertSame('19283746555', $newId);
        $this->assertSame('Sales Agent AG', $newName);

        $this->assertFalse(static::$document->nextDocumentSalesAgentLegalOrganisation());

        // Contact

        $this->assertTrue(static::$document->firstDocumentSalesAgentContact());

        static::$document->getDocumentSalesAgentContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertSame('Horst Meier', $newPersonName);
        $this->assertSame('Buchhaltung', $newDepartmentName);
        $this->assertSame('0815-4711-0', $newPhoneNumber);
        $this->assertSame('0815-4712-0', $newFaxNumber);
        $this->assertSame('horst.meier@salesagent.de', $newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentSalesAgentContact());

        // Communication

        $this->assertTrue(static::$document->firstDocumentSalesAgentCommunication());

        static::$document->getDocumentSalesAgentCommunication($newType, $newUri);

        $this->assertSame('EM', $newType);
        $this->assertSame('info@salesagent.de', $newUri);

        $this->assertFalse(static::$document->nextDocumentSalesAgentCommunication());

        // Finals

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSalesAgentId($newId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSalesAgentGlobalId($newGlobalId, $newGlobalIdType);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSalesAgentTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSalesAgentAddress(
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
            static::$document->getDocumentSalesAgentLegalOrganisation($newType, $newId, $newName);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSalesAgentContact(
                $newPersonName,
                $newDepartmentName,
                $newPhoneNumber,
                $newFaxNumber,
                $newEmailAddress
            );
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentSalesAgentCommunication($newType, $newUri);
        }, '/Undefined (array key|index)/');
    }

    public function testDocumentBuyerAgent(): void
    {
        // Name

        static::$document->getDocumentBuyerAgentName($newName);

        $this->assertSame('Buyer Agent GmbH', $newName);

        // Description

        static::$document->getDocumentBuyerAgentDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentBuyerAgentRoleCode($newRoleCode);

        $this->assertSame('DL', $newRoleCode);

        // ID

        $this->assertTrue(static::$document->firstDocumentBuyerAgentId());

        static::$document->getDocumentBuyerAgentId($newId);

        $this->assertSame('0815-1147', $newId);

        $this->assertFalse(static::$document->nextDocumentBuyerAgentId());

        // Global ID

        $this->assertTrue(static::$document->firstDocumentBuyerAgentGlobalId());

        static::$document->getDocumentBuyerAgentGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('11111-SA', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertTrue(static::$document->nextDocumentBuyerAgentGlobalId());

        static::$document->getDocumentBuyerAgentGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('22222-SA', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentBuyerAgentGlobalId());

        // Tax Registration

        $this->assertTrue(static::$document->firstDocumentBuyerAgentTaxRegistration());

        static::$document->getDocumentBuyerAgentTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('893489787987', $newTaxRegistrationId);
        $this->assertSame('VA', $newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentBuyerAgentTaxRegistration());

        // Address

        $this->assertTrue(static::$document->firstDocumentBuyerAgentAddress());

        static::$document->getDocumentBuyerAgentAddress(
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

        $this->assertFalse(static::$document->nextDocumentBuyerAgentAddress());

        // Legal Organisation

        $this->assertTrue(static::$document->firstDocumentBuyerAgentLegalOrganisation());

        static::$document->getDocumentBuyerAgentLegalOrganisation($newType, $newId, $newName);

        $this->assertSame('8884', $newType);
        $this->assertSame('19283746555', $newId);
        $this->assertSame('Buyer Agent AG', $newName);

        $this->assertFalse(static::$document->nextDocumentBuyerAgentLegalOrganisation());

        // Contact

        $this->assertTrue(static::$document->firstDocumentBuyerAgentContact());

        static::$document->getDocumentBuyerAgentContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertSame('Horst Meier', $newPersonName);
        $this->assertSame('Buchhaltung', $newDepartmentName);
        $this->assertSame('0815-4711-0', $newPhoneNumber);
        $this->assertSame('0815-4712-0', $newFaxNumber);
        $this->assertSame('horst.meier@buyeragent.de', $newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentBuyerAgentContact());

        // Communication

        $this->assertTrue(static::$document->firstDocumentBuyerAgentCommunication());

        static::$document->getDocumentBuyerAgentCommunication($newType, $newUri);

        $this->assertSame('EM', $newType);
        $this->assertSame('info@buyeragent.de', $newUri);

        $this->assertFalse(static::$document->nextDocumentBuyerAgentCommunication());

        // Finals

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerAgentId($newId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerAgentGlobalId($newGlobalId, $newGlobalIdType);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerAgentTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerAgentAddress(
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
            static::$document->getDocumentBuyerAgentLegalOrganisation($newType, $newId, $newName);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerAgentContact(
                $newPersonName,
                $newDepartmentName,
                $newPhoneNumber,
                $newFaxNumber,
                $newEmailAddress
            );
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentBuyerAgentCommunication($newType, $newUri);
        }, '/Undefined (array key|index)/');
    }

    public function testDocumentProductEndUser(): void
    {
        // Name

        static::$document->getDocumentProductEndUserName($newName);

        $this->assertSame('Product End User GmbH', $newName);

        // Description

        static::$document->getDocumentProductEndUserDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentProductEndUserRoleCode($newRoleCode);

        $this->assertSame('MOP', $newRoleCode);

        // ID

        $this->assertTrue(static::$document->firstDocumentProductEndUserId());

        static::$document->getDocumentProductEndUserId($newId);

        $this->assertSame('0815-9999-PEU', $newId);

        $this->assertFalse(static::$document->nextDocumentProductEndUserId());

        // Global ID

        $this->assertTrue(static::$document->firstDocumentProductEndUserGlobalId());

        static::$document->getDocumentProductEndUserGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('11111-PEU', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertTrue(static::$document->nextDocumentProductEndUserGlobalId());

        static::$document->getDocumentProductEndUserGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('22222-PEU', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentProductEndUserGlobalId());

        // Tax Registration

        $this->assertTrue(static::$document->firstDocumentProductEndUserTaxRegistration());

        static::$document->getDocumentProductEndUserTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('893489787987', $newTaxRegistrationId);
        $this->assertSame('VA', $newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentProductEndUserTaxRegistration());

        // Address

        $this->assertTrue(static::$document->firstDocumentProductEndUserAddress());

        static::$document->getDocumentProductEndUserAddress(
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

        $this->assertFalse(static::$document->nextDocumentProductEndUserAddress());

        // Legal Organisation

        $this->assertTrue(static::$document->firstDocumentProductEndUserLegalOrganisation());

        static::$document->getDocumentProductEndUserLegalOrganisation($newType, $newId, $newName);

        $this->assertSame('8884', $newType);
        $this->assertSame('3874837489237', $newId);
        $this->assertSame('Product End User AG', $newName);

        $this->assertFalse(static::$document->nextDocumentProductEndUserLegalOrganisation());

        // Contact

        $this->assertTrue(static::$document->firstDocumentProductEndUserContact());

        static::$document->getDocumentProductEndUserContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertSame('Horst Schulze', $newPersonName);
        $this->assertSame('Sales', $newDepartmentName);
        $this->assertSame('0816-471111', $newPhoneNumber);
        $this->assertSame('0816-471222', $newFaxNumber);
        $this->assertSame('horst.schulze@productenduser.de', $newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentProductEndUserContact());

        // Communication

        $this->assertTrue(static::$document->firstDocumentProductEndUserCommunication());

        static::$document->getDocumentProductEndUserCommunication($newType, $newUri);

        $this->assertSame('EM', $newType);
        $this->assertSame('info@productenduser.de', $newUri);

        $this->assertFalse(static::$document->nextDocumentProductEndUserCommunication());

        // Finals

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentProductEndUserId($newId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentProductEndUserGlobalId($newGlobalId, $newGlobalIdType);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentProductEndUserTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentProductEndUserAddress(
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
            static::$document->getDocumentProductEndUserLegalOrganisation($newType, $newId, $newName);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentProductEndUserContact(
                $newPersonName,
                $newDepartmentName,
                $newPhoneNumber,
                $newFaxNumber,
                $newEmailAddress
            );
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentProductEndUserCommunication($newType, $newUri);
        }, '/Undefined (array key|index)/');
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

        $this->assertSame('AB', $newRoleCode);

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

        $this->assertTrue(static::$document->firstDocumentShipToTaxRegistration());

        static::$document->getDocumentShipToTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('7368366239786-SH', $newTaxRegistrationId);
        $this->assertSame('VA', $newTaxRegistrationType);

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

        $this->assertTrue(static::$document->firstDocumentShipToLegalOrganisation());

        static::$document->getDocumentShipToLegalOrganisation($newType, $newId, $newName);

        $this->assertSame('8884', $newType);
        $this->assertSame('3874837489237', $newId);
        $this->assertSame('Ship To AG', $newName);

        $this->assertFalse(static::$document->nextDocumentShipToLegalOrganisation());

        // Contact

        $this->assertTrue(static::$document->firstDocumentShipToContact());

        static::$document->getDocumentShipToContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertSame('Horst Meier', $newPersonName);
        $this->assertSame('Buchhaltung', $newDepartmentName);
        $this->assertSame('0815-4711', $newPhoneNumber);
        $this->assertSame('0815-4712', $newFaxNumber);
        $this->assertSame('horst.meier@shipto.de', $newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentShipToContact());

        // Communication

        $this->assertTrue(static::$document->firstDocumentShipToCommunication());

        static::$document->getDocumentShipToCommunication($newType, $newUri);

        $this->assertSame('EM', $newType);
        $this->assertSame('info@shipto.de', $newUri);

        $this->assertFalse(static::$document->nextDocumentShipToCommunication());

        // Finals

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentShipToId($newId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentShipToGlobalId($newGlobalId, $newGlobalIdType);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentShipToTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentShipToAddress(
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
            static::$document->getDocumentShipToLegalOrganisation($newType, $newId, $newName);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentShipToContact(
                $newPersonName,
                $newDepartmentName,
                $newPhoneNumber,
                $newFaxNumber,
                $newEmailAddress
            );
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentShipToCommunication($newType, $newUri);
        }, '/Undefined (array key|index)/');
    }

    public function testDocumentUltimateShipTo(): void
    {
        // Name

        static::$document->getDocumentUltimateShipToName($newName);

        $this->assertSame('Ultimate Ship To GmbH', $newName);

        // Description

        static::$document->getDocumentUltimateShipToDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentUltimateShipToRoleCode($newRoleCode);

        $this->assertSame('DS', $newRoleCode);

        // ID

        $this->assertTrue(static::$document->firstDocumentUltimateShipToId());

        static::$document->getDocumentUltimateShipToId($newId);

        $this->assertSame('0815-4711', $newId);

        $this->assertFalse(static::$document->nextDocumentUltimateShipToId());

        // Global ID

        $this->assertTrue(static::$document->firstDocumentUltimateShipToGlobalId());

        static::$document->getDocumentUltimateShipToGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('11111', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertTrue(static::$document->nextDocumentUltimateShipToGlobalId());

        static::$document->getDocumentUltimateShipToGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('22222', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentUltimateShipToGlobalId());

        // Tax Registration

        $this->assertTrue(static::$document->firstDocumentUltimateShipToTaxRegistration());

        static::$document->getDocumentUltimateShipToTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('893489787987', $newTaxRegistrationId);
        $this->assertSame('VA', $newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentUltimateShipToTaxRegistration());

        // Address

        $this->assertTrue(static::$document->firstDocumentUltimateShipToAddress());

        static::$document->getDocumentUltimateShipToAddress(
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

        $this->assertFalse(static::$document->nextDocumentUltimateShipToAddress());

        // Legal Organisation

        $this->assertTrue(static::$document->firstDocumentUltimateShipToLegalOrganisation());

        static::$document->getDocumentUltimateShipToLegalOrganisation($newType, $newId, $newName);

        $this->assertSame('8884', $newType);
        $this->assertSame('3874837489237', $newId);
        $this->assertSame('Ultimate Ship To AG', $newName);

        $this->assertFalse(static::$document->nextDocumentUltimateShipToLegalOrganisation());

        // Contact

        $this->assertTrue(static::$document->firstDocumentUltimateShipToContact());

        static::$document->getDocumentUltimateShipToContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertSame('Karl-Heinz Meier', $newPersonName);
        $this->assertSame('Office', $newDepartmentName);
        $this->assertSame('0815-7777-0', $newPhoneNumber);
        $this->assertSame('0815-7777-1', $newFaxNumber);
        $this->assertSame('horst.meier@ultimateshipto.de', $newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentUltimateShipToContact());

        // Communication

        $this->assertTrue(static::$document->firstDocumentUltimateShipToCommunication());

        static::$document->getDocumentUltimateShipToCommunication($newType, $newUri);

        $this->assertSame('EM', $newType);
        $this->assertSame('info@ultimateshipto.de', $newUri);

        $this->assertFalse(static::$document->nextDocumentUltimateShipToCommunication());

        // Finals

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentUltimateShipToId($newId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentUltimateShipToGlobalId($newGlobalId, $newGlobalIdType);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentUltimateShipToTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentUltimateShipToAddress(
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
            static::$document->getDocumentUltimateShipToLegalOrganisation($newType, $newId, $newName);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentUltimateShipToContact(
                $newPersonName,
                $newDepartmentName,
                $newPhoneNumber,
                $newFaxNumber,
                $newEmailAddress
            );
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentUltimateShipToCommunication($newType, $newUri);
        }, '/Undefined (array key|index)/');
    }

    public function testDocumentShipFrom(): void
    {
        // Name

        static::$document->getDocumentShipFromName($newName);

        $this->assertSame('Ship From GmbH', $newName);

        // Description

        static::$document->getDocumentShipFromDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentShipFromRoleCode($newRoleCode);

        $this->assertSame('DL', $newRoleCode);

        // ID

        $this->assertTrue(static::$document->firstDocumentShipFromId());

        static::$document->getDocumentShipFromId($newId);

        $this->assertSame('0815-4711-SF', $newId);

        $this->assertFalse(static::$document->nextDocumentShipFromId());

        // Global ID

        $this->assertTrue(static::$document->firstDocumentShipFromGlobalId());

        static::$document->getDocumentShipFromGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('11111-SF', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertTrue(static::$document->nextDocumentShipFromGlobalId());

        static::$document->getDocumentShipFromGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('22222-SF', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentShipFromGlobalId());

        // Tax Registration

        $this->assertTrue(static::$document->firstDocumentShipFromTaxRegistration());

        static::$document->getDocumentShipFromTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('1234567890-SF', $newTaxRegistrationId);
        $this->assertSame('VA', $newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentShipFromTaxRegistration());

        // Address

        $this->assertTrue(static::$document->firstDocumentShipFromAddress());

        static::$document->getDocumentShipFromAddress(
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
        $this->assertSame('Thüringen', $newSubDivision);

        $this->assertFalse(static::$document->nextDocumentShipFromAddress());

        // Legal Organisation

        $this->assertTrue(static::$document->firstDocumentShipFromLegalOrganisation());

        static::$document->getDocumentShipFromLegalOrganisation($newType, $newId, $newName);

        $this->assertSame('8884', $newType);
        $this->assertSame('3874837489237', $newId);
        $this->assertSame('Ship From AG', $newName);

        $this->assertFalse(static::$document->nextDocumentShipFromLegalOrganisation());

        // Contact

        $this->assertTrue(static::$document->firstDocumentShipFromContact());

        static::$document->getDocumentShipFromContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertSame('Horst Meier', $newPersonName);
        $this->assertSame('Buchhaltung', $newDepartmentName);
        $this->assertSame('0815-4711', $newPhoneNumber);
        $this->assertSame('0815-4712', $newFaxNumber);
        $this->assertSame('horst.meier@shipfrom.de', $newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentShipFromContact());

        // Communication

        $this->assertTrue(static::$document->firstDocumentShipFromCommunication());

        static::$document->getDocumentShipFromCommunication($newType, $newUri);

        $this->assertSame('EM', $newType);
        $this->assertSame('info@shipfrom.de', $newUri);

        $this->assertFalse(static::$document->nextDocumentShipFromCommunication());

        // Finals

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentShipFromId($newId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentShipFromGlobalId($newGlobalId, $newGlobalIdType);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentShipFromTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentShipFromAddress(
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
            static::$document->getDocumentShipFromLegalOrganisation($newType, $newId, $newName);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentShipFromContact(
                $newPersonName,
                $newDepartmentName,
                $newPhoneNumber,
                $newFaxNumber,
                $newEmailAddress
            );
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentShipFromCommunication($newType, $newUri);
        }, '/Undefined (array key|index)/');
    }

    public function testDocumentInvoicer(): void
    {
        // Name

        static::$document->getDocumentInvoicerName($newName);

        $this->assertSame('Invoicer GmbH', $newName);

        // Description

        static::$document->getDocumentInvoicerDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentInvoicerRoleCode($newRoleCode);

        $this->assertSame('MOP', $newRoleCode);

        // ID

        $this->assertTrue(static::$document->firstDocumentInvoicerId());

        static::$document->getDocumentInvoicerId($newId);

        $this->assertSame('0815-4711-INVR', $newId);

        $this->assertFalse(static::$document->nextDocumentInvoicerId());

        // Global ID

        $this->assertTrue(static::$document->firstDocumentInvoicerGlobalId());

        static::$document->getDocumentInvoicerGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('11111-INVR', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertTrue(static::$document->nextDocumentInvoicerGlobalId());

        static::$document->getDocumentInvoicerGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('22222-INVR', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentInvoicerGlobalId());

        // Tax Registration

        $this->assertTrue(static::$document->firstDocumentInvoicerTaxRegistration());

        static::$document->getDocumentInvoicerTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('9080706050403020-INVR', $newTaxRegistrationId);
        $this->assertSame('VA', $newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentInvoicerTaxRegistration());

        // Address

        $this->assertTrue(static::$document->firstDocumentInvoicerAddress());

        static::$document->getDocumentInvoicerAddress(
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

        $this->assertFalse(static::$document->nextDocumentInvoicerAddress());

        // Legal Organisation

        $this->assertTrue(static::$document->firstDocumentInvoicerLegalOrganisation());

        static::$document->getDocumentInvoicerLegalOrganisation($newType, $newId, $newName);

        $this->assertSame('8884', $newType);
        $this->assertSame('3874837489237', $newId);
        $this->assertSame('Invoicer AG', $newName);

        $this->assertFalse(static::$document->nextDocumentInvoicerLegalOrganisation());

        // Contact

        $this->assertTrue(static::$document->firstDocumentInvoicerContact());

        static::$document->getDocumentInvoicerContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertSame('Horst Meier', $newPersonName);
        $this->assertSame('Buchhaltung', $newDepartmentName);
        $this->assertSame('0815-4711', $newPhoneNumber);
        $this->assertSame('0815-4712', $newFaxNumber);
        $this->assertSame('horst.meier@invoicer.de', $newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentInvoicerContact());

        // Communication

        $this->assertTrue(static::$document->firstDocumentInvoicerCommunication());

        static::$document->getDocumentInvoicerCommunication($newType, $newUri);

        $this->assertSame('EM', $newType);
        $this->assertSame('info@invoicer.de', $newUri);

        $this->assertFalse(static::$document->nextDocumentInvoicerCommunication());

        // Finals

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentInvoicerId($newId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentInvoicerGlobalId($newGlobalId, $newGlobalIdType);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentInvoicerTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentInvoicerAddress(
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
            static::$document->getDocumentInvoicerLegalOrganisation($newType, $newId, $newName);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentInvoicerContact(
                $newPersonName,
                $newDepartmentName,
                $newPhoneNumber,
                $newFaxNumber,
                $newEmailAddress
            );
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentInvoicerCommunication($newType, $newUri);
        }, '/Undefined (array key|index)/');
    }

    public function testDocumentInvoicee(): void
    {
        // Name

        static::$document->getDocumentInvoiceeName($newName);

        $this->assertSame('Invoicee GmbH', $newName);

        // Description

        static::$document->getDocumentInvoiceeDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentInvoiceeRoleCode($newRoleCode);

        $this->assertSame('AB', $newRoleCode);

        // ID

        $this->assertTrue(static::$document->firstDocumentInvoiceeId());

        static::$document->getDocumentInvoiceeId($newId);

        $this->assertSame('0815-4711', $newId);

        $this->assertFalse(static::$document->nextDocumentInvoiceeId());

        // Global ID

        $this->assertTrue(static::$document->firstDocumentInvoiceeGlobalId());

        static::$document->getDocumentInvoiceeGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('11111', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertTrue(static::$document->nextDocumentInvoiceeGlobalId());

        static::$document->getDocumentInvoiceeGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('22222', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentInvoiceeGlobalId());

        // Tax Registration

        $this->assertTrue(static::$document->firstDocumentInvoiceeTaxRegistration());

        static::$document->getDocumentInvoiceeTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('893489787987', $newTaxRegistrationId);
        $this->assertSame('VA', $newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentInvoiceeTaxRegistration());

        // Address

        $this->assertTrue(static::$document->firstDocumentInvoiceeAddress());

        static::$document->getDocumentInvoiceeAddress(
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

        $this->assertFalse(static::$document->nextDocumentInvoiceeAddress());

        // Legal Organisation

        $this->assertTrue(static::$document->firstDocumentInvoiceeLegalOrganisation());

        static::$document->getDocumentInvoiceeLegalOrganisation($newType, $newId, $newName);

        $this->assertSame('8884', $newType);
        $this->assertSame('3874837489237', $newId);
        $this->assertSame('Invoicee AG', $newName);

        $this->assertFalse(static::$document->nextDocumentInvoiceeLegalOrganisation());

        // Contact

        $this->assertTrue(static::$document->firstDocumentInvoiceeContact());

        static::$document->getDocumentInvoiceeContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertSame('Horst Meier', $newPersonName);
        $this->assertSame('Buchhaltung', $newDepartmentName);
        $this->assertSame('0815-4711', $newPhoneNumber);
        $this->assertSame('0815-4712', $newFaxNumber);
        $this->assertSame('horst.meier@invoicee.de', $newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentInvoiceeContact());

        // Communication

        $this->assertTrue(static::$document->firstDocumentInvoiceeCommunication());

        static::$document->getDocumentInvoiceeCommunication($newType, $newUri);

        $this->assertSame('EM', $newType);
        $this->assertSame('info@invoicee.de', $newUri);

        $this->assertFalse(static::$document->nextDocumentInvoiceeCommunication());

        // Finals

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentInvoiceeId($newId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentInvoiceeGlobalId($newGlobalId, $newGlobalIdType);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentInvoiceeTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentInvoiceeAddress(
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
            static::$document->getDocumentInvoiceeLegalOrganisation($newType, $newId, $newName);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentInvoiceeContact(
                $newPersonName,
                $newDepartmentName,
                $newPhoneNumber,
                $newFaxNumber,
                $newEmailAddress
            );
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentInvoiceeCommunication($newType, $newUri);
        }, '/Undefined (array key|index)/');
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

        $this->assertSame('DS', $newRoleCode);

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

        $this->assertTrue(static::$document->firstDocumentPayeeTaxRegistration());

        static::$document->getDocumentPayeeTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('893489787987', $newTaxRegistrationId);
        $this->assertSame('VA', $newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentPayeeTaxRegistration());

        // Address

        $this->assertTrue(static::$document->firstDocumentPayeeAddress());

        static::$document->getDocumentPayeeAddress(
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

        $this->assertFalse(static::$document->nextDocumentPayeeAddress());

        // Legal Organisation

        $this->assertTrue(static::$document->firstDocumentPayeeLegalOrganisation());

        static::$document->getDocumentPayeeLegalOrganisation($newType, $newId, $newName);

        $this->assertSame('8884', $newType);
        $this->assertSame('3874837489237', $newId);
        $this->assertSame('Payee AG', $newName);

        $this->assertFalse(static::$document->nextDocumentPayeeLegalOrganisation());

        // Contact

        $this->assertTrue(static::$document->firstDocumentPayeeContact());

        static::$document->getDocumentPayeeContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertSame('Horst Mayer', $newPersonName);
        $this->assertSame('Buchhaltung', $newDepartmentName);
        $this->assertSame('0711-4711', $newPhoneNumber);
        $this->assertSame('0711-4712', $newFaxNumber);
        $this->assertSame('horst.mayer@payee.de', $newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentPayeeContact());

        // Communication

        $this->assertTrue(static::$document->firstDocumentPayeeCommunication());

        static::$document->getDocumentPayeeCommunication($newType, $newUri);

        $this->assertSame('EM', $newType);
        $this->assertSame('info@payee.de', $newUri);

        $this->assertFalse(static::$document->nextDocumentPayeeCommunication());

        // Finals

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentPayeeId($newId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentPayeeGlobalId($newGlobalId, $newGlobalIdType);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentPayeeTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentPayeeAddress(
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
            static::$document->getDocumentPayeeLegalOrganisation($newType, $newId, $newName);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentPayeeContact(
                $newPersonName,
                $newDepartmentName,
                $newPhoneNumber,
                $newFaxNumber,
                $newEmailAddress
            );
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentPayeeCommunication($newType, $newUri);
        }, '/Undefined (array key|index)/');
    }

    public function testDocumentPayer(): void
    {
        // Name

        static::$document->getDocumentPayerName($newName);

        $this->assertSame('Payer GmbH', $newName);

        // Description

        static::$document->getDocumentPayerDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentPayerRoleCode($newRoleCode);

        $this->assertSame('DL', $newRoleCode);

        // ID

        $this->assertTrue(static::$document->firstDocumentPayerId());

        static::$document->getDocumentPayerId($newId);

        $this->assertSame('PAYER-0815-4711', $newId);

        $this->assertFalse(static::$document->nextDocumentPayerId());

        // Global ID

        $this->assertTrue(static::$document->firstDocumentPayerGlobalId());

        static::$document->getDocumentPayerGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('4000001123452', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertTrue(static::$document->nextDocumentPayerGlobalId());

        static::$document->getDocumentPayerGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('4000001123469', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentPayerGlobalId());

        // Tax Registration

        $this->assertTrue(static::$document->firstDocumentPayerTaxRegistration());

        static::$document->getDocumentPayerTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('DE987654321', $newTaxRegistrationId);
        $this->assertSame('VA', $newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentPayerTaxRegistration());

        // Address

        $this->assertTrue(static::$document->firstDocumentPayerAddress());

        static::$document->getDocumentPayerAddress(
            $newAddressLine1,
            $newAddressLine2,
            $newAddressLine3,
            $newPostcode,
            $newCity,
            $newCountryId,
            $newSubDivision
        );

        $this->assertSame('Payerstrasse 10', $newAddressLine1);
        $this->assertSame('Payment Floor', $newAddressLine2);
        $this->assertSame('Building P', $newAddressLine3);
        $this->assertSame('10117', $newPostcode);
        $this->assertSame('Berlin', $newCity);
        $this->assertSame('DE', $newCountryId);
        $this->assertSame('Berlin', $newSubDivision);

        $this->assertFalse(static::$document->nextDocumentPayerAddress());

        // Legal Organisation

        $this->assertTrue(static::$document->firstDocumentPayerLegalOrganisation());

        static::$document->getDocumentPayerLegalOrganisation($newType, $newId, $newName);

        $this->assertSame('0060', $newType);
        $this->assertSame('123456789', $newId);
        $this->assertSame('Payer AG', $newName);

        $this->assertFalse(static::$document->nextDocumentPayerLegalOrganisation());

        // Contact

        $this->assertTrue(static::$document->firstDocumentPayerContact());

        static::$document->getDocumentPayerContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertSame('Paula Payer', $newPersonName);
        $this->assertSame('Payment Management', $newDepartmentName);
        $this->assertSame('+49-30-2000001', $newPhoneNumber);
        $this->assertSame('+49-30-2000002', $newFaxNumber);
        $this->assertSame('paula.payer@payer.example', $newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentPayerContact());

        // Communication

        $this->assertTrue(static::$document->firstDocumentPayerCommunication());

        static::$document->getDocumentPayerCommunication($newType, $newUri);

        $this->assertSame('EM', $newType);
        $this->assertSame('info@payer.example', $newUri);

        $this->assertFalse(static::$document->nextDocumentPayerCommunication());

        // Finals

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentPayerId($newId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentPayerGlobalId($newGlobalId, $newGlobalIdType);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentPayerTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentPayerAddress(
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
            static::$document->getDocumentPayerLegalOrganisation($newType, $newId, $newName);
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentPayerContact(
                $newPersonName,
                $newDepartmentName,
                $newPhoneNumber,
                $newFaxNumber,
                $newEmailAddress
            );
        }, '/Undefined (array key|index)/');

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentPayerCommunication($newType, $newUri);
        }, '/Undefined (array key|index)/');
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

        $this->assertSame('Direct Debit', $newDescription);
        $this->assertSame('mandate2', $newMandate);

        // Second Payment Term

        $this->assertTrue(static::$document->nextDocumentPaymentTerm());

        static::$document->getDocumentPaymentTerm($newDescription, $newDueDate, $newMandate);

        $this->assertSame('Payment Term Description 1', $newDescription);
        $this->assertSame('19700131', $newDueDate?->format('Ymd'));
        $this->assertNull($newMandate);

        $this->assertTrue(static::$document->firstDocumentPaymentPenaltyTermsInLastPaymentTerm());

        static::$document->getDocumentPaymentPenaltyTermsInLastPaymentTerm(
            $newBaseAmount,
            $newDiscountAmount,
            $newDiscountPercent,
            $newBaseDate,
            $newBasePeriod,
            $newBasePeriodUnit
        );

        $this->assertEqualsWithDelta(200.0, $newBaseAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(10.0, $newDiscountAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(2.0, $newDiscountPercent, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(1.0, $newBasePeriod, PHP_FLOAT_EPSILON);
        $this->assertSame('DAY', $newBasePeriodUnit);
        $this->assertSame('19700224', $newBaseDate?->format('Ymd'));

        $this->assertFalse(static::$document->nextDocumentPaymentPenaltyTermsInLastPaymentTerm());

        $this->assertTrue(static::$document->firstDocumentPaymentDiscountTermsInLastPaymentTerm());

        static::$document->getDocumentPaymentDiscountTermsInLastPaymentTerm(
            $newBaseAmount,
            $newDiscountAmount,
            $newDiscountPercent,
            $newBaseDate,
            $newBasePeriod,
            $newBasePeriodUnit
        );

        $this->assertEqualsWithDelta(200.0, $newBaseAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(10.0, $newDiscountAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(2.0, $newDiscountPercent, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(1.0, $newBasePeriod, PHP_FLOAT_EPSILON);
        $this->assertSame('DAY', $newBasePeriodUnit);
        $this->assertSame('19700224', $newBaseDate?->format('Ymd'));

        $this->assertFalse(static::$document->nextDocumentPaymentDiscountTermsInLastPaymentTerm());

        // Third Payment Term

        $this->assertTrue(static::$document->nextDocumentPaymentTerm());

        static::$document->getDocumentPaymentTerm($newDescription, $newDueDate, $newMandate);

        $this->assertSame('Payment Term Description 2', $newDescription);
        $this->assertSame('19700331', $newDueDate?->format('Ymd'));
        $this->assertNull($newMandate);

        $this->assertFalse(static::$document->firstDocumentPaymentPenaltyTermsInLastPaymentTerm());
        $this->assertFalse(static::$document->nextDocumentPaymentPenaltyTermsInLastPaymentTerm());

        $this->assertFalse(static::$document->firstDocumentPaymentDiscountTermsInLastPaymentTerm());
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
        $this->assertTrue(static::$document->firstDocumentLogisticServiceCharge());

        static::$document->getDocumentLogisticServiceCharge(
            $newChargeAmount,
            $newDescription,
            $newTaxCategory,
            $newTaxType,
            $newTaxPercent
        );

        $this->assertEqualsWithDelta(10.00, $newChargeAmount, PHP_FLOAT_EPSILON);
        $this->assertSame('description', $newDescription);
        $this->assertSame('S', $newTaxCategory);
        $this->assertSame('VAT', $newTaxType);
        $this->assertEqualsWithDelta(19.0, $newTaxPercent, PHP_FLOAT_EPSILON);

        $this->assertTrue(static::$document->nextDocumentLogisticServiceCharge());

        static::$document->getDocumentLogisticServiceCharge(
            $newChargeAmount,
            $newDescription,
            $newTaxCategory,
            $newTaxType,
            $newTaxPercent
        );

        $this->assertEqualsWithDelta(20.00, $newChargeAmount, PHP_FLOAT_EPSILON);
        $this->assertSame('description2', $newDescription);
        $this->assertSame('S', $newTaxCategory);
        $this->assertSame('VAT', $newTaxType);
        $this->assertEqualsWithDelta(19.0, $newTaxPercent, PHP_FLOAT_EPSILON);

        $this->assertFalse(static::$document->nextDocumentLogisticServiceCharge());

        $this->expectNoticeOrWarningExt(static function (): void {
            static::$document->getDocumentLogisticServiceCharge(
                $newChargeAmount,
                $newDescription,
                $newTaxCategory,
                $newTaxType,
                $newTaxPercent
            );
        }, '/Undefined (array key|index)/');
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
        $this->assertTrue(static::$document->firstDocumentSpecifiedAdvancePayment());

        static::$document->getDocumentSpecifiedAdvancePayment($newPaidAmount, $newReceivedDate);

        $this->assertEqualsWithDelta(100.0, $newPaidAmount, PHP_FLOAT_EPSILON);
        $this->assertSame('1970-04-01', $newReceivedDate?->format('Y-m-d'));

        $this->assertTrue(static::$document->firstDocumentSpecifiedAdvancePaymentIncludedTradeTax());

        static::$document->getDocumentSpecifiedAdvancePaymentIncludedTradeTax(
            $newTaxCategory,
            $newTaxType,
            $newTaxAmount,
            $newTaxPercent,
            $newExemptionReason,
            $newExemptionReasonCode
        );

        $this->assertSame('S', $newTaxCategory);
        $this->assertSame('VAT', $newTaxType);
        $this->assertEqualsWithDelta(19.0, $newTaxAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(19.0, $newTaxPercent, PHP_FLOAT_EPSILON);
        $this->assertSame('Exemption reason 1', $newExemptionReason);
        $this->assertSame('VATEX-EU-132', $newExemptionReasonCode);

        $this->assertTrue(static::$document->nextDocumentSpecifiedAdvancePaymentIncludedTradeTax());

        static::$document->getDocumentSpecifiedAdvancePaymentIncludedTradeTax(
            $newTaxCategory,
            $newTaxType,
            $newTaxAmount,
            $newTaxPercent,
            $newExemptionReason,
            $newExemptionReasonCode
        );

        $this->assertSame('AA', $newTaxCategory);
        $this->assertSame('VAT', $newTaxType);
        $this->assertEqualsWithDelta(7.0, $newTaxAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(7.0, $newTaxPercent, PHP_FLOAT_EPSILON);
        $this->assertNull($newExemptionReason);
        $this->assertNull($newExemptionReasonCode);
        $this->assertFalse(static::$document->nextDocumentSpecifiedAdvancePaymentIncludedTradeTax());

        static::$document->getDocumentSpecifiedAdvancePaymentInvoiceSpecifiedReferencedDocument(
            $newReferenceNumber,
            $newReferenceDate,
            $newTypeCode
        );

        $this->assertSame('ADV-INV-1', $newReferenceNumber);
        $this->assertSame('1970-03-15', $newReferenceDate?->format('Y-m-d'));
        $this->assertSame('380', $newTypeCode);

        $this->assertTrue(static::$document->nextDocumentSpecifiedAdvancePayment());

        static::$document->getDocumentSpecifiedAdvancePayment($newPaidAmount, $newReceivedDate);

        $this->assertEqualsWithDelta(200.0, $newPaidAmount, PHP_FLOAT_EPSILON);
        $this->assertNull($newReceivedDate);
        $this->assertTrue(static::$document->firstDocumentSpecifiedAdvancePaymentIncludedTradeTax());

        static::$document->getDocumentSpecifiedAdvancePaymentIncludedTradeTax(
            $newTaxCategory,
            $newTaxType,
            $newTaxAmount,
            $newTaxPercent,
            $newExemptionReason,
            $newExemptionReasonCode
        );

        $this->assertNull($newTaxCategory);
        $this->assertSame('VAT', $newTaxType);
        $this->assertEqualsWithDelta(38.0, $newTaxAmount, PHP_FLOAT_EPSILON);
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
        $this->assertSame('1', $newParentPositionId);
        $this->assertSame('LINESTATUS', $newLineStatusCode);
        $this->assertSame('LINESTATUSREASON', $newLineStatusReasonCode);

        $this->assertTrue(static::$document->firstDocumentPositionNote());

        static::$document->getDocumentPositionNote(
            $newContent,
            $newContentCode,
            $newSubjectCode
        );

        $this->assertSame('CONTENT-1', $newContent);
        $this->assertSame('CONTENTCODE-1', $newContentCode);
        $this->assertSame('SUBJECTCODE-1', $newSubjectCode);

        $this->assertTrue(static::$document->nextDocumentPositionNote());

        static::$document->getDocumentPositionNote(
            $newContent,
            $newContentCode,
            $newSubjectCode
        );

        $this->assertSame('CONTENT-2', $newContent);
        $this->assertSame('CONTENTCODE-2', $newContentCode);
        $this->assertSame('SUBJECTCODE-2', $newSubjectCode);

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

        $this->assertSame('PRODUCTID-1', $newProductId);
        $this->assertSame('PRODUCTNAME-1', $newProductName);
        $this->assertSame('PRODUCTDESC-1', $newProductDescription);
        $this->assertSame('PRODUCTSELLERID-1', $newProductSellerId);
        $this->assertSame('PRODUCTBUYER-1', $newProductBuyerId);
        $this->assertSame('PRODUCTGLOBALID-1', $newProductGlobalId);
        $this->assertSame('PRODUCTGLOBALIDTYPE-1', $newProductGlobalIdType);
        $this->assertSame('PRODUCTIND-1', $newProductIndustryId);
        $this->assertSame('PRODUCTMODELID-1', $newProductModelId);
        $this->assertSame('PRODUCTBATCH-1', $newProductBatchId);
        $this->assertSame('PRODUCTBRAND-1', $newProductBrandName);
        $this->assertSame('PRODUCTMODEL-1', $newProductModelName);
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
        $this->assertSame('PRODUCTCHARACTERISTICTYPE-1', $newProductCharacteristicType);
        $this->assertEqualsWithDelta(1.0, $newProductCharacteristicMeasureValue, PHP_FLOAT_EPSILON);
        $this->assertSame('C62', $newProductCharacteristicMeasureUnit);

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
        $this->assertSame('PRODUCTCHARACTERISTICTYPE-2', $newProductCharacteristicType);
        $this->assertEqualsWithDelta(2.0, $newProductCharacteristicMeasureValue, PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $newProductCharacteristicMeasureUnit);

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
        $this->assertSame('PRODUCTCLASSNAME-1', $newProductClassificationCodeClassname);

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
        $this->assertSame('PRODUCTCLASSNAME-2', $newProductClassificationCodeClassname);

        $this->assertFalse(static::$document->nextDocumentPositionProductClassification());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetPositionReferencedProduct(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionReferencedProduct());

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

        $this->assertSame('PRODUCTREFID-1', $newProductId);
        $this->assertSame('PRODUCTREFNAME-1', $newProductName);
        $this->assertSame('PRODUCTREFDESC-1', $newProductDescription);
        $this->assertSame('PRODUCTREFSELLERID-1', $newProductSellerId);
        $this->assertSame('PRODUCTREFBUYERID-1', $newProductBuyerId);
        $this->assertSame('PRODUCTREFGLOBALID-1', $newProductGlobalId);
        $this->assertSame('PRODUCTREFGLOBALIDTYPE-1', $newProductGlobalIdType);
        $this->assertSame('PRODUCTREFINDID-1', $newProductIndustryId);
        $this->assertEqualsWithDelta(1.0, $newProductUnitQuantity, PHP_FLOAT_EPSILON);
        $this->assertSame('C62', $newProductUnitQuantityUnit);

        $this->assertTrue(static::$document->nextDocumentPositionReferencedProduct());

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

        $this->assertSame('PRODUCTREFID-2', $newProductId);
        $this->assertSame('PRODUCTREFNAME-2', $newProductName);
        $this->assertSame('PRODUCTREFDESC-2', $newProductDescription);
        $this->assertSame('PRODUCTREFSELLERID-2', $newProductSellerId);
        $this->assertSame('PRODUCTREFBUYERID-2', $newProductBuyerId);
        $this->assertSame('PRODUCTREFGLOBALID-2', $newProductGlobalId);
        $this->assertSame('PRODUCTREFGLOBALIDTYPE-2', $newProductGlobalIdType);
        $this->assertSame('PRODUCTREFINDID-2', $newProductIndustryId);
        $this->assertEqualsWithDelta(2.0, $newProductUnitQuantity, PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $newProductUnitQuantityUnit);

        $this->assertFalse(static::$document->nextDocumentPositionReferencedProduct());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionSellerOrderReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionSellerOrderReference());

        static::$document->getDocumentPositionSellerOrderReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate
        );

        $this->assertSame('SO-1', $newReferenceNumber);
        $this->assertSame('1', $newReferenceLineNumber);
        $this->assertSame('19700101', $newReferenceDate?->format('Ymd'));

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

        $this->assertSame('BO-1', $newReferenceNumber);
        $this->assertSame('10', $newReferenceLineNumber);
        $this->assertSame('19700102', $newReferenceDate?->format('Ymd'));

        $this->assertFalse(static::$document->nextDocumentPositionBuyerOrderReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionQuotationReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionQuotationReference());

        static::$document->getDocumentPositionQuotationReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate
        );

        $this->assertSame('QU-1', $newReferenceNumber);
        $this->assertSame('100', $newReferenceLineNumber);
        $this->assertSame('19700103', $newReferenceDate?->format('Ymd'));

        $this->assertFalse(static::$document->nextDocumentPositionQuotationReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionContractReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionContractReference());

        static::$document->getDocumentPositionContractReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate
        );

        $this->assertSame('CON-1', $newReferenceNumber);
        $this->assertSame('100', $newReferenceLineNumber);
        $this->assertSame('19700104', $newReferenceDate?->format('Ymd'));

        $this->assertFalse(static::$document->nextDocumentPositionContractReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionAdditionalReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionAdditionalReference());

        static::$document->getDocumentPositionAdditionalReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate,
            $newTypeCode,
            $newReferenceTypeCode,
            $newDescription,
            $newInvoiceSuiteAttachment
        );

        $this->assertSame('ADD-1', $newReferenceNumber);
        $this->assertSame('100', $newReferenceLineNumber);
        $this->assertSame('19700101', $newReferenceDate?->format('Ymd'));
        $this->assertSame('TYPECODE-1', $newTypeCode);
        $this->assertSame('REFTYPECODE-1', $newReferenceTypeCode);
        $this->assertSame('DESC-1', $newDescription);
        $this->assertNotInstanceOf(InvoiceSuiteAttachment::class, $newInvoiceSuiteAttachment);

        $this->assertTrue(static::$document->nextDocumentPositionAdditionalReference());

        static::$document->getDocumentPositionAdditionalReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate,
            $newTypeCode,
            $newReferenceTypeCode,
            $newDescription,
            $newInvoiceSuiteAttachment
        );

        $this->assertSame('ADD-1', $newReferenceNumber);
        $this->assertSame('200', $newReferenceLineNumber);
        $this->assertSame('19700102', $newReferenceDate?->format('Ymd'));
        $this->assertSame('TYPECODE-2', $newTypeCode);
        $this->assertSame('REFTYPECODE-2', $newReferenceTypeCode);
        $this->assertSame('DESC-2', $newDescription);
        $this->assertNotInstanceOf(InvoiceSuiteAttachment::class, $newInvoiceSuiteAttachment);

        $this->assertFalse(static::$document->nextDocumentPositionAdditionalReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionUltimateCustomerOrderReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionUltimateCustomerOrderReference());

        static::$document->getDocumentPositionUltimateCustomerOrderReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate
        );

        $this->assertSame('UCOR-1', $newReferenceNumber);
        $this->assertSame('10', $newReferenceLineNumber);
        $this->assertSame('19700110', $newReferenceDate?->format('Ymd'));

        $this->assertTrue(static::$document->nextDocumentPositionUltimateCustomerOrderReference());

        static::$document->getDocumentPositionUltimateCustomerOrderReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate
        );

        $this->assertSame('UCOR-1', $newReferenceNumber);
        $this->assertSame('20', $newReferenceLineNumber);
        $this->assertSame('19700111', $newReferenceDate?->format('Ymd'));

        $this->assertFalse(static::$document->nextDocumentPositionUltimateCustomerOrderReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionDespatchAdviceReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionDespatchAdviceReference());

        static::$document->getDocumentPositionDespatchAdviceReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate
        );

        $this->assertSame('DESPADV-1', $newReferenceNumber);
        $this->assertSame('100', $newReferenceLineNumber);
        $this->assertSame('19700101', $newReferenceDate?->format('Ymd'));

        $this->assertFalse(static::$document->nextDocumentPositionDespatchAdviceReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionReceivingAdviceReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionReceivingAdviceReference());

        static::$document->getDocumentPositionReceivingAdviceReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate
        );

        $this->assertSame('RECADV-1', $newReferenceNumber);
        $this->assertSame('10', $newReferenceLineNumber);
        $this->assertSame('19700101', $newReferenceDate?->format('Ymd'));

        $this->assertFalse(static::$document->nextDocumentPositionReceivingAdviceReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionDeliveryNoteReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionDeliveryNoteReference());

        static::$document->getDocumentPositionDeliveryNoteReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate
        );

        $this->assertSame('DEVNOTE-1', $newReferenceNumber);
        $this->assertSame('10', $newReferenceLineNumber);
        $this->assertSame('19700101', $newReferenceDate?->format('Ymd'));

        $this->assertFalse(static::$document->nextDocumentPositionDeliveryNoteReference());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionInvoiceReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionInvoiceReference());

        static::$document->getDocumentPositionInvoiceReference(
            $newReferenceNumber,
            $newReferenceLineNumber,
            $newReferenceDate,
            $newTypeCode
        );

        $this->assertSame('INVREF-1', $newReferenceNumber);
        $this->assertSame('100', $newReferenceLineNumber);
        $this->assertSame('19700101', $newReferenceDate?->format('Ymd'));
        $this->assertSame('TYPECODE-1', $newTypeCode);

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

        $this->assertTrue(static::$document->nextDocumentPositionAdditionalObjectReference());

        static::$document->getDocumentPositionAdditionalObjectReference(
            $newReferenceNumber,
            $newTypeCode,
            $newReferenceTypeCode
        );

        $this->assertSame('ABCDEF123', $newReferenceNumber);
        $this->assertSame('50', $newTypeCode);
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
        $this->assertEqualsWithDelta(3.0, $newGrossPriceAllowanceChargePercent, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(2.0, $newGrossPriceAllowanceChargeBasisAmount, PHP_FLOAT_EPSILON);
        $this->assertSame('REASON-1', $newGrossPriceAllowanceChargeReason);
        $this->assertSame('REASONCODE-1', $newGrossPriceAllowanceChargeReasonCode);

        $this->assertTrue(static::$document->nextDocumentPositionGrossPriceAllowanceCharge());

        static::$document->getDocumentPositionGrossPriceAllowanceCharge(
            $newGrossPriceAllowanceChargeAmount,
            $newIsCharge,
            $newGrossPriceAllowanceChargePercent,
            $newGrossPriceAllowanceChargeBasisAmount,
            $newGrossPriceAllowanceChargeReason,
            $newGrossPriceAllowanceChargeReasonCode
        );

        $this->assertEqualsWithDelta(11.0, $newGrossPriceAllowanceChargeAmount, PHP_FLOAT_EPSILON);
        $this->assertTrue($newIsCharge);
        $this->assertEqualsWithDelta(33.0, $newGrossPriceAllowanceChargePercent, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.0, $newGrossPriceAllowanceChargeBasisAmount, PHP_FLOAT_EPSILON);
        $this->assertSame('REASON-2', $newGrossPriceAllowanceChargeReason);
        $this->assertSame('REASONCODE-2', $newGrossPriceAllowanceChargeReasonCode);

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

        $this->assertTrue(static::$document->firstDocumentPositionNetPriceTax());

        static::$document->getDocumentPositionNetPriceTax(
            $newTaxCategory,
            $newTaxType,
            $newTaxAmount,
            $newTaxPercent,
            $newExemptionReason,
            $newExemptionReasonCode
        );

        $this->assertSame('S', $newTaxCategory);
        $this->assertSame('VAT', $newTaxType);
        $this->assertEqualsWithDelta(0.19, $newTaxAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(19.0, $newTaxPercent, PHP_FLOAT_EPSILON);
        $this->assertNull($newExemptionReason);
        $this->assertNull($newExemptionReasonCode);

        $this->assertFalse(static::$document->nextDocumentPositionNetPriceTax());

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
        $this->assertEqualsWithDelta(2.0, $newChargeFreeQuantity, PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $newChargeFreeQuantityUnit);
        $this->assertEqualsWithDelta(3.0, $newPackageQuantity, PHP_FLOAT_EPSILON);
        $this->assertSame('XPP', $newPackageQuantityUnit);
        $this->assertEqualsWithDelta(4.0, $newPerPackageUnitQuantity, PHP_FLOAT_EPSILON);
        $this->assertSame('XPP', $newPerPackageUnitQuantityUnit);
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

        $this->assertSame('Ship To GmbH', $newName);

        // Description

        static::$document->getDocumentPositionShipToDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentPositionShipToRoleCode($newRoleCode);

        $this->assertSame('MOP', $newRoleCode);

        // ID

        $this->assertTrue(static::$document->firstDocumentPositionShipToId());

        static::$document->getDocumentPositionShipToId($newId);

        $this->assertSame('0815-4711', $newId);

        $this->assertFalse(static::$document->nextDocumentPositionShipToId());

        // Global ID

        $this->assertTrue(static::$document->firstDocumentPositionShipToGlobalId());

        static::$document->getDocumentPositionShipToGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('11111', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertTrue(static::$document->nextDocumentPositionShipToGlobalId());

        static::$document->getDocumentPositionShipToGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('22222', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentPositionShipToGlobalId());

        // Tax Registration

        $this->assertTrue(static::$document->firstDocumentPositionShipToTaxRegistration());

        static::$document->getDocumentPositionShipToTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('893489787987', $newTaxRegistrationId);
        $this->assertSame('VA', $newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentPositionShipToTaxRegistration());

        // Address

        $this->assertTrue(static::$document->firstDocumentPositionShipToAddress());

        static::$document->getDocumentPositionShipToAddress(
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

        $this->assertFalse(static::$document->nextDocumentPositionShipToAddress());

        // Legal Organisation

        $this->assertTrue(static::$document->firstDocumentPositionShipToLegalOrganisation());

        static::$document->getDocumentPositionShipToLegalOrganisation($newType, $newId, $newName);

        $this->assertSame('8884', $newType);
        $this->assertSame('3874837489237', $newId);
        $this->assertSame('Ship To AG', $newName);

        $this->assertFalse(static::$document->nextDocumentPositionShipToLegalOrganisation());

        // Contact

        $this->assertTrue(static::$document->firstDocumentPositionShipToContact());

        static::$document->getDocumentPositionShipToContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertSame('Horst Meier', $newPersonName);
        $this->assertSame('Buchhaltung', $newDepartmentName);
        $this->assertSame('0815-4711', $newPhoneNumber);
        $this->assertSame('0815-4712', $newFaxNumber);
        $this->assertSame('horst.meier@shipto.de', $newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentPositionShipToContact());

        // Communication

        $this->assertTrue(static::$document->firstDocumentPositionShipToCommunication());

        static::$document->getDocumentPositionShipToCommunication($newType, $newUri);

        $this->assertSame('EM', $newType);
        $this->assertSame('info@shipto.de', $newUri);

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

        $this->assertSame('Ultimate Ship To GmbH', $newName);

        // Description

        static::$document->getDocumentPositionUltimateShipToDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentPositionUltimateShipToRoleCode($newRoleCode);

        $this->assertSame('AB', $newRoleCode);

        // ID

        $this->assertTrue(static::$document->firstDocumentPositionUltimateShipToId());

        static::$document->getDocumentPositionUltimateShipToId($newId);

        $this->assertSame('0815-4711', $newId);

        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToId());

        // Global ID

        $this->assertTrue(static::$document->firstDocumentPositionUltimateShipToGlobalId());

        static::$document->getDocumentPositionUltimateShipToGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('11111', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertTrue(static::$document->nextDocumentPositionUltimateShipToGlobalId());

        static::$document->getDocumentPositionUltimateShipToGlobalId($newGlobalId, $newGlobalIdType);

        $this->assertSame('22222', $newGlobalId);
        $this->assertSame('0088', $newGlobalIdType);

        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToGlobalId());

        // Tax Registration

        $this->assertTrue(static::$document->firstDocumentPositionUltimateShipToTaxRegistration());

        static::$document->getDocumentPositionUltimateShipToTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('893489787987', $newTaxRegistrationId);
        $this->assertSame('VA', $newTaxRegistrationType);

        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToTaxRegistration());

        // Address

        $this->assertTrue(static::$document->firstDocumentPositionUltimateShipToAddress());

        static::$document->getDocumentPositionUltimateShipToAddress(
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

        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToAddress());

        // Legal Organisation

        $this->assertTrue(static::$document->firstDocumentPositionUltimateShipToLegalOrganisation());

        static::$document->getDocumentPositionUltimateShipToLegalOrganisation($newType, $newId, $newName);

        $this->assertSame('8884', $newType);
        $this->assertSame('3874837489237', $newId);
        $this->assertSame('Ultimate Ship To AG', $newName);

        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToLegalOrganisation());

        // Contact

        $this->assertTrue(static::$document->firstDocumentPositionUltimateShipToContact());

        static::$document->getDocumentPositionUltimateShipToContact(
            $newPersonName,
            $newDepartmentName,
            $newPhoneNumber,
            $newFaxNumber,
            $newEmailAddress
        );

        $this->assertSame('Horst Meier', $newPersonName);
        $this->assertSame('Buchhaltung', $newDepartmentName);
        $this->assertSame('0815-4711', $newPhoneNumber);
        $this->assertSame('0815-4712', $newFaxNumber);
        $this->assertSame('horst.meier@ultimateshipto.de', $newEmailAddress);

        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToContact());

        // Communication

        $this->assertTrue(static::$document->firstDocumentPositionUltimateShipToCommunication());

        static::$document->getDocumentPositionUltimateShipToCommunication($newType, $newUri);

        $this->assertSame('EM', $newType);
        $this->assertSame('info@ultimateshipto.de', $newUri);

        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToCommunication());

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testGetDocumentPositionSupplyChainEvent(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        static::$document->getDocumentPositionSupplyChainEvent($newDate);

        $this->assertSame('19700101', $newDate?->format('Ymd'));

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
        $this->assertSame('Some Description', $newDescription);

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
        $this->assertEqualsWithDelta(7.0, $newTaxAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(7.0, $newTaxPercent, PHP_FLOAT_EPSILON);
        $this->assertSame('Reason', $newExemptionReason);
        $this->assertSame('ReasonCode', $newExemptionReasonCode);

        $this->assertTrue(static::$document->nextDocumentPositionTax());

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
        $this->assertEqualsWithDelta(7.0, $newTaxAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(7.0, $newTaxPercent, PHP_FLOAT_EPSILON);
        $this->assertSame('Reason2', $newExemptionReason);
        $this->assertSame('ReasonCode2', $newExemptionReasonCode);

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
        $this->assertEqualsWithDelta(1.0, $newChargeTotalAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(2.0, $newDiscountTotalAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(3.0, $newTaxTotalAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(4.0, $newGrossAmount, PHP_FLOAT_EPSILON);

        // Second position

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testFirstNextGetDocumentPositionPostingReference(): void
    {
        // First position

        $this->assertTrue(static::$document->firstDocumentPosition());

        $this->assertTrue(static::$document->firstDocumentPositionPostingReference());

        static::$document->getDocumentPositionPostingReference($newType, $newAccountId);

        $this->assertSame('PREF-1-TYPE', $newType);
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
        $this->assertSame('Some document description', $documentDTO->getDescription());
        $this->assertSame('de-DE', $documentDTO->getLanguage());
        $this->assertInstanceOf(DateTimeInterface::class, $documentDTO->getDate());
        $this->assertSame('19700101', $documentDTO->getDate()->format('Ymd'));
        $this->assertInstanceOf(DateTimeInterface::class, $documentDTO->getCompleteDate());
        $this->assertSame('19700102', $documentDTO->getCompleteDate()->format('Ymd'));
        $this->assertSame('EUR', $documentDTO->getCurrency());
        $this->assertSame('GBP', $documentDTO->getTaxCurrency());
        $this->assertTrue($documentDTO->getIsCopy());
        $this->assertTrue($documentDTO->getIsTest());

        // Supply chain events

        $this->assertCount(1, $documentDTO->getSupplyChainEvents());

        $this->assertInstanceOf(DateTimeInterface::class, $documentDTO->getSupplyChainEvents()[0]);
        $this->assertSame('19700101', $documentDTO->getSupplyChainEvents()[0]->format('Ymd'));

        // Notes

        $this->assertCount(2, $documentDTO->getNotes());

        $note = $documentDTO->getNotes()[0];

        $this->assertInstanceOf(InvoiceSuiteNoteDTO::class, $note);
        $this->assertSame('Some content', $note->getContent());
        $this->assertSame('CC00', $note->getContentCode());
        $this->assertSame('SC00', $note->getSubjectCode());

        $note = $documentDTO->getNotes()[1];

        $this->assertInstanceOf(InvoiceSuiteNoteDTO::class, $note);
        $this->assertSame('Some other content', $note->getContent());
        $this->assertSame('CC99', $note->getContentCode());
        $this->assertSame('SC99', $note->getSubjectCode());

        // Billing periods

        $this->assertCount(1, $documentDTO->getBillingPeriods());

        $billingPeriod = $documentDTO->getBillingPeriods()[0];

        $this->assertInstanceOf(InvoiceSuiteDateRangeDTO::class, $billingPeriod);
        $this->assertInstanceOf(DateTimeInterface::class, $billingPeriod->getStartDate());
        $this->assertSame('19700101', $billingPeriod->getStartDate()->format('Ymd'));
        $this->assertInstanceOf(DateTimeInterface::class, $billingPeriod->getEndDate());
        $this->assertSame('19700131', $billingPeriod->getEndDate()->format('Ymd'));
        $this->assertSame('Some Description', $billingPeriod->getDescription());

        // Posting references

        $this->assertCount(2, $documentDTO->getPostingReferences());

        $postingReference = $documentDTO->getPostingReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $postingReference);
        $this->assertSame('PREF-1', $postingReference->getId());
        $this->assertSame('PREF-1-TYPE', $postingReference->getIdType());

        $postingReference = $documentDTO->getPostingReferences()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $postingReference);
        $this->assertSame('PREF-2', $postingReference->getId());
        $this->assertSame('PREF-2-TYPE', $postingReference->getIdType());

        // Seller order references

        $this->assertCount(1, $documentDTO->getSellerOrderReferences());

        $sellerOrderReference = $documentDTO->getSellerOrderReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentDTO::class, $sellerOrderReference);
        $this->assertSame('SO-1', $sellerOrderReference->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $sellerOrderReference->getReferenceDate());
        $this->assertSame('19700101', $sellerOrderReference->getReferenceDate()->format('Ymd'));

        // Buyer order references

        $this->assertCount(1, $documentDTO->getBuyerOrderReferences());

        $buyerOrderReference = $documentDTO->getBuyerOrderReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentDTO::class, $buyerOrderReference);
        $this->assertSame('BO-1', $buyerOrderReference->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $buyerOrderReference->getReferenceDate());
        $this->assertSame('19700101', $buyerOrderReference->getReferenceDate()->format('Ymd'));

        // Quotation references

        $this->assertCount(1, $documentDTO->getQuotationReferences());

        $quotationReference = $documentDTO->getQuotationReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentDTO::class, $quotationReference);
        $this->assertSame('QU-1', $quotationReference->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $quotationReference->getReferenceDate());
        $this->assertSame('19700101', $quotationReference->getReferenceDate()->format('Ymd'));

        // Contract references

        $this->assertCount(1, $documentDTO->getContractReferences());

        $contractReference = $documentDTO->getContractReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentDTO::class, $contractReference);
        $this->assertSame('CON-1', $contractReference->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $contractReference->getReferenceDate());
        $this->assertSame('19700101', $contractReference->getReferenceDate()->format('Ymd'));

        // Additional references

        $this->assertCount(2, $documentDTO->getAdditionalReferences());

        $additionalReference = $documentDTO->getAdditionalReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentExtDTO::class, $additionalReference);
        $this->assertSame('ADD-1', $additionalReference->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $additionalReference->getReferenceDate());
        $this->assertSame('19700101', $additionalReference->getReferenceDate()->format('Ymd'));
        $this->assertSame('typecode', $additionalReference->getTypeCode());
        $this->assertSame('reftypecode', $additionalReference->getReferenceTypeCode());
        $this->assertSame('description', $additionalReference->getDescription());
        $this->assertNull($additionalReference->getAttachment());

        $additionalReference = $documentDTO->getAdditionalReferences()[1];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentExtDTO::class, $additionalReference);
        $this->assertSame('ADD-2', $additionalReference->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $additionalReference->getReferenceDate());
        $this->assertSame('19700102', $additionalReference->getReferenceDate()->format('Ymd'));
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
        $this->assertSame('typecode', $invoiceReference->getTypeCode());
        $this->assertNull($invoiceReference->getReferenceTypeCode());
        $this->assertNull($invoiceReference->getDescription());
        $this->assertNull($invoiceReference->getAttachment());

        $invoiceReference = $documentDTO->getInvoiceReferences()[1];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentExtDTO::class, $invoiceReference);
        $this->assertSame('INVREF-2', $invoiceReference->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $invoiceReference->getReferenceDate());
        $this->assertSame('19700102', $invoiceReference->getReferenceDate()->format('Ymd'));
        $this->assertSame('typecode2', $invoiceReference->getTypeCode());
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

        $this->assertCount(2, $documentDTO->getUltimateCustomerOrderReferences());

        $ultimateCustomerOrderReference = $documentDTO->getUltimateCustomerOrderReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentDTO::class, $ultimateCustomerOrderReference);
        $this->assertSame('UCOR-1', $ultimateCustomerOrderReference->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $ultimateCustomerOrderReference->getReferenceDate());
        $this->assertSame('19700101', $ultimateCustomerOrderReference->getReferenceDate()->format('Ymd'));

        $ultimateCustomerOrderReference = $documentDTO->getUltimateCustomerOrderReferences()[1];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentDTO::class, $ultimateCustomerOrderReference);
        $this->assertSame('UCOR-2', $ultimateCustomerOrderReference->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $ultimateCustomerOrderReference->getReferenceDate());
        $this->assertSame('19700102', $ultimateCustomerOrderReference->getReferenceDate()->format('Ymd'));

        // Despatch advice references

        $this->assertCount(1, $documentDTO->getDespatchAdviceReferences());

        $despatchAdviceReference = $documentDTO->getDespatchAdviceReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentDTO::class, $despatchAdviceReference);
        $this->assertSame('DESPADV-1', $despatchAdviceReference->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $despatchAdviceReference->getReferenceDate());
        $this->assertSame('19700101', $despatchAdviceReference->getReferenceDate()->format('Ymd'));

        // Receiving advice references

        $this->assertCount(1, $documentDTO->getReceivingAdviceReferences());

        $receivingAdviceReference = $documentDTO->getReceivingAdviceReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentDTO::class, $receivingAdviceReference);
        $this->assertSame('RECADV-1', $receivingAdviceReference->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $receivingAdviceReference->getReferenceDate());
        $this->assertSame('19700101', $receivingAdviceReference->getReferenceDate()->format('Ymd'));

        // Delivery note references

        $this->assertCount(1, $documentDTO->getDeliveryNoteReferences());

        $deliveryNoteReference = $documentDTO->getDeliveryNoteReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentDTO::class, $deliveryNoteReference);
        $this->assertSame('DEVNOTE-1', $deliveryNoteReference->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $deliveryNoteReference->getReferenceDate());
        $this->assertSame('19700101', $deliveryNoteReference->getReferenceDate()->format('Ymd'));

        // Seller party

        $sellerParty = $documentDTO->getSellerParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $sellerParty);
        $this->assertSame(['Lieferant GmbH'], $sellerParty->getNames());
        $this->assertSame(['Lieferant GmbH Description'], $sellerParty->getDescriptions());
        $this->assertSame(['DS'], $sellerParty->getRoleCodes());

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
        $this->assertSame('0815-4712', $contact->getFaxNumber());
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
        $this->assertSame(['Kunde GmbH Description'], $buyerParty->getDescriptions());
        $this->assertSame(['DL'], $buyerParty->getRoleCodes());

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
        $this->assertSame('0815-4712', $contact->getFaxNumber());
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
        $this->assertSame(['MOP'], $sellerTaxRepresentativeParty->getRoleCodes());

        $this->assertCount(1, $sellerTaxRepresentativeParty->getIds());

        $id = $sellerTaxRepresentativeParty->getIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $id);
        $this->assertSame('0815-1147', $id->getId());
        $this->assertNull($id->getIdType());

        $this->assertCount(2, $sellerTaxRepresentativeParty->getGlobalIds());

        $globalId = $sellerTaxRepresentativeParty->getGlobalIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('11111-TR', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $globalId = $sellerTaxRepresentativeParty->getGlobalIds()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('22222-TR', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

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

        $this->assertCount(1, $sellerTaxRepresentativeParty->getLegalOrganisations());

        $legalOrganisation = $sellerTaxRepresentativeParty->getLegalOrganisations()[0];

        $this->assertInstanceOf(InvoiceSuiteOrganisationDTO::class, $legalOrganisation);
        $this->assertSame('19283746555', $legalOrganisation->getId());
        $this->assertSame('8884', $legalOrganisation->getIdType());
        $this->assertSame('Tax AG', $legalOrganisation->getName());

        $this->assertCount(1, $sellerTaxRepresentativeParty->getContacts());

        $contact = $sellerTaxRepresentativeParty->getContacts()[0];

        $this->assertInstanceOf(InvoiceSuiteContactDTO::class, $contact);
        $this->assertSame('Horst Müller', $contact->getPersonName());
        $this->assertSame('Finance', $contact->getDepartmentName());
        $this->assertSame('0815-4711-0', $contact->getPhoneNumber());
        $this->assertSame('0815-4711-99', $contact->getFaxNumber());
        $this->assertSame('horst.meier@tax.de', $contact->getEmailAddress());

        $this->assertCount(1, $sellerTaxRepresentativeParty->getCommunications());

        $communication = $sellerTaxRepresentativeParty->getCommunications()[0];

        $this->assertInstanceOf(InvoiceSuiteCommunicationDTO::class, $communication);
        $this->assertSame('info@tax.de', $communication->getId());
        $this->assertSame('EM', $communication->getIdType());

        // Buyer tax representative party

        $buyerTaxRepresentativeParty = $documentDTO->getBuyerTaxRepresentativeParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $buyerTaxRepresentativeParty);
        $this->assertSame(['Tax GmbH'], $buyerTaxRepresentativeParty->getNames());
        $this->assertSame([], $buyerTaxRepresentativeParty->getDescriptions());
        $this->assertSame(['AB'], $buyerTaxRepresentativeParty->getRoleCodes());

        $this->assertCount(1, $buyerTaxRepresentativeParty->getIds());

        $id = $buyerTaxRepresentativeParty->getIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $id);
        $this->assertSame('0815-1147', $id->getId());
        $this->assertNull($id->getIdType());

        $this->assertCount(2, $buyerTaxRepresentativeParty->getGlobalIds());

        $globalId = $buyerTaxRepresentativeParty->getGlobalIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('11111-TR', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $globalId = $buyerTaxRepresentativeParty->getGlobalIds()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('22222-TR', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $this->assertCount(1, $buyerTaxRepresentativeParty->getTaxRegistrations());

        $taxRegistration = $buyerTaxRepresentativeParty->getTaxRegistrations()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('893489787987', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());

        $this->assertCount(1, $buyerTaxRepresentativeParty->getAddresses());

        $address = $buyerTaxRepresentativeParty->getAddresses()[0];

        $this->assertInstanceOf(InvoiceSuiteAddressDTO::class, $address);
        $this->assertSame('Line 1', $address->getAddressLine1());
        $this->assertSame('Line 2', $address->getAddressLine2());
        $this->assertSame('Line 3', $address->getAddressLine3());
        $this->assertSame('06108', $address->getPostcode());
        $this->assertSame('City', $address->getCity());
        $this->assertSame('DE', $address->getCountry());
        $this->assertSame('Bavaria', $address->getSubDivision());

        $this->assertCount(1, $buyerTaxRepresentativeParty->getLegalOrganisations());

        $legalOrganisation = $buyerTaxRepresentativeParty->getLegalOrganisations()[0];

        $this->assertInstanceOf(InvoiceSuiteOrganisationDTO::class, $legalOrganisation);
        $this->assertSame('19283746555', $legalOrganisation->getId());
        $this->assertSame('8884', $legalOrganisation->getIdType());
        $this->assertSame('Tax AG', $legalOrganisation->getName());

        $this->assertCount(1, $buyerTaxRepresentativeParty->getContacts());

        $contact = $buyerTaxRepresentativeParty->getContacts()[0];

        $this->assertInstanceOf(InvoiceSuiteContactDTO::class, $contact);
        $this->assertSame('Horst Meier', $contact->getPersonName());
        $this->assertSame('Buchhaltung', $contact->getDepartmentName());
        $this->assertSame('0815-4711-0', $contact->getPhoneNumber());
        $this->assertSame('0815-4712-0', $contact->getFaxNumber());
        $this->assertSame('horst.meier@tax.de', $contact->getEmailAddress());

        $this->assertCount(1, $buyerTaxRepresentativeParty->getCommunications());

        $communication = $buyerTaxRepresentativeParty->getCommunications()[0];

        $this->assertInstanceOf(InvoiceSuiteCommunicationDTO::class, $communication);
        $this->assertSame('info@tax.de', $communication->getId());
        $this->assertSame('EM', $communication->getIdType());

        // Sales agent party

        $salesAgentParty = $documentDTO->getSalesAgentParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $salesAgentParty);
        $this->assertSame(['Sales Agent GmbH'], $salesAgentParty->getNames());
        $this->assertSame([], $salesAgentParty->getDescriptions());
        $this->assertSame(['DS'], $salesAgentParty->getRoleCodes());

        $this->assertCount(1, $salesAgentParty->getIds());

        $id = $salesAgentParty->getIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $id);
        $this->assertSame('0815-1147', $id->getId());
        $this->assertNull($id->getIdType());

        $this->assertCount(2, $salesAgentParty->getGlobalIds());

        $globalId = $salesAgentParty->getGlobalIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('11111-SA', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $globalId = $salesAgentParty->getGlobalIds()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('22222-SA', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $this->assertCount(1, $salesAgentParty->getTaxRegistrations());

        $taxRegistration = $salesAgentParty->getTaxRegistrations()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('893489787987', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());

        $this->assertCount(1, $salesAgentParty->getAddresses());

        $address = $salesAgentParty->getAddresses()[0];

        $this->assertInstanceOf(InvoiceSuiteAddressDTO::class, $address);
        $this->assertSame('Line 1', $address->getAddressLine1());
        $this->assertSame('Line 2', $address->getAddressLine2());
        $this->assertSame('Line 3', $address->getAddressLine3());
        $this->assertSame('06108', $address->getPostcode());
        $this->assertSame('City', $address->getCity());
        $this->assertSame('DE', $address->getCountry());
        $this->assertSame('Bavaria', $address->getSubDivision());

        $this->assertCount(1, $salesAgentParty->getLegalOrganisations());

        $legalOrganisation = $salesAgentParty->getLegalOrganisations()[0];

        $this->assertInstanceOf(InvoiceSuiteOrganisationDTO::class, $legalOrganisation);
        $this->assertSame('19283746555', $legalOrganisation->getId());
        $this->assertSame('8884', $legalOrganisation->getIdType());
        $this->assertSame('Sales Agent AG', $legalOrganisation->getName());

        $this->assertCount(1, $salesAgentParty->getContacts());

        $contact = $salesAgentParty->getContacts()[0];

        $this->assertInstanceOf(InvoiceSuiteContactDTO::class, $contact);
        $this->assertSame('Horst Meier', $contact->getPersonName());
        $this->assertSame('Buchhaltung', $contact->getDepartmentName());
        $this->assertSame('0815-4711-0', $contact->getPhoneNumber());
        $this->assertSame('0815-4712-0', $contact->getFaxNumber());
        $this->assertSame('horst.meier@salesagent.de', $contact->getEmailAddress());

        $this->assertCount(1, $salesAgentParty->getCommunications());

        $communication = $salesAgentParty->getCommunications()[0];

        $this->assertInstanceOf(InvoiceSuiteCommunicationDTO::class, $communication);
        $this->assertSame('info@salesagent.de', $communication->getId());
        $this->assertSame('EM', $communication->getIdType());

        // Buyer agent party

        $buyerAgentParty = $documentDTO->getBuyerAgentParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $buyerAgentParty);
        $this->assertSame(['Buyer Agent GmbH'], $buyerAgentParty->getNames());
        $this->assertSame([], $buyerAgentParty->getDescriptions());
        $this->assertSame(['DL'], $buyerAgentParty->getRoleCodes());

        $this->assertCount(1, $buyerAgentParty->getIds());

        $id = $buyerAgentParty->getIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $id);
        $this->assertSame('0815-1147', $id->getId());
        $this->assertNull($id->getIdType());

        $this->assertCount(2, $buyerAgentParty->getGlobalIds());

        $globalId = $buyerAgentParty->getGlobalIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('11111-SA', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $globalId = $buyerAgentParty->getGlobalIds()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('22222-SA', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $this->assertCount(1, $buyerAgentParty->getTaxRegistrations());

        $taxRegistration = $buyerAgentParty->getTaxRegistrations()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('893489787987', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());

        $this->assertCount(1, $buyerAgentParty->getAddresses());

        $address = $buyerAgentParty->getAddresses()[0];

        $this->assertInstanceOf(InvoiceSuiteAddressDTO::class, $address);
        $this->assertSame('Line 1', $address->getAddressLine1());
        $this->assertSame('Line 2', $address->getAddressLine2());
        $this->assertSame('Line 3', $address->getAddressLine3());
        $this->assertSame('06108', $address->getPostcode());
        $this->assertSame('City', $address->getCity());
        $this->assertSame('DE', $address->getCountry());
        $this->assertSame('Bavaria', $address->getSubDivision());

        $this->assertCount(1, $buyerAgentParty->getLegalOrganisations());

        $legalOrganisation = $buyerAgentParty->getLegalOrganisations()[0];

        $this->assertInstanceOf(InvoiceSuiteOrganisationDTO::class, $legalOrganisation);
        $this->assertSame('19283746555', $legalOrganisation->getId());
        $this->assertSame('8884', $legalOrganisation->getIdType());
        $this->assertSame('Buyer Agent AG', $legalOrganisation->getName());

        $this->assertCount(1, $buyerAgentParty->getContacts());

        $contact = $buyerAgentParty->getContacts()[0];

        $this->assertInstanceOf(InvoiceSuiteContactDTO::class, $contact);
        $this->assertSame('Horst Meier', $contact->getPersonName());
        $this->assertSame('Buchhaltung', $contact->getDepartmentName());
        $this->assertSame('0815-4711-0', $contact->getPhoneNumber());
        $this->assertSame('0815-4712-0', $contact->getFaxNumber());
        $this->assertSame('horst.meier@buyeragent.de', $contact->getEmailAddress());

        $this->assertCount(1, $buyerAgentParty->getCommunications());

        $communication = $buyerAgentParty->getCommunications()[0];

        $this->assertInstanceOf(InvoiceSuiteCommunicationDTO::class, $communication);
        $this->assertSame('info@buyeragent.de', $communication->getId());
        $this->assertSame('EM', $communication->getIdType());

        // Product end user party

        $productEndUserParty = $documentDTO->getProductEndUserParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $productEndUserParty);
        $this->assertSame(['Product End User GmbH'], $productEndUserParty->getNames());
        $this->assertSame([], $productEndUserParty->getDescriptions());
        $this->assertSame(['MOP'], $productEndUserParty->getRoleCodes());

        $this->assertCount(1, $productEndUserParty->getIds());

        $id = $productEndUserParty->getIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $id);
        $this->assertSame('0815-9999-PEU', $id->getId());
        $this->assertNull($id->getIdType());

        $this->assertCount(2, $productEndUserParty->getGlobalIds());

        $globalId = $productEndUserParty->getGlobalIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('11111-PEU', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $globalId = $productEndUserParty->getGlobalIds()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('22222-PEU', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $this->assertCount(1, $productEndUserParty->getTaxRegistrations());

        $taxRegistration = $productEndUserParty->getTaxRegistrations()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('893489787987', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());

        $this->assertCount(1, $productEndUserParty->getAddresses());

        $address = $productEndUserParty->getAddresses()[0];

        $this->assertInstanceOf(InvoiceSuiteAddressDTO::class, $address);
        $this->assertSame('Line 1', $address->getAddressLine1());
        $this->assertSame('Line 2', $address->getAddressLine2());
        $this->assertSame('Line 3', $address->getAddressLine3());
        $this->assertSame('06108', $address->getPostcode());
        $this->assertSame('City', $address->getCity());
        $this->assertSame('DE', $address->getCountry());
        $this->assertSame('Bavaria', $address->getSubDivision());

        $this->assertCount(1, $productEndUserParty->getLegalOrganisations());

        $legalOrganisation = $productEndUserParty->getLegalOrganisations()[0];

        $this->assertInstanceOf(InvoiceSuiteOrganisationDTO::class, $legalOrganisation);
        $this->assertSame('3874837489237', $legalOrganisation->getId());
        $this->assertSame('8884', $legalOrganisation->getIdType());
        $this->assertSame('Product End User AG', $legalOrganisation->getName());

        $this->assertCount(1, $productEndUserParty->getContacts());

        $contact = $productEndUserParty->getContacts()[0];

        $this->assertInstanceOf(InvoiceSuiteContactDTO::class, $contact);
        $this->assertSame('Horst Schulze', $contact->getPersonName());
        $this->assertSame('Sales', $contact->getDepartmentName());
        $this->assertSame('0816-471111', $contact->getPhoneNumber());
        $this->assertSame('0816-471222', $contact->getFaxNumber());
        $this->assertSame('horst.schulze@productenduser.de', $contact->getEmailAddress());

        $this->assertCount(1, $productEndUserParty->getCommunications());

        $communication = $productEndUserParty->getCommunications()[0];

        $this->assertInstanceOf(InvoiceSuiteCommunicationDTO::class, $communication);
        $this->assertSame('info@productenduser.de', $communication->getId());
        $this->assertSame('EM', $communication->getIdType());

        // Ship to party

        $shipToParty = $documentDTO->getShipToParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $shipToParty);
        $this->assertSame(['Ship To GmbH'], $shipToParty->getNames());
        $this->assertSame([], $shipToParty->getDescriptions());
        $this->assertSame(['AB'], $shipToParty->getRoleCodes());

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

        $this->assertCount(1, $shipToParty->getTaxRegistrations());

        $taxRegistration = $shipToParty->getTaxRegistrations()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('7368366239786-SH', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());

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

        $this->assertCount(1, $shipToParty->getLegalOrganisations());

        $legalOrganisation = $shipToParty->getLegalOrganisations()[0];

        $this->assertInstanceOf(InvoiceSuiteOrganisationDTO::class, $legalOrganisation);
        $this->assertSame('3874837489237', $legalOrganisation->getId());
        $this->assertSame('8884', $legalOrganisation->getIdType());
        $this->assertSame('Ship To AG', $legalOrganisation->getName());

        $this->assertCount(1, $shipToParty->getContacts());

        $contact = $shipToParty->getContacts()[0];

        $this->assertInstanceOf(InvoiceSuiteContactDTO::class, $contact);
        $this->assertSame('Horst Meier', $contact->getPersonName());
        $this->assertSame('Buchhaltung', $contact->getDepartmentName());
        $this->assertSame('0815-4711', $contact->getPhoneNumber());
        $this->assertSame('0815-4712', $contact->getFaxNumber());
        $this->assertSame('horst.meier@shipto.de', $contact->getEmailAddress());

        $this->assertCount(1, $shipToParty->getCommunications());

        $communication = $shipToParty->getCommunications()[0];

        $this->assertInstanceOf(InvoiceSuiteCommunicationDTO::class, $communication);
        $this->assertSame('info@shipto.de', $communication->getId());
        $this->assertSame('EM', $communication->getIdType());

        // Ultimate ship to party

        $ultimateShipToParty = $documentDTO->getUltimateShipToParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $ultimateShipToParty);
        $this->assertSame(['Ultimate Ship To GmbH'], $ultimateShipToParty->getNames());
        $this->assertSame([], $ultimateShipToParty->getDescriptions());
        $this->assertSame(['DS'], $ultimateShipToParty->getRoleCodes());

        $this->assertCount(1, $ultimateShipToParty->getIds());

        $id = $ultimateShipToParty->getIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $id);
        $this->assertSame('0815-4711', $id->getId());
        $this->assertNull($id->getIdType());

        $this->assertCount(2, $ultimateShipToParty->getGlobalIds());

        $globalId = $ultimateShipToParty->getGlobalIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('11111', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $globalId = $ultimateShipToParty->getGlobalIds()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('22222', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $this->assertCount(1, $ultimateShipToParty->getTaxRegistrations());

        $taxRegistration = $ultimateShipToParty->getTaxRegistrations()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('893489787987', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());

        $this->assertCount(1, $ultimateShipToParty->getAddresses());

        $address = $ultimateShipToParty->getAddresses()[0];

        $this->assertInstanceOf(InvoiceSuiteAddressDTO::class, $address);
        $this->assertSame('Line 1', $address->getAddressLine1());
        $this->assertSame('Line 2', $address->getAddressLine2());
        $this->assertSame('Line 3', $address->getAddressLine3());
        $this->assertSame('06108', $address->getPostcode());
        $this->assertSame('City', $address->getCity());
        $this->assertSame('DE', $address->getCountry());
        $this->assertSame('Bavaria', $address->getSubDivision());

        $this->assertCount(1, $ultimateShipToParty->getLegalOrganisations());

        $legalOrganisation = $ultimateShipToParty->getLegalOrganisations()[0];

        $this->assertInstanceOf(InvoiceSuiteOrganisationDTO::class, $legalOrganisation);
        $this->assertSame('3874837489237', $legalOrganisation->getId());
        $this->assertSame('8884', $legalOrganisation->getIdType());
        $this->assertSame('Ultimate Ship To AG', $legalOrganisation->getName());

        $this->assertCount(1, $ultimateShipToParty->getContacts());

        $contact = $ultimateShipToParty->getContacts()[0];

        $this->assertInstanceOf(InvoiceSuiteContactDTO::class, $contact);
        $this->assertSame('Karl-Heinz Meier', $contact->getPersonName());
        $this->assertSame('Office', $contact->getDepartmentName());
        $this->assertSame('0815-7777-0', $contact->getPhoneNumber());
        $this->assertSame('0815-7777-1', $contact->getFaxNumber());
        $this->assertSame('horst.meier@ultimateshipto.de', $contact->getEmailAddress());

        $this->assertCount(1, $ultimateShipToParty->getCommunications());

        $communication = $ultimateShipToParty->getCommunications()[0];

        $this->assertInstanceOf(InvoiceSuiteCommunicationDTO::class, $communication);
        $this->assertSame('info@ultimateshipto.de', $communication->getId());
        $this->assertSame('EM', $communication->getIdType());

        // Ship from party

        $shipFromParty = $documentDTO->getShipFromParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $shipFromParty);
        $this->assertSame(['Ship From GmbH'], $shipFromParty->getNames());
        $this->assertSame([], $shipFromParty->getDescriptions());
        $this->assertSame(['DL'], $shipFromParty->getRoleCodes());

        $this->assertCount(1, $shipFromParty->getIds());

        $id = $shipFromParty->getIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $id);
        $this->assertSame('0815-4711-SF', $id->getId());
        $this->assertNull($id->getIdType());

        $this->assertCount(2, $shipFromParty->getGlobalIds());

        $globalId = $shipFromParty->getGlobalIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('11111-SF', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $globalId = $shipFromParty->getGlobalIds()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('22222-SF', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $this->assertCount(1, $shipFromParty->getTaxRegistrations());

        $taxRegistration = $shipFromParty->getTaxRegistrations()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('1234567890-SF', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());

        $this->assertCount(1, $shipFromParty->getAddresses());

        $address = $shipFromParty->getAddresses()[0];

        $this->assertInstanceOf(InvoiceSuiteAddressDTO::class, $address);
        $this->assertSame('Line 1', $address->getAddressLine1());
        $this->assertSame('Line 2', $address->getAddressLine2());
        $this->assertSame('Line 3', $address->getAddressLine3());
        $this->assertSame('06108', $address->getPostcode());
        $this->assertSame('City', $address->getCity());
        $this->assertSame('DE', $address->getCountry());
        $this->assertSame('Thüringen', $address->getSubDivision());

        $this->assertCount(1, $shipFromParty->getLegalOrganisations());

        $legalOrganisation = $shipFromParty->getLegalOrganisations()[0];

        $this->assertInstanceOf(InvoiceSuiteOrganisationDTO::class, $legalOrganisation);
        $this->assertSame('3874837489237', $legalOrganisation->getId());
        $this->assertSame('8884', $legalOrganisation->getIdType());
        $this->assertSame('Ship From AG', $legalOrganisation->getName());

        $this->assertCount(1, $shipFromParty->getContacts());

        $contact = $shipFromParty->getContacts()[0];

        $this->assertInstanceOf(InvoiceSuiteContactDTO::class, $contact);
        $this->assertSame('Horst Meier', $contact->getPersonName());
        $this->assertSame('Buchhaltung', $contact->getDepartmentName());
        $this->assertSame('0815-4711', $contact->getPhoneNumber());
        $this->assertSame('0815-4712', $contact->getFaxNumber());
        $this->assertSame('horst.meier@shipfrom.de', $contact->getEmailAddress());

        $this->assertCount(1, $shipFromParty->getCommunications());

        $communication = $shipFromParty->getCommunications()[0];

        $this->assertInstanceOf(InvoiceSuiteCommunicationDTO::class, $communication);
        $this->assertSame('info@shipfrom.de', $communication->getId());
        $this->assertSame('EM', $communication->getIdType());

        // Invoicer party

        $invoicerParty = $documentDTO->getInvoicerParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $invoicerParty);
        $this->assertSame(['Invoicer GmbH'], $invoicerParty->getNames());
        $this->assertSame([], $invoicerParty->getDescriptions());
        $this->assertSame(['MOP'], $invoicerParty->getRoleCodes());

        $this->assertCount(1, $invoicerParty->getIds());

        $id = $invoicerParty->getIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $id);
        $this->assertSame('0815-4711-INVR', $id->getId());
        $this->assertNull($id->getIdType());

        $this->assertCount(2, $invoicerParty->getGlobalIds());

        $globalId = $invoicerParty->getGlobalIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('11111-INVR', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $globalId = $invoicerParty->getGlobalIds()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('22222-INVR', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $this->assertCount(1, $invoicerParty->getTaxRegistrations());

        $taxRegistration = $invoicerParty->getTaxRegistrations()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('9080706050403020-INVR', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());

        $this->assertCount(1, $invoicerParty->getAddresses());

        $address = $invoicerParty->getAddresses()[0];

        $this->assertInstanceOf(InvoiceSuiteAddressDTO::class, $address);
        $this->assertSame('Line 1', $address->getAddressLine1());
        $this->assertSame('Line 2', $address->getAddressLine2());
        $this->assertSame('Line 3', $address->getAddressLine3());
        $this->assertSame('06108', $address->getPostcode());
        $this->assertSame('City', $address->getCity());
        $this->assertSame('DE', $address->getCountry());
        $this->assertSame('Bavaria', $address->getSubDivision());

        $this->assertCount(1, $invoicerParty->getLegalOrganisations());

        $legalOrganisation = $invoicerParty->getLegalOrganisations()[0];

        $this->assertInstanceOf(InvoiceSuiteOrganisationDTO::class, $legalOrganisation);
        $this->assertSame('3874837489237', $legalOrganisation->getId());
        $this->assertSame('8884', $legalOrganisation->getIdType());
        $this->assertSame('Invoicer AG', $legalOrganisation->getName());

        $this->assertCount(1, $invoicerParty->getContacts());

        $contact = $invoicerParty->getContacts()[0];

        $this->assertInstanceOf(InvoiceSuiteContactDTO::class, $contact);
        $this->assertSame('Horst Meier', $contact->getPersonName());
        $this->assertSame('Buchhaltung', $contact->getDepartmentName());
        $this->assertSame('0815-4711', $contact->getPhoneNumber());
        $this->assertSame('0815-4712', $contact->getFaxNumber());
        $this->assertSame('horst.meier@invoicer.de', $contact->getEmailAddress());

        $this->assertCount(1, $invoicerParty->getCommunications());

        $communication = $invoicerParty->getCommunications()[0];

        $this->assertInstanceOf(InvoiceSuiteCommunicationDTO::class, $communication);
        $this->assertSame('info@invoicer.de', $communication->getId());
        $this->assertSame('EM', $communication->getIdType());

        // Invoicee party

        $invoiceeParty = $documentDTO->getInvoiceeParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $invoiceeParty);
        $this->assertSame(['Invoicee GmbH'], $invoiceeParty->getNames());
        $this->assertSame([], $invoiceeParty->getDescriptions());
        $this->assertSame(['AB'], $invoiceeParty->getRoleCodes());

        $this->assertCount(1, $invoiceeParty->getIds());

        $id = $invoiceeParty->getIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $id);
        $this->assertSame('0815-4711', $id->getId());
        $this->assertNull($id->getIdType());

        $this->assertCount(2, $invoiceeParty->getGlobalIds());

        $globalId = $invoiceeParty->getGlobalIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('11111', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $globalId = $invoiceeParty->getGlobalIds()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('22222', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $this->assertCount(1, $invoiceeParty->getTaxRegistrations());

        $taxRegistration = $invoiceeParty->getTaxRegistrations()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('893489787987', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());

        $this->assertCount(1, $invoiceeParty->getAddresses());

        $address = $invoiceeParty->getAddresses()[0];

        $this->assertInstanceOf(InvoiceSuiteAddressDTO::class, $address);
        $this->assertSame('Line 1', $address->getAddressLine1());
        $this->assertSame('Line 2', $address->getAddressLine2());
        $this->assertSame('Line 3', $address->getAddressLine3());
        $this->assertSame('06108', $address->getPostcode());
        $this->assertSame('City', $address->getCity());
        $this->assertSame('DE', $address->getCountry());
        $this->assertSame('Bavaria', $address->getSubDivision());

        $this->assertCount(1, $invoiceeParty->getLegalOrganisations());

        $legalOrganisation = $invoiceeParty->getLegalOrganisations()[0];

        $this->assertInstanceOf(InvoiceSuiteOrganisationDTO::class, $legalOrganisation);
        $this->assertSame('3874837489237', $legalOrganisation->getId());
        $this->assertSame('8884', $legalOrganisation->getIdType());
        $this->assertSame('Invoicee AG', $legalOrganisation->getName());

        $this->assertCount(1, $invoiceeParty->getContacts());

        $contact = $invoiceeParty->getContacts()[0];

        $this->assertInstanceOf(InvoiceSuiteContactDTO::class, $contact);
        $this->assertSame('Horst Meier', $contact->getPersonName());
        $this->assertSame('Buchhaltung', $contact->getDepartmentName());
        $this->assertSame('0815-4711', $contact->getPhoneNumber());
        $this->assertSame('0815-4712', $contact->getFaxNumber());
        $this->assertSame('horst.meier@invoicee.de', $contact->getEmailAddress());

        $this->assertCount(1, $invoiceeParty->getCommunications());

        $communication = $invoiceeParty->getCommunications()[0];

        $this->assertInstanceOf(InvoiceSuiteCommunicationDTO::class, $communication);
        $this->assertSame('info@invoicee.de', $communication->getId());
        $this->assertSame('EM', $communication->getIdType());

        // Payee party

        $payeeParty = $documentDTO->getPayeeParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $payeeParty);
        $this->assertSame(['Payee GmbH'], $payeeParty->getNames());
        $this->assertSame([], $payeeParty->getDescriptions());
        $this->assertSame(['DS'], $payeeParty->getRoleCodes());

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

        $this->assertCount(1, $payeeParty->getTaxRegistrations());

        $taxRegistration = $payeeParty->getTaxRegistrations()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('893489787987', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());

        $this->assertCount(1, $payeeParty->getAddresses());

        $address = $payeeParty->getAddresses()[0];

        $this->assertInstanceOf(InvoiceSuiteAddressDTO::class, $address);
        $this->assertSame('Line 1', $address->getAddressLine1());
        $this->assertSame('Line 2', $address->getAddressLine2());
        $this->assertSame('Line 3', $address->getAddressLine3());
        $this->assertSame('06108', $address->getPostcode());
        $this->assertSame('City', $address->getCity());
        $this->assertSame('DE', $address->getCountry());
        $this->assertSame('Bavaria', $address->getSubDivision());

        $this->assertCount(1, $payeeParty->getLegalOrganisations());

        $legalOrganisation = $payeeParty->getLegalOrganisations()[0];

        $this->assertInstanceOf(InvoiceSuiteOrganisationDTO::class, $legalOrganisation);
        $this->assertSame('3874837489237', $legalOrganisation->getId());
        $this->assertSame('8884', $legalOrganisation->getIdType());
        $this->assertSame('Payee AG', $legalOrganisation->getName());

        $this->assertCount(1, $payeeParty->getContacts());

        $contact = $payeeParty->getContacts()[0];

        $this->assertInstanceOf(InvoiceSuiteContactDTO::class, $contact);
        $this->assertSame('Horst Mayer', $contact->getPersonName());
        $this->assertSame('Buchhaltung', $contact->getDepartmentName());
        $this->assertSame('0711-4711', $contact->getPhoneNumber());
        $this->assertSame('0711-4712', $contact->getFaxNumber());
        $this->assertSame('horst.mayer@payee.de', $contact->getEmailAddress());

        $this->assertCount(1, $payeeParty->getCommunications());

        $communication = $payeeParty->getCommunications()[0];

        $this->assertInstanceOf(InvoiceSuiteCommunicationDTO::class, $communication);
        $this->assertSame('info@payee.de', $communication->getId());
        $this->assertSame('EM', $communication->getIdType());

        // Payer party

        $payerParty = $documentDTO->getPayerParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $payerParty);
        $this->assertSame(['Payer GmbH'], $payerParty->getNames());
        $this->assertSame([], $payerParty->getDescriptions());
        $this->assertSame(['DL'], $payerParty->getRoleCodes());

        $this->assertCount(1, $payerParty->getIds());

        $id = $payerParty->getIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $id);
        $this->assertSame('PAYER-0815-4711', $id->getId());
        $this->assertNull($id->getIdType());

        $this->assertCount(2, $payerParty->getGlobalIds());

        $globalId = $payerParty->getGlobalIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('4000001123452', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $globalId = $payerParty->getGlobalIds()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('4000001123469', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $this->assertCount(1, $payerParty->getTaxRegistrations());

        $taxRegistration = $payerParty->getTaxRegistrations()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('DE987654321', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());

        $this->assertCount(1, $payerParty->getAddresses());

        $address = $payerParty->getAddresses()[0];

        $this->assertInstanceOf(InvoiceSuiteAddressDTO::class, $address);
        $this->assertSame('Payerstrasse 10', $address->getAddressLine1());
        $this->assertSame('Payment Floor', $address->getAddressLine2());
        $this->assertSame('Building P', $address->getAddressLine3());
        $this->assertSame('10117', $address->getPostcode());
        $this->assertSame('Berlin', $address->getCity());
        $this->assertSame('DE', $address->getCountry());
        $this->assertSame('Berlin', $address->getSubDivision());

        $this->assertCount(1, $payerParty->getLegalOrganisations());

        $legalOrganisation = $payerParty->getLegalOrganisations()[0];

        $this->assertInstanceOf(InvoiceSuiteOrganisationDTO::class, $legalOrganisation);
        $this->assertSame('123456789', $legalOrganisation->getId());
        $this->assertSame('0060', $legalOrganisation->getIdType());
        $this->assertSame('Payer AG', $legalOrganisation->getName());

        $this->assertCount(1, $payerParty->getContacts());

        $contact = $payerParty->getContacts()[0];

        $this->assertInstanceOf(InvoiceSuiteContactDTO::class, $contact);
        $this->assertSame('Paula Payer', $contact->getPersonName());
        $this->assertSame('Payment Management', $contact->getDepartmentName());
        $this->assertSame('+49-30-2000001', $contact->getPhoneNumber());
        $this->assertSame('+49-30-2000002', $contact->getFaxNumber());
        $this->assertSame('paula.payer@payer.example', $contact->getEmailAddress());

        $this->assertCount(1, $payerParty->getCommunications());

        $communication = $payerParty->getCommunications()[0];

        $this->assertInstanceOf(InvoiceSuiteCommunicationDTO::class, $communication);
        $this->assertSame('info@payer.example', $communication->getId());
        $this->assertSame('EM', $communication->getIdType());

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
        $this->assertSame('mandate2', $paymentMean->getMandate());
        $this->assertSame('buyeraccountname', $paymentMean->getBuyerAccountName());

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
        $this->assertSame('mandate2', $paymentMean->getMandate());
        $this->assertSame('buyeraccountname2', $paymentMean->getBuyerAccountName());

        // Payment terms

        $this->assertCount(3, $documentDTO->getPaymentTerms());

        $paymentTerm = $documentDTO->getPaymentTerms()[0];

        $this->assertInstanceOf(InvoiceSuitePaymentTermDTO::class, $paymentTerm);
        $this->assertSame('Direct Debit', $paymentTerm->getDescription());
        $this->assertNull($paymentTerm->getDueDate());
        $this->assertSame([], $paymentTerm->getDiscountTerms());
        $this->assertSame([], $paymentTerm->getPenaltyTerms());
        $this->assertSame('mandate2', $paymentTerm->getMandate());

        $paymentTerm = $documentDTO->getPaymentTerms()[1];

        $this->assertInstanceOf(InvoiceSuitePaymentTermDTO::class, $paymentTerm);
        $this->assertSame('Payment Term Description 1', $paymentTerm->getDescription());
        $this->assertInstanceOf(DateTimeInterface::class, $paymentTerm->getDueDate());
        $this->assertSame('19700131', $paymentTerm->getDueDate()->format('Ymd'));

        $this->assertCount(1, $paymentTerm->getDiscountTerms());

        $discountTerm = $paymentTerm->getDiscountTerms()[0];

        $this->assertInstanceOf(InvoiceSuitePaymentTermDiscountDTO::class, $discountTerm);
        $this->assertEqualsWithDelta(200.0, $discountTerm->getBaseAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(10.0, $discountTerm->getDiscountAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(2.0, $discountTerm->getDiscountPercent(), PHP_FLOAT_EPSILON);
        $this->assertInstanceOf(DateTimeInterface::class, $discountTerm->getBaseDate());
        $this->assertSame('19700224', $discountTerm->getBaseDate()->format('Ymd'));

        $period = $discountTerm->getPeriod();

        $this->assertInstanceOf(InvoiceSuitePeriodDTO::class, $period);
        $this->assertEqualsWithDelta(1.0, $period->getPeriod(), PHP_FLOAT_EPSILON);
        $this->assertSame('DAY', $period->getPeriodUnit());

        $this->assertCount(1, $paymentTerm->getPenaltyTerms());

        $penaltyTerm = $paymentTerm->getPenaltyTerms()[0];

        $this->assertInstanceOf(InvoiceSuitePaymentTermPenaltyDTO::class, $penaltyTerm);
        $this->assertEqualsWithDelta(200.0, $penaltyTerm->getBaseAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(10.0, $penaltyTerm->getPenaltyAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(2.0, $penaltyTerm->getPenaltyPercent(), PHP_FLOAT_EPSILON);
        $this->assertInstanceOf(DateTimeInterface::class, $penaltyTerm->getBaseDate());
        $this->assertSame('19700224', $penaltyTerm->getBaseDate()->format('Ymd'));

        $period = $penaltyTerm->getPeriod();

        $this->assertInstanceOf(InvoiceSuitePeriodDTO::class, $period);
        $this->assertEqualsWithDelta(1.0, $period->getPeriod(), PHP_FLOAT_EPSILON);
        $this->assertSame('DAY', $period->getPeriodUnit());
        $this->assertNull($paymentTerm->getMandate());

        $paymentTerm = $documentDTO->getPaymentTerms()[2];

        $this->assertInstanceOf(InvoiceSuitePaymentTermDTO::class, $paymentTerm);
        $this->assertSame('Payment Term Description 2', $paymentTerm->getDescription());
        $this->assertInstanceOf(DateTimeInterface::class, $paymentTerm->getDueDate());
        $this->assertSame('19700331', $paymentTerm->getDueDate()->format('Ymd'));
        $this->assertSame([], $paymentTerm->getDiscountTerms());
        $this->assertSame([], $paymentTerm->getPenaltyTerms());
        $this->assertNull($paymentTerm->getMandate());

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
        $this->assertSame('1', $position->getParentLineId());
        $this->assertSame('LINESTATUS', $position->getLineStatus());
        $this->assertSame('LINESTATUSREASON', $position->getLineStatusReason());

        $this->assertCount(2, $position->getNote());

        $note = $position->getNote()[0];

        $this->assertInstanceOf(InvoiceSuiteNoteDTO::class, $note);
        $this->assertSame('CONTENT-1', $note->getContent());
        $this->assertSame('CONTENTCODE-1', $note->getContentCode());
        $this->assertSame('SUBJECTCODE-1', $note->getSubjectCode());

        $note = $position->getNote()[1];

        $this->assertInstanceOf(InvoiceSuiteNoteDTO::class, $note);
        $this->assertSame('CONTENT-2', $note->getContent());
        $this->assertSame('CONTENTCODE-2', $note->getContentCode());
        $this->assertSame('SUBJECTCODE-2', $note->getSubjectCode());

        $product = $position->getProduct();

        $this->assertInstanceOf(InvoiceSuiteProductDTO::class, $product);
        $this->assertSame('PRODUCTID-1', $product->getId());
        $this->assertSame('PRODUCTNAME-1', $product->getName());
        $this->assertSame('PRODUCTDESC-1', $product->getDescription());
        $this->assertSame('PRODUCTSELLERID-1', $product->getSellerId());
        $this->assertSame('PRODUCTBUYER-1', $product->getBuyerId());

        $globalId = $product->getGlobalId();

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('PRODUCTGLOBALID-1', $globalId->getId());
        $this->assertSame('PRODUCTGLOBALIDTYPE-1', $globalId->getIdType());
        $this->assertSame('PRODUCTIND-1', $product->getIndustryId());
        $this->assertSame('PRODUCTMODELID-1', $product->getModelId());
        $this->assertSame('PRODUCTBATCH-1', $product->getBatchId());
        $this->assertSame('PRODUCTBRAND-1', $product->getBrandName());
        $this->assertSame('PRODUCTMODEL-1', $product->getModelName());
        $this->assertSame('PRODUCTCOUNTRY-1', $product->getOriginTradeCountry());

        $this->assertCount(2, $product->getCharacteristics());

        $characteristic = $product->getCharacteristics()[0];

        $this->assertInstanceOf(InvoiceSuiteProductCharacteristicDTO::class, $characteristic);
        $this->assertSame('PRODUCTCHARACTERISTICDESC-1', $characteristic->getDescription());
        $this->assertSame('PRODUCTCHARACTERISTICVALUE-1', $characteristic->getValue());
        $this->assertSame('PRODUCTCHARACTERISTICTYPE-1', $characteristic->getType());

        $valueMeasure = $characteristic->getValueMeasure();

        $this->assertInstanceOf(InvoiceSuiteMeasureDTO::class, $valueMeasure);
        $this->assertEqualsWithDelta(1.0, $valueMeasure->getValue(), PHP_FLOAT_EPSILON);
        $this->assertSame('C62', $valueMeasure->getUnit());

        $characteristic = $product->getCharacteristics()[1];

        $this->assertInstanceOf(InvoiceSuiteProductCharacteristicDTO::class, $characteristic);
        $this->assertSame('PRODUCTCHARACTERISTICDESC-2', $characteristic->getDescription());
        $this->assertSame('PRODUCTCHARACTERISTICVALUE-2', $characteristic->getValue());
        $this->assertSame('PRODUCTCHARACTERISTICTYPE-2', $characteristic->getType());

        $valueMeasure = $characteristic->getValueMeasure();

        $this->assertInstanceOf(InvoiceSuiteMeasureDTO::class, $valueMeasure);
        $this->assertEqualsWithDelta(2.0, $valueMeasure->getValue(), PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $valueMeasure->getUnit());

        $this->assertCount(2, $product->getClassifications());

        $classification = $product->getClassifications()[0];

        $this->assertInstanceOf(InvoiceSuiteProductClassificationDTO::class, $classification);
        $this->assertSame('PRODUCTCLASSCODE-1', $classification->getCode());
        $this->assertSame('PRODUCTCLASSNAME-1', $classification->getName());
        $this->assertSame('PRODUCTLISTID-1', $classification->getListId());
        $this->assertSame('PRODUCTLISTVERSIONID-1', $classification->getListVersionId());

        $classification = $product->getClassifications()[1];

        $this->assertInstanceOf(InvoiceSuiteProductClassificationDTO::class, $classification);
        $this->assertSame('PRODUCTCLASSCODE-2', $classification->getCode());
        $this->assertSame('PRODUCTCLASSNAME-2', $classification->getName());
        $this->assertSame('PRODUCTLISTID-2', $classification->getListId());
        $this->assertNull($classification->getListVersionId());

        $this->assertCount(2, $product->getReferenceProducts());

        $referenceProduct = $product->getReferenceProducts()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceProductDTO::class, $referenceProduct);
        $this->assertSame('PRODUCTREFID-1', $referenceProduct->getId());
        $this->assertSame('PRODUCTREFNAME-1', $referenceProduct->getName());
        $this->assertSame('PRODUCTREFDESC-1', $referenceProduct->getDescription());
        $this->assertSame('PRODUCTREFSELLERID-1', $referenceProduct->getSellerId());
        $this->assertSame('PRODUCTREFBUYERID-1', $referenceProduct->getBuyerId());

        $globalId = $referenceProduct->getGlobalId();

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('PRODUCTREFGLOBALID-1', $globalId->getId());
        $this->assertSame('PRODUCTREFGLOBALIDTYPE-1', $globalId->getIdType());
        $this->assertSame('PRODUCTREFINDID-1', $referenceProduct->getIndustryId());

        $unitQuantity = $referenceProduct->getUnitQuantity();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $unitQuantity);
        $this->assertEqualsWithDelta(1.0, $unitQuantity->getQuantity(), PHP_FLOAT_EPSILON);
        $this->assertSame('C62', $unitQuantity->getQuantityUnit());

        $referenceProduct = $product->getReferenceProducts()[1];

        $this->assertInstanceOf(InvoiceSuiteReferenceProductDTO::class, $referenceProduct);
        $this->assertSame('PRODUCTREFID-2', $referenceProduct->getId());
        $this->assertSame('PRODUCTREFNAME-2', $referenceProduct->getName());
        $this->assertSame('PRODUCTREFDESC-2', $referenceProduct->getDescription());
        $this->assertSame('PRODUCTREFSELLERID-2', $referenceProduct->getSellerId());
        $this->assertSame('PRODUCTREFBUYERID-2', $referenceProduct->getBuyerId());

        $globalId = $referenceProduct->getGlobalId();

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('PRODUCTREFGLOBALID-2', $globalId->getId());
        $this->assertSame('PRODUCTREFGLOBALIDTYPE-2', $globalId->getIdType());
        $this->assertSame('PRODUCTREFINDID-2', $referenceProduct->getIndustryId());

        $unitQuantity = $referenceProduct->getUnitQuantity();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $unitQuantity);
        $this->assertEqualsWithDelta(2.0, $unitQuantity->getQuantity(), PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $unitQuantity->getQuantityUnit());

        $this->assertCount(1, $position->getSellerOrderReferences());

        $sellerOrderReference = $position->getSellerOrderReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentLineDTO::class, $sellerOrderReference);
        $this->assertSame('SO-1', $sellerOrderReference->getReferenceNumber());
        $this->assertSame('1', $sellerOrderReference->getReferenceLineNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $sellerOrderReference->getReferenceDate());
        $this->assertSame('19700101', $sellerOrderReference->getReferenceDate()->format('Ymd'));

        $this->assertCount(1, $position->getBuyerOrderReferences());

        $buyerOrderReference = $position->getBuyerOrderReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentLineDTO::class, $buyerOrderReference);
        $this->assertSame('BO-1', $buyerOrderReference->getReferenceNumber());
        $this->assertSame('10', $buyerOrderReference->getReferenceLineNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $buyerOrderReference->getReferenceDate());
        $this->assertSame('19700102', $buyerOrderReference->getReferenceDate()->format('Ymd'));

        $this->assertCount(1, $position->getQuotationReferences());

        $quotationReference = $position->getQuotationReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentLineDTO::class, $quotationReference);
        $this->assertSame('QU-1', $quotationReference->getReferenceNumber());
        $this->assertSame('100', $quotationReference->getReferenceLineNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $quotationReference->getReferenceDate());
        $this->assertSame('19700103', $quotationReference->getReferenceDate()->format('Ymd'));

        $this->assertCount(1, $position->getContractReferences());

        $contractReference = $position->getContractReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentLineDTO::class, $contractReference);
        $this->assertSame('CON-1', $contractReference->getReferenceNumber());
        $this->assertSame('100', $contractReference->getReferenceLineNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $contractReference->getReferenceDate());
        $this->assertSame('19700104', $contractReference->getReferenceDate()->format('Ymd'));

        $this->assertCount(2, $position->getAdditionalReferences());

        $additionalReference = $position->getAdditionalReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentLineExtDTO::class, $additionalReference);
        $this->assertSame('ADD-1', $additionalReference->getReferenceNumber());
        $this->assertSame('100', $additionalReference->getReferenceLineNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $additionalReference->getReferenceDate());
        $this->assertSame('19700101', $additionalReference->getReferenceDate()->format('Ymd'));
        $this->assertSame('TYPECODE-1', $additionalReference->getTypeCode());
        $this->assertSame('REFTYPECODE-1', $additionalReference->getReferenceTypeCode());
        $this->assertSame('DESC-1', $additionalReference->getDescription());
        $this->assertNull($additionalReference->getAttachment());

        $additionalReference = $position->getAdditionalReferences()[1];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentLineExtDTO::class, $additionalReference);
        $this->assertSame('ADD-1', $additionalReference->getReferenceNumber());
        $this->assertSame('200', $additionalReference->getReferenceLineNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $additionalReference->getReferenceDate());
        $this->assertSame('19700102', $additionalReference->getReferenceDate()->format('Ymd'));
        $this->assertSame('TYPECODE-2', $additionalReference->getTypeCode());
        $this->assertSame('REFTYPECODE-2', $additionalReference->getReferenceTypeCode());
        $this->assertSame('DESC-2', $additionalReference->getDescription());
        $this->assertNull($additionalReference->getAttachment());

        $this->assertCount(2, $position->getUltimateCustomerOrderReferences());

        $ultimateCustomerOrderReference = $position->getUltimateCustomerOrderReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentLineDTO::class, $ultimateCustomerOrderReference);
        $this->assertSame('UCOR-1', $ultimateCustomerOrderReference->getReferenceNumber());
        $this->assertSame('10', $ultimateCustomerOrderReference->getReferenceLineNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $ultimateCustomerOrderReference->getReferenceDate());
        $this->assertSame('19700110', $ultimateCustomerOrderReference->getReferenceDate()->format('Ymd'));

        $ultimateCustomerOrderReference = $position->getUltimateCustomerOrderReferences()[1];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentLineDTO::class, $ultimateCustomerOrderReference);
        $this->assertSame('UCOR-1', $ultimateCustomerOrderReference->getReferenceNumber());
        $this->assertSame('20', $ultimateCustomerOrderReference->getReferenceLineNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $ultimateCustomerOrderReference->getReferenceDate());
        $this->assertSame('19700111', $ultimateCustomerOrderReference->getReferenceDate()->format('Ymd'));

        $this->assertCount(1, $position->getDespatchAdviceReferences());

        $despatchAdviceReference = $position->getDespatchAdviceReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentLineDTO::class, $despatchAdviceReference);
        $this->assertSame('DESPADV-1', $despatchAdviceReference->getReferenceNumber());
        $this->assertSame('100', $despatchAdviceReference->getReferenceLineNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $despatchAdviceReference->getReferenceDate());
        $this->assertSame('19700101', $despatchAdviceReference->getReferenceDate()->format('Ymd'));

        $this->assertCount(1, $position->getReceivingAdviceReferences());

        $receivingAdviceReference = $position->getReceivingAdviceReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentLineDTO::class, $receivingAdviceReference);
        $this->assertSame('RECADV-1', $receivingAdviceReference->getReferenceNumber());
        $this->assertSame('10', $receivingAdviceReference->getReferenceLineNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $receivingAdviceReference->getReferenceDate());
        $this->assertSame('19700101', $receivingAdviceReference->getReferenceDate()->format('Ymd'));

        $this->assertCount(1, $position->getDeliveryNoteReferences());

        $deliveryNoteReference = $position->getDeliveryNoteReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentLineDTO::class, $deliveryNoteReference);
        $this->assertSame('DEVNOTE-1', $deliveryNoteReference->getReferenceNumber());
        $this->assertSame('10', $deliveryNoteReference->getReferenceLineNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $deliveryNoteReference->getReferenceDate());
        $this->assertSame('19700101', $deliveryNoteReference->getReferenceDate()->format('Ymd'));

        $this->assertCount(1, $position->getInvoiceReferences());

        $invoiceReference = $position->getInvoiceReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentLineExtDTO::class, $invoiceReference);
        $this->assertSame('INVREF-1', $invoiceReference->getReferenceNumber());
        $this->assertSame('100', $invoiceReference->getReferenceLineNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $invoiceReference->getReferenceDate());
        $this->assertSame('19700101', $invoiceReference->getReferenceDate()->format('Ymd'));
        $this->assertSame('TYPECODE-1', $invoiceReference->getTypeCode());
        $this->assertNull($invoiceReference->getReferenceTypeCode());
        $this->assertNull($invoiceReference->getDescription());
        $this->assertNull($invoiceReference->getAttachment());

        $this->assertCount(2, $position->getAdditionalObjectReferences());

        $additionalObjectReference = $position->getAdditionalObjectReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentExtDTO::class, $additionalObjectReference);
        $this->assertSame('ZZZZZZZZZ', $additionalObjectReference->getReferenceNumber());
        $this->assertNull($additionalObjectReference->getReferenceDate());
        $this->assertSame('916', $additionalObjectReference->getTypeCode());
        $this->assertSame('130', $additionalObjectReference->getReferenceTypeCode());
        $this->assertNull($additionalObjectReference->getDescription());
        $this->assertNull($additionalObjectReference->getAttachment());

        $additionalObjectReference = $position->getAdditionalObjectReferences()[1];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentExtDTO::class, $additionalObjectReference);
        $this->assertSame('ABCDEF123', $additionalObjectReference->getReferenceNumber());
        $this->assertNull($additionalObjectReference->getReferenceDate());
        $this->assertSame('50', $additionalObjectReference->getTypeCode());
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

        $this->assertCount(2, $grossPrice->getAllowanceCharges());

        $allowanceCharge = $grossPrice->getAllowanceCharges()[0];

        $this->assertInstanceOf(InvoiceSuiteAllowanceChargeDTO::class, $allowanceCharge);
        $this->assertFalse($allowanceCharge->getChargeIndicator());
        $this->assertEqualsWithDelta(1.0, $allowanceCharge->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(2.0, $allowanceCharge->getBaseAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(3.0, $allowanceCharge->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertNull($allowanceCharge->getTaxCategory());
        $this->assertNull($allowanceCharge->getTaxType());
        $this->assertNull($allowanceCharge->getTaxPercent());
        $this->assertSame('REASON-1', $allowanceCharge->getReason());
        $this->assertSame('REASONCODE-1', $allowanceCharge->getReasonCode());

        $allowanceCharge = $grossPrice->getAllowanceCharges()[1];

        $this->assertInstanceOf(InvoiceSuiteAllowanceChargeDTO::class, $allowanceCharge);
        $this->assertTrue($allowanceCharge->getChargeIndicator());
        $this->assertEqualsWithDelta(11.0, $allowanceCharge->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.0, $allowanceCharge->getBaseAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(33.0, $allowanceCharge->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertNull($allowanceCharge->getTaxCategory());
        $this->assertNull($allowanceCharge->getTaxType());
        $this->assertNull($allowanceCharge->getTaxPercent());
        $this->assertSame('REASON-2', $allowanceCharge->getReason());
        $this->assertSame('REASONCODE-2', $allowanceCharge->getReasonCode());

        $netPrice = $position->getNetPrice();

        $this->assertInstanceOf(InvoiceSuitePriceNetDTO::class, $netPrice);
        $this->assertEqualsWithDelta(1.0, $netPrice->getAmount(), PHP_FLOAT_EPSILON);

        $priceQuantity = $netPrice->getPriceQuantity();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $priceQuantity);
        $this->assertEqualsWithDelta(2.0, $priceQuantity->getQuantity(), PHP_FLOAT_EPSILON);
        $this->assertSame('C62', $priceQuantity->getQuantityUnit());

        $this->assertCount(1, $netPrice->getTaxes());

        $tax = $netPrice->getTaxes()[0];

        $this->assertInstanceOf(InvoiceSuiteTaxDTO::class, $tax);
        $this->assertSame('S', $tax->getCategory());
        $this->assertSame('VAT', $tax->getType());
        $this->assertNull($tax->getBasisAmount());
        $this->assertEqualsWithDelta(0.19, $tax->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(19.0, $tax->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertNull($tax->getExemptionReason());
        $this->assertNull($tax->getExemptionReasonCode());
        $this->assertNull($tax->getDueDate());
        $this->assertNull($tax->getDueCode());

        $quantityBilled = $position->getQuantityBilled();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $quantityBilled);
        $this->assertEqualsWithDelta(1.0, $quantityBilled->getQuantity(), PHP_FLOAT_EPSILON);
        $this->assertSame('C62', $quantityBilled->getQuantityUnit());

        $quantityChargeFree = $position->getQuantityChargeFree();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $quantityChargeFree);
        $this->assertEqualsWithDelta(2.0, $quantityChargeFree->getQuantity(), PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $quantityChargeFree->getQuantityUnit());

        $quantityPackage = $position->getQuantityPackage();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $quantityPackage);
        $this->assertEqualsWithDelta(3.0, $quantityPackage->getQuantity(), PHP_FLOAT_EPSILON);
        $this->assertSame('XPP', $quantityPackage->getQuantityUnit());

        $quantityPerPackage = $position->getQuantityPerPackage();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $quantityPerPackage);
        $this->assertEqualsWithDelta(4.0, $quantityPerPackage->getQuantity(), PHP_FLOAT_EPSILON);
        $this->assertSame('XPP', $quantityPerPackage->getQuantityUnit());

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
        $this->assertSame(['Ship To GmbH'], $shipToParty->getNames());
        $this->assertSame([], $shipToParty->getDescriptions());
        $this->assertSame(['MOP'], $shipToParty->getRoleCodes());

        $this->assertCount(1, $shipToParty->getIds());

        $id = $shipToParty->getIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $id);
        $this->assertSame('0815-4711', $id->getId());
        $this->assertNull($id->getIdType());

        $this->assertCount(2, $shipToParty->getGlobalIds());

        $globalId = $shipToParty->getGlobalIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('11111', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $globalId = $shipToParty->getGlobalIds()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('22222', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $this->assertCount(1, $shipToParty->getTaxRegistrations());

        $taxRegistration = $shipToParty->getTaxRegistrations()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('893489787987', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());

        $this->assertCount(1, $shipToParty->getAddresses());

        $address = $shipToParty->getAddresses()[0];

        $this->assertInstanceOf(InvoiceSuiteAddressDTO::class, $address);
        $this->assertSame('Line 1', $address->getAddressLine1());
        $this->assertSame('Line 2', $address->getAddressLine2());
        $this->assertSame('Line 3', $address->getAddressLine3());
        $this->assertSame('06108', $address->getPostcode());
        $this->assertSame('City', $address->getCity());
        $this->assertSame('DE', $address->getCountry());
        $this->assertSame('Bavaria', $address->getSubDivision());

        $this->assertCount(1, $shipToParty->getLegalOrganisations());

        $legalOrganisation = $shipToParty->getLegalOrganisations()[0];

        $this->assertInstanceOf(InvoiceSuiteOrganisationDTO::class, $legalOrganisation);
        $this->assertSame('3874837489237', $legalOrganisation->getId());
        $this->assertSame('8884', $legalOrganisation->getIdType());
        $this->assertSame('Ship To AG', $legalOrganisation->getName());

        $this->assertCount(1, $shipToParty->getContacts());

        $contact = $shipToParty->getContacts()[0];

        $this->assertInstanceOf(InvoiceSuiteContactDTO::class, $contact);
        $this->assertSame('Horst Meier', $contact->getPersonName());
        $this->assertSame('Buchhaltung', $contact->getDepartmentName());
        $this->assertSame('0815-4711', $contact->getPhoneNumber());
        $this->assertSame('0815-4712', $contact->getFaxNumber());
        $this->assertSame('horst.meier@shipto.de', $contact->getEmailAddress());

        $this->assertCount(1, $shipToParty->getCommunications());

        $communication = $shipToParty->getCommunications()[0];

        $this->assertInstanceOf(InvoiceSuiteCommunicationDTO::class, $communication);
        $this->assertSame('info@shipto.de', $communication->getId());
        $this->assertSame('EM', $communication->getIdType());

        $ultimateShipToParty = $position->getUltimateShipToParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $ultimateShipToParty);
        $this->assertSame(['Ultimate Ship To GmbH'], $ultimateShipToParty->getNames());
        $this->assertSame([], $ultimateShipToParty->getDescriptions());
        $this->assertSame(['AB'], $ultimateShipToParty->getRoleCodes());

        $this->assertCount(1, $ultimateShipToParty->getIds());

        $id = $ultimateShipToParty->getIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $id);
        $this->assertSame('0815-4711', $id->getId());
        $this->assertNull($id->getIdType());

        $this->assertCount(2, $ultimateShipToParty->getGlobalIds());

        $globalId = $ultimateShipToParty->getGlobalIds()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('11111', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $globalId = $ultimateShipToParty->getGlobalIds()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertSame('22222', $globalId->getId());
        $this->assertSame('0088', $globalId->getIdType());

        $this->assertCount(1, $ultimateShipToParty->getTaxRegistrations());

        $taxRegistration = $ultimateShipToParty->getTaxRegistrations()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('893489787987', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());

        $this->assertCount(1, $ultimateShipToParty->getAddresses());

        $address = $ultimateShipToParty->getAddresses()[0];

        $this->assertInstanceOf(InvoiceSuiteAddressDTO::class, $address);
        $this->assertSame('Line 1', $address->getAddressLine1());
        $this->assertSame('Line 2', $address->getAddressLine2());
        $this->assertSame('Line 3', $address->getAddressLine3());
        $this->assertSame('06108', $address->getPostcode());
        $this->assertSame('City', $address->getCity());
        $this->assertSame('DE', $address->getCountry());
        $this->assertSame('Bavaria', $address->getSubDivision());

        $this->assertCount(1, $ultimateShipToParty->getLegalOrganisations());

        $legalOrganisation = $ultimateShipToParty->getLegalOrganisations()[0];

        $this->assertInstanceOf(InvoiceSuiteOrganisationDTO::class, $legalOrganisation);
        $this->assertSame('3874837489237', $legalOrganisation->getId());
        $this->assertSame('8884', $legalOrganisation->getIdType());
        $this->assertSame('Ultimate Ship To AG', $legalOrganisation->getName());

        $this->assertCount(1, $ultimateShipToParty->getContacts());

        $contact = $ultimateShipToParty->getContacts()[0];

        $this->assertInstanceOf(InvoiceSuiteContactDTO::class, $contact);
        $this->assertSame('Horst Meier', $contact->getPersonName());
        $this->assertSame('Buchhaltung', $contact->getDepartmentName());
        $this->assertSame('0815-4711', $contact->getPhoneNumber());
        $this->assertSame('0815-4712', $contact->getFaxNumber());
        $this->assertSame('horst.meier@ultimateshipto.de', $contact->getEmailAddress());

        $this->assertCount(1, $ultimateShipToParty->getCommunications());

        $communication = $ultimateShipToParty->getCommunications()[0];

        $this->assertInstanceOf(InvoiceSuiteCommunicationDTO::class, $communication);
        $this->assertSame('info@ultimateshipto.de', $communication->getId());
        $this->assertSame('EM', $communication->getIdType());

        $this->assertCount(1, $position->getSupplyChainEvents());

        $this->assertInstanceOf(DateTimeInterface::class, $position->getSupplyChainEvents()[0]);
        $this->assertSame('19700101', $position->getSupplyChainEvents()[0]->format('Ymd'));

        $this->assertCount(1, $position->getBillingPeriods());

        $billingPeriod = $position->getBillingPeriods()[0];

        $this->assertInstanceOf(InvoiceSuiteDateRangeDTO::class, $billingPeriod);
        $this->assertInstanceOf(DateTimeInterface::class, $billingPeriod->getStartDate());
        $this->assertSame('19700101', $billingPeriod->getStartDate()->format('Ymd'));
        $this->assertInstanceOf(DateTimeInterface::class, $billingPeriod->getEndDate());
        $this->assertSame('19700131', $billingPeriod->getEndDate()->format('Ymd'));
        $this->assertSame('Some Description', $billingPeriod->getDescription());

        $this->assertCount(1, $position->getPostingReferences());

        $postingReference = $position->getPostingReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $postingReference);
        $this->assertSame('PREF-1', $postingReference->getId());
        $this->assertSame('PREF-1-TYPE', $postingReference->getIdType());

        $this->assertCount(2, $position->getTaxes());

        $tax = $position->getTaxes()[0];

        $this->assertInstanceOf(InvoiceSuiteTaxDTO::class, $tax);
        $this->assertSame('S', $tax->getCategory());
        $this->assertSame('VAT', $tax->getType());
        $this->assertNull($tax->getBasisAmount());
        $this->assertEqualsWithDelta(7.0, $tax->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(7.0, $tax->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertSame('Reason', $tax->getExemptionReason());
        $this->assertSame('ReasonCode', $tax->getExemptionReasonCode());
        $this->assertNull($tax->getDueDate());
        $this->assertNull($tax->getDueCode());

        $tax = $position->getTaxes()[1];

        $this->assertInstanceOf(InvoiceSuiteTaxDTO::class, $tax);
        $this->assertSame('S', $tax->getCategory());
        $this->assertSame('VAT', $tax->getType());
        $this->assertNull($tax->getBasisAmount());
        $this->assertEqualsWithDelta(7.0, $tax->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(7.0, $tax->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertSame('Reason2', $tax->getExemptionReason());
        $this->assertSame('ReasonCode2', $tax->getExemptionReasonCode());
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
        $this->assertEqualsWithDelta(1.0, $summation->getChargeTotalAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(2.0, $summation->getDiscountTotalAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(3.0, $summation->getTaxTotalAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(4.0, $summation->getGrossAmount(), PHP_FLOAT_EPSILON);

        // Delivery terms

        $this->assertCount(1, $documentDTO->getDeliveryTerms());

        $deliveryTerm = $documentDTO->getDeliveryTerms()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $deliveryTerm);
        $this->assertSame('devliveryterm', $deliveryTerm->getId());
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

        $this->assertCount(2, $documentDTO->getServiceCharges());

        $serviceCharge = $documentDTO->getServiceCharges()[0];

        $this->assertInstanceOf(InvoiceSuiteServiceChargeDTO::class, $serviceCharge);
        $this->assertEqualsWithDelta(10.0, $serviceCharge->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertSame('description', $serviceCharge->getDescription());
        $this->assertSame('S', $serviceCharge->getTaxCategory());
        $this->assertSame('VAT', $serviceCharge->getTaxType());
        $this->assertEqualsWithDelta(19.0, $serviceCharge->getTaxPercent(), PHP_FLOAT_EPSILON);

        $serviceCharge = $documentDTO->getServiceCharges()[1];

        $this->assertInstanceOf(InvoiceSuiteServiceChargeDTO::class, $serviceCharge);
        $this->assertEqualsWithDelta(20.0, $serviceCharge->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertSame('description2', $serviceCharge->getDescription());
        $this->assertSame('S', $serviceCharge->getTaxCategory());
        $this->assertSame('VAT', $serviceCharge->getTaxType());
        $this->assertEqualsWithDelta(19.0, $serviceCharge->getTaxPercent(), PHP_FLOAT_EPSILON);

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

        $this->assertCount(2, $documentDTO->getSpecifiedAdvancePayments());

        $specifiedAdvancePayment = $documentDTO->getSpecifiedAdvancePayments()[0];

        $this->assertInstanceOf(InvoiceSuiteSpecifiedAdvancePaymentDTO::class, $specifiedAdvancePayment);
        $this->assertEqualsWithDelta(100.0, $specifiedAdvancePayment->getPaidAmount(), PHP_FLOAT_EPSILON);
        $this->assertInstanceOf(DateTimeInterface::class, $specifiedAdvancePayment->getFormattedReceivedDateTime());
        $this->assertSame('19700401', $specifiedAdvancePayment->getFormattedReceivedDateTime()->format('Ymd'));

        $this->assertCount(2, $specifiedAdvancePayment->getIncludedTradeTaxes());

        $includedTradeTax = $specifiedAdvancePayment->getIncludedTradeTaxes()[0];

        $this->assertInstanceOf(InvoiceSuiteTaxDTO::class, $includedTradeTax);
        $this->assertSame('S', $includedTradeTax->getCategory());
        $this->assertSame('VAT', $includedTradeTax->getType());
        $this->assertNull($includedTradeTax->getBasisAmount());
        $this->assertEqualsWithDelta(19.0, $includedTradeTax->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(19.0, $includedTradeTax->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertSame('Exemption reason 1', $includedTradeTax->getExemptionReason());
        $this->assertSame('VATEX-EU-132', $includedTradeTax->getExemptionReasonCode());
        $this->assertNull($includedTradeTax->getDueDate());
        $this->assertNull($includedTradeTax->getDueCode());

        $includedTradeTax = $specifiedAdvancePayment->getIncludedTradeTaxes()[1];

        $this->assertInstanceOf(InvoiceSuiteTaxDTO::class, $includedTradeTax);
        $this->assertSame('AA', $includedTradeTax->getCategory());
        $this->assertSame('VAT', $includedTradeTax->getType());
        $this->assertNull($includedTradeTax->getBasisAmount());
        $this->assertEqualsWithDelta(7.0, $includedTradeTax->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(7.0, $includedTradeTax->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertNull($includedTradeTax->getExemptionReason());
        $this->assertNull($includedTradeTax->getExemptionReasonCode());
        $this->assertNull($includedTradeTax->getDueDate());
        $this->assertNull($includedTradeTax->getDueCode());

        $invoiceSpecifiedReferencedDocument = $specifiedAdvancePayment->getInvoiceSpecifiedReferencedDocument();

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentExtDTO::class, $invoiceSpecifiedReferencedDocument);
        $this->assertSame('ADV-INV-1', $invoiceSpecifiedReferencedDocument->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $invoiceSpecifiedReferencedDocument->getReferenceDate());
        $this->assertSame('19700315', $invoiceSpecifiedReferencedDocument->getReferenceDate()->format('Ymd'));
        $this->assertSame('380', $invoiceSpecifiedReferencedDocument->getTypeCode());
        $this->assertNull($invoiceSpecifiedReferencedDocument->getReferenceTypeCode());
        $this->assertNull($invoiceSpecifiedReferencedDocument->getDescription());
        $this->assertNull($invoiceSpecifiedReferencedDocument->getAttachment());

        $specifiedAdvancePayment = $documentDTO->getSpecifiedAdvancePayments()[1];

        $this->assertInstanceOf(InvoiceSuiteSpecifiedAdvancePaymentDTO::class, $specifiedAdvancePayment);
        $this->assertEqualsWithDelta(200.0, $specifiedAdvancePayment->getPaidAmount(), PHP_FLOAT_EPSILON);
        $this->assertNull($specifiedAdvancePayment->getFormattedReceivedDateTime());

        $this->assertCount(1, $specifiedAdvancePayment->getIncludedTradeTaxes());

        $includedTradeTax = $specifiedAdvancePayment->getIncludedTradeTaxes()[0];

        $this->assertInstanceOf(InvoiceSuiteTaxDTO::class, $includedTradeTax);
        $this->assertNull($includedTradeTax->getCategory());
        $this->assertSame('VAT', $includedTradeTax->getType());
        $this->assertNull($includedTradeTax->getBasisAmount());
        $this->assertEqualsWithDelta(38.0, $includedTradeTax->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertNull($includedTradeTax->getPercent());
        $this->assertNull($includedTradeTax->getExemptionReason());
        $this->assertNull($includedTradeTax->getExemptionReasonCode());
        $this->assertNull($includedTradeTax->getDueDate());
        $this->assertNull($includedTradeTax->getDueCode());
        $this->assertNull($specifiedAdvancePayment->getInvoiceSpecifiedReferencedDocument());

        // DTO collection access

        $documentDTO->firstPosition(function (InvoiceSuiteDocumentPositionDTO $position): void {
            $this->assertSame(['MOP'], $position->getShipToParty()?->getRoleCodes());
            $this->assertSame(['AB'], $position->getUltimateShipToParty()?->getRoleCodes());
        });

        $documentDTO->getSellerParty()?->addRoleCode('DL');
        $this->assertSame(['DS', 'DL'], $documentDTO->getSellerParty()?->getRoleCodes());
    }

    public function testCopyToBuilder(): void
    {
        $builder = static::$document->copyToBuilder();

        $this->assertInstanceOf(InvoiceSuiteDocumentBuilder::class, $builder);
        $this->assertSame('zffxextended', $builder->getCurrentDocumentFormatProvider()->getUniqueId());

        $reader = InvoiceSuiteDocumentReader::createFromContent($builder->getContent());
        $reader->getDocumentSellerRoleCode($sellerRoleCode);
        $this->assertSame('DS', $sellerRoleCode);
        $reader->getDocumentPayeeRoleCode($payeeRoleCode);
        $this->assertSame('DS', $payeeRoleCode);
        $this->assertTrue($reader->firstDocumentPosition());
        $reader->getDocumentPositionShipToRoleCode($positionShipToRoleCode);
        $this->assertSame('MOP', $positionShipToRoleCode);

        static::$document->convertToDTO($roleCodeDTO);
        $roleCodeDTO->getSellerParty()?->addRoleCode('DL');
        $this->assertSame(['DS', 'DL'], $roleCodeDTO->getSellerParty()?->getRoleCodes());

        $builderFromDTO = InvoiceSuiteDocumentBuilder::createByProviderUniqueId('zffxextended')->createFromDTO($roleCodeDTO);
        $readerFromDTO = InvoiceSuiteDocumentReader::createFromContent($builderFromDTO->getContent());
        $readerFromDTO->getDocumentSellerRoleCode($sellerRoleCodeFromDTO);
        $this->assertSame('DS', $sellerRoleCodeFromDTO);
    }
}
