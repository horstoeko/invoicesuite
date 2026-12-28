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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\BaseQuantity;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\OrderableUnitFactorRate;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PriceAmount;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PriceChangeReason;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PriceType as PriceType1;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PriceTypeCode;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL price aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class PriceType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|PriceAmount
     */
    #[JMS\Accessor(getter: 'getPriceAmount', setter: 'setPriceAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PriceAmount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PriceAmount')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $priceAmount;

    /**
     * @var null|BaseQuantity
     */
    #[JMS\Accessor(getter: 'getBaseQuantity', setter: 'setBaseQuantity')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('BaseQuantity')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\BaseQuantity')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $baseQuantity;

    /**
     * @var null|array<PriceChangeReason>
     */
    #[JMS\Accessor(getter: 'getPriceChangeReason', setter: 'setPriceChangeReason')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PriceChangeReason')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PriceChangeReason>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'PriceChangeReason', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $priceChangeReason;

    /**
     * @var null|PriceTypeCode
     */
    #[JMS\Accessor(getter: 'getPriceTypeCode', setter: 'setPriceTypeCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PriceTypeCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PriceTypeCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $priceTypeCode;

    /**
     * @var null|PriceType1
     */
    #[JMS\Accessor(getter: 'getPriceType', setter: 'setPriceType')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PriceType')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PriceType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $priceType;

    /**
     * @var null|OrderableUnitFactorRate
     */
    #[JMS\Accessor(getter: 'getOrderableUnitFactorRate', setter: 'setOrderableUnitFactorRate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('OrderableUnitFactorRate')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\OrderableUnitFactorRate')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $orderableUnitFactorRate;

    /**
     * @var null|array<ValidityPeriod>
     */
    #[JMS\Accessor(getter: 'getValidityPeriod', setter: 'setValidityPeriod')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ValidityPeriod')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ValidityPeriod>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ValidityPeriod', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $validityPeriod;

    /**
     * @var null|PriceList
     */
    #[JMS\Accessor(getter: 'getPriceList', setter: 'setPriceList')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PriceList')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\PriceList')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $priceList;

    /**
     * @var null|array<AllowanceCharge>
     */
    #[JMS\Accessor(getter: 'getAllowanceCharge', setter: 'setAllowanceCharge')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AllowanceCharge')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\AllowanceCharge>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'AllowanceCharge', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $allowanceCharge;

    /**
     * @var null|PricingExchangeRate
     */
    #[JMS\Accessor(getter: 'getPricingExchangeRate', setter: 'setPricingExchangeRate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PricingExchangeRate')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\PricingExchangeRate')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $pricingExchangeRate;

    /**
     * @return null|PriceAmount
     */
    public function getPriceAmount(): ?PriceAmount
    {
        return $this->priceAmount;
    }

    /**
     * @return PriceAmount
     */
    public function getPriceAmountWithCreate(): PriceAmount
    {
        $this->priceAmount ??= new PriceAmount();

        return $this->priceAmount;
    }

    /**
     * @param  null|PriceAmount $priceAmount
     * @return static
     */
    public function setPriceAmount(
        ?PriceAmount $priceAmount = null
    ): static {
        $this->priceAmount = $priceAmount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPriceAmount(): static
    {
        $this->priceAmount = null;

        return $this;
    }

    /**
     * @return null|BaseQuantity
     */
    public function getBaseQuantity(): ?BaseQuantity
    {
        return $this->baseQuantity;
    }

    /**
     * @return BaseQuantity
     */
    public function getBaseQuantityWithCreate(): BaseQuantity
    {
        $this->baseQuantity ??= new BaseQuantity();

        return $this->baseQuantity;
    }

    /**
     * @param  null|BaseQuantity $baseQuantity
     * @return static
     */
    public function setBaseQuantity(
        ?BaseQuantity $baseQuantity = null
    ): static {
        $this->baseQuantity = $baseQuantity;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetBaseQuantity(): static
    {
        $this->baseQuantity = null;

        return $this;
    }

    /**
     * @return null|array<PriceChangeReason>
     */
    public function getPriceChangeReason(): ?array
    {
        return $this->priceChangeReason;
    }

    /**
     * @param  null|array<PriceChangeReason> $priceChangeReason
     * @return static
     */
    public function setPriceChangeReason(
        ?array $priceChangeReason = null
    ): static {
        $this->priceChangeReason = $priceChangeReason;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPriceChangeReason(): static
    {
        $this->priceChangeReason = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearPriceChangeReason(): static
    {
        $this->priceChangeReason = [];

        return $this;
    }

    /**
     * @return null|PriceChangeReason
     */
    public function firstPriceChangeReason(): ?PriceChangeReason
    {
        $priceChangeReason = $this->priceChangeReason ?? [];
        $priceChangeReason = InvoiceSuiteArrayUtils::first($priceChangeReason);

        if (false === $priceChangeReason) {
            return null;
        }

        return $priceChangeReason;
    }

    /**
     * @return null|PriceChangeReason
     */
    public function lastPriceChangeReason(): ?PriceChangeReason
    {
        $priceChangeReason = $this->priceChangeReason ?? [];
        $priceChangeReason = InvoiceSuiteArrayUtils::last($priceChangeReason);

        if (false === $priceChangeReason) {
            return null;
        }

        return $priceChangeReason;
    }

    /**
     * @param  PriceChangeReason $priceChangeReason
     * @return static
     */
    public function addToPriceChangeReason(
        PriceChangeReason $priceChangeReason
    ): static {
        $this->priceChangeReason[] = $priceChangeReason;

        return $this;
    }

    /**
     * @return PriceChangeReason
     */
    public function addToPriceChangeReasonWithCreate(): PriceChangeReason
    {
        $this->addToPriceChangeReason($priceChangeReason = new PriceChangeReason());

        return $priceChangeReason;
    }

    /**
     * @param  PriceChangeReason $priceChangeReason
     * @return static
     */
    public function addOnceToPriceChangeReason(
        PriceChangeReason $priceChangeReason
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->priceChangeReason)) {
            $this->priceChangeReason = [];
        }

        $this->priceChangeReason[0] = $priceChangeReason;

        return $this;
    }

    /**
     * @return PriceChangeReason
     */
    public function addOnceToPriceChangeReasonWithCreate(): PriceChangeReason
    {
        if (!InvoiceSuiteArrayUtils::is($this->priceChangeReason)) {
            $this->priceChangeReason = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->priceChangeReason)) {
            $this->addOnceToPriceChangeReason(new PriceChangeReason());
        }

        return $this->priceChangeReason[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(PriceChangeReason): mixed $callback
     * @return static
     */
    public function forEachPriceChangeReason(
        callable $callback
    ): static {
        foreach ($this->priceChangeReason ?? [] as $priceChangeReason) {
            $callback($priceChangeReason);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(PriceChangeReason): mixed  $callback
     * @return array<array-key, PriceChangeReason>
     */
    public function filterPriceChangeReasons(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->priceChangeReason ?? [], $callback);
    }

    /**
     * @return null|PriceTypeCode
     */
    public function getPriceTypeCode(): ?PriceTypeCode
    {
        return $this->priceTypeCode;
    }

    /**
     * @return PriceTypeCode
     */
    public function getPriceTypeCodeWithCreate(): PriceTypeCode
    {
        $this->priceTypeCode ??= new PriceTypeCode();

        return $this->priceTypeCode;
    }

    /**
     * @param  null|PriceTypeCode $priceTypeCode
     * @return static
     */
    public function setPriceTypeCode(
        ?PriceTypeCode $priceTypeCode = null
    ): static {
        $this->priceTypeCode = $priceTypeCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPriceTypeCode(): static
    {
        $this->priceTypeCode = null;

        return $this;
    }

    /**
     * @return null|PriceType1
     */
    public function getPriceType(): ?PriceType1
    {
        return $this->priceType;
    }

    /**
     * @return PriceType1
     */
    public function getPriceTypeWithCreate(): PriceType1
    {
        $this->priceType ??= new PriceType1();

        return $this->priceType;
    }

    /**
     * @param  null|PriceType1 $priceType
     * @return static
     */
    public function setPriceType(
        ?PriceType1 $priceType = null
    ): static {
        $this->priceType = $priceType;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPriceType(): static
    {
        $this->priceType = null;

        return $this;
    }

    /**
     * @return null|OrderableUnitFactorRate
     */
    public function getOrderableUnitFactorRate(): ?OrderableUnitFactorRate
    {
        return $this->orderableUnitFactorRate;
    }

    /**
     * @return OrderableUnitFactorRate
     */
    public function getOrderableUnitFactorRateWithCreate(): OrderableUnitFactorRate
    {
        $this->orderableUnitFactorRate ??= new OrderableUnitFactorRate();

        return $this->orderableUnitFactorRate;
    }

    /**
     * @param  null|OrderableUnitFactorRate $orderableUnitFactorRate
     * @return static
     */
    public function setOrderableUnitFactorRate(
        ?OrderableUnitFactorRate $orderableUnitFactorRate = null
    ): static {
        $this->orderableUnitFactorRate = $orderableUnitFactorRate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetOrderableUnitFactorRate(): static
    {
        $this->orderableUnitFactorRate = null;

        return $this;
    }

    /**
     * @return null|array<ValidityPeriod>
     */
    public function getValidityPeriod(): ?array
    {
        return $this->validityPeriod;
    }

    /**
     * @param  null|array<ValidityPeriod> $validityPeriod
     * @return static
     */
    public function setValidityPeriod(
        ?array $validityPeriod = null
    ): static {
        $this->validityPeriod = $validityPeriod;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetValidityPeriod(): static
    {
        $this->validityPeriod = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearValidityPeriod(): static
    {
        $this->validityPeriod = [];

        return $this;
    }

    /**
     * @return null|ValidityPeriod
     */
    public function firstValidityPeriod(): ?ValidityPeriod
    {
        $validityPeriod = $this->validityPeriod ?? [];
        $validityPeriod = InvoiceSuiteArrayUtils::first($validityPeriod);

        if (false === $validityPeriod) {
            return null;
        }

        return $validityPeriod;
    }

    /**
     * @return null|ValidityPeriod
     */
    public function lastValidityPeriod(): ?ValidityPeriod
    {
        $validityPeriod = $this->validityPeriod ?? [];
        $validityPeriod = InvoiceSuiteArrayUtils::last($validityPeriod);

        if (false === $validityPeriod) {
            return null;
        }

        return $validityPeriod;
    }

    /**
     * @param  ValidityPeriod $validityPeriod
     * @return static
     */
    public function addToValidityPeriod(
        ValidityPeriod $validityPeriod
    ): static {
        $this->validityPeriod[] = $validityPeriod;

        return $this;
    }

    /**
     * @return ValidityPeriod
     */
    public function addToValidityPeriodWithCreate(): ValidityPeriod
    {
        $this->addToValidityPeriod($validityPeriod = new ValidityPeriod());

        return $validityPeriod;
    }

    /**
     * @param  ValidityPeriod $validityPeriod
     * @return static
     */
    public function addOnceToValidityPeriod(
        ValidityPeriod $validityPeriod
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->validityPeriod)) {
            $this->validityPeriod = [];
        }

        $this->validityPeriod[0] = $validityPeriod;

        return $this;
    }

    /**
     * @return ValidityPeriod
     */
    public function addOnceToValidityPeriodWithCreate(): ValidityPeriod
    {
        if (!InvoiceSuiteArrayUtils::is($this->validityPeriod)) {
            $this->validityPeriod = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->validityPeriod)) {
            $this->addOnceToValidityPeriod(new ValidityPeriod());
        }

        return $this->validityPeriod[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ValidityPeriod): mixed $callback
     * @return static
     */
    public function forEachValidityPeriod(
        callable $callback
    ): static {
        foreach ($this->validityPeriod ?? [] as $validityPeriod) {
            $callback($validityPeriod);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ValidityPeriod): mixed  $callback
     * @return array<array-key, ValidityPeriod>
     */
    public function filterValidityPeriods(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->validityPeriod ?? [], $callback);
    }

    /**
     * @return null|PriceList
     */
    public function getPriceList(): ?PriceList
    {
        return $this->priceList;
    }

    /**
     * @return PriceList
     */
    public function getPriceListWithCreate(): PriceList
    {
        $this->priceList ??= new PriceList();

        return $this->priceList;
    }

    /**
     * @param  null|PriceList $priceList
     * @return static
     */
    public function setPriceList(
        ?PriceList $priceList = null
    ): static {
        $this->priceList = $priceList;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPriceList(): static
    {
        $this->priceList = null;

        return $this;
    }

    /**
     * @return null|array<AllowanceCharge>
     */
    public function getAllowanceCharge(): ?array
    {
        return $this->allowanceCharge;
    }

    /**
     * @param  null|array<AllowanceCharge> $allowanceCharge
     * @return static
     */
    public function setAllowanceCharge(
        ?array $allowanceCharge = null
    ): static {
        $this->allowanceCharge = $allowanceCharge;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAllowanceCharge(): static
    {
        $this->allowanceCharge = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearAllowanceCharge(): static
    {
        $this->allowanceCharge = [];

        return $this;
    }

    /**
     * @return null|AllowanceCharge
     */
    public function firstAllowanceCharge(): ?AllowanceCharge
    {
        $allowanceCharge = $this->allowanceCharge ?? [];
        $allowanceCharge = InvoiceSuiteArrayUtils::first($allowanceCharge);

        if (false === $allowanceCharge) {
            return null;
        }

        return $allowanceCharge;
    }

    /**
     * @return null|AllowanceCharge
     */
    public function lastAllowanceCharge(): ?AllowanceCharge
    {
        $allowanceCharge = $this->allowanceCharge ?? [];
        $allowanceCharge = InvoiceSuiteArrayUtils::last($allowanceCharge);

        if (false === $allowanceCharge) {
            return null;
        }

        return $allowanceCharge;
    }

    /**
     * @param  AllowanceCharge $allowanceCharge
     * @return static
     */
    public function addToAllowanceCharge(
        AllowanceCharge $allowanceCharge
    ): static {
        $this->allowanceCharge[] = $allowanceCharge;

        return $this;
    }

    /**
     * @return AllowanceCharge
     */
    public function addToAllowanceChargeWithCreate(): AllowanceCharge
    {
        $this->addToAllowanceCharge($allowanceCharge = new AllowanceCharge());

        return $allowanceCharge;
    }

    /**
     * @param  AllowanceCharge $allowanceCharge
     * @return static
     */
    public function addOnceToAllowanceCharge(
        AllowanceCharge $allowanceCharge
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->allowanceCharge)) {
            $this->allowanceCharge = [];
        }

        $this->allowanceCharge[0] = $allowanceCharge;

        return $this;
    }

    /**
     * @return AllowanceCharge
     */
    public function addOnceToAllowanceChargeWithCreate(): AllowanceCharge
    {
        if (!InvoiceSuiteArrayUtils::is($this->allowanceCharge)) {
            $this->allowanceCharge = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->allowanceCharge)) {
            $this->addOnceToAllowanceCharge(new AllowanceCharge());
        }

        return $this->allowanceCharge[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(AllowanceCharge): mixed $callback
     * @return static
     */
    public function forEachAllowanceCharge(
        callable $callback
    ): static {
        foreach ($this->allowanceCharge ?? [] as $allowanceCharge) {
            $callback($allowanceCharge);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(AllowanceCharge): mixed  $callback
     * @return array<array-key, AllowanceCharge>
     */
    public function filterAllowanceCharges(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->allowanceCharge ?? [], $callback);
    }

    /**
     * @return null|PricingExchangeRate
     */
    public function getPricingExchangeRate(): ?PricingExchangeRate
    {
        return $this->pricingExchangeRate;
    }

    /**
     * @return PricingExchangeRate
     */
    public function getPricingExchangeRateWithCreate(): PricingExchangeRate
    {
        $this->pricingExchangeRate ??= new PricingExchangeRate();

        return $this->pricingExchangeRate;
    }

    /**
     * @param  null|PricingExchangeRate $pricingExchangeRate
     * @return static
     */
    public function setPricingExchangeRate(
        ?PricingExchangeRate $pricingExchangeRate = null
    ): static {
        $this->pricingExchangeRate = $pricingExchangeRate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPricingExchangeRate(): static
    {
        $this->pricingExchangeRate = null;

        return $this;
    }
}
