<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\peppol\models\cac;

use DateTimeInterface;
use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AcceptedVariantsDescription;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AdditionalConditions;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AwardingMethodTypeCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\DocumentationFeeAmount;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\EconomicOperatorRegistryURI;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\FundingProgram;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\FundingProgramCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MaximumAdvertisementAmount;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MaximumVariantQuantity;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Note;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PaymentFrequencyCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PriceEvaluationCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PriceRevisionFormulaDescription;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL tendering terms aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class TenderingTermsType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|AwardingMethodTypeCode
     */
    #[JMS\Accessor(getter: 'getAwardingMethodTypeCode', setter: 'setAwardingMethodTypeCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AwardingMethodTypeCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AwardingMethodTypeCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $awardingMethodTypeCode;

    /**
     * @var null|PriceEvaluationCode
     */
    #[JMS\Accessor(getter: 'getPriceEvaluationCode', setter: 'setPriceEvaluationCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PriceEvaluationCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PriceEvaluationCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $priceEvaluationCode;

    /**
     * @var null|MaximumVariantQuantity
     */
    #[JMS\Accessor(getter: 'getMaximumVariantQuantity', setter: 'setMaximumVariantQuantity')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MaximumVariantQuantity')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MaximumVariantQuantity')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $maximumVariantQuantity;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getVariantConstraintIndicator', setter: 'setVariantConstraintIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('VariantConstraintIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $variantConstraintIndicator;

    /**
     * @var null|array<AcceptedVariantsDescription>
     */
    #[JMS\Accessor(getter: 'getAcceptedVariantsDescription', setter: 'setAcceptedVariantsDescription')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AcceptedVariantsDescription')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AcceptedVariantsDescription>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'AcceptedVariantsDescription', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $acceptedVariantsDescription;

    /**
     * @var null|array<PriceRevisionFormulaDescription>
     */
    #[JMS\Accessor(getter: 'getPriceRevisionFormulaDescription', setter: 'setPriceRevisionFormulaDescription')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PriceRevisionFormulaDescription')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PriceRevisionFormulaDescription>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'PriceRevisionFormulaDescription', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $priceRevisionFormulaDescription;

    /**
     * @var null|FundingProgramCode
     */
    #[JMS\Accessor(getter: 'getFundingProgramCode', setter: 'setFundingProgramCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('FundingProgramCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\FundingProgramCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $fundingProgramCode;

    /**
     * @var null|array<FundingProgram>
     */
    #[JMS\Accessor(getter: 'getFundingProgram', setter: 'setFundingProgram')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('FundingProgram')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\FundingProgram>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'FundingProgram', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $fundingProgram;

    /**
     * @var null|MaximumAdvertisementAmount
     */
    #[JMS\Accessor(getter: 'getMaximumAdvertisementAmount', setter: 'setMaximumAdvertisementAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MaximumAdvertisementAmount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MaximumAdvertisementAmount')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $maximumAdvertisementAmount;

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
     * @var null|PaymentFrequencyCode
     */
    #[JMS\Accessor(getter: 'getPaymentFrequencyCode', setter: 'setPaymentFrequencyCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PaymentFrequencyCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PaymentFrequencyCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $paymentFrequencyCode;

    /**
     * @var null|EconomicOperatorRegistryURI
     */
    #[JMS\Accessor(getter: 'getEconomicOperatorRegistryURI', setter: 'setEconomicOperatorRegistryURI')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('EconomicOperatorRegistryURI')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\EconomicOperatorRegistryURI')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $economicOperatorRegistryURI;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getRequiredCurriculaIndicator', setter: 'setRequiredCurriculaIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('RequiredCurriculaIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $requiredCurriculaIndicator;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getOtherConditionsIndicator', setter: 'setOtherConditionsIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('OtherConditionsIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $otherConditionsIndicator;

    /**
     * @var null|array<AdditionalConditions>
     */
    #[JMS\Accessor(getter: 'getAdditionalConditions', setter: 'setAdditionalConditions')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AdditionalConditions')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AdditionalConditions>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'AdditionalConditions', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $additionalConditions;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getLatestSecurityClearanceDate', setter: 'setLatestSecurityClearanceDate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('LatestSecurityClearanceDate')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $latestSecurityClearanceDate;

    /**
     * @var null|DocumentationFeeAmount
     */
    #[JMS\Accessor(getter: 'getDocumentationFeeAmount', setter: 'setDocumentationFeeAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DocumentationFeeAmount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\DocumentationFeeAmount')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $documentationFeeAmount;

    /**
     * @var null|array<PenaltyClause>
     */
    #[JMS\Accessor(getter: 'getPenaltyClause', setter: 'setPenaltyClause')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PenaltyClause')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\PenaltyClause>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'PenaltyClause', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $penaltyClause;

    /**
     * @var null|array<RequiredFinancialGuarantee>
     */
    #[JMS\Accessor(getter: 'getRequiredFinancialGuarantee', setter: 'setRequiredFinancialGuarantee')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('RequiredFinancialGuarantee')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\RequiredFinancialGuarantee>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'RequiredFinancialGuarantee', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $requiredFinancialGuarantee;

    /**
     * @var null|ProcurementLegislationDocumentReference
     */
    #[JMS\Accessor(getter: 'getProcurementLegislationDocumentReference', setter: 'setProcurementLegislationDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ProcurementLegislationDocumentReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\ProcurementLegislationDocumentReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $procurementLegislationDocumentReference;

    /**
     * @var null|FiscalLegislationDocumentReference
     */
    #[JMS\Accessor(getter: 'getFiscalLegislationDocumentReference', setter: 'setFiscalLegislationDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('FiscalLegislationDocumentReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\FiscalLegislationDocumentReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $fiscalLegislationDocumentReference;

    /**
     * @var null|EnvironmentalLegislationDocumentReference
     */
    #[JMS\Accessor(getter: 'getEnvironmentalLegislationDocumentReference', setter: 'setEnvironmentalLegislationDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('EnvironmentalLegislationDocumentReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\EnvironmentalLegislationDocumentReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $environmentalLegislationDocumentReference;

    /**
     * @var null|EmploymentLegislationDocumentReference
     */
    #[JMS\Accessor(getter: 'getEmploymentLegislationDocumentReference', setter: 'setEmploymentLegislationDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('EmploymentLegislationDocumentReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\EmploymentLegislationDocumentReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $employmentLegislationDocumentReference;

    /**
     * @var null|array<ContractualDocumentReference>
     */
    #[JMS\Accessor(getter: 'getContractualDocumentReference', setter: 'setContractualDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ContractualDocumentReference')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ContractualDocumentReference>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ContractualDocumentReference', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $contractualDocumentReference;

    /**
     * @var null|CallForTendersDocumentReference
     */
    #[JMS\Accessor(getter: 'getCallForTendersDocumentReference', setter: 'setCallForTendersDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('CallForTendersDocumentReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\CallForTendersDocumentReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $callForTendersDocumentReference;

    /**
     * @var null|WarrantyValidityPeriod
     */
    #[JMS\Accessor(getter: 'getWarrantyValidityPeriod', setter: 'setWarrantyValidityPeriod')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('WarrantyValidityPeriod')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\WarrantyValidityPeriod')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $warrantyValidityPeriod;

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
     * @var null|array<TendererQualificationRequest>
     */
    #[JMS\Accessor(getter: 'getTendererQualificationRequest', setter: 'setTendererQualificationRequest')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TendererQualificationRequest')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\TendererQualificationRequest>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'TendererQualificationRequest', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $tendererQualificationRequest;

    /**
     * @var null|array<AllowedSubcontractTerms>
     */
    #[JMS\Accessor(getter: 'getAllowedSubcontractTerms', setter: 'setAllowedSubcontractTerms')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AllowedSubcontractTerms')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\AllowedSubcontractTerms>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'AllowedSubcontractTerms', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $allowedSubcontractTerms;

    /**
     * @var null|array<TenderPreparation>
     */
    #[JMS\Accessor(getter: 'getTenderPreparation', setter: 'setTenderPreparation')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TenderPreparation')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\TenderPreparation>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'TenderPreparation', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $tenderPreparation;

    /**
     * @var null|array<ContractExecutionRequirement>
     */
    #[JMS\Accessor(getter: 'getContractExecutionRequirement', setter: 'setContractExecutionRequirement')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ContractExecutionRequirement')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ContractExecutionRequirement>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ContractExecutionRequirement', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $contractExecutionRequirement;

    /**
     * @var null|AwardingTerms
     */
    #[JMS\Accessor(getter: 'getAwardingTerms', setter: 'setAwardingTerms')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AwardingTerms')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\AwardingTerms')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $awardingTerms;

    /**
     * @var null|AdditionalInformationParty
     */
    #[JMS\Accessor(getter: 'getAdditionalInformationParty', setter: 'setAdditionalInformationParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AdditionalInformationParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\AdditionalInformationParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $additionalInformationParty;

    /**
     * @var null|DocumentProviderParty
     */
    #[JMS\Accessor(getter: 'getDocumentProviderParty', setter: 'setDocumentProviderParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DocumentProviderParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\DocumentProviderParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $documentProviderParty;

    /**
     * @var null|TenderRecipientParty
     */
    #[JMS\Accessor(getter: 'getTenderRecipientParty', setter: 'setTenderRecipientParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TenderRecipientParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\TenderRecipientParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $tenderRecipientParty;

    /**
     * @var null|ContractResponsibleParty
     */
    #[JMS\Accessor(getter: 'getContractResponsibleParty', setter: 'setContractResponsibleParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ContractResponsibleParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\ContractResponsibleParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $contractResponsibleParty;

    /**
     * @var null|array<TenderEvaluationParty>
     */
    #[JMS\Accessor(getter: 'getTenderEvaluationParty', setter: 'setTenderEvaluationParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TenderEvaluationParty')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\TenderEvaluationParty>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'TenderEvaluationParty', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $tenderEvaluationParty;

    /**
     * @var null|TenderValidityPeriod
     */
    #[JMS\Accessor(getter: 'getTenderValidityPeriod', setter: 'setTenderValidityPeriod')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TenderValidityPeriod')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\TenderValidityPeriod')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $tenderValidityPeriod;

    /**
     * @var null|ContractAcceptancePeriod
     */
    #[JMS\Accessor(getter: 'getContractAcceptancePeriod', setter: 'setContractAcceptancePeriod')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ContractAcceptancePeriod')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\ContractAcceptancePeriod')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $contractAcceptancePeriod;

    /**
     * @var null|AppealTerms
     */
    #[JMS\Accessor(getter: 'getAppealTerms', setter: 'setAppealTerms')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AppealTerms')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\AppealTerms')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $appealTerms;

    /**
     * @var null|array<Language>
     */
    #[JMS\Accessor(getter: 'getLanguage', setter: 'setLanguage')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Language')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\Language>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'Language', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $language;

    /**
     * @var null|array<BudgetAccountLine>
     */
    #[JMS\Accessor(getter: 'getBudgetAccountLine', setter: 'setBudgetAccountLine')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('BudgetAccountLine')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\BudgetAccountLine>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'BudgetAccountLine', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $budgetAccountLine;

    /**
     * @var null|ReplacedNoticeDocumentReference
     */
    #[JMS\Accessor(getter: 'getReplacedNoticeDocumentReference', setter: 'setReplacedNoticeDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ReplacedNoticeDocumentReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\ReplacedNoticeDocumentReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $replacedNoticeDocumentReference;

    /**
     * @return null|AwardingMethodTypeCode
     */
    public function getAwardingMethodTypeCode(): ?AwardingMethodTypeCode
    {
        return $this->awardingMethodTypeCode;
    }

    /**
     * @return AwardingMethodTypeCode
     */
    public function getAwardingMethodTypeCodeWithCreate(): AwardingMethodTypeCode
    {
        $this->awardingMethodTypeCode ??= new AwardingMethodTypeCode();

        return $this->awardingMethodTypeCode;
    }

    /**
     * @param  null|AwardingMethodTypeCode $awardingMethodTypeCode
     * @return static
     */
    public function setAwardingMethodTypeCode(
        ?AwardingMethodTypeCode $awardingMethodTypeCode = null
    ): static {
        $this->awardingMethodTypeCode = $awardingMethodTypeCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAwardingMethodTypeCode(): static
    {
        $this->awardingMethodTypeCode = null;

        return $this;
    }

    /**
     * @return null|PriceEvaluationCode
     */
    public function getPriceEvaluationCode(): ?PriceEvaluationCode
    {
        return $this->priceEvaluationCode;
    }

    /**
     * @return PriceEvaluationCode
     */
    public function getPriceEvaluationCodeWithCreate(): PriceEvaluationCode
    {
        $this->priceEvaluationCode ??= new PriceEvaluationCode();

        return $this->priceEvaluationCode;
    }

    /**
     * @param  null|PriceEvaluationCode $priceEvaluationCode
     * @return static
     */
    public function setPriceEvaluationCode(
        ?PriceEvaluationCode $priceEvaluationCode = null
    ): static {
        $this->priceEvaluationCode = $priceEvaluationCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPriceEvaluationCode(): static
    {
        $this->priceEvaluationCode = null;

        return $this;
    }

    /**
     * @return null|MaximumVariantQuantity
     */
    public function getMaximumVariantQuantity(): ?MaximumVariantQuantity
    {
        return $this->maximumVariantQuantity;
    }

    /**
     * @return MaximumVariantQuantity
     */
    public function getMaximumVariantQuantityWithCreate(): MaximumVariantQuantity
    {
        $this->maximumVariantQuantity ??= new MaximumVariantQuantity();

        return $this->maximumVariantQuantity;
    }

    /**
     * @param  null|MaximumVariantQuantity $maximumVariantQuantity
     * @return static
     */
    public function setMaximumVariantQuantity(
        ?MaximumVariantQuantity $maximumVariantQuantity = null
    ): static {
        $this->maximumVariantQuantity = $maximumVariantQuantity;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMaximumVariantQuantity(): static
    {
        $this->maximumVariantQuantity = null;

        return $this;
    }

    /**
     * @return null|bool
     */
    public function getVariantConstraintIndicator(): ?bool
    {
        return $this->variantConstraintIndicator;
    }

    /**
     * @param  null|bool $variantConstraintIndicator
     * @return static
     */
    public function setVariantConstraintIndicator(
        ?bool $variantConstraintIndicator = null
    ): static {
        $this->variantConstraintIndicator = $variantConstraintIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetVariantConstraintIndicator(): static
    {
        $this->variantConstraintIndicator = null;

        return $this;
    }

    /**
     * @return null|array<AcceptedVariantsDescription>
     */
    public function getAcceptedVariantsDescription(): ?array
    {
        return $this->acceptedVariantsDescription;
    }

    /**
     * @param  null|array<AcceptedVariantsDescription> $acceptedVariantsDescription
     * @return static
     */
    public function setAcceptedVariantsDescription(
        ?array $acceptedVariantsDescription = null
    ): static {
        $this->acceptedVariantsDescription = $acceptedVariantsDescription;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAcceptedVariantsDescription(): static
    {
        $this->acceptedVariantsDescription = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearAcceptedVariantsDescription(): static
    {
        $this->acceptedVariantsDescription = [];

        return $this;
    }

    /**
     * @return null|AcceptedVariantsDescription
     */
    public function firstAcceptedVariantsDescription(): ?AcceptedVariantsDescription
    {
        $acceptedVariantsDescription = $this->acceptedVariantsDescription ?? [];
        $acceptedVariantsDescription = InvoiceSuiteArrayUtils::first($acceptedVariantsDescription);

        if (false === $acceptedVariantsDescription) {
            return null;
        }

        return $acceptedVariantsDescription;
    }

    /**
     * @return null|AcceptedVariantsDescription
     */
    public function lastAcceptedVariantsDescription(): ?AcceptedVariantsDescription
    {
        $acceptedVariantsDescription = $this->acceptedVariantsDescription ?? [];
        $acceptedVariantsDescription = InvoiceSuiteArrayUtils::last($acceptedVariantsDescription);

        if (false === $acceptedVariantsDescription) {
            return null;
        }

        return $acceptedVariantsDescription;
    }

    /**
     * @param  AcceptedVariantsDescription $acceptedVariantsDescription
     * @return static
     */
    public function addToAcceptedVariantsDescription(
        AcceptedVariantsDescription $acceptedVariantsDescription
    ): static {
        $this->acceptedVariantsDescription[] = $acceptedVariantsDescription;

        return $this;
    }

    /**
     * @return AcceptedVariantsDescription
     */
    public function addToAcceptedVariantsDescriptionWithCreate(): AcceptedVariantsDescription
    {
        $this->addToAcceptedVariantsDescription($acceptedVariantsDescription = new AcceptedVariantsDescription());

        return $acceptedVariantsDescription;
    }

    /**
     * @param  AcceptedVariantsDescription $acceptedVariantsDescription
     * @return static
     */
    public function addOnceToAcceptedVariantsDescription(
        AcceptedVariantsDescription $acceptedVariantsDescription,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->acceptedVariantsDescription)) {
            $this->acceptedVariantsDescription = [];
        }

        $this->acceptedVariantsDescription[0] = $acceptedVariantsDescription;

        return $this;
    }

    /**
     * @return AcceptedVariantsDescription
     */
    public function addOnceToAcceptedVariantsDescriptionWithCreate(): AcceptedVariantsDescription
    {
        if (!InvoiceSuiteArrayUtils::is($this->acceptedVariantsDescription)) {
            $this->acceptedVariantsDescription = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->acceptedVariantsDescription)) {
            $this->addOnceToAcceptedVariantsDescription(new AcceptedVariantsDescription());
        }

        return $this->acceptedVariantsDescription[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(AcceptedVariantsDescription): mixed $callback
     * @return static
     */
    public function forEachAcceptedVariantsDescription(
        callable $callback
    ): static {
        foreach ($this->acceptedVariantsDescription ?? [] as $acceptedVariantsDescription) {
            $callback($acceptedVariantsDescription);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(AcceptedVariantsDescription): mixed  $callback
     * @return array<array-key, AcceptedVariantsDescription>
     */
    public function filterAcceptedVariantsDescriptions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->acceptedVariantsDescription ?? [], $callback);
    }

    /**
     * @return null|array<PriceRevisionFormulaDescription>
     */
    public function getPriceRevisionFormulaDescription(): ?array
    {
        return $this->priceRevisionFormulaDescription;
    }

    /**
     * @param  null|array<PriceRevisionFormulaDescription> $priceRevisionFormulaDescription
     * @return static
     */
    public function setPriceRevisionFormulaDescription(
        ?array $priceRevisionFormulaDescription = null
    ): static {
        $this->priceRevisionFormulaDescription = $priceRevisionFormulaDescription;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPriceRevisionFormulaDescription(): static
    {
        $this->priceRevisionFormulaDescription = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearPriceRevisionFormulaDescription(): static
    {
        $this->priceRevisionFormulaDescription = [];

        return $this;
    }

    /**
     * @return null|PriceRevisionFormulaDescription
     */
    public function firstPriceRevisionFormulaDescription(): ?PriceRevisionFormulaDescription
    {
        $priceRevisionFormulaDescription = $this->priceRevisionFormulaDescription ?? [];
        $priceRevisionFormulaDescription = InvoiceSuiteArrayUtils::first($priceRevisionFormulaDescription);

        if (false === $priceRevisionFormulaDescription) {
            return null;
        }

        return $priceRevisionFormulaDescription;
    }

    /**
     * @return null|PriceRevisionFormulaDescription
     */
    public function lastPriceRevisionFormulaDescription(): ?PriceRevisionFormulaDescription
    {
        $priceRevisionFormulaDescription = $this->priceRevisionFormulaDescription ?? [];
        $priceRevisionFormulaDescription = InvoiceSuiteArrayUtils::last($priceRevisionFormulaDescription);

        if (false === $priceRevisionFormulaDescription) {
            return null;
        }

        return $priceRevisionFormulaDescription;
    }

    /**
     * @param  PriceRevisionFormulaDescription $priceRevisionFormulaDescription
     * @return static
     */
    public function addToPriceRevisionFormulaDescription(
        PriceRevisionFormulaDescription $priceRevisionFormulaDescription,
    ): static {
        $this->priceRevisionFormulaDescription[] = $priceRevisionFormulaDescription;

        return $this;
    }

    /**
     * @return PriceRevisionFormulaDescription
     */
    public function addToPriceRevisionFormulaDescriptionWithCreate(): PriceRevisionFormulaDescription
    {
        $this->addToPriceRevisionFormulaDescription($priceRevisionFormulaDescription = new PriceRevisionFormulaDescription());

        return $priceRevisionFormulaDescription;
    }

    /**
     * @param  PriceRevisionFormulaDescription $priceRevisionFormulaDescription
     * @return static
     */
    public function addOnceToPriceRevisionFormulaDescription(
        PriceRevisionFormulaDescription $priceRevisionFormulaDescription,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->priceRevisionFormulaDescription)) {
            $this->priceRevisionFormulaDescription = [];
        }

        $this->priceRevisionFormulaDescription[0] = $priceRevisionFormulaDescription;

        return $this;
    }

    /**
     * @return PriceRevisionFormulaDescription
     */
    public function addOnceToPriceRevisionFormulaDescriptionWithCreate(): PriceRevisionFormulaDescription
    {
        if (!InvoiceSuiteArrayUtils::is($this->priceRevisionFormulaDescription)) {
            $this->priceRevisionFormulaDescription = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->priceRevisionFormulaDescription)) {
            $this->addOnceToPriceRevisionFormulaDescription(new PriceRevisionFormulaDescription());
        }

        return $this->priceRevisionFormulaDescription[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(PriceRevisionFormulaDescription): mixed $callback
     * @return static
     */
    public function forEachPriceRevisionFormulaDescription(
        callable $callback
    ): static {
        foreach ($this->priceRevisionFormulaDescription ?? [] as $priceRevisionFormulaDescription) {
            $callback($priceRevisionFormulaDescription);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(PriceRevisionFormulaDescription): mixed  $callback
     * @return array<array-key, PriceRevisionFormulaDescription>
     */
    public function filterPriceRevisionFormulaDescriptions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->priceRevisionFormulaDescription ?? [], $callback);
    }

    /**
     * @return null|FundingProgramCode
     */
    public function getFundingProgramCode(): ?FundingProgramCode
    {
        return $this->fundingProgramCode;
    }

    /**
     * @return FundingProgramCode
     */
    public function getFundingProgramCodeWithCreate(): FundingProgramCode
    {
        $this->fundingProgramCode ??= new FundingProgramCode();

        return $this->fundingProgramCode;
    }

    /**
     * @param  null|FundingProgramCode $fundingProgramCode
     * @return static
     */
    public function setFundingProgramCode(
        ?FundingProgramCode $fundingProgramCode = null
    ): static {
        $this->fundingProgramCode = $fundingProgramCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetFundingProgramCode(): static
    {
        $this->fundingProgramCode = null;

        return $this;
    }

    /**
     * @return null|array<FundingProgram>
     */
    public function getFundingProgram(): ?array
    {
        return $this->fundingProgram;
    }

    /**
     * @param  null|array<FundingProgram> $fundingProgram
     * @return static
     */
    public function setFundingProgram(
        ?array $fundingProgram = null
    ): static {
        $this->fundingProgram = $fundingProgram;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetFundingProgram(): static
    {
        $this->fundingProgram = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearFundingProgram(): static
    {
        $this->fundingProgram = [];

        return $this;
    }

    /**
     * @return null|FundingProgram
     */
    public function firstFundingProgram(): ?FundingProgram
    {
        $fundingProgram = $this->fundingProgram ?? [];
        $fundingProgram = InvoiceSuiteArrayUtils::first($fundingProgram);

        if (false === $fundingProgram) {
            return null;
        }

        return $fundingProgram;
    }

    /**
     * @return null|FundingProgram
     */
    public function lastFundingProgram(): ?FundingProgram
    {
        $fundingProgram = $this->fundingProgram ?? [];
        $fundingProgram = InvoiceSuiteArrayUtils::last($fundingProgram);

        if (false === $fundingProgram) {
            return null;
        }

        return $fundingProgram;
    }

    /**
     * @param  FundingProgram $fundingProgram
     * @return static
     */
    public function addToFundingProgram(
        FundingProgram $fundingProgram
    ): static {
        $this->fundingProgram[] = $fundingProgram;

        return $this;
    }

    /**
     * @return FundingProgram
     */
    public function addToFundingProgramWithCreate(): FundingProgram
    {
        $this->addToFundingProgram($fundingProgram = new FundingProgram());

        return $fundingProgram;
    }

    /**
     * @param  FundingProgram $fundingProgram
     * @return static
     */
    public function addOnceToFundingProgram(
        FundingProgram $fundingProgram
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->fundingProgram)) {
            $this->fundingProgram = [];
        }

        $this->fundingProgram[0] = $fundingProgram;

        return $this;
    }

    /**
     * @return FundingProgram
     */
    public function addOnceToFundingProgramWithCreate(): FundingProgram
    {
        if (!InvoiceSuiteArrayUtils::is($this->fundingProgram)) {
            $this->fundingProgram = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->fundingProgram)) {
            $this->addOnceToFundingProgram(new FundingProgram());
        }

        return $this->fundingProgram[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(FundingProgram): mixed $callback
     * @return static
     */
    public function forEachFundingProgram(
        callable $callback
    ): static {
        foreach ($this->fundingProgram ?? [] as $fundingProgram) {
            $callback($fundingProgram);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(FundingProgram): mixed  $callback
     * @return array<array-key, FundingProgram>
     */
    public function filterFundingPrograms(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->fundingProgram ?? [], $callback);
    }

    /**
     * @return null|MaximumAdvertisementAmount
     */
    public function getMaximumAdvertisementAmount(): ?MaximumAdvertisementAmount
    {
        return $this->maximumAdvertisementAmount;
    }

    /**
     * @return MaximumAdvertisementAmount
     */
    public function getMaximumAdvertisementAmountWithCreate(): MaximumAdvertisementAmount
    {
        $this->maximumAdvertisementAmount ??= new MaximumAdvertisementAmount();

        return $this->maximumAdvertisementAmount;
    }

    /**
     * @param  null|MaximumAdvertisementAmount $maximumAdvertisementAmount
     * @return static
     */
    public function setMaximumAdvertisementAmount(
        ?MaximumAdvertisementAmount $maximumAdvertisementAmount = null,
    ): static {
        $this->maximumAdvertisementAmount = $maximumAdvertisementAmount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMaximumAdvertisementAmount(): static
    {
        $this->maximumAdvertisementAmount = null;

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
     * @return null|PaymentFrequencyCode
     */
    public function getPaymentFrequencyCode(): ?PaymentFrequencyCode
    {
        return $this->paymentFrequencyCode;
    }

    /**
     * @return PaymentFrequencyCode
     */
    public function getPaymentFrequencyCodeWithCreate(): PaymentFrequencyCode
    {
        $this->paymentFrequencyCode ??= new PaymentFrequencyCode();

        return $this->paymentFrequencyCode;
    }

    /**
     * @param  null|PaymentFrequencyCode $paymentFrequencyCode
     * @return static
     */
    public function setPaymentFrequencyCode(
        ?PaymentFrequencyCode $paymentFrequencyCode = null
    ): static {
        $this->paymentFrequencyCode = $paymentFrequencyCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPaymentFrequencyCode(): static
    {
        $this->paymentFrequencyCode = null;

        return $this;
    }

    /**
     * @return null|EconomicOperatorRegistryURI
     */
    public function getEconomicOperatorRegistryURI(): ?EconomicOperatorRegistryURI
    {
        return $this->economicOperatorRegistryURI;
    }

    /**
     * @return EconomicOperatorRegistryURI
     */
    public function getEconomicOperatorRegistryURIWithCreate(): EconomicOperatorRegistryURI
    {
        $this->economicOperatorRegistryURI ??= new EconomicOperatorRegistryURI();

        return $this->economicOperatorRegistryURI;
    }

    /**
     * @param  null|EconomicOperatorRegistryURI $economicOperatorRegistryURI
     * @return static
     */
    public function setEconomicOperatorRegistryURI(
        ?EconomicOperatorRegistryURI $economicOperatorRegistryURI = null,
    ): static {
        $this->economicOperatorRegistryURI = $economicOperatorRegistryURI;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetEconomicOperatorRegistryURI(): static
    {
        $this->economicOperatorRegistryURI = null;

        return $this;
    }

    /**
     * @return null|bool
     */
    public function getRequiredCurriculaIndicator(): ?bool
    {
        return $this->requiredCurriculaIndicator;
    }

    /**
     * @param  null|bool $requiredCurriculaIndicator
     * @return static
     */
    public function setRequiredCurriculaIndicator(
        ?bool $requiredCurriculaIndicator = null
    ): static {
        $this->requiredCurriculaIndicator = $requiredCurriculaIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRequiredCurriculaIndicator(): static
    {
        $this->requiredCurriculaIndicator = null;

        return $this;
    }

    /**
     * @return null|bool
     */
    public function getOtherConditionsIndicator(): ?bool
    {
        return $this->otherConditionsIndicator;
    }

    /**
     * @param  null|bool $otherConditionsIndicator
     * @return static
     */
    public function setOtherConditionsIndicator(
        ?bool $otherConditionsIndicator = null
    ): static {
        $this->otherConditionsIndicator = $otherConditionsIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetOtherConditionsIndicator(): static
    {
        $this->otherConditionsIndicator = null;

        return $this;
    }

    /**
     * @return null|array<AdditionalConditions>
     */
    public function getAdditionalConditions(): ?array
    {
        return $this->additionalConditions;
    }

    /**
     * @param  null|array<AdditionalConditions> $additionalConditions
     * @return static
     */
    public function setAdditionalConditions(
        ?array $additionalConditions = null
    ): static {
        $this->additionalConditions = $additionalConditions;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAdditionalConditions(): static
    {
        $this->additionalConditions = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearAdditionalConditions(): static
    {
        $this->additionalConditions = [];

        return $this;
    }

    /**
     * @return null|AdditionalConditions
     */
    public function firstAdditionalConditions(): ?AdditionalConditions
    {
        $additionalConditions = $this->additionalConditions ?? [];
        $additionalConditions = InvoiceSuiteArrayUtils::first($additionalConditions);

        if (false === $additionalConditions) {
            return null;
        }

        return $additionalConditions;
    }

    /**
     * @return null|AdditionalConditions
     */
    public function lastAdditionalConditions(): ?AdditionalConditions
    {
        $additionalConditions = $this->additionalConditions ?? [];
        $additionalConditions = InvoiceSuiteArrayUtils::last($additionalConditions);

        if (false === $additionalConditions) {
            return null;
        }

        return $additionalConditions;
    }

    /**
     * @param  AdditionalConditions $additionalConditions
     * @return static
     */
    public function addToAdditionalConditions(
        AdditionalConditions $additionalConditions
    ): static {
        $this->additionalConditions[] = $additionalConditions;

        return $this;
    }

    /**
     * @return AdditionalConditions
     */
    public function addToAdditionalConditionsWithCreate(): AdditionalConditions
    {
        $this->addToAdditionalConditions($additionalConditions = new AdditionalConditions());

        return $additionalConditions;
    }

    /**
     * @param  AdditionalConditions $additionalConditions
     * @return static
     */
    public function addOnceToAdditionalConditions(
        AdditionalConditions $additionalConditions
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->additionalConditions)) {
            $this->additionalConditions = [];
        }

        $this->additionalConditions[0] = $additionalConditions;

        return $this;
    }

    /**
     * @return AdditionalConditions
     */
    public function addOnceToAdditionalConditionsWithCreate(): AdditionalConditions
    {
        if (!InvoiceSuiteArrayUtils::is($this->additionalConditions)) {
            $this->additionalConditions = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->additionalConditions)) {
            $this->addOnceToAdditionalConditions(new AdditionalConditions());
        }

        return $this->additionalConditions[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(AdditionalConditions): mixed $callback
     * @return static
     */
    public function forEachAdditionalConditions(
        callable $callback
    ): static {
        foreach ($this->additionalConditions ?? [] as $additionalCondition) {
            $callback($additionalCondition);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(AdditionalConditions): mixed  $callback
     * @return array<array-key, AdditionalConditions>
     */
    public function filterAdditionalConditions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->additionalConditions ?? [], $callback);
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getLatestSecurityClearanceDate(): ?DateTimeInterface
    {
        return $this->latestSecurityClearanceDate;
    }

    /**
     * @param  null|DateTimeInterface $latestSecurityClearanceDate
     * @return static
     */
    public function setLatestSecurityClearanceDate(
        ?DateTimeInterface $latestSecurityClearanceDate = null
    ): static {
        $this->latestSecurityClearanceDate = $latestSecurityClearanceDate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLatestSecurityClearanceDate(): static
    {
        $this->latestSecurityClearanceDate = null;

        return $this;
    }

    /**
     * @return null|DocumentationFeeAmount
     */
    public function getDocumentationFeeAmount(): ?DocumentationFeeAmount
    {
        return $this->documentationFeeAmount;
    }

    /**
     * @return DocumentationFeeAmount
     */
    public function getDocumentationFeeAmountWithCreate(): DocumentationFeeAmount
    {
        $this->documentationFeeAmount ??= new DocumentationFeeAmount();

        return $this->documentationFeeAmount;
    }

    /**
     * @param  null|DocumentationFeeAmount $documentationFeeAmount
     * @return static
     */
    public function setDocumentationFeeAmount(
        ?DocumentationFeeAmount $documentationFeeAmount = null
    ): static {
        $this->documentationFeeAmount = $documentationFeeAmount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDocumentationFeeAmount(): static
    {
        $this->documentationFeeAmount = null;

        return $this;
    }

    /**
     * @return null|array<PenaltyClause>
     */
    public function getPenaltyClause(): ?array
    {
        return $this->penaltyClause;
    }

    /**
     * @param  null|array<PenaltyClause> $penaltyClause
     * @return static
     */
    public function setPenaltyClause(
        ?array $penaltyClause = null
    ): static {
        $this->penaltyClause = $penaltyClause;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPenaltyClause(): static
    {
        $this->penaltyClause = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearPenaltyClause(): static
    {
        $this->penaltyClause = [];

        return $this;
    }

    /**
     * @return null|PenaltyClause
     */
    public function firstPenaltyClause(): ?PenaltyClause
    {
        $penaltyClause = $this->penaltyClause ?? [];
        $penaltyClause = InvoiceSuiteArrayUtils::first($penaltyClause);

        if (false === $penaltyClause) {
            return null;
        }

        return $penaltyClause;
    }

    /**
     * @return null|PenaltyClause
     */
    public function lastPenaltyClause(): ?PenaltyClause
    {
        $penaltyClause = $this->penaltyClause ?? [];
        $penaltyClause = InvoiceSuiteArrayUtils::last($penaltyClause);

        if (false === $penaltyClause) {
            return null;
        }

        return $penaltyClause;
    }

    /**
     * @param  PenaltyClause $penaltyClause
     * @return static
     */
    public function addToPenaltyClause(
        PenaltyClause $penaltyClause
    ): static {
        $this->penaltyClause[] = $penaltyClause;

        return $this;
    }

    /**
     * @return PenaltyClause
     */
    public function addToPenaltyClauseWithCreate(): PenaltyClause
    {
        $this->addToPenaltyClause($penaltyClause = new PenaltyClause());

        return $penaltyClause;
    }

    /**
     * @param  PenaltyClause $penaltyClause
     * @return static
     */
    public function addOnceToPenaltyClause(
        PenaltyClause $penaltyClause
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->penaltyClause)) {
            $this->penaltyClause = [];
        }

        $this->penaltyClause[0] = $penaltyClause;

        return $this;
    }

    /**
     * @return PenaltyClause
     */
    public function addOnceToPenaltyClauseWithCreate(): PenaltyClause
    {
        if (!InvoiceSuiteArrayUtils::is($this->penaltyClause)) {
            $this->penaltyClause = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->penaltyClause)) {
            $this->addOnceToPenaltyClause(new PenaltyClause());
        }

        return $this->penaltyClause[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(PenaltyClause): mixed $callback
     * @return static
     */
    public function forEachPenaltyClause(
        callable $callback
    ): static {
        foreach ($this->penaltyClause ?? [] as $penaltyClause) {
            $callback($penaltyClause);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(PenaltyClause): mixed  $callback
     * @return array<array-key, PenaltyClause>
     */
    public function filterPenaltyClauses(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->penaltyClause ?? [], $callback);
    }

    /**
     * @return null|array<RequiredFinancialGuarantee>
     */
    public function getRequiredFinancialGuarantee(): ?array
    {
        return $this->requiredFinancialGuarantee;
    }

    /**
     * @param  null|array<RequiredFinancialGuarantee> $requiredFinancialGuarantee
     * @return static
     */
    public function setRequiredFinancialGuarantee(
        ?array $requiredFinancialGuarantee = null
    ): static {
        $this->requiredFinancialGuarantee = $requiredFinancialGuarantee;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRequiredFinancialGuarantee(): static
    {
        $this->requiredFinancialGuarantee = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearRequiredFinancialGuarantee(): static
    {
        $this->requiredFinancialGuarantee = [];

        return $this;
    }

    /**
     * @return null|RequiredFinancialGuarantee
     */
    public function firstRequiredFinancialGuarantee(): ?RequiredFinancialGuarantee
    {
        $requiredFinancialGuarantee = $this->requiredFinancialGuarantee ?? [];
        $requiredFinancialGuarantee = InvoiceSuiteArrayUtils::first($requiredFinancialGuarantee);

        if (false === $requiredFinancialGuarantee) {
            return null;
        }

        return $requiredFinancialGuarantee;
    }

    /**
     * @return null|RequiredFinancialGuarantee
     */
    public function lastRequiredFinancialGuarantee(): ?RequiredFinancialGuarantee
    {
        $requiredFinancialGuarantee = $this->requiredFinancialGuarantee ?? [];
        $requiredFinancialGuarantee = InvoiceSuiteArrayUtils::last($requiredFinancialGuarantee);

        if (false === $requiredFinancialGuarantee) {
            return null;
        }

        return $requiredFinancialGuarantee;
    }

    /**
     * @param  RequiredFinancialGuarantee $requiredFinancialGuarantee
     * @return static
     */
    public function addToRequiredFinancialGuarantee(
        RequiredFinancialGuarantee $requiredFinancialGuarantee
    ): static {
        $this->requiredFinancialGuarantee[] = $requiredFinancialGuarantee;

        return $this;
    }

    /**
     * @return RequiredFinancialGuarantee
     */
    public function addToRequiredFinancialGuaranteeWithCreate(): RequiredFinancialGuarantee
    {
        $this->addToRequiredFinancialGuarantee($requiredFinancialGuarantee = new RequiredFinancialGuarantee());

        return $requiredFinancialGuarantee;
    }

    /**
     * @param  RequiredFinancialGuarantee $requiredFinancialGuarantee
     * @return static
     */
    public function addOnceToRequiredFinancialGuarantee(
        RequiredFinancialGuarantee $requiredFinancialGuarantee
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->requiredFinancialGuarantee)) {
            $this->requiredFinancialGuarantee = [];
        }

        $this->requiredFinancialGuarantee[0] = $requiredFinancialGuarantee;

        return $this;
    }

    /**
     * @return RequiredFinancialGuarantee
     */
    public function addOnceToRequiredFinancialGuaranteeWithCreate(): RequiredFinancialGuarantee
    {
        if (!InvoiceSuiteArrayUtils::is($this->requiredFinancialGuarantee)) {
            $this->requiredFinancialGuarantee = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->requiredFinancialGuarantee)) {
            $this->addOnceToRequiredFinancialGuarantee(new RequiredFinancialGuarantee());
        }

        return $this->requiredFinancialGuarantee[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(RequiredFinancialGuarantee): mixed $callback
     * @return static
     */
    public function forEachRequiredFinancialGuarantee(
        callable $callback
    ): static {
        foreach ($this->requiredFinancialGuarantee ?? [] as $requiredFinancialGuarantee) {
            $callback($requiredFinancialGuarantee);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(RequiredFinancialGuarantee): mixed  $callback
     * @return array<array-key, RequiredFinancialGuarantee>
     */
    public function filterRequiredFinancialGuarantees(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->requiredFinancialGuarantee ?? [], $callback);
    }

    /**
     * @return null|ProcurementLegislationDocumentReference
     */
    public function getProcurementLegislationDocumentReference(): ?ProcurementLegislationDocumentReference
    {
        return $this->procurementLegislationDocumentReference;
    }

    /**
     * @return ProcurementLegislationDocumentReference
     */
    public function getProcurementLegislationDocumentReferenceWithCreate(): ProcurementLegislationDocumentReference
    {
        $this->procurementLegislationDocumentReference ??= new ProcurementLegislationDocumentReference();

        return $this->procurementLegislationDocumentReference;
    }

    /**
     * @param  null|ProcurementLegislationDocumentReference $procurementLegislationDocumentReference
     * @return static
     */
    public function setProcurementLegislationDocumentReference(
        ?ProcurementLegislationDocumentReference $procurementLegislationDocumentReference = null,
    ): static {
        $this->procurementLegislationDocumentReference = $procurementLegislationDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetProcurementLegislationDocumentReference(): static
    {
        $this->procurementLegislationDocumentReference = null;

        return $this;
    }

    /**
     * @return null|FiscalLegislationDocumentReference
     */
    public function getFiscalLegislationDocumentReference(): ?FiscalLegislationDocumentReference
    {
        return $this->fiscalLegislationDocumentReference;
    }

    /**
     * @return FiscalLegislationDocumentReference
     */
    public function getFiscalLegislationDocumentReferenceWithCreate(): FiscalLegislationDocumentReference
    {
        $this->fiscalLegislationDocumentReference ??= new FiscalLegislationDocumentReference();

        return $this->fiscalLegislationDocumentReference;
    }

    /**
     * @param  null|FiscalLegislationDocumentReference $fiscalLegislationDocumentReference
     * @return static
     */
    public function setFiscalLegislationDocumentReference(
        ?FiscalLegislationDocumentReference $fiscalLegislationDocumentReference = null,
    ): static {
        $this->fiscalLegislationDocumentReference = $fiscalLegislationDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetFiscalLegislationDocumentReference(): static
    {
        $this->fiscalLegislationDocumentReference = null;

        return $this;
    }

    /**
     * @return null|EnvironmentalLegislationDocumentReference
     */
    public function getEnvironmentalLegislationDocumentReference(): ?EnvironmentalLegislationDocumentReference
    {
        return $this->environmentalLegislationDocumentReference;
    }

    /**
     * @return EnvironmentalLegislationDocumentReference
     */
    public function getEnvironmentalLegislationDocumentReferenceWithCreate(): EnvironmentalLegislationDocumentReference
    {
        $this->environmentalLegislationDocumentReference ??= new EnvironmentalLegislationDocumentReference();

        return $this->environmentalLegislationDocumentReference;
    }

    /**
     * @param  null|EnvironmentalLegislationDocumentReference $environmentalLegislationDocumentReference
     * @return static
     */
    public function setEnvironmentalLegislationDocumentReference(
        ?EnvironmentalLegislationDocumentReference $environmentalLegislationDocumentReference = null,
    ): static {
        $this->environmentalLegislationDocumentReference = $environmentalLegislationDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetEnvironmentalLegislationDocumentReference(): static
    {
        $this->environmentalLegislationDocumentReference = null;

        return $this;
    }

    /**
     * @return null|EmploymentLegislationDocumentReference
     */
    public function getEmploymentLegislationDocumentReference(): ?EmploymentLegislationDocumentReference
    {
        return $this->employmentLegislationDocumentReference;
    }

    /**
     * @return EmploymentLegislationDocumentReference
     */
    public function getEmploymentLegislationDocumentReferenceWithCreate(): EmploymentLegislationDocumentReference
    {
        $this->employmentLegislationDocumentReference ??= new EmploymentLegislationDocumentReference();

        return $this->employmentLegislationDocumentReference;
    }

    /**
     * @param  null|EmploymentLegislationDocumentReference $employmentLegislationDocumentReference
     * @return static
     */
    public function setEmploymentLegislationDocumentReference(
        ?EmploymentLegislationDocumentReference $employmentLegislationDocumentReference = null,
    ): static {
        $this->employmentLegislationDocumentReference = $employmentLegislationDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetEmploymentLegislationDocumentReference(): static
    {
        $this->employmentLegislationDocumentReference = null;

        return $this;
    }

    /**
     * @return null|array<ContractualDocumentReference>
     */
    public function getContractualDocumentReference(): ?array
    {
        return $this->contractualDocumentReference;
    }

    /**
     * @param  null|array<ContractualDocumentReference> $contractualDocumentReference
     * @return static
     */
    public function setContractualDocumentReference(
        ?array $contractualDocumentReference = null
    ): static {
        $this->contractualDocumentReference = $contractualDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetContractualDocumentReference(): static
    {
        $this->contractualDocumentReference = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearContractualDocumentReference(): static
    {
        $this->contractualDocumentReference = [];

        return $this;
    }

    /**
     * @return null|ContractualDocumentReference
     */
    public function firstContractualDocumentReference(): ?ContractualDocumentReference
    {
        $contractualDocumentReference = $this->contractualDocumentReference ?? [];
        $contractualDocumentReference = InvoiceSuiteArrayUtils::first($contractualDocumentReference);

        if (false === $contractualDocumentReference) {
            return null;
        }

        return $contractualDocumentReference;
    }

    /**
     * @return null|ContractualDocumentReference
     */
    public function lastContractualDocumentReference(): ?ContractualDocumentReference
    {
        $contractualDocumentReference = $this->contractualDocumentReference ?? [];
        $contractualDocumentReference = InvoiceSuiteArrayUtils::last($contractualDocumentReference);

        if (false === $contractualDocumentReference) {
            return null;
        }

        return $contractualDocumentReference;
    }

    /**
     * @param  ContractualDocumentReference $contractualDocumentReference
     * @return static
     */
    public function addToContractualDocumentReference(
        ContractualDocumentReference $contractualDocumentReference,
    ): static {
        $this->contractualDocumentReference[] = $contractualDocumentReference;

        return $this;
    }

    /**
     * @return ContractualDocumentReference
     */
    public function addToContractualDocumentReferenceWithCreate(): ContractualDocumentReference
    {
        $this->addToContractualDocumentReference($contractualDocumentReference = new ContractualDocumentReference());

        return $contractualDocumentReference;
    }

    /**
     * @param  ContractualDocumentReference $contractualDocumentReference
     * @return static
     */
    public function addOnceToContractualDocumentReference(
        ContractualDocumentReference $contractualDocumentReference,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->contractualDocumentReference)) {
            $this->contractualDocumentReference = [];
        }

        $this->contractualDocumentReference[0] = $contractualDocumentReference;

        return $this;
    }

    /**
     * @return ContractualDocumentReference
     */
    public function addOnceToContractualDocumentReferenceWithCreate(): ContractualDocumentReference
    {
        if (!InvoiceSuiteArrayUtils::is($this->contractualDocumentReference)) {
            $this->contractualDocumentReference = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->contractualDocumentReference)) {
            $this->addOnceToContractualDocumentReference(new ContractualDocumentReference());
        }

        return $this->contractualDocumentReference[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ContractualDocumentReference): mixed $callback
     * @return static
     */
    public function forEachContractualDocumentReference(
        callable $callback
    ): static {
        foreach ($this->contractualDocumentReference ?? [] as $contractualDocumentReference) {
            $callback($contractualDocumentReference);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ContractualDocumentReference): mixed  $callback
     * @return array<array-key, ContractualDocumentReference>
     */
    public function filterContractualDocumentReferences(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->contractualDocumentReference ?? [], $callback);
    }

    /**
     * @return null|CallForTendersDocumentReference
     */
    public function getCallForTendersDocumentReference(): ?CallForTendersDocumentReference
    {
        return $this->callForTendersDocumentReference;
    }

    /**
     * @return CallForTendersDocumentReference
     */
    public function getCallForTendersDocumentReferenceWithCreate(): CallForTendersDocumentReference
    {
        $this->callForTendersDocumentReference ??= new CallForTendersDocumentReference();

        return $this->callForTendersDocumentReference;
    }

    /**
     * @param  null|CallForTendersDocumentReference $callForTendersDocumentReference
     * @return static
     */
    public function setCallForTendersDocumentReference(
        ?CallForTendersDocumentReference $callForTendersDocumentReference = null,
    ): static {
        $this->callForTendersDocumentReference = $callForTendersDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCallForTendersDocumentReference(): static
    {
        $this->callForTendersDocumentReference = null;

        return $this;
    }

    /**
     * @return null|WarrantyValidityPeriod
     */
    public function getWarrantyValidityPeriod(): ?WarrantyValidityPeriod
    {
        return $this->warrantyValidityPeriod;
    }

    /**
     * @return WarrantyValidityPeriod
     */
    public function getWarrantyValidityPeriodWithCreate(): WarrantyValidityPeriod
    {
        $this->warrantyValidityPeriod ??= new WarrantyValidityPeriod();

        return $this->warrantyValidityPeriod;
    }

    /**
     * @param  null|WarrantyValidityPeriod $warrantyValidityPeriod
     * @return static
     */
    public function setWarrantyValidityPeriod(
        ?WarrantyValidityPeriod $warrantyValidityPeriod = null
    ): static {
        $this->warrantyValidityPeriod = $warrantyValidityPeriod;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetWarrantyValidityPeriod(): static
    {
        $this->warrantyValidityPeriod = null;

        return $this;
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
     * @return null|array<TendererQualificationRequest>
     */
    public function getTendererQualificationRequest(): ?array
    {
        return $this->tendererQualificationRequest;
    }

    /**
     * @param  null|array<TendererQualificationRequest> $tendererQualificationRequest
     * @return static
     */
    public function setTendererQualificationRequest(
        ?array $tendererQualificationRequest = null
    ): static {
        $this->tendererQualificationRequest = $tendererQualificationRequest;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTendererQualificationRequest(): static
    {
        $this->tendererQualificationRequest = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearTendererQualificationRequest(): static
    {
        $this->tendererQualificationRequest = [];

        return $this;
    }

    /**
     * @return null|TendererQualificationRequest
     */
    public function firstTendererQualificationRequest(): ?TendererQualificationRequest
    {
        $tendererQualificationRequest = $this->tendererQualificationRequest ?? [];
        $tendererQualificationRequest = InvoiceSuiteArrayUtils::first($tendererQualificationRequest);

        if (false === $tendererQualificationRequest) {
            return null;
        }

        return $tendererQualificationRequest;
    }

    /**
     * @return null|TendererQualificationRequest
     */
    public function lastTendererQualificationRequest(): ?TendererQualificationRequest
    {
        $tendererQualificationRequest = $this->tendererQualificationRequest ?? [];
        $tendererQualificationRequest = InvoiceSuiteArrayUtils::last($tendererQualificationRequest);

        if (false === $tendererQualificationRequest) {
            return null;
        }

        return $tendererQualificationRequest;
    }

    /**
     * @param  TendererQualificationRequest $tendererQualificationRequest
     * @return static
     */
    public function addToTendererQualificationRequest(
        TendererQualificationRequest $tendererQualificationRequest,
    ): static {
        $this->tendererQualificationRequest[] = $tendererQualificationRequest;

        return $this;
    }

    /**
     * @return TendererQualificationRequest
     */
    public function addToTendererQualificationRequestWithCreate(): TendererQualificationRequest
    {
        $this->addToTendererQualificationRequest($tendererQualificationRequest = new TendererQualificationRequest());

        return $tendererQualificationRequest;
    }

    /**
     * @param  TendererQualificationRequest $tendererQualificationRequest
     * @return static
     */
    public function addOnceToTendererQualificationRequest(
        TendererQualificationRequest $tendererQualificationRequest,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->tendererQualificationRequest)) {
            $this->tendererQualificationRequest = [];
        }

        $this->tendererQualificationRequest[0] = $tendererQualificationRequest;

        return $this;
    }

    /**
     * @return TendererQualificationRequest
     */
    public function addOnceToTendererQualificationRequestWithCreate(): TendererQualificationRequest
    {
        if (!InvoiceSuiteArrayUtils::is($this->tendererQualificationRequest)) {
            $this->tendererQualificationRequest = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->tendererQualificationRequest)) {
            $this->addOnceToTendererQualificationRequest(new TendererQualificationRequest());
        }

        return $this->tendererQualificationRequest[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TendererQualificationRequest): mixed $callback
     * @return static
     */
    public function forEachTendererQualificationRequest(
        callable $callback
    ): static {
        foreach ($this->tendererQualificationRequest ?? [] as $tendererQualificationRequest) {
            $callback($tendererQualificationRequest);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TendererQualificationRequest): mixed  $callback
     * @return array<array-key, TendererQualificationRequest>
     */
    public function filterTendererQualificationRequests(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->tendererQualificationRequest ?? [], $callback);
    }

    /**
     * @return null|array<AllowedSubcontractTerms>
     */
    public function getAllowedSubcontractTerms(): ?array
    {
        return $this->allowedSubcontractTerms;
    }

    /**
     * @param  null|array<AllowedSubcontractTerms> $allowedSubcontractTerms
     * @return static
     */
    public function setAllowedSubcontractTerms(
        ?array $allowedSubcontractTerms = null
    ): static {
        $this->allowedSubcontractTerms = $allowedSubcontractTerms;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAllowedSubcontractTerms(): static
    {
        $this->allowedSubcontractTerms = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearAllowedSubcontractTerms(): static
    {
        $this->allowedSubcontractTerms = [];

        return $this;
    }

    /**
     * @return null|AllowedSubcontractTerms
     */
    public function firstAllowedSubcontractTerms(): ?AllowedSubcontractTerms
    {
        $allowedSubcontractTerms = $this->allowedSubcontractTerms ?? [];
        $allowedSubcontractTerms = InvoiceSuiteArrayUtils::first($allowedSubcontractTerms);

        if (false === $allowedSubcontractTerms) {
            return null;
        }

        return $allowedSubcontractTerms;
    }

    /**
     * @return null|AllowedSubcontractTerms
     */
    public function lastAllowedSubcontractTerms(): ?AllowedSubcontractTerms
    {
        $allowedSubcontractTerms = $this->allowedSubcontractTerms ?? [];
        $allowedSubcontractTerms = InvoiceSuiteArrayUtils::last($allowedSubcontractTerms);

        if (false === $allowedSubcontractTerms) {
            return null;
        }

        return $allowedSubcontractTerms;
    }

    /**
     * @param  AllowedSubcontractTerms $allowedSubcontractTerms
     * @return static
     */
    public function addToAllowedSubcontractTerms(
        AllowedSubcontractTerms $allowedSubcontractTerms
    ): static {
        $this->allowedSubcontractTerms[] = $allowedSubcontractTerms;

        return $this;
    }

    /**
     * @return AllowedSubcontractTerms
     */
    public function addToAllowedSubcontractTermsWithCreate(): AllowedSubcontractTerms
    {
        $this->addToAllowedSubcontractTerms($allowedSubcontractTerms = new AllowedSubcontractTerms());

        return $allowedSubcontractTerms;
    }

    /**
     * @param  AllowedSubcontractTerms $allowedSubcontractTerms
     * @return static
     */
    public function addOnceToAllowedSubcontractTerms(
        AllowedSubcontractTerms $allowedSubcontractTerms
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->allowedSubcontractTerms)) {
            $this->allowedSubcontractTerms = [];
        }

        $this->allowedSubcontractTerms[0] = $allowedSubcontractTerms;

        return $this;
    }

    /**
     * @return AllowedSubcontractTerms
     */
    public function addOnceToAllowedSubcontractTermsWithCreate(): AllowedSubcontractTerms
    {
        if (!InvoiceSuiteArrayUtils::is($this->allowedSubcontractTerms)) {
            $this->allowedSubcontractTerms = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->allowedSubcontractTerms)) {
            $this->addOnceToAllowedSubcontractTerms(new AllowedSubcontractTerms());
        }

        return $this->allowedSubcontractTerms[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(AllowedSubcontractTerms): mixed $callback
     * @return static
     */
    public function forEachAllowedSubcontractTerms(
        callable $callback
    ): static {
        foreach ($this->allowedSubcontractTerms ?? [] as $allowedSubcontractTerm) {
            $callback($allowedSubcontractTerm);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(AllowedSubcontractTerms): mixed  $callback
     * @return array<array-key, AllowedSubcontractTerms>
     */
    public function filterAllowedSubcontractTerms(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->allowedSubcontractTerms ?? [], $callback);
    }

    /**
     * @return null|array<TenderPreparation>
     */
    public function getTenderPreparation(): ?array
    {
        return $this->tenderPreparation;
    }

    /**
     * @param  null|array<TenderPreparation> $tenderPreparation
     * @return static
     */
    public function setTenderPreparation(
        ?array $tenderPreparation = null
    ): static {
        $this->tenderPreparation = $tenderPreparation;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTenderPreparation(): static
    {
        $this->tenderPreparation = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearTenderPreparation(): static
    {
        $this->tenderPreparation = [];

        return $this;
    }

    /**
     * @return null|TenderPreparation
     */
    public function firstTenderPreparation(): ?TenderPreparation
    {
        $tenderPreparation = $this->tenderPreparation ?? [];
        $tenderPreparation = InvoiceSuiteArrayUtils::first($tenderPreparation);

        if (false === $tenderPreparation) {
            return null;
        }

        return $tenderPreparation;
    }

    /**
     * @return null|TenderPreparation
     */
    public function lastTenderPreparation(): ?TenderPreparation
    {
        $tenderPreparation = $this->tenderPreparation ?? [];
        $tenderPreparation = InvoiceSuiteArrayUtils::last($tenderPreparation);

        if (false === $tenderPreparation) {
            return null;
        }

        return $tenderPreparation;
    }

    /**
     * @param  TenderPreparation $tenderPreparation
     * @return static
     */
    public function addToTenderPreparation(
        TenderPreparation $tenderPreparation
    ): static {
        $this->tenderPreparation[] = $tenderPreparation;

        return $this;
    }

    /**
     * @return TenderPreparation
     */
    public function addToTenderPreparationWithCreate(): TenderPreparation
    {
        $this->addToTenderPreparation($tenderPreparation = new TenderPreparation());

        return $tenderPreparation;
    }

    /**
     * @param  TenderPreparation $tenderPreparation
     * @return static
     */
    public function addOnceToTenderPreparation(
        TenderPreparation $tenderPreparation
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->tenderPreparation)) {
            $this->tenderPreparation = [];
        }

        $this->tenderPreparation[0] = $tenderPreparation;

        return $this;
    }

    /**
     * @return TenderPreparation
     */
    public function addOnceToTenderPreparationWithCreate(): TenderPreparation
    {
        if (!InvoiceSuiteArrayUtils::is($this->tenderPreparation)) {
            $this->tenderPreparation = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->tenderPreparation)) {
            $this->addOnceToTenderPreparation(new TenderPreparation());
        }

        return $this->tenderPreparation[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TenderPreparation): mixed $callback
     * @return static
     */
    public function forEachTenderPreparation(
        callable $callback
    ): static {
        foreach ($this->tenderPreparation ?? [] as $tenderPreparation) {
            $callback($tenderPreparation);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TenderPreparation): mixed  $callback
     * @return array<array-key, TenderPreparation>
     */
    public function filterTenderPreparations(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->tenderPreparation ?? [], $callback);
    }

    /**
     * @return null|array<ContractExecutionRequirement>
     */
    public function getContractExecutionRequirement(): ?array
    {
        return $this->contractExecutionRequirement;
    }

    /**
     * @param  null|array<ContractExecutionRequirement> $contractExecutionRequirement
     * @return static
     */
    public function setContractExecutionRequirement(
        ?array $contractExecutionRequirement = null
    ): static {
        $this->contractExecutionRequirement = $contractExecutionRequirement;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetContractExecutionRequirement(): static
    {
        $this->contractExecutionRequirement = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearContractExecutionRequirement(): static
    {
        $this->contractExecutionRequirement = [];

        return $this;
    }

    /**
     * @return null|ContractExecutionRequirement
     */
    public function firstContractExecutionRequirement(): ?ContractExecutionRequirement
    {
        $contractExecutionRequirement = $this->contractExecutionRequirement ?? [];
        $contractExecutionRequirement = InvoiceSuiteArrayUtils::first($contractExecutionRequirement);

        if (false === $contractExecutionRequirement) {
            return null;
        }

        return $contractExecutionRequirement;
    }

    /**
     * @return null|ContractExecutionRequirement
     */
    public function lastContractExecutionRequirement(): ?ContractExecutionRequirement
    {
        $contractExecutionRequirement = $this->contractExecutionRequirement ?? [];
        $contractExecutionRequirement = InvoiceSuiteArrayUtils::last($contractExecutionRequirement);

        if (false === $contractExecutionRequirement) {
            return null;
        }

        return $contractExecutionRequirement;
    }

    /**
     * @param  ContractExecutionRequirement $contractExecutionRequirement
     * @return static
     */
    public function addToContractExecutionRequirement(
        ContractExecutionRequirement $contractExecutionRequirement,
    ): static {
        $this->contractExecutionRequirement[] = $contractExecutionRequirement;

        return $this;
    }

    /**
     * @return ContractExecutionRequirement
     */
    public function addToContractExecutionRequirementWithCreate(): ContractExecutionRequirement
    {
        $this->addToContractExecutionRequirement($contractExecutionRequirement = new ContractExecutionRequirement());

        return $contractExecutionRequirement;
    }

    /**
     * @param  ContractExecutionRequirement $contractExecutionRequirement
     * @return static
     */
    public function addOnceToContractExecutionRequirement(
        ContractExecutionRequirement $contractExecutionRequirement,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->contractExecutionRequirement)) {
            $this->contractExecutionRequirement = [];
        }

        $this->contractExecutionRequirement[0] = $contractExecutionRequirement;

        return $this;
    }

    /**
     * @return ContractExecutionRequirement
     */
    public function addOnceToContractExecutionRequirementWithCreate(): ContractExecutionRequirement
    {
        if (!InvoiceSuiteArrayUtils::is($this->contractExecutionRequirement)) {
            $this->contractExecutionRequirement = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->contractExecutionRequirement)) {
            $this->addOnceToContractExecutionRequirement(new ContractExecutionRequirement());
        }

        return $this->contractExecutionRequirement[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ContractExecutionRequirement): mixed $callback
     * @return static
     */
    public function forEachContractExecutionRequirement(
        callable $callback
    ): static {
        foreach ($this->contractExecutionRequirement ?? [] as $contractExecutionRequirement) {
            $callback($contractExecutionRequirement);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ContractExecutionRequirement): mixed  $callback
     * @return array<array-key, ContractExecutionRequirement>
     */
    public function filterContractExecutionRequirements(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->contractExecutionRequirement ?? [], $callback);
    }

    /**
     * @return null|AwardingTerms
     */
    public function getAwardingTerms(): ?AwardingTerms
    {
        return $this->awardingTerms;
    }

    /**
     * @return AwardingTerms
     */
    public function getAwardingTermsWithCreate(): AwardingTerms
    {
        $this->awardingTerms ??= new AwardingTerms();

        return $this->awardingTerms;
    }

    /**
     * @param  null|AwardingTerms $awardingTerms
     * @return static
     */
    public function setAwardingTerms(
        ?AwardingTerms $awardingTerms = null
    ): static {
        $this->awardingTerms = $awardingTerms;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAwardingTerms(): static
    {
        $this->awardingTerms = null;

        return $this;
    }

    /**
     * @return null|AdditionalInformationParty
     */
    public function getAdditionalInformationParty(): ?AdditionalInformationParty
    {
        return $this->additionalInformationParty;
    }

    /**
     * @return AdditionalInformationParty
     */
    public function getAdditionalInformationPartyWithCreate(): AdditionalInformationParty
    {
        $this->additionalInformationParty ??= new AdditionalInformationParty();

        return $this->additionalInformationParty;
    }

    /**
     * @param  null|AdditionalInformationParty $additionalInformationParty
     * @return static
     */
    public function setAdditionalInformationParty(
        ?AdditionalInformationParty $additionalInformationParty = null,
    ): static {
        $this->additionalInformationParty = $additionalInformationParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAdditionalInformationParty(): static
    {
        $this->additionalInformationParty = null;

        return $this;
    }

    /**
     * @return null|DocumentProviderParty
     */
    public function getDocumentProviderParty(): ?DocumentProviderParty
    {
        return $this->documentProviderParty;
    }

    /**
     * @return DocumentProviderParty
     */
    public function getDocumentProviderPartyWithCreate(): DocumentProviderParty
    {
        $this->documentProviderParty ??= new DocumentProviderParty();

        return $this->documentProviderParty;
    }

    /**
     * @param  null|DocumentProviderParty $documentProviderParty
     * @return static
     */
    public function setDocumentProviderParty(
        ?DocumentProviderParty $documentProviderParty = null
    ): static {
        $this->documentProviderParty = $documentProviderParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDocumentProviderParty(): static
    {
        $this->documentProviderParty = null;

        return $this;
    }

    /**
     * @return null|TenderRecipientParty
     */
    public function getTenderRecipientParty(): ?TenderRecipientParty
    {
        return $this->tenderRecipientParty;
    }

    /**
     * @return TenderRecipientParty
     */
    public function getTenderRecipientPartyWithCreate(): TenderRecipientParty
    {
        $this->tenderRecipientParty ??= new TenderRecipientParty();

        return $this->tenderRecipientParty;
    }

    /**
     * @param  null|TenderRecipientParty $tenderRecipientParty
     * @return static
     */
    public function setTenderRecipientParty(
        ?TenderRecipientParty $tenderRecipientParty = null
    ): static {
        $this->tenderRecipientParty = $tenderRecipientParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTenderRecipientParty(): static
    {
        $this->tenderRecipientParty = null;

        return $this;
    }

    /**
     * @return null|ContractResponsibleParty
     */
    public function getContractResponsibleParty(): ?ContractResponsibleParty
    {
        return $this->contractResponsibleParty;
    }

    /**
     * @return ContractResponsibleParty
     */
    public function getContractResponsiblePartyWithCreate(): ContractResponsibleParty
    {
        $this->contractResponsibleParty ??= new ContractResponsibleParty();

        return $this->contractResponsibleParty;
    }

    /**
     * @param  null|ContractResponsibleParty $contractResponsibleParty
     * @return static
     */
    public function setContractResponsibleParty(
        ?ContractResponsibleParty $contractResponsibleParty = null
    ): static {
        $this->contractResponsibleParty = $contractResponsibleParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetContractResponsibleParty(): static
    {
        $this->contractResponsibleParty = null;

        return $this;
    }

    /**
     * @return null|array<TenderEvaluationParty>
     */
    public function getTenderEvaluationParty(): ?array
    {
        return $this->tenderEvaluationParty;
    }

    /**
     * @param  null|array<TenderEvaluationParty> $tenderEvaluationParty
     * @return static
     */
    public function setTenderEvaluationParty(
        ?array $tenderEvaluationParty = null
    ): static {
        $this->tenderEvaluationParty = $tenderEvaluationParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTenderEvaluationParty(): static
    {
        $this->tenderEvaluationParty = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearTenderEvaluationParty(): static
    {
        $this->tenderEvaluationParty = [];

        return $this;
    }

    /**
     * @return null|TenderEvaluationParty
     */
    public function firstTenderEvaluationParty(): ?TenderEvaluationParty
    {
        $tenderEvaluationParty = $this->tenderEvaluationParty ?? [];
        $tenderEvaluationParty = InvoiceSuiteArrayUtils::first($tenderEvaluationParty);

        if (false === $tenderEvaluationParty) {
            return null;
        }

        return $tenderEvaluationParty;
    }

    /**
     * @return null|TenderEvaluationParty
     */
    public function lastTenderEvaluationParty(): ?TenderEvaluationParty
    {
        $tenderEvaluationParty = $this->tenderEvaluationParty ?? [];
        $tenderEvaluationParty = InvoiceSuiteArrayUtils::last($tenderEvaluationParty);

        if (false === $tenderEvaluationParty) {
            return null;
        }

        return $tenderEvaluationParty;
    }

    /**
     * @param  TenderEvaluationParty $tenderEvaluationParty
     * @return static
     */
    public function addToTenderEvaluationParty(
        TenderEvaluationParty $tenderEvaluationParty
    ): static {
        $this->tenderEvaluationParty[] = $tenderEvaluationParty;

        return $this;
    }

    /**
     * @return TenderEvaluationParty
     */
    public function addToTenderEvaluationPartyWithCreate(): TenderEvaluationParty
    {
        $this->addToTenderEvaluationParty($tenderEvaluationParty = new TenderEvaluationParty());

        return $tenderEvaluationParty;
    }

    /**
     * @param  TenderEvaluationParty $tenderEvaluationParty
     * @return static
     */
    public function addOnceToTenderEvaluationParty(
        TenderEvaluationParty $tenderEvaluationParty
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->tenderEvaluationParty)) {
            $this->tenderEvaluationParty = [];
        }

        $this->tenderEvaluationParty[0] = $tenderEvaluationParty;

        return $this;
    }

    /**
     * @return TenderEvaluationParty
     */
    public function addOnceToTenderEvaluationPartyWithCreate(): TenderEvaluationParty
    {
        if (!InvoiceSuiteArrayUtils::is($this->tenderEvaluationParty)) {
            $this->tenderEvaluationParty = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->tenderEvaluationParty)) {
            $this->addOnceToTenderEvaluationParty(new TenderEvaluationParty());
        }

        return $this->tenderEvaluationParty[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TenderEvaluationParty): mixed $callback
     * @return static
     */
    public function forEachTenderEvaluationParty(
        callable $callback
    ): static {
        foreach ($this->tenderEvaluationParty ?? [] as $tenderEvaluationParty) {
            $callback($tenderEvaluationParty);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TenderEvaluationParty): mixed  $callback
     * @return array<array-key, TenderEvaluationParty>
     */
    public function filterTenderEvaluationParties(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->tenderEvaluationParty ?? [], $callback);
    }

    /**
     * @return null|TenderValidityPeriod
     */
    public function getTenderValidityPeriod(): ?TenderValidityPeriod
    {
        return $this->tenderValidityPeriod;
    }

    /**
     * @return TenderValidityPeriod
     */
    public function getTenderValidityPeriodWithCreate(): TenderValidityPeriod
    {
        $this->tenderValidityPeriod ??= new TenderValidityPeriod();

        return $this->tenderValidityPeriod;
    }

    /**
     * @param  null|TenderValidityPeriod $tenderValidityPeriod
     * @return static
     */
    public function setTenderValidityPeriod(
        ?TenderValidityPeriod $tenderValidityPeriod = null
    ): static {
        $this->tenderValidityPeriod = $tenderValidityPeriod;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTenderValidityPeriod(): static
    {
        $this->tenderValidityPeriod = null;

        return $this;
    }

    /**
     * @return null|ContractAcceptancePeriod
     */
    public function getContractAcceptancePeriod(): ?ContractAcceptancePeriod
    {
        return $this->contractAcceptancePeriod;
    }

    /**
     * @return ContractAcceptancePeriod
     */
    public function getContractAcceptancePeriodWithCreate(): ContractAcceptancePeriod
    {
        $this->contractAcceptancePeriod ??= new ContractAcceptancePeriod();

        return $this->contractAcceptancePeriod;
    }

    /**
     * @param  null|ContractAcceptancePeriod $contractAcceptancePeriod
     * @return static
     */
    public function setContractAcceptancePeriod(
        ?ContractAcceptancePeriod $contractAcceptancePeriod = null
    ): static {
        $this->contractAcceptancePeriod = $contractAcceptancePeriod;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetContractAcceptancePeriod(): static
    {
        $this->contractAcceptancePeriod = null;

        return $this;
    }

    /**
     * @return null|AppealTerms
     */
    public function getAppealTerms(): ?AppealTerms
    {
        return $this->appealTerms;
    }

    /**
     * @return AppealTerms
     */
    public function getAppealTermsWithCreate(): AppealTerms
    {
        $this->appealTerms ??= new AppealTerms();

        return $this->appealTerms;
    }

    /**
     * @param  null|AppealTerms $appealTerms
     * @return static
     */
    public function setAppealTerms(
        ?AppealTerms $appealTerms = null
    ): static {
        $this->appealTerms = $appealTerms;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAppealTerms(): static
    {
        $this->appealTerms = null;

        return $this;
    }

    /**
     * @return null|array<Language>
     */
    public function getLanguage(): ?array
    {
        return $this->language;
    }

    /**
     * @param  null|array<Language> $language
     * @return static
     */
    public function setLanguage(
        ?array $language = null
    ): static {
        $this->language = $language;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLanguage(): static
    {
        $this->language = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearLanguage(): static
    {
        $this->language = [];

        return $this;
    }

    /**
     * @return null|Language
     */
    public function firstLanguage(): ?Language
    {
        $language = $this->language ?? [];
        $language = InvoiceSuiteArrayUtils::first($language);

        if (false === $language) {
            return null;
        }

        return $language;
    }

    /**
     * @return null|Language
     */
    public function lastLanguage(): ?Language
    {
        $language = $this->language ?? [];
        $language = InvoiceSuiteArrayUtils::last($language);

        if (false === $language) {
            return null;
        }

        return $language;
    }

    /**
     * @param  Language $language
     * @return static
     */
    public function addToLanguage(
        Language $language
    ): static {
        $this->language[] = $language;

        return $this;
    }

    /**
     * @return Language
     */
    public function addToLanguageWithCreate(): Language
    {
        $this->addToLanguage($language = new Language());

        return $language;
    }

    /**
     * @param  Language $language
     * @return static
     */
    public function addOnceToLanguage(
        Language $language
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->language)) {
            $this->language = [];
        }

        $this->language[0] = $language;

        return $this;
    }

    /**
     * @return Language
     */
    public function addOnceToLanguageWithCreate(): Language
    {
        if (!InvoiceSuiteArrayUtils::is($this->language)) {
            $this->language = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->language)) {
            $this->addOnceToLanguage(new Language());
        }

        return $this->language[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Language): mixed $callback
     * @return static
     */
    public function forEachLanguage(
        callable $callback
    ): static {
        foreach ($this->language ?? [] as $language) {
            $callback($language);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Language): mixed  $callback
     * @return array<array-key, Language>
     */
    public function filterLanguages(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->language ?? [], $callback);
    }

    /**
     * @return null|array<BudgetAccountLine>
     */
    public function getBudgetAccountLine(): ?array
    {
        return $this->budgetAccountLine;
    }

    /**
     * @param  null|array<BudgetAccountLine> $budgetAccountLine
     * @return static
     */
    public function setBudgetAccountLine(
        ?array $budgetAccountLine = null
    ): static {
        $this->budgetAccountLine = $budgetAccountLine;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetBudgetAccountLine(): static
    {
        $this->budgetAccountLine = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearBudgetAccountLine(): static
    {
        $this->budgetAccountLine = [];

        return $this;
    }

    /**
     * @return null|BudgetAccountLine
     */
    public function firstBudgetAccountLine(): ?BudgetAccountLine
    {
        $budgetAccountLine = $this->budgetAccountLine ?? [];
        $budgetAccountLine = InvoiceSuiteArrayUtils::first($budgetAccountLine);

        if (false === $budgetAccountLine) {
            return null;
        }

        return $budgetAccountLine;
    }

    /**
     * @return null|BudgetAccountLine
     */
    public function lastBudgetAccountLine(): ?BudgetAccountLine
    {
        $budgetAccountLine = $this->budgetAccountLine ?? [];
        $budgetAccountLine = InvoiceSuiteArrayUtils::last($budgetAccountLine);

        if (false === $budgetAccountLine) {
            return null;
        }

        return $budgetAccountLine;
    }

    /**
     * @param  BudgetAccountLine $budgetAccountLine
     * @return static
     */
    public function addToBudgetAccountLine(
        BudgetAccountLine $budgetAccountLine
    ): static {
        $this->budgetAccountLine[] = $budgetAccountLine;

        return $this;
    }

    /**
     * @return BudgetAccountLine
     */
    public function addToBudgetAccountLineWithCreate(): BudgetAccountLine
    {
        $this->addToBudgetAccountLine($budgetAccountLine = new BudgetAccountLine());

        return $budgetAccountLine;
    }

    /**
     * @param  BudgetAccountLine $budgetAccountLine
     * @return static
     */
    public function addOnceToBudgetAccountLine(
        BudgetAccountLine $budgetAccountLine
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->budgetAccountLine)) {
            $this->budgetAccountLine = [];
        }

        $this->budgetAccountLine[0] = $budgetAccountLine;

        return $this;
    }

    /**
     * @return BudgetAccountLine
     */
    public function addOnceToBudgetAccountLineWithCreate(): BudgetAccountLine
    {
        if (!InvoiceSuiteArrayUtils::is($this->budgetAccountLine)) {
            $this->budgetAccountLine = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->budgetAccountLine)) {
            $this->addOnceToBudgetAccountLine(new BudgetAccountLine());
        }

        return $this->budgetAccountLine[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(BudgetAccountLine): mixed $callback
     * @return static
     */
    public function forEachBudgetAccountLine(
        callable $callback
    ): static {
        foreach ($this->budgetAccountLine ?? [] as $budgetAccountLine) {
            $callback($budgetAccountLine);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(BudgetAccountLine): mixed  $callback
     * @return array<array-key, BudgetAccountLine>
     */
    public function filterBudgetAccountLines(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->budgetAccountLine ?? [], $callback);
    }

    /**
     * @return null|ReplacedNoticeDocumentReference
     */
    public function getReplacedNoticeDocumentReference(): ?ReplacedNoticeDocumentReference
    {
        return $this->replacedNoticeDocumentReference;
    }

    /**
     * @return ReplacedNoticeDocumentReference
     */
    public function getReplacedNoticeDocumentReferenceWithCreate(): ReplacedNoticeDocumentReference
    {
        $this->replacedNoticeDocumentReference ??= new ReplacedNoticeDocumentReference();

        return $this->replacedNoticeDocumentReference;
    }

    /**
     * @param  null|ReplacedNoticeDocumentReference $replacedNoticeDocumentReference
     * @return static
     */
    public function setReplacedNoticeDocumentReference(
        ?ReplacedNoticeDocumentReference $replacedNoticeDocumentReference = null,
    ): static {
        $this->replacedNoticeDocumentReference = $replacedNoticeDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetReplacedNoticeDocumentReference(): static
    {
        $this->replacedNoticeDocumentReference = null;

        return $this;
    }
}
