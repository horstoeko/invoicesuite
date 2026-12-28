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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Quantity;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL sales item aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class SalesItemType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|Quantity
     */
    #[JMS\Accessor(getter: 'getQuantity', setter: 'setQuantity')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Quantity')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Quantity')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $quantity;

    /**
     * @var null|array<ActivityProperty>
     */
    #[JMS\Accessor(getter: 'getActivityProperty', setter: 'setActivityProperty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ActivityProperty')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ActivityProperty>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ActivityProperty', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $activityProperty;

    /**
     * @var null|array<TaxExclusivePrice>
     */
    #[JMS\Accessor(getter: 'getTaxExclusivePrice', setter: 'setTaxExclusivePrice')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TaxExclusivePrice')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\TaxExclusivePrice>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'TaxExclusivePrice', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $taxExclusivePrice;

    /**
     * @var null|array<TaxInclusivePrice>
     */
    #[JMS\Accessor(getter: 'getTaxInclusivePrice', setter: 'setTaxInclusivePrice')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TaxInclusivePrice')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\TaxInclusivePrice>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'TaxInclusivePrice', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $taxInclusivePrice;

    /**
     * @var null|Item
     */
    #[JMS\Accessor(getter: 'getItem', setter: 'setItem')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Item')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\Item')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $item;

    /**
     * @return null|Quantity
     */
    public function getQuantity(): ?Quantity
    {
        return $this->quantity;
    }

    /**
     * @return Quantity
     */
    public function getQuantityWithCreate(): Quantity
    {
        $this->quantity ??= new Quantity();

        return $this->quantity;
    }

    /**
     * @param  null|Quantity $quantity
     * @return static
     */
    public function setQuantity(
        ?Quantity $quantity = null
    ): static {
        $this->quantity = $quantity;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetQuantity(): static
    {
        $this->quantity = null;

        return $this;
    }

    /**
     * @return null|array<ActivityProperty>
     */
    public function getActivityProperty(): ?array
    {
        return $this->activityProperty;
    }

    /**
     * @param  null|array<ActivityProperty> $activityProperty
     * @return static
     */
    public function setActivityProperty(
        ?array $activityProperty = null
    ): static {
        $this->activityProperty = $activityProperty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetActivityProperty(): static
    {
        $this->activityProperty = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearActivityProperty(): static
    {
        $this->activityProperty = [];

        return $this;
    }

    /**
     * @return null|ActivityProperty
     */
    public function firstActivityProperty(): ?ActivityProperty
    {
        $activityProperty = $this->activityProperty ?? [];
        $activityProperty = InvoiceSuiteArrayUtils::first($activityProperty);

        if (false === $activityProperty) {
            return null;
        }

        return $activityProperty;
    }

    /**
     * @return null|ActivityProperty
     */
    public function lastActivityProperty(): ?ActivityProperty
    {
        $activityProperty = $this->activityProperty ?? [];
        $activityProperty = InvoiceSuiteArrayUtils::last($activityProperty);

        if (false === $activityProperty) {
            return null;
        }

        return $activityProperty;
    }

    /**
     * @param  ActivityProperty $activityProperty
     * @return static
     */
    public function addToActivityProperty(
        ActivityProperty $activityProperty
    ): static {
        $this->activityProperty[] = $activityProperty;

        return $this;
    }

    /**
     * @return ActivityProperty
     */
    public function addToActivityPropertyWithCreate(): ActivityProperty
    {
        $this->addToActivityProperty($activityProperty = new ActivityProperty());

        return $activityProperty;
    }

    /**
     * @param  ActivityProperty $activityProperty
     * @return static
     */
    public function addOnceToActivityProperty(
        ActivityProperty $activityProperty
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->activityProperty)) {
            $this->activityProperty = [];
        }

        $this->activityProperty[0] = $activityProperty;

        return $this;
    }

    /**
     * @return ActivityProperty
     */
    public function addOnceToActivityPropertyWithCreate(): ActivityProperty
    {
        if (!InvoiceSuiteArrayUtils::is($this->activityProperty)) {
            $this->activityProperty = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->activityProperty)) {
            $this->addOnceToActivityProperty(new ActivityProperty());
        }

        return $this->activityProperty[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ActivityProperty): mixed $callback
     * @return static
     */
    public function forEachActivityProperty(
        callable $callback
    ): static {
        foreach ($this->activityProperty ?? [] as $activityProperty) {
            $callback($activityProperty);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ActivityProperty): mixed  $callback
     * @return array<array-key, ActivityProperty>
     */
    public function filterActivityProperties(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->activityProperty ?? [], $callback);
    }

    /**
     * @return null|array<TaxExclusivePrice>
     */
    public function getTaxExclusivePrice(): ?array
    {
        return $this->taxExclusivePrice;
    }

    /**
     * @param  null|array<TaxExclusivePrice> $taxExclusivePrice
     * @return static
     */
    public function setTaxExclusivePrice(
        ?array $taxExclusivePrice = null
    ): static {
        $this->taxExclusivePrice = $taxExclusivePrice;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTaxExclusivePrice(): static
    {
        $this->taxExclusivePrice = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearTaxExclusivePrice(): static
    {
        $this->taxExclusivePrice = [];

        return $this;
    }

    /**
     * @return null|TaxExclusivePrice
     */
    public function firstTaxExclusivePrice(): ?TaxExclusivePrice
    {
        $taxExclusivePrice = $this->taxExclusivePrice ?? [];
        $taxExclusivePrice = InvoiceSuiteArrayUtils::first($taxExclusivePrice);

        if (false === $taxExclusivePrice) {
            return null;
        }

        return $taxExclusivePrice;
    }

    /**
     * @return null|TaxExclusivePrice
     */
    public function lastTaxExclusivePrice(): ?TaxExclusivePrice
    {
        $taxExclusivePrice = $this->taxExclusivePrice ?? [];
        $taxExclusivePrice = InvoiceSuiteArrayUtils::last($taxExclusivePrice);

        if (false === $taxExclusivePrice) {
            return null;
        }

        return $taxExclusivePrice;
    }

    /**
     * @param  TaxExclusivePrice $taxExclusivePrice
     * @return static
     */
    public function addToTaxExclusivePrice(
        TaxExclusivePrice $taxExclusivePrice
    ): static {
        $this->taxExclusivePrice[] = $taxExclusivePrice;

        return $this;
    }

    /**
     * @return TaxExclusivePrice
     */
    public function addToTaxExclusivePriceWithCreate(): TaxExclusivePrice
    {
        $this->addToTaxExclusivePrice($taxExclusivePrice = new TaxExclusivePrice());

        return $taxExclusivePrice;
    }

    /**
     * @param  TaxExclusivePrice $taxExclusivePrice
     * @return static
     */
    public function addOnceToTaxExclusivePrice(
        TaxExclusivePrice $taxExclusivePrice
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->taxExclusivePrice)) {
            $this->taxExclusivePrice = [];
        }

        $this->taxExclusivePrice[0] = $taxExclusivePrice;

        return $this;
    }

    /**
     * @return TaxExclusivePrice
     */
    public function addOnceToTaxExclusivePriceWithCreate(): TaxExclusivePrice
    {
        if (!InvoiceSuiteArrayUtils::is($this->taxExclusivePrice)) {
            $this->taxExclusivePrice = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->taxExclusivePrice)) {
            $this->addOnceToTaxExclusivePrice(new TaxExclusivePrice());
        }

        return $this->taxExclusivePrice[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TaxExclusivePrice): mixed $callback
     * @return static
     */
    public function forEachTaxExclusivePrice(
        callable $callback
    ): static {
        foreach ($this->taxExclusivePrice ?? [] as $taxExclusivePrice) {
            $callback($taxExclusivePrice);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TaxExclusivePrice): mixed  $callback
     * @return array<array-key, TaxExclusivePrice>
     */
    public function filterTaxExclusivePrices(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->taxExclusivePrice ?? [], $callback);
    }

    /**
     * @return null|array<TaxInclusivePrice>
     */
    public function getTaxInclusivePrice(): ?array
    {
        return $this->taxInclusivePrice;
    }

    /**
     * @param  null|array<TaxInclusivePrice> $taxInclusivePrice
     * @return static
     */
    public function setTaxInclusivePrice(
        ?array $taxInclusivePrice = null
    ): static {
        $this->taxInclusivePrice = $taxInclusivePrice;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTaxInclusivePrice(): static
    {
        $this->taxInclusivePrice = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearTaxInclusivePrice(): static
    {
        $this->taxInclusivePrice = [];

        return $this;
    }

    /**
     * @return null|TaxInclusivePrice
     */
    public function firstTaxInclusivePrice(): ?TaxInclusivePrice
    {
        $taxInclusivePrice = $this->taxInclusivePrice ?? [];
        $taxInclusivePrice = InvoiceSuiteArrayUtils::first($taxInclusivePrice);

        if (false === $taxInclusivePrice) {
            return null;
        }

        return $taxInclusivePrice;
    }

    /**
     * @return null|TaxInclusivePrice
     */
    public function lastTaxInclusivePrice(): ?TaxInclusivePrice
    {
        $taxInclusivePrice = $this->taxInclusivePrice ?? [];
        $taxInclusivePrice = InvoiceSuiteArrayUtils::last($taxInclusivePrice);

        if (false === $taxInclusivePrice) {
            return null;
        }

        return $taxInclusivePrice;
    }

    /**
     * @param  TaxInclusivePrice $taxInclusivePrice
     * @return static
     */
    public function addToTaxInclusivePrice(
        TaxInclusivePrice $taxInclusivePrice
    ): static {
        $this->taxInclusivePrice[] = $taxInclusivePrice;

        return $this;
    }

    /**
     * @return TaxInclusivePrice
     */
    public function addToTaxInclusivePriceWithCreate(): TaxInclusivePrice
    {
        $this->addToTaxInclusivePrice($taxInclusivePrice = new TaxInclusivePrice());

        return $taxInclusivePrice;
    }

    /**
     * @param  TaxInclusivePrice $taxInclusivePrice
     * @return static
     */
    public function addOnceToTaxInclusivePrice(
        TaxInclusivePrice $taxInclusivePrice
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->taxInclusivePrice)) {
            $this->taxInclusivePrice = [];
        }

        $this->taxInclusivePrice[0] = $taxInclusivePrice;

        return $this;
    }

    /**
     * @return TaxInclusivePrice
     */
    public function addOnceToTaxInclusivePriceWithCreate(): TaxInclusivePrice
    {
        if (!InvoiceSuiteArrayUtils::is($this->taxInclusivePrice)) {
            $this->taxInclusivePrice = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->taxInclusivePrice)) {
            $this->addOnceToTaxInclusivePrice(new TaxInclusivePrice());
        }

        return $this->taxInclusivePrice[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TaxInclusivePrice): mixed $callback
     * @return static
     */
    public function forEachTaxInclusivePrice(
        callable $callback
    ): static {
        foreach ($this->taxInclusivePrice ?? [] as $taxInclusivePrice) {
            $callback($taxInclusivePrice);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TaxInclusivePrice): mixed  $callback
     * @return array<array-key, TaxInclusivePrice>
     */
    public function filterTaxInclusivePrices(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->taxInclusivePrice ?? [], $callback);
    }

    /**
     * @return null|Item
     */
    public function getItem(): ?Item
    {
        return $this->item;
    }

    /**
     * @return Item
     */
    public function getItemWithCreate(): Item
    {
        $this->item ??= new Item();

        return $this->item;
    }

    /**
     * @param  null|Item $item
     * @return static
     */
    public function setItem(
        ?Item $item = null
    ): static {
        $this->item = $item;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetItem(): static
    {
        $this->item = null;

        return $this;
    }
}
