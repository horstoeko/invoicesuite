<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\tests\testcases\documentreadbuild;

use DateTimeInterface;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteDocumentHeaderDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePartyDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePriceNetDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteProductDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteQuantityDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitesummationLineDTO;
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

        static::$document->getDocumentPositionNetPriceTax($newTaxCategory, $newTaxType, $newTaxAmount, $newTaxPercent, $newExemptionReason, $newExemptionReasonCode);

        $this->assertSame('VAT', $newTaxCategory);
        $this->assertNull($newTaxType);
        $this->assertEqualsWithDelta(22.03, $newTaxAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.0, $newTaxPercent, PHP_FLOAT_EPSILON);
        $this->assertNull($newExemptionReason);
        $this->assertNull($newExemptionReasonCode);

        static::$document->getDocumentPositionQuantities($newQuantity, $newQuantityUnit, $newChargeFreeQuantity, $newChargeFreeQuantityUnit, $newPackageQuantity, $newPackageQuantityUnit, $newPerPackageUnitQuantity, $newPerPackageUnitQuantityUnit);

        $this->assertEqualsWithDelta(1.0, $newQuantity, PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $newQuantityUnit);
        $this->assertNull($newChargeFreeQuantity);
        $this->assertNull($newChargeFreeQuantityUnit);
        $this->assertNull($newPackageQuantity);
        $this->assertNull($newPackageQuantityUnit);
        $this->assertNull($newPerPackageUnitQuantity);
        $this->assertNull($newPerPackageUnitQuantityUnit);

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

        static::$document->getDocumentPositionNetPriceTax($newTaxCategory, $newTaxType, $newTaxAmount, $newTaxPercent, $newExemptionReason, $newExemptionReasonCode);

        $this->assertSame('VAT', $newTaxCategory);
        $this->assertNull($newTaxType);
        $this->assertEqualsWithDelta(22.0, $newTaxAmount, PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.0, $newTaxPercent, PHP_FLOAT_EPSILON);
        $this->assertNull($newExemptionReason);
        $this->assertNull($newExemptionReasonCode);

        static::$document->getDocumentPositionQuantities($newQuantity, $newQuantityUnit, $newChargeFreeQuantity, $newChargeFreeQuantityUnit, $newPackageQuantity, $newPackageQuantityUnit, $newPerPackageUnitQuantity, $newPerPackageUnitQuantityUnit);

        $this->assertEqualsWithDelta(1.0, $newQuantity, PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $newQuantityUnit);
        $this->assertNull($newChargeFreeQuantity);
        $this->assertNull($newChargeFreeQuantityUnit);
        $this->assertNull($newPackageQuantity);
        $this->assertNull($newPackageQuantityUnit);
        $this->assertNull($newPerPackageUnitQuantity);
        $this->assertNull($newPerPackageUnitQuantityUnit);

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
        static::$document->convertToDTO($newDocumentDTO);

        $this->assertInstanceOf(InvoiceSuiteDocumentHeaderDTO::class, $newDocumentDTO);
        $documentDTO = $newDocumentDTO;

        $this->assertSame('2026-07-000001', $documentDTO->getNumber());
        $this->assertSame('380', $documentDTO->getType());
        $this->assertSame('20260718', $documentDTO->getDate()?->format('Ymd'));
        $this->assertSame('EUR', $documentDTO->getCurrency());
        $this->assertCount(2, $documentDTO->getNotes());
        $this->assertSame('First invoice note', $documentDTO->getNotes()[0]->getContent());
        $this->assertSame('Second invoice note', $documentDTO->getNotes()[1]->getContent());

        $this->assertCount(1, $documentDTO->getBuyerOrderReferences());
        $this->assertSame('ORDER-1', $documentDTO->getBuyerOrderReferences()[0]->getReferenceNumber());
        $this->assertSame('20260701', $documentDTO->getBuyerOrderReferences()[0]->getReferenceDate()?->format('Ymd'));
        $this->assertCount(2, $documentDTO->getContractReferences());
        $this->assertSame('CONTRACT-1', $documentDTO->getContractReferences()[0]->getReferenceNumber());
        $this->assertSame('CONTRACT-2', $documentDTO->getContractReferences()[1]->getReferenceNumber());
        $this->assertCount(2, $documentDTO->getInvoiceReferences());
        $this->assertSame('INVOICE-REF-1', $documentDTO->getInvoiceReferences()[0]->getReferenceNumber());
        $this->assertSame('INVOICE-REF-2', $documentDTO->getInvoiceReferences()[1]->getReferenceNumber());

        $sellerParty = $documentDTO->getSellerParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $sellerParty);
        $this->assertSame('Example Seller S.r.l.', $sellerParty->getNames()[0]);
        $this->assertArrayNotHasKey(0, $sellerParty->getDescriptions());
        $this->assertSame([], $sellerParty->getRoleCodes());
        $this->assertSame('VA', $sellerParty->getTaxRegistrations()[0]->getIdType());
        $this->assertSame('12345678901', $sellerParty->getTaxRegistrations()[0]->getId());
        $this->assertSame('FC', $sellerParty->getTaxRegistrations()[1]->getIdType());
        $this->assertSame('SELLERFISCAL01', $sellerParty->getTaxRegistrations()[1]->getId());
        $sellerAddress = $sellerParty->getAddresses()[0];

        $this->assertSame('Via Roma 1', $sellerAddress->getAddressLine1());
        $this->assertNull($sellerAddress->getAddressLine2());
        $this->assertNull($sellerAddress->getAddressLine3());
        $this->assertSame('00100', $sellerAddress->getPostcode());
        $this->assertSame('Roma', $sellerAddress->getCity());
        $this->assertSame('IT', $sellerAddress->getCountry());
        $this->assertSame('RM', $sellerAddress->getSubDivision());
        $sellerContact = $sellerParty->getContacts()[0];

        $this->assertNull($sellerContact->getPersonName());
        $this->assertNull($sellerContact->getDepartmentName());
        $this->assertSame('06123456', $sellerContact->getPhoneNumber());
        $this->assertSame('06654321', $sellerContact->getFaxNumber());
        $this->assertSame('seller@example.it', $sellerContact->getEmailAddress());

        $buyerParty = $documentDTO->getBuyerParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $buyerParty);
        $this->assertSame('Example Buyer S.p.A.', $buyerParty->getNames()[0]);
        $this->assertArrayNotHasKey(0, $buyerParty->getDescriptions());
        $this->assertSame([], $buyerParty->getRoleCodes());
        $this->assertSame('VA', $buyerParty->getTaxRegistrations()[0]->getIdType());
        $this->assertSame('98765432109', $buyerParty->getTaxRegistrations()[0]->getId());
        $this->assertSame('FC', $buyerParty->getTaxRegistrations()[1]->getIdType());
        $this->assertSame('BUYERFISCAL001', $buyerParty->getTaxRegistrations()[1]->getId());
        $buyerAddress = $buyerParty->getAddresses()[0];

        $this->assertSame('Via Milano 2', $buyerAddress->getAddressLine1());
        $this->assertNull($buyerAddress->getAddressLine2());
        $this->assertNull($buyerAddress->getAddressLine3());
        $this->assertSame('20100', $buyerAddress->getPostcode());
        $this->assertSame('Milano', $buyerAddress->getCity());
        $this->assertSame('IT', $buyerAddress->getCountry());
        $this->assertSame('MI', $buyerAddress->getSubDivision());
        $this->assertSame('CODICE_DESTINATARIO', $buyerParty->getCommunications()[0]->getIdType());
        $this->assertSame('ABC1234', $buyerParty->getCommunications()[0]->getId());

        $sellerTaxRepresentativeParty = $documentDTO->getSellerTaxRepresentativeParty();

        $this->assertInstanceOf(InvoiceSuitePartyDTO::class, $sellerTaxRepresentativeParty);
        $this->assertSame('Tax Representative S.r.l.', $sellerTaxRepresentativeParty->getNames()[0]);
        $this->assertArrayNotHasKey(0, $sellerTaxRepresentativeParty->getDescriptions());
        $this->assertSame([], $sellerTaxRepresentativeParty->getRoleCodes());
        $this->assertSame('VA', $sellerTaxRepresentativeParty->getTaxRegistrations()[0]->getIdType());
        $this->assertSame('11111111111', $sellerTaxRepresentativeParty->getTaxRegistrations()[0]->getId());

        $this->assertCount(1, $documentDTO->getPaymentMeans());
        $paymentMean = $documentDTO->getPaymentMeans()[0];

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

        $this->assertCount(1, $documentDTO->getPaymentTerms());
        $paymentTerm = $documentDTO->getPaymentTerms()[0];

        $this->assertSame('TP01', $paymentTerm->getDescription());
        $this->assertSame('20260817', $paymentTerm->getDueDate()?->format('Ymd'));
        $this->assertNull($paymentTerm->getMandate());
        $this->assertCount(1, $paymentTerm->getDiscountTerms());
        $this->assertNull($paymentTerm->getDiscountTerms()[0]->getBaseAmount());
        $this->assertEqualsWithDelta(2.5, $paymentTerm->getDiscountTerms()[0]->getDiscountAmount(), PHP_FLOAT_EPSILON);
        $this->assertNull($paymentTerm->getDiscountTerms()[0]->getDiscountPercent());
        $this->assertSame('20260801', $paymentTerm->getDiscountTerms()[0]->getBaseDate()?->format('Ymd'));
        $this->assertCount(1, $paymentTerm->getPenaltyTerms());
        $this->assertNull($paymentTerm->getPenaltyTerms()[0]->getBaseAmount());
        $this->assertEqualsWithDelta(5.0, $paymentTerm->getPenaltyTerms()[0]->getPenaltyAmount(), PHP_FLOAT_EPSILON);
        $this->assertNull($paymentTerm->getPenaltyTerms()[0]->getPenaltyPercent());
        $this->assertSame('20260818', $paymentTerm->getPenaltyTerms()[0]->getBaseDate()?->format('Ymd'));

        $this->assertCount(1, $documentDTO->getTaxes());
        $documentTax = $documentDTO->getTaxes()[0];

        $this->assertSame('VAT', $documentTax->getCategory());
        $this->assertSame('I', $documentTax->getType());
        $this->assertEqualsWithDelta(200.12, $documentTax->getBasisAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(44.03, $documentTax->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.0, $documentTax->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertNull($documentTax->getExemptionReason());
        $this->assertNull($documentTax->getExemptionReasonCode());

        $this->assertCount(1, $documentDTO->getSummations());
        $documentSummation = $documentDTO->getSummations()[0];

        $this->assertEqualsWithDelta(200.12, $documentSummation->getNetAmount(), PHP_FLOAT_EPSILON);
        $this->assertNull($documentSummation->getChargeTotalAmount());
        $this->assertNull($documentSummation->getDiscountTotalAmount());
        $this->assertEqualsWithDelta(200.12, $documentSummation->getTaxBasisAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(44.03, $documentSummation->getTaxTotalAmount(), PHP_FLOAT_EPSILON);
        $this->assertNull($documentSummation->getTaxTotalAmount2());
        $this->assertEqualsWithDelta(244.15, $documentSummation->getGrossAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(244.15, $documentSummation->getDueAmount(), PHP_FLOAT_EPSILON);
        $this->assertNull($documentSummation->getPrepaidAmount());
        $this->assertEqualsWithDelta(0.0, $documentSummation->getRoungingAmount(), PHP_FLOAT_EPSILON);

        $this->assertCount(2, $documentDTO->getPositions());
        $firstPosition = $documentDTO->getPositions()[0];

        $this->assertSame('1', $firstPosition->getLineId());
        $firstProduct = $firstPosition->getProduct();

        $this->assertInstanceOf(InvoiceSuiteProductDTO::class, $firstProduct);
        $this->assertSame('PRODUCT-1', $firstProduct->getId());
        $this->assertSame('Consulting service', $firstProduct->getName());
        $this->assertSame('Consulting service', $firstProduct->getDescription());
        $this->assertSame('INTERNAL', $firstProduct->getIndustryId());
        $firstNetPrice = $firstPosition->getNetPrice();

        $this->assertInstanceOf(InvoiceSuitePriceNetDTO::class, $firstNetPrice);
        $this->assertEqualsWithDelta(100.123456, $firstNetPrice->getAmount(), PHP_FLOAT_EPSILON);
        $firstPriceQuantity = $firstNetPrice->getPriceQuantity();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $firstPriceQuantity);
        $this->assertEqualsWithDelta(1.0, $firstPriceQuantity->getQuantity(), PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $firstPriceQuantity->getQuantityUnit());
        $firstBilledQuantity = $firstPosition->getQuantityBilled();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $firstBilledQuantity);
        $this->assertEqualsWithDelta(1.0, $firstBilledQuantity->getQuantity(), PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $firstBilledQuantity->getQuantityUnit());
        $this->assertCount(1, $firstPosition->getBillingPeriods());
        $this->assertSame('20260701', $firstPosition->getBillingPeriods()[0]->getStartDate()?->format('Ymd'));
        $this->assertSame('20260715', $firstPosition->getBillingPeriods()[0]->getEndDate()?->format('Ymd'));
        $this->assertCount(1, $firstPosition->getTaxes());
        $this->assertSame('VAT', $firstPosition->getTaxes()[0]->getCategory());
        $this->assertEqualsWithDelta(22.03, $firstPosition->getTaxes()[0]->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.0, $firstPosition->getTaxes()[0]->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertCount(1, $firstPosition->getAllowanceCharges());
        $this->assertFalse($firstPosition->getAllowanceCharges()[0]->getChargeIndicator());
        $this->assertEqualsWithDelta(1.123456, $firstPosition->getAllowanceCharges()[0]->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(1.5, $firstPosition->getAllowanceCharges()[0]->getPercent(), PHP_FLOAT_EPSILON);
        $firstPositionSummation = $firstPosition->getSummation();

        $this->assertInstanceOf(InvoiceSuitesummationLineDTO::class, $firstPositionSummation);
        $this->assertEqualsWithDelta(100.123456, $firstPositionSummation->getNetAmount(), PHP_FLOAT_EPSILON);
        $this->assertNull($firstPositionSummation->getChargeTotalAmount());
        $this->assertEqualsWithDelta(1.123456, $firstPositionSummation->getDiscountTotalAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.03, $firstPositionSummation->getTaxTotalAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(122.153456, $firstPositionSummation->getGrossAmount(), PHP_FLOAT_EPSILON);

        $secondPosition = $documentDTO->getPositions()[1];

        $this->assertSame('2', $secondPosition->getLineId());
        $secondProduct = $secondPosition->getProduct();

        $this->assertInstanceOf(InvoiceSuiteProductDTO::class, $secondProduct);
        $this->assertSame('PRODUCT-2', $secondProduct->getId());
        $this->assertSame('PRODUCT-2', $secondProduct->getName());
        $this->assertSame('INTERNO', $secondProduct->getIndustryId());
        $secondNetPrice = $secondPosition->getNetPrice();

        $this->assertInstanceOf(InvoiceSuitePriceNetDTO::class, $secondNetPrice);
        $this->assertEqualsWithDelta(100.0, $secondNetPrice->getAmount(), PHP_FLOAT_EPSILON);
        $secondPriceQuantity = $secondNetPrice->getPriceQuantity();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $secondPriceQuantity);
        $this->assertEqualsWithDelta(1.0, $secondPriceQuantity->getQuantity(), PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $secondPriceQuantity->getQuantityUnit());
        $secondBilledQuantity = $secondPosition->getQuantityBilled();

        $this->assertInstanceOf(InvoiceSuiteQuantityDTO::class, $secondBilledQuantity);
        $this->assertEqualsWithDelta(1.0, $secondBilledQuantity->getQuantity(), PHP_FLOAT_EPSILON);
        $this->assertSame('H87', $secondBilledQuantity->getQuantityUnit());
        $this->assertCount(0, $secondPosition->getBillingPeriods());
        $this->assertCount(1, $secondPosition->getTaxes());
        $this->assertEqualsWithDelta(22.0, $secondPosition->getTaxes()[0]->getAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(22.0, $secondPosition->getTaxes()[0]->getPercent(), PHP_FLOAT_EPSILON);
        $this->assertCount(0, $secondPosition->getAllowanceCharges());
        $secondPositionSummation = $secondPosition->getSummation();

        $this->assertInstanceOf(InvoiceSuitesummationLineDTO::class, $secondPositionSummation);
        $this->assertEqualsWithDelta(100.0, $secondPositionSummation->getNetAmount(), PHP_FLOAT_EPSILON);
        $this->assertNull($secondPositionSummation->getChargeTotalAmount());
        $this->assertNull($secondPositionSummation->getDiscountTotalAmount());
        $this->assertEqualsWithDelta(22.0, $secondPositionSummation->getTaxTotalAmount(), PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(122.0, $secondPositionSummation->getGrossAmount(), PHP_FLOAT_EPSILON);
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
