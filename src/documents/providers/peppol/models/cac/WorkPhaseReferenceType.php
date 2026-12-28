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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ProgressPercent;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\WorkPhase;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\WorkPhaseCode;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL work phase reference aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class WorkPhaseReferenceType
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
     * @var null|WorkPhaseCode
     */
    #[JMS\Accessor(getter: 'getWorkPhaseCode', setter: 'setWorkPhaseCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('WorkPhaseCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\WorkPhaseCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $workPhaseCode;

    /**
     * @var null|array<WorkPhase>
     */
    #[JMS\Accessor(getter: 'getWorkPhase', setter: 'setWorkPhase')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('WorkPhase')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\WorkPhase>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'WorkPhase', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $workPhase;

    /**
     * @var null|ProgressPercent
     */
    #[JMS\Accessor(getter: 'getProgressPercent', setter: 'setProgressPercent')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ProgressPercent')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ProgressPercent')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $progressPercent;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getStartDate', setter: 'setStartDate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('StartDate')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $startDate;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getEndDate', setter: 'setEndDate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('EndDate')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $endDate;

    /**
     * @var null|array<WorkOrderDocumentReference>
     */
    #[JMS\Accessor(getter: 'getWorkOrderDocumentReference', setter: 'setWorkOrderDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('WorkOrderDocumentReference')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\WorkOrderDocumentReference>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'WorkOrderDocumentReference', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $workOrderDocumentReference;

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
     * @return null|WorkPhaseCode
     */
    public function getWorkPhaseCode(): ?WorkPhaseCode
    {
        return $this->workPhaseCode;
    }

    /**
     * @return WorkPhaseCode
     */
    public function getWorkPhaseCodeWithCreate(): WorkPhaseCode
    {
        $this->workPhaseCode ??= new WorkPhaseCode();

        return $this->workPhaseCode;
    }

    /**
     * @param  null|WorkPhaseCode $workPhaseCode
     * @return static
     */
    public function setWorkPhaseCode(
        ?WorkPhaseCode $workPhaseCode = null
    ): static {
        $this->workPhaseCode = $workPhaseCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetWorkPhaseCode(): static
    {
        $this->workPhaseCode = null;

        return $this;
    }

    /**
     * @return null|array<WorkPhase>
     */
    public function getWorkPhase(): ?array
    {
        return $this->workPhase;
    }

    /**
     * @param  null|array<WorkPhase> $workPhase
     * @return static
     */
    public function setWorkPhase(
        ?array $workPhase = null
    ): static {
        $this->workPhase = $workPhase;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetWorkPhase(): static
    {
        $this->workPhase = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearWorkPhase(): static
    {
        $this->workPhase = [];

        return $this;
    }

    /**
     * @return null|WorkPhase
     */
    public function firstWorkPhase(): ?WorkPhase
    {
        $workPhase = $this->workPhase ?? [];
        $workPhase = InvoiceSuiteArrayUtils::first($workPhase);

        if (false === $workPhase) {
            return null;
        }

        return $workPhase;
    }

    /**
     * @return null|WorkPhase
     */
    public function lastWorkPhase(): ?WorkPhase
    {
        $workPhase = $this->workPhase ?? [];
        $workPhase = InvoiceSuiteArrayUtils::last($workPhase);

        if (false === $workPhase) {
            return null;
        }

        return $workPhase;
    }

    /**
     * @param  WorkPhase $workPhase
     * @return static
     */
    public function addToWorkPhase(
        WorkPhase $workPhase
    ): static {
        $this->workPhase[] = $workPhase;

        return $this;
    }

    /**
     * @return WorkPhase
     */
    public function addToWorkPhaseWithCreate(): WorkPhase
    {
        $this->addToWorkPhase($workPhase = new WorkPhase());

        return $workPhase;
    }

    /**
     * @param  WorkPhase $workPhase
     * @return static
     */
    public function addOnceToWorkPhase(
        WorkPhase $workPhase
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->workPhase)) {
            $this->workPhase = [];
        }

        $this->workPhase[0] = $workPhase;

        return $this;
    }

    /**
     * @return WorkPhase
     */
    public function addOnceToWorkPhaseWithCreate(): WorkPhase
    {
        if (!InvoiceSuiteArrayUtils::is($this->workPhase)) {
            $this->workPhase = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->workPhase)) {
            $this->addOnceToWorkPhase(new WorkPhase());
        }

        return $this->workPhase[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(WorkPhase): mixed $callback
     * @return static
     */
    public function forEachWorkPhase(
        callable $callback
    ): static {
        foreach ($this->workPhase ?? [] as $workPhase) {
            $callback($workPhase);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(WorkPhase): mixed  $callback
     * @return array<array-key, WorkPhase>
     */
    public function filterWorkPhases(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->workPhase ?? [], $callback);
    }

    /**
     * @return null|ProgressPercent
     */
    public function getProgressPercent(): ?ProgressPercent
    {
        return $this->progressPercent;
    }

    /**
     * @return ProgressPercent
     */
    public function getProgressPercentWithCreate(): ProgressPercent
    {
        $this->progressPercent ??= new ProgressPercent();

        return $this->progressPercent;
    }

    /**
     * @param  null|ProgressPercent $progressPercent
     * @return static
     */
    public function setProgressPercent(
        ?ProgressPercent $progressPercent = null
    ): static {
        $this->progressPercent = $progressPercent;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetProgressPercent(): static
    {
        $this->progressPercent = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getStartDate(): ?DateTimeInterface
    {
        return $this->startDate;
    }

    /**
     * @param  null|DateTimeInterface $startDate
     * @return static
     */
    public function setStartDate(
        ?DateTimeInterface $startDate = null
    ): static {
        $this->startDate = $startDate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetStartDate(): static
    {
        $this->startDate = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getEndDate(): ?DateTimeInterface
    {
        return $this->endDate;
    }

    /**
     * @param  null|DateTimeInterface $endDate
     * @return static
     */
    public function setEndDate(
        ?DateTimeInterface $endDate = null
    ): static {
        $this->endDate = $endDate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetEndDate(): static
    {
        $this->endDate = null;

        return $this;
    }

    /**
     * @return null|array<WorkOrderDocumentReference>
     */
    public function getWorkOrderDocumentReference(): ?array
    {
        return $this->workOrderDocumentReference;
    }

    /**
     * @param  null|array<WorkOrderDocumentReference> $workOrderDocumentReference
     * @return static
     */
    public function setWorkOrderDocumentReference(
        ?array $workOrderDocumentReference = null
    ): static {
        $this->workOrderDocumentReference = $workOrderDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetWorkOrderDocumentReference(): static
    {
        $this->workOrderDocumentReference = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearWorkOrderDocumentReference(): static
    {
        $this->workOrderDocumentReference = [];

        return $this;
    }

    /**
     * @return null|WorkOrderDocumentReference
     */
    public function firstWorkOrderDocumentReference(): ?WorkOrderDocumentReference
    {
        $workOrderDocumentReference = $this->workOrderDocumentReference ?? [];
        $workOrderDocumentReference = InvoiceSuiteArrayUtils::first($workOrderDocumentReference);

        if (false === $workOrderDocumentReference) {
            return null;
        }

        return $workOrderDocumentReference;
    }

    /**
     * @return null|WorkOrderDocumentReference
     */
    public function lastWorkOrderDocumentReference(): ?WorkOrderDocumentReference
    {
        $workOrderDocumentReference = $this->workOrderDocumentReference ?? [];
        $workOrderDocumentReference = InvoiceSuiteArrayUtils::last($workOrderDocumentReference);

        if (false === $workOrderDocumentReference) {
            return null;
        }

        return $workOrderDocumentReference;
    }

    /**
     * @param  WorkOrderDocumentReference $workOrderDocumentReference
     * @return static
     */
    public function addToWorkOrderDocumentReference(
        WorkOrderDocumentReference $workOrderDocumentReference
    ): static {
        $this->workOrderDocumentReference[] = $workOrderDocumentReference;

        return $this;
    }

    /**
     * @return WorkOrderDocumentReference
     */
    public function addToWorkOrderDocumentReferenceWithCreate(): WorkOrderDocumentReference
    {
        $this->addToWorkOrderDocumentReference($workOrderDocumentReference = new WorkOrderDocumentReference());

        return $workOrderDocumentReference;
    }

    /**
     * @param  WorkOrderDocumentReference $workOrderDocumentReference
     * @return static
     */
    public function addOnceToWorkOrderDocumentReference(
        WorkOrderDocumentReference $workOrderDocumentReference
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->workOrderDocumentReference)) {
            $this->workOrderDocumentReference = [];
        }

        $this->workOrderDocumentReference[0] = $workOrderDocumentReference;

        return $this;
    }

    /**
     * @return WorkOrderDocumentReference
     */
    public function addOnceToWorkOrderDocumentReferenceWithCreate(): WorkOrderDocumentReference
    {
        if (!InvoiceSuiteArrayUtils::is($this->workOrderDocumentReference)) {
            $this->workOrderDocumentReference = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->workOrderDocumentReference)) {
            $this->addOnceToWorkOrderDocumentReference(new WorkOrderDocumentReference());
        }

        return $this->workOrderDocumentReference[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(WorkOrderDocumentReference): mixed $callback
     * @return static
     */
    public function forEachWorkOrderDocumentReference(
        callable $callback
    ): static {
        foreach ($this->workOrderDocumentReference ?? [] as $workOrderDocumentReference) {
            $callback($workOrderDocumentReference);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(WorkOrderDocumentReference): mixed  $callback
     * @return array<array-key, WorkOrderDocumentReference>
     */
    public function filterWorkOrderDocumentReferences(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->workOrderDocumentReference ?? [], $callback);
    }
}
