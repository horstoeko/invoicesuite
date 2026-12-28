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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Amount;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Description;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MaximumPercent;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MinimumPercent;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Rate;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\SubcontractingConditionsCode;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL subcontract terms aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class SubcontractTermsType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|Rate
     */
    #[JMS\Accessor(getter: 'getRate', setter: 'setRate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Rate')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Rate')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $rate;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getUnknownPriceIndicator', setter: 'setUnknownPriceIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('UnknownPriceIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $unknownPriceIndicator;

    /**
     * @var null|array<Description>
     */
    #[JMS\Accessor(getter: 'getDescription', setter: 'setDescription')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Description')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Description>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'Description', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $description;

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
     * @var null|SubcontractingConditionsCode
     */
    #[JMS\Accessor(getter: 'getSubcontractingConditionsCode', setter: 'setSubcontractingConditionsCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SubcontractingConditionsCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\SubcontractingConditionsCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $subcontractingConditionsCode;

    /**
     * @var null|MaximumPercent
     */
    #[JMS\Accessor(getter: 'getMaximumPercent', setter: 'setMaximumPercent')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MaximumPercent')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MaximumPercent')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $maximumPercent;

    /**
     * @var null|MinimumPercent
     */
    #[JMS\Accessor(getter: 'getMinimumPercent', setter: 'setMinimumPercent')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MinimumPercent')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MinimumPercent')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $minimumPercent;

    /**
     * @return null|Rate
     */
    public function getRate(): ?Rate
    {
        return $this->rate;
    }

    /**
     * @return Rate
     */
    public function getRateWithCreate(): Rate
    {
        $this->rate ??= new Rate();

        return $this->rate;
    }

    /**
     * @param  null|Rate $rate
     * @return static
     */
    public function setRate(
        ?Rate $rate = null
    ): static {
        $this->rate = $rate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRate(): static
    {
        $this->rate = null;

        return $this;
    }

    /**
     * @return null|bool
     */
    public function getUnknownPriceIndicator(): ?bool
    {
        return $this->unknownPriceIndicator;
    }

    /**
     * @param  null|bool $unknownPriceIndicator
     * @return static
     */
    public function setUnknownPriceIndicator(
        ?bool $unknownPriceIndicator = null
    ): static {
        $this->unknownPriceIndicator = $unknownPriceIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetUnknownPriceIndicator(): static
    {
        $this->unknownPriceIndicator = null;

        return $this;
    }

    /**
     * @return null|array<Description>
     */
    public function getDescription(): ?array
    {
        return $this->description;
    }

    /**
     * @param  null|array<Description> $description
     * @return static
     */
    public function setDescription(
        ?array $description = null
    ): static {
        $this->description = $description;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDescription(): static
    {
        $this->description = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearDescription(): static
    {
        $this->description = [];

        return $this;
    }

    /**
     * @return null|Description
     */
    public function firstDescription(): ?Description
    {
        $description = $this->description ?? [];
        $description = InvoiceSuiteArrayUtils::first($description);

        if (false === $description) {
            return null;
        }

        return $description;
    }

    /**
     * @return null|Description
     */
    public function lastDescription(): ?Description
    {
        $description = $this->description ?? [];
        $description = InvoiceSuiteArrayUtils::last($description);

        if (false === $description) {
            return null;
        }

        return $description;
    }

    /**
     * @param  Description $description
     * @return static
     */
    public function addToDescription(
        Description $description
    ): static {
        $this->description[] = $description;

        return $this;
    }

    /**
     * @return Description
     */
    public function addToDescriptionWithCreate(): Description
    {
        $this->addToDescription($description = new Description());

        return $description;
    }

    /**
     * @param  Description $description
     * @return static
     */
    public function addOnceToDescription(
        Description $description
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->description)) {
            $this->description = [];
        }

        $this->description[0] = $description;

        return $this;
    }

    /**
     * @return Description
     */
    public function addOnceToDescriptionWithCreate(): Description
    {
        if (!InvoiceSuiteArrayUtils::is($this->description)) {
            $this->description = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->description)) {
            $this->addOnceToDescription(new Description());
        }

        return $this->description[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Description): mixed $callback
     * @return static
     */
    public function forEachDescription(
        callable $callback
    ): static {
        foreach ($this->description ?? [] as $description) {
            $callback($description);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Description): mixed  $callback
     * @return array<array-key, Description>
     */
    public function filterDescriptions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->description ?? [], $callback);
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
     * @return null|SubcontractingConditionsCode
     */
    public function getSubcontractingConditionsCode(): ?SubcontractingConditionsCode
    {
        return $this->subcontractingConditionsCode;
    }

    /**
     * @return SubcontractingConditionsCode
     */
    public function getSubcontractingConditionsCodeWithCreate(): SubcontractingConditionsCode
    {
        $this->subcontractingConditionsCode ??= new SubcontractingConditionsCode();

        return $this->subcontractingConditionsCode;
    }

    /**
     * @param  null|SubcontractingConditionsCode $subcontractingConditionsCode
     * @return static
     */
    public function setSubcontractingConditionsCode(
        ?SubcontractingConditionsCode $subcontractingConditionsCode = null,
    ): static {
        $this->subcontractingConditionsCode = $subcontractingConditionsCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSubcontractingConditionsCode(): static
    {
        $this->subcontractingConditionsCode = null;

        return $this;
    }

    /**
     * @return null|MaximumPercent
     */
    public function getMaximumPercent(): ?MaximumPercent
    {
        return $this->maximumPercent;
    }

    /**
     * @return MaximumPercent
     */
    public function getMaximumPercentWithCreate(): MaximumPercent
    {
        $this->maximumPercent ??= new MaximumPercent();

        return $this->maximumPercent;
    }

    /**
     * @param  null|MaximumPercent $maximumPercent
     * @return static
     */
    public function setMaximumPercent(
        ?MaximumPercent $maximumPercent = null
    ): static {
        $this->maximumPercent = $maximumPercent;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMaximumPercent(): static
    {
        $this->maximumPercent = null;

        return $this;
    }

    /**
     * @return null|MinimumPercent
     */
    public function getMinimumPercent(): ?MinimumPercent
    {
        return $this->minimumPercent;
    }

    /**
     * @return MinimumPercent
     */
    public function getMinimumPercentWithCreate(): MinimumPercent
    {
        $this->minimumPercent ??= new MinimumPercent();

        return $this->minimumPercent;
    }

    /**
     * @param  null|MinimumPercent $minimumPercent
     * @return static
     */
    public function setMinimumPercent(
        ?MinimumPercent $minimumPercent = null
    ): static {
        $this->minimumPercent = $minimumPercent;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMinimumPercent(): static
    {
        $this->minimumPercent = null;

        return $this;
    }
}
