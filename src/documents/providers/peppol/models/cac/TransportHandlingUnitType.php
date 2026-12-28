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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\DamageRemarks;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\HandlingCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\HandlingInstructions;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ShippingMarks;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TotalGoodsItemQuantity;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TotalPackageQuantity;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TraceID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TransportHandlingUnitTypeCode;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL transport handling unit aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class TransportHandlingUnitType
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
     * @var null|TransportHandlingUnitTypeCode
     */
    #[JMS\Accessor(getter: 'getTransportHandlingUnitTypeCode', setter: 'setTransportHandlingUnitTypeCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TransportHandlingUnitTypeCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TransportHandlingUnitTypeCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $transportHandlingUnitTypeCode;

    /**
     * @var null|HandlingCode
     */
    #[JMS\Accessor(getter: 'getHandlingCode', setter: 'setHandlingCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('HandlingCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\HandlingCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $handlingCode;

    /**
     * @var null|array<HandlingInstructions>
     */
    #[JMS\Accessor(getter: 'getHandlingInstructions', setter: 'setHandlingInstructions')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('HandlingInstructions')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\HandlingInstructions>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'HandlingInstructions', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $handlingInstructions;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getHazardousRiskIndicator', setter: 'setHazardousRiskIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('HazardousRiskIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $hazardousRiskIndicator;

    /**
     * @var null|TotalGoodsItemQuantity
     */
    #[JMS\Accessor(getter: 'getTotalGoodsItemQuantity', setter: 'setTotalGoodsItemQuantity')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TotalGoodsItemQuantity')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TotalGoodsItemQuantity')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $totalGoodsItemQuantity;

    /**
     * @var null|TotalPackageQuantity
     */
    #[JMS\Accessor(getter: 'getTotalPackageQuantity', setter: 'setTotalPackageQuantity')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TotalPackageQuantity')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TotalPackageQuantity')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $totalPackageQuantity;

    /**
     * @var null|array<DamageRemarks>
     */
    #[JMS\Accessor(getter: 'getDamageRemarks', setter: 'setDamageRemarks')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DamageRemarks')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\DamageRemarks>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'DamageRemarks', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $damageRemarks;

    /**
     * @var null|array<ShippingMarks>
     */
    #[JMS\Accessor(getter: 'getShippingMarks', setter: 'setShippingMarks')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ShippingMarks')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ShippingMarks>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'ShippingMarks', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $shippingMarks;

    /**
     * @var null|TraceID
     */
    #[JMS\Accessor(getter: 'getTraceID', setter: 'setTraceID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TraceID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TraceID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $traceID;

    /**
     * @var null|array<HandlingUnitDespatchLine>
     */
    #[JMS\Accessor(getter: 'getHandlingUnitDespatchLine', setter: 'setHandlingUnitDespatchLine')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('HandlingUnitDespatchLine')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\HandlingUnitDespatchLine>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'HandlingUnitDespatchLine', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $handlingUnitDespatchLine;

    /**
     * @var null|array<ActualPackage>
     */
    #[JMS\Accessor(getter: 'getActualPackage', setter: 'setActualPackage')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ActualPackage')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ActualPackage>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ActualPackage', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $actualPackage;

    /**
     * @var null|array<ReceivedHandlingUnitReceiptLine>
     */
    #[JMS\Accessor(getter: 'getReceivedHandlingUnitReceiptLine', setter: 'setReceivedHandlingUnitReceiptLine')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ReceivedHandlingUnitReceiptLine')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ReceivedHandlingUnitReceiptLine>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ReceivedHandlingUnitReceiptLine', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $receivedHandlingUnitReceiptLine;

    /**
     * @var null|array<TransportEquipment>
     */
    #[JMS\Accessor(getter: 'getTransportEquipment', setter: 'setTransportEquipment')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TransportEquipment')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\TransportEquipment>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'TransportEquipment', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $transportEquipment;

    /**
     * @var null|array<TransportMeans>
     */
    #[JMS\Accessor(getter: 'getTransportMeans', setter: 'setTransportMeans')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TransportMeans')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\TransportMeans>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'TransportMeans', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $transportMeans;

    /**
     * @var null|array<HazardousGoodsTransit>
     */
    #[JMS\Accessor(getter: 'getHazardousGoodsTransit', setter: 'setHazardousGoodsTransit')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('HazardousGoodsTransit')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\HazardousGoodsTransit>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'HazardousGoodsTransit', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $hazardousGoodsTransit;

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
     * @var null|MinimumTemperature
     */
    #[JMS\Accessor(getter: 'getMinimumTemperature', setter: 'setMinimumTemperature')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MinimumTemperature')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\MinimumTemperature')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $minimumTemperature;

    /**
     * @var null|MaximumTemperature
     */
    #[JMS\Accessor(getter: 'getMaximumTemperature', setter: 'setMaximumTemperature')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MaximumTemperature')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\MaximumTemperature')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $maximumTemperature;

    /**
     * @var null|array<GoodsItem>
     */
    #[JMS\Accessor(getter: 'getGoodsItem', setter: 'setGoodsItem')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('GoodsItem')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\GoodsItem>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'GoodsItem', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $goodsItem;

    /**
     * @var null|FloorSpaceMeasurementDimension
     */
    #[JMS\Accessor(getter: 'getFloorSpaceMeasurementDimension', setter: 'setFloorSpaceMeasurementDimension')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('FloorSpaceMeasurementDimension')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\FloorSpaceMeasurementDimension')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $floorSpaceMeasurementDimension;

    /**
     * @var null|PalletSpaceMeasurementDimension
     */
    #[JMS\Accessor(getter: 'getPalletSpaceMeasurementDimension', setter: 'setPalletSpaceMeasurementDimension')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PalletSpaceMeasurementDimension')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\PalletSpaceMeasurementDimension')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $palletSpaceMeasurementDimension;

    /**
     * @var null|array<ShipmentDocumentReference>
     */
    #[JMS\Accessor(getter: 'getShipmentDocumentReference', setter: 'setShipmentDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ShipmentDocumentReference')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ShipmentDocumentReference>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ShipmentDocumentReference', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $shipmentDocumentReference;

    /**
     * @var null|array<Status>
     */
    #[JMS\Accessor(getter: 'getStatus', setter: 'setStatus')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Status')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\Status>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'Status', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $status;

    /**
     * @var null|array<CustomsDeclaration>
     */
    #[JMS\Accessor(getter: 'getCustomsDeclaration', setter: 'setCustomsDeclaration')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('CustomsDeclaration')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\CustomsDeclaration>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'CustomsDeclaration', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $customsDeclaration;

    /**
     * @var null|array<ReferencedShipment>
     */
    #[JMS\Accessor(getter: 'getReferencedShipment', setter: 'setReferencedShipment')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ReferencedShipment')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ReferencedShipment>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ReferencedShipment', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $referencedShipment;

    /**
     * @var null|array<Package>
     */
    #[JMS\Accessor(getter: 'getPackage', setter: 'setPackage')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Package')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\Package>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'Package', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $package;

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
     * @return null|TransportHandlingUnitTypeCode
     */
    public function getTransportHandlingUnitTypeCode(): ?TransportHandlingUnitTypeCode
    {
        return $this->transportHandlingUnitTypeCode;
    }

    /**
     * @return TransportHandlingUnitTypeCode
     */
    public function getTransportHandlingUnitTypeCodeWithCreate(): TransportHandlingUnitTypeCode
    {
        $this->transportHandlingUnitTypeCode ??= new TransportHandlingUnitTypeCode();

        return $this->transportHandlingUnitTypeCode;
    }

    /**
     * @param  null|TransportHandlingUnitTypeCode $transportHandlingUnitTypeCode
     * @return static
     */
    public function setTransportHandlingUnitTypeCode(
        ?TransportHandlingUnitTypeCode $transportHandlingUnitTypeCode = null,
    ): static {
        $this->transportHandlingUnitTypeCode = $transportHandlingUnitTypeCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTransportHandlingUnitTypeCode(): static
    {
        $this->transportHandlingUnitTypeCode = null;

        return $this;
    }

    /**
     * @return null|HandlingCode
     */
    public function getHandlingCode(): ?HandlingCode
    {
        return $this->handlingCode;
    }

    /**
     * @return HandlingCode
     */
    public function getHandlingCodeWithCreate(): HandlingCode
    {
        $this->handlingCode ??= new HandlingCode();

        return $this->handlingCode;
    }

    /**
     * @param  null|HandlingCode $handlingCode
     * @return static
     */
    public function setHandlingCode(
        ?HandlingCode $handlingCode = null
    ): static {
        $this->handlingCode = $handlingCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetHandlingCode(): static
    {
        $this->handlingCode = null;

        return $this;
    }

    /**
     * @return null|array<HandlingInstructions>
     */
    public function getHandlingInstructions(): ?array
    {
        return $this->handlingInstructions;
    }

    /**
     * @param  null|array<HandlingInstructions> $handlingInstructions
     * @return static
     */
    public function setHandlingInstructions(
        ?array $handlingInstructions = null
    ): static {
        $this->handlingInstructions = $handlingInstructions;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetHandlingInstructions(): static
    {
        $this->handlingInstructions = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearHandlingInstructions(): static
    {
        $this->handlingInstructions = [];

        return $this;
    }

    /**
     * @return null|HandlingInstructions
     */
    public function firstHandlingInstructions(): ?HandlingInstructions
    {
        $handlingInstructions = $this->handlingInstructions ?? [];
        $handlingInstructions = InvoiceSuiteArrayUtils::first($handlingInstructions);

        if (false === $handlingInstructions) {
            return null;
        }

        return $handlingInstructions;
    }

    /**
     * @return null|HandlingInstructions
     */
    public function lastHandlingInstructions(): ?HandlingInstructions
    {
        $handlingInstructions = $this->handlingInstructions ?? [];
        $handlingInstructions = InvoiceSuiteArrayUtils::last($handlingInstructions);

        if (false === $handlingInstructions) {
            return null;
        }

        return $handlingInstructions;
    }

    /**
     * @param  HandlingInstructions $handlingInstructions
     * @return static
     */
    public function addToHandlingInstructions(
        HandlingInstructions $handlingInstructions
    ): static {
        $this->handlingInstructions[] = $handlingInstructions;

        return $this;
    }

    /**
     * @return HandlingInstructions
     */
    public function addToHandlingInstructionsWithCreate(): HandlingInstructions
    {
        $this->addToHandlingInstructions($handlingInstructions = new HandlingInstructions());

        return $handlingInstructions;
    }

    /**
     * @param  HandlingInstructions $handlingInstructions
     * @return static
     */
    public function addOnceToHandlingInstructions(
        HandlingInstructions $handlingInstructions
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->handlingInstructions)) {
            $this->handlingInstructions = [];
        }

        $this->handlingInstructions[0] = $handlingInstructions;

        return $this;
    }

    /**
     * @return HandlingInstructions
     */
    public function addOnceToHandlingInstructionsWithCreate(): HandlingInstructions
    {
        if (!InvoiceSuiteArrayUtils::is($this->handlingInstructions)) {
            $this->handlingInstructions = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->handlingInstructions)) {
            $this->addOnceToHandlingInstructions(new HandlingInstructions());
        }

        return $this->handlingInstructions[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(HandlingInstructions): mixed $callback
     * @return static
     */
    public function forEachHandlingInstructions(
        callable $callback
    ): static {
        foreach ($this->handlingInstructions ?? [] as $handlingInstruction) {
            $callback($handlingInstruction);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(HandlingInstructions): mixed  $callback
     * @return array<array-key, HandlingInstructions>
     */
    public function filterHandlingInstructions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->handlingInstructions ?? [], $callback);
    }

    /**
     * @return null|bool
     */
    public function getHazardousRiskIndicator(): ?bool
    {
        return $this->hazardousRiskIndicator;
    }

    /**
     * @param  null|bool $hazardousRiskIndicator
     * @return static
     */
    public function setHazardousRiskIndicator(
        ?bool $hazardousRiskIndicator = null
    ): static {
        $this->hazardousRiskIndicator = $hazardousRiskIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetHazardousRiskIndicator(): static
    {
        $this->hazardousRiskIndicator = null;

        return $this;
    }

    /**
     * @return null|TotalGoodsItemQuantity
     */
    public function getTotalGoodsItemQuantity(): ?TotalGoodsItemQuantity
    {
        return $this->totalGoodsItemQuantity;
    }

    /**
     * @return TotalGoodsItemQuantity
     */
    public function getTotalGoodsItemQuantityWithCreate(): TotalGoodsItemQuantity
    {
        $this->totalGoodsItemQuantity ??= new TotalGoodsItemQuantity();

        return $this->totalGoodsItemQuantity;
    }

    /**
     * @param  null|TotalGoodsItemQuantity $totalGoodsItemQuantity
     * @return static
     */
    public function setTotalGoodsItemQuantity(
        ?TotalGoodsItemQuantity $totalGoodsItemQuantity = null
    ): static {
        $this->totalGoodsItemQuantity = $totalGoodsItemQuantity;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTotalGoodsItemQuantity(): static
    {
        $this->totalGoodsItemQuantity = null;

        return $this;
    }

    /**
     * @return null|TotalPackageQuantity
     */
    public function getTotalPackageQuantity(): ?TotalPackageQuantity
    {
        return $this->totalPackageQuantity;
    }

    /**
     * @return TotalPackageQuantity
     */
    public function getTotalPackageQuantityWithCreate(): TotalPackageQuantity
    {
        $this->totalPackageQuantity ??= new TotalPackageQuantity();

        return $this->totalPackageQuantity;
    }

    /**
     * @param  null|TotalPackageQuantity $totalPackageQuantity
     * @return static
     */
    public function setTotalPackageQuantity(
        ?TotalPackageQuantity $totalPackageQuantity = null
    ): static {
        $this->totalPackageQuantity = $totalPackageQuantity;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTotalPackageQuantity(): static
    {
        $this->totalPackageQuantity = null;

        return $this;
    }

    /**
     * @return null|array<DamageRemarks>
     */
    public function getDamageRemarks(): ?array
    {
        return $this->damageRemarks;
    }

    /**
     * @param  null|array<DamageRemarks> $damageRemarks
     * @return static
     */
    public function setDamageRemarks(
        ?array $damageRemarks = null
    ): static {
        $this->damageRemarks = $damageRemarks;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDamageRemarks(): static
    {
        $this->damageRemarks = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearDamageRemarks(): static
    {
        $this->damageRemarks = [];

        return $this;
    }

    /**
     * @return null|DamageRemarks
     */
    public function firstDamageRemarks(): ?DamageRemarks
    {
        $damageRemarks = $this->damageRemarks ?? [];
        $damageRemarks = InvoiceSuiteArrayUtils::first($damageRemarks);

        if (false === $damageRemarks) {
            return null;
        }

        return $damageRemarks;
    }

    /**
     * @return null|DamageRemarks
     */
    public function lastDamageRemarks(): ?DamageRemarks
    {
        $damageRemarks = $this->damageRemarks ?? [];
        $damageRemarks = InvoiceSuiteArrayUtils::last($damageRemarks);

        if (false === $damageRemarks) {
            return null;
        }

        return $damageRemarks;
    }

    /**
     * @param  DamageRemarks $damageRemarks
     * @return static
     */
    public function addToDamageRemarks(
        DamageRemarks $damageRemarks
    ): static {
        $this->damageRemarks[] = $damageRemarks;

        return $this;
    }

    /**
     * @return DamageRemarks
     */
    public function addToDamageRemarksWithCreate(): DamageRemarks
    {
        $this->addToDamageRemarks($damageRemarks = new DamageRemarks());

        return $damageRemarks;
    }

    /**
     * @param  DamageRemarks $damageRemarks
     * @return static
     */
    public function addOnceToDamageRemarks(
        DamageRemarks $damageRemarks
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->damageRemarks)) {
            $this->damageRemarks = [];
        }

        $this->damageRemarks[0] = $damageRemarks;

        return $this;
    }

    /**
     * @return DamageRemarks
     */
    public function addOnceToDamageRemarksWithCreate(): DamageRemarks
    {
        if (!InvoiceSuiteArrayUtils::is($this->damageRemarks)) {
            $this->damageRemarks = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->damageRemarks)) {
            $this->addOnceToDamageRemarks(new DamageRemarks());
        }

        return $this->damageRemarks[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(DamageRemarks): mixed $callback
     * @return static
     */
    public function forEachDamageRemarks(
        callable $callback
    ): static {
        foreach ($this->damageRemarks ?? [] as $damageRemark) {
            $callback($damageRemark);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(DamageRemarks): mixed  $callback
     * @return array<array-key, DamageRemarks>
     */
    public function filterDamageRemarks(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->damageRemarks ?? [], $callback);
    }

    /**
     * @return null|array<ShippingMarks>
     */
    public function getShippingMarks(): ?array
    {
        return $this->shippingMarks;
    }

    /**
     * @param  null|array<ShippingMarks> $shippingMarks
     * @return static
     */
    public function setShippingMarks(
        ?array $shippingMarks = null
    ): static {
        $this->shippingMarks = $shippingMarks;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetShippingMarks(): static
    {
        $this->shippingMarks = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearShippingMarks(): static
    {
        $this->shippingMarks = [];

        return $this;
    }

    /**
     * @return null|ShippingMarks
     */
    public function firstShippingMarks(): ?ShippingMarks
    {
        $shippingMarks = $this->shippingMarks ?? [];
        $shippingMarks = InvoiceSuiteArrayUtils::first($shippingMarks);

        if (false === $shippingMarks) {
            return null;
        }

        return $shippingMarks;
    }

    /**
     * @return null|ShippingMarks
     */
    public function lastShippingMarks(): ?ShippingMarks
    {
        $shippingMarks = $this->shippingMarks ?? [];
        $shippingMarks = InvoiceSuiteArrayUtils::last($shippingMarks);

        if (false === $shippingMarks) {
            return null;
        }

        return $shippingMarks;
    }

    /**
     * @param  ShippingMarks $shippingMarks
     * @return static
     */
    public function addToShippingMarks(
        ShippingMarks $shippingMarks
    ): static {
        $this->shippingMarks[] = $shippingMarks;

        return $this;
    }

    /**
     * @return ShippingMarks
     */
    public function addToShippingMarksWithCreate(): ShippingMarks
    {
        $this->addToShippingMarks($shippingMarks = new ShippingMarks());

        return $shippingMarks;
    }

    /**
     * @param  ShippingMarks $shippingMarks
     * @return static
     */
    public function addOnceToShippingMarks(
        ShippingMarks $shippingMarks
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->shippingMarks)) {
            $this->shippingMarks = [];
        }

        $this->shippingMarks[0] = $shippingMarks;

        return $this;
    }

    /**
     * @return ShippingMarks
     */
    public function addOnceToShippingMarksWithCreate(): ShippingMarks
    {
        if (!InvoiceSuiteArrayUtils::is($this->shippingMarks)) {
            $this->shippingMarks = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->shippingMarks)) {
            $this->addOnceToShippingMarks(new ShippingMarks());
        }

        return $this->shippingMarks[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ShippingMarks): mixed $callback
     * @return static
     */
    public function forEachShippingMarks(
        callable $callback
    ): static {
        foreach ($this->shippingMarks ?? [] as $shippingMark) {
            $callback($shippingMark);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ShippingMarks): mixed  $callback
     * @return array<array-key, ShippingMarks>
     */
    public function filterShippingMarks(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->shippingMarks ?? [], $callback);
    }

    /**
     * @return null|TraceID
     */
    public function getTraceID(): ?TraceID
    {
        return $this->traceID;
    }

    /**
     * @return TraceID
     */
    public function getTraceIDWithCreate(): TraceID
    {
        $this->traceID ??= new TraceID();

        return $this->traceID;
    }

    /**
     * @param  null|TraceID $traceID
     * @return static
     */
    public function setTraceID(
        ?TraceID $traceID = null
    ): static {
        $this->traceID = $traceID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTraceID(): static
    {
        $this->traceID = null;

        return $this;
    }

    /**
     * @return null|array<HandlingUnitDespatchLine>
     */
    public function getHandlingUnitDespatchLine(): ?array
    {
        return $this->handlingUnitDespatchLine;
    }

    /**
     * @param  null|array<HandlingUnitDespatchLine> $handlingUnitDespatchLine
     * @return static
     */
    public function setHandlingUnitDespatchLine(
        ?array $handlingUnitDespatchLine = null
    ): static {
        $this->handlingUnitDespatchLine = $handlingUnitDespatchLine;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetHandlingUnitDespatchLine(): static
    {
        $this->handlingUnitDespatchLine = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearHandlingUnitDespatchLine(): static
    {
        $this->handlingUnitDespatchLine = [];

        return $this;
    }

    /**
     * @return null|HandlingUnitDespatchLine
     */
    public function firstHandlingUnitDespatchLine(): ?HandlingUnitDespatchLine
    {
        $handlingUnitDespatchLine = $this->handlingUnitDespatchLine ?? [];
        $handlingUnitDespatchLine = InvoiceSuiteArrayUtils::first($handlingUnitDespatchLine);

        if (false === $handlingUnitDespatchLine) {
            return null;
        }

        return $handlingUnitDespatchLine;
    }

    /**
     * @return null|HandlingUnitDespatchLine
     */
    public function lastHandlingUnitDespatchLine(): ?HandlingUnitDespatchLine
    {
        $handlingUnitDespatchLine = $this->handlingUnitDespatchLine ?? [];
        $handlingUnitDespatchLine = InvoiceSuiteArrayUtils::last($handlingUnitDespatchLine);

        if (false === $handlingUnitDespatchLine) {
            return null;
        }

        return $handlingUnitDespatchLine;
    }

    /**
     * @param  HandlingUnitDespatchLine $handlingUnitDespatchLine
     * @return static
     */
    public function addToHandlingUnitDespatchLine(
        HandlingUnitDespatchLine $handlingUnitDespatchLine
    ): static {
        $this->handlingUnitDespatchLine[] = $handlingUnitDespatchLine;

        return $this;
    }

    /**
     * @return HandlingUnitDespatchLine
     */
    public function addToHandlingUnitDespatchLineWithCreate(): HandlingUnitDespatchLine
    {
        $this->addToHandlingUnitDespatchLine($handlingUnitDespatchLine = new HandlingUnitDespatchLine());

        return $handlingUnitDespatchLine;
    }

    /**
     * @param  HandlingUnitDespatchLine $handlingUnitDespatchLine
     * @return static
     */
    public function addOnceToHandlingUnitDespatchLine(
        HandlingUnitDespatchLine $handlingUnitDespatchLine
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->handlingUnitDespatchLine)) {
            $this->handlingUnitDespatchLine = [];
        }

        $this->handlingUnitDespatchLine[0] = $handlingUnitDespatchLine;

        return $this;
    }

    /**
     * @return HandlingUnitDespatchLine
     */
    public function addOnceToHandlingUnitDespatchLineWithCreate(): HandlingUnitDespatchLine
    {
        if (!InvoiceSuiteArrayUtils::is($this->handlingUnitDespatchLine)) {
            $this->handlingUnitDespatchLine = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->handlingUnitDespatchLine)) {
            $this->addOnceToHandlingUnitDespatchLine(new HandlingUnitDespatchLine());
        }

        return $this->handlingUnitDespatchLine[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(HandlingUnitDespatchLine): mixed $callback
     * @return static
     */
    public function forEachHandlingUnitDespatchLine(
        callable $callback
    ): static {
        foreach ($this->handlingUnitDespatchLine ?? [] as $handlingUnitDespatchLine) {
            $callback($handlingUnitDespatchLine);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(HandlingUnitDespatchLine): mixed  $callback
     * @return array<array-key, HandlingUnitDespatchLine>
     */
    public function filterHandlingUnitDespatchLines(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->handlingUnitDespatchLine ?? [], $callback);
    }

    /**
     * @return null|array<ActualPackage>
     */
    public function getActualPackage(): ?array
    {
        return $this->actualPackage;
    }

    /**
     * @param  null|array<ActualPackage> $actualPackage
     * @return static
     */
    public function setActualPackage(
        ?array $actualPackage = null
    ): static {
        $this->actualPackage = $actualPackage;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetActualPackage(): static
    {
        $this->actualPackage = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearActualPackage(): static
    {
        $this->actualPackage = [];

        return $this;
    }

    /**
     * @return null|ActualPackage
     */
    public function firstActualPackage(): ?ActualPackage
    {
        $actualPackage = $this->actualPackage ?? [];
        $actualPackage = InvoiceSuiteArrayUtils::first($actualPackage);

        if (false === $actualPackage) {
            return null;
        }

        return $actualPackage;
    }

    /**
     * @return null|ActualPackage
     */
    public function lastActualPackage(): ?ActualPackage
    {
        $actualPackage = $this->actualPackage ?? [];
        $actualPackage = InvoiceSuiteArrayUtils::last($actualPackage);

        if (false === $actualPackage) {
            return null;
        }

        return $actualPackage;
    }

    /**
     * @param  ActualPackage $actualPackage
     * @return static
     */
    public function addToActualPackage(
        ActualPackage $actualPackage
    ): static {
        $this->actualPackage[] = $actualPackage;

        return $this;
    }

    /**
     * @return ActualPackage
     */
    public function addToActualPackageWithCreate(): ActualPackage
    {
        $this->addToActualPackage($actualPackage = new ActualPackage());

        return $actualPackage;
    }

    /**
     * @param  ActualPackage $actualPackage
     * @return static
     */
    public function addOnceToActualPackage(
        ActualPackage $actualPackage
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->actualPackage)) {
            $this->actualPackage = [];
        }

        $this->actualPackage[0] = $actualPackage;

        return $this;
    }

    /**
     * @return ActualPackage
     */
    public function addOnceToActualPackageWithCreate(): ActualPackage
    {
        if (!InvoiceSuiteArrayUtils::is($this->actualPackage)) {
            $this->actualPackage = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->actualPackage)) {
            $this->addOnceToActualPackage(new ActualPackage());
        }

        return $this->actualPackage[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ActualPackage): mixed $callback
     * @return static
     */
    public function forEachActualPackage(
        callable $callback
    ): static {
        foreach ($this->actualPackage ?? [] as $actualPackage) {
            $callback($actualPackage);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ActualPackage): mixed  $callback
     * @return array<array-key, ActualPackage>
     */
    public function filterActualPackages(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->actualPackage ?? [], $callback);
    }

    /**
     * @return null|array<ReceivedHandlingUnitReceiptLine>
     */
    public function getReceivedHandlingUnitReceiptLine(): ?array
    {
        return $this->receivedHandlingUnitReceiptLine;
    }

    /**
     * @param  null|array<ReceivedHandlingUnitReceiptLine> $receivedHandlingUnitReceiptLine
     * @return static
     */
    public function setReceivedHandlingUnitReceiptLine(
        ?array $receivedHandlingUnitReceiptLine = null
    ): static {
        $this->receivedHandlingUnitReceiptLine = $receivedHandlingUnitReceiptLine;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetReceivedHandlingUnitReceiptLine(): static
    {
        $this->receivedHandlingUnitReceiptLine = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearReceivedHandlingUnitReceiptLine(): static
    {
        $this->receivedHandlingUnitReceiptLine = [];

        return $this;
    }

    /**
     * @return null|ReceivedHandlingUnitReceiptLine
     */
    public function firstReceivedHandlingUnitReceiptLine(): ?ReceivedHandlingUnitReceiptLine
    {
        $receivedHandlingUnitReceiptLine = $this->receivedHandlingUnitReceiptLine ?? [];
        $receivedHandlingUnitReceiptLine = InvoiceSuiteArrayUtils::first($receivedHandlingUnitReceiptLine);

        if (false === $receivedHandlingUnitReceiptLine) {
            return null;
        }

        return $receivedHandlingUnitReceiptLine;
    }

    /**
     * @return null|ReceivedHandlingUnitReceiptLine
     */
    public function lastReceivedHandlingUnitReceiptLine(): ?ReceivedHandlingUnitReceiptLine
    {
        $receivedHandlingUnitReceiptLine = $this->receivedHandlingUnitReceiptLine ?? [];
        $receivedHandlingUnitReceiptLine = InvoiceSuiteArrayUtils::last($receivedHandlingUnitReceiptLine);

        if (false === $receivedHandlingUnitReceiptLine) {
            return null;
        }

        return $receivedHandlingUnitReceiptLine;
    }

    /**
     * @param  ReceivedHandlingUnitReceiptLine $receivedHandlingUnitReceiptLine
     * @return static
     */
    public function addToReceivedHandlingUnitReceiptLine(
        ReceivedHandlingUnitReceiptLine $receivedHandlingUnitReceiptLine,
    ): static {
        $this->receivedHandlingUnitReceiptLine[] = $receivedHandlingUnitReceiptLine;

        return $this;
    }

    /**
     * @return ReceivedHandlingUnitReceiptLine
     */
    public function addToReceivedHandlingUnitReceiptLineWithCreate(): ReceivedHandlingUnitReceiptLine
    {
        $this->addToReceivedHandlingUnitReceiptLine($receivedHandlingUnitReceiptLine = new ReceivedHandlingUnitReceiptLine());

        return $receivedHandlingUnitReceiptLine;
    }

    /**
     * @param  ReceivedHandlingUnitReceiptLine $receivedHandlingUnitReceiptLine
     * @return static
     */
    public function addOnceToReceivedHandlingUnitReceiptLine(
        ReceivedHandlingUnitReceiptLine $receivedHandlingUnitReceiptLine,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->receivedHandlingUnitReceiptLine)) {
            $this->receivedHandlingUnitReceiptLine = [];
        }

        $this->receivedHandlingUnitReceiptLine[0] = $receivedHandlingUnitReceiptLine;

        return $this;
    }

    /**
     * @return ReceivedHandlingUnitReceiptLine
     */
    public function addOnceToReceivedHandlingUnitReceiptLineWithCreate(): ReceivedHandlingUnitReceiptLine
    {
        if (!InvoiceSuiteArrayUtils::is($this->receivedHandlingUnitReceiptLine)) {
            $this->receivedHandlingUnitReceiptLine = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->receivedHandlingUnitReceiptLine)) {
            $this->addOnceToReceivedHandlingUnitReceiptLine(new ReceivedHandlingUnitReceiptLine());
        }

        return $this->receivedHandlingUnitReceiptLine[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ReceivedHandlingUnitReceiptLine): mixed $callback
     * @return static
     */
    public function forEachReceivedHandlingUnitReceiptLine(
        callable $callback
    ): static {
        foreach ($this->receivedHandlingUnitReceiptLine ?? [] as $receivedHandlingUnitReceiptLine) {
            $callback($receivedHandlingUnitReceiptLine);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ReceivedHandlingUnitReceiptLine): mixed  $callback
     * @return array<array-key, ReceivedHandlingUnitReceiptLine>
     */
    public function filterReceivedHandlingUnitReceiptLines(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->receivedHandlingUnitReceiptLine ?? [], $callback);
    }

    /**
     * @return null|array<TransportEquipment>
     */
    public function getTransportEquipment(): ?array
    {
        return $this->transportEquipment;
    }

    /**
     * @param  null|array<TransportEquipment> $transportEquipment
     * @return static
     */
    public function setTransportEquipment(
        ?array $transportEquipment = null
    ): static {
        $this->transportEquipment = $transportEquipment;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTransportEquipment(): static
    {
        $this->transportEquipment = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearTransportEquipment(): static
    {
        $this->transportEquipment = [];

        return $this;
    }

    /**
     * @return null|TransportEquipment
     */
    public function firstTransportEquipment(): ?TransportEquipment
    {
        $transportEquipment = $this->transportEquipment ?? [];
        $transportEquipment = InvoiceSuiteArrayUtils::first($transportEquipment);

        if (false === $transportEquipment) {
            return null;
        }

        return $transportEquipment;
    }

    /**
     * @return null|TransportEquipment
     */
    public function lastTransportEquipment(): ?TransportEquipment
    {
        $transportEquipment = $this->transportEquipment ?? [];
        $transportEquipment = InvoiceSuiteArrayUtils::last($transportEquipment);

        if (false === $transportEquipment) {
            return null;
        }

        return $transportEquipment;
    }

    /**
     * @param  TransportEquipment $transportEquipment
     * @return static
     */
    public function addToTransportEquipment(
        TransportEquipment $transportEquipment
    ): static {
        $this->transportEquipment[] = $transportEquipment;

        return $this;
    }

    /**
     * @return TransportEquipment
     */
    public function addToTransportEquipmentWithCreate(): TransportEquipment
    {
        $this->addToTransportEquipment($transportEquipment = new TransportEquipment());

        return $transportEquipment;
    }

    /**
     * @param  TransportEquipment $transportEquipment
     * @return static
     */
    public function addOnceToTransportEquipment(
        TransportEquipment $transportEquipment
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->transportEquipment)) {
            $this->transportEquipment = [];
        }

        $this->transportEquipment[0] = $transportEquipment;

        return $this;
    }

    /**
     * @return TransportEquipment
     */
    public function addOnceToTransportEquipmentWithCreate(): TransportEquipment
    {
        if (!InvoiceSuiteArrayUtils::is($this->transportEquipment)) {
            $this->transportEquipment = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->transportEquipment)) {
            $this->addOnceToTransportEquipment(new TransportEquipment());
        }

        return $this->transportEquipment[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TransportEquipment): mixed $callback
     * @return static
     */
    public function forEachTransportEquipment(
        callable $callback
    ): static {
        foreach ($this->transportEquipment ?? [] as $transportEquipment) {
            $callback($transportEquipment);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TransportEquipment): mixed  $callback
     * @return array<array-key, TransportEquipment>
     */
    public function filterTransportEquipment(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->transportEquipment ?? [], $callback);
    }

    /**
     * @return null|array<TransportMeans>
     */
    public function getTransportMeans(): ?array
    {
        return $this->transportMeans;
    }

    /**
     * @param  null|array<TransportMeans> $transportMeans
     * @return static
     */
    public function setTransportMeans(
        ?array $transportMeans = null
    ): static {
        $this->transportMeans = $transportMeans;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTransportMeans(): static
    {
        $this->transportMeans = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearTransportMeans(): static
    {
        $this->transportMeans = [];

        return $this;
    }

    /**
     * @return null|TransportMeans
     */
    public function firstTransportMeans(): ?TransportMeans
    {
        $transportMeans = $this->transportMeans ?? [];
        $transportMeans = InvoiceSuiteArrayUtils::first($transportMeans);

        if (false === $transportMeans) {
            return null;
        }

        return $transportMeans;
    }

    /**
     * @return null|TransportMeans
     */
    public function lastTransportMeans(): ?TransportMeans
    {
        $transportMeans = $this->transportMeans ?? [];
        $transportMeans = InvoiceSuiteArrayUtils::last($transportMeans);

        if (false === $transportMeans) {
            return null;
        }

        return $transportMeans;
    }

    /**
     * @param  TransportMeans $transportMeans
     * @return static
     */
    public function addToTransportMeans(
        TransportMeans $transportMeans
    ): static {
        $this->transportMeans[] = $transportMeans;

        return $this;
    }

    /**
     * @return TransportMeans
     */
    public function addToTransportMeansWithCreate(): TransportMeans
    {
        $this->addToTransportMeans($transportMeans = new TransportMeans());

        return $transportMeans;
    }

    /**
     * @param  TransportMeans $transportMeans
     * @return static
     */
    public function addOnceToTransportMeans(
        TransportMeans $transportMeans
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->transportMeans)) {
            $this->transportMeans = [];
        }

        $this->transportMeans[0] = $transportMeans;

        return $this;
    }

    /**
     * @return TransportMeans
     */
    public function addOnceToTransportMeansWithCreate(): TransportMeans
    {
        if (!InvoiceSuiteArrayUtils::is($this->transportMeans)) {
            $this->transportMeans = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->transportMeans)) {
            $this->addOnceToTransportMeans(new TransportMeans());
        }

        return $this->transportMeans[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TransportMeans): mixed $callback
     * @return static
     */
    public function forEachTransportMeans(
        callable $callback
    ): static {
        foreach ($this->transportMeans ?? [] as $transportMean) {
            $callback($transportMean);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TransportMeans): mixed  $callback
     * @return array<array-key, TransportMeans>
     */
    public function filterTransportMeans(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->transportMeans ?? [], $callback);
    }

    /**
     * @return null|array<HazardousGoodsTransit>
     */
    public function getHazardousGoodsTransit(): ?array
    {
        return $this->hazardousGoodsTransit;
    }

    /**
     * @param  null|array<HazardousGoodsTransit> $hazardousGoodsTransit
     * @return static
     */
    public function setHazardousGoodsTransit(
        ?array $hazardousGoodsTransit = null
    ): static {
        $this->hazardousGoodsTransit = $hazardousGoodsTransit;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetHazardousGoodsTransit(): static
    {
        $this->hazardousGoodsTransit = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearHazardousGoodsTransit(): static
    {
        $this->hazardousGoodsTransit = [];

        return $this;
    }

    /**
     * @return null|HazardousGoodsTransit
     */
    public function firstHazardousGoodsTransit(): ?HazardousGoodsTransit
    {
        $hazardousGoodsTransit = $this->hazardousGoodsTransit ?? [];
        $hazardousGoodsTransit = InvoiceSuiteArrayUtils::first($hazardousGoodsTransit);

        if (false === $hazardousGoodsTransit) {
            return null;
        }

        return $hazardousGoodsTransit;
    }

    /**
     * @return null|HazardousGoodsTransit
     */
    public function lastHazardousGoodsTransit(): ?HazardousGoodsTransit
    {
        $hazardousGoodsTransit = $this->hazardousGoodsTransit ?? [];
        $hazardousGoodsTransit = InvoiceSuiteArrayUtils::last($hazardousGoodsTransit);

        if (false === $hazardousGoodsTransit) {
            return null;
        }

        return $hazardousGoodsTransit;
    }

    /**
     * @param  HazardousGoodsTransit $hazardousGoodsTransit
     * @return static
     */
    public function addToHazardousGoodsTransit(
        HazardousGoodsTransit $hazardousGoodsTransit
    ): static {
        $this->hazardousGoodsTransit[] = $hazardousGoodsTransit;

        return $this;
    }

    /**
     * @return HazardousGoodsTransit
     */
    public function addToHazardousGoodsTransitWithCreate(): HazardousGoodsTransit
    {
        $this->addToHazardousGoodsTransit($hazardousGoodsTransit = new HazardousGoodsTransit());

        return $hazardousGoodsTransit;
    }

    /**
     * @param  HazardousGoodsTransit $hazardousGoodsTransit
     * @return static
     */
    public function addOnceToHazardousGoodsTransit(
        HazardousGoodsTransit $hazardousGoodsTransit
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->hazardousGoodsTransit)) {
            $this->hazardousGoodsTransit = [];
        }

        $this->hazardousGoodsTransit[0] = $hazardousGoodsTransit;

        return $this;
    }

    /**
     * @return HazardousGoodsTransit
     */
    public function addOnceToHazardousGoodsTransitWithCreate(): HazardousGoodsTransit
    {
        if (!InvoiceSuiteArrayUtils::is($this->hazardousGoodsTransit)) {
            $this->hazardousGoodsTransit = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->hazardousGoodsTransit)) {
            $this->addOnceToHazardousGoodsTransit(new HazardousGoodsTransit());
        }

        return $this->hazardousGoodsTransit[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(HazardousGoodsTransit): mixed $callback
     * @return static
     */
    public function forEachHazardousGoodsTransit(
        callable $callback
    ): static {
        foreach ($this->hazardousGoodsTransit ?? [] as $hazardousGoodsTransit) {
            $callback($hazardousGoodsTransit);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(HazardousGoodsTransit): mixed  $callback
     * @return array<array-key, HazardousGoodsTransit>
     */
    public function filterHazardousGoodsTransits(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->hazardousGoodsTransit ?? [], $callback);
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
     * @return null|MinimumTemperature
     */
    public function getMinimumTemperature(): ?MinimumTemperature
    {
        return $this->minimumTemperature;
    }

    /**
     * @return MinimumTemperature
     */
    public function getMinimumTemperatureWithCreate(): MinimumTemperature
    {
        $this->minimumTemperature ??= new MinimumTemperature();

        return $this->minimumTemperature;
    }

    /**
     * @param  null|MinimumTemperature $minimumTemperature
     * @return static
     */
    public function setMinimumTemperature(
        ?MinimumTemperature $minimumTemperature = null
    ): static {
        $this->minimumTemperature = $minimumTemperature;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMinimumTemperature(): static
    {
        $this->minimumTemperature = null;

        return $this;
    }

    /**
     * @return null|MaximumTemperature
     */
    public function getMaximumTemperature(): ?MaximumTemperature
    {
        return $this->maximumTemperature;
    }

    /**
     * @return MaximumTemperature
     */
    public function getMaximumTemperatureWithCreate(): MaximumTemperature
    {
        $this->maximumTemperature ??= new MaximumTemperature();

        return $this->maximumTemperature;
    }

    /**
     * @param  null|MaximumTemperature $maximumTemperature
     * @return static
     */
    public function setMaximumTemperature(
        ?MaximumTemperature $maximumTemperature = null
    ): static {
        $this->maximumTemperature = $maximumTemperature;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMaximumTemperature(): static
    {
        $this->maximumTemperature = null;

        return $this;
    }

    /**
     * @return null|array<GoodsItem>
     */
    public function getGoodsItem(): ?array
    {
        return $this->goodsItem;
    }

    /**
     * @param  null|array<GoodsItem> $goodsItem
     * @return static
     */
    public function setGoodsItem(
        ?array $goodsItem = null
    ): static {
        $this->goodsItem = $goodsItem;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetGoodsItem(): static
    {
        $this->goodsItem = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearGoodsItem(): static
    {
        $this->goodsItem = [];

        return $this;
    }

    /**
     * @return null|GoodsItem
     */
    public function firstGoodsItem(): ?GoodsItem
    {
        $goodsItem = $this->goodsItem ?? [];
        $goodsItem = InvoiceSuiteArrayUtils::first($goodsItem);

        if (false === $goodsItem) {
            return null;
        }

        return $goodsItem;
    }

    /**
     * @return null|GoodsItem
     */
    public function lastGoodsItem(): ?GoodsItem
    {
        $goodsItem = $this->goodsItem ?? [];
        $goodsItem = InvoiceSuiteArrayUtils::last($goodsItem);

        if (false === $goodsItem) {
            return null;
        }

        return $goodsItem;
    }

    /**
     * @param  GoodsItem $goodsItem
     * @return static
     */
    public function addToGoodsItem(
        GoodsItem $goodsItem
    ): static {
        $this->goodsItem[] = $goodsItem;

        return $this;
    }

    /**
     * @return GoodsItem
     */
    public function addToGoodsItemWithCreate(): GoodsItem
    {
        $this->addToGoodsItem($goodsItem = new GoodsItem());

        return $goodsItem;
    }

    /**
     * @param  GoodsItem $goodsItem
     * @return static
     */
    public function addOnceToGoodsItem(
        GoodsItem $goodsItem
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->goodsItem)) {
            $this->goodsItem = [];
        }

        $this->goodsItem[0] = $goodsItem;

        return $this;
    }

    /**
     * @return GoodsItem
     */
    public function addOnceToGoodsItemWithCreate(): GoodsItem
    {
        if (!InvoiceSuiteArrayUtils::is($this->goodsItem)) {
            $this->goodsItem = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->goodsItem)) {
            $this->addOnceToGoodsItem(new GoodsItem());
        }

        return $this->goodsItem[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(GoodsItem): mixed $callback
     * @return static
     */
    public function forEachGoodsItem(
        callable $callback
    ): static {
        foreach ($this->goodsItem ?? [] as $goodsItem) {
            $callback($goodsItem);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(GoodsItem): mixed  $callback
     * @return array<array-key, GoodsItem>
     */
    public function filterGoodsItems(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->goodsItem ?? [], $callback);
    }

    /**
     * @return null|FloorSpaceMeasurementDimension
     */
    public function getFloorSpaceMeasurementDimension(): ?FloorSpaceMeasurementDimension
    {
        return $this->floorSpaceMeasurementDimension;
    }

    /**
     * @return FloorSpaceMeasurementDimension
     */
    public function getFloorSpaceMeasurementDimensionWithCreate(): FloorSpaceMeasurementDimension
    {
        $this->floorSpaceMeasurementDimension ??= new FloorSpaceMeasurementDimension();

        return $this->floorSpaceMeasurementDimension;
    }

    /**
     * @param  null|FloorSpaceMeasurementDimension $floorSpaceMeasurementDimension
     * @return static
     */
    public function setFloorSpaceMeasurementDimension(
        ?FloorSpaceMeasurementDimension $floorSpaceMeasurementDimension = null,
    ): static {
        $this->floorSpaceMeasurementDimension = $floorSpaceMeasurementDimension;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetFloorSpaceMeasurementDimension(): static
    {
        $this->floorSpaceMeasurementDimension = null;

        return $this;
    }

    /**
     * @return null|PalletSpaceMeasurementDimension
     */
    public function getPalletSpaceMeasurementDimension(): ?PalletSpaceMeasurementDimension
    {
        return $this->palletSpaceMeasurementDimension;
    }

    /**
     * @return PalletSpaceMeasurementDimension
     */
    public function getPalletSpaceMeasurementDimensionWithCreate(): PalletSpaceMeasurementDimension
    {
        $this->palletSpaceMeasurementDimension ??= new PalletSpaceMeasurementDimension();

        return $this->palletSpaceMeasurementDimension;
    }

    /**
     * @param  null|PalletSpaceMeasurementDimension $palletSpaceMeasurementDimension
     * @return static
     */
    public function setPalletSpaceMeasurementDimension(
        ?PalletSpaceMeasurementDimension $palletSpaceMeasurementDimension = null,
    ): static {
        $this->palletSpaceMeasurementDimension = $palletSpaceMeasurementDimension;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPalletSpaceMeasurementDimension(): static
    {
        $this->palletSpaceMeasurementDimension = null;

        return $this;
    }

    /**
     * @return null|array<ShipmentDocumentReference>
     */
    public function getShipmentDocumentReference(): ?array
    {
        return $this->shipmentDocumentReference;
    }

    /**
     * @param  null|array<ShipmentDocumentReference> $shipmentDocumentReference
     * @return static
     */
    public function setShipmentDocumentReference(
        ?array $shipmentDocumentReference = null
    ): static {
        $this->shipmentDocumentReference = $shipmentDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetShipmentDocumentReference(): static
    {
        $this->shipmentDocumentReference = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearShipmentDocumentReference(): static
    {
        $this->shipmentDocumentReference = [];

        return $this;
    }

    /**
     * @return null|ShipmentDocumentReference
     */
    public function firstShipmentDocumentReference(): ?ShipmentDocumentReference
    {
        $shipmentDocumentReference = $this->shipmentDocumentReference ?? [];
        $shipmentDocumentReference = InvoiceSuiteArrayUtils::first($shipmentDocumentReference);

        if (false === $shipmentDocumentReference) {
            return null;
        }

        return $shipmentDocumentReference;
    }

    /**
     * @return null|ShipmentDocumentReference
     */
    public function lastShipmentDocumentReference(): ?ShipmentDocumentReference
    {
        $shipmentDocumentReference = $this->shipmentDocumentReference ?? [];
        $shipmentDocumentReference = InvoiceSuiteArrayUtils::last($shipmentDocumentReference);

        if (false === $shipmentDocumentReference) {
            return null;
        }

        return $shipmentDocumentReference;
    }

    /**
     * @param  ShipmentDocumentReference $shipmentDocumentReference
     * @return static
     */
    public function addToShipmentDocumentReference(
        ShipmentDocumentReference $shipmentDocumentReference
    ): static {
        $this->shipmentDocumentReference[] = $shipmentDocumentReference;

        return $this;
    }

    /**
     * @return ShipmentDocumentReference
     */
    public function addToShipmentDocumentReferenceWithCreate(): ShipmentDocumentReference
    {
        $this->addToShipmentDocumentReference($shipmentDocumentReference = new ShipmentDocumentReference());

        return $shipmentDocumentReference;
    }

    /**
     * @param  ShipmentDocumentReference $shipmentDocumentReference
     * @return static
     */
    public function addOnceToShipmentDocumentReference(
        ShipmentDocumentReference $shipmentDocumentReference
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->shipmentDocumentReference)) {
            $this->shipmentDocumentReference = [];
        }

        $this->shipmentDocumentReference[0] = $shipmentDocumentReference;

        return $this;
    }

    /**
     * @return ShipmentDocumentReference
     */
    public function addOnceToShipmentDocumentReferenceWithCreate(): ShipmentDocumentReference
    {
        if (!InvoiceSuiteArrayUtils::is($this->shipmentDocumentReference)) {
            $this->shipmentDocumentReference = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->shipmentDocumentReference)) {
            $this->addOnceToShipmentDocumentReference(new ShipmentDocumentReference());
        }

        return $this->shipmentDocumentReference[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ShipmentDocumentReference): mixed $callback
     * @return static
     */
    public function forEachShipmentDocumentReference(
        callable $callback
    ): static {
        foreach ($this->shipmentDocumentReference ?? [] as $shipmentDocumentReference) {
            $callback($shipmentDocumentReference);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ShipmentDocumentReference): mixed  $callback
     * @return array<array-key, ShipmentDocumentReference>
     */
    public function filterShipmentDocumentReferences(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->shipmentDocumentReference ?? [], $callback);
    }

    /**
     * @return null|array<Status>
     */
    public function getStatus(): ?array
    {
        return $this->status;
    }

    /**
     * @param  null|array<Status> $status
     * @return static
     */
    public function setStatus(
        ?array $status = null
    ): static {
        $this->status = $status;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetStatus(): static
    {
        $this->status = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearStatus(): static
    {
        $this->status = [];

        return $this;
    }

    /**
     * @return null|Status
     */
    public function firstStatus(): ?Status
    {
        $status = $this->status ?? [];
        $status = InvoiceSuiteArrayUtils::first($status);

        if (false === $status) {
            return null;
        }

        return $status;
    }

    /**
     * @return null|Status
     */
    public function lastStatus(): ?Status
    {
        $status = $this->status ?? [];
        $status = InvoiceSuiteArrayUtils::last($status);

        if (false === $status) {
            return null;
        }

        return $status;
    }

    /**
     * @param  Status $status
     * @return static
     */
    public function addToStatus(
        Status $status
    ): static {
        $this->status[] = $status;

        return $this;
    }

    /**
     * @return Status
     */
    public function addToStatusWithCreate(): Status
    {
        $this->addToStatus($status = new Status());

        return $status;
    }

    /**
     * @param  Status $status
     * @return static
     */
    public function addOnceToStatus(
        Status $status
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->status)) {
            $this->status = [];
        }

        $this->status[0] = $status;

        return $this;
    }

    /**
     * @return Status
     */
    public function addOnceToStatusWithCreate(): Status
    {
        if (!InvoiceSuiteArrayUtils::is($this->status)) {
            $this->status = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->status)) {
            $this->addOnceToStatus(new Status());
        }

        return $this->status[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Status): mixed $callback
     * @return static
     */
    public function forEachStatus(
        callable $callback
    ): static {
        foreach ($this->status ?? [] as $status) {
            $callback($status);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Status): mixed  $callback
     * @return array<array-key, Status>
     */
    public function filterStatuses(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->status ?? [], $callback);
    }

    /**
     * @return null|array<CustomsDeclaration>
     */
    public function getCustomsDeclaration(): ?array
    {
        return $this->customsDeclaration;
    }

    /**
     * @param  null|array<CustomsDeclaration> $customsDeclaration
     * @return static
     */
    public function setCustomsDeclaration(
        ?array $customsDeclaration = null
    ): static {
        $this->customsDeclaration = $customsDeclaration;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCustomsDeclaration(): static
    {
        $this->customsDeclaration = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearCustomsDeclaration(): static
    {
        $this->customsDeclaration = [];

        return $this;
    }

    /**
     * @return null|CustomsDeclaration
     */
    public function firstCustomsDeclaration(): ?CustomsDeclaration
    {
        $customsDeclaration = $this->customsDeclaration ?? [];
        $customsDeclaration = InvoiceSuiteArrayUtils::first($customsDeclaration);

        if (false === $customsDeclaration) {
            return null;
        }

        return $customsDeclaration;
    }

    /**
     * @return null|CustomsDeclaration
     */
    public function lastCustomsDeclaration(): ?CustomsDeclaration
    {
        $customsDeclaration = $this->customsDeclaration ?? [];
        $customsDeclaration = InvoiceSuiteArrayUtils::last($customsDeclaration);

        if (false === $customsDeclaration) {
            return null;
        }

        return $customsDeclaration;
    }

    /**
     * @param  CustomsDeclaration $customsDeclaration
     * @return static
     */
    public function addToCustomsDeclaration(
        CustomsDeclaration $customsDeclaration
    ): static {
        $this->customsDeclaration[] = $customsDeclaration;

        return $this;
    }

    /**
     * @return CustomsDeclaration
     */
    public function addToCustomsDeclarationWithCreate(): CustomsDeclaration
    {
        $this->addToCustomsDeclaration($customsDeclaration = new CustomsDeclaration());

        return $customsDeclaration;
    }

    /**
     * @param  CustomsDeclaration $customsDeclaration
     * @return static
     */
    public function addOnceToCustomsDeclaration(
        CustomsDeclaration $customsDeclaration
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->customsDeclaration)) {
            $this->customsDeclaration = [];
        }

        $this->customsDeclaration[0] = $customsDeclaration;

        return $this;
    }

    /**
     * @return CustomsDeclaration
     */
    public function addOnceToCustomsDeclarationWithCreate(): CustomsDeclaration
    {
        if (!InvoiceSuiteArrayUtils::is($this->customsDeclaration)) {
            $this->customsDeclaration = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->customsDeclaration)) {
            $this->addOnceToCustomsDeclaration(new CustomsDeclaration());
        }

        return $this->customsDeclaration[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(CustomsDeclaration): mixed $callback
     * @return static
     */
    public function forEachCustomsDeclaration(
        callable $callback
    ): static {
        foreach ($this->customsDeclaration ?? [] as $customsDeclaration) {
            $callback($customsDeclaration);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(CustomsDeclaration): mixed  $callback
     * @return array<array-key, CustomsDeclaration>
     */
    public function filterCustomsDeclarations(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->customsDeclaration ?? [], $callback);
    }

    /**
     * @return null|array<ReferencedShipment>
     */
    public function getReferencedShipment(): ?array
    {
        return $this->referencedShipment;
    }

    /**
     * @param  null|array<ReferencedShipment> $referencedShipment
     * @return static
     */
    public function setReferencedShipment(
        ?array $referencedShipment = null
    ): static {
        $this->referencedShipment = $referencedShipment;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetReferencedShipment(): static
    {
        $this->referencedShipment = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearReferencedShipment(): static
    {
        $this->referencedShipment = [];

        return $this;
    }

    /**
     * @return null|ReferencedShipment
     */
    public function firstReferencedShipment(): ?ReferencedShipment
    {
        $referencedShipment = $this->referencedShipment ?? [];
        $referencedShipment = InvoiceSuiteArrayUtils::first($referencedShipment);

        if (false === $referencedShipment) {
            return null;
        }

        return $referencedShipment;
    }

    /**
     * @return null|ReferencedShipment
     */
    public function lastReferencedShipment(): ?ReferencedShipment
    {
        $referencedShipment = $this->referencedShipment ?? [];
        $referencedShipment = InvoiceSuiteArrayUtils::last($referencedShipment);

        if (false === $referencedShipment) {
            return null;
        }

        return $referencedShipment;
    }

    /**
     * @param  ReferencedShipment $referencedShipment
     * @return static
     */
    public function addToReferencedShipment(
        ReferencedShipment $referencedShipment
    ): static {
        $this->referencedShipment[] = $referencedShipment;

        return $this;
    }

    /**
     * @return ReferencedShipment
     */
    public function addToReferencedShipmentWithCreate(): ReferencedShipment
    {
        $this->addToReferencedShipment($referencedShipment = new ReferencedShipment());

        return $referencedShipment;
    }

    /**
     * @param  ReferencedShipment $referencedShipment
     * @return static
     */
    public function addOnceToReferencedShipment(
        ReferencedShipment $referencedShipment
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->referencedShipment)) {
            $this->referencedShipment = [];
        }

        $this->referencedShipment[0] = $referencedShipment;

        return $this;
    }

    /**
     * @return ReferencedShipment
     */
    public function addOnceToReferencedShipmentWithCreate(): ReferencedShipment
    {
        if (!InvoiceSuiteArrayUtils::is($this->referencedShipment)) {
            $this->referencedShipment = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->referencedShipment)) {
            $this->addOnceToReferencedShipment(new ReferencedShipment());
        }

        return $this->referencedShipment[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ReferencedShipment): mixed $callback
     * @return static
     */
    public function forEachReferencedShipment(
        callable $callback
    ): static {
        foreach ($this->referencedShipment ?? [] as $referencedShipment) {
            $callback($referencedShipment);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ReferencedShipment): mixed  $callback
     * @return array<array-key, ReferencedShipment>
     */
    public function filterReferencedShipments(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->referencedShipment ?? [], $callback);
    }

    /**
     * @return null|array<Package>
     */
    public function getPackage(): ?array
    {
        return $this->package;
    }

    /**
     * @param  null|array<Package> $package
     * @return static
     */
    public function setPackage(
        ?array $package = null
    ): static {
        $this->package = $package;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPackage(): static
    {
        $this->package = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearPackage(): static
    {
        $this->package = [];

        return $this;
    }

    /**
     * @return null|Package
     */
    public function firstPackage(): ?Package
    {
        $package = $this->package ?? [];
        $package = InvoiceSuiteArrayUtils::first($package);

        if (false === $package) {
            return null;
        }

        return $package;
    }

    /**
     * @return null|Package
     */
    public function lastPackage(): ?Package
    {
        $package = $this->package ?? [];
        $package = InvoiceSuiteArrayUtils::last($package);

        if (false === $package) {
            return null;
        }

        return $package;
    }

    /**
     * @param  Package $package
     * @return static
     */
    public function addToPackage(
        Package $package
    ): static {
        $this->package[] = $package;

        return $this;
    }

    /**
     * @return Package
     */
    public function addToPackageWithCreate(): Package
    {
        $this->addToPackage($package = new Package());

        return $package;
    }

    /**
     * @param  Package $package
     * @return static
     */
    public function addOnceToPackage(
        Package $package
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->package)) {
            $this->package = [];
        }

        $this->package[0] = $package;

        return $this;
    }

    /**
     * @return Package
     */
    public function addOnceToPackageWithCreate(): Package
    {
        if (!InvoiceSuiteArrayUtils::is($this->package)) {
            $this->package = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->package)) {
            $this->addOnceToPackage(new Package());
        }

        return $this->package[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Package): mixed $callback
     * @return static
     */
    public function forEachPackage(
        callable $callback
    ): static {
        foreach ($this->package ?? [] as $package) {
            $callback($package);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Package): mixed  $callback
     * @return array<array-key, Package>
     */
    public function filterPackages(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->package ?? [], $callback);
    }
}
