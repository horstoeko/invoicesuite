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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ApplicationStatusCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\CertificateType;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\OriginalJobID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PreviousJobID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ReferenceID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Remarks;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL certificate of origin application aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class CertificateOfOriginApplicationType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|ReferenceID
     */
    #[JMS\Accessor(getter: 'getReferenceID', setter: 'setReferenceID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ReferenceID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ReferenceID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $referenceID;

    /**
     * @var null|CertificateType
     */
    #[JMS\Accessor(getter: 'getCertificateType', setter: 'setCertificateType')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('CertificateType')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\CertificateType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $certificateType;

    /**
     * @var null|ApplicationStatusCode
     */
    #[JMS\Accessor(getter: 'getApplicationStatusCode', setter: 'setApplicationStatusCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ApplicationStatusCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ApplicationStatusCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $applicationStatusCode;

    /**
     * @var null|OriginalJobID
     */
    #[JMS\Accessor(getter: 'getOriginalJobID', setter: 'setOriginalJobID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('OriginalJobID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\OriginalJobID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $originalJobID;

    /**
     * @var null|PreviousJobID
     */
    #[JMS\Accessor(getter: 'getPreviousJobID', setter: 'setPreviousJobID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PreviousJobID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PreviousJobID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $previousJobID;

    /**
     * @var null|array<Remarks>
     */
    #[JMS\Accessor(getter: 'getRemarks', setter: 'setRemarks')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Remarks')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Remarks>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'Remarks', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $remarks;

    /**
     * @var null|Shipment
     */
    #[JMS\Accessor(getter: 'getShipment', setter: 'setShipment')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Shipment')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\Shipment')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $shipment;

    /**
     * @var null|array<EndorserParty>
     */
    #[JMS\Accessor(getter: 'getEndorserParty', setter: 'setEndorserParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('EndorserParty')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\EndorserParty>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'EndorserParty', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $endorserParty;

    /**
     * @var null|PreparationParty
     */
    #[JMS\Accessor(getter: 'getPreparationParty', setter: 'setPreparationParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PreparationParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\PreparationParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $preparationParty;

    /**
     * @var null|IssuerParty
     */
    #[JMS\Accessor(getter: 'getIssuerParty', setter: 'setIssuerParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('IssuerParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\IssuerParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $issuerParty;

    /**
     * @var null|ExporterParty
     */
    #[JMS\Accessor(getter: 'getExporterParty', setter: 'setExporterParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ExporterParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\ExporterParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $exporterParty;

    /**
     * @var null|ImporterParty
     */
    #[JMS\Accessor(getter: 'getImporterParty', setter: 'setImporterParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ImporterParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\ImporterParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $importerParty;

    /**
     * @var null|IssuingCountry
     */
    #[JMS\Accessor(getter: 'getIssuingCountry', setter: 'setIssuingCountry')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('IssuingCountry')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\IssuingCountry')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $issuingCountry;

    /**
     * @var null|array<DocumentDistribution>
     */
    #[JMS\Accessor(getter: 'getDocumentDistribution', setter: 'setDocumentDistribution')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DocumentDistribution')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\DocumentDistribution>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'DocumentDistribution', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $documentDistribution;

    /**
     * @var null|array<SupportingDocumentReference>
     */
    #[JMS\Accessor(getter: 'getSupportingDocumentReference', setter: 'setSupportingDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SupportingDocumentReference')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\SupportingDocumentReference>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'SupportingDocumentReference', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $supportingDocumentReference;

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
     * @return null|ReferenceID
     */
    public function getReferenceID(): ?ReferenceID
    {
        return $this->referenceID;
    }

    /**
     * @return ReferenceID
     */
    public function getReferenceIDWithCreate(): ReferenceID
    {
        $this->referenceID ??= new ReferenceID();

        return $this->referenceID;
    }

    /**
     * @param  null|ReferenceID $referenceID
     * @return static
     */
    public function setReferenceID(
        ?ReferenceID $referenceID = null
    ): static {
        $this->referenceID = $referenceID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetReferenceID(): static
    {
        $this->referenceID = null;

        return $this;
    }

    /**
     * @return null|CertificateType
     */
    public function getCertificateType(): ?CertificateType
    {
        return $this->certificateType;
    }

    /**
     * @return CertificateType
     */
    public function getCertificateTypeWithCreate(): CertificateType
    {
        $this->certificateType ??= new CertificateType();

        return $this->certificateType;
    }

    /**
     * @param  null|CertificateType $certificateType
     * @return static
     */
    public function setCertificateType(
        ?CertificateType $certificateType = null
    ): static {
        $this->certificateType = $certificateType;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCertificateType(): static
    {
        $this->certificateType = null;

        return $this;
    }

    /**
     * @return null|ApplicationStatusCode
     */
    public function getApplicationStatusCode(): ?ApplicationStatusCode
    {
        return $this->applicationStatusCode;
    }

    /**
     * @return ApplicationStatusCode
     */
    public function getApplicationStatusCodeWithCreate(): ApplicationStatusCode
    {
        $this->applicationStatusCode ??= new ApplicationStatusCode();

        return $this->applicationStatusCode;
    }

    /**
     * @param  null|ApplicationStatusCode $applicationStatusCode
     * @return static
     */
    public function setApplicationStatusCode(
        ?ApplicationStatusCode $applicationStatusCode = null
    ): static {
        $this->applicationStatusCode = $applicationStatusCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetApplicationStatusCode(): static
    {
        $this->applicationStatusCode = null;

        return $this;
    }

    /**
     * @return null|OriginalJobID
     */
    public function getOriginalJobID(): ?OriginalJobID
    {
        return $this->originalJobID;
    }

    /**
     * @return OriginalJobID
     */
    public function getOriginalJobIDWithCreate(): OriginalJobID
    {
        $this->originalJobID ??= new OriginalJobID();

        return $this->originalJobID;
    }

    /**
     * @param  null|OriginalJobID $originalJobID
     * @return static
     */
    public function setOriginalJobID(
        ?OriginalJobID $originalJobID = null
    ): static {
        $this->originalJobID = $originalJobID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetOriginalJobID(): static
    {
        $this->originalJobID = null;

        return $this;
    }

    /**
     * @return null|PreviousJobID
     */
    public function getPreviousJobID(): ?PreviousJobID
    {
        return $this->previousJobID;
    }

    /**
     * @return PreviousJobID
     */
    public function getPreviousJobIDWithCreate(): PreviousJobID
    {
        $this->previousJobID ??= new PreviousJobID();

        return $this->previousJobID;
    }

    /**
     * @param  null|PreviousJobID $previousJobID
     * @return static
     */
    public function setPreviousJobID(
        ?PreviousJobID $previousJobID = null
    ): static {
        $this->previousJobID = $previousJobID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPreviousJobID(): static
    {
        $this->previousJobID = null;

        return $this;
    }

    /**
     * @return null|array<Remarks>
     */
    public function getRemarks(): ?array
    {
        return $this->remarks;
    }

    /**
     * @param  null|array<Remarks> $remarks
     * @return static
     */
    public function setRemarks(
        ?array $remarks = null
    ): static {
        $this->remarks = $remarks;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRemarks(): static
    {
        $this->remarks = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearRemarks(): static
    {
        $this->remarks = [];

        return $this;
    }

    /**
     * @return null|Remarks
     */
    public function firstRemarks(): ?Remarks
    {
        $remarks = $this->remarks ?? [];
        $remarks = InvoiceSuiteArrayUtils::first($remarks);

        if (false === $remarks) {
            return null;
        }

        return $remarks;
    }

    /**
     * @return null|Remarks
     */
    public function lastRemarks(): ?Remarks
    {
        $remarks = $this->remarks ?? [];
        $remarks = InvoiceSuiteArrayUtils::last($remarks);

        if (false === $remarks) {
            return null;
        }

        return $remarks;
    }

    /**
     * @param  Remarks $remarks
     * @return static
     */
    public function addToRemarks(
        Remarks $remarks
    ): static {
        $this->remarks[] = $remarks;

        return $this;
    }

    /**
     * @return Remarks
     */
    public function addToRemarksWithCreate(): Remarks
    {
        $this->addToRemarks($remarks = new Remarks());

        return $remarks;
    }

    /**
     * @param  Remarks $remarks
     * @return static
     */
    public function addOnceToRemarks(
        Remarks $remarks
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->remarks)) {
            $this->remarks = [];
        }

        $this->remarks[0] = $remarks;

        return $this;
    }

    /**
     * @return Remarks
     */
    public function addOnceToRemarksWithCreate(): Remarks
    {
        if (!InvoiceSuiteArrayUtils::is($this->remarks)) {
            $this->remarks = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->remarks)) {
            $this->addOnceToRemarks(new Remarks());
        }

        return $this->remarks[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Remarks): mixed $callback
     * @return static
     */
    public function forEachRemarks(
        callable $callback
    ): static {
        foreach ($this->remarks ?? [] as $remark) {
            $callback($remark);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Remarks): mixed  $callback
     * @return array<array-key, Remarks>
     */
    public function filterRemarks(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->remarks ?? [], $callback);
    }

    /**
     * @return null|Shipment
     */
    public function getShipment(): ?Shipment
    {
        return $this->shipment;
    }

    /**
     * @return Shipment
     */
    public function getShipmentWithCreate(): Shipment
    {
        $this->shipment ??= new Shipment();

        return $this->shipment;
    }

    /**
     * @param  null|Shipment $shipment
     * @return static
     */
    public function setShipment(
        ?Shipment $shipment = null
    ): static {
        $this->shipment = $shipment;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetShipment(): static
    {
        $this->shipment = null;

        return $this;
    }

    /**
     * @return null|array<EndorserParty>
     */
    public function getEndorserParty(): ?array
    {
        return $this->endorserParty;
    }

    /**
     * @param  null|array<EndorserParty> $endorserParty
     * @return static
     */
    public function setEndorserParty(
        ?array $endorserParty = null
    ): static {
        $this->endorserParty = $endorserParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetEndorserParty(): static
    {
        $this->endorserParty = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearEndorserParty(): static
    {
        $this->endorserParty = [];

        return $this;
    }

    /**
     * @return null|EndorserParty
     */
    public function firstEndorserParty(): ?EndorserParty
    {
        $endorserParty = $this->endorserParty ?? [];
        $endorserParty = InvoiceSuiteArrayUtils::first($endorserParty);

        if (false === $endorserParty) {
            return null;
        }

        return $endorserParty;
    }

    /**
     * @return null|EndorserParty
     */
    public function lastEndorserParty(): ?EndorserParty
    {
        $endorserParty = $this->endorserParty ?? [];
        $endorserParty = InvoiceSuiteArrayUtils::last($endorserParty);

        if (false === $endorserParty) {
            return null;
        }

        return $endorserParty;
    }

    /**
     * @param  EndorserParty $endorserParty
     * @return static
     */
    public function addToEndorserParty(
        EndorserParty $endorserParty
    ): static {
        $this->endorserParty[] = $endorserParty;

        return $this;
    }

    /**
     * @return EndorserParty
     */
    public function addToEndorserPartyWithCreate(): EndorserParty
    {
        $this->addToEndorserParty($endorserParty = new EndorserParty());

        return $endorserParty;
    }

    /**
     * @param  EndorserParty $endorserParty
     * @return static
     */
    public function addOnceToEndorserParty(
        EndorserParty $endorserParty
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->endorserParty)) {
            $this->endorserParty = [];
        }

        $this->endorserParty[0] = $endorserParty;

        return $this;
    }

    /**
     * @return EndorserParty
     */
    public function addOnceToEndorserPartyWithCreate(): EndorserParty
    {
        if (!InvoiceSuiteArrayUtils::is($this->endorserParty)) {
            $this->endorserParty = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->endorserParty)) {
            $this->addOnceToEndorserParty(new EndorserParty());
        }

        return $this->endorserParty[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(EndorserParty): mixed $callback
     * @return static
     */
    public function forEachEndorserParty(
        callable $callback
    ): static {
        foreach ($this->endorserParty ?? [] as $endorserParty) {
            $callback($endorserParty);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(EndorserParty): mixed  $callback
     * @return array<array-key, EndorserParty>
     */
    public function filterEndorserParties(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->endorserParty ?? [], $callback);
    }

    /**
     * @return null|PreparationParty
     */
    public function getPreparationParty(): ?PreparationParty
    {
        return $this->preparationParty;
    }

    /**
     * @return PreparationParty
     */
    public function getPreparationPartyWithCreate(): PreparationParty
    {
        $this->preparationParty ??= new PreparationParty();

        return $this->preparationParty;
    }

    /**
     * @param  null|PreparationParty $preparationParty
     * @return static
     */
    public function setPreparationParty(
        ?PreparationParty $preparationParty = null
    ): static {
        $this->preparationParty = $preparationParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPreparationParty(): static
    {
        $this->preparationParty = null;

        return $this;
    }

    /**
     * @return null|IssuerParty
     */
    public function getIssuerParty(): ?IssuerParty
    {
        return $this->issuerParty;
    }

    /**
     * @return IssuerParty
     */
    public function getIssuerPartyWithCreate(): IssuerParty
    {
        $this->issuerParty ??= new IssuerParty();

        return $this->issuerParty;
    }

    /**
     * @param  null|IssuerParty $issuerParty
     * @return static
     */
    public function setIssuerParty(
        ?IssuerParty $issuerParty = null
    ): static {
        $this->issuerParty = $issuerParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetIssuerParty(): static
    {
        $this->issuerParty = null;

        return $this;
    }

    /**
     * @return null|ExporterParty
     */
    public function getExporterParty(): ?ExporterParty
    {
        return $this->exporterParty;
    }

    /**
     * @return ExporterParty
     */
    public function getExporterPartyWithCreate(): ExporterParty
    {
        $this->exporterParty ??= new ExporterParty();

        return $this->exporterParty;
    }

    /**
     * @param  null|ExporterParty $exporterParty
     * @return static
     */
    public function setExporterParty(
        ?ExporterParty $exporterParty = null
    ): static {
        $this->exporterParty = $exporterParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetExporterParty(): static
    {
        $this->exporterParty = null;

        return $this;
    }

    /**
     * @return null|ImporterParty
     */
    public function getImporterParty(): ?ImporterParty
    {
        return $this->importerParty;
    }

    /**
     * @return ImporterParty
     */
    public function getImporterPartyWithCreate(): ImporterParty
    {
        $this->importerParty ??= new ImporterParty();

        return $this->importerParty;
    }

    /**
     * @param  null|ImporterParty $importerParty
     * @return static
     */
    public function setImporterParty(
        ?ImporterParty $importerParty = null
    ): static {
        $this->importerParty = $importerParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetImporterParty(): static
    {
        $this->importerParty = null;

        return $this;
    }

    /**
     * @return null|IssuingCountry
     */
    public function getIssuingCountry(): ?IssuingCountry
    {
        return $this->issuingCountry;
    }

    /**
     * @return IssuingCountry
     */
    public function getIssuingCountryWithCreate(): IssuingCountry
    {
        $this->issuingCountry ??= new IssuingCountry();

        return $this->issuingCountry;
    }

    /**
     * @param  null|IssuingCountry $issuingCountry
     * @return static
     */
    public function setIssuingCountry(
        ?IssuingCountry $issuingCountry = null
    ): static {
        $this->issuingCountry = $issuingCountry;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetIssuingCountry(): static
    {
        $this->issuingCountry = null;

        return $this;
    }

    /**
     * @return null|array<DocumentDistribution>
     */
    public function getDocumentDistribution(): ?array
    {
        return $this->documentDistribution;
    }

    /**
     * @param  null|array<DocumentDistribution> $documentDistribution
     * @return static
     */
    public function setDocumentDistribution(
        ?array $documentDistribution = null
    ): static {
        $this->documentDistribution = $documentDistribution;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDocumentDistribution(): static
    {
        $this->documentDistribution = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearDocumentDistribution(): static
    {
        $this->documentDistribution = [];

        return $this;
    }

    /**
     * @return null|DocumentDistribution
     */
    public function firstDocumentDistribution(): ?DocumentDistribution
    {
        $documentDistribution = $this->documentDistribution ?? [];
        $documentDistribution = InvoiceSuiteArrayUtils::first($documentDistribution);

        if (false === $documentDistribution) {
            return null;
        }

        return $documentDistribution;
    }

    /**
     * @return null|DocumentDistribution
     */
    public function lastDocumentDistribution(): ?DocumentDistribution
    {
        $documentDistribution = $this->documentDistribution ?? [];
        $documentDistribution = InvoiceSuiteArrayUtils::last($documentDistribution);

        if (false === $documentDistribution) {
            return null;
        }

        return $documentDistribution;
    }

    /**
     * @param  DocumentDistribution $documentDistribution
     * @return static
     */
    public function addToDocumentDistribution(
        DocumentDistribution $documentDistribution
    ): static {
        $this->documentDistribution[] = $documentDistribution;

        return $this;
    }

    /**
     * @return DocumentDistribution
     */
    public function addToDocumentDistributionWithCreate(): DocumentDistribution
    {
        $this->addToDocumentDistribution($documentDistribution = new DocumentDistribution());

        return $documentDistribution;
    }

    /**
     * @param  DocumentDistribution $documentDistribution
     * @return static
     */
    public function addOnceToDocumentDistribution(
        DocumentDistribution $documentDistribution
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->documentDistribution)) {
            $this->documentDistribution = [];
        }

        $this->documentDistribution[0] = $documentDistribution;

        return $this;
    }

    /**
     * @return DocumentDistribution
     */
    public function addOnceToDocumentDistributionWithCreate(): DocumentDistribution
    {
        if (!InvoiceSuiteArrayUtils::is($this->documentDistribution)) {
            $this->documentDistribution = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->documentDistribution)) {
            $this->addOnceToDocumentDistribution(new DocumentDistribution());
        }

        return $this->documentDistribution[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(DocumentDistribution): mixed $callback
     * @return static
     */
    public function forEachDocumentDistribution(
        callable $callback
    ): static {
        foreach ($this->documentDistribution ?? [] as $documentDistribution) {
            $callback($documentDistribution);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(DocumentDistribution): mixed  $callback
     * @return array<array-key, DocumentDistribution>
     */
    public function filterDocumentDistributions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->documentDistribution ?? [], $callback);
    }

    /**
     * @return null|array<SupportingDocumentReference>
     */
    public function getSupportingDocumentReference(): ?array
    {
        return $this->supportingDocumentReference;
    }

    /**
     * @param  null|array<SupportingDocumentReference> $supportingDocumentReference
     * @return static
     */
    public function setSupportingDocumentReference(
        ?array $supportingDocumentReference = null
    ): static {
        $this->supportingDocumentReference = $supportingDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSupportingDocumentReference(): static
    {
        $this->supportingDocumentReference = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearSupportingDocumentReference(): static
    {
        $this->supportingDocumentReference = [];

        return $this;
    }

    /**
     * @return null|SupportingDocumentReference
     */
    public function firstSupportingDocumentReference(): ?SupportingDocumentReference
    {
        $supportingDocumentReference = $this->supportingDocumentReference ?? [];
        $supportingDocumentReference = InvoiceSuiteArrayUtils::first($supportingDocumentReference);

        if (false === $supportingDocumentReference) {
            return null;
        }

        return $supportingDocumentReference;
    }

    /**
     * @return null|SupportingDocumentReference
     */
    public function lastSupportingDocumentReference(): ?SupportingDocumentReference
    {
        $supportingDocumentReference = $this->supportingDocumentReference ?? [];
        $supportingDocumentReference = InvoiceSuiteArrayUtils::last($supportingDocumentReference);

        if (false === $supportingDocumentReference) {
            return null;
        }

        return $supportingDocumentReference;
    }

    /**
     * @param  SupportingDocumentReference $supportingDocumentReference
     * @return static
     */
    public function addToSupportingDocumentReference(
        SupportingDocumentReference $supportingDocumentReference
    ): static {
        $this->supportingDocumentReference[] = $supportingDocumentReference;

        return $this;
    }

    /**
     * @return SupportingDocumentReference
     */
    public function addToSupportingDocumentReferenceWithCreate(): SupportingDocumentReference
    {
        $this->addToSupportingDocumentReference($supportingDocumentReference = new SupportingDocumentReference());

        return $supportingDocumentReference;
    }

    /**
     * @param  SupportingDocumentReference $supportingDocumentReference
     * @return static
     */
    public function addOnceToSupportingDocumentReference(
        SupportingDocumentReference $supportingDocumentReference,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->supportingDocumentReference)) {
            $this->supportingDocumentReference = [];
        }

        $this->supportingDocumentReference[0] = $supportingDocumentReference;

        return $this;
    }

    /**
     * @return SupportingDocumentReference
     */
    public function addOnceToSupportingDocumentReferenceWithCreate(): SupportingDocumentReference
    {
        if (!InvoiceSuiteArrayUtils::is($this->supportingDocumentReference)) {
            $this->supportingDocumentReference = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->supportingDocumentReference)) {
            $this->addOnceToSupportingDocumentReference(new SupportingDocumentReference());
        }

        return $this->supportingDocumentReference[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(SupportingDocumentReference): mixed $callback
     * @return static
     */
    public function forEachSupportingDocumentReference(
        callable $callback
    ): static {
        foreach ($this->supportingDocumentReference ?? [] as $supportingDocumentReference) {
            $callback($supportingDocumentReference);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(SupportingDocumentReference): mixed  $callback
     * @return array<array-key, SupportingDocumentReference>
     */
    public function filterSupportingDocumentReferences(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->supportingDocumentReference ?? [], $callback);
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
}
