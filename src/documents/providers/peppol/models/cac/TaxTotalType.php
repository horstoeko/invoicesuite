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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\RoundingAmount;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TaxAmount;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL tax total aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class TaxTotalType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|TaxAmount
     */
    #[JMS\Accessor(getter: 'getTaxAmount', setter: 'setTaxAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TaxAmount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TaxAmount')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $taxAmount;

    /**
     * @var null|RoundingAmount
     */
    #[JMS\Accessor(getter: 'getRoundingAmount', setter: 'setRoundingAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('RoundingAmount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\RoundingAmount')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $roundingAmount;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getTaxEvidenceIndicator', setter: 'setTaxEvidenceIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TaxEvidenceIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $taxEvidenceIndicator;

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
     * @var null|array<TaxSubtotal>
     */
    #[JMS\Accessor(getter: 'getTaxSubtotal', setter: 'setTaxSubtotal')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TaxSubtotal')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\TaxSubtotal>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'TaxSubtotal', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $taxSubtotal;

    /**
     * @return null|TaxAmount
     */
    public function getTaxAmount(): ?TaxAmount
    {
        return $this->taxAmount;
    }

    /**
     * @return TaxAmount
     */
    public function getTaxAmountWithCreate(): TaxAmount
    {
        $this->taxAmount ??= new TaxAmount();

        return $this->taxAmount;
    }

    /**
     * @param  null|TaxAmount $taxAmount
     * @return static
     */
    public function setTaxAmount(
        ?TaxAmount $taxAmount = null
    ): static {
        $this->taxAmount = $taxAmount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTaxAmount(): static
    {
        $this->taxAmount = null;

        return $this;
    }

    /**
     * @return null|RoundingAmount
     */
    public function getRoundingAmount(): ?RoundingAmount
    {
        return $this->roundingAmount;
    }

    /**
     * @return RoundingAmount
     */
    public function getRoundingAmountWithCreate(): RoundingAmount
    {
        $this->roundingAmount ??= new RoundingAmount();

        return $this->roundingAmount;
    }

    /**
     * @param  null|RoundingAmount $roundingAmount
     * @return static
     */
    public function setRoundingAmount(
        ?RoundingAmount $roundingAmount = null
    ): static {
        $this->roundingAmount = $roundingAmount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRoundingAmount(): static
    {
        $this->roundingAmount = null;

        return $this;
    }

    /**
     * @return null|bool
     */
    public function getTaxEvidenceIndicator(): ?bool
    {
        return $this->taxEvidenceIndicator;
    }

    /**
     * @param  null|bool $taxEvidenceIndicator
     * @return static
     */
    public function setTaxEvidenceIndicator(
        ?bool $taxEvidenceIndicator = null
    ): static {
        $this->taxEvidenceIndicator = $taxEvidenceIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTaxEvidenceIndicator(): static
    {
        $this->taxEvidenceIndicator = null;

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
     * @return null|array<TaxSubtotal>
     */
    public function getTaxSubtotal(): ?array
    {
        return $this->taxSubtotal;
    }

    /**
     * @param  null|array<TaxSubtotal> $taxSubtotal
     * @return static
     */
    public function setTaxSubtotal(
        ?array $taxSubtotal = null
    ): static {
        $this->taxSubtotal = $taxSubtotal;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTaxSubtotal(): static
    {
        $this->taxSubtotal = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearTaxSubtotal(): static
    {
        $this->taxSubtotal = [];

        return $this;
    }

    /**
     * @return null|TaxSubtotal
     */
    public function firstTaxSubtotal(): ?TaxSubtotal
    {
        $taxSubtotal = $this->taxSubtotal ?? [];
        $taxSubtotal = InvoiceSuiteArrayUtils::first($taxSubtotal);

        if (false === $taxSubtotal) {
            return null;
        }

        return $taxSubtotal;
    }

    /**
     * @return null|TaxSubtotal
     */
    public function lastTaxSubtotal(): ?TaxSubtotal
    {
        $taxSubtotal = $this->taxSubtotal ?? [];
        $taxSubtotal = InvoiceSuiteArrayUtils::last($taxSubtotal);

        if (false === $taxSubtotal) {
            return null;
        }

        return $taxSubtotal;
    }

    /**
     * @param  TaxSubtotal $taxSubtotal
     * @return static
     */
    public function addToTaxSubtotal(
        TaxSubtotal $taxSubtotal
    ): static {
        $this->taxSubtotal[] = $taxSubtotal;

        return $this;
    }

    /**
     * @return TaxSubtotal
     */
    public function addToTaxSubtotalWithCreate(): TaxSubtotal
    {
        $this->addToTaxSubtotal($taxSubtotal = new TaxSubtotal());

        return $taxSubtotal;
    }

    /**
     * @param  TaxSubtotal $taxSubtotal
     * @return static
     */
    public function addOnceToTaxSubtotal(
        TaxSubtotal $taxSubtotal
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->taxSubtotal)) {
            $this->taxSubtotal = [];
        }

        $this->taxSubtotal[0] = $taxSubtotal;

        return $this;
    }

    /**
     * @return TaxSubtotal
     */
    public function addOnceToTaxSubtotalWithCreate(): TaxSubtotal
    {
        if (!InvoiceSuiteArrayUtils::is($this->taxSubtotal)) {
            $this->taxSubtotal = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->taxSubtotal)) {
            $this->addOnceToTaxSubtotal(new TaxSubtotal());
        }

        return $this->taxSubtotal[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TaxSubtotal): mixed $callback
     * @return static
     */
    public function forEachTaxSubtotal(
        callable $callback
    ): static {
        foreach ($this->taxSubtotal ?? [] as $taxSubtotal) {
            $callback($taxSubtotal);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TaxSubtotal): mixed  $callback
     * @return array<array-key, TaxSubtotal>
     */
    public function filterTaxSubtotals(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->taxSubtotal ?? [], $callback);
    }
}
