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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AccountingCost;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AccountingCostCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AllowanceChargeReason;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AllowanceChargeReasonCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Amount;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\BaseAmount;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MultiplierFactorNumeric;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PerUnitAmount;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\SequenceNumeric;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL allowance charge aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class AllowanceChargeType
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
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getChargeIndicator', setter: 'setChargeIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ChargeIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $chargeIndicator;

    /**
     * @var null|AllowanceChargeReasonCode
     */
    #[JMS\Accessor(getter: 'getAllowanceChargeReasonCode', setter: 'setAllowanceChargeReasonCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AllowanceChargeReasonCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AllowanceChargeReasonCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $allowanceChargeReasonCode;

    /**
     * @var null|array<AllowanceChargeReason>
     */
    #[JMS\Accessor(getter: 'getAllowanceChargeReason', setter: 'setAllowanceChargeReason')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AllowanceChargeReason')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AllowanceChargeReason>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'AllowanceChargeReason', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $allowanceChargeReason;

    /**
     * @var null|MultiplierFactorNumeric
     */
    #[JMS\Accessor(getter: 'getMultiplierFactorNumeric', setter: 'setMultiplierFactorNumeric')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MultiplierFactorNumeric')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MultiplierFactorNumeric')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $multiplierFactorNumeric;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getPrepaidIndicator', setter: 'setPrepaidIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PrepaidIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $prepaidIndicator;

    /**
     * @var null|SequenceNumeric
     */
    #[JMS\Accessor(getter: 'getSequenceNumeric', setter: 'setSequenceNumeric')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SequenceNumeric')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\SequenceNumeric')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $sequenceNumeric;

    /**
     * @var null|Amount
     */
    #[JMS\Accessor(getter: 'getAmount', setter: 'setAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Amount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Amount')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $amount;

    /**
     * @var null|BaseAmount
     */
    #[JMS\Accessor(getter: 'getBaseAmount', setter: 'setBaseAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('BaseAmount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\BaseAmount')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $baseAmount;

    /**
     * @var null|AccountingCostCode
     */
    #[JMS\Accessor(getter: 'getAccountingCostCode', setter: 'setAccountingCostCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AccountingCostCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AccountingCostCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $accountingCostCode;

    /**
     * @var null|AccountingCost
     */
    #[JMS\Accessor(getter: 'getAccountingCost', setter: 'setAccountingCost')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AccountingCost')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AccountingCost')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $accountingCost;

    /**
     * @var null|PerUnitAmount
     */
    #[JMS\Accessor(getter: 'getPerUnitAmount', setter: 'setPerUnitAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PerUnitAmount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PerUnitAmount')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $perUnitAmount;

    /**
     * @var null|array<TaxCategory>
     */
    #[JMS\Accessor(getter: 'getTaxCategory', setter: 'setTaxCategory')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TaxCategory')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\TaxCategory>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'TaxCategory', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $taxCategory;

    /**
     * @var null|TaxTotal
     */
    #[JMS\Accessor(getter: 'getTaxTotal', setter: 'setTaxTotal')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TaxTotal')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\TaxTotal')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $taxTotal;

    /**
     * @var null|array<PaymentMeans>
     */
    #[JMS\Accessor(getter: 'getPaymentMeans', setter: 'setPaymentMeans')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PaymentMeans')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\PaymentMeans>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'PaymentMeans', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $paymentMeans;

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
     * @return null|bool
     */
    public function getChargeIndicator(): ?bool
    {
        return $this->chargeIndicator;
    }

    /**
     * @param  null|bool $chargeIndicator
     * @return static
     */
    public function setChargeIndicator(
        ?bool $chargeIndicator = null
    ): static {
        $this->chargeIndicator = $chargeIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetChargeIndicator(): static
    {
        $this->chargeIndicator = null;

        return $this;
    }

    /**
     * @return null|AllowanceChargeReasonCode
     */
    public function getAllowanceChargeReasonCode(): ?AllowanceChargeReasonCode
    {
        return $this->allowanceChargeReasonCode;
    }

    /**
     * @return AllowanceChargeReasonCode
     */
    public function getAllowanceChargeReasonCodeWithCreate(): AllowanceChargeReasonCode
    {
        $this->allowanceChargeReasonCode ??= new AllowanceChargeReasonCode();

        return $this->allowanceChargeReasonCode;
    }

    /**
     * @param  null|AllowanceChargeReasonCode $allowanceChargeReasonCode
     * @return static
     */
    public function setAllowanceChargeReasonCode(
        ?AllowanceChargeReasonCode $allowanceChargeReasonCode = null
    ): static {
        $this->allowanceChargeReasonCode = $allowanceChargeReasonCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAllowanceChargeReasonCode(): static
    {
        $this->allowanceChargeReasonCode = null;

        return $this;
    }

    /**
     * @return null|array<AllowanceChargeReason>
     */
    public function getAllowanceChargeReason(): ?array
    {
        return $this->allowanceChargeReason;
    }

    /**
     * @param  null|array<AllowanceChargeReason> $allowanceChargeReason
     * @return static
     */
    public function setAllowanceChargeReason(
        ?array $allowanceChargeReason = null
    ): static {
        $this->allowanceChargeReason = $allowanceChargeReason;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAllowanceChargeReason(): static
    {
        $this->allowanceChargeReason = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearAllowanceChargeReason(): static
    {
        $this->allowanceChargeReason = [];

        return $this;
    }

    /**
     * @return null|AllowanceChargeReason
     */
    public function firstAllowanceChargeReason(): ?AllowanceChargeReason
    {
        $allowanceChargeReason = $this->allowanceChargeReason ?? [];
        $allowanceChargeReason = InvoiceSuiteArrayUtils::first($allowanceChargeReason);

        if (false === $allowanceChargeReason) {
            return null;
        }

        return $allowanceChargeReason;
    }

    /**
     * @return null|AllowanceChargeReason
     */
    public function lastAllowanceChargeReason(): ?AllowanceChargeReason
    {
        $allowanceChargeReason = $this->allowanceChargeReason ?? [];
        $allowanceChargeReason = InvoiceSuiteArrayUtils::last($allowanceChargeReason);

        if (false === $allowanceChargeReason) {
            return null;
        }

        return $allowanceChargeReason;
    }

    /**
     * @param  AllowanceChargeReason $allowanceChargeReason
     * @return static
     */
    public function addToAllowanceChargeReason(
        AllowanceChargeReason $allowanceChargeReason
    ): static {
        $this->allowanceChargeReason[] = $allowanceChargeReason;

        return $this;
    }

    /**
     * @return AllowanceChargeReason
     */
    public function addToAllowanceChargeReasonWithCreate(): AllowanceChargeReason
    {
        $this->addToAllowanceChargeReason($allowanceChargeReason = new AllowanceChargeReason());

        return $allowanceChargeReason;
    }

    /**
     * @param  AllowanceChargeReason $allowanceChargeReason
     * @return static
     */
    public function addOnceToAllowanceChargeReason(
        AllowanceChargeReason $allowanceChargeReason
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->allowanceChargeReason)) {
            $this->allowanceChargeReason = [];
        }

        $this->allowanceChargeReason[0] = $allowanceChargeReason;

        return $this;
    }

    /**
     * @return AllowanceChargeReason
     */
    public function addOnceToAllowanceChargeReasonWithCreate(): AllowanceChargeReason
    {
        if (!InvoiceSuiteArrayUtils::is($this->allowanceChargeReason)) {
            $this->allowanceChargeReason = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->allowanceChargeReason)) {
            $this->addOnceToAllowanceChargeReason(new AllowanceChargeReason());
        }

        return $this->allowanceChargeReason[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(AllowanceChargeReason): mixed $callback
     * @return static
     */
    public function forEachAllowanceChargeReason(
        callable $callback
    ): static {
        foreach ($this->allowanceChargeReason ?? [] as $allowanceChargeReason) {
            $callback($allowanceChargeReason);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(AllowanceChargeReason): mixed  $callback
     * @return array<array-key, AllowanceChargeReason>
     */
    public function filterAllowanceChargeReasons(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->allowanceChargeReason ?? [], $callback);
    }

    /**
     * @return null|MultiplierFactorNumeric
     */
    public function getMultiplierFactorNumeric(): ?MultiplierFactorNumeric
    {
        return $this->multiplierFactorNumeric;
    }

    /**
     * @return MultiplierFactorNumeric
     */
    public function getMultiplierFactorNumericWithCreate(): MultiplierFactorNumeric
    {
        $this->multiplierFactorNumeric ??= new MultiplierFactorNumeric();

        return $this->multiplierFactorNumeric;
    }

    /**
     * @param  null|MultiplierFactorNumeric $multiplierFactorNumeric
     * @return static
     */
    public function setMultiplierFactorNumeric(
        ?MultiplierFactorNumeric $multiplierFactorNumeric = null
    ): static {
        $this->multiplierFactorNumeric = $multiplierFactorNumeric;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMultiplierFactorNumeric(): static
    {
        $this->multiplierFactorNumeric = null;

        return $this;
    }

    /**
     * @return null|bool
     */
    public function getPrepaidIndicator(): ?bool
    {
        return $this->prepaidIndicator;
    }

    /**
     * @param  null|bool $prepaidIndicator
     * @return static
     */
    public function setPrepaidIndicator(
        ?bool $prepaidIndicator = null
    ): static {
        $this->prepaidIndicator = $prepaidIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPrepaidIndicator(): static
    {
        $this->prepaidIndicator = null;

        return $this;
    }

    /**
     * @return null|SequenceNumeric
     */
    public function getSequenceNumeric(): ?SequenceNumeric
    {
        return $this->sequenceNumeric;
    }

    /**
     * @return SequenceNumeric
     */
    public function getSequenceNumericWithCreate(): SequenceNumeric
    {
        $this->sequenceNumeric ??= new SequenceNumeric();

        return $this->sequenceNumeric;
    }

    /**
     * @param  null|SequenceNumeric $sequenceNumeric
     * @return static
     */
    public function setSequenceNumeric(
        ?SequenceNumeric $sequenceNumeric = null
    ): static {
        $this->sequenceNumeric = $sequenceNumeric;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSequenceNumeric(): static
    {
        $this->sequenceNumeric = null;

        return $this;
    }

    /**
     * @return null|Amount
     */
    public function getAmount(): ?Amount
    {
        return $this->amount;
    }

    /**
     * @return Amount
     */
    public function getAmountWithCreate(): Amount
    {
        $this->amount ??= new Amount();

        return $this->amount;
    }

    /**
     * @param  null|Amount $amount
     * @return static
     */
    public function setAmount(
        ?Amount $amount = null
    ): static {
        $this->amount = $amount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAmount(): static
    {
        $this->amount = null;

        return $this;
    }

    /**
     * @return null|BaseAmount
     */
    public function getBaseAmount(): ?BaseAmount
    {
        return $this->baseAmount;
    }

    /**
     * @return BaseAmount
     */
    public function getBaseAmountWithCreate(): BaseAmount
    {
        $this->baseAmount ??= new BaseAmount();

        return $this->baseAmount;
    }

    /**
     * @param  null|BaseAmount $baseAmount
     * @return static
     */
    public function setBaseAmount(
        ?BaseAmount $baseAmount = null
    ): static {
        $this->baseAmount = $baseAmount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetBaseAmount(): static
    {
        $this->baseAmount = null;

        return $this;
    }

    /**
     * @return null|AccountingCostCode
     */
    public function getAccountingCostCode(): ?AccountingCostCode
    {
        return $this->accountingCostCode;
    }

    /**
     * @return AccountingCostCode
     */
    public function getAccountingCostCodeWithCreate(): AccountingCostCode
    {
        $this->accountingCostCode ??= new AccountingCostCode();

        return $this->accountingCostCode;
    }

    /**
     * @param  null|AccountingCostCode $accountingCostCode
     * @return static
     */
    public function setAccountingCostCode(
        ?AccountingCostCode $accountingCostCode = null
    ): static {
        $this->accountingCostCode = $accountingCostCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAccountingCostCode(): static
    {
        $this->accountingCostCode = null;

        return $this;
    }

    /**
     * @return null|AccountingCost
     */
    public function getAccountingCost(): ?AccountingCost
    {
        return $this->accountingCost;
    }

    /**
     * @return AccountingCost
     */
    public function getAccountingCostWithCreate(): AccountingCost
    {
        $this->accountingCost ??= new AccountingCost();

        return $this->accountingCost;
    }

    /**
     * @param  null|AccountingCost $accountingCost
     * @return static
     */
    public function setAccountingCost(
        ?AccountingCost $accountingCost = null
    ): static {
        $this->accountingCost = $accountingCost;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAccountingCost(): static
    {
        $this->accountingCost = null;

        return $this;
    }

    /**
     * @return null|PerUnitAmount
     */
    public function getPerUnitAmount(): ?PerUnitAmount
    {
        return $this->perUnitAmount;
    }

    /**
     * @return PerUnitAmount
     */
    public function getPerUnitAmountWithCreate(): PerUnitAmount
    {
        $this->perUnitAmount ??= new PerUnitAmount();

        return $this->perUnitAmount;
    }

    /**
     * @param  null|PerUnitAmount $perUnitAmount
     * @return static
     */
    public function setPerUnitAmount(
        ?PerUnitAmount $perUnitAmount = null
    ): static {
        $this->perUnitAmount = $perUnitAmount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPerUnitAmount(): static
    {
        $this->perUnitAmount = null;

        return $this;
    }

    /**
     * @return null|array<TaxCategory>
     */
    public function getTaxCategory(): ?array
    {
        return $this->taxCategory;
    }

    /**
     * @param  null|array<TaxCategory> $taxCategory
     * @return static
     */
    public function setTaxCategory(
        ?array $taxCategory = null
    ): static {
        $this->taxCategory = $taxCategory;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTaxCategory(): static
    {
        $this->taxCategory = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearTaxCategory(): static
    {
        $this->taxCategory = [];

        return $this;
    }

    /**
     * @return null|TaxCategory
     */
    public function firstTaxCategory(): ?TaxCategory
    {
        $taxCategory = $this->taxCategory ?? [];
        $taxCategory = InvoiceSuiteArrayUtils::first($taxCategory);

        if (false === $taxCategory) {
            return null;
        }

        return $taxCategory;
    }

    /**
     * @return null|TaxCategory
     */
    public function lastTaxCategory(): ?TaxCategory
    {
        $taxCategory = $this->taxCategory ?? [];
        $taxCategory = InvoiceSuiteArrayUtils::last($taxCategory);

        if (false === $taxCategory) {
            return null;
        }

        return $taxCategory;
    }

    /**
     * @param  TaxCategory $taxCategory
     * @return static
     */
    public function addToTaxCategory(
        TaxCategory $taxCategory
    ): static {
        $this->taxCategory[] = $taxCategory;

        return $this;
    }

    /**
     * @return TaxCategory
     */
    public function addToTaxCategoryWithCreate(): TaxCategory
    {
        $this->addToTaxCategory($taxCategory = new TaxCategory());

        return $taxCategory;
    }

    /**
     * @param  TaxCategory $taxCategory
     * @return static
     */
    public function addOnceToTaxCategory(
        TaxCategory $taxCategory
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->taxCategory)) {
            $this->taxCategory = [];
        }

        $this->taxCategory[0] = $taxCategory;

        return $this;
    }

    /**
     * @return TaxCategory
     */
    public function addOnceToTaxCategoryWithCreate(): TaxCategory
    {
        if (!InvoiceSuiteArrayUtils::is($this->taxCategory)) {
            $this->taxCategory = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->taxCategory)) {
            $this->addOnceToTaxCategory(new TaxCategory());
        }

        return $this->taxCategory[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TaxCategory): mixed $callback
     * @return static
     */
    public function forEachTaxCategory(
        callable $callback
    ): static {
        foreach ($this->taxCategory ?? [] as $taxCategory) {
            $callback($taxCategory);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TaxCategory): mixed  $callback
     * @return array<array-key, TaxCategory>
     */
    public function filterTaxCategories(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->taxCategory ?? [], $callback);
    }

    /**
     * @return null|TaxTotal
     */
    public function getTaxTotal(): ?TaxTotal
    {
        return $this->taxTotal;
    }

    /**
     * @return TaxTotal
     */
    public function getTaxTotalWithCreate(): TaxTotal
    {
        $this->taxTotal ??= new TaxTotal();

        return $this->taxTotal;
    }

    /**
     * @param  null|TaxTotal $taxTotal
     * @return static
     */
    public function setTaxTotal(
        ?TaxTotal $taxTotal = null
    ): static {
        $this->taxTotal = $taxTotal;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTaxTotal(): static
    {
        $this->taxTotal = null;

        return $this;
    }

    /**
     * @return null|array<PaymentMeans>
     */
    public function getPaymentMeans(): ?array
    {
        return $this->paymentMeans;
    }

    /**
     * @param  null|array<PaymentMeans> $paymentMeans
     * @return static
     */
    public function setPaymentMeans(
        ?array $paymentMeans = null
    ): static {
        $this->paymentMeans = $paymentMeans;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPaymentMeans(): static
    {
        $this->paymentMeans = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearPaymentMeans(): static
    {
        $this->paymentMeans = [];

        return $this;
    }

    /**
     * @return null|PaymentMeans
     */
    public function firstPaymentMeans(): ?PaymentMeans
    {
        $paymentMeans = $this->paymentMeans ?? [];
        $paymentMeans = InvoiceSuiteArrayUtils::first($paymentMeans);

        if (false === $paymentMeans) {
            return null;
        }

        return $paymentMeans;
    }

    /**
     * @return null|PaymentMeans
     */
    public function lastPaymentMeans(): ?PaymentMeans
    {
        $paymentMeans = $this->paymentMeans ?? [];
        $paymentMeans = InvoiceSuiteArrayUtils::last($paymentMeans);

        if (false === $paymentMeans) {
            return null;
        }

        return $paymentMeans;
    }

    /**
     * @param  PaymentMeans $paymentMeans
     * @return static
     */
    public function addToPaymentMeans(
        PaymentMeans $paymentMeans
    ): static {
        $this->paymentMeans[] = $paymentMeans;

        return $this;
    }

    /**
     * @return PaymentMeans
     */
    public function addToPaymentMeansWithCreate(): PaymentMeans
    {
        $this->addToPaymentMeans($paymentMeans = new PaymentMeans());

        return $paymentMeans;
    }

    /**
     * @param  PaymentMeans $paymentMeans
     * @return static
     */
    public function addOnceToPaymentMeans(
        PaymentMeans $paymentMeans
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->paymentMeans)) {
            $this->paymentMeans = [];
        }

        $this->paymentMeans[0] = $paymentMeans;

        return $this;
    }

    /**
     * @return PaymentMeans
     */
    public function addOnceToPaymentMeansWithCreate(): PaymentMeans
    {
        if (!InvoiceSuiteArrayUtils::is($this->paymentMeans)) {
            $this->paymentMeans = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->paymentMeans)) {
            $this->addOnceToPaymentMeans(new PaymentMeans());
        }

        return $this->paymentMeans[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(PaymentMeans): mixed $callback
     * @return static
     */
    public function forEachPaymentMeans(
        callable $callback
    ): static {
        foreach ($this->paymentMeans ?? [] as $paymentMean) {
            $callback($paymentMean);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(PaymentMeans): mixed  $callback
     * @return array<array-key, PaymentMeans>
     */
    public function filterPaymentMeans(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->paymentMeans ?? [], $callback);
    }
}
