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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AverageSubsequentContractAmount;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\EstimatedOverallContractAmount;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MaximumAmount;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MinimumAmount;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MonetaryScope;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TotalAmount;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL requested tender total aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class RequestedTenderTotalType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|EstimatedOverallContractAmount
     */
    #[JMS\Accessor(getter: 'getEstimatedOverallContractAmount', setter: 'setEstimatedOverallContractAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('EstimatedOverallContractAmount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\EstimatedOverallContractAmount')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $estimatedOverallContractAmount;

    /**
     * @var null|TotalAmount
     */
    #[JMS\Accessor(getter: 'getTotalAmount', setter: 'setTotalAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TotalAmount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TotalAmount')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $totalAmount;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getTaxIncludedIndicator', setter: 'setTaxIncludedIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TaxIncludedIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $taxIncludedIndicator;

    /**
     * @var null|MinimumAmount
     */
    #[JMS\Accessor(getter: 'getMinimumAmount', setter: 'setMinimumAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MinimumAmount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MinimumAmount')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $minimumAmount;

    /**
     * @var null|MaximumAmount
     */
    #[JMS\Accessor(getter: 'getMaximumAmount', setter: 'setMaximumAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MaximumAmount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MaximumAmount')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $maximumAmount;

    /**
     * @var null|array<MonetaryScope>
     */
    #[JMS\Accessor(getter: 'getMonetaryScope', setter: 'setMonetaryScope')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MonetaryScope')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MonetaryScope>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'MonetaryScope', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $monetaryScope;

    /**
     * @var null|AverageSubsequentContractAmount
     */
    #[JMS\Accessor(getter: 'getAverageSubsequentContractAmount', setter: 'setAverageSubsequentContractAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AverageSubsequentContractAmount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AverageSubsequentContractAmount')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $averageSubsequentContractAmount;

    /**
     * @var null|array<ApplicableTaxCategory>
     */
    #[JMS\Accessor(getter: 'getApplicableTaxCategory', setter: 'setApplicableTaxCategory')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ApplicableTaxCategory')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ApplicableTaxCategory>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ApplicableTaxCategory', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $applicableTaxCategory;

    /**
     * @return null|EstimatedOverallContractAmount
     */
    public function getEstimatedOverallContractAmount(): ?EstimatedOverallContractAmount
    {
        return $this->estimatedOverallContractAmount;
    }

    /**
     * @return EstimatedOverallContractAmount
     */
    public function getEstimatedOverallContractAmountWithCreate(): EstimatedOverallContractAmount
    {
        $this->estimatedOverallContractAmount ??= new EstimatedOverallContractAmount();

        return $this->estimatedOverallContractAmount;
    }

    /**
     * @param  null|EstimatedOverallContractAmount $estimatedOverallContractAmount
     * @return static
     */
    public function setEstimatedOverallContractAmount(
        ?EstimatedOverallContractAmount $estimatedOverallContractAmount = null,
    ): static {
        $this->estimatedOverallContractAmount = $estimatedOverallContractAmount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetEstimatedOverallContractAmount(): static
    {
        $this->estimatedOverallContractAmount = null;

        return $this;
    }

    /**
     * @return null|TotalAmount
     */
    public function getTotalAmount(): ?TotalAmount
    {
        return $this->totalAmount;
    }

    /**
     * @return TotalAmount
     */
    public function getTotalAmountWithCreate(): TotalAmount
    {
        $this->totalAmount ??= new TotalAmount();

        return $this->totalAmount;
    }

    /**
     * @param  null|TotalAmount $totalAmount
     * @return static
     */
    public function setTotalAmount(
        ?TotalAmount $totalAmount = null
    ): static {
        $this->totalAmount = $totalAmount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTotalAmount(): static
    {
        $this->totalAmount = null;

        return $this;
    }

    /**
     * @return null|bool
     */
    public function getTaxIncludedIndicator(): ?bool
    {
        return $this->taxIncludedIndicator;
    }

    /**
     * @param  null|bool $taxIncludedIndicator
     * @return static
     */
    public function setTaxIncludedIndicator(
        ?bool $taxIncludedIndicator = null
    ): static {
        $this->taxIncludedIndicator = $taxIncludedIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTaxIncludedIndicator(): static
    {
        $this->taxIncludedIndicator = null;

        return $this;
    }

    /**
     * @return null|MinimumAmount
     */
    public function getMinimumAmount(): ?MinimumAmount
    {
        return $this->minimumAmount;
    }

    /**
     * @return MinimumAmount
     */
    public function getMinimumAmountWithCreate(): MinimumAmount
    {
        $this->minimumAmount ??= new MinimumAmount();

        return $this->minimumAmount;
    }

    /**
     * @param  null|MinimumAmount $minimumAmount
     * @return static
     */
    public function setMinimumAmount(
        ?MinimumAmount $minimumAmount = null
    ): static {
        $this->minimumAmount = $minimumAmount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMinimumAmount(): static
    {
        $this->minimumAmount = null;

        return $this;
    }

    /**
     * @return null|MaximumAmount
     */
    public function getMaximumAmount(): ?MaximumAmount
    {
        return $this->maximumAmount;
    }

    /**
     * @return MaximumAmount
     */
    public function getMaximumAmountWithCreate(): MaximumAmount
    {
        $this->maximumAmount ??= new MaximumAmount();

        return $this->maximumAmount;
    }

    /**
     * @param  null|MaximumAmount $maximumAmount
     * @return static
     */
    public function setMaximumAmount(
        ?MaximumAmount $maximumAmount = null
    ): static {
        $this->maximumAmount = $maximumAmount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMaximumAmount(): static
    {
        $this->maximumAmount = null;

        return $this;
    }

    /**
     * @return null|array<MonetaryScope>
     */
    public function getMonetaryScope(): ?array
    {
        return $this->monetaryScope;
    }

    /**
     * @param  null|array<MonetaryScope> $monetaryScope
     * @return static
     */
    public function setMonetaryScope(
        ?array $monetaryScope = null
    ): static {
        $this->monetaryScope = $monetaryScope;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMonetaryScope(): static
    {
        $this->monetaryScope = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearMonetaryScope(): static
    {
        $this->monetaryScope = [];

        return $this;
    }

    /**
     * @return null|MonetaryScope
     */
    public function firstMonetaryScope(): ?MonetaryScope
    {
        $monetaryScope = $this->monetaryScope ?? [];
        $monetaryScope = InvoiceSuiteArrayUtils::first($monetaryScope);

        if (false === $monetaryScope) {
            return null;
        }

        return $monetaryScope;
    }

    /**
     * @return null|MonetaryScope
     */
    public function lastMonetaryScope(): ?MonetaryScope
    {
        $monetaryScope = $this->monetaryScope ?? [];
        $monetaryScope = InvoiceSuiteArrayUtils::last($monetaryScope);

        if (false === $monetaryScope) {
            return null;
        }

        return $monetaryScope;
    }

    /**
     * @param  MonetaryScope $monetaryScope
     * @return static
     */
    public function addToMonetaryScope(
        MonetaryScope $monetaryScope
    ): static {
        $this->monetaryScope[] = $monetaryScope;

        return $this;
    }

    /**
     * @return MonetaryScope
     */
    public function addToMonetaryScopeWithCreate(): MonetaryScope
    {
        $this->addToMonetaryScope($monetaryScope = new MonetaryScope());

        return $monetaryScope;
    }

    /**
     * @param  MonetaryScope $monetaryScope
     * @return static
     */
    public function addOnceToMonetaryScope(
        MonetaryScope $monetaryScope
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->monetaryScope)) {
            $this->monetaryScope = [];
        }

        $this->monetaryScope[0] = $monetaryScope;

        return $this;
    }

    /**
     * @return MonetaryScope
     */
    public function addOnceToMonetaryScopeWithCreate(): MonetaryScope
    {
        if (!InvoiceSuiteArrayUtils::is($this->monetaryScope)) {
            $this->monetaryScope = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->monetaryScope)) {
            $this->addOnceToMonetaryScope(new MonetaryScope());
        }

        return $this->monetaryScope[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(MonetaryScope): mixed $callback
     * @return static
     */
    public function forEachMonetaryScope(
        callable $callback
    ): static {
        foreach ($this->monetaryScope ?? [] as $monetaryScope) {
            $callback($monetaryScope);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(MonetaryScope): mixed  $callback
     * @return array<array-key, MonetaryScope>
     */
    public function filterMonetaryScopes(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->monetaryScope ?? [], $callback);
    }

    /**
     * @return null|AverageSubsequentContractAmount
     */
    public function getAverageSubsequentContractAmount(): ?AverageSubsequentContractAmount
    {
        return $this->averageSubsequentContractAmount;
    }

    /**
     * @return AverageSubsequentContractAmount
     */
    public function getAverageSubsequentContractAmountWithCreate(): AverageSubsequentContractAmount
    {
        $this->averageSubsequentContractAmount ??= new AverageSubsequentContractAmount();

        return $this->averageSubsequentContractAmount;
    }

    /**
     * @param  null|AverageSubsequentContractAmount $averageSubsequentContractAmount
     * @return static
     */
    public function setAverageSubsequentContractAmount(
        ?AverageSubsequentContractAmount $averageSubsequentContractAmount = null,
    ): static {
        $this->averageSubsequentContractAmount = $averageSubsequentContractAmount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAverageSubsequentContractAmount(): static
    {
        $this->averageSubsequentContractAmount = null;

        return $this;
    }

    /**
     * @return null|array<ApplicableTaxCategory>
     */
    public function getApplicableTaxCategory(): ?array
    {
        return $this->applicableTaxCategory;
    }

    /**
     * @param  null|array<ApplicableTaxCategory> $applicableTaxCategory
     * @return static
     */
    public function setApplicableTaxCategory(
        ?array $applicableTaxCategory = null
    ): static {
        $this->applicableTaxCategory = $applicableTaxCategory;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetApplicableTaxCategory(): static
    {
        $this->applicableTaxCategory = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearApplicableTaxCategory(): static
    {
        $this->applicableTaxCategory = [];

        return $this;
    }

    /**
     * @return null|ApplicableTaxCategory
     */
    public function firstApplicableTaxCategory(): ?ApplicableTaxCategory
    {
        $applicableTaxCategory = $this->applicableTaxCategory ?? [];
        $applicableTaxCategory = InvoiceSuiteArrayUtils::first($applicableTaxCategory);

        if (false === $applicableTaxCategory) {
            return null;
        }

        return $applicableTaxCategory;
    }

    /**
     * @return null|ApplicableTaxCategory
     */
    public function lastApplicableTaxCategory(): ?ApplicableTaxCategory
    {
        $applicableTaxCategory = $this->applicableTaxCategory ?? [];
        $applicableTaxCategory = InvoiceSuiteArrayUtils::last($applicableTaxCategory);

        if (false === $applicableTaxCategory) {
            return null;
        }

        return $applicableTaxCategory;
    }

    /**
     * @param  ApplicableTaxCategory $applicableTaxCategory
     * @return static
     */
    public function addToApplicableTaxCategory(
        ApplicableTaxCategory $applicableTaxCategory
    ): static {
        $this->applicableTaxCategory[] = $applicableTaxCategory;

        return $this;
    }

    /**
     * @return ApplicableTaxCategory
     */
    public function addToApplicableTaxCategoryWithCreate(): ApplicableTaxCategory
    {
        $this->addToApplicableTaxCategory($applicableTaxCategory = new ApplicableTaxCategory());

        return $applicableTaxCategory;
    }

    /**
     * @param  ApplicableTaxCategory $applicableTaxCategory
     * @return static
     */
    public function addOnceToApplicableTaxCategory(
        ApplicableTaxCategory $applicableTaxCategory
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->applicableTaxCategory)) {
            $this->applicableTaxCategory = [];
        }

        $this->applicableTaxCategory[0] = $applicableTaxCategory;

        return $this;
    }

    /**
     * @return ApplicableTaxCategory
     */
    public function addOnceToApplicableTaxCategoryWithCreate(): ApplicableTaxCategory
    {
        if (!InvoiceSuiteArrayUtils::is($this->applicableTaxCategory)) {
            $this->applicableTaxCategory = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->applicableTaxCategory)) {
            $this->addOnceToApplicableTaxCategory(new ApplicableTaxCategory());
        }

        return $this->applicableTaxCategory[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ApplicableTaxCategory): mixed $callback
     * @return static
     */
    public function forEachApplicableTaxCategory(
        callable $callback
    ): static {
        foreach ($this->applicableTaxCategory ?? [] as $applicableTaxCategory) {
            $callback($applicableTaxCategory);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ApplicableTaxCategory): mixed  $callback
     * @return array<array-key, ApplicableTaxCategory>
     */
    public function filterApplicableTaxCategories(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->applicableTaxCategory ?? [], $callback);
    }
}
