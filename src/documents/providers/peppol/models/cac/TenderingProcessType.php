<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\peppol\models\cac;

use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ContractingSystemCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Description;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ExpenseCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\NegotiationDescription;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\OriginalContractingSystemID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PartPresentationCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ProcedureCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\SubmissionMethodCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\UrgencyCode;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL tendering process aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class TenderingProcessType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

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
     * @var null|OriginalContractingSystemID
     */
    #[JMS\Accessor(getter: 'getOriginalContractingSystemID', setter: 'setOriginalContractingSystemID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('OriginalContractingSystemID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\OriginalContractingSystemID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $originalContractingSystemID;

    /**
     * @var null|array<Description>
     */
    #[JMS\Accessor(getter: 'getDescription', setter: 'setDescription')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Description')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Description>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'Description', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $description;

    /**
     * @var null|array<NegotiationDescription>
     */
    #[JMS\Accessor(getter: 'getNegotiationDescription', setter: 'setNegotiationDescription')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('NegotiationDescription')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\NegotiationDescription>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'NegotiationDescription', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $negotiationDescription;

    /**
     * @var null|ProcedureCode
     */
    #[JMS\Accessor(getter: 'getProcedureCode', setter: 'setProcedureCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ProcedureCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ProcedureCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $procedureCode;

    /**
     * @var null|UrgencyCode
     */
    #[JMS\Accessor(getter: 'getUrgencyCode', setter: 'setUrgencyCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('UrgencyCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\UrgencyCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $urgencyCode;

    /**
     * @var null|ExpenseCode
     */
    #[JMS\Accessor(getter: 'getExpenseCode', setter: 'setExpenseCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ExpenseCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ExpenseCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $expenseCode;

    /**
     * @var null|PartPresentationCode
     */
    #[JMS\Accessor(getter: 'getPartPresentationCode', setter: 'setPartPresentationCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PartPresentationCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PartPresentationCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $partPresentationCode;

    /**
     * @var null|ContractingSystemCode
     */
    #[JMS\Accessor(getter: 'getContractingSystemCode', setter: 'setContractingSystemCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ContractingSystemCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ContractingSystemCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $contractingSystemCode;

    /**
     * @var null|SubmissionMethodCode
     */
    #[JMS\Accessor(getter: 'getSubmissionMethodCode', setter: 'setSubmissionMethodCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SubmissionMethodCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\SubmissionMethodCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $submissionMethodCode;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getCandidateReductionConstraintIndicator', setter: 'setCandidateReductionConstraintIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('CandidateReductionConstraintIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $candidateReductionConstraintIndicator;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getGovernmentAgreementConstraintIndicator', setter: 'setGovernmentAgreementConstraintIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('GovernmentAgreementConstraintIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $governmentAgreementConstraintIndicator;

    /**
     * @var null|DocumentAvailabilityPeriod
     */
    #[JMS\Accessor(getter: 'getDocumentAvailabilityPeriod', setter: 'setDocumentAvailabilityPeriod')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DocumentAvailabilityPeriod')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\DocumentAvailabilityPeriod')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $documentAvailabilityPeriod;

    /**
     * @var null|TenderSubmissionDeadlinePeriod
     */
    #[JMS\Accessor(getter: 'getTenderSubmissionDeadlinePeriod', setter: 'setTenderSubmissionDeadlinePeriod')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TenderSubmissionDeadlinePeriod')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\TenderSubmissionDeadlinePeriod')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $tenderSubmissionDeadlinePeriod;

    /**
     * @var null|InvitationSubmissionPeriod
     */
    #[JMS\Accessor(getter: 'getInvitationSubmissionPeriod', setter: 'setInvitationSubmissionPeriod')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('InvitationSubmissionPeriod')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\InvitationSubmissionPeriod')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $invitationSubmissionPeriod;

    /**
     * @var null|ParticipationRequestReceptionPeriod
     */
    #[JMS\Accessor(getter: 'getParticipationRequestReceptionPeriod', setter: 'setParticipationRequestReceptionPeriod')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ParticipationRequestReceptionPeriod')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\ParticipationRequestReceptionPeriod')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $participationRequestReceptionPeriod;

    /**
     * @var null|array<NoticeDocumentReference>
     */
    #[JMS\Accessor(getter: 'getNoticeDocumentReference', setter: 'setNoticeDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('NoticeDocumentReference')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\NoticeDocumentReference>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'NoticeDocumentReference', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $noticeDocumentReference;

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
     * @var null|array<ProcessJustification>
     */
    #[JMS\Accessor(getter: 'getProcessJustification', setter: 'setProcessJustification')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ProcessJustification')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ProcessJustification>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ProcessJustification', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $processJustification;

    /**
     * @var null|EconomicOperatorShortList
     */
    #[JMS\Accessor(getter: 'getEconomicOperatorShortList', setter: 'setEconomicOperatorShortList')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('EconomicOperatorShortList')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\EconomicOperatorShortList')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $economicOperatorShortList;

    /**
     * @var null|array<OpenTenderEvent>
     */
    #[JMS\Accessor(getter: 'getOpenTenderEvent', setter: 'setOpenTenderEvent')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('OpenTenderEvent')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\OpenTenderEvent>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'OpenTenderEvent', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $openTenderEvent;

    /**
     * @var null|AuctionTerms
     */
    #[JMS\Accessor(getter: 'getAuctionTerms', setter: 'setAuctionTerms')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AuctionTerms')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\AuctionTerms')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $auctionTerms;

    /**
     * @var null|FrameworkAgreement
     */
    #[JMS\Accessor(getter: 'getFrameworkAgreement', setter: 'setFrameworkAgreement')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('FrameworkAgreement')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\FrameworkAgreement')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $frameworkAgreement;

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
     * @return null|OriginalContractingSystemID
     */
    public function getOriginalContractingSystemID(): ?OriginalContractingSystemID
    {
        return $this->originalContractingSystemID;
    }

    /**
     * @return OriginalContractingSystemID
     */
    public function getOriginalContractingSystemIDWithCreate(): OriginalContractingSystemID
    {
        $this->originalContractingSystemID ??= new OriginalContractingSystemID();

        return $this->originalContractingSystemID;
    }

    /**
     * @param  null|OriginalContractingSystemID $originalContractingSystemID
     * @return static
     */
    public function setOriginalContractingSystemID(
        ?OriginalContractingSystemID $originalContractingSystemID = null,
    ): static {
        $this->originalContractingSystemID = $originalContractingSystemID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetOriginalContractingSystemID(): static
    {
        $this->originalContractingSystemID = null;

        return $this;
    }

    /**
     * @return null|array<Description>
     */
    public function getDescription(): ?array
    {
        return $this->description;
    }

    /**
     * @param  null|array<Description> $description
     * @return static
     */
    public function setDescription(
        ?array $description = null
    ): static {
        $this->description = $description;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDescription(): static
    {
        $this->description = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearDescription(): static
    {
        $this->description = [];

        return $this;
    }

    /**
     * @return null|Description
     */
    public function firstDescription(): ?Description
    {
        $description = $this->description ?? [];
        $description = InvoiceSuiteArrayUtils::first($description);

        if (false === $description) {
            return null;
        }

        return $description;
    }

    /**
     * @return null|Description
     */
    public function lastDescription(): ?Description
    {
        $description = $this->description ?? [];
        $description = InvoiceSuiteArrayUtils::last($description);

        if (false === $description) {
            return null;
        }

        return $description;
    }

    /**
     * @param  Description $description
     * @return static
     */
    public function addToDescription(
        Description $description
    ): static {
        $this->description[] = $description;

        return $this;
    }

    /**
     * @return Description
     */
    public function addToDescriptionWithCreate(): Description
    {
        $this->addToDescription($description = new Description());

        return $description;
    }

    /**
     * @param  Description $description
     * @return static
     */
    public function addOnceToDescription(
        Description $description
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->description)) {
            $this->description = [];
        }

        $this->description[0] = $description;

        return $this;
    }

    /**
     * @return Description
     */
    public function addOnceToDescriptionWithCreate(): Description
    {
        if (!InvoiceSuiteArrayUtils::is($this->description)) {
            $this->description = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->description)) {
            $this->addOnceToDescription(new Description());
        }

        return $this->description[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Description): mixed $callback
     * @return static
     */
    public function forEachDescription(
        callable $callback
    ): static {
        foreach ($this->description ?? [] as $description) {
            $callback($description);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Description): mixed  $callback
     * @return array<array-key, Description>
     */
    public function filterDescriptions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->description ?? [], $callback);
    }

    /**
     * @return null|array<NegotiationDescription>
     */
    public function getNegotiationDescription(): ?array
    {
        return $this->negotiationDescription;
    }

    /**
     * @param  null|array<NegotiationDescription> $negotiationDescription
     * @return static
     */
    public function setNegotiationDescription(
        ?array $negotiationDescription = null
    ): static {
        $this->negotiationDescription = $negotiationDescription;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetNegotiationDescription(): static
    {
        $this->negotiationDescription = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearNegotiationDescription(): static
    {
        $this->negotiationDescription = [];

        return $this;
    }

    /**
     * @return null|NegotiationDescription
     */
    public function firstNegotiationDescription(): ?NegotiationDescription
    {
        $negotiationDescription = $this->negotiationDescription ?? [];
        $negotiationDescription = InvoiceSuiteArrayUtils::first($negotiationDescription);

        if (false === $negotiationDescription) {
            return null;
        }

        return $negotiationDescription;
    }

    /**
     * @return null|NegotiationDescription
     */
    public function lastNegotiationDescription(): ?NegotiationDescription
    {
        $negotiationDescription = $this->negotiationDescription ?? [];
        $negotiationDescription = InvoiceSuiteArrayUtils::last($negotiationDescription);

        if (false === $negotiationDescription) {
            return null;
        }

        return $negotiationDescription;
    }

    /**
     * @param  NegotiationDescription $negotiationDescription
     * @return static
     */
    public function addToNegotiationDescription(
        NegotiationDescription $negotiationDescription
    ): static {
        $this->negotiationDescription[] = $negotiationDescription;

        return $this;
    }

    /**
     * @return NegotiationDescription
     */
    public function addToNegotiationDescriptionWithCreate(): NegotiationDescription
    {
        $this->addToNegotiationDescription($negotiationDescription = new NegotiationDescription());

        return $negotiationDescription;
    }

    /**
     * @param  NegotiationDescription $negotiationDescription
     * @return static
     */
    public function addOnceToNegotiationDescription(
        NegotiationDescription $negotiationDescription
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->negotiationDescription)) {
            $this->negotiationDescription = [];
        }

        $this->negotiationDescription[0] = $negotiationDescription;

        return $this;
    }

    /**
     * @return NegotiationDescription
     */
    public function addOnceToNegotiationDescriptionWithCreate(): NegotiationDescription
    {
        if (!InvoiceSuiteArrayUtils::is($this->negotiationDescription)) {
            $this->negotiationDescription = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->negotiationDescription)) {
            $this->addOnceToNegotiationDescription(new NegotiationDescription());
        }

        return $this->negotiationDescription[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(NegotiationDescription): mixed $callback
     * @return static
     */
    public function forEachNegotiationDescription(
        callable $callback
    ): static {
        foreach ($this->negotiationDescription ?? [] as $negotiationDescription) {
            $callback($negotiationDescription);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(NegotiationDescription): mixed  $callback
     * @return array<array-key, NegotiationDescription>
     */
    public function filterNegotiationDescriptions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->negotiationDescription ?? [], $callback);
    }

    /**
     * @return null|ProcedureCode
     */
    public function getProcedureCode(): ?ProcedureCode
    {
        return $this->procedureCode;
    }

    /**
     * @return ProcedureCode
     */
    public function getProcedureCodeWithCreate(): ProcedureCode
    {
        $this->procedureCode ??= new ProcedureCode();

        return $this->procedureCode;
    }

    /**
     * @param  null|ProcedureCode $procedureCode
     * @return static
     */
    public function setProcedureCode(
        ?ProcedureCode $procedureCode = null
    ): static {
        $this->procedureCode = $procedureCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetProcedureCode(): static
    {
        $this->procedureCode = null;

        return $this;
    }

    /**
     * @return null|UrgencyCode
     */
    public function getUrgencyCode(): ?UrgencyCode
    {
        return $this->urgencyCode;
    }

    /**
     * @return UrgencyCode
     */
    public function getUrgencyCodeWithCreate(): UrgencyCode
    {
        $this->urgencyCode ??= new UrgencyCode();

        return $this->urgencyCode;
    }

    /**
     * @param  null|UrgencyCode $urgencyCode
     * @return static
     */
    public function setUrgencyCode(
        ?UrgencyCode $urgencyCode = null
    ): static {
        $this->urgencyCode = $urgencyCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetUrgencyCode(): static
    {
        $this->urgencyCode = null;

        return $this;
    }

    /**
     * @return null|ExpenseCode
     */
    public function getExpenseCode(): ?ExpenseCode
    {
        return $this->expenseCode;
    }

    /**
     * @return ExpenseCode
     */
    public function getExpenseCodeWithCreate(): ExpenseCode
    {
        $this->expenseCode ??= new ExpenseCode();

        return $this->expenseCode;
    }

    /**
     * @param  null|ExpenseCode $expenseCode
     * @return static
     */
    public function setExpenseCode(
        ?ExpenseCode $expenseCode = null
    ): static {
        $this->expenseCode = $expenseCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetExpenseCode(): static
    {
        $this->expenseCode = null;

        return $this;
    }

    /**
     * @return null|PartPresentationCode
     */
    public function getPartPresentationCode(): ?PartPresentationCode
    {
        return $this->partPresentationCode;
    }

    /**
     * @return PartPresentationCode
     */
    public function getPartPresentationCodeWithCreate(): PartPresentationCode
    {
        $this->partPresentationCode ??= new PartPresentationCode();

        return $this->partPresentationCode;
    }

    /**
     * @param  null|PartPresentationCode $partPresentationCode
     * @return static
     */
    public function setPartPresentationCode(
        ?PartPresentationCode $partPresentationCode = null
    ): static {
        $this->partPresentationCode = $partPresentationCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPartPresentationCode(): static
    {
        $this->partPresentationCode = null;

        return $this;
    }

    /**
     * @return null|ContractingSystemCode
     */
    public function getContractingSystemCode(): ?ContractingSystemCode
    {
        return $this->contractingSystemCode;
    }

    /**
     * @return ContractingSystemCode
     */
    public function getContractingSystemCodeWithCreate(): ContractingSystemCode
    {
        $this->contractingSystemCode ??= new ContractingSystemCode();

        return $this->contractingSystemCode;
    }

    /**
     * @param  null|ContractingSystemCode $contractingSystemCode
     * @return static
     */
    public function setContractingSystemCode(
        ?ContractingSystemCode $contractingSystemCode = null
    ): static {
        $this->contractingSystemCode = $contractingSystemCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetContractingSystemCode(): static
    {
        $this->contractingSystemCode = null;

        return $this;
    }

    /**
     * @return null|SubmissionMethodCode
     */
    public function getSubmissionMethodCode(): ?SubmissionMethodCode
    {
        return $this->submissionMethodCode;
    }

    /**
     * @return SubmissionMethodCode
     */
    public function getSubmissionMethodCodeWithCreate(): SubmissionMethodCode
    {
        $this->submissionMethodCode ??= new SubmissionMethodCode();

        return $this->submissionMethodCode;
    }

    /**
     * @param  null|SubmissionMethodCode $submissionMethodCode
     * @return static
     */
    public function setSubmissionMethodCode(
        ?SubmissionMethodCode $submissionMethodCode = null
    ): static {
        $this->submissionMethodCode = $submissionMethodCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSubmissionMethodCode(): static
    {
        $this->submissionMethodCode = null;

        return $this;
    }

    /**
     * @return null|bool
     */
    public function getCandidateReductionConstraintIndicator(): ?bool
    {
        return $this->candidateReductionConstraintIndicator;
    }

    /**
     * @param  null|bool $candidateReductionConstraintIndicator
     * @return static
     */
    public function setCandidateReductionConstraintIndicator(
        ?bool $candidateReductionConstraintIndicator = null,
    ): static {
        $this->candidateReductionConstraintIndicator = $candidateReductionConstraintIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCandidateReductionConstraintIndicator(): static
    {
        $this->candidateReductionConstraintIndicator = null;

        return $this;
    }

    /**
     * @return null|bool
     */
    public function getGovernmentAgreementConstraintIndicator(): ?bool
    {
        return $this->governmentAgreementConstraintIndicator;
    }

    /**
     * @param  null|bool $governmentAgreementConstraintIndicator
     * @return static
     */
    public function setGovernmentAgreementConstraintIndicator(
        ?bool $governmentAgreementConstraintIndicator = null,
    ): static {
        $this->governmentAgreementConstraintIndicator = $governmentAgreementConstraintIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetGovernmentAgreementConstraintIndicator(): static
    {
        $this->governmentAgreementConstraintIndicator = null;

        return $this;
    }

    /**
     * @return null|DocumentAvailabilityPeriod
     */
    public function getDocumentAvailabilityPeriod(): ?DocumentAvailabilityPeriod
    {
        return $this->documentAvailabilityPeriod;
    }

    /**
     * @return DocumentAvailabilityPeriod
     */
    public function getDocumentAvailabilityPeriodWithCreate(): DocumentAvailabilityPeriod
    {
        $this->documentAvailabilityPeriod ??= new DocumentAvailabilityPeriod();

        return $this->documentAvailabilityPeriod;
    }

    /**
     * @param  null|DocumentAvailabilityPeriod $documentAvailabilityPeriod
     * @return static
     */
    public function setDocumentAvailabilityPeriod(
        ?DocumentAvailabilityPeriod $documentAvailabilityPeriod = null,
    ): static {
        $this->documentAvailabilityPeriod = $documentAvailabilityPeriod;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDocumentAvailabilityPeriod(): static
    {
        $this->documentAvailabilityPeriod = null;

        return $this;
    }

    /**
     * @return null|TenderSubmissionDeadlinePeriod
     */
    public function getTenderSubmissionDeadlinePeriod(): ?TenderSubmissionDeadlinePeriod
    {
        return $this->tenderSubmissionDeadlinePeriod;
    }

    /**
     * @return TenderSubmissionDeadlinePeriod
     */
    public function getTenderSubmissionDeadlinePeriodWithCreate(): TenderSubmissionDeadlinePeriod
    {
        $this->tenderSubmissionDeadlinePeriod ??= new TenderSubmissionDeadlinePeriod();

        return $this->tenderSubmissionDeadlinePeriod;
    }

    /**
     * @param  null|TenderSubmissionDeadlinePeriod $tenderSubmissionDeadlinePeriod
     * @return static
     */
    public function setTenderSubmissionDeadlinePeriod(
        ?TenderSubmissionDeadlinePeriod $tenderSubmissionDeadlinePeriod = null,
    ): static {
        $this->tenderSubmissionDeadlinePeriod = $tenderSubmissionDeadlinePeriod;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTenderSubmissionDeadlinePeriod(): static
    {
        $this->tenderSubmissionDeadlinePeriod = null;

        return $this;
    }

    /**
     * @return null|InvitationSubmissionPeriod
     */
    public function getInvitationSubmissionPeriod(): ?InvitationSubmissionPeriod
    {
        return $this->invitationSubmissionPeriod;
    }

    /**
     * @return InvitationSubmissionPeriod
     */
    public function getInvitationSubmissionPeriodWithCreate(): InvitationSubmissionPeriod
    {
        $this->invitationSubmissionPeriod ??= new InvitationSubmissionPeriod();

        return $this->invitationSubmissionPeriod;
    }

    /**
     * @param  null|InvitationSubmissionPeriod $invitationSubmissionPeriod
     * @return static
     */
    public function setInvitationSubmissionPeriod(
        ?InvitationSubmissionPeriod $invitationSubmissionPeriod = null,
    ): static {
        $this->invitationSubmissionPeriod = $invitationSubmissionPeriod;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetInvitationSubmissionPeriod(): static
    {
        $this->invitationSubmissionPeriod = null;

        return $this;
    }

    /**
     * @return null|ParticipationRequestReceptionPeriod
     */
    public function getParticipationRequestReceptionPeriod(): ?ParticipationRequestReceptionPeriod
    {
        return $this->participationRequestReceptionPeriod;
    }

    /**
     * @return ParticipationRequestReceptionPeriod
     */
    public function getParticipationRequestReceptionPeriodWithCreate(): ParticipationRequestReceptionPeriod
    {
        $this->participationRequestReceptionPeriod ??= new ParticipationRequestReceptionPeriod();

        return $this->participationRequestReceptionPeriod;
    }

    /**
     * @param  null|ParticipationRequestReceptionPeriod $participationRequestReceptionPeriod
     * @return static
     */
    public function setParticipationRequestReceptionPeriod(
        ?ParticipationRequestReceptionPeriod $participationRequestReceptionPeriod = null,
    ): static {
        $this->participationRequestReceptionPeriod = $participationRequestReceptionPeriod;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetParticipationRequestReceptionPeriod(): static
    {
        $this->participationRequestReceptionPeriod = null;

        return $this;
    }

    /**
     * @return null|array<NoticeDocumentReference>
     */
    public function getNoticeDocumentReference(): ?array
    {
        return $this->noticeDocumentReference;
    }

    /**
     * @param  null|array<NoticeDocumentReference> $noticeDocumentReference
     * @return static
     */
    public function setNoticeDocumentReference(
        ?array $noticeDocumentReference = null
    ): static {
        $this->noticeDocumentReference = $noticeDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetNoticeDocumentReference(): static
    {
        $this->noticeDocumentReference = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearNoticeDocumentReference(): static
    {
        $this->noticeDocumentReference = [];

        return $this;
    }

    /**
     * @return null|NoticeDocumentReference
     */
    public function firstNoticeDocumentReference(): ?NoticeDocumentReference
    {
        $noticeDocumentReference = $this->noticeDocumentReference ?? [];
        $noticeDocumentReference = InvoiceSuiteArrayUtils::first($noticeDocumentReference);

        if (false === $noticeDocumentReference) {
            return null;
        }

        return $noticeDocumentReference;
    }

    /**
     * @return null|NoticeDocumentReference
     */
    public function lastNoticeDocumentReference(): ?NoticeDocumentReference
    {
        $noticeDocumentReference = $this->noticeDocumentReference ?? [];
        $noticeDocumentReference = InvoiceSuiteArrayUtils::last($noticeDocumentReference);

        if (false === $noticeDocumentReference) {
            return null;
        }

        return $noticeDocumentReference;
    }

    /**
     * @param  NoticeDocumentReference $noticeDocumentReference
     * @return static
     */
    public function addToNoticeDocumentReference(
        NoticeDocumentReference $noticeDocumentReference
    ): static {
        $this->noticeDocumentReference[] = $noticeDocumentReference;

        return $this;
    }

    /**
     * @return NoticeDocumentReference
     */
    public function addToNoticeDocumentReferenceWithCreate(): NoticeDocumentReference
    {
        $this->addToNoticeDocumentReference($noticeDocumentReference = new NoticeDocumentReference());

        return $noticeDocumentReference;
    }

    /**
     * @param  NoticeDocumentReference $noticeDocumentReference
     * @return static
     */
    public function addOnceToNoticeDocumentReference(
        NoticeDocumentReference $noticeDocumentReference
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->noticeDocumentReference)) {
            $this->noticeDocumentReference = [];
        }

        $this->noticeDocumentReference[0] = $noticeDocumentReference;

        return $this;
    }

    /**
     * @return NoticeDocumentReference
     */
    public function addOnceToNoticeDocumentReferenceWithCreate(): NoticeDocumentReference
    {
        if (!InvoiceSuiteArrayUtils::is($this->noticeDocumentReference)) {
            $this->noticeDocumentReference = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->noticeDocumentReference)) {
            $this->addOnceToNoticeDocumentReference(new NoticeDocumentReference());
        }

        return $this->noticeDocumentReference[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(NoticeDocumentReference): mixed $callback
     * @return static
     */
    public function forEachNoticeDocumentReference(
        callable $callback
    ): static {
        foreach ($this->noticeDocumentReference ?? [] as $noticeDocumentReference) {
            $callback($noticeDocumentReference);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(NoticeDocumentReference): mixed  $callback
     * @return array<array-key, NoticeDocumentReference>
     */
    public function filterNoticeDocumentReferences(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->noticeDocumentReference ?? [], $callback);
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
     * @return null|array<ProcessJustification>
     */
    public function getProcessJustification(): ?array
    {
        return $this->processJustification;
    }

    /**
     * @param  null|array<ProcessJustification> $processJustification
     * @return static
     */
    public function setProcessJustification(
        ?array $processJustification = null
    ): static {
        $this->processJustification = $processJustification;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetProcessJustification(): static
    {
        $this->processJustification = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearProcessJustification(): static
    {
        $this->processJustification = [];

        return $this;
    }

    /**
     * @return null|ProcessJustification
     */
    public function firstProcessJustification(): ?ProcessJustification
    {
        $processJustification = $this->processJustification ?? [];
        $processJustification = InvoiceSuiteArrayUtils::first($processJustification);

        if (false === $processJustification) {
            return null;
        }

        return $processJustification;
    }

    /**
     * @return null|ProcessJustification
     */
    public function lastProcessJustification(): ?ProcessJustification
    {
        $processJustification = $this->processJustification ?? [];
        $processJustification = InvoiceSuiteArrayUtils::last($processJustification);

        if (false === $processJustification) {
            return null;
        }

        return $processJustification;
    }

    /**
     * @param  ProcessJustification $processJustification
     * @return static
     */
    public function addToProcessJustification(
        ProcessJustification $processJustification
    ): static {
        $this->processJustification[] = $processJustification;

        return $this;
    }

    /**
     * @return ProcessJustification
     */
    public function addToProcessJustificationWithCreate(): ProcessJustification
    {
        $this->addToProcessJustification($processJustification = new ProcessJustification());

        return $processJustification;
    }

    /**
     * @param  ProcessJustification $processJustification
     * @return static
     */
    public function addOnceToProcessJustification(
        ProcessJustification $processJustification
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->processJustification)) {
            $this->processJustification = [];
        }

        $this->processJustification[0] = $processJustification;

        return $this;
    }

    /**
     * @return ProcessJustification
     */
    public function addOnceToProcessJustificationWithCreate(): ProcessJustification
    {
        if (!InvoiceSuiteArrayUtils::is($this->processJustification)) {
            $this->processJustification = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->processJustification)) {
            $this->addOnceToProcessJustification(new ProcessJustification());
        }

        return $this->processJustification[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ProcessJustification): mixed $callback
     * @return static
     */
    public function forEachProcessJustification(
        callable $callback
    ): static {
        foreach ($this->processJustification ?? [] as $processJustification) {
            $callback($processJustification);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ProcessJustification): mixed  $callback
     * @return array<array-key, ProcessJustification>
     */
    public function filterProcessJustifications(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->processJustification ?? [], $callback);
    }

    /**
     * @return null|EconomicOperatorShortList
     */
    public function getEconomicOperatorShortList(): ?EconomicOperatorShortList
    {
        return $this->economicOperatorShortList;
    }

    /**
     * @return EconomicOperatorShortList
     */
    public function getEconomicOperatorShortListWithCreate(): EconomicOperatorShortList
    {
        $this->economicOperatorShortList ??= new EconomicOperatorShortList();

        return $this->economicOperatorShortList;
    }

    /**
     * @param  null|EconomicOperatorShortList $economicOperatorShortList
     * @return static
     */
    public function setEconomicOperatorShortList(
        ?EconomicOperatorShortList $economicOperatorShortList = null
    ): static {
        $this->economicOperatorShortList = $economicOperatorShortList;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetEconomicOperatorShortList(): static
    {
        $this->economicOperatorShortList = null;

        return $this;
    }

    /**
     * @return null|array<OpenTenderEvent>
     */
    public function getOpenTenderEvent(): ?array
    {
        return $this->openTenderEvent;
    }

    /**
     * @param  null|array<OpenTenderEvent> $openTenderEvent
     * @return static
     */
    public function setOpenTenderEvent(
        ?array $openTenderEvent = null
    ): static {
        $this->openTenderEvent = $openTenderEvent;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetOpenTenderEvent(): static
    {
        $this->openTenderEvent = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearOpenTenderEvent(): static
    {
        $this->openTenderEvent = [];

        return $this;
    }

    /**
     * @return null|OpenTenderEvent
     */
    public function firstOpenTenderEvent(): ?OpenTenderEvent
    {
        $openTenderEvent = $this->openTenderEvent ?? [];
        $openTenderEvent = InvoiceSuiteArrayUtils::first($openTenderEvent);

        if (false === $openTenderEvent) {
            return null;
        }

        return $openTenderEvent;
    }

    /**
     * @return null|OpenTenderEvent
     */
    public function lastOpenTenderEvent(): ?OpenTenderEvent
    {
        $openTenderEvent = $this->openTenderEvent ?? [];
        $openTenderEvent = InvoiceSuiteArrayUtils::last($openTenderEvent);

        if (false === $openTenderEvent) {
            return null;
        }

        return $openTenderEvent;
    }

    /**
     * @param  OpenTenderEvent $openTenderEvent
     * @return static
     */
    public function addToOpenTenderEvent(
        OpenTenderEvent $openTenderEvent
    ): static {
        $this->openTenderEvent[] = $openTenderEvent;

        return $this;
    }

    /**
     * @return OpenTenderEvent
     */
    public function addToOpenTenderEventWithCreate(): OpenTenderEvent
    {
        $this->addToOpenTenderEvent($openTenderEvent = new OpenTenderEvent());

        return $openTenderEvent;
    }

    /**
     * @param  OpenTenderEvent $openTenderEvent
     * @return static
     */
    public function addOnceToOpenTenderEvent(
        OpenTenderEvent $openTenderEvent
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->openTenderEvent)) {
            $this->openTenderEvent = [];
        }

        $this->openTenderEvent[0] = $openTenderEvent;

        return $this;
    }

    /**
     * @return OpenTenderEvent
     */
    public function addOnceToOpenTenderEventWithCreate(): OpenTenderEvent
    {
        if (!InvoiceSuiteArrayUtils::is($this->openTenderEvent)) {
            $this->openTenderEvent = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->openTenderEvent)) {
            $this->addOnceToOpenTenderEvent(new OpenTenderEvent());
        }

        return $this->openTenderEvent[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(OpenTenderEvent): mixed $callback
     * @return static
     */
    public function forEachOpenTenderEvent(
        callable $callback
    ): static {
        foreach ($this->openTenderEvent ?? [] as $openTenderEvent) {
            $callback($openTenderEvent);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(OpenTenderEvent): mixed  $callback
     * @return array<array-key, OpenTenderEvent>
     */
    public function filterOpenTenderEvents(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->openTenderEvent ?? [], $callback);
    }

    /**
     * @return null|AuctionTerms
     */
    public function getAuctionTerms(): ?AuctionTerms
    {
        return $this->auctionTerms;
    }

    /**
     * @return AuctionTerms
     */
    public function getAuctionTermsWithCreate(): AuctionTerms
    {
        $this->auctionTerms ??= new AuctionTerms();

        return $this->auctionTerms;
    }

    /**
     * @param  null|AuctionTerms $auctionTerms
     * @return static
     */
    public function setAuctionTerms(
        ?AuctionTerms $auctionTerms = null
    ): static {
        $this->auctionTerms = $auctionTerms;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAuctionTerms(): static
    {
        $this->auctionTerms = null;

        return $this;
    }

    /**
     * @return null|FrameworkAgreement
     */
    public function getFrameworkAgreement(): ?FrameworkAgreement
    {
        return $this->frameworkAgreement;
    }

    /**
     * @return FrameworkAgreement
     */
    public function getFrameworkAgreementWithCreate(): FrameworkAgreement
    {
        $this->frameworkAgreement ??= new FrameworkAgreement();

        return $this->frameworkAgreement;
    }

    /**
     * @param  null|FrameworkAgreement $frameworkAgreement
     * @return static
     */
    public function setFrameworkAgreement(
        ?FrameworkAgreement $frameworkAgreement = null
    ): static {
        $this->frameworkAgreement = $frameworkAgreement;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetFrameworkAgreement(): static
    {
        $this->frameworkAgreement = null;

        return $this;
    }
}
