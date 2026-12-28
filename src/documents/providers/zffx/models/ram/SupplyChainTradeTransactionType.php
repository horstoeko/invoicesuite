<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\zffx\models\ram;

use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * CII aggregate type for supply chain trade transaction data.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class SupplyChainTradeTransactionType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|array<SupplyChainTradeLineItemType>
     */
    #[JMS\Accessor(getter: 'getIncludedSupplyChainTradeLineItem', setter: 'setIncludedSupplyChainTradeLineItem')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('IncludedSupplyChainTradeLineItem')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\zffx\models\ram\SupplyChainTradeLineItemType>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    #[JMS\XmlList(entry: 'IncludedSupplyChainTradeLineItem', inline: true, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $includedSupplyChainTradeLineItem;

    /**
     * @var null|HeaderTradeAgreementType
     */
    #[JMS\Accessor(getter: 'getApplicableHeaderTradeAgreement', setter: 'setApplicableHeaderTradeAgreement')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('ApplicableHeaderTradeAgreement')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\ram\HeaderTradeAgreementType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $applicableHeaderTradeAgreement;

    /**
     * @var null|HeaderTradeDeliveryType
     */
    #[JMS\Accessor(getter: 'getApplicableHeaderTradeDelivery', setter: 'setApplicableHeaderTradeDelivery')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('ApplicableHeaderTradeDelivery')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\ram\HeaderTradeDeliveryType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $applicableHeaderTradeDelivery;

    /**
     * @var null|HeaderTradeSettlementType
     */
    #[JMS\Accessor(getter: 'getApplicableHeaderTradeSettlement', setter: 'setApplicableHeaderTradeSettlement')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('ApplicableHeaderTradeSettlement')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\ram\HeaderTradeSettlementType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $applicableHeaderTradeSettlement;

    /**
     * @return null|array<SupplyChainTradeLineItemType>
     */
    public function getIncludedSupplyChainTradeLineItem(): ?array
    {
        return $this->includedSupplyChainTradeLineItem;
    }

    /**
     * @param  null|array<SupplyChainTradeLineItemType> $includedSupplyChainTradeLineItem
     * @return static
     */
    public function setIncludedSupplyChainTradeLineItem(
        ?array $includedSupplyChainTradeLineItem = null
    ): static {
        $this->includedSupplyChainTradeLineItem = $includedSupplyChainTradeLineItem;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetIncludedSupplyChainTradeLineItem(): static
    {
        $this->includedSupplyChainTradeLineItem = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearIncludedSupplyChainTradeLineItem(): static
    {
        $this->includedSupplyChainTradeLineItem = [];

        return $this;
    }

    /**
     * @param  SupplyChainTradeLineItemType $includedSupplyChainTradeLineItem
     * @return static
     */
    public function addToIncludedSupplyChainTradeLineItem(
        SupplyChainTradeLineItemType $includedSupplyChainTradeLineItem,
    ): static {
        $this->includedSupplyChainTradeLineItem[] = $includedSupplyChainTradeLineItem;

        return $this;
    }

    /**
     * @return SupplyChainTradeLineItemType
     */
    public function addToIncludedSupplyChainTradeLineItemWithCreate(): SupplyChainTradeLineItemType
    {
        $this->addToIncludedSupplyChainTradeLineItem($includedSupplyChainTradeLineItem = new SupplyChainTradeLineItemType());

        return $includedSupplyChainTradeLineItem;
    }

    /**
     * @param  SupplyChainTradeLineItemType $includedSupplyChainTradeLineItem
     * @return static
     */
    public function addOnceToIncludedSupplyChainTradeLineItem(
        SupplyChainTradeLineItemType $includedSupplyChainTradeLineItem,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->includedSupplyChainTradeLineItem)) {
            $this->includedSupplyChainTradeLineItem = [];
        }

        $this->includedSupplyChainTradeLineItem[0] = $includedSupplyChainTradeLineItem;

        return $this;
    }

    /**
     * @return SupplyChainTradeLineItemType
     */
    public function addOnceToIncludedSupplyChainTradeLineItemWithCreate(): SupplyChainTradeLineItemType
    {
        if (!InvoiceSuiteArrayUtils::is($this->includedSupplyChainTradeLineItem)) {
            $this->includedSupplyChainTradeLineItem = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->includedSupplyChainTradeLineItem)) {
            $this->addOnceToIncludedSupplyChainTradeLineItem(new SupplyChainTradeLineItemType());
        }

        return $this->includedSupplyChainTradeLineItem[0];
    }

    /**
     * @return null|HeaderTradeAgreementType
     */
    public function getApplicableHeaderTradeAgreement(): ?HeaderTradeAgreementType
    {
        return $this->applicableHeaderTradeAgreement;
    }

    /**
     * @return HeaderTradeAgreementType
     */
    public function getApplicableHeaderTradeAgreementWithCreate(): HeaderTradeAgreementType
    {
        $this->applicableHeaderTradeAgreement ??= new HeaderTradeAgreementType();

        return $this->applicableHeaderTradeAgreement;
    }

    /**
     * @param  null|HeaderTradeAgreementType $applicableHeaderTradeAgreement
     * @return static
     */
    public function setApplicableHeaderTradeAgreement(
        ?HeaderTradeAgreementType $applicableHeaderTradeAgreement = null,
    ): static {
        $this->applicableHeaderTradeAgreement = $applicableHeaderTradeAgreement;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetApplicableHeaderTradeAgreement(): static
    {
        $this->applicableHeaderTradeAgreement = null;

        return $this;
    }

    /**
     * @return null|HeaderTradeDeliveryType
     */
    public function getApplicableHeaderTradeDelivery(): ?HeaderTradeDeliveryType
    {
        return $this->applicableHeaderTradeDelivery;
    }

    /**
     * @return HeaderTradeDeliveryType
     */
    public function getApplicableHeaderTradeDeliveryWithCreate(): HeaderTradeDeliveryType
    {
        $this->applicableHeaderTradeDelivery ??= new HeaderTradeDeliveryType();

        return $this->applicableHeaderTradeDelivery;
    }

    /**
     * @param  null|HeaderTradeDeliveryType $applicableHeaderTradeDelivery
     * @return static
     */
    public function setApplicableHeaderTradeDelivery(
        ?HeaderTradeDeliveryType $applicableHeaderTradeDelivery = null,
    ): static {
        $this->applicableHeaderTradeDelivery = $applicableHeaderTradeDelivery;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetApplicableHeaderTradeDelivery(): static
    {
        $this->applicableHeaderTradeDelivery = null;

        return $this;
    }

    /**
     * @return null|HeaderTradeSettlementType
     */
    public function getApplicableHeaderTradeSettlement(): ?HeaderTradeSettlementType
    {
        return $this->applicableHeaderTradeSettlement;
    }

    /**
     * @return HeaderTradeSettlementType
     */
    public function getApplicableHeaderTradeSettlementWithCreate(): HeaderTradeSettlementType
    {
        $this->applicableHeaderTradeSettlement ??= new HeaderTradeSettlementType();

        return $this->applicableHeaderTradeSettlement;
    }

    /**
     * @param  null|HeaderTradeSettlementType $applicableHeaderTradeSettlement
     * @return static
     */
    public function setApplicableHeaderTradeSettlement(
        ?HeaderTradeSettlementType $applicableHeaderTradeSettlement = null,
    ): static {
        $this->applicableHeaderTradeSettlement = $applicableHeaderTradeSettlement;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetApplicableHeaderTradeSettlement(): static
    {
        $this->applicableHeaderTradeSettlement = null;

        return $this;
    }

    /**
     * @return null|SupplyChainTradeLineItemType
     */
    public function getLatestIncludedSupplyChainTradeLineItem(): ?SupplyChainTradeLineItemType
    {
        $supplyChainTradeLineItems = $this->getIncludedSupplyChainTradeLineItem() ?? [];
        $supplyChainTradeLineItem = InvoiceSuiteArrayUtils::last($supplyChainTradeLineItems);

        if (false === $supplyChainTradeLineItem) {
            return null;
        }

        return $supplyChainTradeLineItem;
    }

    /**
     * @return SupplyChainTradeLineItemType
     */
    public function getLatestIncludedSupplyChainTradeLineItemWithCreate(): SupplyChainTradeLineItemType
    {
        if (is_null($supplyChainTradeLineItem = $this->getLatestIncludedSupplyChainTradeLineItem())) {
            return $this->addToIncludedSupplyChainTradeLineItemWithCreate();
        }

        return $supplyChainTradeLineItem;
    }

    /**
     * @return bool
     */
    public function hasLatestIncludedSupplyChainTradeLineItem(): bool
    {
        $supplyChainTradeLineItems = $this->getIncludedSupplyChainTradeLineItem() ?? [];

        return !InvoiceSuiteArrayUtils::empty($supplyChainTradeLineItems);
    }

    /**
     * @return bool
     */
    public function hasNotLatestIncludedSupplyChainTradeLineItem(): bool
    {
        $supplyChainTradeLineItems = $this->getIncludedSupplyChainTradeLineItem() ?? [];

        return InvoiceSuiteArrayUtils::empty($supplyChainTradeLineItems);
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(SupplyChainTradeLineItemType): mixed $callback
     * @return static
     */
    public function forEachIncludedSupplyChainTradeLineItem(
        callable $callback
    ): static {
        foreach ($this->includedSupplyChainTradeLineItem ?? [] as $includedSupplyChainTradeLineItem) {
            $callback($includedSupplyChainTradeLineItem);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(SupplyChainTradeLineItemType): mixed  $callback
     * @return array<array-key, SupplyChainTradeLineItemType>
     */
    public function filterIncludedSupplyChainTradeLineItems(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->includedSupplyChainTradeLineItem ?? [], $callback);
    }
}
