<?php

declare(strict_types=1);

use horstoeko\invoicesuite\InvoiceSuiteBuiltInProviders;
use horstoeko\invoicesuite\InvoiceSuiteDocumentBuilder;
use horstoeko\invoicesuite\utils\InvoiceSuiteAttachment;
use horstoeko\invoicesuite\utils\InvoiceSuitePathUtils;

/**
 * Build an Austrian CIUS-AT-GOV invoice and credit note in UBL 2.1
 *
 * All business identifiers and addresses below are demonstration data.
 * Use the supplier number and order reference assigned by the actual recipient.
 */

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/00_ExampleHelpers.php';

$sourcePdfFilename = InvoiceSuitePathUtils::combinePathWithFile(
    InvoiceSuitePathUtils::combineAllPaths(__DIR__, '..', 'tests', 'assets'),
    'pdf_plain.pdf'
);

foreach ([
    InvoiceSuiteBuiltInProviders::PEPPOL_30_CIUS_AT_GOV_INVOICE => '380',
    InvoiceSuiteBuiltInProviders::PEPPOL_30_CIUS_AT_GOV_CREDIT_NOTE => '381',
] as $providerUniqueId => $documentTypeCode) {
    $documentName = '380' === $documentTypeCode ? 'Invoice' : 'CreditNote';
    $targetXmlFilename = InvoiceSuitePathUtils::combinePathWithFile(__DIR__, '21_AustrianCiusUbl' . $documentName . '.xml');

    $documentBuilder = InvoiceSuiteDocumentBuilder::createByProviderUniqueId($providerUniqueId);

    $documentBuilder
        ->setDocumentNo('AT-' . $documentName . '-2026-0001')
        ->setDocumentType($documentTypeCode)
        ->setDocumentDate(new DateTime('2026-12-01'))
        ->setDocumentCurrency('EUR')
        ->setDocumentSellerName('Demo Supplier GmbH')
        ->setDocumentSellerId('50012345')
        ->setDocumentSellerAddress(newAddressLine1: 'Musterstrasse 1', newPostcode: '1010', newCity: 'Wien', newCountryId: 'AT')
        ->setDocumentSellerTaxRegistration('VA', 'ATU12345678')
        ->setDocumentSellerContact(newPersonName: 'Billing department', newPhoneNumber: '+43 1 5550100', newEmailAddress: 'billing@example.invalid')
        ->setDocumentSellerCommunication('9914', 'ATU12345678')
        ->setDocumentBuyerName('Demo Bundesdienststelle')
        ->setDocumentBuyerAddress(newAddressLine1: 'Beispielstrasse 2', newPostcode: '1010', newCity: 'Wien', newCountryId: 'AT')
        ->setDocumentBuyerTaxRegistration('VA', 'ATU87654321')
        ->setDocumentBuyerCommunication('9915', 'b')
        ->setDocumentBuyerReference('Z01:REPORT-42')
        ->setDocumentBuyerOrderReference('4700000001')
        ->setDocumentSupplyChainEvent(new DateTime('2026-11-30'))
        ->setDocumentPaymentMeanAsCreditTransferSepa('AT611904300234573201', 'Demo Supplier GmbH')
        ->setDocumentPaymentTerm('Payable within 14 days.', new DateTime('2026-12-15'))
        ->addDocumentTax(newTaxCategory: 'S', newTaxType: 'VAT', newBasisAmount: 100.0, newTaxAmount: 20.0, newTaxPercent: 20.0)
        ->setDocumentSummation(newNetAmount: 100.0, newTaxBasisAmount: 100.0, newTaxTotalAmount: 20.0, newGrossAmount: 120.0, newDueAmount: 120.0)
        ->addDocumentPosition('1')
        ->setDocumentPositionProductDetails(newProductName: 'Consulting services')
        ->setDocumentPositionNetPrice(50.0)
        ->setDocumentPositionQuantities(2.0, 'C62')
        ->setDocumentPositionTax(newTaxCategory: 'S', newTaxType: 'VAT', newTaxPercent: 20.0)
        ->setDocumentPositionSummation(100.0)
        ->setDocumentPositionBuyerOrderReference('4700000001', '10')
        ->addDocumentAdditionalReference(
            newReferenceNumber: 'WORK-REPORT-1',
            newDescription: 'Supporting work report',
            newInvoiceSuiteAttachment: InvoiceSuiteAttachment::fromFile($sourcePdfFilename)
        );

    if ('381' === $documentTypeCode) {
        $documentBuilder->setDocumentInvoiceReference('AT-Invoice-2026-0001', new DateTime('2026-12-01'));
    }

    $documentBuilder->saveContentToFile($targetXmlFilename);

    echo sprintf("Created Austrian CIUS-AT-GOV %s: %s\n", $documentName, $targetXmlFilename);
    echo sprintf("Format provider: %s\n", $documentBuilder->getCurrentDocumentFormatProvider()->getUniqueId());
}
