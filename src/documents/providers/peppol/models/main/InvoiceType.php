<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\peppol\models\main;

use DateTimeInterface;
use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\AccountingCustomerParty;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\AccountingSupplierParty;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\AdditionalDocumentReference;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\AllowanceCharge;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\BillingReference;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\BuyerCustomerParty;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\ContractDocumentReference;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\Delivery;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\DeliveryTerms;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\DespatchDocumentReference;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\InvoiceLine;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\InvoicePeriod;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\LegalMonetaryTotal;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\OrderReference;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\OriginatorDocumentReference;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\PayeeParty;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\PaymentAlternativeExchangeRate;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\PaymentExchangeRate;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\PaymentMeans;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\PaymentTerms;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\PrepaidPayment;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\PricingExchangeRate;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\ProjectReference;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\ReceiptDocumentReference;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\SellerSupplierParty;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\Signature;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\StatementDocumentReference;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\TaxExchangeRate;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\TaxRepresentativeParty;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\TaxTotal;
use horstoeko\invoicesuite\documents\providers\peppol\models\cac\WithholdingTaxTotal;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AccountingCost;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AccountingCostCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\BuyerReference;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\CustomizationID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\DocumentCurrencyCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\InvoiceTypeCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\LineCountNumeric;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Note;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PaymentAlternativeCurrencyCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PaymentCurrencyCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PricingCurrencyCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ProfileExecutionID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ProfileID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TaxCurrencyCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\UBLVersionID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\UUID;
use horstoeko\invoicesuite\documents\providers\peppol\models\ext\UBLExtension;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * UBL invoice document type.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
#[JMS\XmlNamespace(uri: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2', prefix: 'cac')]
#[JMS\XmlNamespace(uri: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2', prefix: 'cbc')]
#[JMS\XmlNamespace(uri: 'urn:oasis:names:specification:ubl:schema:xsd:CommonExtensionComponents-2', prefix: 'cec')]
class InvoiceType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|array<UBLExtension>
     */
    #[JMS\Accessor(getter: 'getUBLExtensions', setter: 'setUBLExtensions')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('UBLExtensions')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\ext\UBLExtension>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonExtensionComponents-2')]
    #[JMS\XmlList(entry: 'UBLExtension', inline: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonExtensionComponents-2')]
    private $uBLExtensions;

    /**
     * @var null|UBLVersionID
     */
    #[JMS\Accessor(getter: 'getUBLVersionID', setter: 'setUBLVersionID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('UBLVersionID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\UBLVersionID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $uBLVersionID;

    /**
     * @var null|CustomizationID
     */
    #[JMS\Accessor(getter: 'getCustomizationID', setter: 'setCustomizationID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('CustomizationID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\CustomizationID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $customizationID;

    /**
     * @var null|ProfileID
     */
    #[JMS\Accessor(getter: 'getProfileID', setter: 'setProfileID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ProfileID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ProfileID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $profileID;

    /**
     * @var null|ProfileExecutionID
     */
    #[JMS\Accessor(getter: 'getProfileExecutionID', setter: 'setProfileExecutionID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ProfileExecutionID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ProfileExecutionID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $profileExecutionID;

    /**
     * @var null|ID
     */
    #[JMS\Accessor(getter: 'getID', setter: 'setID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $iD;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getCopyIndicator', setter: 'setCopyIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('CopyIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $copyIndicator;

    /**
     * @var null|UUID
     */
    #[JMS\Accessor(getter: 'getUUID', setter: 'setUUID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('UUID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\UUID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $uUID;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getIssueDate', setter: 'setIssueDate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('IssueDate')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $issueDate;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getIssueTime', setter: 'setIssueTime')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('IssueTime')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Time')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $issueTime;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getDueDate', setter: 'setDueDate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DueDate')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $dueDate;

    /**
     * @var null|InvoiceTypeCode
     */
    #[JMS\Accessor(getter: 'getInvoiceTypeCode', setter: 'setInvoiceTypeCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('InvoiceTypeCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\InvoiceTypeCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $invoiceTypeCode;

    /**
     * @var null|array<Note>
     */
    #[JMS\Accessor(getter: 'getNote', setter: 'setNote')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Note')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Note>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'Note', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $note;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getTaxPointDate', setter: 'setTaxPointDate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TaxPointDate')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $taxPointDate;

    /**
     * @var null|DocumentCurrencyCode
     */
    #[JMS\Accessor(getter: 'getDocumentCurrencyCode', setter: 'setDocumentCurrencyCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DocumentCurrencyCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\DocumentCurrencyCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $documentCurrencyCode;

    /**
     * @var null|TaxCurrencyCode
     */
    #[JMS\Accessor(getter: 'getTaxCurrencyCode', setter: 'setTaxCurrencyCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TaxCurrencyCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TaxCurrencyCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $taxCurrencyCode;

    /**
     * @var null|PricingCurrencyCode
     */
    #[JMS\Accessor(getter: 'getPricingCurrencyCode', setter: 'setPricingCurrencyCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PricingCurrencyCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PricingCurrencyCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $pricingCurrencyCode;

    /**
     * @var null|PaymentCurrencyCode
     */
    #[JMS\Accessor(getter: 'getPaymentCurrencyCode', setter: 'setPaymentCurrencyCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PaymentCurrencyCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PaymentCurrencyCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $paymentCurrencyCode;

    /**
     * @var null|PaymentAlternativeCurrencyCode
     */
    #[JMS\Accessor(getter: 'getPaymentAlternativeCurrencyCode', setter: 'setPaymentAlternativeCurrencyCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PaymentAlternativeCurrencyCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PaymentAlternativeCurrencyCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $paymentAlternativeCurrencyCode;

    /**
     * @var null|AccountingCostCode
     */
    #[JMS\Accessor(getter: 'getAccountingCostCode', setter: 'setAccountingCostCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AccountingCostCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AccountingCostCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $accountingCostCode;

    /**
     * @var null|AccountingCost
     */
    #[JMS\Accessor(getter: 'getAccountingCost', setter: 'setAccountingCost')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AccountingCost')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AccountingCost')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $accountingCost;

    /**
     * @var null|LineCountNumeric
     */
    #[JMS\Accessor(getter: 'getLineCountNumeric', setter: 'setLineCountNumeric')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('LineCountNumeric')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\LineCountNumeric')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $lineCountNumeric;

    /**
     * @var null|BuyerReference
     */
    #[JMS\Accessor(getter: 'getBuyerReference', setter: 'setBuyerReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('BuyerReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\BuyerReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $buyerReference;

    /**
     * @var null|array<InvoicePeriod>
     */
    #[JMS\Accessor(getter: 'getInvoicePeriod', setter: 'setInvoicePeriod')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('InvoicePeriod')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\InvoicePeriod>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'InvoicePeriod', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $invoicePeriod;

    /**
     * @var null|OrderReference
     */
    #[JMS\Accessor(getter: 'getOrderReference', setter: 'setOrderReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('OrderReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\OrderReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $orderReference;

    /**
     * @var null|array<BillingReference>
     */
    #[JMS\Accessor(getter: 'getBillingReference', setter: 'setBillingReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('BillingReference')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\BillingReference>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'BillingReference', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $billingReference;

    /**
     * @var null|array<DespatchDocumentReference>
     */
    #[JMS\Accessor(getter: 'getDespatchDocumentReference', setter: 'setDespatchDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DespatchDocumentReference')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\DespatchDocumentReference>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'DespatchDocumentReference', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $despatchDocumentReference;

    /**
     * @var null|array<ReceiptDocumentReference>
     */
    #[JMS\Accessor(getter: 'getReceiptDocumentReference', setter: 'setReceiptDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ReceiptDocumentReference')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ReceiptDocumentReference>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ReceiptDocumentReference', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $receiptDocumentReference;

    /**
     * @var null|array<StatementDocumentReference>
     */
    #[JMS\Accessor(getter: 'getStatementDocumentReference', setter: 'setStatementDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('StatementDocumentReference')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\StatementDocumentReference>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'StatementDocumentReference', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $statementDocumentReference;

    /**
     * @var null|array<OriginatorDocumentReference>
     */
    #[JMS\Accessor(getter: 'getOriginatorDocumentReference', setter: 'setOriginatorDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('OriginatorDocumentReference')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\OriginatorDocumentReference>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'OriginatorDocumentReference', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $originatorDocumentReference;

    /**
     * @var null|array<ContractDocumentReference>
     */
    #[JMS\Accessor(getter: 'getContractDocumentReference', setter: 'setContractDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ContractDocumentReference')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ContractDocumentReference>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ContractDocumentReference', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $contractDocumentReference;

    /**
     * @var null|array<AdditionalDocumentReference>
     */
    #[JMS\Accessor(getter: 'getAdditionalDocumentReference', setter: 'setAdditionalDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AdditionalDocumentReference')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\AdditionalDocumentReference>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'AdditionalDocumentReference', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $additionalDocumentReference;

    /**
     * @var null|array<ProjectReference>
     */
    #[JMS\Accessor(getter: 'getProjectReference', setter: 'setProjectReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ProjectReference')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ProjectReference>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ProjectReference', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $projectReference;

    /**
     * @var null|array<Signature>
     */
    #[JMS\Accessor(getter: 'getSignature', setter: 'setSignature')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Signature')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\Signature>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'Signature', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $signature;

    /**
     * @var null|AccountingSupplierParty
     */
    #[JMS\Accessor(getter: 'getAccountingSupplierParty', setter: 'setAccountingSupplierParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AccountingSupplierParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\AccountingSupplierParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $accountingSupplierParty;

    /**
     * @var null|AccountingCustomerParty
     */
    #[JMS\Accessor(getter: 'getAccountingCustomerParty', setter: 'setAccountingCustomerParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AccountingCustomerParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\AccountingCustomerParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $accountingCustomerParty;

    /**
     * @var null|PayeeParty
     */
    #[JMS\Accessor(getter: 'getPayeeParty', setter: 'setPayeeParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PayeeParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\PayeeParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $payeeParty;

    /**
     * @var null|BuyerCustomerParty
     */
    #[JMS\Accessor(getter: 'getBuyerCustomerParty', setter: 'setBuyerCustomerParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('BuyerCustomerParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\BuyerCustomerParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $buyerCustomerParty;

    /**
     * @var null|SellerSupplierParty
     */
    #[JMS\Accessor(getter: 'getSellerSupplierParty', setter: 'setSellerSupplierParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SellerSupplierParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\SellerSupplierParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $sellerSupplierParty;

    /**
     * @var null|TaxRepresentativeParty
     */
    #[JMS\Accessor(getter: 'getTaxRepresentativeParty', setter: 'setTaxRepresentativeParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TaxRepresentativeParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\TaxRepresentativeParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $taxRepresentativeParty;

    /**
     * @var null|array<Delivery>
     */
    #[JMS\Accessor(getter: 'getDelivery', setter: 'setDelivery')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Delivery')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\Delivery>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'Delivery', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $delivery;

    /**
     * @var null|DeliveryTerms
     */
    #[JMS\Accessor(getter: 'getDeliveryTerms', setter: 'setDeliveryTerms')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DeliveryTerms')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\DeliveryTerms')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $deliveryTerms;

    /**
     * @var null|array<PaymentMeans>
     */
    #[JMS\Accessor(getter: 'getPaymentMeans', setter: 'setPaymentMeans')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PaymentMeans')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\PaymentMeans>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'PaymentMeans', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $paymentMeans;

    /**
     * @var null|array<PaymentTerms>
     */
    #[JMS\Accessor(getter: 'getPaymentTerms', setter: 'setPaymentTerms')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PaymentTerms')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\PaymentTerms>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'PaymentTerms', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $paymentTerms;

    /**
     * @var null|array<PrepaidPayment>
     */
    #[JMS\Accessor(getter: 'getPrepaidPayment', setter: 'setPrepaidPayment')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PrepaidPayment')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\PrepaidPayment>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'PrepaidPayment', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $prepaidPayment;

    /**
     * @var null|array<AllowanceCharge>
     */
    #[JMS\Accessor(getter: 'getAllowanceCharge', setter: 'setAllowanceCharge')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AllowanceCharge')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\AllowanceCharge>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'AllowanceCharge', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $allowanceCharge;

    /**
     * @var null|TaxExchangeRate
     */
    #[JMS\Accessor(getter: 'getTaxExchangeRate', setter: 'setTaxExchangeRate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TaxExchangeRate')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\TaxExchangeRate')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $taxExchangeRate;

    /**
     * @var null|PricingExchangeRate
     */
    #[JMS\Accessor(getter: 'getPricingExchangeRate', setter: 'setPricingExchangeRate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PricingExchangeRate')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\PricingExchangeRate')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $pricingExchangeRate;

    /**
     * @var null|PaymentExchangeRate
     */
    #[JMS\Accessor(getter: 'getPaymentExchangeRate', setter: 'setPaymentExchangeRate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PaymentExchangeRate')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\PaymentExchangeRate')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $paymentExchangeRate;

    /**
     * @var null|PaymentAlternativeExchangeRate
     */
    #[JMS\Accessor(getter: 'getPaymentAlternativeExchangeRate', setter: 'setPaymentAlternativeExchangeRate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PaymentAlternativeExchangeRate')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\PaymentAlternativeExchangeRate')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $paymentAlternativeExchangeRate;

    /**
     * @var null|array<TaxTotal>
     */
    #[JMS\Accessor(getter: 'getTaxTotal', setter: 'setTaxTotal')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TaxTotal')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\TaxTotal>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'TaxTotal', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $taxTotal;

    /**
     * @var null|array<WithholdingTaxTotal>
     */
    #[JMS\Accessor(getter: 'getWithholdingTaxTotal', setter: 'setWithholdingTaxTotal')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('WithholdingTaxTotal')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\WithholdingTaxTotal>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'WithholdingTaxTotal', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $withholdingTaxTotal;

    /**
     * @var null|LegalMonetaryTotal
     */
    #[JMS\Accessor(getter: 'getLegalMonetaryTotal', setter: 'setLegalMonetaryTotal')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('LegalMonetaryTotal')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\LegalMonetaryTotal')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $legalMonetaryTotal;

    /**
     * @var null|array<InvoiceLine>
     */
    #[JMS\Accessor(getter: 'getInvoiceLine', setter: 'setInvoiceLine')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('InvoiceLine')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\InvoiceLine>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'InvoiceLine', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $invoiceLine;

    /**
     * @return null|array<UBLExtension>
     */
    public function getUBLExtensions(): ?array
    {
        return $this->uBLExtensions;
    }

    /**
     * @param  null|array<UBLExtension> $uBLExtensions
     * @return static
     */
    public function setUBLExtensions(
        ?array $uBLExtensions = null
    ): static {
        $this->uBLExtensions = $uBLExtensions;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetUBLExtensions(): static
    {
        $this->uBLExtensions = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearUBLExtensions(): static
    {
        $this->uBLExtensions = [];

        return $this;
    }

    /**
     * @return null|UBLExtension
     */
    public function firstUBLExtensions(): ?UBLExtension
    {
        $uBLExtensions = $this->uBLExtensions ?? [];
        $uBLExtensions = InvoiceSuiteArrayUtils::first($uBLExtensions);

        if (false === $uBLExtensions) {
            return null;
        }

        return $uBLExtensions;
    }

    /**
     * @return null|UBLExtension
     */
    public function lastUBLExtensions(): ?UBLExtension
    {
        $uBLExtensions = $this->uBLExtensions ?? [];
        $uBLExtensions = InvoiceSuiteArrayUtils::last($uBLExtensions);

        if (false === $uBLExtensions) {
            return null;
        }

        return $uBLExtensions;
    }

    /**
     * @param  UBLExtension $uBLExtensions
     * @return static
     */
    public function addToUBLExtensions(
        UBLExtension $uBLExtensions
    ): static {
        $this->uBLExtensions[] = $uBLExtensions;

        return $this;
    }

    /**
     * @return UBLExtension
     */
    public function addToUBLExtensionsWithCreate(): UBLExtension
    {
        $this->addToUBLExtensions($uBLExtensions = new UBLExtension());

        return $uBLExtensions;
    }

    /**
     * @param  UBLExtension $uBLExtensions
     * @return static
     */
    public function addOnceToUBLExtensions(
        UBLExtension $uBLExtensions
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->uBLExtensions)) {
            $this->uBLExtensions = [];
        }

        $this->uBLExtensions[0] = $uBLExtensions;

        return $this;
    }

    /**
     * @return UBLExtension
     */
    public function addOnceToUBLExtensionsWithCreate(): UBLExtension
    {
        if (!InvoiceSuiteArrayUtils::is($this->uBLExtensions)) {
            $this->uBLExtensions = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->uBLExtensions)) {
            $this->addOnceToUBLExtensions(new UBLExtension());
        }

        return $this->uBLExtensions[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(UBLExtension): mixed $callback
     * @return static
     */
    public function forEachUBLExtensions(
        callable $callback
    ): static {
        foreach ($this->uBLExtensions ?? [] as $uBLExtension) {
            $callback($uBLExtension);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(UBLExtension): mixed  $callback
     * @return array<array-key, UBLExtension>
     */
    public function filterUBLExtensions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->uBLExtensions ?? [], $callback);
    }

    /**
     * @return null|UBLVersionID
     */
    public function getUBLVersionID(): ?UBLVersionID
    {
        return $this->uBLVersionID;
    }

    /**
     * @return UBLVersionID
     */
    public function getUBLVersionIDWithCreate(): UBLVersionID
    {
        $this->uBLVersionID ??= new UBLVersionID();

        return $this->uBLVersionID;
    }

    /**
     * @param  null|UBLVersionID $uBLVersionID
     * @return static
     */
    public function setUBLVersionID(
        ?UBLVersionID $uBLVersionID = null
    ): static {
        $this->uBLVersionID = $uBLVersionID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetUBLVersionID(): static
    {
        $this->uBLVersionID = null;

        return $this;
    }

    /**
     * @return null|CustomizationID
     */
    public function getCustomizationID(): ?CustomizationID
    {
        return $this->customizationID;
    }

    /**
     * @return CustomizationID
     */
    public function getCustomizationIDWithCreate(): CustomizationID
    {
        $this->customizationID ??= new CustomizationID();

        return $this->customizationID;
    }

    /**
     * @param  null|CustomizationID $customizationID
     * @return static
     */
    public function setCustomizationID(
        ?CustomizationID $customizationID = null
    ): static {
        $this->customizationID = $customizationID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCustomizationID(): static
    {
        $this->customizationID = null;

        return $this;
    }

    /**
     * @return null|ProfileID
     */
    public function getProfileID(): ?ProfileID
    {
        return $this->profileID;
    }

    /**
     * @return ProfileID
     */
    public function getProfileIDWithCreate(): ProfileID
    {
        $this->profileID ??= new ProfileID();

        return $this->profileID;
    }

    /**
     * @param  null|ProfileID $profileID
     * @return static
     */
    public function setProfileID(
        ?ProfileID $profileID = null
    ): static {
        $this->profileID = $profileID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetProfileID(): static
    {
        $this->profileID = null;

        return $this;
    }

    /**
     * @return null|ProfileExecutionID
     */
    public function getProfileExecutionID(): ?ProfileExecutionID
    {
        return $this->profileExecutionID;
    }

    /**
     * @return ProfileExecutionID
     */
    public function getProfileExecutionIDWithCreate(): ProfileExecutionID
    {
        $this->profileExecutionID ??= new ProfileExecutionID();

        return $this->profileExecutionID;
    }

    /**
     * @param  null|ProfileExecutionID $profileExecutionID
     * @return static
     */
    public function setProfileExecutionID(
        ?ProfileExecutionID $profileExecutionID = null
    ): static {
        $this->profileExecutionID = $profileExecutionID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetProfileExecutionID(): static
    {
        $this->profileExecutionID = null;

        return $this;
    }

    /**
     * @return null|ID
     */
    public function getID(): ?ID
    {
        return $this->iD;
    }

    /**
     * @return ID
     */
    public function getIDWithCreate(): ID
    {
        $this->iD ??= new ID();

        return $this->iD;
    }

    /**
     * @param  null|ID $iD
     * @return static
     */
    public function setID(
        ?ID $iD = null
    ): static {
        $this->iD = $iD;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetID(): static
    {
        $this->iD = null;

        return $this;
    }

    /**
     * @return null|bool
     */
    public function getCopyIndicator(): ?bool
    {
        return $this->copyIndicator;
    }

    /**
     * @param  null|bool $copyIndicator
     * @return static
     */
    public function setCopyIndicator(
        ?bool $copyIndicator = null
    ): static {
        $this->copyIndicator = $copyIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCopyIndicator(): static
    {
        $this->copyIndicator = null;

        return $this;
    }

    /**
     * @return null|UUID
     */
    public function getUUID(): ?UUID
    {
        return $this->uUID;
    }

    /**
     * @return UUID
     */
    public function getUUIDWithCreate(): UUID
    {
        $this->uUID ??= new UUID();

        return $this->uUID;
    }

    /**
     * @param  null|UUID $uUID
     * @return static
     */
    public function setUUID(
        ?UUID $uUID = null
    ): static {
        $this->uUID = $uUID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetUUID(): static
    {
        $this->uUID = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getIssueDate(): ?DateTimeInterface
    {
        return $this->issueDate;
    }

    /**
     * @param  null|DateTimeInterface $issueDate
     * @return static
     */
    public function setIssueDate(
        ?DateTimeInterface $issueDate = null
    ): static {
        $this->issueDate = $issueDate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetIssueDate(): static
    {
        $this->issueDate = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getIssueTime(): ?DateTimeInterface
    {
        return $this->issueTime;
    }

    /**
     * @param  null|DateTimeInterface $issueTime
     * @return static
     */
    public function setIssueTime(
        ?DateTimeInterface $issueTime = null
    ): static {
        $this->issueTime = $issueTime;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetIssueTime(): static
    {
        $this->issueTime = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getDueDate(): ?DateTimeInterface
    {
        return $this->dueDate;
    }

    /**
     * @param  null|DateTimeInterface $dueDate
     * @return static
     */
    public function setDueDate(
        ?DateTimeInterface $dueDate = null
    ): static {
        $this->dueDate = $dueDate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDueDate(): static
    {
        $this->dueDate = null;

        return $this;
    }

    /**
     * @return null|InvoiceTypeCode
     */
    public function getInvoiceTypeCode(): ?InvoiceTypeCode
    {
        return $this->invoiceTypeCode;
    }

    /**
     * @return InvoiceTypeCode
     */
    public function getInvoiceTypeCodeWithCreate(): InvoiceTypeCode
    {
        $this->invoiceTypeCode ??= new InvoiceTypeCode();

        return $this->invoiceTypeCode;
    }

    /**
     * @param  null|InvoiceTypeCode $invoiceTypeCode
     * @return static
     */
    public function setInvoiceTypeCode(
        ?InvoiceTypeCode $invoiceTypeCode = null
    ): static {
        $this->invoiceTypeCode = $invoiceTypeCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetInvoiceTypeCode(): static
    {
        $this->invoiceTypeCode = null;

        return $this;
    }

    /**
     * @return null|array<Note>
     */
    public function getNote(): ?array
    {
        return $this->note;
    }

    /**
     * @param  null|array<Note> $note
     * @return static
     */
    public function setNote(
        ?array $note = null
    ): static {
        $this->note = $note;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetNote(): static
    {
        $this->note = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearNote(): static
    {
        $this->note = [];

        return $this;
    }

    /**
     * @return null|Note
     */
    public function firstNote(): ?Note
    {
        $note = $this->note ?? [];
        $note = InvoiceSuiteArrayUtils::first($note);

        if (false === $note) {
            return null;
        }

        return $note;
    }

    /**
     * @return null|Note
     */
    public function lastNote(): ?Note
    {
        $note = $this->note ?? [];
        $note = InvoiceSuiteArrayUtils::last($note);

        if (false === $note) {
            return null;
        }

        return $note;
    }

    /**
     * @param  Note   $note
     * @return static
     */
    public function addToNote(
        Note $note
    ): static {
        $this->note[] = $note;

        return $this;
    }

    /**
     * @return Note
     */
    public function addToNoteWithCreate(): Note
    {
        $this->addToNote($note = new Note());

        return $note;
    }

    /**
     * @param  Note   $note
     * @return static
     */
    public function addOnceToNote(
        Note $note
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->note)) {
            $this->note = [];
        }

        $this->note[0] = $note;

        return $this;
    }

    /**
     * @return Note
     */
    public function addOnceToNoteWithCreate(): Note
    {
        if (!InvoiceSuiteArrayUtils::is($this->note)) {
            $this->note = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->note)) {
            $this->addOnceToNote(new Note());
        }

        return $this->note[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Note): mixed $callback
     * @return static
     */
    public function forEachNote(
        callable $callback
    ): static {
        foreach ($this->note ?? [] as $note) {
            $callback($note);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Note): mixed  $callback
     * @return array<array-key, Note>
     */
    public function filterNotes(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->note ?? [], $callback);
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getTaxPointDate(): ?DateTimeInterface
    {
        return $this->taxPointDate;
    }

    /**
     * @param  null|DateTimeInterface $taxPointDate
     * @return static
     */
    public function setTaxPointDate(
        ?DateTimeInterface $taxPointDate = null
    ): static {
        $this->taxPointDate = $taxPointDate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTaxPointDate(): static
    {
        $this->taxPointDate = null;

        return $this;
    }

    /**
     * @return null|DocumentCurrencyCode
     */
    public function getDocumentCurrencyCode(): ?DocumentCurrencyCode
    {
        return $this->documentCurrencyCode;
    }

    /**
     * @return DocumentCurrencyCode
     */
    public function getDocumentCurrencyCodeWithCreate(): DocumentCurrencyCode
    {
        $this->documentCurrencyCode ??= new DocumentCurrencyCode();

        return $this->documentCurrencyCode;
    }

    /**
     * @param  null|DocumentCurrencyCode $documentCurrencyCode
     * @return static
     */
    public function setDocumentCurrencyCode(
        ?DocumentCurrencyCode $documentCurrencyCode = null
    ): static {
        $this->documentCurrencyCode = $documentCurrencyCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDocumentCurrencyCode(): static
    {
        $this->documentCurrencyCode = null;

        return $this;
    }

    /**
     * @return null|TaxCurrencyCode
     */
    public function getTaxCurrencyCode(): ?TaxCurrencyCode
    {
        return $this->taxCurrencyCode;
    }

    /**
     * @return TaxCurrencyCode
     */
    public function getTaxCurrencyCodeWithCreate(): TaxCurrencyCode
    {
        $this->taxCurrencyCode ??= new TaxCurrencyCode();

        return $this->taxCurrencyCode;
    }

    /**
     * @param  null|TaxCurrencyCode $taxCurrencyCode
     * @return static
     */
    public function setTaxCurrencyCode(
        ?TaxCurrencyCode $taxCurrencyCode = null
    ): static {
        $this->taxCurrencyCode = $taxCurrencyCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTaxCurrencyCode(): static
    {
        $this->taxCurrencyCode = null;

        return $this;
    }

    /**
     * @return null|PricingCurrencyCode
     */
    public function getPricingCurrencyCode(): ?PricingCurrencyCode
    {
        return $this->pricingCurrencyCode;
    }

    /**
     * @return PricingCurrencyCode
     */
    public function getPricingCurrencyCodeWithCreate(): PricingCurrencyCode
    {
        $this->pricingCurrencyCode ??= new PricingCurrencyCode();

        return $this->pricingCurrencyCode;
    }

    /**
     * @param  null|PricingCurrencyCode $pricingCurrencyCode
     * @return static
     */
    public function setPricingCurrencyCode(
        ?PricingCurrencyCode $pricingCurrencyCode = null
    ): static {
        $this->pricingCurrencyCode = $pricingCurrencyCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPricingCurrencyCode(): static
    {
        $this->pricingCurrencyCode = null;

        return $this;
    }

    /**
     * @return null|PaymentCurrencyCode
     */
    public function getPaymentCurrencyCode(): ?PaymentCurrencyCode
    {
        return $this->paymentCurrencyCode;
    }

    /**
     * @return PaymentCurrencyCode
     */
    public function getPaymentCurrencyCodeWithCreate(): PaymentCurrencyCode
    {
        $this->paymentCurrencyCode ??= new PaymentCurrencyCode();

        return $this->paymentCurrencyCode;
    }

    /**
     * @param  null|PaymentCurrencyCode $paymentCurrencyCode
     * @return static
     */
    public function setPaymentCurrencyCode(
        ?PaymentCurrencyCode $paymentCurrencyCode = null
    ): static {
        $this->paymentCurrencyCode = $paymentCurrencyCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPaymentCurrencyCode(): static
    {
        $this->paymentCurrencyCode = null;

        return $this;
    }

    /**
     * @return null|PaymentAlternativeCurrencyCode
     */
    public function getPaymentAlternativeCurrencyCode(): ?PaymentAlternativeCurrencyCode
    {
        return $this->paymentAlternativeCurrencyCode;
    }

    /**
     * @return PaymentAlternativeCurrencyCode
     */
    public function getPaymentAlternativeCurrencyCodeWithCreate(): PaymentAlternativeCurrencyCode
    {
        $this->paymentAlternativeCurrencyCode ??= new PaymentAlternativeCurrencyCode();

        return $this->paymentAlternativeCurrencyCode;
    }

    /**
     * @param  null|PaymentAlternativeCurrencyCode $paymentAlternativeCurrencyCode
     * @return static
     */
    public function setPaymentAlternativeCurrencyCode(
        ?PaymentAlternativeCurrencyCode $paymentAlternativeCurrencyCode = null,
    ): static {
        $this->paymentAlternativeCurrencyCode = $paymentAlternativeCurrencyCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPaymentAlternativeCurrencyCode(): static
    {
        $this->paymentAlternativeCurrencyCode = null;

        return $this;
    }

    /**
     * @return null|AccountingCostCode
     */
    public function getAccountingCostCode(): ?AccountingCostCode
    {
        return $this->accountingCostCode;
    }

    /**
     * @return AccountingCostCode
     */
    public function getAccountingCostCodeWithCreate(): AccountingCostCode
    {
        $this->accountingCostCode ??= new AccountingCostCode();

        return $this->accountingCostCode;
    }

    /**
     * @param  null|AccountingCostCode $accountingCostCode
     * @return static
     */
    public function setAccountingCostCode(
        ?AccountingCostCode $accountingCostCode = null
    ): static {
        $this->accountingCostCode = $accountingCostCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAccountingCostCode(): static
    {
        $this->accountingCostCode = null;

        return $this;
    }

    /**
     * @return null|AccountingCost
     */
    public function getAccountingCost(): ?AccountingCost
    {
        return $this->accountingCost;
    }

    /**
     * @return AccountingCost
     */
    public function getAccountingCostWithCreate(): AccountingCost
    {
        $this->accountingCost ??= new AccountingCost();

        return $this->accountingCost;
    }

    /**
     * @param  null|AccountingCost $accountingCost
     * @return static
     */
    public function setAccountingCost(
        ?AccountingCost $accountingCost = null
    ): static {
        $this->accountingCost = $accountingCost;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAccountingCost(): static
    {
        $this->accountingCost = null;

        return $this;
    }

    /**
     * @return null|LineCountNumeric
     */
    public function getLineCountNumeric(): ?LineCountNumeric
    {
        return $this->lineCountNumeric;
    }

    /**
     * @return LineCountNumeric
     */
    public function getLineCountNumericWithCreate(): LineCountNumeric
    {
        $this->lineCountNumeric ??= new LineCountNumeric();

        return $this->lineCountNumeric;
    }

    /**
     * @param  null|LineCountNumeric $lineCountNumeric
     * @return static
     */
    public function setLineCountNumeric(
        ?LineCountNumeric $lineCountNumeric = null
    ): static {
        $this->lineCountNumeric = $lineCountNumeric;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLineCountNumeric(): static
    {
        $this->lineCountNumeric = null;

        return $this;
    }

    /**
     * @return null|BuyerReference
     */
    public function getBuyerReference(): ?BuyerReference
    {
        return $this->buyerReference;
    }

    /**
     * @return BuyerReference
     */
    public function getBuyerReferenceWithCreate(): BuyerReference
    {
        $this->buyerReference ??= new BuyerReference();

        return $this->buyerReference;
    }

    /**
     * @param  null|BuyerReference $buyerReference
     * @return static
     */
    public function setBuyerReference(
        ?BuyerReference $buyerReference = null
    ): static {
        $this->buyerReference = $buyerReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetBuyerReference(): static
    {
        $this->buyerReference = null;

        return $this;
    }

    /**
     * @return null|array<InvoicePeriod>
     */
    public function getInvoicePeriod(): ?array
    {
        return $this->invoicePeriod;
    }

    /**
     * @param  null|array<InvoicePeriod> $invoicePeriod
     * @return static
     */
    public function setInvoicePeriod(
        ?array $invoicePeriod = null
    ): static {
        $this->invoicePeriod = $invoicePeriod;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetInvoicePeriod(): static
    {
        $this->invoicePeriod = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearInvoicePeriod(): static
    {
        $this->invoicePeriod = [];

        return $this;
    }

    /**
     * @return null|InvoicePeriod
     */
    public function firstInvoicePeriod(): ?InvoicePeriod
    {
        $invoicePeriod = $this->invoicePeriod ?? [];
        $invoicePeriod = InvoiceSuiteArrayUtils::first($invoicePeriod);

        if (false === $invoicePeriod) {
            return null;
        }

        return $invoicePeriod;
    }

    /**
     * @return null|InvoicePeriod
     */
    public function lastInvoicePeriod(): ?InvoicePeriod
    {
        $invoicePeriod = $this->invoicePeriod ?? [];
        $invoicePeriod = InvoiceSuiteArrayUtils::last($invoicePeriod);

        if (false === $invoicePeriod) {
            return null;
        }

        return $invoicePeriod;
    }

    /**
     * @param  InvoicePeriod $invoicePeriod
     * @return static
     */
    public function addToInvoicePeriod(
        InvoicePeriod $invoicePeriod
    ): static {
        $this->invoicePeriod[] = $invoicePeriod;

        return $this;
    }

    /**
     * @return InvoicePeriod
     */
    public function addToInvoicePeriodWithCreate(): InvoicePeriod
    {
        $this->addToInvoicePeriod($invoicePeriod = new InvoicePeriod());

        return $invoicePeriod;
    }

    /**
     * @param  InvoicePeriod $invoicePeriod
     * @return static
     */
    public function addOnceToInvoicePeriod(
        InvoicePeriod $invoicePeriod
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->invoicePeriod)) {
            $this->invoicePeriod = [];
        }

        $this->invoicePeriod[0] = $invoicePeriod;

        return $this;
    }

    /**
     * @return InvoicePeriod
     */
    public function addOnceToInvoicePeriodWithCreate(): InvoicePeriod
    {
        if (!InvoiceSuiteArrayUtils::is($this->invoicePeriod)) {
            $this->invoicePeriod = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->invoicePeriod)) {
            $this->addOnceToInvoicePeriod(new InvoicePeriod());
        }

        return $this->invoicePeriod[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(InvoicePeriod): mixed $callback
     * @return static
     */
    public function forEachInvoicePeriod(
        callable $callback
    ): static {
        foreach ($this->invoicePeriod ?? [] as $invoicePeriod) {
            $callback($invoicePeriod);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(InvoicePeriod): mixed  $callback
     * @return array<array-key, InvoicePeriod>
     */
    public function filterInvoicePeriods(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->invoicePeriod ?? [], $callback);
    }

    /**
     * @return null|OrderReference
     */
    public function getOrderReference(): ?OrderReference
    {
        return $this->orderReference;
    }

    /**
     * @return OrderReference
     */
    public function getOrderReferenceWithCreate(): OrderReference
    {
        $this->orderReference ??= new OrderReference();

        return $this->orderReference;
    }

    /**
     * @param  null|OrderReference $orderReference
     * @return static
     */
    public function setOrderReference(
        ?OrderReference $orderReference = null
    ): static {
        $this->orderReference = $orderReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetOrderReference(): static
    {
        $this->orderReference = null;

        return $this;
    }

    /**
     * @return null|array<BillingReference>
     */
    public function getBillingReference(): ?array
    {
        return $this->billingReference;
    }

    /**
     * @param  null|array<BillingReference> $billingReference
     * @return static
     */
    public function setBillingReference(
        ?array $billingReference = null
    ): static {
        $this->billingReference = $billingReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetBillingReference(): static
    {
        $this->billingReference = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearBillingReference(): static
    {
        $this->billingReference = [];

        return $this;
    }

    /**
     * @return null|BillingReference
     */
    public function firstBillingReference(): ?BillingReference
    {
        $billingReference = $this->billingReference ?? [];
        $billingReference = InvoiceSuiteArrayUtils::first($billingReference);

        if (false === $billingReference) {
            return null;
        }

        return $billingReference;
    }

    /**
     * @return null|BillingReference
     */
    public function lastBillingReference(): ?BillingReference
    {
        $billingReference = $this->billingReference ?? [];
        $billingReference = InvoiceSuiteArrayUtils::last($billingReference);

        if (false === $billingReference) {
            return null;
        }

        return $billingReference;
    }

    /**
     * @param  BillingReference $billingReference
     * @return static
     */
    public function addToBillingReference(
        BillingReference $billingReference
    ): static {
        $this->billingReference[] = $billingReference;

        return $this;
    }

    /**
     * @return BillingReference
     */
    public function addToBillingReferenceWithCreate(): BillingReference
    {
        $this->addToBillingReference($billingReference = new BillingReference());

        return $billingReference;
    }

    /**
     * @param  BillingReference $billingReference
     * @return static
     */
    public function addOnceToBillingReference(
        BillingReference $billingReference
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->billingReference)) {
            $this->billingReference = [];
        }

        $this->billingReference[0] = $billingReference;

        return $this;
    }

    /**
     * @return BillingReference
     */
    public function addOnceToBillingReferenceWithCreate(): BillingReference
    {
        if (!InvoiceSuiteArrayUtils::is($this->billingReference)) {
            $this->billingReference = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->billingReference)) {
            $this->addOnceToBillingReference(new BillingReference());
        }

        return $this->billingReference[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(BillingReference): mixed $callback
     * @return static
     */
    public function forEachBillingReference(
        callable $callback
    ): static {
        foreach ($this->billingReference ?? [] as $billingReference) {
            $callback($billingReference);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(BillingReference): mixed  $callback
     * @return array<array-key, BillingReference>
     */
    public function filterBillingReferences(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->billingReference ?? [], $callback);
    }

    /**
     * @return null|array<DespatchDocumentReference>
     */
    public function getDespatchDocumentReference(): ?array
    {
        return $this->despatchDocumentReference;
    }

    /**
     * @param  null|array<DespatchDocumentReference> $despatchDocumentReference
     * @return static
     */
    public function setDespatchDocumentReference(
        ?array $despatchDocumentReference = null
    ): static {
        $this->despatchDocumentReference = $despatchDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDespatchDocumentReference(): static
    {
        $this->despatchDocumentReference = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearDespatchDocumentReference(): static
    {
        $this->despatchDocumentReference = [];

        return $this;
    }

    /**
     * @return null|DespatchDocumentReference
     */
    public function firstDespatchDocumentReference(): ?DespatchDocumentReference
    {
        $despatchDocumentReference = $this->despatchDocumentReference ?? [];
        $despatchDocumentReference = InvoiceSuiteArrayUtils::first($despatchDocumentReference);

        if (false === $despatchDocumentReference) {
            return null;
        }

        return $despatchDocumentReference;
    }

    /**
     * @return null|DespatchDocumentReference
     */
    public function lastDespatchDocumentReference(): ?DespatchDocumentReference
    {
        $despatchDocumentReference = $this->despatchDocumentReference ?? [];
        $despatchDocumentReference = InvoiceSuiteArrayUtils::last($despatchDocumentReference);

        if (false === $despatchDocumentReference) {
            return null;
        }

        return $despatchDocumentReference;
    }

    /**
     * @param  DespatchDocumentReference $despatchDocumentReference
     * @return static
     */
    public function addToDespatchDocumentReference(
        DespatchDocumentReference $despatchDocumentReference
    ): static {
        $this->despatchDocumentReference[] = $despatchDocumentReference;

        return $this;
    }

    /**
     * @return DespatchDocumentReference
     */
    public function addToDespatchDocumentReferenceWithCreate(): DespatchDocumentReference
    {
        $this->addToDespatchDocumentReference($despatchDocumentReference = new DespatchDocumentReference());

        return $despatchDocumentReference;
    }

    /**
     * @param  DespatchDocumentReference $despatchDocumentReference
     * @return static
     */
    public function addOnceToDespatchDocumentReference(
        DespatchDocumentReference $despatchDocumentReference
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->despatchDocumentReference)) {
            $this->despatchDocumentReference = [];
        }

        $this->despatchDocumentReference[0] = $despatchDocumentReference;

        return $this;
    }

    /**
     * @return DespatchDocumentReference
     */
    public function addOnceToDespatchDocumentReferenceWithCreate(): DespatchDocumentReference
    {
        if (!InvoiceSuiteArrayUtils::is($this->despatchDocumentReference)) {
            $this->despatchDocumentReference = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->despatchDocumentReference)) {
            $this->addOnceToDespatchDocumentReference(new DespatchDocumentReference());
        }

        return $this->despatchDocumentReference[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(DespatchDocumentReference): mixed $callback
     * @return static
     */
    public function forEachDespatchDocumentReference(
        callable $callback
    ): static {
        foreach ($this->despatchDocumentReference ?? [] as $despatchDocumentReference) {
            $callback($despatchDocumentReference);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(DespatchDocumentReference): mixed  $callback
     * @return array<array-key, DespatchDocumentReference>
     */
    public function filterDespatchDocumentReferences(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->despatchDocumentReference ?? [], $callback);
    }

    /**
     * @return null|array<ReceiptDocumentReference>
     */
    public function getReceiptDocumentReference(): ?array
    {
        return $this->receiptDocumentReference;
    }

    /**
     * @param  null|array<ReceiptDocumentReference> $receiptDocumentReference
     * @return static
     */
    public function setReceiptDocumentReference(
        ?array $receiptDocumentReference = null
    ): static {
        $this->receiptDocumentReference = $receiptDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetReceiptDocumentReference(): static
    {
        $this->receiptDocumentReference = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearReceiptDocumentReference(): static
    {
        $this->receiptDocumentReference = [];

        return $this;
    }

    /**
     * @return null|ReceiptDocumentReference
     */
    public function firstReceiptDocumentReference(): ?ReceiptDocumentReference
    {
        $receiptDocumentReference = $this->receiptDocumentReference ?? [];
        $receiptDocumentReference = InvoiceSuiteArrayUtils::first($receiptDocumentReference);

        if (false === $receiptDocumentReference) {
            return null;
        }

        return $receiptDocumentReference;
    }

    /**
     * @return null|ReceiptDocumentReference
     */
    public function lastReceiptDocumentReference(): ?ReceiptDocumentReference
    {
        $receiptDocumentReference = $this->receiptDocumentReference ?? [];
        $receiptDocumentReference = InvoiceSuiteArrayUtils::last($receiptDocumentReference);

        if (false === $receiptDocumentReference) {
            return null;
        }

        return $receiptDocumentReference;
    }

    /**
     * @param  ReceiptDocumentReference $receiptDocumentReference
     * @return static
     */
    public function addToReceiptDocumentReference(
        ReceiptDocumentReference $receiptDocumentReference
    ): static {
        $this->receiptDocumentReference[] = $receiptDocumentReference;

        return $this;
    }

    /**
     * @return ReceiptDocumentReference
     */
    public function addToReceiptDocumentReferenceWithCreate(): ReceiptDocumentReference
    {
        $this->addToReceiptDocumentReference($receiptDocumentReference = new ReceiptDocumentReference());

        return $receiptDocumentReference;
    }

    /**
     * @param  ReceiptDocumentReference $receiptDocumentReference
     * @return static
     */
    public function addOnceToReceiptDocumentReference(
        ReceiptDocumentReference $receiptDocumentReference
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->receiptDocumentReference)) {
            $this->receiptDocumentReference = [];
        }

        $this->receiptDocumentReference[0] = $receiptDocumentReference;

        return $this;
    }

    /**
     * @return ReceiptDocumentReference
     */
    public function addOnceToReceiptDocumentReferenceWithCreate(): ReceiptDocumentReference
    {
        if (!InvoiceSuiteArrayUtils::is($this->receiptDocumentReference)) {
            $this->receiptDocumentReference = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->receiptDocumentReference)) {
            $this->addOnceToReceiptDocumentReference(new ReceiptDocumentReference());
        }

        return $this->receiptDocumentReference[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ReceiptDocumentReference): mixed $callback
     * @return static
     */
    public function forEachReceiptDocumentReference(
        callable $callback
    ): static {
        foreach ($this->receiptDocumentReference ?? [] as $receiptDocumentReference) {
            $callback($receiptDocumentReference);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ReceiptDocumentReference): mixed  $callback
     * @return array<array-key, ReceiptDocumentReference>
     */
    public function filterReceiptDocumentReferences(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->receiptDocumentReference ?? [], $callback);
    }

    /**
     * @return null|array<StatementDocumentReference>
     */
    public function getStatementDocumentReference(): ?array
    {
        return $this->statementDocumentReference;
    }

    /**
     * @param  null|array<StatementDocumentReference> $statementDocumentReference
     * @return static
     */
    public function setStatementDocumentReference(
        ?array $statementDocumentReference = null
    ): static {
        $this->statementDocumentReference = $statementDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetStatementDocumentReference(): static
    {
        $this->statementDocumentReference = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearStatementDocumentReference(): static
    {
        $this->statementDocumentReference = [];

        return $this;
    }

    /**
     * @return null|StatementDocumentReference
     */
    public function firstStatementDocumentReference(): ?StatementDocumentReference
    {
        $statementDocumentReference = $this->statementDocumentReference ?? [];
        $statementDocumentReference = InvoiceSuiteArrayUtils::first($statementDocumentReference);

        if (false === $statementDocumentReference) {
            return null;
        }

        return $statementDocumentReference;
    }

    /**
     * @return null|StatementDocumentReference
     */
    public function lastStatementDocumentReference(): ?StatementDocumentReference
    {
        $statementDocumentReference = $this->statementDocumentReference ?? [];
        $statementDocumentReference = InvoiceSuiteArrayUtils::last($statementDocumentReference);

        if (false === $statementDocumentReference) {
            return null;
        }

        return $statementDocumentReference;
    }

    /**
     * @param  StatementDocumentReference $statementDocumentReference
     * @return static
     */
    public function addToStatementDocumentReference(
        StatementDocumentReference $statementDocumentReference
    ): static {
        $this->statementDocumentReference[] = $statementDocumentReference;

        return $this;
    }

    /**
     * @return StatementDocumentReference
     */
    public function addToStatementDocumentReferenceWithCreate(): StatementDocumentReference
    {
        $this->addToStatementDocumentReference($statementDocumentReference = new StatementDocumentReference());

        return $statementDocumentReference;
    }

    /**
     * @param  StatementDocumentReference $statementDocumentReference
     * @return static
     */
    public function addOnceToStatementDocumentReference(
        StatementDocumentReference $statementDocumentReference
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->statementDocumentReference)) {
            $this->statementDocumentReference = [];
        }

        $this->statementDocumentReference[0] = $statementDocumentReference;

        return $this;
    }

    /**
     * @return StatementDocumentReference
     */
    public function addOnceToStatementDocumentReferenceWithCreate(): StatementDocumentReference
    {
        if (!InvoiceSuiteArrayUtils::is($this->statementDocumentReference)) {
            $this->statementDocumentReference = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->statementDocumentReference)) {
            $this->addOnceToStatementDocumentReference(new StatementDocumentReference());
        }

        return $this->statementDocumentReference[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(StatementDocumentReference): mixed $callback
     * @return static
     */
    public function forEachStatementDocumentReference(
        callable $callback
    ): static {
        foreach ($this->statementDocumentReference ?? [] as $statementDocumentReference) {
            $callback($statementDocumentReference);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(StatementDocumentReference): mixed  $callback
     * @return array<array-key, StatementDocumentReference>
     */
    public function filterStatementDocumentReferences(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->statementDocumentReference ?? [], $callback);
    }

    /**
     * @return null|array<OriginatorDocumentReference>
     */
    public function getOriginatorDocumentReference(): ?array
    {
        return $this->originatorDocumentReference;
    }

    /**
     * @param  null|array<OriginatorDocumentReference> $originatorDocumentReference
     * @return static
     */
    public function setOriginatorDocumentReference(
        ?array $originatorDocumentReference = null
    ): static {
        $this->originatorDocumentReference = $originatorDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetOriginatorDocumentReference(): static
    {
        $this->originatorDocumentReference = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearOriginatorDocumentReference(): static
    {
        $this->originatorDocumentReference = [];

        return $this;
    }

    /**
     * @return null|OriginatorDocumentReference
     */
    public function firstOriginatorDocumentReference(): ?OriginatorDocumentReference
    {
        $originatorDocumentReference = $this->originatorDocumentReference ?? [];
        $originatorDocumentReference = InvoiceSuiteArrayUtils::first($originatorDocumentReference);

        if (false === $originatorDocumentReference) {
            return null;
        }

        return $originatorDocumentReference;
    }

    /**
     * @return null|OriginatorDocumentReference
     */
    public function lastOriginatorDocumentReference(): ?OriginatorDocumentReference
    {
        $originatorDocumentReference = $this->originatorDocumentReference ?? [];
        $originatorDocumentReference = InvoiceSuiteArrayUtils::last($originatorDocumentReference);

        if (false === $originatorDocumentReference) {
            return null;
        }

        return $originatorDocumentReference;
    }

    /**
     * @param  OriginatorDocumentReference $originatorDocumentReference
     * @return static
     */
    public function addToOriginatorDocumentReference(
        OriginatorDocumentReference $originatorDocumentReference
    ): static {
        $this->originatorDocumentReference[] = $originatorDocumentReference;

        return $this;
    }

    /**
     * @return OriginatorDocumentReference
     */
    public function addToOriginatorDocumentReferenceWithCreate(): OriginatorDocumentReference
    {
        $this->addToOriginatorDocumentReference($originatorDocumentReference = new OriginatorDocumentReference());

        return $originatorDocumentReference;
    }

    /**
     * @param  OriginatorDocumentReference $originatorDocumentReference
     * @return static
     */
    public function addOnceToOriginatorDocumentReference(
        OriginatorDocumentReference $originatorDocumentReference,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->originatorDocumentReference)) {
            $this->originatorDocumentReference = [];
        }

        $this->originatorDocumentReference[0] = $originatorDocumentReference;

        return $this;
    }

    /**
     * @return OriginatorDocumentReference
     */
    public function addOnceToOriginatorDocumentReferenceWithCreate(): OriginatorDocumentReference
    {
        if (!InvoiceSuiteArrayUtils::is($this->originatorDocumentReference)) {
            $this->originatorDocumentReference = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->originatorDocumentReference)) {
            $this->addOnceToOriginatorDocumentReference(new OriginatorDocumentReference());
        }

        return $this->originatorDocumentReference[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(OriginatorDocumentReference): mixed $callback
     * @return static
     */
    public function forEachOriginatorDocumentReference(
        callable $callback
    ): static {
        foreach ($this->originatorDocumentReference ?? [] as $originatorDocumentReference) {
            $callback($originatorDocumentReference);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(OriginatorDocumentReference): mixed  $callback
     * @return array<array-key, OriginatorDocumentReference>
     */
    public function filterOriginatorDocumentReferences(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->originatorDocumentReference ?? [], $callback);
    }

    /**
     * @return null|array<ContractDocumentReference>
     */
    public function getContractDocumentReference(): ?array
    {
        return $this->contractDocumentReference;
    }

    /**
     * @param  null|array<ContractDocumentReference> $contractDocumentReference
     * @return static
     */
    public function setContractDocumentReference(
        ?array $contractDocumentReference = null
    ): static {
        $this->contractDocumentReference = $contractDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetContractDocumentReference(): static
    {
        $this->contractDocumentReference = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearContractDocumentReference(): static
    {
        $this->contractDocumentReference = [];

        return $this;
    }

    /**
     * @return null|ContractDocumentReference
     */
    public function firstContractDocumentReference(): ?ContractDocumentReference
    {
        $contractDocumentReference = $this->contractDocumentReference ?? [];
        $contractDocumentReference = InvoiceSuiteArrayUtils::first($contractDocumentReference);

        if (false === $contractDocumentReference) {
            return null;
        }

        return $contractDocumentReference;
    }

    /**
     * @return null|ContractDocumentReference
     */
    public function lastContractDocumentReference(): ?ContractDocumentReference
    {
        $contractDocumentReference = $this->contractDocumentReference ?? [];
        $contractDocumentReference = InvoiceSuiteArrayUtils::last($contractDocumentReference);

        if (false === $contractDocumentReference) {
            return null;
        }

        return $contractDocumentReference;
    }

    /**
     * @param  ContractDocumentReference $contractDocumentReference
     * @return static
     */
    public function addToContractDocumentReference(
        ContractDocumentReference $contractDocumentReference
    ): static {
        $this->contractDocumentReference[] = $contractDocumentReference;

        return $this;
    }

    /**
     * @return ContractDocumentReference
     */
    public function addToContractDocumentReferenceWithCreate(): ContractDocumentReference
    {
        $this->addToContractDocumentReference($contractDocumentReference = new ContractDocumentReference());

        return $contractDocumentReference;
    }

    /**
     * @param  ContractDocumentReference $contractDocumentReference
     * @return static
     */
    public function addOnceToContractDocumentReference(
        ContractDocumentReference $contractDocumentReference
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->contractDocumentReference)) {
            $this->contractDocumentReference = [];
        }

        $this->contractDocumentReference[0] = $contractDocumentReference;

        return $this;
    }

    /**
     * @return ContractDocumentReference
     */
    public function addOnceToContractDocumentReferenceWithCreate(): ContractDocumentReference
    {
        if (!InvoiceSuiteArrayUtils::is($this->contractDocumentReference)) {
            $this->contractDocumentReference = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->contractDocumentReference)) {
            $this->addOnceToContractDocumentReference(new ContractDocumentReference());
        }

        return $this->contractDocumentReference[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ContractDocumentReference): mixed $callback
     * @return static
     */
    public function forEachContractDocumentReference(
        callable $callback
    ): static {
        foreach ($this->contractDocumentReference ?? [] as $contractDocumentReference) {
            $callback($contractDocumentReference);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ContractDocumentReference): mixed  $callback
     * @return array<array-key, ContractDocumentReference>
     */
    public function filterContractDocumentReferences(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->contractDocumentReference ?? [], $callback);
    }

    /**
     * @return null|array<AdditionalDocumentReference>
     */
    public function getAdditionalDocumentReference(): ?array
    {
        return $this->additionalDocumentReference;
    }

    /**
     * @param  null|array<AdditionalDocumentReference> $additionalDocumentReference
     * @return static
     */
    public function setAdditionalDocumentReference(
        ?array $additionalDocumentReference = null
    ): static {
        $this->additionalDocumentReference = $additionalDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAdditionalDocumentReference(): static
    {
        $this->additionalDocumentReference = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearAdditionalDocumentReference(): static
    {
        $this->additionalDocumentReference = [];

        return $this;
    }

    /**
     * @return null|AdditionalDocumentReference
     */
    public function firstAdditionalDocumentReference(): ?AdditionalDocumentReference
    {
        $additionalDocumentReference = $this->additionalDocumentReference ?? [];
        $additionalDocumentReference = InvoiceSuiteArrayUtils::first($additionalDocumentReference);

        if (false === $additionalDocumentReference) {
            return null;
        }

        return $additionalDocumentReference;
    }

    /**
     * @return null|AdditionalDocumentReference
     */
    public function lastAdditionalDocumentReference(): ?AdditionalDocumentReference
    {
        $additionalDocumentReference = $this->additionalDocumentReference ?? [];
        $additionalDocumentReference = InvoiceSuiteArrayUtils::last($additionalDocumentReference);

        if (false === $additionalDocumentReference) {
            return null;
        }

        return $additionalDocumentReference;
    }

    /**
     * @param  AdditionalDocumentReference $additionalDocumentReference
     * @return static
     */
    public function addToAdditionalDocumentReference(
        AdditionalDocumentReference $additionalDocumentReference
    ): static {
        $this->additionalDocumentReference[] = $additionalDocumentReference;

        return $this;
    }

    /**
     * @return AdditionalDocumentReference
     */
    public function addToAdditionalDocumentReferenceWithCreate(): AdditionalDocumentReference
    {
        $this->addToAdditionalDocumentReference($additionalDocumentReference = new AdditionalDocumentReference());

        return $additionalDocumentReference;
    }

    /**
     * @param  AdditionalDocumentReference $additionalDocumentReference
     * @return static
     */
    public function addOnceToAdditionalDocumentReference(
        AdditionalDocumentReference $additionalDocumentReference,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->additionalDocumentReference)) {
            $this->additionalDocumentReference = [];
        }

        $this->additionalDocumentReference[0] = $additionalDocumentReference;

        return $this;
    }

    /**
     * @return AdditionalDocumentReference
     */
    public function addOnceToAdditionalDocumentReferenceWithCreate(): AdditionalDocumentReference
    {
        if (!InvoiceSuiteArrayUtils::is($this->additionalDocumentReference)) {
            $this->additionalDocumentReference = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->additionalDocumentReference)) {
            $this->addOnceToAdditionalDocumentReference(new AdditionalDocumentReference());
        }

        return $this->additionalDocumentReference[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(AdditionalDocumentReference): mixed $callback
     * @return static
     */
    public function forEachAdditionalDocumentReference(
        callable $callback
    ): static {
        foreach ($this->additionalDocumentReference ?? [] as $additionalDocumentReference) {
            $callback($additionalDocumentReference);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(AdditionalDocumentReference): mixed  $callback
     * @return array<array-key, AdditionalDocumentReference>
     */
    public function filterAdditionalDocumentReferences(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->additionalDocumentReference ?? [], $callback);
    }

    /**
     * @return null|array<ProjectReference>
     */
    public function getProjectReference(): ?array
    {
        return $this->projectReference;
    }

    /**
     * @param  null|array<ProjectReference> $projectReference
     * @return static
     */
    public function setProjectReference(
        ?array $projectReference = null
    ): static {
        $this->projectReference = $projectReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetProjectReference(): static
    {
        $this->projectReference = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearProjectReference(): static
    {
        $this->projectReference = [];

        return $this;
    }

    /**
     * @return null|ProjectReference
     */
    public function firstProjectReference(): ?ProjectReference
    {
        $projectReference = $this->projectReference ?? [];
        $projectReference = InvoiceSuiteArrayUtils::first($projectReference);

        if (false === $projectReference) {
            return null;
        }

        return $projectReference;
    }

    /**
     * @return null|ProjectReference
     */
    public function lastProjectReference(): ?ProjectReference
    {
        $projectReference = $this->projectReference ?? [];
        $projectReference = InvoiceSuiteArrayUtils::last($projectReference);

        if (false === $projectReference) {
            return null;
        }

        return $projectReference;
    }

    /**
     * @param  ProjectReference $projectReference
     * @return static
     */
    public function addToProjectReference(
        ProjectReference $projectReference
    ): static {
        $this->projectReference[] = $projectReference;

        return $this;
    }

    /**
     * @return ProjectReference
     */
    public function addToProjectReferenceWithCreate(): ProjectReference
    {
        $this->addToProjectReference($projectReference = new ProjectReference());

        return $projectReference;
    }

    /**
     * @param  ProjectReference $projectReference
     * @return static
     */
    public function addOnceToProjectReference(
        ProjectReference $projectReference
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->projectReference)) {
            $this->projectReference = [];
        }

        $this->projectReference[0] = $projectReference;

        return $this;
    }

    /**
     * @return ProjectReference
     */
    public function addOnceToProjectReferenceWithCreate(): ProjectReference
    {
        if (!InvoiceSuiteArrayUtils::is($this->projectReference)) {
            $this->projectReference = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->projectReference)) {
            $this->addOnceToProjectReference(new ProjectReference());
        }

        return $this->projectReference[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ProjectReference): mixed $callback
     * @return static
     */
    public function forEachProjectReference(
        callable $callback
    ): static {
        foreach ($this->projectReference ?? [] as $projectReference) {
            $callback($projectReference);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ProjectReference): mixed  $callback
     * @return array<array-key, ProjectReference>
     */
    public function filterProjectReferences(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->projectReference ?? [], $callback);
    }

    /**
     * @return null|array<Signature>
     */
    public function getSignature(): ?array
    {
        return $this->signature;
    }

    /**
     * @param  null|array<Signature> $signature
     * @return static
     */
    public function setSignature(
        ?array $signature = null
    ): static {
        $this->signature = $signature;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSignature(): static
    {
        $this->signature = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearSignature(): static
    {
        $this->signature = [];

        return $this;
    }

    /**
     * @return null|Signature
     */
    public function firstSignature(): ?Signature
    {
        $signature = $this->signature ?? [];
        $signature = InvoiceSuiteArrayUtils::first($signature);

        if (false === $signature) {
            return null;
        }

        return $signature;
    }

    /**
     * @return null|Signature
     */
    public function lastSignature(): ?Signature
    {
        $signature = $this->signature ?? [];
        $signature = InvoiceSuiteArrayUtils::last($signature);

        if (false === $signature) {
            return null;
        }

        return $signature;
    }

    /**
     * @param  Signature $signature
     * @return static
     */
    public function addToSignature(
        Signature $signature
    ): static {
        $this->signature[] = $signature;

        return $this;
    }

    /**
     * @return Signature
     */
    public function addToSignatureWithCreate(): Signature
    {
        $this->addToSignature($signature = new Signature());

        return $signature;
    }

    /**
     * @param  Signature $signature
     * @return static
     */
    public function addOnceToSignature(
        Signature $signature
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->signature)) {
            $this->signature = [];
        }

        $this->signature[0] = $signature;

        return $this;
    }

    /**
     * @return Signature
     */
    public function addOnceToSignatureWithCreate(): Signature
    {
        if (!InvoiceSuiteArrayUtils::is($this->signature)) {
            $this->signature = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->signature)) {
            $this->addOnceToSignature(new Signature());
        }

        return $this->signature[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Signature): mixed $callback
     * @return static
     */
    public function forEachSignature(
        callable $callback
    ): static {
        foreach ($this->signature ?? [] as $signature) {
            $callback($signature);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Signature): mixed  $callback
     * @return array<array-key, Signature>
     */
    public function filterSignatures(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->signature ?? [], $callback);
    }

    /**
     * @return null|AccountingSupplierParty
     */
    public function getAccountingSupplierParty(): ?AccountingSupplierParty
    {
        return $this->accountingSupplierParty;
    }

    /**
     * @return AccountingSupplierParty
     */
    public function getAccountingSupplierPartyWithCreate(): AccountingSupplierParty
    {
        $this->accountingSupplierParty ??= new AccountingSupplierParty();

        return $this->accountingSupplierParty;
    }

    /**
     * @param  null|AccountingSupplierParty $accountingSupplierParty
     * @return static
     */
    public function setAccountingSupplierParty(
        ?AccountingSupplierParty $accountingSupplierParty = null
    ): static {
        $this->accountingSupplierParty = $accountingSupplierParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAccountingSupplierParty(): static
    {
        $this->accountingSupplierParty = null;

        return $this;
    }

    /**
     * @return null|AccountingCustomerParty
     */
    public function getAccountingCustomerParty(): ?AccountingCustomerParty
    {
        return $this->accountingCustomerParty;
    }

    /**
     * @return AccountingCustomerParty
     */
    public function getAccountingCustomerPartyWithCreate(): AccountingCustomerParty
    {
        $this->accountingCustomerParty ??= new AccountingCustomerParty();

        return $this->accountingCustomerParty;
    }

    /**
     * @param  null|AccountingCustomerParty $accountingCustomerParty
     * @return static
     */
    public function setAccountingCustomerParty(
        ?AccountingCustomerParty $accountingCustomerParty = null
    ): static {
        $this->accountingCustomerParty = $accountingCustomerParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAccountingCustomerParty(): static
    {
        $this->accountingCustomerParty = null;

        return $this;
    }

    /**
     * @return null|PayeeParty
     */
    public function getPayeeParty(): ?PayeeParty
    {
        return $this->payeeParty;
    }

    /**
     * @return PayeeParty
     */
    public function getPayeePartyWithCreate(): PayeeParty
    {
        $this->payeeParty ??= new PayeeParty();

        return $this->payeeParty;
    }

    /**
     * @param  null|PayeeParty $payeeParty
     * @return static
     */
    public function setPayeeParty(
        ?PayeeParty $payeeParty = null
    ): static {
        $this->payeeParty = $payeeParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPayeeParty(): static
    {
        $this->payeeParty = null;

        return $this;
    }

    /**
     * @return null|BuyerCustomerParty
     */
    public function getBuyerCustomerParty(): ?BuyerCustomerParty
    {
        return $this->buyerCustomerParty;
    }

    /**
     * @return BuyerCustomerParty
     */
    public function getBuyerCustomerPartyWithCreate(): BuyerCustomerParty
    {
        $this->buyerCustomerParty ??= new BuyerCustomerParty();

        return $this->buyerCustomerParty;
    }

    /**
     * @param  null|BuyerCustomerParty $buyerCustomerParty
     * @return static
     */
    public function setBuyerCustomerParty(
        ?BuyerCustomerParty $buyerCustomerParty = null
    ): static {
        $this->buyerCustomerParty = $buyerCustomerParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetBuyerCustomerParty(): static
    {
        $this->buyerCustomerParty = null;

        return $this;
    }

    /**
     * @return null|SellerSupplierParty
     */
    public function getSellerSupplierParty(): ?SellerSupplierParty
    {
        return $this->sellerSupplierParty;
    }

    /**
     * @return SellerSupplierParty
     */
    public function getSellerSupplierPartyWithCreate(): SellerSupplierParty
    {
        $this->sellerSupplierParty ??= new SellerSupplierParty();

        return $this->sellerSupplierParty;
    }

    /**
     * @param  null|SellerSupplierParty $sellerSupplierParty
     * @return static
     */
    public function setSellerSupplierParty(
        ?SellerSupplierParty $sellerSupplierParty = null
    ): static {
        $this->sellerSupplierParty = $sellerSupplierParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSellerSupplierParty(): static
    {
        $this->sellerSupplierParty = null;

        return $this;
    }

    /**
     * @return null|TaxRepresentativeParty
     */
    public function getTaxRepresentativeParty(): ?TaxRepresentativeParty
    {
        return $this->taxRepresentativeParty;
    }

    /**
     * @return TaxRepresentativeParty
     */
    public function getTaxRepresentativePartyWithCreate(): TaxRepresentativeParty
    {
        $this->taxRepresentativeParty ??= new TaxRepresentativeParty();

        return $this->taxRepresentativeParty;
    }

    /**
     * @param  null|TaxRepresentativeParty $taxRepresentativeParty
     * @return static
     */
    public function setTaxRepresentativeParty(
        ?TaxRepresentativeParty $taxRepresentativeParty = null
    ): static {
        $this->taxRepresentativeParty = $taxRepresentativeParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTaxRepresentativeParty(): static
    {
        $this->taxRepresentativeParty = null;

        return $this;
    }

    /**
     * @return null|array<Delivery>
     */
    public function getDelivery(): ?array
    {
        return $this->delivery;
    }

    /**
     * @param  null|array<Delivery> $delivery
     * @return static
     */
    public function setDelivery(
        ?array $delivery = null
    ): static {
        $this->delivery = $delivery;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDelivery(): static
    {
        $this->delivery = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearDelivery(): static
    {
        $this->delivery = [];

        return $this;
    }

    /**
     * @return null|Delivery
     */
    public function firstDelivery(): ?Delivery
    {
        $delivery = $this->delivery ?? [];
        $delivery = InvoiceSuiteArrayUtils::first($delivery);

        if (false === $delivery) {
            return null;
        }

        return $delivery;
    }

    /**
     * @return null|Delivery
     */
    public function lastDelivery(): ?Delivery
    {
        $delivery = $this->delivery ?? [];
        $delivery = InvoiceSuiteArrayUtils::last($delivery);

        if (false === $delivery) {
            return null;
        }

        return $delivery;
    }

    /**
     * @param  Delivery $delivery
     * @return static
     */
    public function addToDelivery(
        Delivery $delivery
    ): static {
        $this->delivery[] = $delivery;

        return $this;
    }

    /**
     * @return Delivery
     */
    public function addToDeliveryWithCreate(): Delivery
    {
        $this->addToDelivery($delivery = new Delivery());

        return $delivery;
    }

    /**
     * @param  Delivery $delivery
     * @return static
     */
    public function addOnceToDelivery(
        Delivery $delivery
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->delivery)) {
            $this->delivery = [];
        }

        $this->delivery[0] = $delivery;

        return $this;
    }

    /**
     * @return Delivery
     */
    public function addOnceToDeliveryWithCreate(): Delivery
    {
        if (!InvoiceSuiteArrayUtils::is($this->delivery)) {
            $this->delivery = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->delivery)) {
            $this->addOnceToDelivery(new Delivery());
        }

        return $this->delivery[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Delivery): mixed $callback
     * @return static
     */
    public function forEachDelivery(
        callable $callback
    ): static {
        foreach ($this->delivery ?? [] as $delivery) {
            $callback($delivery);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Delivery): mixed  $callback
     * @return array<array-key, Delivery>
     */
    public function filterDeliveries(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->delivery ?? [], $callback);
    }

    /**
     * @return null|DeliveryTerms
     */
    public function getDeliveryTerms(): ?DeliveryTerms
    {
        return $this->deliveryTerms;
    }

    /**
     * @return DeliveryTerms
     */
    public function getDeliveryTermsWithCreate(): DeliveryTerms
    {
        $this->deliveryTerms ??= new DeliveryTerms();

        return $this->deliveryTerms;
    }

    /**
     * @param  null|DeliveryTerms $deliveryTerms
     * @return static
     */
    public function setDeliveryTerms(
        ?DeliveryTerms $deliveryTerms = null
    ): static {
        $this->deliveryTerms = $deliveryTerms;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDeliveryTerms(): static
    {
        $this->deliveryTerms = null;

        return $this;
    }

    /**
     * @return null|array<PaymentMeans>
     */
    public function getPaymentMeans(): ?array
    {
        return $this->paymentMeans;
    }

    /**
     * @param  null|array<PaymentMeans> $paymentMeans
     * @return static
     */
    public function setPaymentMeans(
        ?array $paymentMeans = null
    ): static {
        $this->paymentMeans = $paymentMeans;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPaymentMeans(): static
    {
        $this->paymentMeans = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearPaymentMeans(): static
    {
        $this->paymentMeans = [];

        return $this;
    }

    /**
     * @return null|PaymentMeans
     */
    public function firstPaymentMeans(): ?PaymentMeans
    {
        $paymentMeans = $this->paymentMeans ?? [];
        $paymentMeans = InvoiceSuiteArrayUtils::first($paymentMeans);

        if (false === $paymentMeans) {
            return null;
        }

        return $paymentMeans;
    }

    /**
     * @return null|PaymentMeans
     */
    public function lastPaymentMeans(): ?PaymentMeans
    {
        $paymentMeans = $this->paymentMeans ?? [];
        $paymentMeans = InvoiceSuiteArrayUtils::last($paymentMeans);

        if (false === $paymentMeans) {
            return null;
        }

        return $paymentMeans;
    }

    /**
     * @param  PaymentMeans $paymentMeans
     * @return static
     */
    public function addToPaymentMeans(
        PaymentMeans $paymentMeans
    ): static {
        $this->paymentMeans[] = $paymentMeans;

        return $this;
    }

    /**
     * @return PaymentMeans
     */
    public function addToPaymentMeansWithCreate(): PaymentMeans
    {
        $this->addToPaymentMeans($paymentMeans = new PaymentMeans());

        return $paymentMeans;
    }

    /**
     * @param  PaymentMeans $paymentMeans
     * @return static
     */
    public function addOnceToPaymentMeans(
        PaymentMeans $paymentMeans
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->paymentMeans)) {
            $this->paymentMeans = [];
        }

        $this->paymentMeans[0] = $paymentMeans;

        return $this;
    }

    /**
     * @return PaymentMeans
     */
    public function addOnceToPaymentMeansWithCreate(): PaymentMeans
    {
        if (!InvoiceSuiteArrayUtils::is($this->paymentMeans)) {
            $this->paymentMeans = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->paymentMeans)) {
            $this->addOnceToPaymentMeans(new PaymentMeans());
        }

        return $this->paymentMeans[0];
    }

    /**
     * @return null|PaymentMeans
     */
    public function firstPaymentMeansWithMandate(): ?PaymentMeans
    {
        $documentPaymentMeans = InvoiceSuiteArrayUtils::filter(
            $this->getPaymentMeans() ?? [],
            static fn (PaymentMeans $paymentMean): bool => !InvoiceSuiteStringUtils::stringIsNullOrEmpty($paymentMean->getPaymentMandate()?->getID()?->getValue())
        );

        $documentPaymentMean = InvoiceSuiteArrayUtils::first($documentPaymentMeans);

        return false !== $documentPaymentMean ? $documentPaymentMean : null;
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(PaymentMeans): mixed $callback
     * @return static
     */
    public function forEachPaymentMeans(
        callable $callback
    ): static {
        foreach ($this->paymentMeans ?? [] as $paymentMean) {
            $callback($paymentMean);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(PaymentMeans): mixed  $callback
     * @return array<array-key, PaymentMeans>
     */
    public function filterPaymentMeans(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->paymentMeans ?? [], $callback);
    }

    /**
     * @return null|array<PaymentTerms>
     */
    public function getPaymentTerms(): ?array
    {
        return $this->paymentTerms;
    }

    /**
     * @param  null|array<PaymentTerms> $paymentTerms
     * @return static
     */
    public function setPaymentTerms(
        ?array $paymentTerms = null
    ): static {
        $this->paymentTerms = $paymentTerms;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPaymentTerms(): static
    {
        $this->paymentTerms = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearPaymentTerms(): static
    {
        $this->paymentTerms = [];

        return $this;
    }

    /**
     * @return null|PaymentTerms
     */
    public function firstPaymentTerms(): ?PaymentTerms
    {
        $paymentTerms = $this->paymentTerms ?? [];
        $paymentTerms = InvoiceSuiteArrayUtils::first($paymentTerms);

        if (false === $paymentTerms) {
            return null;
        }

        return $paymentTerms;
    }

    /**
     * @return null|PaymentTerms
     */
    public function lastPaymentTerms(): ?PaymentTerms
    {
        $paymentTerms = $this->paymentTerms ?? [];
        $paymentTerms = InvoiceSuiteArrayUtils::last($paymentTerms);

        if (false === $paymentTerms) {
            return null;
        }

        return $paymentTerms;
    }

    /**
     * @param  PaymentTerms $paymentTerms
     * @return static
     */
    public function addToPaymentTerms(
        PaymentTerms $paymentTerms
    ): static {
        $this->paymentTerms[] = $paymentTerms;

        return $this;
    }

    /**
     * @return PaymentTerms
     */
    public function addToPaymentTermsWithCreate(): PaymentTerms
    {
        $this->addToPaymentTerms($paymentTerms = new PaymentTerms());

        return $paymentTerms;
    }

    /**
     * @param  PaymentTerms $paymentTerms
     * @return static
     */
    public function addOnceToPaymentTerms(
        PaymentTerms $paymentTerms
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->paymentTerms)) {
            $this->paymentTerms = [];
        }

        $this->paymentTerms[0] = $paymentTerms;

        return $this;
    }

    /**
     * @return PaymentTerms
     */
    public function addOnceToPaymentTermsWithCreate(): PaymentTerms
    {
        if (!InvoiceSuiteArrayUtils::is($this->paymentTerms)) {
            $this->paymentTerms = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->paymentTerms)) {
            $this->addOnceToPaymentTerms(new PaymentTerms());
        }

        return $this->paymentTerms[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(PaymentTerms): mixed $callback
     * @return static
     */
    public function forEachPaymentTerms(
        callable $callback
    ): static {
        foreach ($this->paymentTerms ?? [] as $paymentTerm) {
            $callback($paymentTerm);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(PaymentTerms): mixed  $callback
     * @return array<array-key, PaymentTerms>
     */
    public function filterPaymentTerms(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->paymentTerms ?? [], $callback);
    }

    /**
     * @return null|array<PrepaidPayment>
     */
    public function getPrepaidPayment(): ?array
    {
        return $this->prepaidPayment;
    }

    /**
     * @param  null|array<PrepaidPayment> $prepaidPayment
     * @return static
     */
    public function setPrepaidPayment(
        ?array $prepaidPayment = null
    ): static {
        $this->prepaidPayment = $prepaidPayment;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPrepaidPayment(): static
    {
        $this->prepaidPayment = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearPrepaidPayment(): static
    {
        $this->prepaidPayment = [];

        return $this;
    }

    /**
     * @return null|PrepaidPayment
     */
    public function firstPrepaidPayment(): ?PrepaidPayment
    {
        $prepaidPayment = $this->prepaidPayment ?? [];
        $prepaidPayment = InvoiceSuiteArrayUtils::first($prepaidPayment);

        if (false === $prepaidPayment) {
            return null;
        }

        return $prepaidPayment;
    }

    /**
     * @return null|PrepaidPayment
     */
    public function lastPrepaidPayment(): ?PrepaidPayment
    {
        $prepaidPayment = $this->prepaidPayment ?? [];
        $prepaidPayment = InvoiceSuiteArrayUtils::last($prepaidPayment);

        if (false === $prepaidPayment) {
            return null;
        }

        return $prepaidPayment;
    }

    /**
     * @param  PrepaidPayment $prepaidPayment
     * @return static
     */
    public function addToPrepaidPayment(
        PrepaidPayment $prepaidPayment
    ): static {
        $this->prepaidPayment[] = $prepaidPayment;

        return $this;
    }

    /**
     * @return PrepaidPayment
     */
    public function addToPrepaidPaymentWithCreate(): PrepaidPayment
    {
        $this->addToPrepaidPayment($prepaidPayment = new PrepaidPayment());

        return $prepaidPayment;
    }

    /**
     * @param  PrepaidPayment $prepaidPayment
     * @return static
     */
    public function addOnceToPrepaidPayment(
        PrepaidPayment $prepaidPayment
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->prepaidPayment)) {
            $this->prepaidPayment = [];
        }

        $this->prepaidPayment[0] = $prepaidPayment;

        return $this;
    }

    /**
     * @return PrepaidPayment
     */
    public function addOnceToPrepaidPaymentWithCreate(): PrepaidPayment
    {
        if (!InvoiceSuiteArrayUtils::is($this->prepaidPayment)) {
            $this->prepaidPayment = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->prepaidPayment)) {
            $this->addOnceToPrepaidPayment(new PrepaidPayment());
        }

        return $this->prepaidPayment[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(PrepaidPayment): mixed $callback
     * @return static
     */
    public function forEachPrepaidPayment(
        callable $callback
    ): static {
        foreach ($this->prepaidPayment ?? [] as $prepaidPayment) {
            $callback($prepaidPayment);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(PrepaidPayment): mixed  $callback
     * @return array<array-key, PrepaidPayment>
     */
    public function filterPrepaidPayments(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->prepaidPayment ?? [], $callback);
    }

    /**
     * @return null|array<AllowanceCharge>
     */
    public function getAllowanceCharge(): ?array
    {
        return $this->allowanceCharge;
    }

    /**
     * @param  null|array<AllowanceCharge> $allowanceCharge
     * @return static
     */
    public function setAllowanceCharge(
        ?array $allowanceCharge = null
    ): static {
        $this->allowanceCharge = $allowanceCharge;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAllowanceCharge(): static
    {
        $this->allowanceCharge = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearAllowanceCharge(): static
    {
        $this->allowanceCharge = [];

        return $this;
    }

    /**
     * @return null|AllowanceCharge
     */
    public function firstAllowanceCharge(): ?AllowanceCharge
    {
        $allowanceCharge = $this->allowanceCharge ?? [];
        $allowanceCharge = InvoiceSuiteArrayUtils::first($allowanceCharge);

        if (false === $allowanceCharge) {
            return null;
        }

        return $allowanceCharge;
    }

    /**
     * @return null|AllowanceCharge
     */
    public function lastAllowanceCharge(): ?AllowanceCharge
    {
        $allowanceCharge = $this->allowanceCharge ?? [];
        $allowanceCharge = InvoiceSuiteArrayUtils::last($allowanceCharge);

        if (false === $allowanceCharge) {
            return null;
        }

        return $allowanceCharge;
    }

    /**
     * @param  AllowanceCharge $allowanceCharge
     * @return static
     */
    public function addToAllowanceCharge(
        AllowanceCharge $allowanceCharge
    ): static {
        $this->allowanceCharge[] = $allowanceCharge;

        return $this;
    }

    /**
     * @return AllowanceCharge
     */
    public function addToAllowanceChargeWithCreate(): AllowanceCharge
    {
        $this->addToAllowanceCharge($allowanceCharge = new AllowanceCharge());

        return $allowanceCharge;
    }

    /**
     * @param  AllowanceCharge $allowanceCharge
     * @return static
     */
    public function addOnceToAllowanceCharge(
        AllowanceCharge $allowanceCharge
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->allowanceCharge)) {
            $this->allowanceCharge = [];
        }

        $this->allowanceCharge[0] = $allowanceCharge;

        return $this;
    }

    /**
     * @return AllowanceCharge
     */
    public function addOnceToAllowanceChargeWithCreate(): AllowanceCharge
    {
        if (!InvoiceSuiteArrayUtils::is($this->allowanceCharge)) {
            $this->allowanceCharge = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->allowanceCharge)) {
            $this->addOnceToAllowanceCharge(new AllowanceCharge());
        }

        return $this->allowanceCharge[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(AllowanceCharge): mixed $callback
     * @return static
     */
    public function forEachAllowanceCharge(
        callable $callback
    ): static {
        foreach ($this->allowanceCharge ?? [] as $allowanceCharge) {
            $callback($allowanceCharge);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(AllowanceCharge): mixed  $callback
     * @return array<array-key, AllowanceCharge>
     */
    public function filterAllowanceCharges(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->allowanceCharge ?? [], $callback);
    }

    /**
     * @return null|TaxExchangeRate
     */
    public function getTaxExchangeRate(): ?TaxExchangeRate
    {
        return $this->taxExchangeRate;
    }

    /**
     * @return TaxExchangeRate
     */
    public function getTaxExchangeRateWithCreate(): TaxExchangeRate
    {
        $this->taxExchangeRate ??= new TaxExchangeRate();

        return $this->taxExchangeRate;
    }

    /**
     * @param  null|TaxExchangeRate $taxExchangeRate
     * @return static
     */
    public function setTaxExchangeRate(
        ?TaxExchangeRate $taxExchangeRate = null
    ): static {
        $this->taxExchangeRate = $taxExchangeRate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTaxExchangeRate(): static
    {
        $this->taxExchangeRate = null;

        return $this;
    }

    /**
     * @return null|PricingExchangeRate
     */
    public function getPricingExchangeRate(): ?PricingExchangeRate
    {
        return $this->pricingExchangeRate;
    }

    /**
     * @return PricingExchangeRate
     */
    public function getPricingExchangeRateWithCreate(): PricingExchangeRate
    {
        $this->pricingExchangeRate ??= new PricingExchangeRate();

        return $this->pricingExchangeRate;
    }

    /**
     * @param  null|PricingExchangeRate $pricingExchangeRate
     * @return static
     */
    public function setPricingExchangeRate(
        ?PricingExchangeRate $pricingExchangeRate = null
    ): static {
        $this->pricingExchangeRate = $pricingExchangeRate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPricingExchangeRate(): static
    {
        $this->pricingExchangeRate = null;

        return $this;
    }

    /**
     * @return null|PaymentExchangeRate
     */
    public function getPaymentExchangeRate(): ?PaymentExchangeRate
    {
        return $this->paymentExchangeRate;
    }

    /**
     * @return PaymentExchangeRate
     */
    public function getPaymentExchangeRateWithCreate(): PaymentExchangeRate
    {
        $this->paymentExchangeRate ??= new PaymentExchangeRate();

        return $this->paymentExchangeRate;
    }

    /**
     * @param  null|PaymentExchangeRate $paymentExchangeRate
     * @return static
     */
    public function setPaymentExchangeRate(
        ?PaymentExchangeRate $paymentExchangeRate = null
    ): static {
        $this->paymentExchangeRate = $paymentExchangeRate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPaymentExchangeRate(): static
    {
        $this->paymentExchangeRate = null;

        return $this;
    }

    /**
     * @return null|PaymentAlternativeExchangeRate
     */
    public function getPaymentAlternativeExchangeRate(): ?PaymentAlternativeExchangeRate
    {
        return $this->paymentAlternativeExchangeRate;
    }

    /**
     * @return PaymentAlternativeExchangeRate
     */
    public function getPaymentAlternativeExchangeRateWithCreate(): PaymentAlternativeExchangeRate
    {
        $this->paymentAlternativeExchangeRate ??= new PaymentAlternativeExchangeRate();

        return $this->paymentAlternativeExchangeRate;
    }

    /**
     * @param  null|PaymentAlternativeExchangeRate $paymentAlternativeExchangeRate
     * @return static
     */
    public function setPaymentAlternativeExchangeRate(
        ?PaymentAlternativeExchangeRate $paymentAlternativeExchangeRate = null,
    ): static {
        $this->paymentAlternativeExchangeRate = $paymentAlternativeExchangeRate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPaymentAlternativeExchangeRate(): static
    {
        $this->paymentAlternativeExchangeRate = null;

        return $this;
    }

    /**
     * @return null|array<TaxTotal>
     */
    public function getTaxTotal(): ?array
    {
        return $this->taxTotal;
    }

    /**
     * @param  int           $index
     * @return null|TaxTotal
     */
    public function getTaxTotalAtIndex(
        int $index
    ): ?TaxTotal {
        if (!InvoiceSuiteArrayUtils::is($this->taxTotal)) {
            return null;
        }

        if (!InvoiceSuiteArrayUtils::keyExists($this->taxTotal, $index)) {
            return null;
        }

        return $this->taxTotal[$index];
    }

    /**
     * @param  null|array<TaxTotal> $taxTotal
     * @return static
     */
    public function setTaxTotal(
        ?array $taxTotal = null
    ): static {
        $this->taxTotal = $taxTotal;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTaxTotal(): static
    {
        $this->taxTotal = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearTaxTotal(): static
    {
        $this->taxTotal = [];

        return $this;
    }

    /**
     * @return null|TaxTotal
     */
    public function firstTaxTotal(): ?TaxTotal
    {
        $taxTotal = $this->taxTotal ?? [];
        $taxTotal = InvoiceSuiteArrayUtils::first($taxTotal);

        if (false === $taxTotal) {
            return null;
        }

        return $taxTotal;
    }

    /**
     * @return null|TaxTotal
     */
    public function lastTaxTotal(): ?TaxTotal
    {
        $taxTotal = $this->taxTotal ?? [];
        $taxTotal = InvoiceSuiteArrayUtils::last($taxTotal);

        if (false === $taxTotal) {
            return null;
        }

        return $taxTotal;
    }

    /**
     * @param  TaxTotal $taxTotal
     * @return static
     */
    public function addToTaxTotal(
        TaxTotal $taxTotal
    ): static {
        $this->taxTotal[] = $taxTotal;

        return $this;
    }

    /**
     * @return TaxTotal
     */
    public function addToTaxTotalWithCreate(): TaxTotal
    {
        $this->addToTaxTotal($taxTotal = new TaxTotal());

        return $taxTotal;
    }

    /**
     * @param  int      $index
     * @return TaxTotal
     */
    public function addToTaxTotalWithCreateAtIndex(
        int $index
    ): TaxTotal {
        if (!InvoiceSuiteArrayUtils::is($this->taxTotal)) {
            $this->taxTotal = [];
        }

        if (!InvoiceSuiteArrayUtils::keyExists($this->taxTotal, $index)) {
            $this->taxTotal[$index] = new TaxTotal();
        }

        return $this->taxTotal[$index];
    }

    /**
     * @param  int    $index
     * @return static
     */
    public function unsetTaxTotalAtIndex(
        int $index
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->taxTotal)) {
            return $this;
        }

        if (!InvoiceSuiteArrayUtils::keyExists($this->taxTotal, $index)) {
            return $this;
        }

        unset($this->taxTotal[$index]);

        return $this;
    }

    /**
     * @param  TaxTotal $taxTotal
     * @return static
     */
    public function addOnceToTaxTotal(
        TaxTotal $taxTotal
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->taxTotal)) {
            $this->taxTotal = [];
        }

        $this->taxTotal[0] = $taxTotal;

        return $this;
    }

    /**
     * @return TaxTotal
     */
    public function addOnceToTaxTotalWithCreate(): TaxTotal
    {
        if (!InvoiceSuiteArrayUtils::is($this->taxTotal)) {
            $this->taxTotal = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->taxTotal)) {
            $this->addOnceToTaxTotal(new TaxTotal());
        }

        return $this->taxTotal[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TaxTotal): mixed $callback
     * @return static
     */
    public function forEachTaxTotal(
        callable $callback
    ): static {
        foreach ($this->taxTotal ?? [] as $taxTotal) {
            $callback($taxTotal);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TaxTotal): mixed  $callback
     * @return array<array-key, TaxTotal>
     */
    public function filterTaxTotals(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->taxTotal ?? [], $callback);
    }

    /**
     * @return null|array<WithholdingTaxTotal>
     */
    public function getWithholdingTaxTotal(): ?array
    {
        return $this->withholdingTaxTotal;
    }

    /**
     * @param  null|array<WithholdingTaxTotal> $withholdingTaxTotal
     * @return static
     */
    public function setWithholdingTaxTotal(
        ?array $withholdingTaxTotal = null
    ): static {
        $this->withholdingTaxTotal = $withholdingTaxTotal;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetWithholdingTaxTotal(): static
    {
        $this->withholdingTaxTotal = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearWithholdingTaxTotal(): static
    {
        $this->withholdingTaxTotal = [];

        return $this;
    }

    /**
     * @return null|WithholdingTaxTotal
     */
    public function firstWithholdingTaxTotal(): ?WithholdingTaxTotal
    {
        $withholdingTaxTotal = $this->withholdingTaxTotal ?? [];
        $withholdingTaxTotal = InvoiceSuiteArrayUtils::first($withholdingTaxTotal);

        if (false === $withholdingTaxTotal) {
            return null;
        }

        return $withholdingTaxTotal;
    }

    /**
     * @return null|WithholdingTaxTotal
     */
    public function lastWithholdingTaxTotal(): ?WithholdingTaxTotal
    {
        $withholdingTaxTotal = $this->withholdingTaxTotal ?? [];
        $withholdingTaxTotal = InvoiceSuiteArrayUtils::last($withholdingTaxTotal);

        if (false === $withholdingTaxTotal) {
            return null;
        }

        return $withholdingTaxTotal;
    }

    /**
     * @param  WithholdingTaxTotal $withholdingTaxTotal
     * @return static
     */
    public function addToWithholdingTaxTotal(
        WithholdingTaxTotal $withholdingTaxTotal
    ): static {
        $this->withholdingTaxTotal[] = $withholdingTaxTotal;

        return $this;
    }

    /**
     * @return WithholdingTaxTotal
     */
    public function addToWithholdingTaxTotalWithCreate(): WithholdingTaxTotal
    {
        $this->addToWithholdingTaxTotal($withholdingTaxTotal = new WithholdingTaxTotal());

        return $withholdingTaxTotal;
    }

    /**
     * @param  WithholdingTaxTotal $withholdingTaxTotal
     * @return static
     */
    public function addOnceToWithholdingTaxTotal(
        WithholdingTaxTotal $withholdingTaxTotal
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->withholdingTaxTotal)) {
            $this->withholdingTaxTotal = [];
        }

        $this->withholdingTaxTotal[0] = $withholdingTaxTotal;

        return $this;
    }

    /**
     * @return WithholdingTaxTotal
     */
    public function addOnceToWithholdingTaxTotalWithCreate(): WithholdingTaxTotal
    {
        if (!InvoiceSuiteArrayUtils::is($this->withholdingTaxTotal)) {
            $this->withholdingTaxTotal = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->withholdingTaxTotal)) {
            $this->addOnceToWithholdingTaxTotal(new WithholdingTaxTotal());
        }

        return $this->withholdingTaxTotal[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(WithholdingTaxTotal): mixed $callback
     * @return static
     */
    public function forEachWithholdingTaxTotal(
        callable $callback
    ): static {
        foreach ($this->withholdingTaxTotal ?? [] as $withholdingTaxTotal) {
            $callback($withholdingTaxTotal);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(WithholdingTaxTotal): mixed  $callback
     * @return array<array-key, WithholdingTaxTotal>
     */
    public function filterWithholdingTaxTotals(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->withholdingTaxTotal ?? [], $callback);
    }

    /**
     * @return null|LegalMonetaryTotal
     */
    public function getLegalMonetaryTotal(): ?LegalMonetaryTotal
    {
        return $this->legalMonetaryTotal;
    }

    /**
     * @return LegalMonetaryTotal
     */
    public function getLegalMonetaryTotalWithCreate(): LegalMonetaryTotal
    {
        $this->legalMonetaryTotal ??= new LegalMonetaryTotal();

        return $this->legalMonetaryTotal;
    }

    /**
     * @param  null|LegalMonetaryTotal $legalMonetaryTotal
     * @return static
     */
    public function setLegalMonetaryTotal(
        ?LegalMonetaryTotal $legalMonetaryTotal = null
    ): static {
        $this->legalMonetaryTotal = $legalMonetaryTotal;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLegalMonetaryTotal(): static
    {
        $this->legalMonetaryTotal = null;

        return $this;
    }

    /**
     * @return null|array<InvoiceLine>
     */
    public function getInvoiceLine(): ?array
    {
        return $this->invoiceLine;
    }

    /**
     * @param  null|array<InvoiceLine> $invoiceLine
     * @return static
     */
    public function setInvoiceLine(
        ?array $invoiceLine = null
    ): static {
        $this->invoiceLine = $invoiceLine;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetInvoiceLine(): static
    {
        $this->invoiceLine = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearInvoiceLine(): static
    {
        $this->invoiceLine = [];

        return $this;
    }

    /**
     * @return null|InvoiceLine
     */
    public function firstInvoiceLine(): ?InvoiceLine
    {
        $invoiceLine = $this->invoiceLine ?? [];
        $invoiceLine = InvoiceSuiteArrayUtils::first($invoiceLine);

        if (false === $invoiceLine) {
            return null;
        }

        return $invoiceLine;
    }

    /**
     * @return null|InvoiceLine
     */
    public function lastInvoiceLine(): ?InvoiceLine
    {
        $invoiceLine = $this->invoiceLine ?? [];
        $invoiceLine = InvoiceSuiteArrayUtils::last($invoiceLine);

        if (false === $invoiceLine) {
            return null;
        }

        return $invoiceLine;
    }

    /**
     * @param  InvoiceLine $invoiceLine
     * @return static
     */
    public function addToInvoiceLine(
        InvoiceLine $invoiceLine
    ): static {
        $this->invoiceLine[] = $invoiceLine;

        return $this;
    }

    /**
     * @return InvoiceLine
     */
    public function addToInvoiceLineWithCreate(): InvoiceLine
    {
        $this->addToInvoiceLine($invoiceLine = new InvoiceLine());

        return $invoiceLine;
    }

    /**
     * @param  InvoiceLine $invoiceLine
     * @return static
     */
    public function addOnceToInvoiceLine(
        InvoiceLine $invoiceLine
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->invoiceLine)) {
            $this->invoiceLine = [];
        }

        $this->invoiceLine[0] = $invoiceLine;

        return $this;
    }

    /**
     * @return InvoiceLine
     */
    public function addOnceToInvoiceLineWithCreate(): InvoiceLine
    {
        if (!InvoiceSuiteArrayUtils::is($this->invoiceLine)) {
            $this->invoiceLine = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->invoiceLine)) {
            $this->addOnceToInvoiceLine(new InvoiceLine());
        }

        return $this->invoiceLine[0];
    }

    /**
     * @return null|InvoiceLine
     */
    public function getLatestDocumentLine(): ?InvoiceLine
    {
        $invoiceLines = $this->getInvoiceLine() ?? [];
        $invoiceLine = InvoiceSuiteArrayUtils::last($invoiceLines);

        if (false === $invoiceLine) {
            return null;
        }

        return $invoiceLine;
    }

    /**
     * @return null|InvoiceLine
     */
    public function getLatestDocumentLineWithCreate(): ?InvoiceLine
    {
        if (is_null($invoiceLine = $this->getLatestDocumentLine())) {
            return $this->addToInvoiceLineWithCreate();
        }

        return $invoiceLine;
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(InvoiceLine): mixed $callback
     * @return static
     */
    public function forEachInvoiceLine(
        callable $callback
    ): static {
        foreach ($this->invoiceLine ?? [] as $invoiceLine) {
            $callback($invoiceLine);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(InvoiceLine): mixed  $callback
     * @return array<array-key, InvoiceLine>
     */
    public function filterInvoiceLines(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->invoiceLine ?? [], $callback);
    }
}
