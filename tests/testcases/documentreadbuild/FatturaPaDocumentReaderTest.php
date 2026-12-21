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
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteNoteDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePartyDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePaymentMeanDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePaymentTermDiscountDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePaymentTermDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePaymentTermPenaltyDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePeriodDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePriceNetDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteProductDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteQuantityDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteReferenceDocumentDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteReferenceDocumentExtDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteSummationDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitesummationLineDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteTaxDTO;
use horstoeko\invoicesuite\InvoiceSuiteDocumentBuilder;
use horstoeko\invoicesuite\InvoiceSuiteDocumentReader;
use horstoeko\invoicesuite\tests\TestCase;
use horstoeko\invoicesuite\utils\InvoiceSuiteAttachment;
use horstoeko\invoicesuite\utils\InvoiceSuitePathUtils;

final class FatturaPaDocumentReaderTest extends TestCase
{
    /**
     * The reader
     *
     * @var InvoiceSuiteDocumentReader
     */
    private static $document;

    protected function setUp(): void
    {
        parent::setUp();

        static::$document = InvoiceSuiteDocumentReader::createFromFile(
            InvoiceSuitePathUtils::combinePathWithFile(
                InvoiceSuitePathUtils::combineAllPaths(__DIR__, '..', '..', 'assets'),
                '02_technical_xml_fatturapa.xml'
            )
        );
    }

    public function testDocumentCurrentFormatProvider(): void
    {
        $this->assertInstanceOf(InvoiceSuiteDocumentReader::class, static::$document);
        $this->assertSame('fatturapa', static::$document->getCurrentDocumentFormatProvider()->getUniqueId());
    }

    public function testGetDocumentNo(): void
    {
        static::$document->getDocumentNo($newDocumentNo);

        $this->assertSame('2026-07-000001', $newDocumentNo);
    }

    public function testGetDocumentType(): void
    {
        static::$document->getDocumentType($newDocumentType);

        $this->assertSame('380', $newDocumentType);
    }

    public function testGetDocumentDate(): void
    {
        static::$document->getDocumentDate($newDocumentDate);

        $this->assertInstanceOf(DateTimeInterface::class, $newDocumentDate);
        $this->assertSame('20260718', $newDocumentDate->format('Ymd'));
    }

    public function testGetDocumentCurrency(): void
    {
        static::$document->getDocumentCurrency($newDocumentCurrency);

        $this->assertSame('EUR', $newDocumentCurrency);
    }

    public function testFirstNextGetDocumentNote(): void
    {
        $this->assertTrue(static::$document->firstDocumentNote());

        static::$document->getDocumentNote($newContent, $newContentCode, $newSubjectCode);

        $this->assertSame('First invoice note', $newContent);
        $this->assertNull($newContentCode);
        $this->assertNull($newSubjectCode);

        $this->assertTrue(static::$document->nextDocumentNote());

        static::$document->getDocumentNote($newContent, $newContentCode, $newSubjectCode);

        $this->assertSame('Second invoice note', $newContent);
        $this->assertNull($newContentCode);
        $this->assertNull($newSubjectCode);
        $this->assertFalse(static::$document->nextDocumentNote());
    }

    public function testFirstNextGetDocumentBuyerOrderReference(): void
    {
        $this->assertTrue(static::$document->firstDocumentBuyerOrderReference());

        static::$document->getDocumentBuyerOrderReference($newReferenceNumber, $newReferenceDate);

        $this->assertSame('ORDER-1', $newReferenceNumber);
        $this->assertSame('20260701', $newReferenceDate?->format('Ymd'));
        $this->assertFalse(static::$document->nextDocumentBuyerOrderReference());
    }

    public function testFirstNextGetDocumentContractReference(): void
    {
        $this->assertTrue(static::$document->firstDocumentContractReference());

        static::$document->getDocumentContractReference($newReferenceNumber, $newReferenceDate);

        $this->assertSame('CONTRACT-1', $newReferenceNumber);
        $this->assertSame('20260601', $newReferenceDate?->format('Ymd'));

        $this->assertTrue(static::$document->nextDocumentContractReference());

        static::$document->getDocumentContractReference($newReferenceNumber, $newReferenceDate);

        $this->assertSame('CONTRACT-2', $newReferenceNumber);
        $this->assertSame('20260602', $newReferenceDate?->format('Ymd'));
        $this->assertFalse(static::$document->nextDocumentContractReference());
    }

    public function testFirstNextGetDocumentInvoiceReference(): void
    {
        $this->assertTrue(static::$document->firstDocumentInvoiceReference());

        static::$document->getDocumentInvoiceReference($newReferenceNumber, $newReferenceDate, $newTypeCode);

        $this->assertSame('INVOICE-REF-1', $newReferenceNumber);
        $this->assertSame('20260501', $newReferenceDate?->format('Ymd'));
        $this->assertNull($newTypeCode);

        $this->assertTrue(static::$document->nextDocumentInvoiceReference());

        static::$document->getDocumentInvoiceReference($newReferenceNumber, $newReferenceDate, $newTypeCode);

        $this->assertSame('INVOICE-REF-2', $newReferenceNumber);
        $this->assertSame('20260502', $newReferenceDate?->format('Ymd'));
        $this->assertNull($newTypeCode);
        $this->assertFalse(static::$document->nextDocumentInvoiceReference());
    }

    public function testDocumentSeller(): void
    {
        static::$document->getDocumentSellerName($newName);

        $this->assertSame('Example Seller S.r.l.', $newName);

        // Description

        static::$document->getDocumentSellerDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentSellerRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        $this->assertTrue(static::$document->firstDocumentSellerTaxRegistration());
        static::$document->getDocumentSellerTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('VA', $newTaxRegistrationType);
        $this->assertSame('12345678901', $newTaxRegistrationId);

        $this->assertTrue(static::$document->nextDocumentSellerTaxRegistration());
        static::$document->getDocumentSellerTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('FC', $newTaxRegistrationType);
        $this->assertSame('SELLERFISCAL01', $newTaxRegistrationId);
        $this->assertFalse(static::$document->nextDocumentSellerTaxRegistration());

        $this->assertTrue(static::$document->firstDocumentSellerAddress());
        static::$document->getDocumentSellerAddress($newAddressLine1, $newAddressLine2, $newAddressLine3, $newPostcode, $newCity, $newCountryId, $newSubDivision);

        $this->assertSame('Via Roma 1', $newAddressLine1);
        $this->assertNull($newAddressLine2);
        $this->assertNull($newAddressLine3);
        $this->assertSame('00100', $newPostcode);
        $this->assertSame('Roma', $newCity);
        $this->assertSame('IT', $newCountryId);
        $this->assertSame('RM', $newSubDivision);
        $this->assertFalse(static::$document->nextDocumentSellerAddress());

        $this->assertTrue(static::$document->firstDocumentSellerContact());
        static::$document->getDocumentSellerContact($newPersonName, $newDepartmentName, $newPhoneNumber, $newFaxNumber, $newEmailAddress);

        $this->assertNull($newPersonName);
        $this->assertNull($newDepartmentName);
        $this->assertSame('06123456', $newPhoneNumber);
        $this->assertSame('06654321', $newFaxNumber);
        $this->assertSame('seller@example.it', $newEmailAddress);
        $this->assertFalse(static::$document->nextDocumentSellerContact());
    }

    public function testDocumentBuyer(): void
    {
        static::$document->getDocumentBuyerName($newName);

        $this->assertSame('Example Buyer S.p.A.', $newName);

        // Description

        static::$document->getDocumentBuyerDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentBuyerRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        $this->assertTrue(static::$document->firstDocumentBuyerTaxRegistration());
        static::$document->getDocumentBuyerTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('VA', $newTaxRegistrationType);
        $this->assertSame('98765432109', $newTaxRegistrationId);

        $this->assertTrue(static::$document->nextDocumentBuyerTaxRegistration());
        static::$document->getDocumentBuyerTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('FC', $newTaxRegistrationType);
        $this->assertSame('BUYERFISCAL001', $newTaxRegistrationId);
        $this->assertFalse(static::$document->nextDocumentBuyerTaxRegistration());

        $this->assertTrue(static::$document->firstDocumentBuyerAddress());
        static::$document->getDocumentBuyerAddress($newAddressLine1, $newAddressLine2, $newAddressLine3, $newPostcode, $newCity, $newCountryId, $newSubDivision);

        $this->assertSame('Via Milano 2', $newAddressLine1);
        $this->assertNull($newAddressLine2);
        $this->assertNull($newAddressLine3);
        $this->assertSame('20100', $newPostcode);
        $this->assertSame('Milano', $newCity);
        $this->assertSame('IT', $newCountryId);
        $this->assertSame('MI', $newSubDivision);
        $this->assertFalse(static::$document->nextDocumentBuyerAddress());

        $this->assertTrue(static::$document->firstDocumentBuyerCommunication());
        static::$document->getDocumentBuyerCommunication($newType, $newUri);

        $this->assertSame('CODICE_DESTINATARIO', $newType);
        $this->assertSame('ABC1234', $newUri);
        $this->assertFalse(static::$document->nextDocumentBuyerCommunication());
    }

    public function testDocumentSellerTaxRepresentative(): void
    {
        static::$document->getDocumentSellerTaxRepresentativeName($newName);

        $this->assertSame('Tax Representative S.r.l.', $newName);

        // Description

        static::$document->getDocumentSellerTaxRepresentativeDescription($newDescription);

        $this->assertNull($newDescription);

        // Role code

        static::$document->getDocumentSellerTaxRepresentativeRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);
        $this->assertTrue(static::$document->firstDocumentSellerTaxRepresentativeTaxRegistration());

        static::$document->getDocumentSellerTaxRepresentativeTaxRegistration($newTaxRegistrationType, $newTaxRegistrationId);

        $this->assertSame('VA', $newTaxRegistrationType);
        $this->assertSame('11111111111', $newTaxRegistrationId);
        $this->assertFalse(static::$document->nextDocumentSellerTaxRepresentativeTaxRegistration());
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

