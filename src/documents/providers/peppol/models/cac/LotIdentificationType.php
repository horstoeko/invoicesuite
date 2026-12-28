<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\peppol\models\cac;

use DateTimeInterface;
use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\LotNumberID;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL lot identification aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class LotIdentificationType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|LotNumberID
     */
    #[JMS\Accessor(getter: 'getLotNumberID', setter: 'setLotNumberID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('LotNumberID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\LotNumberID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $lotNumberID;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getExpiryDate', setter: 'setExpiryDate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ExpiryDate')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $expiryDate;

    /**
     * @var null|array<AdditionalItemProperty>
     */
    #[JMS\Accessor(getter: 'getAdditionalItemProperty', setter: 'setAdditionalItemProperty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AdditionalItemProperty')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\AdditionalItemProperty>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'AdditionalItemProperty', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $additionalItemProperty;

    /**
     * @return null|LotNumberID
     */
    public function getLotNumberID(): ?LotNumberID
    {
        return $this->lotNumberID;
    }

    /**
     * @return LotNumberID
     */
    public function getLotNumberIDWithCreate(): LotNumberID
    {
        $this->lotNumberID ??= new LotNumberID();

        return $this->lotNumberID;
    }

    /**
     * @param  null|LotNumberID $lotNumberID
     * @return static
     */
    public function setLotNumberID(
        ?LotNumberID $lotNumberID = null
    ): static {
        $this->lotNumberID = $lotNumberID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLotNumberID(): static
    {
        $this->lotNumberID = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getExpiryDate(): ?DateTimeInterface
    {
        return $this->expiryDate;
    }

    /**
     * @param  null|DateTimeInterface $expiryDate
     * @return static
     */
    public function setExpiryDate(
        ?DateTimeInterface $expiryDate = null
    ): static {
        $this->expiryDate = $expiryDate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetExpiryDate(): static
    {
        $this->expiryDate = null;

        return $this;
    }

    /**
     * @return null|array<AdditionalItemProperty>
     */
    public function getAdditionalItemProperty(): ?array
    {
        return $this->additionalItemProperty;
    }

    /**
     * @param  null|array<AdditionalItemProperty> $additionalItemProperty
     * @return static
     */
    public function setAdditionalItemProperty(
        ?array $additionalItemProperty = null
    ): static {
        $this->additionalItemProperty = $additionalItemProperty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAdditionalItemProperty(): static
    {
        $this->additionalItemProperty = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearAdditionalItemProperty(): static
    {
        $this->additionalItemProperty = [];

        return $this;
    }

    /**
     * @return null|AdditionalItemProperty
     */
    public function firstAdditionalItemProperty(): ?AdditionalItemProperty
    {
        $additionalItemProperty = $this->additionalItemProperty ?? [];
        $additionalItemProperty = InvoiceSuiteArrayUtils::first($additionalItemProperty);

        if (false === $additionalItemProperty) {
            return null;
        }

        return $additionalItemProperty;
    }

    /**
     * @return null|AdditionalItemProperty
     */
    public function lastAdditionalItemProperty(): ?AdditionalItemProperty
    {
        $additionalItemProperty = $this->additionalItemProperty ?? [];
        $additionalItemProperty = InvoiceSuiteArrayUtils::last($additionalItemProperty);

        if (false === $additionalItemProperty) {
            return null;
        }

        return $additionalItemProperty;
    }

    /**
     * @param  AdditionalItemProperty $additionalItemProperty
     * @return static
     */
    public function addToAdditionalItemProperty(
        AdditionalItemProperty $additionalItemProperty
    ): static {
        $this->additionalItemProperty[] = $additionalItemProperty;

        return $this;
    }

    /**
     * @return AdditionalItemProperty
     */
    public function addToAdditionalItemPropertyWithCreate(): AdditionalItemProperty
    {
        $this->addToAdditionalItemProperty($additionalItemProperty = new AdditionalItemProperty());

        return $additionalItemProperty;
    }

    /**
     * @param  AdditionalItemProperty $additionalItemProperty
     * @return static
     */
    public function addOnceToAdditionalItemProperty(
        AdditionalItemProperty $additionalItemProperty
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->additionalItemProperty)) {
            $this->additionalItemProperty = [];
        }

        $this->additionalItemProperty[0] = $additionalItemProperty;

        return $this;
    }

    /**
     * @return AdditionalItemProperty
     */
    public function addOnceToAdditionalItemPropertyWithCreate(): AdditionalItemProperty
    {
        if (!InvoiceSuiteArrayUtils::is($this->additionalItemProperty)) {
            $this->additionalItemProperty = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->additionalItemProperty)) {
            $this->addOnceToAdditionalItemProperty(new AdditionalItemProperty());
        }

        return $this->additionalItemProperty[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(AdditionalItemProperty): mixed $callback
     * @return static
     */
    public function forEachAdditionalItemProperty(
        callable $callback
    ): static {
        foreach ($this->additionalItemProperty ?? [] as $additionalItemProperty) {
            $callback($additionalItemProperty);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(AdditionalItemProperty): mixed  $callback
     * @return array<array-key, AdditionalItemProperty>
     */
    public function filterAdditionalItemProperties(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->additionalItemProperty ?? [], $callback);
    }
}
