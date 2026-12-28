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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MeterConstant;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MeterConstantCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MeterName;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MeterNumber;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TotalDeliveredQuantity;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL meter aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class MeterType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|MeterNumber
     */
    #[JMS\Accessor(getter: 'getMeterNumber', setter: 'setMeterNumber')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MeterNumber')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MeterNumber')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $meterNumber;

    /**
     * @var null|MeterName
     */
    #[JMS\Accessor(getter: 'getMeterName', setter: 'setMeterName')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MeterName')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MeterName')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $meterName;

    /**
     * @var null|MeterConstant
     */
    #[JMS\Accessor(getter: 'getMeterConstant', setter: 'setMeterConstant')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MeterConstant')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MeterConstant')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $meterConstant;

    /**
     * @var null|MeterConstantCode
     */
    #[JMS\Accessor(getter: 'getMeterConstantCode', setter: 'setMeterConstantCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MeterConstantCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MeterConstantCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $meterConstantCode;

    /**
     * @var null|TotalDeliveredQuantity
     */
    #[JMS\Accessor(getter: 'getTotalDeliveredQuantity', setter: 'setTotalDeliveredQuantity')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TotalDeliveredQuantity')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TotalDeliveredQuantity')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $totalDeliveredQuantity;

    /**
     * @var null|array<MeterReading>
     */
    #[JMS\Accessor(getter: 'getMeterReading', setter: 'setMeterReading')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MeterReading')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\MeterReading>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'MeterReading', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $meterReading;

    /**
     * @var null|array<MeterProperty>
     */
    #[JMS\Accessor(getter: 'getMeterProperty', setter: 'setMeterProperty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MeterProperty')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\MeterProperty>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'MeterProperty', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $meterProperty;

    /**
     * @return null|MeterNumber
     */
    public function getMeterNumber(): ?MeterNumber
    {
        return $this->meterNumber;
    }

    /**
     * @return MeterNumber
     */
    public function getMeterNumberWithCreate(): MeterNumber
    {
        $this->meterNumber ??= new MeterNumber();

        return $this->meterNumber;
    }

    /**
     * @param  null|MeterNumber $meterNumber
     * @return static
     */
    public function setMeterNumber(
        ?MeterNumber $meterNumber = null
    ): static {
        $this->meterNumber = $meterNumber;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMeterNumber(): static
    {
        $this->meterNumber = null;

        return $this;
    }

    /**
     * @return null|MeterName
     */
    public function getMeterName(): ?MeterName
    {
        return $this->meterName;
    }

    /**
     * @return MeterName
     */
    public function getMeterNameWithCreate(): MeterName
    {
        $this->meterName ??= new MeterName();

        return $this->meterName;
    }

    /**
     * @param  null|MeterName $meterName
     * @return static
     */
    public function setMeterName(
        ?MeterName $meterName = null
    ): static {
        $this->meterName = $meterName;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMeterName(): static
    {
        $this->meterName = null;

        return $this;
    }

    /**
     * @return null|MeterConstant
     */
    public function getMeterConstant(): ?MeterConstant
    {
        return $this->meterConstant;
    }

    /**
     * @return MeterConstant
     */
    public function getMeterConstantWithCreate(): MeterConstant
    {
        $this->meterConstant ??= new MeterConstant();

        return $this->meterConstant;
    }

    /**
     * @param  null|MeterConstant $meterConstant
     * @return static
     */
    public function setMeterConstant(
        ?MeterConstant $meterConstant = null
    ): static {
        $this->meterConstant = $meterConstant;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMeterConstant(): static
    {
        $this->meterConstant = null;

        return $this;
    }

    /**
     * @return null|MeterConstantCode
     */
    public function getMeterConstantCode(): ?MeterConstantCode
    {
        return $this->meterConstantCode;
    }

    /**
     * @return MeterConstantCode
     */
    public function getMeterConstantCodeWithCreate(): MeterConstantCode
    {
        $this->meterConstantCode ??= new MeterConstantCode();

        return $this->meterConstantCode;
    }

    /**
     * @param  null|MeterConstantCode $meterConstantCode
     * @return static
     */
    public function setMeterConstantCode(
        ?MeterConstantCode $meterConstantCode = null
    ): static {
        $this->meterConstantCode = $meterConstantCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMeterConstantCode(): static
    {
        $this->meterConstantCode = null;

        return $this;
    }

    /**
     * @return null|TotalDeliveredQuantity
     */
    public function getTotalDeliveredQuantity(): ?TotalDeliveredQuantity
    {
        return $this->totalDeliveredQuantity;
    }

    /**
     * @return TotalDeliveredQuantity
     */
    public function getTotalDeliveredQuantityWithCreate(): TotalDeliveredQuantity
    {
        $this->totalDeliveredQuantity ??= new TotalDeliveredQuantity();

        return $this->totalDeliveredQuantity;
    }

    /**
     * @param  null|TotalDeliveredQuantity $totalDeliveredQuantity
     * @return static
     */
    public function setTotalDeliveredQuantity(
        ?TotalDeliveredQuantity $totalDeliveredQuantity = null
    ): static {
        $this->totalDeliveredQuantity = $totalDeliveredQuantity;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTotalDeliveredQuantity(): static
    {
        $this->totalDeliveredQuantity = null;

        return $this;
    }

    /**
     * @return null|array<MeterReading>
     */
    public function getMeterReading(): ?array
    {
        return $this->meterReading;
    }

    /**
     * @param  null|array<MeterReading> $meterReading
     * @return static
     */
    public function setMeterReading(
        ?array $meterReading = null
    ): static {
        $this->meterReading = $meterReading;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMeterReading(): static
    {
        $this->meterReading = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearMeterReading(): static
    {
        $this->meterReading = [];

        return $this;
    }

    /**
     * @return null|MeterReading
     */
    public function firstMeterReading(): ?MeterReading
    {
        $meterReading = $this->meterReading ?? [];
        $meterReading = InvoiceSuiteArrayUtils::first($meterReading);

        if (false === $meterReading) {
            return null;
        }

        return $meterReading;
    }

    /**
     * @return null|MeterReading
     */
    public function lastMeterReading(): ?MeterReading
    {
        $meterReading = $this->meterReading ?? [];
        $meterReading = InvoiceSuiteArrayUtils::last($meterReading);

        if (false === $meterReading) {
            return null;
        }

        return $meterReading;
    }

    /**
     * @param  MeterReading $meterReading
     * @return static
     */
    public function addToMeterReading(
        MeterReading $meterReading
    ): static {
        $this->meterReading[] = $meterReading;

        return $this;
    }

    /**
     * @return MeterReading
     */
    public function addToMeterReadingWithCreate(): MeterReading
    {
        $this->addToMeterReading($meterReading = new MeterReading());

        return $meterReading;
    }

    /**
     * @param  MeterReading $meterReading
     * @return static
     */
    public function addOnceToMeterReading(
        MeterReading $meterReading
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->meterReading)) {
            $this->meterReading = [];
        }

        $this->meterReading[0] = $meterReading;

        return $this;
    }

    /**
     * @return MeterReading
     */
    public function addOnceToMeterReadingWithCreate(): MeterReading
    {
        if (!InvoiceSuiteArrayUtils::is($this->meterReading)) {
            $this->meterReading = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->meterReading)) {
            $this->addOnceToMeterReading(new MeterReading());
        }

        return $this->meterReading[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(MeterReading): mixed $callback
     * @return static
     */
    public function forEachMeterReading(
        callable $callback
    ): static {
        foreach ($this->meterReading ?? [] as $meterReading) {
            $callback($meterReading);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(MeterReading): mixed  $callback
     * @return array<array-key, MeterReading>
     */
    public function filterMeterReadings(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->meterReading ?? [], $callback);
    }

    /**
     * @return null|array<MeterProperty>
     */
    public function getMeterProperty(): ?array
    {
        return $this->meterProperty;
    }

    /**
     * @param  null|array<MeterProperty> $meterProperty
     * @return static
     */
    public function setMeterProperty(
        ?array $meterProperty = null
    ): static {
        $this->meterProperty = $meterProperty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMeterProperty(): static
    {
        $this->meterProperty = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearMeterProperty(): static
    {
        $this->meterProperty = [];

        return $this;
    }

    /**
     * @return null|MeterProperty
     */
    public function firstMeterProperty(): ?MeterProperty
    {
        $meterProperty = $this->meterProperty ?? [];
        $meterProperty = InvoiceSuiteArrayUtils::first($meterProperty);

        if (false === $meterProperty) {
            return null;
        }

        return $meterProperty;
    }

    /**
     * @return null|MeterProperty
     */
    public function lastMeterProperty(): ?MeterProperty
    {
        $meterProperty = $this->meterProperty ?? [];
        $meterProperty = InvoiceSuiteArrayUtils::last($meterProperty);

        if (false === $meterProperty) {
            return null;
        }

        return $meterProperty;
    }

    /**
     * @param  MeterProperty $meterProperty
     * @return static
     */
    public function addToMeterProperty(
        MeterProperty $meterProperty
    ): static {
        $this->meterProperty[] = $meterProperty;

        return $this;
    }

    /**
     * @return MeterProperty
     */
    public function addToMeterPropertyWithCreate(): MeterProperty
    {
        $this->addToMeterProperty($meterProperty = new MeterProperty());

        return $meterProperty;
    }

    /**
     * @param  MeterProperty $meterProperty
     * @return static
     */
    public function addOnceToMeterProperty(
        MeterProperty $meterProperty
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->meterProperty)) {
            $this->meterProperty = [];
        }

        $this->meterProperty[0] = $meterProperty;

        return $this;
    }

    /**
     * @return MeterProperty
     */
    public function addOnceToMeterPropertyWithCreate(): MeterProperty
    {
        if (!InvoiceSuiteArrayUtils::is($this->meterProperty)) {
            $this->meterProperty = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->meterProperty)) {
            $this->addOnceToMeterProperty(new MeterProperty());
        }

        return $this->meterProperty[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(MeterProperty): mixed $callback
     * @return static
     */
    public function forEachMeterProperty(
        callable $callback
    ): static {
        foreach ($this->meterProperty ?? [] as $meterProperty) {
            $callback($meterProperty);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(MeterProperty): mixed  $callback
     * @return array<array-key, MeterProperty>
     */
    public function filterMeterProperties(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->meterProperty ?? [], $callback);
    }
}