        $this->assertSame('MP05', $newTypeCode);
        $this->assertSame('Example Bank', $newName);
        $this->assertNull($newFinancialCardId);
        $this->assertSame('Example Seller S.r.l.', $newFinancialCardHolder);
        $this->assertNull($newBuyerIban);
        $this->assertSame('IT60X0542811101000000123456', $newPayeeIban);
        $this->assertSame('Example Seller S.r.l.', $newPayeeAccountName);
        $this->assertNull($newPayeeProprietaryId);
        $this->assertSame('BCITITMM', $newPayeeBic);
        $this->assertSame('PAYMENT-REF-1', $newPaymentReference);
        $this->assertNull($newMandate);
        $this->assertFalse(static::$document->nextDocumentPaymentMean());
    }

    public function testFirstNextGetDocumentPaymentReference(): void
    {
        $this->assertTrue(static::$document->firstDocumentPaymentReference());

        static::$document->getDocumentPaymentReference($newId);

        $this->assertSame('PAYMENT-REF-1', $newId);
        $this->assertFalse(static::$document->nextDocumentPaymentReference());
    }

    public function testFirstNextGetDocumentPaymentTerm(): void
    {
        $this->assertTrue(static::$document->firstDocumentPaymentTerm());

        static::$document->getDocumentPaymentTerm($newDescription, $newDueDate, $newMandate);

        $this->assertSame('TP01', $newDescription);
        $this->assertSame('20260817', $newDueDate?->format('Ymd'));
        $this->assertNull($newMandate);

        $this->assertTrue(static::$document->firstDocumentPaymentDiscountTermsInLastPaymentTerm());
        static::$document->getDocumentPaymentDiscountTermsInLastPaymentTerm($newBaseAmount, $newDiscountAmount, $newDiscountPercent, $newBaseDate, $newBasePeriod, $newBasePeriodUnit);

        $this->assertNull($newBaseAmount);
        $this->assertEqualsWithDelta(2.5, $newDiscountAmount, PHP_FLOAT_EPSILON);
        $this->assertNull($newDiscountPercent);
        $this->assertSame('20260801', $newBaseDate?->format('Ymd'));
        $this->assertNull($newBasePeriod);
        $this->assertNull($newBasePeriodUnit);
        $this->assertFalse(static::$document->nextDocumentPaymentDiscountTermsInLastPaymentTerm());

        $this->assertTrue(static::$document->firstDocumentPaymentPenaltyTermsInLastPaymentTerm());
        static::$document->getDocumentPaymentPenaltyTermsInLastPaymentTerm($newBaseAmount, $newPenaltyAmount, $newPenaltyPercent, $newBaseDate, $newBasePeriod, $newBasePeriodUnit);

        $this->assertNull($newBaseAmount);
        $this->assertEqualsWithDelta(5.0, $newPenaltyAmount, PHP_FLOAT_EPSILON);
        $this->assertNull($newPenaltyPercent);
        $this->assertSame('20260818', $newBaseDate?->format('Ymd'));
        $this->assertNull($newBasePeriod);
        $this->assertNull($newBasePeriodUnit);
        $this->assertFalse(static::$document->nextDocumentPaymentPenaltyTermsInLastPaymentTerm());
        $this->assertFalse(static::$document->nextDocumentPaymentTerm());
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

        $this->assertSame('VAT', $newTaxCategory);
        $this->assertSame('I', $newTaxType);
        $this->assertEqualsWithDelta(200.12, $newBasisAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(44.03, $newTaxAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.0, $newTaxPercent, PHP_FLOAT_EPSILON);
        $this->assertNull($newExemptionReason);
        $this->assertNull($newExemptionReasonCode);
        $this->assertNotInstanceOf(DateTimeInterface::class, $newTaxDueDate);
        $this->assertNull($newTaxDueCode);
        $this->assertFalse(static::$document->nextDocumentTax());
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

        $this->assertEqualsWithDelta(200.12, $newNetAmount, PHP_FLOAT_EPSILON);
        $this->assertNull($newChargeTotalAmount);
        $this->assertNull($newDiscountTotalAmount);
        $this->assertEqualsWithDelta(200.12, $newTaxBasisAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(44.03, $newTaxTotalAmount, PHP_FLOAT_EPSILON);
        $this->assertNull($newTaxTotalAmount2);
        $this->assertEqualsWithDelta(244.15, $newGrossAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(244.15, $newDueAmount, PHP_FLOAT_EPSILON);
        $this->assertNull($newPrepaidAmount);
        $this->assertEqualsWithDelta(0.0, $newRoungingAmount, PHP_FLOAT_EPSILON);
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
        $this->assertTrue(static::$document->firstDocumentPosition());

        static::$document->getDocumentPosition($newPositionId, $newParentPositionId, $newLineStatusCode, $newLineStatusReasonCode);

        $this->assertSame('1', $newPositionId);
        $this->assertNull($newParentPositionId);
        $this->assertNull($newLineStatusCode);
        $this->assertNull($newLineStatusReasonCode);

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

        $this->assertSame('PRODUCT-1', $newProductId);
        $this->assertSame('Consulting service', $newProductName);
        $this->assertSame('Consulting service', $newProductDescription);
        $this->assertNull($newProductSellerId);
        $this->assertNull($newProductBuyerId);
        $this->assertNull($newProductGlobalId);
        $this->assertNull($newProductGlobalIdType);
        $this->assertSame('INTERNAL', $newProductIndustryId);
        $this->assertNull($newProductModelId);
        $this->assertNull($newProductBatchId);
        $this->assertNull($newProductBrandName);
        $this->assertNull($newProductModelName);
        $this->assertNull($newProductOriginTradeCountry);

        $this->assertTrue(static::$document->firstDocumentPositionNetPrice());
        static::$document->getDocumentPositionNetPrice($newNetPrice, $newNetPriceBasisQuantity, $newNetPriceBasisQuantityUnit);

        $this->assertEqualsWithDelta(100.123456, $newNetPrice, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(1.0, $newNetPriceBasisQuantity, PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $newNetPriceBasisQuantityUnit);

        $this->assertTrue(static::$document->firstDocumentPositionNetPriceTax());
        static::$document->getDocumentPositionNetPriceTax($newTaxCategory, $newTaxType, $newTaxAmount, $newTaxPercent, $newExemptionReason, $newExemptionReasonCode);

        $this->assertSame('VAT', $newTaxCategory);
        $this->assertNull($newTaxType);
        $this->assertEqualsWithDelta(22.03, $newTaxAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.0, $newTaxPercent, PHP_FLOAT_EPSILON);
        $this->assertNull($newExemptionReason);
        $this->assertNull($newExemptionReasonCode);

        $this->assertFalse(static::$document->nextDocumentPositionNetPriceTax());

        static::$document->getDocumentPositionQuantities($newQuantity, $newQuantityUnit, $newChargeFreeQuantity, $newChargeFreeQuantityUnit, $newPackageQuantity, $newPackageQuantityUnit, $newPerPackageUnitQuantity, $newPerPackageUnitQuantityUnit, $newRequestedQuantity, $newRequestedQuantityUnit, $newAgreedQuantity, $newAgreedQuantityUnit);

        $this->assertEqualsWithDelta(1.0, $newQuantity, PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $newQuantityUnit);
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

        $this->assertTrue(static::$document->firstDocumentPositionBillingPeriod());
        static::$document->getDocumentPositionBillingPeriod($newStartDate, $newEndDate, $newDescription);

        $this->assertSame('20260701', $newStartDate?->format('Ymd'));
        $this->assertSame('20260715', $newEndDate?->format('Ymd'));
        $this->assertNull($newDescription);
        $this->assertFalse(static::$document->nextDocumentPositionBillingPeriod());

        $this->assertTrue(static::$document->firstDocumentPositionTax());
        static::$document->getDocumentPositionTax($newTaxCategory, $newTaxType, $newTaxAmount, $newTaxPercent, $newExemptionReason, $newExemptionReasonCode);

        $this->assertSame('VAT', $newTaxCategory);
        $this->assertNull($newTaxType);
        $this->assertEqualsWithDelta(22.03, $newTaxAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.0, $newTaxPercent, PHP_FLOAT_EPSILON);
        $this->assertNull($newExemptionReason);
        $this->assertNull($newExemptionReasonCode);
        $this->assertFalse(static::$document->nextDocumentPositionTax());

        $this->assertTrue(static::$document->firstDocumentPositionAllowanceCharge());
        static::$document->getDocumentPositionAllowanceCharge($newChargeIndicator, $newAllowanceChargeAmount, $newAllowanceChargeBaseAmount, $newAllowanceChargeReason, $newAllowanceChargeReasonCode, $newAllowanceChargePercent);

        $this->assertFalse($newChargeIndicator);
        $this->assertEqualsWithDelta(1.123456, $newAllowanceChargeAmount, PHP_FLOAT_EPSILON);
        $this->assertNull($newAllowanceChargeBaseAmount);
        $this->assertNull($newAllowanceChargeReason);
        $this->assertNull($newAllowanceChargeReasonCode);
        $this->assertEqualsWithDelta(1.5, $newAllowanceChargePercent, PHP_FLOAT_EPSILON);
        $this->assertFalse(static::$document->nextDocumentPositionAllowanceCharge());

        $this->assertTrue(static::$document->firstDocumentPositionSummation());
        static::$document->getDocumentPositionSummation($newNetAmount, $newChargeTotalAmount, $newDiscountTotalAmount, $newTaxTotalAmount, $newGrossAmount);

        $this->assertEqualsWithDelta(100.123456, $newNetAmount, PHP_FLOAT_EPSILON);
        $this->assertNull($newChargeTotalAmount);
        $this->assertEqualsWithDelta(1.123456, $newDiscountTotalAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.03, $newTaxTotalAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(122.153456, $newGrossAmount, PHP_FLOAT_EPSILON);

        $this->assertTrue(static::$document->nextDocumentPosition());

        static::$document->getDocumentPosition($newPositionId, $newParentPositionId, $newLineStatusCode, $newLineStatusReasonCode);

        $this->assertSame('2', $newPositionId);
        $this->assertNull($newParentPositionId);
        $this->assertNull($newLineStatusCode);
        $this->assertNull($newLineStatusReasonCode);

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

        $this->assertSame('PRODUCT-2', $newProductId);
        $this->assertSame('PRODUCT-2', $newProductName);
        $this->assertSame('PRODUCT-2', $newProductDescription);
        $this->assertNull($newProductSellerId);
        $this->assertNull($newProductBuyerId);
        $this->assertNull($newProductGlobalId);
        $this->assertNull($newProductGlobalIdType);
        $this->assertSame('INTERNO', $newProductIndustryId);
        $this->assertNull($newProductModelId);
        $this->assertNull($newProductBatchId);
        $this->assertNull($newProductBrandName);
        $this->assertNull($newProductModelName);
        $this->assertNull($newProductOriginTradeCountry);

        $this->assertTrue(static::$document->firstDocumentPositionNetPrice());
        static::$document->getDocumentPositionNetPrice($newNetPrice, $newNetPriceBasisQuantity, $newNetPriceBasisQuantityUnit);

        $this->assertEqualsWithDelta(100.0, $newNetPrice, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(1.0, $newNetPriceBasisQuantity, PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $newNetPriceBasisQuantityUnit);

        $this->assertTrue(static::$document->firstDocumentPositionNetPriceTax());
        static::$document->getDocumentPositionNetPriceTax($newTaxCategory, $newTaxType, $newTaxAmount, $newTaxPercent, $newExemptionReason, $newExemptionReasonCode);

        $this->assertSame('VAT', $newTaxCategory);
        $this->assertNull($newTaxType);
        $this->assertEqualsWithDelta(22.0, $newTaxAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.0, $newTaxPercent, PHP_FLOAT_EPSILON);
        $this->assertNull($newExemptionReason);
        $this->assertNull($newExemptionReasonCode);

        $this->assertFalse(static::$document->nextDocumentPositionNetPriceTax());

        static::$document->getDocumentPositionQuantities($newQuantity, $newQuantityUnit, $newChargeFreeQuantity, $newChargeFreeQuantityUnit, $newPackageQuantity, $newPackageQuantityUnit, $newPerPackageUnitQuantity, $newPerPackageUnitQuantityUnit, $newRequestedQuantity, $newRequestedQuantityUnit, $newAgreedQuantity, $newAgreedQuantityUnit);

        $this->assertEqualsWithDelta(1.0, $newQuantity, PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $newQuantityUnit);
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

        $this->assertFalse(static::$document->firstDocumentPositionBillingPeriod());

        $this->assertTrue(static::$document->firstDocumentPositionTax());
        static::$document->getDocumentPositionTax($newTaxCategory, $newTaxType, $newTaxAmount, $newTaxPercent, $newExemptionReason, $newExemptionReasonCode);

        $this->assertSame('VAT', $newTaxCategory);
        $this->assertNull($newTaxType);
        $this->assertEqualsWithDelta(22.0, $newTaxAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.0, $newTaxPercent, PHP_FLOAT_EPSILON);
        $this->assertNull($newExemptionReason);
        $this->assertNull($newExemptionReasonCode);
        $this->assertFalse(static::$document->nextDocumentPositionTax());

        $this->assertFalse(static::$document->firstDocumentPositionAllowanceCharge());

        $this->assertTrue(static::$document->firstDocumentPositionSummation());
        static::$document->getDocumentPositionSummation($newNetAmount, $newChargeTotalAmount, $newDiscountTotalAmount, $newTaxTotalAmount, $newGrossAmount);

        $this->assertEqualsWithDelta(100.0, $newNetAmount, PHP_FLOAT_EPSILON);
        $this->assertNull($newChargeTotalAmount);
        $this->assertNull($newDiscountTotalAmount);
        $this->assertEqualsWithDelta(22.0, $newTaxTotalAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(122.0, $newGrossAmount, PHP_FLOAT_EPSILON);

        $this->assertFalse(static::$document->nextDocumentPosition());
    }

    public function testConvertToDTO(): void
    {
        static::$document->convertToDTO($documentDTO);

        $this->assertInstanceOf(InvoiceSuiteDocumentHeaderDTO::class, $documentDTO);

        // General information

        $this->assertSame('2026-07-000001', $documentDTO->getNumber());
        $this->assertSame('380', $documentDTO->getType());
        $this->assertNull($documentDTO->getDescription());
        $this->assertNull($documentDTO->getLanguage());
        $this->assertInstanceOf(DateTimeInterface::class, $documentDTO->getDate());
        $this->assertSame('20260718', $documentDTO->getDate()->format('Ymd'));
        $this->assertNull($documentDTO->getCompleteDate());
        $this->assertSame('EUR', $documentDTO->getCurrency());
        $this->assertNull($documentDTO->getTaxCurrency());
        $this->assertNull($documentDTO->getIsCopy());
        $this->assertNull($documentDTO->getIsTest());

        // Supply chain events

        $this->assertSame([], $documentDTO->getSupplyChainEvents());

        // Notes

        $this->assertCount(2, $documentDTO->getNotes());

        $note = $documentDTO->getNotes()[0];

        $this->assertInstanceOf(InvoiceSuiteNoteDTO::class, $note);
        $this->assertSame('First invoice note', $note->getContent());
        $this->assertNull($note->getContentCode());
        $this->assertNull($note->getSubjectCode());

        $note = $documentDTO->getNotes()[1];

        $this->assertInstanceOf(InvoiceSuiteNoteDTO::class, $note);
        $this->assertSame('Second invoice note', $note->getContent());
        $this->assertNull($note->getContentCode());
        $this->assertNull($note->getSubjectCode());

        // Billing periods

        $this->assertSame([], $documentDTO->getBillingPeriods());

        // Posting references

        $this->assertSame([], $documentDTO->getPostingReferences());

        // Seller order references

        $this->assertSame([], $documentDTO->getSellerOrderReferences());

        // Buyer order references

        $this->assertCount(1, $documentDTO->getBuyerOrderReferences());

        $buyerOrderReference = $documentDTO->getBuyerOrderReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentDTO::class, $buyerOrderReference);
        $this->assertSame('ORDER-1', $buyerOrderReference->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $buyerOrderReference->getReferenceDate());
        $this->assertSame('20260701', $buyerOrderReference->getReferenceDate()->format('Ymd'));

        // Quotation references

        $this->assertSame([], $documentDTO->getQuotationReferences());

        // Contract references

        $this->assertCount(2, $documentDTO->getContractReferences());

        $contractReference = $documentDTO->getContractReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentDTO::class, $contractReference);
        $this->assertSame('CONTRACT-1', $contractReference->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $contractReference->getReferenceDate());
        $this->assertSame('20260601', $contractReference->getReferenceDate()->format('Ymd'));

        $contractReference = $documentDTO->getContractReferences()[1];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentDTO::class, $contractReference);
        $this->assertSame('CONTRACT-2', $contractReference->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $contractReference->getReferenceDate());
        $this->assertSame('20260602', $contractReference->getReferenceDate()->format('Ymd'));

        // Additional references

        $this->assertSame([], $documentDTO->getAdditionalReferences());

        // Invoice references

        $this->assertCount(2, $documentDTO->getInvoiceReferences());

        $invoiceReference = $documentDTO->getInvoiceReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentExtDTO::class, $invoiceReference);
        $this->assertSame('INVOICE-REF-1', $invoiceReference->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $invoiceReference->getReferenceDate());
        $this->assertSame('20260501', $invoiceReference->getReferenceDate()->format('Ymd'));
        $this->assertNull($invoiceReference->getTypeCode());
        $this->assertNull($invoiceReference->getReferenceTypeCode());
        $this->assertNull($invoiceReference->getDescription());
        $this->assertNull($invoiceReference->getAttachment());

        $invoiceReference = $documentDTO->getInvoiceReferences()[1];

        $this->assertInstanceOf(InvoiceSuiteReferenceDocumentExtDTO::class, $invoiceReference);
        $this->assertSame('INVOICE-REF-2', $invoiceReference->getReferenceNumber());
        $this->assertInstanceOf(DateTimeInterface::class, $invoiceReference->getReferenceDate());
        $this->assertSame('20260502', $invoiceReference->getReferenceDate()->format('Ymd'));
        $this->assertNull($invoiceReference->getTypeCode());
        $this->assertNull($invoiceReference->getReferenceTypeCode());
        $this->assertNull($invoiceReference->getDescription());
        $this->assertNull($invoiceReference->getAttachment());

        // Project references

        $this->assertSame([], $documentDTO->getProjectReferences());

        // Ultimate customer order references

        $this->assertSame([], $documentDTO->getUltimateCustomerOrderReferences());

        // Despatch advice references

        $this->assertSame([], $documentDTO->getDespatchAdviceReferences());

        // Receiving advice references

        $this->assertSame([], $documentDTO->getReceivingAdviceReferences());

        // Delivery note references

        $this->assertSame([], $documentDTO->getDeliveryNoteReferences());

        // Seller party

        $sellerParty = $documentDTO->getSellerParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $sellerParty);
        $this->assertSame(['Example Seller S.r.l.'], $sellerParty->getNames());
        $this->assertSame([], $sellerParty->getDescriptions());
        $this->assertSame([], $sellerParty->getRoleCodes());
        $this->assertSame([], $sellerParty->getIds());
        $this->assertSame([], $sellerParty->getGlobalIds());

        $this->assertCount(2, $sellerParty->getTaxRegistrations());

        $taxRegistration = $sellerParty->getTaxRegistrations()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('12345678901', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());

        $taxRegistration = $sellerParty->getTaxRegistrations()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('SELLERFISCAL01', $taxRegistration->getId());
        $this->assertSame('FC', $taxRegistration->getIdType());

        $this->assertCount(1, $sellerParty->getAddresses());

        $address = $sellerParty->getAddresses()[0];

        $this->assertInstanceOf(InvoiceSuiteAddressDTO::class, $address);
        $this->assertSame('Via Roma 1', $address->getAddressLine1());
        $this->assertNull($address->getAddressLine2());
        $this->assertNull($address->getAddressLine3());
        $this->assertSame('00100', $address->getPostcode());
        $this->assertSame('Roma', $address->getCity());
        $this->assertSame('IT', $address->getCountry());
        $this->assertSame('RM', $address->getSubDivision());
        $this->assertSame([], $sellerParty->getLegalOrganisations());

        $this->assertCount(1, $sellerParty->getContacts());

        $contact = $sellerParty->getContacts()[0];

        $this->assertInstanceOf(InvoiceSuiteContactDTO::class, $contact);
        $this->assertNull($contact->getPersonName());
        $this->assertNull($contact->getDepartmentName());
        $this->assertSame('06123456', $contact->getPhoneNumber());
        $this->assertSame('06654321', $contact->getFaxNumber());
        $this->assertSame('seller@example.it', $contact->getEmailAddress());
        $this->assertSame([], $sellerParty->getCommunications());

        // Buyer party

        $buyerParty = $documentDTO->getBuyerParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $buyerParty);
        $this->assertSame(['Example Buyer S.p.A.'], $buyerParty->getNames());
        $this->assertSame([], $buyerParty->getDescriptions());
        $this->assertSame([], $buyerParty->getRoleCodes());
        $this->assertSame([], $buyerParty->getIds());
        $this->assertSame([], $buyerParty->getGlobalIds());

        $this->assertCount(2, $buyerParty->getTaxRegistrations());

        $taxRegistration = $buyerParty->getTaxRegistrations()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('98765432109', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());

        $taxRegistration = $buyerParty->getTaxRegistrations()[1];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('BUYERFISCAL001', $taxRegistration->getId());
        $this->assertSame('FC', $taxRegistration->getIdType());

        $this->assertCount(1, $buyerParty->getAddresses());

        $address = $buyerParty->getAddresses()[0];

        $this->assertInstanceOf(InvoiceSuiteAddressDTO::class, $address);
        $this->assertSame('Via Milano 2', $address->getAddressLine1());
        $this->assertNull($address->getAddressLine2());
        $this->assertNull($address->getAddressLine3());
        $this->assertSame('20100', $address->getPostcode());
        $this->assertSame('Milano', $address->getCity());
        $this->assertSame('IT', $address->getCountry());
        $this->assertSame('MI', $address->getSubDivision());
        $this->assertSame([], $buyerParty->getLegalOrganisations());
        $this->assertSame([], $buyerParty->getContacts());

        $this->assertCount(1, $buyerParty->getCommunications());

        $communication = $buyerParty->getCommunications()[0];

        $this->assertInstanceOf(InvoiceSuiteCommunicationDTO::class, $communication);
        $this->assertSame('ABC1234', $communication->getId());
        $this->assertSame('CODICE_DESTINATARIO', $communication->getIdType());

        // Seller tax representative party

        $sellerTaxRepresentativeParty = $documentDTO->getSellerTaxRepresentativeParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $sellerTaxRepresentativeParty);
        $this->assertSame(['Tax Representative S.r.l.'], $sellerTaxRepresentativeParty->getNames());
        $this->assertSame([], $sellerTaxRepresentativeParty->getDescriptions());
        $this->assertSame([], $sellerTaxRepresentativeParty->getRoleCodes());
        $this->assertSame([], $sellerTaxRepresentativeParty->getIds());
        $this->assertSame([], $sellerTaxRepresentativeParty->getGlobalIds());

        $this->assertCount(1, $sellerTaxRepresentativeParty->getTaxRegistrations());

        $taxRegistration = $sellerTaxRepresentativeParty->getTaxRegistrations()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $taxRegistration);
        $this->assertSame('11111111111', $taxRegistration->getId());
        $this->assertSame('VA', $taxRegistration->getIdType());
        $this->assertSame([], $sellerTaxRepresentativeParty->getAddresses());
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
        $this->assertSame([], $payeeParty->getNames());
        $this->assertSame([], $payeeParty->getDescriptions());
        $this->assertSame([], $payeeParty->getRoleCodes());
        $this->assertSame([], $payeeParty->getIds());
        $this->assertSame([], $payeeParty->getGlobalIds());
        $this->assertSame([], $payeeParty->getTaxRegistrations());
        $this->assertSame([], $payeeParty->getAddresses());
        $this->assertSame([], $payeeParty->getLegalOrganisations());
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

        $this->assertCount(1, $documentDTO->getPaymentMeans());

        $paymentMean = $documentDTO->getPaymentMeans()[0];

        $this->assertInstanceOf(InvoiceSuitePaymentMeanDTO::class, $paymentMean);
        $this->assertSame('MP05', $paymentMean->getTypeCode());
        $this->assertSame('Example Bank', $paymentMean->getName());
        $this->assertNull($paymentMean->getFinancialCardId());
        $this->assertSame('Example Seller S.r.l.', $paymentMean->getFinancialCardHolder());
        $this->assertNull($paymentMean->getBuyerIban());
        $this->assertSame('IT60X0542811101000000123456', $paymentMean->getPayeeIban());
        $this->assertSame('Example Seller S.r.l.', $paymentMean->getPayeeAccountName());
        $this->assertNull($paymentMean->getPayeeProprietaryId());
        $this->assertSame('BCITITMM', $paymentMean->getPayeeBic());
        $this->assertSame('PAYMENT-REF-1', $paymentMean->getPaymentReference());
        $this->assertNull($paymentMean->getMandate());
        $this->assertNull($paymentMean->getBuyerAccountName());

        // Payment terms

        $this->assertCount(1, $documentDTO->getPaymentTerms());

        $paymentTerm = $documentDTO->getPaymentTerms()[0];

        $this->assertInstanceOf(InvoiceSuitePaymentTermDTO::class, $paymentTerm);
        $this->assertSame('TP01', $paymentTerm->getDescription());
        $this->assertInstanceOf(DateTimeInterface::class, $paymentTerm->getDueDate());
        $this->assertSame('20260817', $paymentTerm->getDueDate()->format('Ymd'));

        $this->assertCount(1, $paymentTerm->getDiscountTerms());

        $discountTerm = $paymentTerm->getDiscountTerms()[0];

        $this->assertInstanceOf(InvoiceSuitePaymentTermDiscountDTO::class, $discountTerm);
        $this->assertNull($discountTerm->getBaseAmount());
        $this->assertEqualsWithDelta(2.5, $discountTerm->getDiscountAmount(), PHP_FLOAT_EPSILON);
        $this->assertNull($discountTerm->getDiscountPercent());
        $this->assertInstanceOf(DateTimeInterface::class, $discountTerm->getBaseDate());
        $this->assertSame('20260801', $discountTerm->getBaseDate()->format('Ymd'));

        $period = $discountTerm->getPeriod();

        $this->assertInstanceOf(InvoiceSuitePeriodDTO::class, $period);
        $this->assertNull($period->getPeriod());
        $this->assertNull($period->getPeriodUnit());

        $this->assertCount(1, $paymentTerm->getPenaltyTerms());

        $penaltyTerm = $paymentTerm->getPenaltyTerms()[0];

        $this->assertInstanceOf(InvoiceSuitePaymentTermPenaltyDTO::class, $penaltyTerm);
        $this->assertNull($penaltyTerm->getBaseAmount());
        $this->assertEqualsWithDelta(5.0, $penaltyTerm->getPenaltyAmount(), PHP_FLOAT_EPSILON);
        $this->assertNull($penaltyTerm->getPenaltyPercent());
        $this->assertInstanceOf(DateTimeInterface::class, $penaltyTerm->getBaseDate());
        $this->assertSame('20260818', $penaltyTerm->getBaseDate()->format('Ymd'));

        $period = $penaltyTerm->getPeriod();

        $this->assertInstanceOf(InvoiceSuitePeriodDTO::class, $period);
        $this->assertNull($period->getPeriod());
        $this->assertNull($period->getPeriodUnit());
        $this->assertNull($paymentTerm->getMandate());

        // Creditor references

        $this->assertSame([], $documentDTO->getCreditorReferences());

        // Payment references

        $this->assertCount(1, $documentDTO->getPaymentReferences());

        $paymentReference = $documentDTO->getPaymentReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $paymentReference);
        $this->assertSame('PAYMENT-REF-1', $paymentReference->getId());
        $this->assertNull($paymentReference->getIdType());

        // Buyer references

        $this->assertCount(1, $documentDTO->getBuyerReferences());

        $buyerReference = $documentDTO->getBuyerReferences()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $buyerReference);
        $this->assertNull($buyerReference->getId());
        $this->assertNull($buyerReference->getIdType());

        // Positions

        $this->assertCount(2, $documentDTO->getPositions());

        $position = $documentDTO->getPositions()[0];

        $this->assertInstanceOf(InvoiceSuiteDocumentPositionDTO::class, $position);
        $this->assertSame('1', $position->getLineId());
        $this->assertNull($position->getParentLineId());
        $this->assertNull($position->getLineStatus());
        $this->assertNull($position->getLineStatusReason());
        $this->assertSame([], $position->getNote());

        $product = $position->getProduct();

        $this->assertInstanceOf(InvoiceSuiteProductDTO::class, $product);
        $this->assertSame('PRODUCT-1', $product->getId());
        $this->assertSame('Consulting service', $product->getName());
        $this->assertSame('Consulting service', $product->getDescription());
        $this->assertNull($product->getSellerId());
        $this->assertNull($product->getBuyerId());

        $globalId = $product->getGlobalId();

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertNull($globalId->getId());
        $this->assertNull($globalId->getIdType());
        $this->assertSame('INTERNAL', $product->getIndustryId());
        $this->assertNull($product->getModelId());
        $this->assertNull($product->getBatchId());
        $this->assertNull($product->getBrandName());
        $this->assertNull($product->getModelName());
        $this->assertNull($product->getOriginTradeCountry());
        $this->assertSame([], $product->getCharacteristics());
        $this->assertSame([], $product->getClassifications());
        $this->assertSame([], $product->getReferenceProducts());
        $this->assertSame([], $position->getSellerOrderReferences());
        $this->assertSame([], $position->getBuyerOrderReferences());
        $this->assertSame([], $position->getQuotationReferences());
        $this->assertSame([], $position->getContractReferences());
        $this->assertSame([], $position->getAdditionalReferences());
        $this->assertSame([], $position->getUltimateCustomerOrderReferences());
        $this->assertSame([], $position->getDespatchAdviceReferences());
        $this->assertSame([], $position->getReceivingAdviceReferences());
        $this->assertSame([], $position->getDeliveryNoteReferences());
        $this->assertSame([], $position->getInvoiceReferences());
        $this->assertSame([], $position->getAdditionalObjectReferences());
        $this->assertNull($position->getGrossPrice());

        $netPrice = $position->getNetPrice();

        $this->assertInstanceOf(InvoiceSuitePriceNetDTO::class, $netPrice);
        $this->assertEqualsWithDelta(100.123456, $netPrice->getAmount(), PHP_FLOAT_EPSILON);

        $priceQuantity = $netPrice->getPriceQuantity();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $priceQuantity);
        $this->assertEqualsWithDelta(1.0, $priceQuantity->getQuantity(), PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $priceQuantity->getQuantityUnit());

        $this->assertCount(1, $netPrice->getTaxes());

        $tax = $netPrice->getTaxes()[0];

        $this->assertInstanceOf(InvoiceSuiteTaxDTO::class, $tax);
        $this->assertSame('VAT', $tax->getCategory());
        $this->assertNull($tax->getType());
        $this->assertNull($tax->getBasisAmount());
        $this->assertEqualsWithDelta(22.03, $tax->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.0, $tax->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertNull($tax->getExemptionReason());
        $this->assertNull($tax->getExemptionReasonCode());
        $this->assertNull($tax->getDueDate());
        $this->assertNull($tax->getDueCode());

        $quantityBilled = $position->getQuantityBilled();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $quantityBilled);
        $this->assertEqualsWithDelta(1.0, $quantityBilled->getQuantity(), PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $quantityBilled->getQuantityUnit());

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
        $this->assertSame('20260701', $billingPeriod->getStartDate()->format('Ymd'));
        $this->assertInstanceOf(DateTimeInterface::class, $billingPeriod->getEndDate());
        $this->assertSame('20260715', $billingPeriod->getEndDate()->format('Ymd'));
        $this->assertNull($billingPeriod->getDescription());
        $this->assertSame([], $position->getPostingReferences());

        $this->assertCount(1, $position->getTaxes());

        $tax = $position->getTaxes()[0];

        $this->assertInstanceOf(InvoiceSuiteTaxDTO::class, $tax);
        $this->assertSame('VAT', $tax->getCategory());
        $this->assertNull($tax->getType());
        $this->assertNull($tax->getBasisAmount());
        $this->assertEqualsWithDelta(22.03, $tax->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.0, $tax->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertNull($tax->getExemptionReason());
        $this->assertNull($tax->getExemptionReasonCode());
        $this->assertNull($tax->getDueDate());
        $this->assertNull($tax->getDueCode());

        $this->assertCount(1, $position->getAllowanceCharges());

        $allowanceCharge = $position->getAllowanceCharges()[0];

        $this->assertInstanceOf(InvoiceSuiteAllowanceChargeDTO::class, $allowanceCharge);
        $this->assertFalse($allowanceCharge->getChargeIndicator());
        $this->assertEqualsWithDelta(1.123456, $allowanceCharge->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertNull($allowanceCharge->getBaseAmount());
        $this->assertEqualsWithDelta(1.5, $allowanceCharge->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertNull($allowanceCharge->getTaxCategory());
        $this->assertNull($allowanceCharge->getTaxType());
        $this->assertNull($allowanceCharge->getTaxPercent());
        $this->assertNull($allowanceCharge->getReason());
        $this->assertNull($allowanceCharge->getReasonCode());

        $summation = $position->getSummation();

        $this->assertInstanceOf(InvoiceSuitesummationLineDTO::class, $summation);
        $this->assertEqualsWithDelta(100.123456, $summation->getNetAmount(), PHP_FLOAT_EPSILON);
        $this->assertNull($summation->getChargeTotalAmount());
        $this->assertEqualsWithDelta(1.123456, $summation->getDiscountTotalAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.03, $summation->getTaxTotalAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(122.153456, $summation->getGrossAmount(), PHP_FLOAT_EPSILON);

        $position = $documentDTO->getPositions()[1];

        $this->assertInstanceOf(InvoiceSuiteDocumentPositionDTO::class, $position);
        $this->assertSame('2', $position->getLineId());
        $this->assertNull($position->getParentLineId());
        $this->assertNull($position->getLineStatus());
        $this->assertNull($position->getLineStatusReason());
        $this->assertSame([], $position->getNote());

        $product = $position->getProduct();

        $this->assertInstanceOf(InvoiceSuiteProductDTO::class, $product);
        $this->assertSame('PRODUCT-2', $product->getId());
        $this->assertSame('PRODUCT-2', $product->getName());
        $this->assertSame('PRODUCT-2', $product->getDescription());
        $this->assertNull($product->getSellerId());
        $this->assertNull($product->getBuyerId());

        $globalId = $product->getGlobalId();

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $globalId);
        $this->assertNull($globalId->getId());
        $this->assertNull($globalId->getIdType());
        $this->assertSame('INTERNO', $product->getIndustryId());
        $this->assertNull($product->getModelId());
        $this->assertNull($product->getBatchId());
        $this->assertNull($product->getBrandName());
        $this->assertNull($product->getModelName());
        $this->assertNull($product->getOriginTradeCountry());
        $this->assertSame([], $product->getCharacteristics());
        $this->assertSame([], $product->getClassifications());
        $this->assertSame([], $product->getReferenceProducts());
        $this->assertSame([], $position->getSellerOrderReferences());
        $this->assertSame([], $position->getBuyerOrderReferences());
        $this->assertSame([], $position->getQuotationReferences());
        $this->assertSame([], $position->getContractReferences());
        $this->assertSame([], $position->getAdditionalReferences());
        $this->assertSame([], $position->getUltimateCustomerOrderReferences());
        $this->assertSame([], $position->getDespatchAdviceReferences());
        $this->assertSame([], $position->getReceivingAdviceReferences());
        $this->assertSame([], $position->getDeliveryNoteReferences());
        $this->assertSame([], $position->getInvoiceReferences());
        $this->assertSame([], $position->getAdditionalObjectReferences());
        $this->assertNull($position->getGrossPrice());

        $netPrice = $position->getNetPrice();

        $this->assertInstanceOf(InvoiceSuitePriceNetDTO::class, $netPrice);
        $this->assertEqualsWithDelta(100.0, $netPrice->getAmount(), PHP_FLOAT_EPSILON);

        $priceQuantity = $netPrice->getPriceQuantity();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $priceQuantity);
        $this->assertEqualsWithDelta(1.0, $priceQuantity->getQuantity(), PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $priceQuantity->getQuantityUnit());

        $this->assertCount(1, $netPrice->getTaxes());

        $tax = $netPrice->getTaxes()[0];

        $this->assertInstanceOf(InvoiceSuiteTaxDTO::class, $tax);
        $this->assertSame('VAT', $tax->getCategory());
        $this->assertNull($tax->getType());
        $this->assertNull($tax->getBasisAmount());
        $this->assertEqualsWithDelta(22.0, $tax->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.0, $tax->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertNull($tax->getExemptionReason());
        $this->assertNull($tax->getExemptionReasonCode());
        $this->assertNull($tax->getDueDate());
        $this->assertNull($tax->getDueCode());

        $quantityBilled = $position->getQuantityBilled();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $quantityBilled);
        $this->assertEqualsWithDelta(1.0, $quantityBilled->getQuantity(), PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $quantityBilled->getQuantityUnit());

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
        $this->assertSame([], $position->getBillingPeriods());
        $this->assertSame([], $position->getPostingReferences());

        $this->assertCount(1, $position->getTaxes());

        $tax = $position->getTaxes()[0];

        $this->assertInstanceOf(InvoiceSuiteTaxDTO::class, $tax);
        $this->assertSame('VAT', $tax->getCategory());
        $this->assertNull($tax->getType());
        $this->assertNull($tax->getBasisAmount());
        $this->assertEqualsWithDelta(22.0, $tax->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.0, $tax->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertNull($tax->getExemptionReason());
        $this->assertNull($tax->getExemptionReasonCode());
        $this->assertNull($tax->getDueDate());
        $this->assertNull($tax->getDueCode());
        $this->assertSame([], $position->getAllowanceCharges());

        $summation = $position->getSummation();

        $this->assertInstanceOf(InvoiceSuitesummationLineDTO::class, $summation);
        $this->assertEqualsWithDelta(100.0, $summation->getNetAmount(), PHP_FLOAT_EPSILON);
        $this->assertNull($summation->getChargeTotalAmount());
        $this->assertNull($summation->getDiscountTotalAmount());
        $this->assertEqualsWithDelta(22.0, $summation->getTaxTotalAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(122.0, $summation->getGrossAmount(), PHP_FLOAT_EPSILON);

        // Delivery terms

        $this->assertCount(1, $documentDTO->getDeliveryTerms());

        $deliveryTerm = $documentDTO->getDeliveryTerms()[0];

        $this->assertInstanceOf(InvoiceSuiteIdDTO::class, $deliveryTerm);
        $this->assertNull($deliveryTerm->getId());
        $this->assertNull($deliveryTerm->getIdType());

        // Taxes

        $this->assertCount(1, $documentDTO->getTaxes());

        $tax = $documentDTO->getTaxes()[0];

        $this->assertInstanceOf(InvoiceSuiteTaxDTO::class, $tax);
        $this->assertSame('VAT', $tax->getCategory());
        $this->assertSame('I', $tax->getType());
        $this->assertEqualsWithDelta(200.12, $tax->getBasisAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(44.03, $tax->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.0, $tax->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertNull($tax->getExemptionReason());
        $this->assertNull($tax->getExemptionReasonCode());
        $this->assertNull($tax->getDueDate());
        $this->assertNull($tax->getDueCode());

        // Allowance charges

        $this->assertSame([], $documentDTO->getAllowanceCharges());

        // Service charges

        $this->assertSame([], $documentDTO->getServiceCharges());

        // Summations

        $this->assertCount(1, $documentDTO->getSummations());

        $summation = $documentDTO->getSummations()[0];

        $this->assertInstanceOf(InvoiceSuiteSummationDTO::class, $summation);
        $this->assertEqualsWithDelta(200.12, $summation->getNetAmount(), PHP_FLOAT_EPSILON);
        $this->assertNull($summation->getChargeTotalAmount());
        $this->assertNull($summation->getDiscountTotalAmount());
        $this->assertEqualsWithDelta(200.12, $summation->getTaxBasisAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(44.03, $summation->getTaxTotalAmount(), PHP_FLOAT_EPSILON);
        $this->assertNull($summation->getTaxTotalAmount2());
        $this->assertEqualsWithDelta(244.15, $summation->getGrossAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(244.15, $summation->getDueAmount(), PHP_FLOAT_EPSILON);
        $this->assertNull($summation->getPrepaidAmount());
        $this->assertSame(0.0, $summation->getRoungingAmount());

        // Specified advance payments

        $this->assertSame([], $documentDTO->getSpecifiedAdvancePayments());
    }

    public function testCopyToBuilder(): void
    {
        $builder = static::$document->copyToBuilder();

        $this->assertInstanceOf(InvoiceSuiteDocumentBuilder::class, $builder);
        $this->assertSame('fatturapa', $builder->getCurrentDocumentFormatProvider()->getUniqueId());
    }

    public function testUnsupportedIteratorsReturnFalse(): void
    {
        $this->assertFalse(static::$document->firstDocumentBillingPeriod());
        $this->assertFalse(static::$document->nextDocumentBillingPeriod());
        $this->assertFalse(static::$document->firstDocumentPostingReference());
        $this->assertFalse(static::$document->nextDocumentPostingReference());
        $this->assertFalse(static::$document->firstDocumentSellerOrderReference());
        $this->assertFalse(static::$document->nextDocumentSellerOrderReference());
        $this->assertFalse(static::$document->firstDocumentQuotationReference());
        $this->assertFalse(static::$document->nextDocumentQuotationReference());
        $this->assertFalse(static::$document->firstDocumentAdditionalReference());
        $this->assertFalse(static::$document->nextDocumentAdditionalReference());
        $this->assertFalse(static::$document->firstDocumentProjectReference());
        $this->assertFalse(static::$document->nextDocumentProjectReference());
        $this->assertFalse(static::$document->firstDocumentUltimateCustomerOrderReference());
        $this->assertFalse(static::$document->nextDocumentUltimateCustomerOrderReference());
        $this->assertFalse(static::$document->firstDocumentDespatchAdviceReference());
        $this->assertFalse(static::$document->nextDocumentDespatchAdviceReference());
        $this->assertFalse(static::$document->firstDocumentReceivingAdviceReference());
        $this->assertFalse(static::$document->nextDocumentReceivingAdviceReference());
        $this->assertFalse(static::$document->firstDocumentDeliveryNoteReference());
        $this->assertFalse(static::$document->nextDocumentDeliveryNoteReference());
        $this->assertFalse(static::$document->firstDocumentSellerId());
        $this->assertFalse(static::$document->nextDocumentSellerId());
        $this->assertFalse(static::$document->firstDocumentSellerGlobalId());
        $this->assertFalse(static::$document->nextDocumentSellerGlobalId());
        $this->assertFalse(static::$document->firstDocumentSellerLegalOrganisation());
        $this->assertFalse(static::$document->nextDocumentSellerLegalOrganisation());
        $this->assertFalse(static::$document->firstDocumentSellerCommunication());
        $this->assertFalse(static::$document->nextDocumentSellerCommunication());
        $this->assertFalse(static::$document->firstDocumentBuyerId());
        $this->assertFalse(static::$document->nextDocumentBuyerId());
        $this->assertFalse(static::$document->firstDocumentBuyerGlobalId());
        $this->assertFalse(static::$document->nextDocumentBuyerGlobalId());
        $this->assertFalse(static::$document->firstDocumentBuyerLegalOrganisation());
        $this->assertFalse(static::$document->nextDocumentBuyerLegalOrganisation());
        $this->assertFalse(static::$document->firstDocumentBuyerContact());
        $this->assertFalse(static::$document->nextDocumentBuyerContact());
        $this->assertFalse(static::$document->firstDocumentBuyerRequisitionerId());
        $this->assertFalse(static::$document->nextDocumentBuyerRequisitionerId());
        $this->assertFalse(static::$document->firstDocumentBuyerRequisitionerGlobalId());
        $this->assertFalse(static::$document->nextDocumentBuyerRequisitionerGlobalId());
        $this->assertFalse(static::$document->firstDocumentBuyerRequisitionerTaxRegistration());
        $this->assertFalse(static::$document->nextDocumentBuyerRequisitionerTaxRegistration());
        $this->assertFalse(static::$document->firstDocumentBuyerRequisitionerAddress());
        $this->assertFalse(static::$document->nextDocumentBuyerRequisitionerAddress());
        $this->assertFalse(static::$document->firstDocumentBuyerRequisitionerLegalOrganisation());
        $this->assertFalse(static::$document->nextDocumentBuyerRequisitionerLegalOrganisation());
        $this->assertFalse(static::$document->firstDocumentBuyerRequisitionerContact());
        $this->assertFalse(static::$document->nextDocumentBuyerRequisitionerContact());
        $this->assertFalse(static::$document->firstDocumentBuyerRequisitionerCommunication());
        $this->assertFalse(static::$document->nextDocumentBuyerRequisitionerCommunication());
        $this->assertFalse(static::$document->firstDocumentSellerTaxRepresentativeId());
        $this->assertFalse(static::$document->nextDocumentSellerTaxRepresentativeId());
        $this->assertFalse(static::$document->firstDocumentSellerTaxRepresentativeGlobalId());
        $this->assertFalse(static::$document->nextDocumentSellerTaxRepresentativeGlobalId());
        $this->assertFalse(static::$document->firstDocumentSellerTaxRepresentativeAddress());
        $this->assertFalse(static::$document->nextDocumentSellerTaxRepresentativeAddress());
        $this->assertFalse(static::$document->firstDocumentSellerTaxRepresentativeLegalOrganisation());
        $this->assertFalse(static::$document->nextDocumentSellerTaxRepresentativeLegalOrganisation());
        $this->assertFalse(static::$document->firstDocumentSellerTaxRepresentativeContact());
        $this->assertFalse(static::$document->nextDocumentSellerTaxRepresentativeContact());
        $this->assertFalse(static::$document->firstDocumentSellerTaxRepresentativeCommunication());
        $this->assertFalse(static::$document->nextDocumentSellerTaxRepresentativeCommunication());
        $this->assertFalse(static::$document->firstDocumentBuyerTaxRepresentativeId());
        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeId());
        $this->assertFalse(static::$document->firstDocumentBuyerTaxRepresentativeGlobalId());
        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeGlobalId());
        $this->assertFalse(static::$document->firstDocumentBuyerTaxRepresentativeTaxRegistration());
        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeTaxRegistration());
        $this->assertFalse(static::$document->firstDocumentBuyerTaxRepresentativeAddress());
        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeAddress());
        $this->assertFalse(static::$document->firstDocumentBuyerTaxRepresentativeLegalOrganisation());
        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeLegalOrganisation());
        $this->assertFalse(static::$document->firstDocumentBuyerTaxRepresentativeContact());
        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeContact());
        $this->assertFalse(static::$document->firstDocumentBuyerTaxRepresentativeCommunication());
        $this->assertFalse(static::$document->nextDocumentBuyerTaxRepresentativeCommunication());
        $this->assertFalse(static::$document->firstDocumentSalesAgentId());
        $this->assertFalse(static::$document->nextDocumentSalesAgentId());
        $this->assertFalse(static::$document->firstDocumentSalesAgentGlobalId());
        $this->assertFalse(static::$document->nextDocumentSalesAgentGlobalId());
        $this->assertFalse(static::$document->firstDocumentSalesAgentTaxRegistration());
        $this->assertFalse(static::$document->nextDocumentSalesAgentTaxRegistration());
        $this->assertFalse(static::$document->firstDocumentSalesAgentAddress());
        $this->assertFalse(static::$document->nextDocumentSalesAgentAddress());
        $this->assertFalse(static::$document->firstDocumentSalesAgentLegalOrganisation());
        $this->assertFalse(static::$document->nextDocumentSalesAgentLegalOrganisation());
        $this->assertFalse(static::$document->firstDocumentSalesAgentContact());
        $this->assertFalse(static::$document->nextDocumentSalesAgentContact());
        $this->assertFalse(static::$document->firstDocumentSalesAgentCommunication());
        $this->assertFalse(static::$document->nextDocumentSalesAgentCommunication());
        $this->assertFalse(static::$document->firstDocumentBuyerAgentId());
        $this->assertFalse(static::$document->nextDocumentBuyerAgentId());
        $this->assertFalse(static::$document->firstDocumentBuyerAgentGlobalId());
        $this->assertFalse(static::$document->nextDocumentBuyerAgentGlobalId());
        $this->assertFalse(static::$document->firstDocumentBuyerAgentTaxRegistration());
        $this->assertFalse(static::$document->nextDocumentBuyerAgentTaxRegistration());
        $this->assertFalse(static::$document->firstDocumentBuyerAgentAddress());
        $this->assertFalse(static::$document->nextDocumentBuyerAgentAddress());
        $this->assertFalse(static::$document->firstDocumentBuyerAgentLegalOrganisation());
        $this->assertFalse(static::$document->nextDocumentBuyerAgentLegalOrganisation());
        $this->assertFalse(static::$document->firstDocumentBuyerAgentContact());
        $this->assertFalse(static::$document->nextDocumentBuyerAgentContact());
        $this->assertFalse(static::$document->firstDocumentBuyerAgentCommunication());
        $this->assertFalse(static::$document->nextDocumentBuyerAgentCommunication());
        $this->assertFalse(static::$document->firstDocumentProductEndUserId());
        $this->assertFalse(static::$document->nextDocumentProductEndUserId());
        $this->assertFalse(static::$document->firstDocumentProductEndUserGlobalId());
        $this->assertFalse(static::$document->nextDocumentProductEndUserGlobalId());
        $this->assertFalse(static::$document->firstDocumentProductEndUserTaxRegistration());
        $this->assertFalse(static::$document->nextDocumentProductEndUserTaxRegistration());
        $this->assertFalse(static::$document->firstDocumentProductEndUserAddress());
        $this->assertFalse(static::$document->nextDocumentProductEndUserAddress());
        $this->assertFalse(static::$document->firstDocumentProductEndUserLegalOrganisation());
        $this->assertFalse(static::$document->nextDocumentProductEndUserLegalOrganisation());
        $this->assertFalse(static::$document->firstDocumentProductEndUserContact());
        $this->assertFalse(static::$document->nextDocumentProductEndUserContact());
        $this->assertFalse(static::$document->firstDocumentProductEndUserCommunication());
        $this->assertFalse(static::$document->nextDocumentProductEndUserCommunication());
        $this->assertFalse(static::$document->firstDocumentShipToId());
        $this->assertFalse(static::$document->nextDocumentShipToId());
        $this->assertFalse(static::$document->firstDocumentShipToGlobalId());
        $this->assertFalse(static::$document->nextDocumentShipToGlobalId());
        $this->assertFalse(static::$document->firstDocumentShipToTaxRegistration());
        $this->assertFalse(static::$document->nextDocumentShipToTaxRegistration());
        $this->assertFalse(static::$document->firstDocumentShipToAddress());
        $this->assertFalse(static::$document->nextDocumentShipToAddress());
        $this->assertFalse(static::$document->firstDocumentShipToLegalOrganisation());
        $this->assertFalse(static::$document->nextDocumentShipToLegalOrganisation());
        $this->assertFalse(static::$document->firstDocumentShipToContact());
        $this->assertFalse(static::$document->nextDocumentShipToContact());
        $this->assertFalse(static::$document->firstDocumentShipToCommunication());
        $this->assertFalse(static::$document->nextDocumentShipToCommunication());
        $this->assertFalse(static::$document->firstDocumentUltimateShipToId());
        $this->assertFalse(static::$document->nextDocumentUltimateShipToId());
        $this->assertFalse(static::$document->firstDocumentUltimateShipToGlobalId());
        $this->assertFalse(static::$document->nextDocumentUltimateShipToGlobalId());
        $this->assertFalse(static::$document->firstDocumentUltimateShipToTaxRegistration());
        $this->assertFalse(static::$document->nextDocumentUltimateShipToTaxRegistration());
        $this->assertFalse(static::$document->firstDocumentUltimateShipToAddress());
        $this->assertFalse(static::$document->nextDocumentUltimateShipToAddress());
        $this->assertFalse(static::$document->firstDocumentUltimateShipToLegalOrganisation());
        $this->assertFalse(static::$document->nextDocumentUltimateShipToLegalOrganisation());
        $this->assertFalse(static::$document->firstDocumentUltimateShipToContact());
        $this->assertFalse(static::$document->nextDocumentUltimateShipToContact());
        $this->assertFalse(static::$document->firstDocumentUltimateShipToCommunication());
        $this->assertFalse(static::$document->nextDocumentUltimateShipToCommunication());
        $this->assertFalse(static::$document->firstDocumentShipFromId());
        $this->assertFalse(static::$document->nextDocumentShipFromId());
        $this->assertFalse(static::$document->firstDocumentShipFromGlobalId());
        $this->assertFalse(static::$document->nextDocumentShipFromGlobalId());
        $this->assertFalse(static::$document->firstDocumentShipFromTaxRegistration());
        $this->assertFalse(static::$document->nextDocumentShipFromTaxRegistration());
        $this->assertFalse(static::$document->firstDocumentShipFromAddress());
        $this->assertFalse(static::$document->nextDocumentShipFromAddress());
        $this->assertFalse(static::$document->firstDocumentShipFromLegalOrganisation());
        $this->assertFalse(static::$document->nextDocumentShipFromLegalOrganisation());
        $this->assertFalse(static::$document->firstDocumentShipFromContact());
        $this->assertFalse(static::$document->nextDocumentShipFromContact());
        $this->assertFalse(static::$document->firstDocumentShipFromCommunication());
        $this->assertFalse(static::$document->nextDocumentShipFromCommunication());
        $this->assertFalse(static::$document->firstDocumentInvoicerId());
        $this->assertFalse(static::$document->nextDocumentInvoicerId());
        $this->assertFalse(static::$document->firstDocumentInvoicerGlobalId());
        $this->assertFalse(static::$document->nextDocumentInvoicerGlobalId());
        $this->assertFalse(static::$document->firstDocumentInvoicerTaxRegistration());
        $this->assertFalse(static::$document->nextDocumentInvoicerTaxRegistration());
        $this->assertFalse(static::$document->firstDocumentInvoicerAddress());
        $this->assertFalse(static::$document->nextDocumentInvoicerAddress());
        $this->assertFalse(static::$document->firstDocumentInvoicerLegalOrganisation());
        $this->assertFalse(static::$document->nextDocumentInvoicerLegalOrganisation());
        $this->assertFalse(static::$document->firstDocumentInvoicerContact());
        $this->assertFalse(static::$document->nextDocumentInvoicerContact());
        $this->assertFalse(static::$document->firstDocumentInvoicerCommunication());
        $this->assertFalse(static::$document->nextDocumentInvoicerCommunication());
        $this->assertFalse(static::$document->firstDocumentInvoiceeId());
        $this->assertFalse(static::$document->nextDocumentInvoiceeId());
        $this->assertFalse(static::$document->firstDocumentInvoiceeGlobalId());
        $this->assertFalse(static::$document->nextDocumentInvoiceeGlobalId());
        $this->assertFalse(static::$document->firstDocumentInvoiceeTaxRegistration());
        $this->assertFalse(static::$document->nextDocumentInvoiceeTaxRegistration());
        $this->assertFalse(static::$document->firstDocumentInvoiceeAddress());
        $this->assertFalse(static::$document->nextDocumentInvoiceeAddress());
        $this->assertFalse(static::$document->firstDocumentInvoiceeLegalOrganisation());
        $this->assertFalse(static::$document->nextDocumentInvoiceeLegalOrganisation());
        $this->assertFalse(static::$document->firstDocumentInvoiceeContact());
        $this->assertFalse(static::$document->nextDocumentInvoiceeContact());
        $this->assertFalse(static::$document->firstDocumentInvoiceeCommunication());
        $this->assertFalse(static::$document->nextDocumentInvoiceeCommunication());
        $this->assertFalse(static::$document->firstDocumentPayeeId());
        $this->assertFalse(static::$document->nextDocumentPayeeId());
        $this->assertFalse(static::$document->firstDocumentPayeeGlobalId());
        $this->assertFalse(static::$document->nextDocumentPayeeGlobalId());
        $this->assertFalse(static::$document->firstDocumentPayeeTaxRegistration());
        $this->assertFalse(static::$document->nextDocumentPayeeTaxRegistration());
        $this->assertFalse(static::$document->firstDocumentPayeeAddress());
        $this->assertFalse(static::$document->nextDocumentPayeeAddress());
        $this->assertFalse(static::$document->firstDocumentPayeeLegalOrganisation());
        $this->assertFalse(static::$document->nextDocumentPayeeLegalOrganisation());
        $this->assertFalse(static::$document->firstDocumentPayeeContact());
        $this->assertFalse(static::$document->nextDocumentPayeeContact());
        $this->assertFalse(static::$document->firstDocumentPayeeCommunication());
        $this->assertFalse(static::$document->nextDocumentPayeeCommunication());
        $this->assertFalse(static::$document->firstDocumentPayerId());
        $this->assertFalse(static::$document->nextDocumentPayerId());
        $this->assertFalse(static::$document->firstDocumentPayerGlobalId());
        $this->assertFalse(static::$document->nextDocumentPayerGlobalId());
        $this->assertFalse(static::$document->firstDocumentPayerTaxRegistration());
        $this->assertFalse(static::$document->nextDocumentPayerTaxRegistration());
        $this->assertFalse(static::$document->firstDocumentPayerAddress());
        $this->assertFalse(static::$document->nextDocumentPayerAddress());
        $this->assertFalse(static::$document->firstDocumentPayerLegalOrganisation());
        $this->assertFalse(static::$document->nextDocumentPayerLegalOrganisation());
        $this->assertFalse(static::$document->firstDocumentPayerContact());
        $this->assertFalse(static::$document->nextDocumentPayerContact());
        $this->assertFalse(static::$document->firstDocumentPayerCommunication());
        $this->assertFalse(static::$document->nextDocumentPayerCommunication());
        $this->assertFalse(static::$document->firstDocumentPaymentCreditorReferenceID());
        $this->assertFalse(static::$document->nextDocumentPaymentCreditorReferenceID());
        $this->assertFalse(static::$document->firstDocumentAllowanceCharge());
        $this->assertFalse(static::$document->nextDocumentAllowanceCharge());
        $this->assertFalse(static::$document->firstDocumentLogisticServiceCharge());
        $this->assertFalse(static::$document->nextDocumentLogisticServiceCharge());
        $this->assertFalse(static::$document->firstDocumentSpecifiedAdvancePayment());
        $this->assertFalse(static::$document->nextDocumentSpecifiedAdvancePayment());
        $this->assertFalse(static::$document->firstDocumentPositionNote());
        $this->assertFalse(static::$document->nextDocumentPositionNote());
        $this->assertFalse(static::$document->firstDocumentPositionProductCharacteristic());
        $this->assertFalse(static::$document->nextDocumentPositionProductCharacteristic());
        $this->assertFalse(static::$document->firstDocumentPositionProductClassification());
        $this->assertFalse(static::$document->nextDocumentPositionProductClassification());
        $this->assertFalse(static::$document->firstDocumentPositionReferencedProduct());
        $this->assertFalse(static::$document->nextDocumentPositionReferencedProduct());
        $this->assertFalse(static::$document->firstDocumentPositionSellerOrderReference());
        $this->assertFalse(static::$document->nextDocumentPositionSellerOrderReference());
        $this->assertFalse(static::$document->firstDocumentPositionBuyerOrderReference());
        $this->assertFalse(static::$document->nextDocumentPositionBuyerOrderReference());
        $this->assertFalse(static::$document->firstDocumentPositionQuotationReference());
        $this->assertFalse(static::$document->nextDocumentPositionQuotationReference());
        $this->assertFalse(static::$document->firstDocumentPositionContractReference());
        $this->assertFalse(static::$document->nextDocumentPositionContractReference());
        $this->assertFalse(static::$document->firstDocumentPositionAdditionalReference());
        $this->assertFalse(static::$document->nextDocumentPositionAdditionalReference());
        $this->assertFalse(static::$document->firstDocumentPositionUltimateCustomerOrderReference());
        $this->assertFalse(static::$document->nextDocumentPositionUltimateCustomerOrderReference());
        $this->assertFalse(static::$document->firstDocumentPositionDespatchAdviceReference());
        $this->assertFalse(static::$document->nextDocumentPositionDespatchAdviceReference());
        $this->assertFalse(static::$document->firstDocumentPositionReceivingAdviceReference());
        $this->assertFalse(static::$document->nextDocumentPositionReceivingAdviceReference());
        $this->assertFalse(static::$document->firstDocumentPositionDeliveryNoteReference());
        $this->assertFalse(static::$document->nextDocumentPositionDeliveryNoteReference());
        $this->assertFalse(static::$document->firstDocumentPositionInvoiceReference());
        $this->assertFalse(static::$document->nextDocumentPositionInvoiceReference());
        $this->assertFalse(static::$document->firstDocumentPositionAdditionalObjectReference());
        $this->assertFalse(static::$document->nextDocumentPositionAdditionalObjectReference());
        $this->assertFalse(static::$document->firstDcumentPositionGrossPrice());
        $this->assertFalse(static::$document->firstDocumentPositionGrossPriceAllowanceCharge());
        $this->assertFalse(static::$document->nextDocumentPositionGrossPriceAllowanceCharge());
        $this->assertFalse(static::$document->firstDocumentPositionBuyerRequisitionerId());
        $this->assertFalse(static::$document->nextDocumentPositionBuyerRequisitionerId());
        $this->assertFalse(static::$document->firstDocumentPositionBuyerRequisitionerGlobalId());
        $this->assertFalse(static::$document->nextDocumentPositionBuyerRequisitionerGlobalId());
        $this->assertFalse(static::$document->firstDocumentPositionBuyerRequisitionerTaxRegistration());
        $this->assertFalse(static::$document->nextDocumentPositionBuyerRequisitionerTaxRegistration());
        $this->assertFalse(static::$document->firstDocumentPositionBuyerRequisitionerAddress());
        $this->assertFalse(static::$document->nextDocumentPositionBuyerRequisitionerAddress());
        $this->assertFalse(static::$document->firstDocumentPositionBuyerRequisitionerLegalOrganisation());
        $this->assertFalse(static::$document->nextDocumentPositionBuyerRequisitionerLegalOrganisation());
        $this->assertFalse(static::$document->firstDocumentPositionBuyerRequisitionerContact());
        $this->assertFalse(static::$document->nextDocumentPositionBuyerRequisitionerContact());
        $this->assertFalse(static::$document->firstDocumentPositionBuyerRequisitionerCommunication());
        $this->assertFalse(static::$document->nextDocumentPositionBuyerRequisitionerCommunication());
        $this->assertFalse(static::$document->firstDocumentPositionShipToId());
        $this->assertFalse(static::$document->nextDocumentPositionShipToId());
        $this->assertFalse(static::$document->firstDocumentPositionShipToGlobalId());
        $this->assertFalse(static::$document->nextDocumentPositionShipToGlobalId());
        $this->assertFalse(static::$document->firstDocumentPositionShipToTaxRegistration());
        $this->assertFalse(static::$document->nextDocumentPositionShipToTaxRegistration());
        $this->assertFalse(static::$document->firstDocumentPositionShipToAddress());
        $this->assertFalse(static::$document->nextDocumentPositionShipToAddress());
        $this->assertFalse(static::$document->firstDocumentPositionShipToLegalOrganisation());
        $this->assertFalse(static::$document->nextDocumentPositionShipToLegalOrganisation());
        $this->assertFalse(static::$document->firstDocumentPositionShipToContact());
        $this->assertFalse(static::$document->nextDocumentPositionShipToContact());
        $this->assertFalse(static::$document->firstDocumentPositionShipToCommunication());
        $this->assertFalse(static::$document->nextDocumentPositionShipToCommunication());
        $this->assertFalse(static::$document->firstDocumentPositionUltimateShipToId());
        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToId());
        $this->assertFalse(static::$document->firstDocumentPositionUltimateShipToGlobalId());
        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToGlobalId());
        $this->assertFalse(static::$document->firstDocumentPositionUltimateShipToTaxRegistration());
        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToTaxRegistration());
        $this->assertFalse(static::$document->firstDocumentPositionUltimateShipToAddress());
        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToAddress());
        $this->assertFalse(static::$document->firstDocumentPositionUltimateShipToLegalOrganisation());
        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToLegalOrganisation());
        $this->assertFalse(static::$document->firstDocumentPositionUltimateShipToContact());
        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToContact());
        $this->assertFalse(static::$document->firstDocumentPositionUltimateShipToCommunication());
        $this->assertFalse(static::$document->nextDocumentPositionUltimateShipToCommunication());
        $this->assertFalse(static::$document->firstDocumentPositionPostingReference());
        $this->assertFalse(static::$document->nextDocumentPositionPostingReference());
    }

    public function testUnsupportedGettersReturnDefaultValues(): void
    {
        $this->assertSame(
            static::$document,
            static::$document->getDocumentDescription(
                $documentDescription
            )
        );
        $this->assertNull($documentDescription);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentLanguage(
                $documentLanguage
            )
        );
        $this->assertNull($documentLanguage);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentCompleteDate(
                $documentCompleteDate
            )
        );
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentCompleteDate);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentTaxCurrency(
                $documentTaxCurrency
            )
        );
        $this->assertNull($documentTaxCurrency);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentIsCopy(
                $documentIsCopy
            )
        );
        $this->assertNull($documentIsCopy);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentIsTest(
                $documentIsTest
            )
        );
        $this->assertNull($documentIsTest);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBillingPeriod(
                $documentBillingPeriodStartDate,
                $documentBillingPeriodEndDate,
                $documentBillingPeriodDescription
            )
        );
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentBillingPeriodStartDate);
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentBillingPeriodEndDate);
        $this->assertNull($documentBillingPeriodDescription);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPostingReference(
                $documentPostingReferenceType,
                $documentPostingReferenceAccountId
            )
        );
        $this->assertNull($documentPostingReferenceType);
        $this->assertNull($documentPostingReferenceAccountId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSellerOrderReference(
                $documentSellerOrderReferenceReferenceNumber,
                $documentSellerOrderReferenceReferenceDate
            )
        );
        $this->assertNull($documentSellerOrderReferenceReferenceNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentSellerOrderReferenceReferenceDate);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentQuotationReference(
                $documentQuotationReferenceReferenceNumber,
                $documentQuotationReferenceReferenceDate
            )
        );
        $this->assertNull($documentQuotationReferenceReferenceNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentQuotationReferenceReferenceDate);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentAdditionalReference(
                $documentAdditionalReferenceReferenceNumber,
                $documentAdditionalReferenceReferenceDate,
                $documentAdditionalReferenceTypeCode,
                $documentAdditionalReferenceReferenceTypeCode,
                $documentAdditionalReferenceDescription,
                $documentAdditionalReferenceInvoiceSuiteAttachment
            )
        );
        $this->assertNull($documentAdditionalReferenceReferenceNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentAdditionalReferenceReferenceDate);
        $this->assertNull($documentAdditionalReferenceTypeCode);
        $this->assertNull($documentAdditionalReferenceReferenceTypeCode);
        $this->assertNull($documentAdditionalReferenceDescription);
        $this->assertNotInstanceOf(InvoiceSuiteAttachment::class, $documentAdditionalReferenceInvoiceSuiteAttachment);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentProjectReference(
                $documentProjectReferenceReferenceNumber,
                $documentProjectReferenceName
            )
        );
        $this->assertNull($documentProjectReferenceReferenceNumber);
        $this->assertNull($documentProjectReferenceName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentUltimateCustomerOrderReference(
                $documentUltimateCustomerOrderReferenceReferenceNumber,
                $documentUltimateCustomerOrderReferenceReferenceDate
            )
        );
        $this->assertNull($documentUltimateCustomerOrderReferenceReferenceNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentUltimateCustomerOrderReferenceReferenceDate);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentDespatchAdviceReference(
                $documentDespatchAdviceReferenceReferenceNumber,
                $documentDespatchAdviceReferenceReferenceDate
            )
        );
        $this->assertNull($documentDespatchAdviceReferenceReferenceNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentDespatchAdviceReferenceReferenceDate);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentReceivingAdviceReference(
                $documentReceivingAdviceReferenceReferenceNumber,
                $documentReceivingAdviceReferenceReferenceDate
            )
        );
        $this->assertNull($documentReceivingAdviceReferenceReferenceNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentReceivingAdviceReferenceReferenceDate);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentDeliveryNoteReference(
                $documentDeliveryNoteReferenceReferenceNumber,
                $documentDeliveryNoteReferenceReferenceDate
            )
        );
        $this->assertNull($documentDeliveryNoteReferenceReferenceNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentDeliveryNoteReferenceReferenceDate);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSupplyChainEvent(
                $documentSupplyChainEventDate
            )
        );
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentSupplyChainEventDate);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerReference(
                $documentBuyerReference
            )
        );
        $this->assertNull($documentBuyerReference);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentDeliveryTerms(
                $documentDeliveryTermsCode
            )
        );
        $this->assertNull($documentDeliveryTermsCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSellerId(
                $documentSellerId
            )
        );
        $this->assertNull($documentSellerId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSellerGlobalId(
                $documentSellerGlobalId,
                $documentSellerGlobalIdGlobalIdType
            )
        );
        $this->assertNull($documentSellerGlobalId);
        $this->assertNull($documentSellerGlobalIdGlobalIdType);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSellerLegalOrganisation(
                $documentSellerLegalOrganisationType,
                $documentSellerLegalOrganisationId,
                $documentSellerLegalOrganisationName
            )
        );
        $this->assertNull($documentSellerLegalOrganisationType);
        $this->assertNull($documentSellerLegalOrganisationId);
        $this->assertNull($documentSellerLegalOrganisationName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSellerCommunication(
                $documentSellerCommunicationType,
                $documentSellerCommunicationUri
            )
        );
        $this->assertNull($documentSellerCommunicationType);
        $this->assertNull($documentSellerCommunicationUri);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerId(
                $documentBuyerId
            )
        );
        $this->assertNull($documentBuyerId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerGlobalId(
                $documentBuyerGlobalId,
                $documentBuyerGlobalIdGlobalIdType
            )
        );
        $this->assertNull($documentBuyerGlobalId);
        $this->assertNull($documentBuyerGlobalIdGlobalIdType);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerLegalOrganisation(
                $documentBuyerLegalOrganisationType,
                $documentBuyerLegalOrganisationId,
                $documentBuyerLegalOrganisationName
            )
        );
        $this->assertNull($documentBuyerLegalOrganisationType);
        $this->assertNull($documentBuyerLegalOrganisationId);
        $this->assertNull($documentBuyerLegalOrganisationName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerContact(
                $documentBuyerContactPersonName,
                $documentBuyerContactDepartmentName,
                $documentBuyerContactPhoneNumber,
                $documentBuyerContactFaxNumber,
                $documentBuyerContactEmailAddress
            )
        );
        $this->assertNull($documentBuyerContactPersonName);
        $this->assertNull($documentBuyerContactDepartmentName);
        $this->assertNull($documentBuyerContactPhoneNumber);
        $this->assertNull($documentBuyerContactFaxNumber);
        $this->assertNull($documentBuyerContactEmailAddress);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerRequisitionerName(
                $documentBuyerRequisitionerName
            )
        );
        $this->assertNull($documentBuyerRequisitionerName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerRequisitionerDescription(
                $documentBuyerRequisitionerDescription
            )
        );
        $this->assertNull($documentBuyerRequisitionerDescription);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerRequisitionerRoleCode(
                $documentBuyerRequisitionerRoleCode
            )
        );
        $this->assertNull($documentBuyerRequisitionerRoleCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerRequisitionerId(
                $documentBuyerRequisitionerId
            )
        );
        $this->assertNull($documentBuyerRequisitionerId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerRequisitionerGlobalId(
                $documentBuyerRequisitionerGlobalIdGlobalId,
                $documentBuyerRequisitionerGlobalIdGlobalIdType
            )
        );
        $this->assertNull($documentBuyerRequisitionerGlobalIdGlobalId);
        $this->assertNull($documentBuyerRequisitionerGlobalIdGlobalIdType);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerRequisitionerTaxRegistration(
                $documentBuyerRequisitionerTaxRegistrationTaxRegistrationType,
                $documentBuyerRequisitionerTaxRegistrationTaxRegistrationId
            )
        );
        $this->assertNull($documentBuyerRequisitionerTaxRegistrationTaxRegistrationType);
        $this->assertNull($documentBuyerRequisitionerTaxRegistrationTaxRegistrationId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerRequisitionerAddress(
                $documentBuyerRequisitionerAddressAddressLine1,
                $documentBuyerRequisitionerAddressAddressLine2,
                $documentBuyerRequisitionerAddressAddressLine3,
                $documentBuyerRequisitionerAddressPostcode,
                $documentBuyerRequisitionerAddressCity,
                $documentBuyerRequisitionerAddressCountryId,
                $documentBuyerRequisitionerAddressSubDivision
            )
        );
        $this->assertNull($documentBuyerRequisitionerAddressAddressLine1);
        $this->assertNull($documentBuyerRequisitionerAddressAddressLine2);
        $this->assertNull($documentBuyerRequisitionerAddressAddressLine3);
        $this->assertNull($documentBuyerRequisitionerAddressPostcode);
        $this->assertNull($documentBuyerRequisitionerAddressCity);
        $this->assertNull($documentBuyerRequisitionerAddressCountryId);
        $this->assertNull($documentBuyerRequisitionerAddressSubDivision);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerRequisitionerLegalOrganisation(
                $documentBuyerRequisitionerLegalOrganisationType,
                $documentBuyerRequisitionerLegalOrganisationId,
                $documentBuyerRequisitionerLegalOrganisationName
            )
        );
        $this->assertNull($documentBuyerRequisitionerLegalOrganisationType);
        $this->assertNull($documentBuyerRequisitionerLegalOrganisationId);
        $this->assertNull($documentBuyerRequisitionerLegalOrganisationName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerRequisitionerContact(
                $documentBuyerRequisitionerContactPersonName,
                $documentBuyerRequisitionerContactDepartmentName,
                $documentBuyerRequisitionerContactPhoneNumber,
                $documentBuyerRequisitionerContactFaxNumber,
                $documentBuyerRequisitionerContactEmailAddress
            )
        );
        $this->assertNull($documentBuyerRequisitionerContactPersonName);
        $this->assertNull($documentBuyerRequisitionerContactDepartmentName);
        $this->assertNull($documentBuyerRequisitionerContactPhoneNumber);
        $this->assertNull($documentBuyerRequisitionerContactFaxNumber);
        $this->assertNull($documentBuyerRequisitionerContactEmailAddress);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerRequisitionerCommunication(
                $documentBuyerRequisitionerCommunicationType,
                $documentBuyerRequisitionerCommunicationUri
            )
        );
        $this->assertNull($documentBuyerRequisitionerCommunicationType);
        $this->assertNull($documentBuyerRequisitionerCommunicationUri);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSellerTaxRepresentativeId(
                $documentSellerTaxRepresentativeId
            )
        );
        $this->assertNull($documentSellerTaxRepresentativeId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSellerTaxRepresentativeGlobalId(
                $documentSellerTaxRepresentativeGlobalId,
                $documentSellerTaxRepresentativeGlobalIdGlobalIdType
            )
        );
        $this->assertNull($documentSellerTaxRepresentativeGlobalId);
        $this->assertNull($documentSellerTaxRepresentativeGlobalIdGlobalIdType);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSellerTaxRepresentativeAddress(
                $documentSellerTaxRepresentativeAddressAddressLine1,
                $documentSellerTaxRepresentativeAddressAddressLine2,
                $documentSellerTaxRepresentativeAddressAddressLine3,
                $documentSellerTaxRepresentativeAddressPostcode,
                $documentSellerTaxRepresentativeAddressCity,
                $documentSellerTaxRepresentativeAddressCountryId,
                $documentSellerTaxRepresentativeAddressSubDivision
            )
        );
        $this->assertNull($documentSellerTaxRepresentativeAddressAddressLine1);
        $this->assertNull($documentSellerTaxRepresentativeAddressAddressLine2);
        $this->assertNull($documentSellerTaxRepresentativeAddressAddressLine3);
        $this->assertNull($documentSellerTaxRepresentativeAddressPostcode);
        $this->assertNull($documentSellerTaxRepresentativeAddressCity);
        $this->assertNull($documentSellerTaxRepresentativeAddressCountryId);
        $this->assertNull($documentSellerTaxRepresentativeAddressSubDivision);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSellerTaxRepresentativeLegalOrganisation(
                $documentSellerTaxRepresentativeLegalOrganisationType,
                $documentSellerTaxRepresentativeLegalOrganisationId,
                $documentSellerTaxRepresentativeLegalOrganisationName
            )
        );
        $this->assertNull($documentSellerTaxRepresentativeLegalOrganisationType);
        $this->assertNull($documentSellerTaxRepresentativeLegalOrganisationId);
        $this->assertNull($documentSellerTaxRepresentativeLegalOrganisationName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSellerTaxRepresentativeContact(
                $documentSellerTaxRepresentativeContactPersonName,
                $documentSellerTaxRepresentativeContactDepartmentName,
                $documentSellerTaxRepresentativeContactPhoneNumber,
                $documentSellerTaxRepresentativeContactFaxNumber,
                $documentSellerTaxRepresentativeContactEmailAddress
            )
        );
        $this->assertNull($documentSellerTaxRepresentativeContactPersonName);
        $this->assertNull($documentSellerTaxRepresentativeContactDepartmentName);
        $this->assertNull($documentSellerTaxRepresentativeContactPhoneNumber);
        $this->assertNull($documentSellerTaxRepresentativeContactFaxNumber);
        $this->assertNull($documentSellerTaxRepresentativeContactEmailAddress);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSellerTaxRepresentativeCommunication(
                $documentSellerTaxRepresentativeCommunicationType,
                $documentSellerTaxRepresentativeCommunicationUri
            )
        );
        $this->assertNull($documentSellerTaxRepresentativeCommunicationType);
        $this->assertNull($documentSellerTaxRepresentativeCommunicationUri);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerTaxRepresentativeName(
                $documentBuyerTaxRepresentativeName
            )
        );
        $this->assertNull($documentBuyerTaxRepresentativeName);

        // Description

        static::$document->getDocumentBuyerTaxRepresentativeDescription($documentBuyerTaxRepresentativeDescription);

        $this->assertNull($documentBuyerTaxRepresentativeDescription);

        // Role code

        static::$document->getDocumentBuyerTaxRepresentativeRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerTaxRepresentativeId(
                $documentBuyerTaxRepresentativeId
            )
        );
        $this->assertNull($documentBuyerTaxRepresentativeId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerTaxRepresentativeGlobalId(
                $documentBuyerTaxRepresentativeGlobalId,
                $documentBuyerTaxRepresentativeGlobalIdGlobalIdType
            )
        );
        $this->assertNull($documentBuyerTaxRepresentativeGlobalId);
        $this->assertNull($documentBuyerTaxRepresentativeGlobalIdGlobalIdType);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerTaxRepresentativeTaxRegistration(
                $documentBuyerTaxRepresentativeTaxRegistrationTaxRegistrationType,
                $documentBuyerTaxRepresentativeTaxRegistrationTaxRegistrationId
            )
        );
        $this->assertNull($documentBuyerTaxRepresentativeTaxRegistrationTaxRegistrationType);
        $this->assertNull($documentBuyerTaxRepresentativeTaxRegistrationTaxRegistrationId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerTaxRepresentativeAddress(
                $documentBuyerTaxRepresentativeAddressAddressLine1,
                $documentBuyerTaxRepresentativeAddressAddressLine2,
                $documentBuyerTaxRepresentativeAddressAddressLine3,
                $documentBuyerTaxRepresentativeAddressPostcode,
                $documentBuyerTaxRepresentativeAddressCity,
                $documentBuyerTaxRepresentativeAddressCountryId,
                $documentBuyerTaxRepresentativeAddressSubDivision
            )
        );
        $this->assertNull($documentBuyerTaxRepresentativeAddressAddressLine1);
        $this->assertNull($documentBuyerTaxRepresentativeAddressAddressLine2);
        $this->assertNull($documentBuyerTaxRepresentativeAddressAddressLine3);
        $this->assertNull($documentBuyerTaxRepresentativeAddressPostcode);
        $this->assertNull($documentBuyerTaxRepresentativeAddressCity);
        $this->assertNull($documentBuyerTaxRepresentativeAddressCountryId);
        $this->assertNull($documentBuyerTaxRepresentativeAddressSubDivision);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerTaxRepresentativeLegalOrganisation(
                $documentBuyerTaxRepresentativeLegalOrganisationType,
                $documentBuyerTaxRepresentativeLegalOrganisationId,
                $documentBuyerTaxRepresentativeLegalOrganisationName
            )
        );
        $this->assertNull($documentBuyerTaxRepresentativeLegalOrganisationType);
        $this->assertNull($documentBuyerTaxRepresentativeLegalOrganisationId);
        $this->assertNull($documentBuyerTaxRepresentativeLegalOrganisationName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerTaxRepresentativeContact(
                $documentBuyerTaxRepresentativeContactPersonName,
                $documentBuyerTaxRepresentativeContactDepartmentName,
                $documentBuyerTaxRepresentativeContactPhoneNumber,
                $documentBuyerTaxRepresentativeContactFaxNumber,
                $documentBuyerTaxRepresentativeContactEmailAddress
            )
        );
        $this->assertNull($documentBuyerTaxRepresentativeContactPersonName);
        $this->assertNull($documentBuyerTaxRepresentativeContactDepartmentName);
        $this->assertNull($documentBuyerTaxRepresentativeContactPhoneNumber);
        $this->assertNull($documentBuyerTaxRepresentativeContactFaxNumber);
        $this->assertNull($documentBuyerTaxRepresentativeContactEmailAddress);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerTaxRepresentativeCommunication(
                $documentBuyerTaxRepresentativeCommunicationType,
                $documentBuyerTaxRepresentativeCommunicationUri
            )
        );
        $this->assertNull($documentBuyerTaxRepresentativeCommunicationType);
        $this->assertNull($documentBuyerTaxRepresentativeCommunicationUri);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSalesAgentName(
                $documentSalesAgentName
            )
        );
        $this->assertNull($documentSalesAgentName);

        // Description

        static::$document->getDocumentSalesAgentDescription($documentSalesAgentDescription);

        $this->assertNull($documentSalesAgentDescription);

        // Role code

        static::$document->getDocumentSalesAgentRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSalesAgentId(
                $documentSalesAgentId
            )
        );
        $this->assertNull($documentSalesAgentId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSalesAgentGlobalId(
                $documentSalesAgentGlobalId,
                $documentSalesAgentGlobalIdGlobalIdType
            )
        );
        $this->assertNull($documentSalesAgentGlobalId);
        $this->assertNull($documentSalesAgentGlobalIdGlobalIdType);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSalesAgentTaxRegistration(
                $documentSalesAgentTaxRegistrationTaxRegistrationType,
                $documentSalesAgentTaxRegistrationTaxRegistrationId
            )
        );
        $this->assertNull($documentSalesAgentTaxRegistrationTaxRegistrationType);
        $this->assertNull($documentSalesAgentTaxRegistrationTaxRegistrationId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSalesAgentAddress(
                $documentSalesAgentAddressAddressLine1,
                $documentSalesAgentAddressAddressLine2,
                $documentSalesAgentAddressAddressLine3,
                $documentSalesAgentAddressPostcode,
                $documentSalesAgentAddressCity,
                $documentSalesAgentAddressCountryId,
                $documentSalesAgentAddressSubDivision
            )
        );
        $this->assertNull($documentSalesAgentAddressAddressLine1);
        $this->assertNull($documentSalesAgentAddressAddressLine2);
        $this->assertNull($documentSalesAgentAddressAddressLine3);
        $this->assertNull($documentSalesAgentAddressPostcode);
        $this->assertNull($documentSalesAgentAddressCity);
        $this->assertNull($documentSalesAgentAddressCountryId);
        $this->assertNull($documentSalesAgentAddressSubDivision);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSalesAgentLegalOrganisation(
                $documentSalesAgentLegalOrganisationType,
                $documentSalesAgentLegalOrganisationId,
                $documentSalesAgentLegalOrganisationName
            )
        );
        $this->assertNull($documentSalesAgentLegalOrganisationType);
        $this->assertNull($documentSalesAgentLegalOrganisationId);
        $this->assertNull($documentSalesAgentLegalOrganisationName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSalesAgentContact(
                $documentSalesAgentContactPersonName,
                $documentSalesAgentContactDepartmentName,
                $documentSalesAgentContactPhoneNumber,
                $documentSalesAgentContactFaxNumber,
                $documentSalesAgentContactEmailAddress
            )
        );
        $this->assertNull($documentSalesAgentContactPersonName);
        $this->assertNull($documentSalesAgentContactDepartmentName);
        $this->assertNull($documentSalesAgentContactPhoneNumber);
        $this->assertNull($documentSalesAgentContactFaxNumber);
        $this->assertNull($documentSalesAgentContactEmailAddress);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentSalesAgentCommunication(
                $documentSalesAgentCommunicationType,
                $documentSalesAgentCommunicationUri
            )
        );
        $this->assertNull($documentSalesAgentCommunicationType);
        $this->assertNull($documentSalesAgentCommunicationUri);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerAgentName(
                $documentBuyerAgentName
            )
        );
        $this->assertNull($documentBuyerAgentName);

        // Description

        static::$document->getDocumentBuyerAgentDescription($documentBuyerAgentDescription);

        $this->assertNull($documentBuyerAgentDescription);

        // Role code

        static::$document->getDocumentBuyerAgentRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerAgentId(
                $documentBuyerAgentId
            )
        );
        $this->assertNull($documentBuyerAgentId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerAgentGlobalId(
                $documentBuyerAgentGlobalId,
                $documentBuyerAgentGlobalIdGlobalIdType
            )
        );
        $this->assertNull($documentBuyerAgentGlobalId);
        $this->assertNull($documentBuyerAgentGlobalIdGlobalIdType);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerAgentTaxRegistration(
                $documentBuyerAgentTaxRegistrationTaxRegistrationType,
                $documentBuyerAgentTaxRegistrationTaxRegistrationId
            )
        );
        $this->assertNull($documentBuyerAgentTaxRegistrationTaxRegistrationType);
        $this->assertNull($documentBuyerAgentTaxRegistrationTaxRegistrationId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerAgentAddress(
                $documentBuyerAgentAddressAddressLine1,
                $documentBuyerAgentAddressAddressLine2,
                $documentBuyerAgentAddressAddressLine3,
                $documentBuyerAgentAddressPostcode,
                $documentBuyerAgentAddressCity,
                $documentBuyerAgentAddressCountryId,
                $documentBuyerAgentAddressSubDivision
            )
        );
        $this->assertNull($documentBuyerAgentAddressAddressLine1);
        $this->assertNull($documentBuyerAgentAddressAddressLine2);
        $this->assertNull($documentBuyerAgentAddressAddressLine3);
        $this->assertNull($documentBuyerAgentAddressPostcode);
        $this->assertNull($documentBuyerAgentAddressCity);
        $this->assertNull($documentBuyerAgentAddressCountryId);
        $this->assertNull($documentBuyerAgentAddressSubDivision);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerAgentLegalOrganisation(
                $documentBuyerAgentLegalOrganisationType,
                $documentBuyerAgentLegalOrganisationId,
                $documentBuyerAgentLegalOrganisationName
            )
        );
        $this->assertNull($documentBuyerAgentLegalOrganisationType);
        $this->assertNull($documentBuyerAgentLegalOrganisationId);
        $this->assertNull($documentBuyerAgentLegalOrganisationName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerAgentContact(
                $documentBuyerAgentContactPersonName,
                $documentBuyerAgentContactDepartmentName,
                $documentBuyerAgentContactPhoneNumber,
                $documentBuyerAgentContactFaxNumber,
                $documentBuyerAgentContactEmailAddress
            )
        );
        $this->assertNull($documentBuyerAgentContactPersonName);
        $this->assertNull($documentBuyerAgentContactDepartmentName);
        $this->assertNull($documentBuyerAgentContactPhoneNumber);
        $this->assertNull($documentBuyerAgentContactFaxNumber);
        $this->assertNull($documentBuyerAgentContactEmailAddress);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentBuyerAgentCommunication(
                $documentBuyerAgentCommunicationType,
                $documentBuyerAgentCommunicationUri
            )
        );
        $this->assertNull($documentBuyerAgentCommunicationType);
        $this->assertNull($documentBuyerAgentCommunicationUri);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentProductEndUserName(
                $documentProductEndUserName
            )
        );
        $this->assertNull($documentProductEndUserName);

        // Description

        static::$document->getDocumentProductEndUserDescription($documentProductEndUserDescription);

        $this->assertNull($documentProductEndUserDescription);

        // Role code

        static::$document->getDocumentProductEndUserRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentProductEndUserId(
                $documentProductEndUserId
            )
        );
        $this->assertNull($documentProductEndUserId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentProductEndUserGlobalId(
                $documentProductEndUserGlobalId,
                $documentProductEndUserGlobalIdGlobalIdType
            )
        );
        $this->assertNull($documentProductEndUserGlobalId);
        $this->assertNull($documentProductEndUserGlobalIdGlobalIdType);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentProductEndUserTaxRegistration(
                $documentProductEndUserTaxRegistrationTaxRegistrationType,
                $documentProductEndUserTaxRegistrationTaxRegistrationId
            )
        );
        $this->assertNull($documentProductEndUserTaxRegistrationTaxRegistrationType);
        $this->assertNull($documentProductEndUserTaxRegistrationTaxRegistrationId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentProductEndUserAddress(
                $documentProductEndUserAddressAddressLine1,
                $documentProductEndUserAddressAddressLine2,
                $documentProductEndUserAddressAddressLine3,
                $documentProductEndUserAddressPostcode,
                $documentProductEndUserAddressCity,
                $documentProductEndUserAddressCountryId,
                $documentProductEndUserAddressSubDivision
            )
        );
        $this->assertNull($documentProductEndUserAddressAddressLine1);
        $this->assertNull($documentProductEndUserAddressAddressLine2);
        $this->assertNull($documentProductEndUserAddressAddressLine3);
        $this->assertNull($documentProductEndUserAddressPostcode);
        $this->assertNull($documentProductEndUserAddressCity);
        $this->assertNull($documentProductEndUserAddressCountryId);
        $this->assertNull($documentProductEndUserAddressSubDivision);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentProductEndUserLegalOrganisation(
                $documentProductEndUserLegalOrganisationType,
                $documentProductEndUserLegalOrganisationId,
                $documentProductEndUserLegalOrganisationName
            )
        );
        $this->assertNull($documentProductEndUserLegalOrganisationType);
        $this->assertNull($documentProductEndUserLegalOrganisationId);
        $this->assertNull($documentProductEndUserLegalOrganisationName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentProductEndUserContact(
                $documentProductEndUserContactPersonName,
                $documentProductEndUserContactDepartmentName,
                $documentProductEndUserContactPhoneNumber,
                $documentProductEndUserContactFaxNumber,
                $documentProductEndUserContactEmailAddress
            )
        );
        $this->assertNull($documentProductEndUserContactPersonName);
        $this->assertNull($documentProductEndUserContactDepartmentName);
        $this->assertNull($documentProductEndUserContactPhoneNumber);
        $this->assertNull($documentProductEndUserContactFaxNumber);
        $this->assertNull($documentProductEndUserContactEmailAddress);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentProductEndUserCommunication(
                $documentProductEndUserCommunicationType,
                $documentProductEndUserCommunicationUri
            )
        );
        $this->assertNull($documentProductEndUserCommunicationType);
        $this->assertNull($documentProductEndUserCommunicationUri);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentShipToName(
                $documentShipToName
            )
        );
        $this->assertNull($documentShipToName);

        // Description

        static::$document->getDocumentShipToDescription($documentShipToDescription);

        $this->assertNull($documentShipToDescription);

        // Role code

        static::$document->getDocumentShipToRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentShipToId(
                $documentShipToId
            )
        );
        $this->assertNull($documentShipToId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentShipToGlobalId(
                $documentShipToGlobalId,
                $documentShipToGlobalIdGlobalIdType
            )
        );
        $this->assertNull($documentShipToGlobalId);
        $this->assertNull($documentShipToGlobalIdGlobalIdType);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentShipToTaxRegistration(
                $documentShipToTaxRegistrationTaxRegistrationType,
                $documentShipToTaxRegistrationTaxRegistrationId
            )
        );
        $this->assertNull($documentShipToTaxRegistrationTaxRegistrationType);
        $this->assertNull($documentShipToTaxRegistrationTaxRegistrationId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentShipToAddress(
                $documentShipToAddressAddressLine1,
                $documentShipToAddressAddressLine2,
                $documentShipToAddressAddressLine3,
                $documentShipToAddressPostcode,
                $documentShipToAddressCity,
                $documentShipToAddressCountryId,
                $documentShipToAddressSubDivision
            )
        );
        $this->assertNull($documentShipToAddressAddressLine1);
        $this->assertNull($documentShipToAddressAddressLine2);
        $this->assertNull($documentShipToAddressAddressLine3);
        $this->assertNull($documentShipToAddressPostcode);
        $this->assertNull($documentShipToAddressCity);
        $this->assertNull($documentShipToAddressCountryId);
        $this->assertNull($documentShipToAddressSubDivision);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentShipToLegalOrganisation(
                $documentShipToLegalOrganisationType,
                $documentShipToLegalOrganisationId,
                $documentShipToLegalOrganisationName
            )
        );
        $this->assertNull($documentShipToLegalOrganisationType);
        $this->assertNull($documentShipToLegalOrganisationId);
        $this->assertNull($documentShipToLegalOrganisationName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentShipToContact(
                $documentShipToContactPersonName,
                $documentShipToContactDepartmentName,
                $documentShipToContactPhoneNumber,
                $documentShipToContactFaxNumber,
                $documentShipToContactEmailAddress
            )
        );
        $this->assertNull($documentShipToContactPersonName);
        $this->assertNull($documentShipToContactDepartmentName);
        $this->assertNull($documentShipToContactPhoneNumber);
        $this->assertNull($documentShipToContactFaxNumber);
        $this->assertNull($documentShipToContactEmailAddress);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentShipToCommunication(
                $documentShipToCommunicationType,
                $documentShipToCommunicationUri
            )
        );
        $this->assertNull($documentShipToCommunicationType);
        $this->assertNull($documentShipToCommunicationUri);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentUltimateShipToName(
                $documentUltimateShipToName
            )
        );
        $this->assertNull($documentUltimateShipToName);

        // Description

        static::$document->getDocumentUltimateShipToDescription($documentUltimateShipToDescription);

        $this->assertNull($documentUltimateShipToDescription);

        // Role code

        static::$document->getDocumentUltimateShipToRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentUltimateShipToId(
                $documentUltimateShipToId
            )
        );
        $this->assertNull($documentUltimateShipToId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentUltimateShipToGlobalId(
                $documentUltimateShipToGlobalId,
                $documentUltimateShipToGlobalIdGlobalIdType
            )
        );
        $this->assertNull($documentUltimateShipToGlobalId);
        $this->assertNull($documentUltimateShipToGlobalIdGlobalIdType);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentUltimateShipToTaxRegistration(
                $documentUltimateShipToTaxRegistrationTaxRegistrationType,
                $documentUltimateShipToTaxRegistrationTaxRegistrationId
            )
        );
        $this->assertNull($documentUltimateShipToTaxRegistrationTaxRegistrationType);
        $this->assertNull($documentUltimateShipToTaxRegistrationTaxRegistrationId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentUltimateShipToAddress(
                $documentUltimateShipToAddressAddressLine1,
                $documentUltimateShipToAddressAddressLine2,
                $documentUltimateShipToAddressAddressLine3,
                $documentUltimateShipToAddressPostcode,
                $documentUltimateShipToAddressCity,
                $documentUltimateShipToAddressCountryId,
                $documentUltimateShipToAddressSubDivision
            )
        );
        $this->assertNull($documentUltimateShipToAddressAddressLine1);
        $this->assertNull($documentUltimateShipToAddressAddressLine2);
        $this->assertNull($documentUltimateShipToAddressAddressLine3);
        $this->assertNull($documentUltimateShipToAddressPostcode);
        $this->assertNull($documentUltimateShipToAddressCity);
        $this->assertNull($documentUltimateShipToAddressCountryId);
        $this->assertNull($documentUltimateShipToAddressSubDivision);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentUltimateShipToLegalOrganisation(
                $documentUltimateShipToLegalOrganisationType,
                $documentUltimateShipToLegalOrganisationId,
                $documentUltimateShipToLegalOrganisationName
            )
        );
        $this->assertNull($documentUltimateShipToLegalOrganisationType);
        $this->assertNull($documentUltimateShipToLegalOrganisationId);
        $this->assertNull($documentUltimateShipToLegalOrganisationName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentUltimateShipToContact(
                $documentUltimateShipToContactPersonName,
                $documentUltimateShipToContactDepartmentName,
                $documentUltimateShipToContactPhoneNumber,
                $documentUltimateShipToContactFaxNumber,
                $documentUltimateShipToContactEmailAddress
            )
        );
        $this->assertNull($documentUltimateShipToContactPersonName);
        $this->assertNull($documentUltimateShipToContactDepartmentName);
        $this->assertNull($documentUltimateShipToContactPhoneNumber);
        $this->assertNull($documentUltimateShipToContactFaxNumber);
        $this->assertNull($documentUltimateShipToContactEmailAddress);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentUltimateShipToCommunication(
                $documentUltimateShipToCommunicationType,
                $documentUltimateShipToCommunicationUri
            )
        );
        $this->assertNull($documentUltimateShipToCommunicationType);
        $this->assertNull($documentUltimateShipToCommunicationUri);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentShipFromName(
                $documentShipFromName
            )
        );
        $this->assertNull($documentShipFromName);

        // Description

        static::$document->getDocumentShipFromDescription($documentShipFromDescription);

        $this->assertNull($documentShipFromDescription);

        // Role code

        static::$document->getDocumentShipFromRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentShipFromId(
                $documentShipFromId
            )
        );
        $this->assertNull($documentShipFromId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentShipFromGlobalId(
                $documentShipFromGlobalId,
                $documentShipFromGlobalIdGlobalIdType
            )
        );
        $this->assertNull($documentShipFromGlobalId);
        $this->assertNull($documentShipFromGlobalIdGlobalIdType);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentShipFromTaxRegistration(
                $documentShipFromTaxRegistrationTaxRegistrationType,
                $documentShipFromTaxRegistrationTaxRegistrationId
            )
        );
        $this->assertNull($documentShipFromTaxRegistrationTaxRegistrationType);
        $this->assertNull($documentShipFromTaxRegistrationTaxRegistrationId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentShipFromAddress(
                $documentShipFromAddressAddressLine1,
                $documentShipFromAddressAddressLine2,
                $documentShipFromAddressAddressLine3,
                $documentShipFromAddressPostcode,
                $documentShipFromAddressCity,
                $documentShipFromAddressCountryId,
                $documentShipFromAddressSubDivision
            )
        );
        $this->assertNull($documentShipFromAddressAddressLine1);
        $this->assertNull($documentShipFromAddressAddressLine2);
        $this->assertNull($documentShipFromAddressAddressLine3);
        $this->assertNull($documentShipFromAddressPostcode);
        $this->assertNull($documentShipFromAddressCity);
        $this->assertNull($documentShipFromAddressCountryId);
        $this->assertNull($documentShipFromAddressSubDivision);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentShipFromLegalOrganisation(
                $documentShipFromLegalOrganisationType,
                $documentShipFromLegalOrganisationId,
                $documentShipFromLegalOrganisationName
            )
        );
        $this->assertNull($documentShipFromLegalOrganisationType);
        $this->assertNull($documentShipFromLegalOrganisationId);
        $this->assertNull($documentShipFromLegalOrganisationName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentShipFromContact(
                $documentShipFromContactPersonName,
                $documentShipFromContactDepartmentName,
                $documentShipFromContactPhoneNumber,
                $documentShipFromContactFaxNumber,
                $documentShipFromContactEmailAddress
            )
        );
        $this->assertNull($documentShipFromContactPersonName);
        $this->assertNull($documentShipFromContactDepartmentName);
        $this->assertNull($documentShipFromContactPhoneNumber);
        $this->assertNull($documentShipFromContactFaxNumber);
        $this->assertNull($documentShipFromContactEmailAddress);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentShipFromCommunication(
                $documentShipFromCommunicationType,
                $documentShipFromCommunicationUri
            )
        );
        $this->assertNull($documentShipFromCommunicationType);
        $this->assertNull($documentShipFromCommunicationUri);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentInvoicerName(
                $documentInvoicerName
            )
        );
        $this->assertNull($documentInvoicerName);

        // Description

        static::$document->getDocumentInvoicerDescription($documentInvoicerDescription);

        $this->assertNull($documentInvoicerDescription);

        // Role code

        static::$document->getDocumentInvoicerRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentInvoicerId(
                $documentInvoicerId
            )
        );
        $this->assertNull($documentInvoicerId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentInvoicerGlobalId(
                $documentInvoicerGlobalId,
                $documentInvoicerGlobalIdGlobalIdType
            )
        );
        $this->assertNull($documentInvoicerGlobalId);
        $this->assertNull($documentInvoicerGlobalIdGlobalIdType);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentInvoicerTaxRegistration(
                $documentInvoicerTaxRegistrationTaxRegistrationType,
                $documentInvoicerTaxRegistrationTaxRegistrationId
            )
        );
        $this->assertNull($documentInvoicerTaxRegistrationTaxRegistrationType);
        $this->assertNull($documentInvoicerTaxRegistrationTaxRegistrationId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentInvoicerAddress(
                $documentInvoicerAddressAddressLine1,
                $documentInvoicerAddressAddressLine2,
                $documentInvoicerAddressAddressLine3,
                $documentInvoicerAddressPostcode,
                $documentInvoicerAddressCity,
                $documentInvoicerAddressCountryId,
                $documentInvoicerAddressSubDivision
            )
        );
        $this->assertNull($documentInvoicerAddressAddressLine1);
        $this->assertNull($documentInvoicerAddressAddressLine2);
        $this->assertNull($documentInvoicerAddressAddressLine3);
        $this->assertNull($documentInvoicerAddressPostcode);
        $this->assertNull($documentInvoicerAddressCity);
        $this->assertNull($documentInvoicerAddressCountryId);
        $this->assertNull($documentInvoicerAddressSubDivision);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentInvoicerLegalOrganisation(
                $documentInvoicerLegalOrganisationType,
                $documentInvoicerLegalOrganisationId,
                $documentInvoicerLegalOrganisationName
            )
        );
        $this->assertNull($documentInvoicerLegalOrganisationType);
        $this->assertNull($documentInvoicerLegalOrganisationId);
        $this->assertNull($documentInvoicerLegalOrganisationName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentInvoicerContact(
                $documentInvoicerContactPersonName,
                $documentInvoicerContactDepartmentName,
                $documentInvoicerContactPhoneNumber,
                $documentInvoicerContactFaxNumber,
                $documentInvoicerContactEmailAddress
            )
        );
        $this->assertNull($documentInvoicerContactPersonName);
        $this->assertNull($documentInvoicerContactDepartmentName);
        $this->assertNull($documentInvoicerContactPhoneNumber);
        $this->assertNull($documentInvoicerContactFaxNumber);
        $this->assertNull($documentInvoicerContactEmailAddress);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentInvoicerCommunication(
                $documentInvoicerCommunicationType,
                $documentInvoicerCommunicationUri
            )
        );
        $this->assertNull($documentInvoicerCommunicationType);
        $this->assertNull($documentInvoicerCommunicationUri);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentInvoiceeName(
                $documentInvoiceeName
            )
        );
        $this->assertNull($documentInvoiceeName);

        // Description

        static::$document->getDocumentInvoiceeDescription($documentInvoiceeDescription);

        $this->assertNull($documentInvoiceeDescription);

        // Role code

        static::$document->getDocumentInvoiceeRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentInvoiceeId(
                $documentInvoiceeId
            )
        );
        $this->assertNull($documentInvoiceeId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentInvoiceeGlobalId(
                $documentInvoiceeGlobalId,
                $documentInvoiceeGlobalIdGlobalIdType
            )
        );
        $this->assertNull($documentInvoiceeGlobalId);
        $this->assertNull($documentInvoiceeGlobalIdGlobalIdType);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentInvoiceeTaxRegistration(
                $documentInvoiceeTaxRegistrationTaxRegistrationType,
                $documentInvoiceeTaxRegistrationTaxRegistrationId
            )
        );
        $this->assertNull($documentInvoiceeTaxRegistrationTaxRegistrationType);
        $this->assertNull($documentInvoiceeTaxRegistrationTaxRegistrationId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentInvoiceeAddress(
                $documentInvoiceeAddressAddressLine1,
                $documentInvoiceeAddressAddressLine2,
                $documentInvoiceeAddressAddressLine3,
                $documentInvoiceeAddressPostcode,
                $documentInvoiceeAddressCity,
                $documentInvoiceeAddressCountryId,
                $documentInvoiceeAddressSubDivision
            )
        );
        $this->assertNull($documentInvoiceeAddressAddressLine1);
        $this->assertNull($documentInvoiceeAddressAddressLine2);
        $this->assertNull($documentInvoiceeAddressAddressLine3);
        $this->assertNull($documentInvoiceeAddressPostcode);
        $this->assertNull($documentInvoiceeAddressCity);
        $this->assertNull($documentInvoiceeAddressCountryId);
        $this->assertNull($documentInvoiceeAddressSubDivision);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentInvoiceeLegalOrganisation(
                $documentInvoiceeLegalOrganisationType,
                $documentInvoiceeLegalOrganisationId,
                $documentInvoiceeLegalOrganisationName
            )
        );
        $this->assertNull($documentInvoiceeLegalOrganisationType);
        $this->assertNull($documentInvoiceeLegalOrganisationId);
        $this->assertNull($documentInvoiceeLegalOrganisationName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentInvoiceeContact(
                $documentInvoiceeContactPersonName,
                $documentInvoiceeContactDepartmentName,
                $documentInvoiceeContactPhoneNumber,
                $documentInvoiceeContactFaxNumber,
                $documentInvoiceeContactEmailAddress
            )
        );
        $this->assertNull($documentInvoiceeContactPersonName);
        $this->assertNull($documentInvoiceeContactDepartmentName);
        $this->assertNull($documentInvoiceeContactPhoneNumber);
        $this->assertNull($documentInvoiceeContactFaxNumber);
        $this->assertNull($documentInvoiceeContactEmailAddress);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentInvoiceeCommunication(
                $documentInvoiceeCommunicationType,
                $documentInvoiceeCommunicationUri
            )
        );
        $this->assertNull($documentInvoiceeCommunicationType);
        $this->assertNull($documentInvoiceeCommunicationUri);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPayeeName(
                $documentPayeeName
            )
        );
        $this->assertNull($documentPayeeName);

        // Description

        static::$document->getDocumentPayeeDescription($documentPayeeDescription);

        $this->assertNull($documentPayeeDescription);

        // Role code

        static::$document->getDocumentPayeeRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPayeeId(
                $documentPayeeId
            )
        );
        $this->assertNull($documentPayeeId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPayeeGlobalId(
                $documentPayeeGlobalId,
                $documentPayeeGlobalIdGlobalIdType
            )
        );
        $this->assertNull($documentPayeeGlobalId);
        $this->assertNull($documentPayeeGlobalIdGlobalIdType);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPayeeTaxRegistration(
                $documentPayeeTaxRegistrationTaxRegistrationType,
                $documentPayeeTaxRegistrationTaxRegistrationId
            )
        );
        $this->assertNull($documentPayeeTaxRegistrationTaxRegistrationType);
        $this->assertNull($documentPayeeTaxRegistrationTaxRegistrationId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPayeeAddress(
                $documentPayeeAddressAddressLine1,
                $documentPayeeAddressAddressLine2,
                $documentPayeeAddressAddressLine3,
                $documentPayeeAddressPostcode,
                $documentPayeeAddressCity,
                $documentPayeeAddressCountryId,
                $documentPayeeAddressSubDivision
            )
        );
        $this->assertNull($documentPayeeAddressAddressLine1);
        $this->assertNull($documentPayeeAddressAddressLine2);
        $this->assertNull($documentPayeeAddressAddressLine3);
        $this->assertNull($documentPayeeAddressPostcode);
        $this->assertNull($documentPayeeAddressCity);
        $this->assertNull($documentPayeeAddressCountryId);
        $this->assertNull($documentPayeeAddressSubDivision);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPayeeLegalOrganisation(
                $documentPayeeLegalOrganisationType,
                $documentPayeeLegalOrganisationId,
                $documentPayeeLegalOrganisationName
            )
        );
        $this->assertNull($documentPayeeLegalOrganisationType);
        $this->assertNull($documentPayeeLegalOrganisationId);
        $this->assertNull($documentPayeeLegalOrganisationName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPayeeContact(
                $documentPayeeContactPersonName,
                $documentPayeeContactDepartmentName,
                $documentPayeeContactPhoneNumber,
                $documentPayeeContactFaxNumber,
                $documentPayeeContactEmailAddress
            )
        );
        $this->assertNull($documentPayeeContactPersonName);
        $this->assertNull($documentPayeeContactDepartmentName);
        $this->assertNull($documentPayeeContactPhoneNumber);
        $this->assertNull($documentPayeeContactFaxNumber);
        $this->assertNull($documentPayeeContactEmailAddress);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPayeeCommunication(
                $documentPayeeCommunicationType,
                $documentPayeeCommunicationUri
            )
        );
        $this->assertNull($documentPayeeCommunicationType);
        $this->assertNull($documentPayeeCommunicationUri);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPayerName(
                $documentPayerName
            )
        );
        $this->assertNull($documentPayerName);

        // Description

        static::$document->getDocumentPayerDescription($documentPayerDescription);

        $this->assertNull($documentPayerDescription);

        // Role code

        static::$document->getDocumentPayerRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPayerId(
                $documentPayerId
            )
        );
        $this->assertNull($documentPayerId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPayerGlobalId(
                $documentPayerGlobalId,
                $documentPayerGlobalIdGlobalIdType
            )
        );
        $this->assertNull($documentPayerGlobalId);
        $this->assertNull($documentPayerGlobalIdGlobalIdType);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPayerTaxRegistration(
                $documentPayerTaxRegistrationTaxRegistrationType,
                $documentPayerTaxRegistrationTaxRegistrationId
            )
        );
        $this->assertNull($documentPayerTaxRegistrationTaxRegistrationType);
        $this->assertNull($documentPayerTaxRegistrationTaxRegistrationId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPayerAddress(
                $documentPayerAddressAddressLine1,
                $documentPayerAddressAddressLine2,
                $documentPayerAddressAddressLine3,
                $documentPayerAddressPostcode,
                $documentPayerAddressCity,
                $documentPayerAddressCountryId,
                $documentPayerAddressSubDivision
            )
        );
        $this->assertNull($documentPayerAddressAddressLine1);
        $this->assertNull($documentPayerAddressAddressLine2);
        $this->assertNull($documentPayerAddressAddressLine3);
        $this->assertNull($documentPayerAddressPostcode);
        $this->assertNull($documentPayerAddressCity);
        $this->assertNull($documentPayerAddressCountryId);
        $this->assertNull($documentPayerAddressSubDivision);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPayerLegalOrganisation(
                $documentPayerLegalOrganisationType,
                $documentPayerLegalOrganisationId,
                $documentPayerLegalOrganisationName
            )
        );
        $this->assertNull($documentPayerLegalOrganisationType);
        $this->assertNull($documentPayerLegalOrganisationId);
        $this->assertNull($documentPayerLegalOrganisationName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPayerContact(
                $documentPayerContactPersonName,
                $documentPayerContactDepartmentName,
                $documentPayerContactPhoneNumber,
                $documentPayerContactFaxNumber,
                $documentPayerContactEmailAddress
            )
        );
        $this->assertNull($documentPayerContactPersonName);
        $this->assertNull($documentPayerContactDepartmentName);
        $this->assertNull($documentPayerContactPhoneNumber);
        $this->assertNull($documentPayerContactFaxNumber);
        $this->assertNull($documentPayerContactEmailAddress);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPayerCommunication(
                $documentPayerCommunicationType,
                $documentPayerCommunicationUri
            )
        );
        $this->assertNull($documentPayerCommunicationType);
        $this->assertNull($documentPayerCommunicationUri);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPaymentCreditorReferenceID(
                $documentPaymentCreditorReferenceID
            )
        );
        $this->assertNull($documentPaymentCreditorReferenceID);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentAllowanceCharge(
                $documentAllowanceChargeChargeIndicator,
                $documentAllowanceChargeAllowanceChargeAmount,
                $documentAllowanceChargeAllowanceChargeBaseAmount,
                $documentAllowanceChargeTaxCategory,
                $documentAllowanceChargeTaxType,
                $documentAllowanceChargeTaxPercent,
                $documentAllowanceChargeAllowanceChargeReason,
                $documentAllowanceChargeAllowanceChargeReasonCode,
                $documentAllowanceChargeAllowanceChargePercent
            )
        );
        $this->assertNull($documentAllowanceChargeChargeIndicator);
        $this->assertNull($documentAllowanceChargeAllowanceChargeAmount);
        $this->assertNull($documentAllowanceChargeAllowanceChargeBaseAmount);
        $this->assertNull($documentAllowanceChargeTaxCategory);
        $this->assertNull($documentAllowanceChargeTaxType);
        $this->assertNull($documentAllowanceChargeTaxPercent);
        $this->assertNull($documentAllowanceChargeAllowanceChargeReason);
        $this->assertNull($documentAllowanceChargeAllowanceChargeReasonCode);
        $this->assertNull($documentAllowanceChargeAllowanceChargePercent);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentLogisticServiceCharge(
                $documentLogisticServiceChargeChargeAmount,
                $documentLogisticServiceChargeDescription,
                $documentLogisticServiceChargeTaxCategory,
                $documentLogisticServiceChargeTaxType,
                $documentLogisticServiceChargeTaxPercent
            )
        );
        $this->assertNull($documentLogisticServiceChargeChargeAmount);
        $this->assertNull($documentLogisticServiceChargeDescription);
        $this->assertNull($documentLogisticServiceChargeTaxCategory);
        $this->assertNull($documentLogisticServiceChargeTaxType);
        $this->assertNull($documentLogisticServiceChargeTaxPercent);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionNote(
                $documentPositionNoteContent,
                $documentPositionNoteContentCode,
                $documentPositionNoteSubjectCode
            )
        );
        $this->assertNull($documentPositionNoteContent);
        $this->assertNull($documentPositionNoteContentCode);
        $this->assertNull($documentPositionNoteSubjectCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionProductCharacteristic(
                $documentPositionProductCharacteristicProductCharacteristicDescription,
                $documentPositionProductCharacteristicProductCharacteristicValue,
                $documentPositionProductCharacteristicProductCharacteristicType,
                $documentPositionProductCharacteristicProductCharacteristicMeasureValue,
                $documentPositionProductCharacteristicProductCharacteristicMeasureUnit
            )
        );
        $this->assertNull($documentPositionProductCharacteristicProductCharacteristicDescription);
        $this->assertNull($documentPositionProductCharacteristicProductCharacteristicValue);
        $this->assertNull($documentPositionProductCharacteristicProductCharacteristicType);
        $this->assertNull($documentPositionProductCharacteristicProductCharacteristicMeasureValue);
        $this->assertNull($documentPositionProductCharacteristicProductCharacteristicMeasureUnit);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionProductClassification(
                $documentPositionProductClassificationProductClassificationCode,
                $documentPositionProductClassificationProductClassificationListId,
                $documentPositionProductClassificationProductClassificationListVersionId,
                $documentPositionProductClassificationProductClassificationCodeClassname
            )
        );
        $this->assertNull($documentPositionProductClassificationProductClassificationCode);
        $this->assertNull($documentPositionProductClassificationProductClassificationListId);
        $this->assertNull($documentPositionProductClassificationProductClassificationListVersionId);
        $this->assertNull($documentPositionProductClassificationProductClassificationCodeClassname);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionReferencedProduct(
                $documentPositionReferencedProductProductId,
                $documentPositionReferencedProductProductName,
                $documentPositionReferencedProductProductDescription,
                $documentPositionReferencedProductProductSellerId,
                $documentPositionReferencedProductProductBuyerId,
                $documentPositionReferencedProductProductGlobalId,
                $documentPositionReferencedProductProductGlobalIdType,
                $documentPositionReferencedProductProductIndustryId,
                $documentPositionReferencedProductProductUnitQuantity,
                $documentPositionReferencedProductProductUnitQuantityUnit
            )
        );
        $this->assertNull($documentPositionReferencedProductProductId);
        $this->assertNull($documentPositionReferencedProductProductName);
        $this->assertNull($documentPositionReferencedProductProductDescription);
        $this->assertNull($documentPositionReferencedProductProductSellerId);
        $this->assertNull($documentPositionReferencedProductProductBuyerId);
        $this->assertNull($documentPositionReferencedProductProductGlobalId);
        $this->assertNull($documentPositionReferencedProductProductGlobalIdType);
        $this->assertNull($documentPositionReferencedProductProductIndustryId);
        $this->assertNull($documentPositionReferencedProductProductUnitQuantity);
        $this->assertNull($documentPositionReferencedProductProductUnitQuantityUnit);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionSellerOrderReference(
                $documentPositionSellerOrderReferenceReferenceNumber,
                $documentPositionSellerOrderReferenceReferenceLineNumber,
                $documentPositionSellerOrderReferenceReferenceDate
            )
        );
        $this->assertNull($documentPositionSellerOrderReferenceReferenceNumber);
        $this->assertNull($documentPositionSellerOrderReferenceReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentPositionSellerOrderReferenceReferenceDate);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionBuyerOrderReference(
                $documentPositionBuyerOrderReferenceReferenceNumber,
                $documentPositionBuyerOrderReferenceReferenceLineNumber,
                $documentPositionBuyerOrderReferenceReferenceDate
            )
        );
        $this->assertNull($documentPositionBuyerOrderReferenceReferenceNumber);
        $this->assertNull($documentPositionBuyerOrderReferenceReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentPositionBuyerOrderReferenceReferenceDate);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionQuotationReference(
                $documentPositionQuotationReferenceReferenceNumber,
                $documentPositionQuotationReferenceReferenceLineNumber,
                $documentPositionQuotationReferenceReferenceDate
            )
        );
        $this->assertNull($documentPositionQuotationReferenceReferenceNumber);
        $this->assertNull($documentPositionQuotationReferenceReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentPositionQuotationReferenceReferenceDate);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionContractReference(
                $documentPositionContractReferenceReferenceNumber,
                $documentPositionContractReferenceReferenceLineNumber,
                $documentPositionContractReferenceReferenceDate
            )
        );
        $this->assertNull($documentPositionContractReferenceReferenceNumber);
        $this->assertNull($documentPositionContractReferenceReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentPositionContractReferenceReferenceDate);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionAdditionalReference(
                $documentPositionAdditionalReferenceReferenceNumber,
                $documentPositionAdditionalReferenceReferenceLineNumber,
                $documentPositionAdditionalReferenceReferenceDate,
                $documentPositionAdditionalReferenceTypeCode,
                $documentPositionAdditionalReferenceReferenceTypeCode,
                $documentPositionAdditionalReferenceDescription,
                $documentPositionAdditionalReferenceInvoiceSuiteAttachment
            )
        );
        $this->assertNull($documentPositionAdditionalReferenceReferenceNumber);
        $this->assertNull($documentPositionAdditionalReferenceReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentPositionAdditionalReferenceReferenceDate);
        $this->assertNull($documentPositionAdditionalReferenceTypeCode);
        $this->assertNull($documentPositionAdditionalReferenceReferenceTypeCode);
        $this->assertNull($documentPositionAdditionalReferenceDescription);
        $this->assertNotInstanceOf(InvoiceSuiteAttachment::class, $documentPositionAdditionalReferenceInvoiceSuiteAttachment);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionUltimateCustomerOrderReference(
                $documentPositionUltimateCustomerOrderReferenceReferenceNumber,
                $documentPositionUltimateCustomerOrderReferenceReferenceLineNumber,
                $documentPositionUltimateCustomerOrderReferenceReferenceDate
            )
        );
        $this->assertNull($documentPositionUltimateCustomerOrderReferenceReferenceNumber);
        $this->assertNull($documentPositionUltimateCustomerOrderReferenceReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentPositionUltimateCustomerOrderReferenceReferenceDate);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionDespatchAdviceReference(
                $documentPositionDespatchAdviceReferenceReferenceNumber,
                $documentPositionDespatchAdviceReferenceReferenceLineNumber,
                $documentPositionDespatchAdviceReferenceReferenceDate
            )
        );
        $this->assertNull($documentPositionDespatchAdviceReferenceReferenceNumber);
        $this->assertNull($documentPositionDespatchAdviceReferenceReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentPositionDespatchAdviceReferenceReferenceDate);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionReceivingAdviceReference(
                $documentPositionReceivingAdviceReferenceReferenceNumber,
                $documentPositionReceivingAdviceReferenceReferenceLineNumber,
                $documentPositionReceivingAdviceReferenceReferenceDate
            )
        );
        $this->assertNull($documentPositionReceivingAdviceReferenceReferenceNumber);
        $this->assertNull($documentPositionReceivingAdviceReferenceReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentPositionReceivingAdviceReferenceReferenceDate);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionDeliveryNoteReference(
                $documentPositionDeliveryNoteReferenceReferenceNumber,
                $documentPositionDeliveryNoteReferenceReferenceLineNumber,
                $documentPositionDeliveryNoteReferenceReferenceDate
            )
        );
        $this->assertNull($documentPositionDeliveryNoteReferenceReferenceNumber);
        $this->assertNull($documentPositionDeliveryNoteReferenceReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentPositionDeliveryNoteReferenceReferenceDate);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionInvoiceReference(
                $documentPositionInvoiceReferenceReferenceNumber,
                $documentPositionInvoiceReferenceReferenceLineNumber,
                $documentPositionInvoiceReferenceReferenceDate,
                $documentPositionInvoiceReferenceTypeCode
            )
        );
        $this->assertNull($documentPositionInvoiceReferenceReferenceNumber);
        $this->assertNull($documentPositionInvoiceReferenceReferenceLineNumber);
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentPositionInvoiceReferenceReferenceDate);
        $this->assertNull($documentPositionInvoiceReferenceTypeCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionAdditionalObjectReference(
                $documentPositionAdditionalObjectReferenceReferenceNumber,
                $documentPositionAdditionalObjectReferenceTypeCode,
                $documentPositionAdditionalObjectReferenceReferenceTypeCode
            )
        );
        $this->assertNull($documentPositionAdditionalObjectReferenceReferenceNumber);
        $this->assertNull($documentPositionAdditionalObjectReferenceTypeCode);
        $this->assertNull($documentPositionAdditionalObjectReferenceReferenceTypeCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionGrossPrice(
                $documentPositionGrossPrice,
                $documentPositionGrossPriceGrossPriceBasisQuantity,
                $documentPositionGrossPriceGrossPriceBasisQuantityUnit
            )
        );
        $this->assertNull($documentPositionGrossPrice);
        $this->assertNull($documentPositionGrossPriceGrossPriceBasisQuantity);
        $this->assertNull($documentPositionGrossPriceGrossPriceBasisQuantityUnit);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionGrossPriceAllowanceCharge(
                $documentPositionGrossPriceAllowanceChargeGrossPriceAllowanceChargeAmount,
                $documentPositionGrossPriceAllowanceChargeIsCharge,
                $documentPositionGrossPriceAllowanceChargeGrossPriceAllowanceChargePercent,
                $documentPositionGrossPriceAllowanceChargeGrossPriceAllowanceChargeBasisAmount,
                $documentPositionGrossPriceAllowanceChargeGrossPriceAllowanceChargeReason,
                $documentPositionGrossPriceAllowanceChargeGrossPriceAllowanceChargeReasonCode
            )
        );
        $this->assertNull($documentPositionGrossPriceAllowanceChargeGrossPriceAllowanceChargeAmount);
        $this->assertNull($documentPositionGrossPriceAllowanceChargeIsCharge);
        $this->assertNull($documentPositionGrossPriceAllowanceChargeGrossPriceAllowanceChargePercent);
        $this->assertNull($documentPositionGrossPriceAllowanceChargeGrossPriceAllowanceChargeBasisAmount);
        $this->assertNull($documentPositionGrossPriceAllowanceChargeGrossPriceAllowanceChargeReason);
        $this->assertNull($documentPositionGrossPriceAllowanceChargeGrossPriceAllowanceChargeReasonCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionBuyerRequisitionerName(
                $documentPositionBuyerRequisitionerName
            )
        );
        $this->assertNull($documentPositionBuyerRequisitionerName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionBuyerRequisitionerDescription(
                $documentPositionBuyerRequisitionerDescription
            )
        );
        $this->assertNull($documentPositionBuyerRequisitionerDescription);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionBuyerRequisitionerRoleCode(
                $documentPositionBuyerRequisitionerRoleCode
            )
        );
        $this->assertNull($documentPositionBuyerRequisitionerRoleCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionBuyerRequisitionerId(
                $documentPositionBuyerRequisitionerId
            )
        );
        $this->assertNull($documentPositionBuyerRequisitionerId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionBuyerRequisitionerGlobalId(
                $documentPositionBuyerRequisitionerGlobalIdGlobalId,
                $documentPositionBuyerRequisitionerGlobalIdGlobalIdType
            )
        );
        $this->assertNull($documentPositionBuyerRequisitionerGlobalIdGlobalId);
        $this->assertNull($documentPositionBuyerRequisitionerGlobalIdGlobalIdType);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionBuyerRequisitionerTaxRegistration(
                $documentPositionBuyerRequisitionerTaxRegistrationTaxRegistrationType,
                $documentPositionBuyerRequisitionerTaxRegistrationTaxRegistrationId
            )
        );
        $this->assertNull($documentPositionBuyerRequisitionerTaxRegistrationTaxRegistrationType);
        $this->assertNull($documentPositionBuyerRequisitionerTaxRegistrationTaxRegistrationId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionBuyerRequisitionerAddress(
                $documentPositionBuyerRequisitionerAddressAddressLine1,
                $documentPositionBuyerRequisitionerAddressAddressLine2,
                $documentPositionBuyerRequisitionerAddressAddressLine3,
                $documentPositionBuyerRequisitionerAddressPostcode,
                $documentPositionBuyerRequisitionerAddressCity,
                $documentPositionBuyerRequisitionerAddressCountryId,
                $documentPositionBuyerRequisitionerAddressSubDivision
            )
        );
        $this->assertNull($documentPositionBuyerRequisitionerAddressAddressLine1);
        $this->assertNull($documentPositionBuyerRequisitionerAddressAddressLine2);
        $this->assertNull($documentPositionBuyerRequisitionerAddressAddressLine3);
        $this->assertNull($documentPositionBuyerRequisitionerAddressPostcode);
        $this->assertNull($documentPositionBuyerRequisitionerAddressCity);
        $this->assertNull($documentPositionBuyerRequisitionerAddressCountryId);
        $this->assertNull($documentPositionBuyerRequisitionerAddressSubDivision);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionBuyerRequisitionerLegalOrganisation(
                $documentPositionBuyerRequisitionerLegalOrganisationType,
                $documentPositionBuyerRequisitionerLegalOrganisationId,
                $documentPositionBuyerRequisitionerLegalOrganisationName
            )
        );
        $this->assertNull($documentPositionBuyerRequisitionerLegalOrganisationType);
        $this->assertNull($documentPositionBuyerRequisitionerLegalOrganisationId);
        $this->assertNull($documentPositionBuyerRequisitionerLegalOrganisationName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionBuyerRequisitionerContact(
                $documentPositionBuyerRequisitionerContactPersonName,
                $documentPositionBuyerRequisitionerContactDepartmentName,
                $documentPositionBuyerRequisitionerContactPhoneNumber,
                $documentPositionBuyerRequisitionerContactFaxNumber,
                $documentPositionBuyerRequisitionerContactEmailAddress
            )
        );
        $this->assertNull($documentPositionBuyerRequisitionerContactPersonName);
        $this->assertNull($documentPositionBuyerRequisitionerContactDepartmentName);
        $this->assertNull($documentPositionBuyerRequisitionerContactPhoneNumber);
        $this->assertNull($documentPositionBuyerRequisitionerContactFaxNumber);
        $this->assertNull($documentPositionBuyerRequisitionerContactEmailAddress);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionBuyerRequisitionerCommunication(
                $documentPositionBuyerRequisitionerCommunicationType,
                $documentPositionBuyerRequisitionerCommunicationUri
            )
        );
        $this->assertNull($documentPositionBuyerRequisitionerCommunicationType);
        $this->assertNull($documentPositionBuyerRequisitionerCommunicationUri);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionShipToName(
                $documentPositionShipToName
            )
        );
        $this->assertNull($documentPositionShipToName);

        // Description

        static::$document->getDocumentPositionShipToDescription($documentPositionShipToDescription);

        $this->assertNull($documentPositionShipToDescription);

        // Role code

        static::$document->getDocumentPositionShipToRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionShipToId(
                $documentPositionShipToId
            )
        );
        $this->assertNull($documentPositionShipToId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionShipToGlobalId(
                $documentPositionShipToGlobalId,
                $documentPositionShipToGlobalIdGlobalIdType
            )
        );
        $this->assertNull($documentPositionShipToGlobalId);
        $this->assertNull($documentPositionShipToGlobalIdGlobalIdType);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionShipToTaxRegistration(
                $documentPositionShipToTaxRegistrationTaxRegistrationType,
                $documentPositionShipToTaxRegistrationTaxRegistrationId
            )
        );
        $this->assertNull($documentPositionShipToTaxRegistrationTaxRegistrationType);
        $this->assertNull($documentPositionShipToTaxRegistrationTaxRegistrationId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionShipToAddress(
                $documentPositionShipToAddressAddressLine1,
                $documentPositionShipToAddressAddressLine2,
                $documentPositionShipToAddressAddressLine3,
                $documentPositionShipToAddressPostcode,
                $documentPositionShipToAddressCity,
                $documentPositionShipToAddressCountryId,
                $documentPositionShipToAddressSubDivision
            )
        );
        $this->assertNull($documentPositionShipToAddressAddressLine1);
        $this->assertNull($documentPositionShipToAddressAddressLine2);
        $this->assertNull($documentPositionShipToAddressAddressLine3);
        $this->assertNull($documentPositionShipToAddressPostcode);
        $this->assertNull($documentPositionShipToAddressCity);
        $this->assertNull($documentPositionShipToAddressCountryId);
        $this->assertNull($documentPositionShipToAddressSubDivision);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionShipToLegalOrganisation(
                $documentPositionShipToLegalOrganisationType,
                $documentPositionShipToLegalOrganisationId,
                $documentPositionShipToLegalOrganisationName
            )
        );
        $this->assertNull($documentPositionShipToLegalOrganisationType);
        $this->assertNull($documentPositionShipToLegalOrganisationId);
        $this->assertNull($documentPositionShipToLegalOrganisationName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionShipToContact(
                $documentPositionShipToContactPersonName,
                $documentPositionShipToContactDepartmentName,
                $documentPositionShipToContactPhoneNumber,
                $documentPositionShipToContactFaxNumber,
                $documentPositionShipToContactEmailAddress
            )
        );
        $this->assertNull($documentPositionShipToContactPersonName);
        $this->assertNull($documentPositionShipToContactDepartmentName);
        $this->assertNull($documentPositionShipToContactPhoneNumber);
        $this->assertNull($documentPositionShipToContactFaxNumber);
        $this->assertNull($documentPositionShipToContactEmailAddress);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionShipToCommunication(
                $documentPositionShipToCommunicationType,
                $documentPositionShipToCommunicationUri
            )
        );
        $this->assertNull($documentPositionShipToCommunicationType);
        $this->assertNull($documentPositionShipToCommunicationUri);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionUltimateShipToName(
                $documentPositionUltimateShipToName
            )
        );
        $this->assertNull($documentPositionUltimateShipToName);

        // Description

        static::$document->getDocumentPositionUltimateShipToDescription($documentPositionUltimateShipToDescription);

        $this->assertNull($documentPositionUltimateShipToDescription);

        // Role code

        static::$document->getDocumentPositionUltimateShipToRoleCode($newRoleCode);

        $this->assertNull($newRoleCode);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionUltimateShipToId(
                $documentPositionUltimateShipToId
            )
        );
        $this->assertNull($documentPositionUltimateShipToId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionUltimateShipToGlobalId(
                $documentPositionUltimateShipToGlobalId,
                $documentPositionUltimateShipToGlobalIdGlobalIdType
            )
        );
        $this->assertNull($documentPositionUltimateShipToGlobalId);
        $this->assertNull($documentPositionUltimateShipToGlobalIdGlobalIdType);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionUltimateShipToTaxRegistration(
                $documentPositionUltimateShipToTaxRegistrationTaxRegistrationType,
                $documentPositionUltimateShipToTaxRegistrationTaxRegistrationId
            )
        );
        $this->assertNull($documentPositionUltimateShipToTaxRegistrationTaxRegistrationType);
        $this->assertNull($documentPositionUltimateShipToTaxRegistrationTaxRegistrationId);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionUltimateShipToAddress(
                $documentPositionUltimateShipToAddressAddressLine1,
                $documentPositionUltimateShipToAddressAddressLine2,
                $documentPositionUltimateShipToAddressAddressLine3,
                $documentPositionUltimateShipToAddressPostcode,
                $documentPositionUltimateShipToAddressCity,
                $documentPositionUltimateShipToAddressCountryId,
                $documentPositionUltimateShipToAddressSubDivision
            )
        );
        $this->assertNull($documentPositionUltimateShipToAddressAddressLine1);
        $this->assertNull($documentPositionUltimateShipToAddressAddressLine2);
        $this->assertNull($documentPositionUltimateShipToAddressAddressLine3);
        $this->assertNull($documentPositionUltimateShipToAddressPostcode);
        $this->assertNull($documentPositionUltimateShipToAddressCity);
        $this->assertNull($documentPositionUltimateShipToAddressCountryId);
        $this->assertNull($documentPositionUltimateShipToAddressSubDivision);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionUltimateShipToLegalOrganisation(
                $documentPositionUltimateShipToLegalOrganisationType,
                $documentPositionUltimateShipToLegalOrganisationId,
                $documentPositionUltimateShipToLegalOrganisationName
            )
        );
        $this->assertNull($documentPositionUltimateShipToLegalOrganisationType);
        $this->assertNull($documentPositionUltimateShipToLegalOrganisationId);
        $this->assertNull($documentPositionUltimateShipToLegalOrganisationName);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionUltimateShipToContact(
                $documentPositionUltimateShipToContactPersonName,
                $documentPositionUltimateShipToContactDepartmentName,
                $documentPositionUltimateShipToContactPhoneNumber,
                $documentPositionUltimateShipToContactFaxNumber,
                $documentPositionUltimateShipToContactEmailAddress
            )
        );
        $this->assertNull($documentPositionUltimateShipToContactPersonName);
        $this->assertNull($documentPositionUltimateShipToContactDepartmentName);
        $this->assertNull($documentPositionUltimateShipToContactPhoneNumber);
        $this->assertNull($documentPositionUltimateShipToContactFaxNumber);
        $this->assertNull($documentPositionUltimateShipToContactEmailAddress);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionUltimateShipToCommunication(
                $documentPositionUltimateShipToCommunicationType,
                $documentPositionUltimateShipToCommunicationUri
            )
        );
        $this->assertNull($documentPositionUltimateShipToCommunicationType);
        $this->assertNull($documentPositionUltimateShipToCommunicationUri);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionSupplyChainEvent(
                $documentPositionSupplyChainEventDate
            )
        );
        $this->assertNotInstanceOf(DateTimeInterface::class, $documentPositionSupplyChainEventDate);

        $this->assertSame(
            static::$document,
            static::$document->getDocumentPositionPostingReference(
                $documentPositionPostingReferenceType,
                $documentPositionPostingReferenceAccountId
            )
        );
        $this->assertNull($documentPositionPostingReferenceType);
        $this->assertNull($documentPositionPostingReferenceAccountId);
    }
}
