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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Instructions;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ReleaseID;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL despatch aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class DespatchType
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
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getRequestedDespatchDate', setter: 'setRequestedDespatchDate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('RequestedDespatchDate')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $requestedDespatchDate;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getRequestedDespatchTime', setter: 'setRequestedDespatchTime')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('RequestedDespatchTime')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Time')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $requestedDespatchTime;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getEstimatedDespatchDate', setter: 'setEstimatedDespatchDate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('EstimatedDespatchDate')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $estimatedDespatchDate;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getEstimatedDespatchTime', setter: 'setEstimatedDespatchTime')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('EstimatedDespatchTime')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Time')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $estimatedDespatchTime;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getActualDespatchDate', setter: 'setActualDespatchDate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ActualDespatchDate')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $actualDespatchDate;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getActualDespatchTime', setter: 'setActualDespatchTime')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ActualDespatchTime')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Time')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $actualDespatchTime;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getGuaranteedDespatchDate', setter: 'setGuaranteedDespatchDate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('GuaranteedDespatchDate')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $guaranteedDespatchDate;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getGuaranteedDespatchTime', setter: 'setGuaranteedDespatchTime')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('GuaranteedDespatchTime')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Time')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $guaranteedDespatchTime;

    /**
     * @var null|ReleaseID
     */
    #[JMS\Accessor(getter: 'getReleaseID', setter: 'setReleaseID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ReleaseID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ReleaseID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $releaseID;

    /**
     * @var null|array<Instructions>
     */
    #[JMS\Accessor(getter: 'getInstructions', setter: 'setInstructions')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Instructions')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Instructions>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'Instructions', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $instructions;

    /**
     * @var null|DespatchAddress
     */
    #[JMS\Accessor(getter: 'getDespatchAddress', setter: 'setDespatchAddress')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DespatchAddress')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\DespatchAddress')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $despatchAddress;

    /**
     * @var null|DespatchLocation
     */
    #[JMS\Accessor(getter: 'getDespatchLocation', setter: 'setDespatchLocation')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DespatchLocation')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\DespatchLocation')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $despatchLocation;

    /**
     * @var null|DespatchParty
     */
    #[JMS\Accessor(getter: 'getDespatchParty', setter: 'setDespatchParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DespatchParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\DespatchParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $despatchParty;

    /**
     * @var null|CarrierParty
     */
    #[JMS\Accessor(getter: 'getCarrierParty', setter: 'setCarrierParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('CarrierParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\CarrierParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $carrierParty;

    /**
     * @var null|array<NotifyParty>
     */
    #[JMS\Accessor(getter: 'getNotifyParty', setter: 'setNotifyParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('NotifyParty')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\NotifyParty>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'NotifyParty', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $notifyParty;

    /**
     * @var null|Contact
     */
    #[JMS\Accessor(getter: 'getContact', setter: 'setContact')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Contact')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\Contact')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $contact;

    /**
     * @var null|EstimatedDespatchPeriod
     */
    #[JMS\Accessor(getter: 'getEstimatedDespatchPeriod', setter: 'setEstimatedDespatchPeriod')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('EstimatedDespatchPeriod')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\EstimatedDespatchPeriod')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $estimatedDespatchPeriod;

    /**
     * @var null|RequestedDespatchPeriod
     */
    #[JMS\Accessor(getter: 'getRequestedDespatchPeriod', setter: 'setRequestedDespatchPeriod')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('RequestedDespatchPeriod')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\RequestedDespatchPeriod')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $requestedDespatchPeriod;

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
     * @return null|DateTimeInterface
     */
    public function getRequestedDespatchDate(): ?DateTimeInterface
    {
        return $this->requestedDespatchDate;
    }

    /**
     * @param  null|DateTimeInterface $requestedDespatchDate
     * @return static
     */
    public function setRequestedDespatchDate(
        ?DateTimeInterface $requestedDespatchDate = null
    ): static {
        $this->requestedDespatchDate = $requestedDespatchDate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRequestedDespatchDate(): static
    {
        $this->requestedDespatchDate = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getRequestedDespatchTime(): ?DateTimeInterface
    {
        return $this->requestedDespatchTime;
    }

    /**
     * @param  null|DateTimeInterface $requestedDespatchTime
     * @return static
     */
    public function setRequestedDespatchTime(
        ?DateTimeInterface $requestedDespatchTime = null
    ): static {
        $this->requestedDespatchTime = $requestedDespatchTime;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRequestedDespatchTime(): static
    {
        $this->requestedDespatchTime = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getEstimatedDespatchDate(): ?DateTimeInterface
    {
        return $this->estimatedDespatchDate;
    }

    /**
     * @param  null|DateTimeInterface $estimatedDespatchDate
     * @return static
     */
    public function setEstimatedDespatchDate(
        ?DateTimeInterface $estimatedDespatchDate = null
    ): static {
        $this->estimatedDespatchDate = $estimatedDespatchDate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetEstimatedDespatchDate(): static
    {
        $this->estimatedDespatchDate = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getEstimatedDespatchTime(): ?DateTimeInterface
    {
        return $this->estimatedDespatchTime;
    }

    /**
     * @param  null|DateTimeInterface $estimatedDespatchTime
     * @return static
     */
    public function setEstimatedDespatchTime(
        ?DateTimeInterface $estimatedDespatchTime = null
    ): static {
        $this->estimatedDespatchTime = $estimatedDespatchTime;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetEstimatedDespatchTime(): static
    {
        $this->estimatedDespatchTime = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getActualDespatchDate(): ?DateTimeInterface
    {
        return $this->actualDespatchDate;
    }

    /**
     * @param  null|DateTimeInterface $actualDespatchDate
     * @return static
     */
    public function setActualDespatchDate(
        ?DateTimeInterface $actualDespatchDate = null
    ): static {
        $this->actualDespatchDate = $actualDespatchDate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetActualDespatchDate(): static
    {
        $this->actualDespatchDate = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getActualDespatchTime(): ?DateTimeInterface
    {
        return $this->actualDespatchTime;
    }

    /**
     * @param  null|DateTimeInterface $actualDespatchTime
     * @return static
     */
    public function setActualDespatchTime(
        ?DateTimeInterface $actualDespatchTime = null
    ): static {
        $this->actualDespatchTime = $actualDespatchTime;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetActualDespatchTime(): static
    {
        $this->actualDespatchTime = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getGuaranteedDespatchDate(): ?DateTimeInterface
    {
        return $this->guaranteedDespatchDate;
    }

    /**
     * @param  null|DateTimeInterface $guaranteedDespatchDate
     * @return static
     */
    public function setGuaranteedDespatchDate(
        ?DateTimeInterface $guaranteedDespatchDate = null
    ): static {
        $this->guaranteedDespatchDate = $guaranteedDespatchDate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetGuaranteedDespatchDate(): static
    {
        $this->guaranteedDespatchDate = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getGuaranteedDespatchTime(): ?DateTimeInterface
    {
        return $this->guaranteedDespatchTime;
    }

    /**
     * @param  null|DateTimeInterface $guaranteedDespatchTime
     * @return static
     */
    public function setGuaranteedDespatchTime(
        ?DateTimeInterface $guaranteedDespatchTime = null
    ): static {
        $this->guaranteedDespatchTime = $guaranteedDespatchTime;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetGuaranteedDespatchTime(): static
    {
        $this->guaranteedDespatchTime = null;

        return $this;
    }

    /**
     * @return null|ReleaseID
     */
    public function getReleaseID(): ?ReleaseID
    {
        return $this->releaseID;
    }

    /**
     * @return ReleaseID
     */
    public function getReleaseIDWithCreate(): ReleaseID
    {
        $this->releaseID ??= new ReleaseID();

        return $this->releaseID;
    }

    /**
     * @param  null|ReleaseID $releaseID
     * @return static
     */
    public function setReleaseID(
        ?ReleaseID $releaseID = null
    ): static {
        $this->releaseID = $releaseID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetReleaseID(): static
    {
        $this->releaseID = null;

        return $this;
    }

    /**
     * @return null|array<Instructions>
     */
    public function getInstructions(): ?array
    {
        return $this->instructions;
    }

    /**
     * @param  null|array<Instructions> $instructions
     * @return static
     */
    public function setInstructions(
        ?array $instructions = null
    ): static {
        $this->instructions = $instructions;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetInstructions(): static
    {
        $this->instructions = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearInstructions(): static
    {
        $this->instructions = [];

        return $this;
    }

    /**
     * @return null|Instructions
     */
    public function firstInstructions(): ?Instructions
    {
        $instructions = $this->instructions ?? [];
        $instructions = InvoiceSuiteArrayUtils::first($instructions);

        if (false === $instructions) {
            return null;
        }

        return $instructions;
    }

    /**
     * @return null|Instructions
     */
    public function lastInstructions(): ?Instructions
    {
        $instructions = $this->instructions ?? [];
        $instructions = InvoiceSuiteArrayUtils::last($instructions);

        if (false === $instructions) {
            return null;
        }

        return $instructions;
    }

    /**
     * @param  Instructions $instructions
     * @return static
     */
    public function addToInstructions(
        Instructions $instructions
    ): static {
        $this->instructions[] = $instructions;

        return $this;
    }

    /**
     * @return Instructions
     */
    public function addToInstructionsWithCreate(): Instructions
    {
        $this->addToInstructions($instructions = new Instructions());

        return $instructions;
    }

    /**
     * @param  Instructions $instructions
     * @return static
     */
    public function addOnceToInstructions(
        Instructions $instructions
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->instructions)) {
            $this->instructions = [];
        }

        $this->instructions[0] = $instructions;

        return $this;
    }

    /**
     * @return Instructions
     */
    public function addOnceToInstructionsWithCreate(): Instructions
    {
        if (!InvoiceSuiteArrayUtils::is($this->instructions)) {
            $this->instructions = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->instructions)) {
            $this->addOnceToInstructions(new Instructions());
        }

        return $this->instructions[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Instructions): mixed $callback
     * @return static
     */
    public function forEachInstructions(
        callable $callback
    ): static {
        foreach ($this->instructions ?? [] as $instruction) {
            $callback($instruction);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Instructions): mixed  $callback
     * @return array<array-key, Instructions>
     */
    public function filterInstructions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->instructions ?? [], $callback);
    }

    /**
     * @return null|DespatchAddress
     */
    public function getDespatchAddress(): ?DespatchAddress
    {
        return $this->despatchAddress;
    }

    /**
     * @return DespatchAddress
     */
    public function getDespatchAddressWithCreate(): DespatchAddress
    {
        $this->despatchAddress ??= new DespatchAddress();

        return $this->despatchAddress;
    }

    /**
     * @param  null|DespatchAddress $despatchAddress
     * @return static
     */
    public function setDespatchAddress(
        ?DespatchAddress $despatchAddress = null
    ): static {
        $this->despatchAddress = $despatchAddress;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDespatchAddress(): static
    {
        $this->despatchAddress = null;

        return $this;
    }

    /**
     * @return null|DespatchLocation
     */
    public function getDespatchLocation(): ?DespatchLocation
    {
        return $this->despatchLocation;
    }

    /**
     * @return DespatchLocation
     */
    public function getDespatchLocationWithCreate(): DespatchLocation
    {
        $this->despatchLocation ??= new DespatchLocation();

        return $this->despatchLocation;
    }

    /**
     * @param  null|DespatchLocation $despatchLocation
     * @return static
     */
    public function setDespatchLocation(
        ?DespatchLocation $despatchLocation = null
    ): static {
        $this->despatchLocation = $despatchLocation;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDespatchLocation(): static
    {
        $this->despatchLocation = null;

        return $this;
    }

    /**
     * @return null|DespatchParty
     */
    public function getDespatchParty(): ?DespatchParty
    {
        return $this->despatchParty;
    }

    /**
     * @return DespatchParty
     */
    public function getDespatchPartyWithCreate(): DespatchParty
    {
        $this->despatchParty ??= new DespatchParty();

        return $this->despatchParty;
    }

    /**
     * @param  null|DespatchParty $despatchParty
     * @return static
     */
    public function setDespatchParty(
        ?DespatchParty $despatchParty = null
    ): static {
        $this->despatchParty = $despatchParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDespatchParty(): static
    {
        $this->despatchParty = null;

        return $this;
    }

    /**
     * @return null|CarrierParty
     */
    public function getCarrierParty(): ?CarrierParty
    {
        return $this->carrierParty;
    }

    /**
     * @return CarrierParty
     */
    public function getCarrierPartyWithCreate(): CarrierParty
    {
        $this->carrierParty ??= new CarrierParty();

        return $this->carrierParty;
    }

    /**
     * @param  null|CarrierParty $carrierParty
     * @return static
     */
    public function setCarrierParty(
        ?CarrierParty $carrierParty = null
    ): static {
        $this->carrierParty = $carrierParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCarrierParty(): static
    {
        $this->carrierParty = null;

        return $this;
    }

    /**
     * @return null|array<NotifyParty>
     */
    public function getNotifyParty(): ?array
    {
        return $this->notifyParty;
    }

    /**
     * @param  null|array<NotifyParty> $notifyParty
     * @return static
     */
    public function setNotifyParty(
        ?array $notifyParty = null
    ): static {
        $this->notifyParty = $notifyParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetNotifyParty(): static
    {
        $this->notifyParty = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearNotifyParty(): static
    {
        $this->notifyParty = [];

        return $this;
    }

    /**
     * @return null|NotifyParty
     */
    public function firstNotifyParty(): ?NotifyParty
    {
        $notifyParty = $this->notifyParty ?? [];
        $notifyParty = InvoiceSuiteArrayUtils::first($notifyParty);

        if (false === $notifyParty) {
            return null;
        }

        return $notifyParty;
    }

    /**
     * @return null|NotifyParty
     */
    public function lastNotifyParty(): ?NotifyParty
    {
        $notifyParty = $this->notifyParty ?? [];
        $notifyParty = InvoiceSuiteArrayUtils::last($notifyParty);

        if (false === $notifyParty) {
            return null;
        }

        return $notifyParty;
    }

    /**
     * @param  NotifyParty $notifyParty
     * @return static
     */
    public function addToNotifyParty(
        NotifyParty $notifyParty
    ): static {
        $this->notifyParty[] = $notifyParty;

        return $this;
    }

    /**
     * @return NotifyParty
     */
    public function addToNotifyPartyWithCreate(): NotifyParty
    {
        $this->addToNotifyParty($notifyParty = new NotifyParty());

        return $notifyParty;
    }

    /**
     * @param  NotifyParty $notifyParty
     * @return static
     */
    public function addOnceToNotifyParty(
        NotifyParty $notifyParty
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->notifyParty)) {
            $this->notifyParty = [];
        }

        $this->notifyParty[0] = $notifyParty;

        return $this;
    }

    /**
     * @return NotifyParty
     */
    public function addOnceToNotifyPartyWithCreate(): NotifyParty
    {
        if (!InvoiceSuiteArrayUtils::is($this->notifyParty)) {
            $this->notifyParty = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->notifyParty)) {
            $this->addOnceToNotifyParty(new NotifyParty());
        }

        return $this->notifyParty[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(NotifyParty): mixed $callback
     * @return static
     */
    public function forEachNotifyParty(
        callable $callback
    ): static {
        foreach ($this->notifyParty ?? [] as $notifyParty) {
            $callback($notifyParty);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(NotifyParty): mixed  $callback
     * @return array<array-key, NotifyParty>
     */
    public function filterNotifyParties(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->notifyParty ?? [], $callback);
    }

    /**
     * @return null|Contact
     */
    public function getContact(): ?Contact
    {
        return $this->contact;
    }

    /**
     * @return Contact
     */
    public function getContactWithCreate(): Contact
    {
        $this->contact ??= new Contact();

        return $this->contact;
    }

    /**
     * @param  null|Contact $contact
     * @return static
     */
    public function setContact(
        ?Contact $contact = null
    ): static {
        $this->contact = $contact;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetContact(): static
    {
        $this->contact = null;

        return $this;
    }

    /**
     * @return null|EstimatedDespatchPeriod
     */
    public function getEstimatedDespatchPeriod(): ?EstimatedDespatchPeriod
    {
        return $this->estimatedDespatchPeriod;
    }

    /**
     * @return EstimatedDespatchPeriod
     */
    public function getEstimatedDespatchPeriodWithCreate(): EstimatedDespatchPeriod
    {
        $this->estimatedDespatchPeriod ??= new EstimatedDespatchPeriod();

        return $this->estimatedDespatchPeriod;
    }

    /**
     * @param  null|EstimatedDespatchPeriod $estimatedDespatchPeriod
     * @return static
     */
    public function setEstimatedDespatchPeriod(
        ?EstimatedDespatchPeriod $estimatedDespatchPeriod = null
    ): static {
        $this->estimatedDespatchPeriod = $estimatedDespatchPeriod;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetEstimatedDespatchPeriod(): static
    {
        $this->estimatedDespatchPeriod = null;

        return $this;
    }

    /**
     * @return null|RequestedDespatchPeriod
     */
    public function getRequestedDespatchPeriod(): ?RequestedDespatchPeriod
    {
        return $this->requestedDespatchPeriod;
    }

    /**
     * @return RequestedDespatchPeriod
     */
    public function getRequestedDespatchPeriodWithCreate(): RequestedDespatchPeriod
    {
        $this->requestedDespatchPeriod ??= new RequestedDespatchPeriod();

        return $this->requestedDespatchPeriod;
    }

    /**
     * @param  null|RequestedDespatchPeriod $requestedDespatchPeriod
     * @return static
     */
    public function setRequestedDespatchPeriod(
        ?RequestedDespatchPeriod $requestedDespatchPeriod = null
    ): static {
        $this->requestedDespatchPeriod = $requestedDespatchPeriod;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRequestedDespatchPeriod(): static
    {
        $this->requestedDespatchPeriod = null;

        return $this;
    }
}
