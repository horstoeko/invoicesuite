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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\BarcodeSymbologyID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ExtendedID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ID;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL item identification aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class ItemIdentificationType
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
     * @var null|ExtendedID
     */
    #[JMS\Accessor(getter: 'getExtendedID', setter: 'setExtendedID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ExtendedID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ExtendedID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $extendedID;

    /**
     * @var null|BarcodeSymbologyID
     */
    #[JMS\Accessor(getter: 'getBarcodeSymbologyID', setter: 'setBarcodeSymbologyID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('BarcodeSymbologyID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\BarcodeSymbologyID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $barcodeSymbologyID;

    /**
     * @var null|array<PhysicalAttribute>
     */
    #[JMS\Accessor(getter: 'getPhysicalAttribute', setter: 'setPhysicalAttribute')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PhysicalAttribute')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\PhysicalAttribute>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'PhysicalAttribute', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $physicalAttribute;

    /**
     * @var null|array<MeasurementDimension>
     */
    #[JMS\Accessor(getter: 'getMeasurementDimension', setter: 'setMeasurementDimension')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MeasurementDimension')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\MeasurementDimension>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'MeasurementDimension', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $measurementDimension;

    /**
     * @var null|IssuerParty
     */
    #[JMS\Accessor(getter: 'getIssuerParty', setter: 'setIssuerParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('IssuerParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\IssuerParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $issuerParty;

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
     * @return null|ExtendedID
     */
    public function getExtendedID(): ?ExtendedID
    {
        return $this->extendedID;
    }

    /**
     * @return ExtendedID
     */
    public function getExtendedIDWithCreate(): ExtendedID
    {
        $this->extendedID ??= new ExtendedID();

        return $this->extendedID;
    }

    /**
     * @param  null|ExtendedID $extendedID
     * @return static
     */
    public function setExtendedID(
        ?ExtendedID $extendedID = null
    ): static {
        $this->extendedID = $extendedID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetExtendedID(): static
    {
        $this->extendedID = null;

        return $this;
    }

    /**
     * @return null|BarcodeSymbologyID
     */
    public function getBarcodeSymbologyID(): ?BarcodeSymbologyID
    {
        return $this->barcodeSymbologyID;
    }

    /**
     * @return BarcodeSymbologyID
     */
    public function getBarcodeSymbologyIDWithCreate(): BarcodeSymbologyID
    {
        $this->barcodeSymbologyID ??= new BarcodeSymbologyID();

        return $this->barcodeSymbologyID;
    }

    /**
     * @param  null|BarcodeSymbologyID $barcodeSymbologyID
     * @return static
     */
    public function setBarcodeSymbologyID(
        ?BarcodeSymbologyID $barcodeSymbologyID = null
    ): static {
        $this->barcodeSymbologyID = $barcodeSymbologyID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetBarcodeSymbologyID(): static
    {
        $this->barcodeSymbologyID = null;

        return $this;
    }

    /**
     * @return null|array<PhysicalAttribute>
     */
    public function getPhysicalAttribute(): ?array
    {
        return $this->physicalAttribute;
    }

    /**
     * @param  null|array<PhysicalAttribute> $physicalAttribute
     * @return static
     */
    public function setPhysicalAttribute(
        ?array $physicalAttribute = null
    ): static {
        $this->physicalAttribute = $physicalAttribute;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPhysicalAttribute(): static
    {
        $this->physicalAttribute = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearPhysicalAttribute(): static
    {
        $this->physicalAttribute = [];

        return $this;
    }

    /**
     * @return null|PhysicalAttribute
     */
    public function firstPhysicalAttribute(): ?PhysicalAttribute
    {
        $physicalAttribute = $this->physicalAttribute ?? [];
        $physicalAttribute = InvoiceSuiteArrayUtils::first($physicalAttribute);

        if (false === $physicalAttribute) {
            return null;
        }

        return $physicalAttribute;
    }

    /**
     * @return null|PhysicalAttribute
     */
    public function lastPhysicalAttribute(): ?PhysicalAttribute
    {
        $physicalAttribute = $this->physicalAttribute ?? [];
        $physicalAttribute = InvoiceSuiteArrayUtils::last($physicalAttribute);

        if (false === $physicalAttribute) {
            return null;
        }

        return $physicalAttribute;
    }

    /**
     * @param  PhysicalAttribute $physicalAttribute
     * @return static
     */
    public function addToPhysicalAttribute(
        PhysicalAttribute $physicalAttribute
    ): static {
        $this->physicalAttribute[] = $physicalAttribute;

        return $this;
    }

    /**
     * @return PhysicalAttribute
     */
    public function addToPhysicalAttributeWithCreate(): PhysicalAttribute
    {
        $this->addToPhysicalAttribute($physicalAttribute = new PhysicalAttribute());

        return $physicalAttribute;
    }

    /**
     * @param  PhysicalAttribute $physicalAttribute
     * @return static
     */
    public function addOnceToPhysicalAttribute(
        PhysicalAttribute $physicalAttribute
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->physicalAttribute)) {
            $this->physicalAttribute = [];
        }

        $this->physicalAttribute[0] = $physicalAttribute;

        return $this;
    }

    /**
     * @return PhysicalAttribute
     */
    public function addOnceToPhysicalAttributeWithCreate(): PhysicalAttribute
    {
        if (!InvoiceSuiteArrayUtils::is($this->physicalAttribute)) {
            $this->physicalAttribute = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->physicalAttribute)) {
            $this->addOnceToPhysicalAttribute(new PhysicalAttribute());
        }

        return $this->physicalAttribute[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(PhysicalAttribute): mixed $callback
     * @return static
     */
    public function forEachPhysicalAttribute(
        callable $callback
    ): static {
        foreach ($this->physicalAttribute ?? [] as $physicalAttribute) {
            $callback($physicalAttribute);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(PhysicalAttribute): mixed  $callback
     * @return array<array-key, PhysicalAttribute>
     */
    public function filterPhysicalAttributes(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->physicalAttribute ?? [], $callback);
    }

    /**
     * @return null|array<MeasurementDimension>
     */
    public function getMeasurementDimension(): ?array
    {
        return $this->measurementDimension;
    }

    /**
     * @param  null|array<MeasurementDimension> $measurementDimension
     * @return static
     */
    public function setMeasurementDimension(
        ?array $measurementDimension = null
    ): static {
        $this->measurementDimension = $measurementDimension;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMeasurementDimension(): static
    {
        $this->measurementDimension = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearMeasurementDimension(): static
    {
        $this->measurementDimension = [];

        return $this;
    }

    /**
     * @return null|MeasurementDimension
     */
    public function firstMeasurementDimension(): ?MeasurementDimension
    {
        $measurementDimension = $this->measurementDimension ?? [];
        $measurementDimension = InvoiceSuiteArrayUtils::first($measurementDimension);

        if (false === $measurementDimension) {
            return null;
        }

        return $measurementDimension;
    }

    /**
     * @return null|MeasurementDimension
     */
    public function lastMeasurementDimension(): ?MeasurementDimension
    {
        $measurementDimension = $this->measurementDimension ?? [];
        $measurementDimension = InvoiceSuiteArrayUtils::last($measurementDimension);

        if (false === $measurementDimension) {
            return null;
        }

        return $measurementDimension;
    }

    /**
     * @param  MeasurementDimension $measurementDimension
     * @return static
     */
    public function addToMeasurementDimension(
        MeasurementDimension $measurementDimension
    ): static {
        $this->measurementDimension[] = $measurementDimension;

        return $this;
    }

    /**
     * @return MeasurementDimension
     */
    public function addToMeasurementDimensionWithCreate(): MeasurementDimension
    {
        $this->addToMeasurementDimension($measurementDimension = new MeasurementDimension());

        return $measurementDimension;
    }

    /**
     * @param  MeasurementDimension $measurementDimension
     * @return static
     */
    public function addOnceToMeasurementDimension(
        MeasurementDimension $measurementDimension
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->measurementDimension)) {
            $this->measurementDimension = [];
        }

        $this->measurementDimension[0] = $measurementDimension;

        return $this;
    }

    /**
     * @return MeasurementDimension
     */
    public function addOnceToMeasurementDimensionWithCreate(): MeasurementDimension
    {
        if (!InvoiceSuiteArrayUtils::is($this->measurementDimension)) {
            $this->measurementDimension = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->measurementDimension)) {
            $this->addOnceToMeasurementDimension(new MeasurementDimension());
        }

        return $this->measurementDimension[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(MeasurementDimension): mixed $callback
     * @return static
     */
    public function forEachMeasurementDimension(
        callable $callback
    ): static {
        foreach ($this->measurementDimension ?? [] as $measurementDimension) {
            $callback($measurementDimension);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(MeasurementDimension): mixed  $callback
     * @return array<array-key, MeasurementDimension>
     */
    public function filterMeasurementDimensions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->measurementDimension ?? [], $callback);
    }

    /**
     * @return null|IssuerParty
     */
    public function getIssuerParty(): ?IssuerParty
    {
        return $this->issuerParty;
    }

    /**
     * @return IssuerParty
     */
    public function getIssuerPartyWithCreate(): IssuerParty
    {
        $this->issuerParty ??= new IssuerParty();

        return $this->issuerParty;
    }

    /**
     * @param  null|IssuerParty $issuerParty
     * @return static
     */
    public function setIssuerParty(
        ?IssuerParty $issuerParty = null
    ): static {
        $this->issuerParty = $issuerParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetIssuerParty(): static
    {
        $this->issuerParty = null;

        return $this;
    }
}
