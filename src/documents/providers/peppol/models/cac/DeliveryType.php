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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MaximumQuantity;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MinimumQuantity;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Quantity;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ReleaseID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TrackingID;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL delivery aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class DeliveryType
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
     * @var null|Quantity
     */
    #[JMS\Accessor(getter: 'getQuantity', setter: 'setQuantity')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Quantity')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Quantity')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $quantity;

    /**
     * @var null|MinimumQuantity
     */
    #[JMS\Accessor(getter: 'getMinimumQuantity', setter: 'setMinimumQuantity')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MinimumQuantity')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MinimumQuantity')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $minimumQuantity;

    /**
     * @var null|MaximumQuantity
     */
    #[JMS\Accessor(getter: 'getMaximumQuantity', setter: 'setMaximumQuantity')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MaximumQuantity')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MaximumQuantity')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $maximumQuantity;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getActualDeliveryDate', setter: 'setActualDeliveryDate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ActualDeliveryDate')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $actualDeliveryDate;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getActualDeliveryTime', setter: 'setActualDeliveryTime')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ActualDeliveryTime')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Time')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $actualDeliveryTime;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getLatestDeliveryDate', setter: 'setLatestDeliveryDate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('LatestDeliveryDate')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $latestDeliveryDate;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getLatestDeliveryTime', setter: 'setLatestDeliveryTime')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('LatestDeliveryTime')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Time')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $latestDeliveryTime;

    /**
     * @var null|ReleaseID
     */
    #[JMS\Accessor(getter: 'getReleaseID', setter: 'setReleaseID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ReleaseID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ReleaseID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $releaseID;

    /**
     * @var null|TrackingID
     */
    #[JMS\Accessor(getter: 'getTrackingID', setter: 'setTrackingID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TrackingID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TrackingID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $trackingID;

    /**
     * @var null|DeliveryAddress
     */
    #[JMS\Accessor(getter: 'getDeliveryAddress', setter: 'setDeliveryAddress')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DeliveryAddress')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\DeliveryAddress')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $deliveryAddress;

    /**
     * @var null|DeliveryLocation
     */
    #[JMS\Accessor(getter: 'getDeliveryLocation', setter: 'setDeliveryLocation')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DeliveryLocation')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\DeliveryLocation')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $deliveryLocation;

    /**
     * @var null|AlternativeDeliveryLocation
     */
    #[JMS\Accessor(getter: 'getAlternativeDeliveryLocation', setter: 'setAlternativeDeliveryLocation')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AlternativeDeliveryLocation')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\AlternativeDeliveryLocation')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $alternativeDeliveryLocation;

    /**
     * @var null|RequestedDeliveryPeriod
     */
    #[JMS\Accessor(getter: 'getRequestedDeliveryPeriod', setter: 'setRequestedDeliveryPeriod')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('RequestedDeliveryPeriod')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\RequestedDeliveryPeriod')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $requestedDeliveryPeriod;

    /**
     * @var null|PromisedDeliveryPeriod
     */
    #[JMS\Accessor(getter: 'getPromisedDeliveryPeriod', setter: 'setPromisedDeliveryPeriod')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PromisedDeliveryPeriod')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\PromisedDeliveryPeriod')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $promisedDeliveryPeriod;

    /**
     * @var null|EstimatedDeliveryPeriod
     */
    #[JMS\Accessor(getter: 'getEstimatedDeliveryPeriod', setter: 'setEstimatedDeliveryPeriod')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('EstimatedDeliveryPeriod')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\EstimatedDeliveryPeriod')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $estimatedDeliveryPeriod;

    /**
     * @var null|CarrierParty
     */
    #[JMS\Accessor(getter: 'getCarrierParty', setter: 'setCarrierParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('CarrierParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\CarrierParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $carrierParty;

    /**
     * @var null|DeliveryParty
     */
    #[JMS\Accessor(getter: 'getDeliveryParty', setter: 'setDeliveryParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DeliveryParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\DeliveryParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $deliveryParty;

    /**
     * @var null|array<NotifyParty>
     */
    #[JMS\Accessor(getter: 'getNotifyParty', setter: 'setNotifyParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('NotifyParty')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\NotifyParty>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'NotifyParty', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $notifyParty;

    /**
     * @var null|Despatch
     */
    #[JMS\Accessor(getter: 'getDespatch', setter: 'setDespatch')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Despatch')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\Despatch')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $despatch;

    /**
     * @var null|array<DeliveryTerms>
     */
    #[JMS\Accessor(getter: 'getDeliveryTerms', setter: 'setDeliveryTerms')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DeliveryTerms')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\DeliveryTerms>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'DeliveryTerms', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $deliveryTerms;

    /**
     * @var null|MinimumDeliveryUnit
     */
    #[JMS\Accessor(getter: 'getMinimumDeliveryUnit', setter: 'setMinimumDeliveryUnit')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MinimumDeliveryUnit')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\MinimumDeliveryUnit')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $minimumDeliveryUnit;

    /**
     * @var null|MaximumDeliveryUnit
     */
    #[JMS\Accessor(getter: 'getMaximumDeliveryUnit', setter: 'setMaximumDeliveryUnit')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MaximumDeliveryUnit')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\MaximumDeliveryUnit')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $maximumDeliveryUnit;

    /**
     * @var null|Shipment
     */
    #[JMS\Accessor(getter: 'getShipment', setter: 'setShipment')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Shipment')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\Shipment')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $shipment;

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
     * @return null|Quantity
     */
    public function getQuantity(): ?Quantity
    {
        return $this->quantity;
    }

    /**
     * @return Quantity
     */
    public function getQuantityWithCreate(): Quantity
    {
        $this->quantity ??= new Quantity();

        return $this->quantity;
    }

    /**
     * @param  null|Quantity $quantity
     * @return static
     */
    public function setQuantity(
        ?Quantity $quantity = null
    ): static {
        $this->quantity = $quantity;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetQuantity(): static
    {
        $this->quantity = null;

        return $this;
    }

    /**
     * @return null|MinimumQuantity
     */
    public function getMinimumQuantity(): ?MinimumQuantity
    {
        return $this->minimumQuantity;
    }

    /**
     * @return MinimumQuantity
     */
    public function getMinimumQuantityWithCreate(): MinimumQuantity
    {
        $this->minimumQuantity ??= new MinimumQuantity();

        return $this->minimumQuantity;
    }

    /**
     * @param  null|MinimumQuantity $minimumQuantity
     * @return static
     */
    public function setMinimumQuantity(
        ?MinimumQuantity $minimumQuantity = null
    ): static {
        $this->minimumQuantity = $minimumQuantity;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMinimumQuantity(): static
    {
        $this->minimumQuantity = null;

        return $this;
    }

    /**
     * @return null|MaximumQuantity
     */
    public function getMaximumQuantity(): ?MaximumQuantity
    {
        return $this->maximumQuantity;
    }

    /**
     * @return MaximumQuantity
     */
    public function getMaximumQuantityWithCreate(): MaximumQuantity
    {
        $this->maximumQuantity ??= new MaximumQuantity();

        return $this->maximumQuantity;
    }

    /**
     * @param  null|MaximumQuantity $maximumQuantity
     * @return static
     */
    public function setMaximumQuantity(
        ?MaximumQuantity $maximumQuantity = null
    ): static {
        $this->maximumQuantity = $maximumQuantity;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMaximumQuantity(): static
    {
        $this->maximumQuantity = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getActualDeliveryDate(): ?DateTimeInterface
    {
        return $this->actualDeliveryDate;
    }

    /**
     * @param  null|DateTimeInterface $actualDeliveryDate
     * @return static
     */
    public function setActualDeliveryDate(
        ?DateTimeInterface $actualDeliveryDate = null
    ): static {
        $this->actualDeliveryDate = $actualDeliveryDate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetActualDeliveryDate(): static
    {
        $this->actualDeliveryDate = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getActualDeliveryTime(): ?DateTimeInterface
    {
        return $this->actualDeliveryTime;
    }

    /**
     * @param  null|DateTimeInterface $actualDeliveryTime
     * @return static
     */
    public function setActualDeliveryTime(
        ?DateTimeInterface $actualDeliveryTime = null
    ): static {
        $this->actualDeliveryTime = $actualDeliveryTime;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetActualDeliveryTime(): static
    {
        $this->actualDeliveryTime = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getLatestDeliveryDate(): ?DateTimeInterface
    {
        return $this->latestDeliveryDate;
    }

    /**
     * @param  null|DateTimeInterface $latestDeliveryDate
     * @return static
     */
    public function setLatestDeliveryDate(
        ?DateTimeInterface $latestDeliveryDate = null
    ): static {
        $this->latestDeliveryDate = $latestDeliveryDate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLatestDeliveryDate(): static
    {
        $this->latestDeliveryDate = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getLatestDeliveryTime(): ?DateTimeInterface
    {
        return $this->latestDeliveryTime;
    }

    /**
     * @param  null|DateTimeInterface $latestDeliveryTime
     * @return static
     */
    public function setLatestDeliveryTime(
        ?DateTimeInterface $latestDeliveryTime = null
    ): static {
        $this->latestDeliveryTime = $latestDeliveryTime;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLatestDeliveryTime(): static
    {
        $this->latestDeliveryTime = null;

        return $this;
    }

    /**
     * @return null|ReleaseID
     */
    public function getReleaseID(): ?ReleaseID
    {
        return $this->releaseID;
    }

    /**
     * @return ReleaseID
     */
    public function getReleaseIDWithCreate(): ReleaseID
    {
        $this->releaseID ??= new ReleaseID();

        return $this->releaseID;
    }

    /**
     * @param  null|ReleaseID $releaseID
     * @return static
     */
    public function setReleaseID(
        ?ReleaseID $releaseID = null
    ): static {
        $this->releaseID = $releaseID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetReleaseID(): static
    {
        $this->releaseID = null;

        return $this;
    }

    /**
     * @return null|TrackingID
     */
    public function getTrackingID(): ?TrackingID
    {
        return $this->trackingID;
    }

    /**
     * @return TrackingID
     */
    public function getTrackingIDWithCreate(): TrackingID
    {
        $this->trackingID ??= new TrackingID();

        return $this->trackingID;
    }

    /**
     * @param  null|TrackingID $trackingID
     * @return static
     */
    public function setTrackingID(
        ?TrackingID $trackingID = null
    ): static {
        $this->trackingID = $trackingID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTrackingID(): static
    {
        $this->trackingID = null;

        return $this;
    }

    /**
     * @return null|DeliveryAddress
     */
    public function getDeliveryAddress(): ?DeliveryAddress
    {
        return $this->deliveryAddress;
    }

    /**
     * @return DeliveryAddress
     */
    public function getDeliveryAddressWithCreate(): DeliveryAddress
    {
        $this->deliveryAddress ??= new DeliveryAddress();

        return $this->deliveryAddress;
    }

    /**
     * @param  null|DeliveryAddress $deliveryAddress
     * @return static
     */
    public function setDeliveryAddress(
        ?DeliveryAddress $deliveryAddress = null
    ): static {
        $this->deliveryAddress = $deliveryAddress;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDeliveryAddress(): static
    {
        $this->deliveryAddress = null;

        return $this;
    }

    /**
     * @return null|DeliveryLocation
     */
    public function getDeliveryLocation(): ?DeliveryLocation
    {
        return $this->deliveryLocation;
    }

    /**
     * @return DeliveryLocation
     */
    public function getDeliveryLocationWithCreate(): DeliveryLocation
    {
        $this->deliveryLocation ??= new DeliveryLocation();

        return $this->deliveryLocation;
    }

    /**
     * @param  null|DeliveryLocation $deliveryLocation
     * @return static
     */
    public function setDeliveryLocation(
        ?DeliveryLocation $deliveryLocation = null
    ): static {
        $this->deliveryLocation = $deliveryLocation;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDeliveryLocation(): static
    {
        $this->deliveryLocation = null;

        return $this;
    }

    /**
     * @return null|AlternativeDeliveryLocation
     */
    public function getAlternativeDeliveryLocation(): ?AlternativeDeliveryLocation
    {
        return $this->alternativeDeliveryLocation;
    }

    /**
     * @return AlternativeDeliveryLocation
     */
    public function getAlternativeDeliveryLocationWithCreate(): AlternativeDeliveryLocation
    {
        $this->alternativeDeliveryLocation ??= new AlternativeDeliveryLocation();

        return $this->alternativeDeliveryLocation;
    }

    /**
     * @param  null|AlternativeDeliveryLocation $alternativeDeliveryLocation
     * @return static
     */
    public function setAlternativeDeliveryLocation(
        ?AlternativeDeliveryLocation $alternativeDeliveryLocation = null,
    ): static {
        $this->alternativeDeliveryLocation = $alternativeDeliveryLocation;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAlternativeDeliveryLocation(): static
    {
        $this->alternativeDeliveryLocation = null;

        return $this;
    }

    /**
     * @return null|RequestedDeliveryPeriod
     */
    public function getRequestedDeliveryPeriod(): ?RequestedDeliveryPeriod
    {
        return $this->requestedDeliveryPeriod;
    }

    /**
     * @return RequestedDeliveryPeriod
     */
    public function getRequestedDeliveryPeriodWithCreate(): RequestedDeliveryPeriod
    {
        $this->requestedDeliveryPeriod ??= new RequestedDeliveryPeriod();

        return $this->requestedDeliveryPeriod;
    }

    /**
     * @param  null|RequestedDeliveryPeriod $requestedDeliveryPeriod
     * @return static
     */
    public function setRequestedDeliveryPeriod(
        ?RequestedDeliveryPeriod $requestedDeliveryPeriod = null
    ): static {
        $this->requestedDeliveryPeriod = $requestedDeliveryPeriod;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRequestedDeliveryPeriod(): static
    {
        $this->requestedDeliveryPeriod = null;

        return $this;
    }

    /**
     * @return null|PromisedDeliveryPeriod
     */
    public function getPromisedDeliveryPeriod(): ?PromisedDeliveryPeriod
    {
        return $this->promisedDeliveryPeriod;
    }

    /**
     * @return PromisedDeliveryPeriod
     */
    public function getPromisedDeliveryPeriodWithCreate(): PromisedDeliveryPeriod
    {
        $this->promisedDeliveryPeriod ??= new PromisedDeliveryPeriod();

        return $this->promisedDeliveryPeriod;
    }

    /**
     * @param  null|PromisedDeliveryPeriod $promisedDeliveryPeriod
     * @return static
     */
    public function setPromisedDeliveryPeriod(
        ?PromisedDeliveryPeriod $promisedDeliveryPeriod = null
    ): static {
        $this->promisedDeliveryPeriod = $promisedDeliveryPeriod;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPromisedDeliveryPeriod(): static
    {
        $this->promisedDeliveryPeriod = null;

        return $this;
    }

    /**
     * @return null|EstimatedDeliveryPeriod
     */
    public function getEstimatedDeliveryPeriod(): ?EstimatedDeliveryPeriod
    {
        return $this->estimatedDeliveryPeriod;
    }

    /**
     * @return EstimatedDeliveryPeriod
     */
    public function getEstimatedDeliveryPeriodWithCreate(): EstimatedDeliveryPeriod
    {
        $this->estimatedDeliveryPeriod ??= new EstimatedDeliveryPeriod();

        return $this->estimatedDeliveryPeriod;
    }

    /**
     * @param  null|EstimatedDeliveryPeriod $estimatedDeliveryPeriod
     * @return static
     */
    public function setEstimatedDeliveryPeriod(
        ?EstimatedDeliveryPeriod $estimatedDeliveryPeriod = null
    ): static {
        $this->estimatedDeliveryPeriod = $estimatedDeliveryPeriod;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetEstimatedDeliveryPeriod(): static
    {
        $this->estimatedDeliveryPeriod = null;

        return $this;
    }

    /**
     * @return null|CarrierParty
     */
    public function getCarrierParty(): ?CarrierParty
    {
        return $this->carrierParty;
    }

    /**
     * @return CarrierParty
     */
    public function getCarrierPartyWithCreate(): CarrierParty
    {
        $this->carrierParty ??= new CarrierParty();

        return $this->carrierParty;
    }

    /**
     * @param  null|CarrierParty $carrierParty
     * @return static
     */
    public function setCarrierParty(
        ?CarrierParty $carrierParty = null
    ): static {
        $this->carrierParty = $carrierParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCarrierParty(): static
    {
        $this->carrierParty = null;

        return $this;
    }

    /**
     * @return null|DeliveryParty
     */
    public function getDeliveryParty(): ?DeliveryParty
    {
        return $this->deliveryParty;
    }

    /**
     * @return DeliveryParty
     */
    public function getDeliveryPartyWithCreate(): DeliveryParty
    {
        $this->deliveryParty ??= new DeliveryParty();

        return $this->deliveryParty;
    }

    /**
     * @param  null|DeliveryParty $deliveryParty
     * @return static
     */
    public function setDeliveryParty(
        ?DeliveryParty $deliveryParty = null
    ): static {
        $this->deliveryParty = $deliveryParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDeliveryParty(): static
    {
        $this->deliveryParty = null;

        return $this;
    }

    /**
     * @return null|array<NotifyParty>
     */
    public function getNotifyParty(): ?array
    {
        return $this->notifyParty;
    }

    /**
     * @param  null|array<NotifyParty> $notifyParty
     * @return static
     */
    public function setNotifyParty(
        ?array $notifyParty = null
    ): static {
        $this->notifyParty = $notifyParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetNotifyParty(): static
    {
        $this->notifyParty = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearNotifyParty(): static
    {
        $this->notifyParty = [];

        return $this;
    }

    /**
     * @return null|NotifyParty
     */
    public function firstNotifyParty(): ?NotifyParty
    {
        $notifyParty = $this->notifyParty ?? [];
        $notifyParty = InvoiceSuiteArrayUtils::first($notifyParty);

        if (false === $notifyParty) {
            return null;
        }

        return $notifyParty;
    }

    /**
     * @return null|NotifyParty
     */
    public function lastNotifyParty(): ?NotifyParty
    {
        $notifyParty = $this->notifyParty ?? [];
        $notifyParty = InvoiceSuiteArrayUtils::last($notifyParty);

        if (false === $notifyParty) {
            return null;
        }

        return $notifyParty;
    }

    /**
     * @param  NotifyParty $notifyParty
     * @return static
     */
    public function addToNotifyParty(
        NotifyParty $notifyParty
    ): static {
        $this->notifyParty[] = $notifyParty;

        return $this;
    }

    /**
     * @return NotifyParty
     */
    public function addToNotifyPartyWithCreate(): NotifyParty
    {
        $this->addToNotifyParty($notifyParty = new NotifyParty());

        return $notifyParty;
    }

    /**
     * @param  NotifyParty $notifyParty
     * @return static
     */
    public function addOnceToNotifyParty(
        NotifyParty $notifyParty
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->notifyParty)) {
            $this->notifyParty = [];
        }

        $this->notifyParty[0] = $notifyParty;

        return $this;
    }

    /**
     * @return NotifyParty
     */
    public function addOnceToNotifyPartyWithCreate(): NotifyParty
    {
        if (!InvoiceSuiteArrayUtils::is($this->notifyParty)) {
            $this->notifyParty = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->notifyParty)) {
            $this->addOnceToNotifyParty(new NotifyParty());
        }

        return $this->notifyParty[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(NotifyParty): mixed $callback
     * @return static
     */
    public function forEachNotifyParty(
        callable $callback
    ): static {
        foreach ($this->notifyParty ?? [] as $notifyParty) {
            $callback($notifyParty);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(NotifyParty): mixed  $callback
     * @return array<array-key, NotifyParty>
     */
    public function filterNotifyParties(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->notifyParty ?? [], $callback);
    }

    /**
     * @return null|Despatch
     */
    public function getDespatch(): ?Despatch
    {
        return $this->despatch;
    }

    /**
     * @return Despatch
     */
    public function getDespatchWithCreate(): Despatch
    {
        $this->despatch ??= new Despatch();

        return $this->despatch;
    }

    /**
     * @param  null|Despatch $despatch
     * @return static
     */
    public function setDespatch(
        ?Despatch $despatch = null
    ): static {
        $this->despatch = $despatch;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDespatch(): static
    {
        $this->despatch = null;

        return $this;
    }

    /**
     * @return null|array<DeliveryTerms>
     */
    public function getDeliveryTerms(): ?array
    {
        return $this->deliveryTerms;
    }

    /**
     * @param  null|array<DeliveryTerms> $deliveryTerms
     * @return static
     */
    public function setDeliveryTerms(
        ?array $deliveryTerms = null
    ): static {
        $this->deliveryTerms = $deliveryTerms;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDeliveryTerms(): static
    {
        $this->deliveryTerms = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearDeliveryTerms(): static
    {
        $this->deliveryTerms = [];

        return $this;
    }

    /**
     * @return null|DeliveryTerms
     */
    public function firstDeliveryTerms(): ?DeliveryTerms
    {
        $deliveryTerms = $this->deliveryTerms ?? [];
        $deliveryTerms = InvoiceSuiteArrayUtils::first($deliveryTerms);

        if (false === $deliveryTerms) {
            return null;
        }

        return $deliveryTerms;
    }

    /**
     * @return null|DeliveryTerms
     */
    public function lastDeliveryTerms(): ?DeliveryTerms
    {
        $deliveryTerms = $this->deliveryTerms ?? [];
        $deliveryTerms = InvoiceSuiteArrayUtils::last($deliveryTerms);

        if (false === $deliveryTerms) {
            return null;
        }

        return $deliveryTerms;
    }

    /**
     * @param  DeliveryTerms $deliveryTerms
     * @return static
     */
    public function addToDeliveryTerms(
        DeliveryTerms $deliveryTerms
    ): static {
        $this->deliveryTerms[] = $deliveryTerms;

        return $this;
    }

    /**
     * @return DeliveryTerms
     */
    public function addToDeliveryTermsWithCreate(): DeliveryTerms
    {
        $this->addToDeliveryTerms($deliveryTerms = new DeliveryTerms());

        return $deliveryTerms;
    }

    /**
     * @param  DeliveryTerms $deliveryTerms
     * @return static
     */
    public function addOnceToDeliveryTerms(
        DeliveryTerms $deliveryTerms
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->deliveryTerms)) {
            $this->deliveryTerms = [];
        }

        $this->deliveryTerms[0] = $deliveryTerms;

        return $this;
    }

    /**
     * @return DeliveryTerms
     */
    public function addOnceToDeliveryTermsWithCreate(): DeliveryTerms
    {
        if (!InvoiceSuiteArrayUtils::is($this->deliveryTerms)) {
            $this->deliveryTerms = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->deliveryTerms)) {
            $this->addOnceToDeliveryTerms(new DeliveryTerms());
        }

        return $this->deliveryTerms[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(DeliveryTerms): mixed $callback
     * @return static
     */
    public function forEachDeliveryTerms(
        callable $callback
    ): static {
        foreach ($this->deliveryTerms ?? [] as $deliveryTerm) {
            $callback($deliveryTerm);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(DeliveryTerms): mixed  $callback
     * @return array<array-key, DeliveryTerms>
     */
    public function filterDeliveryTerms(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->deliveryTerms ?? [], $callback);
    }

    /**
     * @return null|MinimumDeliveryUnit
     */
    public function getMinimumDeliveryUnit(): ?MinimumDeliveryUnit
    {
        return $this->minimumDeliveryUnit;
    }

    /**
     * @return MinimumDeliveryUnit
     */
    public function getMinimumDeliveryUnitWithCreate(): MinimumDeliveryUnit
    {
        $this->minimumDeliveryUnit ??= new MinimumDeliveryUnit();

        return $this->minimumDeliveryUnit;
    }

    /**
     * @param  null|MinimumDeliveryUnit $minimumDeliveryUnit
     * @return static
     */
    public function setMinimumDeliveryUnit(
        ?MinimumDeliveryUnit $minimumDeliveryUnit = null
    ): static {
        $this->minimumDeliveryUnit = $minimumDeliveryUnit;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMinimumDeliveryUnit(): static
    {
        $this->minimumDeliveryUnit = null;

        return $this;
    }

    /**
     * @return null|MaximumDeliveryUnit
     */
    public function getMaximumDeliveryUnit(): ?MaximumDeliveryUnit
    {
        return $this->maximumDeliveryUnit;
    }

    /**
     * @return MaximumDeliveryUnit
     */
    public function getMaximumDeliveryUnitWithCreate(): MaximumDeliveryUnit
    {
        $this->maximumDeliveryUnit ??= new MaximumDeliveryUnit();

        return $this->maximumDeliveryUnit;
    }

    /**
     * @param  null|MaximumDeliveryUnit $maximumDeliveryUnit
     * @return static
     */
    public function setMaximumDeliveryUnit(
        ?MaximumDeliveryUnit $maximumDeliveryUnit = null
    ): static {
        $this->maximumDeliveryUnit = $maximumDeliveryUnit;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMaximumDeliveryUnit(): static
    {
        $this->maximumDeliveryUnit = null;

        return $this;
    }

    /**
     * @return null|Shipment
     */
    public function getShipment(): ?Shipment
    {
        return $this->shipment;
    }

    /**
     * @return Shipment
     */
    public function getShipmentWithCreate(): Shipment
    {
        $this->shipment ??= new Shipment();

        return $this->shipment;
    }

    /**
     * @param  null|Shipment $shipment
     * @return static
     */
    public function setShipment(
        ?Shipment $shipment = null
    ): static {
        $this->shipment = $shipment;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetShipment(): static
    {
        $this->shipment = null;

        return $this;
    }
}
