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
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL pricing reference aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class PricingReferenceType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|OriginalItemLocationQuantity
     */
    #[JMS\Accessor(getter: 'getOriginalItemLocationQuantity', setter: 'setOriginalItemLocationQuantity')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('OriginalItemLocationQuantity')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\OriginalItemLocationQuantity')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $originalItemLocationQuantity;

    /**
     * @var null|array<AlternativeConditionPrice>
     */
    #[JMS\Accessor(getter: 'getAlternativeConditionPrice', setter: 'setAlternativeConditionPrice')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AlternativeConditionPrice')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\AlternativeConditionPrice>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'AlternativeConditionPrice', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $alternativeConditionPrice;

    /**
     * @return null|OriginalItemLocationQuantity
     */
    public function getOriginalItemLocationQuantity(): ?OriginalItemLocationQuantity
    {
        return $this->originalItemLocationQuantity;
    }

    /**
     * @return OriginalItemLocationQuantity
     */
    public function getOriginalItemLocationQuantityWithCreate(): OriginalItemLocationQuantity
    {
        $this->originalItemLocationQuantity ??= new OriginalItemLocationQuantity();

        return $this->originalItemLocationQuantity;
    }

    /**
     * @param  null|OriginalItemLocationQuantity $originalItemLocationQuantity
     * @return static
     */
    public function setOriginalItemLocationQuantity(
        ?OriginalItemLocationQuantity $originalItemLocationQuantity = null,
    ): static {
        $this->originalItemLocationQuantity = $originalItemLocationQuantity;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetOriginalItemLocationQuantity(): static
    {
        $this->originalItemLocationQuantity = null;

        return $this;
    }

    /**
     * @return null|array<AlternativeConditionPrice>
     */
    public function getAlternativeConditionPrice(): ?array
    {
        return $this->alternativeConditionPrice;
    }

    /**
     * @param  null|array<AlternativeConditionPrice> $alternativeConditionPrice
     * @return static
     */
    public function setAlternativeConditionPrice(
        ?array $alternativeConditionPrice = null
    ): static {
        $this->alternativeConditionPrice = $alternativeConditionPrice;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAlternativeConditionPrice(): static
    {
        $this->alternativeConditionPrice = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearAlternativeConditionPrice(): static
    {
        $this->alternativeConditionPrice = [];

        return $this;
    }

    /**
     * @return null|AlternativeConditionPrice
     */
    public function firstAlternativeConditionPrice(): ?AlternativeConditionPrice
    {
        $alternativeConditionPrice = $this->alternativeConditionPrice ?? [];
        $alternativeConditionPrice = InvoiceSuiteArrayUtils::first($alternativeConditionPrice);

        if (false === $alternativeConditionPrice) {
            return null;
        }

        return $alternativeConditionPrice;
    }

    /**
     * @return null|AlternativeConditionPrice
     */
    public function lastAlternativeConditionPrice(): ?AlternativeConditionPrice
    {
        $alternativeConditionPrice = $this->alternativeConditionPrice ?? [];
        $alternativeConditionPrice = InvoiceSuiteArrayUtils::last($alternativeConditionPrice);

        if (false === $alternativeConditionPrice) {
            return null;
        }

        return $alternativeConditionPrice;
    }

    /**
     * @param  AlternativeConditionPrice $alternativeConditionPrice
     * @return static
     */
    public function addToAlternativeConditionPrice(
        AlternativeConditionPrice $alternativeConditionPrice
    ): static {
        $this->alternativeConditionPrice[] = $alternativeConditionPrice;

        return $this;
    }

    /**
     * @return AlternativeConditionPrice
     */
    public function addToAlternativeConditionPriceWithCreate(): AlternativeConditionPrice
    {
        $this->addToAlternativeConditionPrice($alternativeConditionPrice = new AlternativeConditionPrice());

        return $alternativeConditionPrice;
    }

    /**
     * @param  AlternativeConditionPrice $alternativeConditionPrice
     * @return static
     */
    public function addOnceToAlternativeConditionPrice(
        AlternativeConditionPrice $alternativeConditionPrice
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->alternativeConditionPrice)) {
            $this->alternativeConditionPrice = [];
        }

        $this->alternativeConditionPrice[0] = $alternativeConditionPrice;

        return $this;
    }

    /**
     * @return AlternativeConditionPrice
     */
    public function addOnceToAlternativeConditionPriceWithCreate(): AlternativeConditionPrice
    {
        if (!InvoiceSuiteArrayUtils::is($this->alternativeConditionPrice)) {
            $this->alternativeConditionPrice = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->alternativeConditionPrice)) {
            $this->addOnceToAlternativeConditionPrice(new AlternativeConditionPrice());
        }

        return $this->alternativeConditionPrice[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(AlternativeConditionPrice): mixed $callback
     * @return static
     */
    public function forEachAlternativeConditionPrice(
        callable $callback
    ): static {
        foreach ($this->alternativeConditionPrice ?? [] as $alternativeConditionPrice) {
            $callback($alternativeConditionPrice);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(AlternativeConditionPrice): mixed  $callback
     * @return array<array-key, AlternativeConditionPrice>
     */
    public function filterAlternativeConditionPrices(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->alternativeConditionPrice ?? [], $callback);
    }
}
