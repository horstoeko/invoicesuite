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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\UUID;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL project reference aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class ProjectReferenceType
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
     * @var null|array<WorkPhaseReference>
     */
    #[JMS\Accessor(getter: 'getWorkPhaseReference', setter: 'setWorkPhaseReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('WorkPhaseReference')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\WorkPhaseReference>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'WorkPhaseReference', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $workPhaseReference;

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
     * @return null|array<WorkPhaseReference>
     */
    public function getWorkPhaseReference(): ?array
    {
        return $this->workPhaseReference;
    }

    /**
     * @param  null|array<WorkPhaseReference> $workPhaseReference
     * @return static
     */
    public function setWorkPhaseReference(
        ?array $workPhaseReference = null
    ): static {
        $this->workPhaseReference = $workPhaseReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetWorkPhaseReference(): static
    {
        $this->workPhaseReference = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearWorkPhaseReference(): static
    {
        $this->workPhaseReference = [];

        return $this;
    }

    /**
     * @return null|WorkPhaseReference
     */
    public function firstWorkPhaseReference(): ?WorkPhaseReference
    {
        $workPhaseReference = $this->workPhaseReference ?? [];
        $workPhaseReference = InvoiceSuiteArrayUtils::first($workPhaseReference);

        if (false === $workPhaseReference) {
            return null;
        }

        return $workPhaseReference;
    }

    /**
     * @return null|WorkPhaseReference
     */
    public function lastWorkPhaseReference(): ?WorkPhaseReference
    {
        $workPhaseReference = $this->workPhaseReference ?? [];
        $workPhaseReference = InvoiceSuiteArrayUtils::last($workPhaseReference);

        if (false === $workPhaseReference) {
            return null;
        }

        return $workPhaseReference;
    }

    /**
     * @param  WorkPhaseReference $workPhaseReference
     * @return static
     */
    public function addToWorkPhaseReference(
        WorkPhaseReference $workPhaseReference
    ): static {
        $this->workPhaseReference[] = $workPhaseReference;

        return $this;
    }

    /**
     * @return WorkPhaseReference
     */
    public function addToWorkPhaseReferenceWithCreate(): WorkPhaseReference
    {
        $this->addToWorkPhaseReference($workPhaseReference = new WorkPhaseReference());

        return $workPhaseReference;
    }

    /**
     * @param  WorkPhaseReference $workPhaseReference
     * @return static
     */
    public function addOnceToWorkPhaseReference(
        WorkPhaseReference $workPhaseReference
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->workPhaseReference)) {
            $this->workPhaseReference = [];
        }

        $this->workPhaseReference[0] = $workPhaseReference;

        return $this;
    }

    /**
     * @return WorkPhaseReference
     */
    public function addOnceToWorkPhaseReferenceWithCreate(): WorkPhaseReference
    {
        if (!InvoiceSuiteArrayUtils::is($this->workPhaseReference)) {
            $this->workPhaseReference = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->workPhaseReference)) {
            $this->addOnceToWorkPhaseReference(new WorkPhaseReference());
        }

        return $this->workPhaseReference[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(WorkPhaseReference): mixed $callback
     * @return static
     */
    public function forEachWorkPhaseReference(
        callable $callback
    ): static {
        foreach ($this->workPhaseReference ?? [] as $workPhaseReference) {
            $callback($workPhaseReference);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(WorkPhaseReference): mixed  $callback
     * @return array<array-key, WorkPhaseReference>
     */
    public function filterWorkPhaseReferences(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->workPhaseReference ?? [], $callback);
    }
}
