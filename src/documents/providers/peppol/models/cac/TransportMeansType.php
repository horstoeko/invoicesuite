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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\DirectionCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\JourneyID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\RegistrationNationality;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\RegistrationNationalityID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TradeServiceCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TransportMeansTypeCode;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL transport means aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class TransportMeansType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|JourneyID
     */
    #[JMS\Accessor(getter: 'getJourneyID', setter: 'setJourneyID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('JourneyID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\JourneyID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $journeyID;

    /**
     * @var null|RegistrationNationalityID
     */
    #[JMS\Accessor(getter: 'getRegistrationNationalityID', setter: 'setRegistrationNationalityID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('RegistrationNationalityID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\RegistrationNationalityID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $registrationNationalityID;

    /**
     * @var null|array<RegistrationNationality>
     */
    #[JMS\Accessor(getter: 'getRegistrationNationality', setter: 'setRegistrationNationality')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('RegistrationNationality')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\RegistrationNationality>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'RegistrationNationality', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $registrationNationality;

    /**
     * @var null|DirectionCode
     */
    #[JMS\Accessor(getter: 'getDirectionCode', setter: 'setDirectionCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DirectionCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\DirectionCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $directionCode;

    /**
     * @var null|TransportMeansTypeCode
     */
    #[JMS\Accessor(getter: 'getTransportMeansTypeCode', setter: 'setTransportMeansTypeCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TransportMeansTypeCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TransportMeansTypeCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $transportMeansTypeCode;

    /**
     * @var null|TradeServiceCode
     */
    #[JMS\Accessor(getter: 'getTradeServiceCode', setter: 'setTradeServiceCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TradeServiceCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TradeServiceCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $tradeServiceCode;

    /**
     * @var null|Stowage
     */
    #[JMS\Accessor(getter: 'getStowage', setter: 'setStowage')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Stowage')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\Stowage')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $stowage;

    /**
     * @var null|AirTransport
     */
    #[JMS\Accessor(getter: 'getAirTransport', setter: 'setAirTransport')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AirTransport')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\AirTransport')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $airTransport;

    /**
     * @var null|RoadTransport
     */
    #[JMS\Accessor(getter: 'getRoadTransport', setter: 'setRoadTransport')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('RoadTransport')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\RoadTransport')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $roadTransport;

    /**
     * @var null|RailTransport
     */
    #[JMS\Accessor(getter: 'getRailTransport', setter: 'setRailTransport')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('RailTransport')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\RailTransport')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $railTransport;

    /**
     * @var null|MaritimeTransport
     */
    #[JMS\Accessor(getter: 'getMaritimeTransport', setter: 'setMaritimeTransport')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MaritimeTransport')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\MaritimeTransport')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $maritimeTransport;

    /**
     * @var null|OwnerParty
     */
    #[JMS\Accessor(getter: 'getOwnerParty', setter: 'setOwnerParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('OwnerParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\OwnerParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $ownerParty;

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
     * @return null|JourneyID
     */
    public function getJourneyID(): ?JourneyID
    {
        return $this->journeyID;
    }

    /**
     * @return JourneyID
     */
    public function getJourneyIDWithCreate(): JourneyID
    {
        $this->journeyID ??= new JourneyID();

        return $this->journeyID;
    }

    /**
     * @param  null|JourneyID $journeyID
     * @return static
     */
    public function setJourneyID(
        ?JourneyID $journeyID = null
    ): static {
        $this->journeyID = $journeyID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetJourneyID(): static
    {
        $this->journeyID = null;

        return $this;
    }

    /**
     * @return null|RegistrationNationalityID
     */
    public function getRegistrationNationalityID(): ?RegistrationNationalityID
    {
        return $this->registrationNationalityID;
    }

    /**
     * @return RegistrationNationalityID
     */
    public function getRegistrationNationalityIDWithCreate(): RegistrationNationalityID
    {
        $this->registrationNationalityID ??= new RegistrationNationalityID();

        return $this->registrationNationalityID;
    }

    /**
     * @param  null|RegistrationNationalityID $registrationNationalityID
     * @return static
     */
    public function setRegistrationNationalityID(
        ?RegistrationNationalityID $registrationNationalityID = null
    ): static {
        $this->registrationNationalityID = $registrationNationalityID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRegistrationNationalityID(): static
    {
        $this->registrationNationalityID = null;

        return $this;
    }

    /**
     * @return null|array<RegistrationNationality>
     */
    public function getRegistrationNationality(): ?array
    {
        return $this->registrationNationality;
    }

    /**
     * @param  null|array<RegistrationNationality> $registrationNationality
     * @return static
     */
    public function setRegistrationNationality(
        ?array $registrationNationality = null
    ): static {
        $this->registrationNationality = $registrationNationality;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRegistrationNationality(): static
    {
        $this->registrationNationality = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearRegistrationNationality(): static
    {
        $this->registrationNationality = [];

        return $this;
    }

    /**
     * @return null|RegistrationNationality
     */
    public function firstRegistrationNationality(): ?RegistrationNationality
    {
        $registrationNationality = $this->registrationNationality ?? [];
        $registrationNationality = InvoiceSuiteArrayUtils::first($registrationNationality);

        if (false === $registrationNationality) {
            return null;
        }

        return $registrationNationality;
    }

    /**
     * @return null|RegistrationNationality
     */
    public function lastRegistrationNationality(): ?RegistrationNationality
    {
        $registrationNationality = $this->registrationNationality ?? [];
        $registrationNationality = InvoiceSuiteArrayUtils::last($registrationNationality);

        if (false === $registrationNationality) {
            return null;
        }

        return $registrationNationality;
    }

    /**
     * @param  RegistrationNationality $registrationNationality
     * @return static
     */
    public function addToRegistrationNationality(
        RegistrationNationality $registrationNationality
    ): static {
        $this->registrationNationality[] = $registrationNationality;

        return $this;
    }

    /**
     * @return RegistrationNationality
     */
    public function addToRegistrationNationalityWithCreate(): RegistrationNationality
    {
        $this->addToRegistrationNationality($registrationNationality = new RegistrationNationality());

        return $registrationNationality;
    }

    /**
     * @param  RegistrationNationality $registrationNationality
     * @return static
     */
    public function addOnceToRegistrationNationality(
        RegistrationNationality $registrationNationality
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->registrationNationality)) {
            $this->registrationNationality = [];
        }

        $this->registrationNationality[0] = $registrationNationality;

        return $this;
    }

    /**
     * @return RegistrationNationality
     */
    public function addOnceToRegistrationNationalityWithCreate(): RegistrationNationality
    {
        if (!InvoiceSuiteArrayUtils::is($this->registrationNationality)) {
            $this->registrationNationality = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->registrationNationality)) {
            $this->addOnceToRegistrationNationality(new RegistrationNationality());
        }

        return $this->registrationNationality[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(RegistrationNationality): mixed $callback
     * @return static
     */
    public function forEachRegistrationNationality(
        callable $callback
    ): static {
        foreach ($this->registrationNationality ?? [] as $registrationNationality) {
            $callback($registrationNationality);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(RegistrationNationality): mixed  $callback
     * @return array<array-key, RegistrationNationality>
     */
    public function filterRegistrationNationalities(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->registrationNationality ?? [], $callback);
    }

    /**
     * @return null|DirectionCode
     */
    public function getDirectionCode(): ?DirectionCode
    {
        return $this->directionCode;
    }

    /**
     * @return DirectionCode
     */
    public function getDirectionCodeWithCreate(): DirectionCode
    {
        $this->directionCode ??= new DirectionCode();

        return $this->directionCode;
    }

    /**
     * @param  null|DirectionCode $directionCode
     * @return static
     */
    public function setDirectionCode(
        ?DirectionCode $directionCode = null
    ): static {
        $this->directionCode = $directionCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDirectionCode(): static
    {
        $this->directionCode = null;

        return $this;
    }

    /**
     * @return null|TransportMeansTypeCode
     */
    public function getTransportMeansTypeCode(): ?TransportMeansTypeCode
    {
        return $this->transportMeansTypeCode;
    }

    /**
     * @return TransportMeansTypeCode
     */
    public function getTransportMeansTypeCodeWithCreate(): TransportMeansTypeCode
    {
        $this->transportMeansTypeCode ??= new TransportMeansTypeCode();

        return $this->transportMeansTypeCode;
    }

    /**
     * @param  null|TransportMeansTypeCode $transportMeansTypeCode
     * @return static
     */
    public function setTransportMeansTypeCode(
        ?TransportMeansTypeCode $transportMeansTypeCode = null
    ): static {
        $this->transportMeansTypeCode = $transportMeansTypeCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTransportMeansTypeCode(): static
    {
        $this->transportMeansTypeCode = null;

        return $this;
    }

    /**
     * @return null|TradeServiceCode
     */
    public function getTradeServiceCode(): ?TradeServiceCode
    {
        return $this->tradeServiceCode;
    }

    /**
     * @return TradeServiceCode
     */
    public function getTradeServiceCodeWithCreate(): TradeServiceCode
    {
        $this->tradeServiceCode ??= new TradeServiceCode();

        return $this->tradeServiceCode;
    }

    /**
     * @param  null|TradeServiceCode $tradeServiceCode
     * @return static
     */
    public function setTradeServiceCode(
        ?TradeServiceCode $tradeServiceCode = null
    ): static {
        $this->tradeServiceCode = $tradeServiceCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTradeServiceCode(): static
    {
        $this->tradeServiceCode = null;

        return $this;
    }

    /**
     * @return null|Stowage
     */
    public function getStowage(): ?Stowage
    {
        return $this->stowage;
    }

    /**
     * @return Stowage
     */
    public function getStowageWithCreate(): Stowage
    {
        $this->stowage ??= new Stowage();

        return $this->stowage;
    }

    /**
     * @param  null|Stowage $stowage
     * @return static
     */
    public function setStowage(
        ?Stowage $stowage = null
    ): static {
        $this->stowage = $stowage;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetStowage(): static
    {
        $this->stowage = null;

        return $this;
    }

    /**
     * @return null|AirTransport
     */
    public function getAirTransport(): ?AirTransport
    {
        return $this->airTransport;
    }

    /**
     * @return AirTransport
     */
    public function getAirTransportWithCreate(): AirTransport
    {
        $this->airTransport ??= new AirTransport();

        return $this->airTransport;
    }

    /**
     * @param  null|AirTransport $airTransport
     * @return static
     */
    public function setAirTransport(
        ?AirTransport $airTransport = null
    ): static {
        $this->airTransport = $airTransport;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAirTransport(): static
    {
        $this->airTransport = null;

        return $this;
    }

    /**
     * @return null|RoadTransport
     */
    public function getRoadTransport(): ?RoadTransport
    {
        return $this->roadTransport;
    }

    /**
     * @return RoadTransport
     */
    public function getRoadTransportWithCreate(): RoadTransport
    {
        $this->roadTransport ??= new RoadTransport();

        return $this->roadTransport;
    }

    /**
     * @param  null|RoadTransport $roadTransport
     * @return static
     */
    public function setRoadTransport(
        ?RoadTransport $roadTransport = null
    ): static {
        $this->roadTransport = $roadTransport;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRoadTransport(): static
    {
        $this->roadTransport = null;

        return $this;
    }

    /**
     * @return null|RailTransport
     */
    public function getRailTransport(): ?RailTransport
    {
        return $this->railTransport;
    }

    /**
     * @return RailTransport
     */
    public function getRailTransportWithCreate(): RailTransport
    {
        $this->railTransport ??= new RailTransport();

        return $this->railTransport;
    }

    /**
     * @param  null|RailTransport $railTransport
     * @return static
     */
    public function setRailTransport(
        ?RailTransport $railTransport = null
    ): static {
        $this->railTransport = $railTransport;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRailTransport(): static
    {
        $this->railTransport = null;

        return $this;
    }

    /**
     * @return null|MaritimeTransport
     */
    public function getMaritimeTransport(): ?MaritimeTransport
    {
        return $this->maritimeTransport;
    }

    /**
     * @return MaritimeTransport
     */
    public function getMaritimeTransportWithCreate(): MaritimeTransport
    {
        $this->maritimeTransport ??= new MaritimeTransport();

        return $this->maritimeTransport;
    }

    /**
     * @param  null|MaritimeTransport $maritimeTransport
     * @return static
     */
    public function setMaritimeTransport(
        ?MaritimeTransport $maritimeTransport = null
    ): static {
        $this->maritimeTransport = $maritimeTransport;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMaritimeTransport(): static
    {
        $this->maritimeTransport = null;

        return $this;
    }

    /**
     * @return null|OwnerParty
     */
    public function getOwnerParty(): ?OwnerParty
    {
        return $this->ownerParty;
    }

    /**
     * @return OwnerParty
     */
    public function getOwnerPartyWithCreate(): OwnerParty
    {
        $this->ownerParty ??= new OwnerParty();

        return $this->ownerParty;
    }

    /**
     * @param  null|OwnerParty $ownerParty
     * @return static
     */
    public function setOwnerParty(
        ?OwnerParty $ownerParty = null
    ): static {
        $this->ownerParty = $ownerParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetOwnerParty(): static
    {
        $this->ownerParty = null;

        return $this;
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
}
