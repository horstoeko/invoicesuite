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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\LineNumberNumeric;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL event line item aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class EventLineItemType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|LineNumberNumeric
     */
    #[JMS\Accessor(getter: 'getLineNumberNumeric', setter: 'setLineNumberNumeric')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('LineNumberNumeric')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\LineNumberNumeric')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $lineNumberNumeric;

    /**
     * @var null|ParticipatingLocationsLocation
     */
    #[JMS\Accessor(getter: 'getParticipatingLocationsLocation', setter: 'setParticipatingLocationsLocation')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ParticipatingLocationsLocation')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\ParticipatingLocationsLocation')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $participatingLocationsLocation;

    /**
     * @var null|array<RetailPlannedImpact>
     */
    #[JMS\Accessor(getter: 'getRetailPlannedImpact', setter: 'setRetailPlannedImpact')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('RetailPlannedImpact')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\RetailPlannedImpact>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'RetailPlannedImpact', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $retailPlannedImpact;

    /**
     * @var null|SupplyItem
     */
    #[JMS\Accessor(getter: 'getSupplyItem', setter: 'setSupplyItem')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SupplyItem')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\SupplyItem')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $supplyItem;

    /**
     * @return null|LineNumberNumeric
     */
    public function getLineNumberNumeric(): ?LineNumberNumeric
    {
        return $this->lineNumberNumeric;
    }

    /**
     * @return LineNumberNumeric
     */
    public function getLineNumberNumericWithCreate(): LineNumberNumeric
    {
        $this->lineNumberNumeric ??= new LineNumberNumeric();

        return $this->lineNumberNumeric;
    }

    /**
     * @param  null|LineNumberNumeric $lineNumberNumeric
     * @return static
     */
    public function setLineNumberNumeric(
        ?LineNumberNumeric $lineNumberNumeric = null
    ): static {
        $this->lineNumberNumeric = $lineNumberNumeric;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLineNumberNumeric(): static
    {
        $this->lineNumberNumeric = null;

        return $this;
    }

    /**
     * @return null|ParticipatingLocationsLocation
     */
    public function getParticipatingLocationsLocation(): ?ParticipatingLocationsLocation
    {
        return $this->participatingLocationsLocation;
    }

    /**
     * @return ParticipatingLocationsLocation
     */
    public function getParticipatingLocationsLocationWithCreate(): ParticipatingLocationsLocation
    {
        $this->participatingLocationsLocation ??= new ParticipatingLocationsLocation();

        return $this->participatingLocationsLocation;
    }

    /**
     * @param  null|ParticipatingLocationsLocation $participatingLocationsLocation
     * @return static
     */
    public function setParticipatingLocationsLocation(
        ?ParticipatingLocationsLocation $participatingLocationsLocation = null,
    ): static {
        $this->participatingLocationsLocation = $participatingLocationsLocation;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetParticipatingLocationsLocation(): static
    {
        $this->participatingLocationsLocation = null;

        return $this;
    }

    /**
     * @return null|array<RetailPlannedImpact>
     */
    public function getRetailPlannedImpact(): ?array
    {
        return $this->retailPlannedImpact;
    }

    /**
     * @param  null|array<RetailPlannedImpact> $retailPlannedImpact
     * @return static
     */
    public function setRetailPlannedImpact(
        ?array $retailPlannedImpact = null
    ): static {
        $this->retailPlannedImpact = $retailPlannedImpact;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRetailPlannedImpact(): static
    {
        $this->retailPlannedImpact = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearRetailPlannedImpact(): static
    {
        $this->retailPlannedImpact = [];

        return $this;
    }

    /**
     * @return null|RetailPlannedImpact
     */
    public function firstRetailPlannedImpact(): ?RetailPlannedImpact
    {
        $retailPlannedImpact = $this->retailPlannedImpact ?? [];
        $retailPlannedImpact = InvoiceSuiteArrayUtils::first($retailPlannedImpact);

        if (false === $retailPlannedImpact) {
            return null;
        }

        return $retailPlannedImpact;
    }

    /**
     * @return null|RetailPlannedImpact
     */
    public function lastRetailPlannedImpact(): ?RetailPlannedImpact
    {
        $retailPlannedImpact = $this->retailPlannedImpact ?? [];
        $retailPlannedImpact = InvoiceSuiteArrayUtils::last($retailPlannedImpact);

        if (false === $retailPlannedImpact) {
            return null;
        }

        return $retailPlannedImpact;
    }

    /**
     * @param  RetailPlannedImpact $retailPlannedImpact
     * @return static
     */
    public function addToRetailPlannedImpact(
        RetailPlannedImpact $retailPlannedImpact
    ): static {
        $this->retailPlannedImpact[] = $retailPlannedImpact;

        return $this;
    }

    /**
     * @return RetailPlannedImpact
     */
    public function addToRetailPlannedImpactWithCreate(): RetailPlannedImpact
    {
        $this->addToRetailPlannedImpact($retailPlannedImpact = new RetailPlannedImpact());

        return $retailPlannedImpact;
    }

    /**
     * @param  RetailPlannedImpact $retailPlannedImpact
     * @return static
     */
    public function addOnceToRetailPlannedImpact(
        RetailPlannedImpact $retailPlannedImpact
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->retailPlannedImpact)) {
            $this->retailPlannedImpact = [];
        }

        $this->retailPlannedImpact[0] = $retailPlannedImpact;

        return $this;
    }

    /**
     * @return RetailPlannedImpact
     */
    public function addOnceToRetailPlannedImpactWithCreate(): RetailPlannedImpact
    {
        if (!InvoiceSuiteArrayUtils::is($this->retailPlannedImpact)) {
            $this->retailPlannedImpact = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->retailPlannedImpact)) {
            $this->addOnceToRetailPlannedImpact(new RetailPlannedImpact());
        }

        return $this->retailPlannedImpact[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(RetailPlannedImpact): mixed $callback
     * @return static
     */
    public function forEachRetailPlannedImpact(
        callable $callback
    ): static {
        foreach ($this->retailPlannedImpact ?? [] as $retailPlannedImpact) {
            $callback($retailPlannedImpact);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(RetailPlannedImpact): mixed  $callback
     * @return array<array-key, RetailPlannedImpact>
     */
    public function filterRetailPlannedImpacts(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->retailPlannedImpact ?? [], $callback);
    }

    /**
     * @return null|SupplyItem
     */
    public function getSupplyItem(): ?SupplyItem
    {
        return $this->supplyItem;
    }

    /**
     * @return SupplyItem
     */
    public function getSupplyItemWithCreate(): SupplyItem
    {
        $this->supplyItem ??= new SupplyItem();

        return $this->supplyItem;
    }

    /**
     * @param  null|SupplyItem $supplyItem
     * @return static
     */
    public function setSupplyItem(
        ?SupplyItem $supplyItem = null
    ): static {
        $this->supplyItem = $supplyItem;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSupplyItem(): static
    {
        $this->supplyItem = null;

        return $this;
    }
}
