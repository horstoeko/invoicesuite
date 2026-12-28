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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ConsumptionID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Note;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\SpecificationTypeCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TotalMeteredQuantity;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL subscriber consumption aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class SubscriberConsumptionType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|ConsumptionID
     */
    #[JMS\Accessor(getter: 'getConsumptionID', setter: 'setConsumptionID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ConsumptionID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ConsumptionID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $consumptionID;

    /**
     * @var null|SpecificationTypeCode
     */
    #[JMS\Accessor(getter: 'getSpecificationTypeCode', setter: 'setSpecificationTypeCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SpecificationTypeCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\SpecificationTypeCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $specificationTypeCode;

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
     * @var null|TotalMeteredQuantity
     */
    #[JMS\Accessor(getter: 'getTotalMeteredQuantity', setter: 'setTotalMeteredQuantity')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TotalMeteredQuantity')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TotalMeteredQuantity')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $totalMeteredQuantity;

    /**
     * @var null|SubscriberParty
     */
    #[JMS\Accessor(getter: 'getSubscriberParty', setter: 'setSubscriberParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SubscriberParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\SubscriberParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $subscriberParty;

    /**
     * @var null|UtilityConsumptionPoint
     */
    #[JMS\Accessor(getter: 'getUtilityConsumptionPoint', setter: 'setUtilityConsumptionPoint')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('UtilityConsumptionPoint')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\UtilityConsumptionPoint')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $utilityConsumptionPoint;

    /**
     * @var null|array<OnAccountPayment>
     */
    #[JMS\Accessor(getter: 'getOnAccountPayment', setter: 'setOnAccountPayment')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('OnAccountPayment')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\OnAccountPayment>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'OnAccountPayment', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $onAccountPayment;

    /**
     * @var null|Consumption
     */
    #[JMS\Accessor(getter: 'getConsumption', setter: 'setConsumption')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Consumption')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\Consumption')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $consumption;

    /**
     * @var null|array<SupplierConsumption>
     */
    #[JMS\Accessor(getter: 'getSupplierConsumption', setter: 'setSupplierConsumption')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SupplierConsumption')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\SupplierConsumption>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'SupplierConsumption', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $supplierConsumption;

    /**
     * @return null|ConsumptionID
     */
    public function getConsumptionID(): ?ConsumptionID
    {
        return $this->consumptionID;
    }

    /**
     * @return ConsumptionID
     */
    public function getConsumptionIDWithCreate(): ConsumptionID
    {
        $this->consumptionID ??= new ConsumptionID();

        return $this->consumptionID;
    }

    /**
     * @param  null|ConsumptionID $consumptionID
     * @return static
     */
    public function setConsumptionID(
        ?ConsumptionID $consumptionID = null
    ): static {
        $this->consumptionID = $consumptionID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetConsumptionID(): static
    {
        $this->consumptionID = null;

        return $this;
    }

    /**
     * @return null|SpecificationTypeCode
     */
    public function getSpecificationTypeCode(): ?SpecificationTypeCode
    {
        return $this->specificationTypeCode;
    }

    /**
     * @return SpecificationTypeCode
     */
    public function getSpecificationTypeCodeWithCreate(): SpecificationTypeCode
    {
        $this->specificationTypeCode ??= new SpecificationTypeCode();

        return $this->specificationTypeCode;
    }

    /**
     * @param  null|SpecificationTypeCode $specificationTypeCode
     * @return static
     */
    public function setSpecificationTypeCode(
        ?SpecificationTypeCode $specificationTypeCode = null
    ): static {
        $this->specificationTypeCode = $specificationTypeCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSpecificationTypeCode(): static
    {
        $this->specificationTypeCode = null;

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
     * @return null|TotalMeteredQuantity
     */
    public function getTotalMeteredQuantity(): ?TotalMeteredQuantity
    {
        return $this->totalMeteredQuantity;
    }

    /**
     * @return TotalMeteredQuantity
     */
    public function getTotalMeteredQuantityWithCreate(): TotalMeteredQuantity
    {
        $this->totalMeteredQuantity ??= new TotalMeteredQuantity();

        return $this->totalMeteredQuantity;
    }

    /**
     * @param  null|TotalMeteredQuantity $totalMeteredQuantity
     * @return static
     */
    public function setTotalMeteredQuantity(
        ?TotalMeteredQuantity $totalMeteredQuantity = null
    ): static {
        $this->totalMeteredQuantity = $totalMeteredQuantity;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTotalMeteredQuantity(): static
    {
        $this->totalMeteredQuantity = null;

        return $this;
    }

    /**
     * @return null|SubscriberParty
     */
    public function getSubscriberParty(): ?SubscriberParty
    {
        return $this->subscriberParty;
    }

    /**
     * @return SubscriberParty
     */
    public function getSubscriberPartyWithCreate(): SubscriberParty
    {
        $this->subscriberParty ??= new SubscriberParty();

        return $this->subscriberParty;
    }

    /**
     * @param  null|SubscriberParty $subscriberParty
     * @return static
     */
    public function setSubscriberParty(
        ?SubscriberParty $subscriberParty = null
    ): static {
        $this->subscriberParty = $subscriberParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSubscriberParty(): static
    {
        $this->subscriberParty = null;

        return $this;
    }

    /**
     * @return null|UtilityConsumptionPoint
     */
    public function getUtilityConsumptionPoint(): ?UtilityConsumptionPoint
    {
        return $this->utilityConsumptionPoint;
    }

    /**
     * @return UtilityConsumptionPoint
     */
    public function getUtilityConsumptionPointWithCreate(): UtilityConsumptionPoint
    {
        $this->utilityConsumptionPoint ??= new UtilityConsumptionPoint();

        return $this->utilityConsumptionPoint;
    }

    /**
     * @param  null|UtilityConsumptionPoint $utilityConsumptionPoint
     * @return static
     */
    public function setUtilityConsumptionPoint(
        ?UtilityConsumptionPoint $utilityConsumptionPoint = null
    ): static {
        $this->utilityConsumptionPoint = $utilityConsumptionPoint;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetUtilityConsumptionPoint(): static
    {
        $this->utilityConsumptionPoint = null;

        return $this;
    }

    /**
     * @return null|array<OnAccountPayment>
     */
    public function getOnAccountPayment(): ?array
    {
        return $this->onAccountPayment;
    }

    /**
     * @param  null|array<OnAccountPayment> $onAccountPayment
     * @return static
     */
    public function setOnAccountPayment(
        ?array $onAccountPayment = null
    ): static {
        $this->onAccountPayment = $onAccountPayment;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetOnAccountPayment(): static
    {
        $this->onAccountPayment = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearOnAccountPayment(): static
    {
        $this->onAccountPayment = [];

        return $this;
    }

    /**
     * @return null|OnAccountPayment
     */
    public function firstOnAccountPayment(): ?OnAccountPayment
    {
        $onAccountPayment = $this->onAccountPayment ?? [];
        $onAccountPayment = InvoiceSuiteArrayUtils::first($onAccountPayment);

        if (false === $onAccountPayment) {
            return null;
        }

        return $onAccountPayment;
    }

    /**
     * @return null|OnAccountPayment
     */
    public function lastOnAccountPayment(): ?OnAccountPayment
    {
        $onAccountPayment = $this->onAccountPayment ?? [];
        $onAccountPayment = InvoiceSuiteArrayUtils::last($onAccountPayment);

        if (false === $onAccountPayment) {
            return null;
        }

        return $onAccountPayment;
    }

    /**
     * @param  OnAccountPayment $onAccountPayment
     * @return static
     */
    public function addToOnAccountPayment(
        OnAccountPayment $onAccountPayment
    ): static {
        $this->onAccountPayment[] = $onAccountPayment;

        return $this;
    }

    /**
     * @return OnAccountPayment
     */
    public function addToOnAccountPaymentWithCreate(): OnAccountPayment
    {
        $this->addToOnAccountPayment($onAccountPayment = new OnAccountPayment());

        return $onAccountPayment;
    }

    /**
     * @param  OnAccountPayment $onAccountPayment
     * @return static
     */
    public function addOnceToOnAccountPayment(
        OnAccountPayment $onAccountPayment
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->onAccountPayment)) {
            $this->onAccountPayment = [];
        }

        $this->onAccountPayment[0] = $onAccountPayment;

        return $this;
    }

    /**
     * @return OnAccountPayment
     */
    public function addOnceToOnAccountPaymentWithCreate(): OnAccountPayment
    {
        if (!InvoiceSuiteArrayUtils::is($this->onAccountPayment)) {
            $this->onAccountPayment = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->onAccountPayment)) {
            $this->addOnceToOnAccountPayment(new OnAccountPayment());
        }

        return $this->onAccountPayment[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(OnAccountPayment): mixed $callback
     * @return static
     */
    public function forEachOnAccountPayment(
        callable $callback
    ): static {
        foreach ($this->onAccountPayment ?? [] as $onAccountPayment) {
            $callback($onAccountPayment);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(OnAccountPayment): mixed  $callback
     * @return array<array-key, OnAccountPayment>
     */
    public function filterOnAccountPayments(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->onAccountPayment ?? [], $callback);
    }

    /**
     * @return null|Consumption
     */
    public function getConsumption(): ?Consumption
    {
        return $this->consumption;
    }

    /**
     * @return Consumption
     */
    public function getConsumptionWithCreate(): Consumption
    {
        $this->consumption ??= new Consumption();

        return $this->consumption;
    }

    /**
     * @param  null|Consumption $consumption
     * @return static
     */
    public function setConsumption(
        ?Consumption $consumption = null
    ): static {
        $this->consumption = $consumption;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetConsumption(): static
    {
        $this->consumption = null;

        return $this;
    }

    /**
     * @return null|array<SupplierConsumption>
     */
    public function getSupplierConsumption(): ?array
    {
        return $this->supplierConsumption;
    }

    /**
     * @param  null|array<SupplierConsumption> $supplierConsumption
     * @return static
     */
    public function setSupplierConsumption(
        ?array $supplierConsumption = null
    ): static {
        $this->supplierConsumption = $supplierConsumption;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSupplierConsumption(): static
    {
        $this->supplierConsumption = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearSupplierConsumption(): static
    {
        $this->supplierConsumption = [];

        return $this;
    }

    /**
     * @return null|SupplierConsumption
     */
    public function firstSupplierConsumption(): ?SupplierConsumption
    {
        $supplierConsumption = $this->supplierConsumption ?? [];
        $supplierConsumption = InvoiceSuiteArrayUtils::first($supplierConsumption);

        if (false === $supplierConsumption) {
            return null;
        }

        return $supplierConsumption;
    }

    /**
     * @return null|SupplierConsumption
     */
    public function lastSupplierConsumption(): ?SupplierConsumption
    {
        $supplierConsumption = $this->supplierConsumption ?? [];
        $supplierConsumption = InvoiceSuiteArrayUtils::last($supplierConsumption);

        if (false === $supplierConsumption) {
            return null;
        }

        return $supplierConsumption;
    }

    /**
     * @param  SupplierConsumption $supplierConsumption
     * @return static
     */
    public function addToSupplierConsumption(
        SupplierConsumption $supplierConsumption
    ): static {
        $this->supplierConsumption[] = $supplierConsumption;

        return $this;
    }

    /**
     * @return SupplierConsumption
     */
    public function addToSupplierConsumptionWithCreate(): SupplierConsumption
    {
        $this->addToSupplierConsumption($supplierConsumption = new SupplierConsumption());

        return $supplierConsumption;
    }

    /**
     * @param  SupplierConsumption $supplierConsumption
     * @return static
     */
    public function addOnceToSupplierConsumption(
        SupplierConsumption $supplierConsumption
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->supplierConsumption)) {
            $this->supplierConsumption = [];
        }

        $this->supplierConsumption[0] = $supplierConsumption;

        return $this;
    }

    /**
     * @return SupplierConsumption
     */
    public function addOnceToSupplierConsumptionWithCreate(): SupplierConsumption
    {
        if (!InvoiceSuiteArrayUtils::is($this->supplierConsumption)) {
            $this->supplierConsumption = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->supplierConsumption)) {
            $this->addOnceToSupplierConsumption(new SupplierConsumption());
        }

        return $this->supplierConsumption[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(SupplierConsumption): mixed $callback
     * @return static
     */
    public function forEachSupplierConsumption(
        callable $callback
    ): static {
        foreach ($this->supplierConsumption ?? [] as $supplierConsumption) {
            $callback($supplierConsumption);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(SupplierConsumption): mixed  $callback
     * @return array<array-key, SupplierConsumption>
     */
    public function filterSupplierConsumptions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->supplierConsumption ?? [], $callback);
    }
}
