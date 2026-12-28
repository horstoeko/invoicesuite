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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AirFlowPercent;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Characteristics;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\DamageRemarks;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Description;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\DispositionCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\FullnessIndicationCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\GrossVolumeMeasure;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\GrossWeightMeasure;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\HumidityPercent;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Information;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\OwnerTypeCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ProviderTypeCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ReferencedConsignmentID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\SizeTypeCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\SpecialTransportRequirements;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TareWeightMeasure;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TraceID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TrackingDeviceCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TransportEquipmentTypeCode;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL transport equipment aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class TransportEquipmentType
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
     * @var null|array<ReferencedConsignmentID>
     */
    #[JMS\Accessor(getter: 'getReferencedConsignmentID', setter: 'setReferencedConsignmentID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ReferencedConsignmentID')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ReferencedConsignmentID>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'ReferencedConsignmentID', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $referencedConsignmentID;

    /**
     * @var null|TransportEquipmentTypeCode
     */
    #[JMS\Accessor(getter: 'getTransportEquipmentTypeCode', setter: 'setTransportEquipmentTypeCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TransportEquipmentTypeCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TransportEquipmentTypeCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $transportEquipmentTypeCode;

    /**
     * @var null|ProviderTypeCode
     */
    #[JMS\Accessor(getter: 'getProviderTypeCode', setter: 'setProviderTypeCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ProviderTypeCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ProviderTypeCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $providerTypeCode;

    /**
     * @var null|OwnerTypeCode
     */
    #[JMS\Accessor(getter: 'getOwnerTypeCode', setter: 'setOwnerTypeCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('OwnerTypeCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\OwnerTypeCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $ownerTypeCode;

    /**
     * @var null|SizeTypeCode
     */
    #[JMS\Accessor(getter: 'getSizeTypeCode', setter: 'setSizeTypeCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SizeTypeCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\SizeTypeCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $sizeTypeCode;

    /**
     * @var null|DispositionCode
     */
    #[JMS\Accessor(getter: 'getDispositionCode', setter: 'setDispositionCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DispositionCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\DispositionCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $dispositionCode;

    /**
     * @var null|FullnessIndicationCode
     */
    #[JMS\Accessor(getter: 'getFullnessIndicationCode', setter: 'setFullnessIndicationCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('FullnessIndicationCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\FullnessIndicationCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $fullnessIndicationCode;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getRefrigerationOnIndicator', setter: 'setRefrigerationOnIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('RefrigerationOnIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $refrigerationOnIndicator;

    /**
     * @var null|array<Information>
     */
    #[JMS\Accessor(getter: 'getInformation', setter: 'setInformation')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Information')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Information>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'Information', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $information;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getReturnabilityIndicator', setter: 'setReturnabilityIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ReturnabilityIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $returnabilityIndicator;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getLegalStatusIndicator', setter: 'setLegalStatusIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('LegalStatusIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $legalStatusIndicator;

    /**
     * @var null|AirFlowPercent
     */
    #[JMS\Accessor(getter: 'getAirFlowPercent', setter: 'setAirFlowPercent')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AirFlowPercent')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AirFlowPercent')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $airFlowPercent;

    /**
     * @var null|HumidityPercent
     */
    #[JMS\Accessor(getter: 'getHumidityPercent', setter: 'setHumidityPercent')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('HumidityPercent')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\HumidityPercent')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $humidityPercent;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getAnimalFoodApprovedIndicator', setter: 'setAnimalFoodApprovedIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AnimalFoodApprovedIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $animalFoodApprovedIndicator;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getHumanFoodApprovedIndicator', setter: 'setHumanFoodApprovedIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('HumanFoodApprovedIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $humanFoodApprovedIndicator;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getDangerousGoodsApprovedIndicator', setter: 'setDangerousGoodsApprovedIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DangerousGoodsApprovedIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $dangerousGoodsApprovedIndicator;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getRefrigeratedIndicator', setter: 'setRefrigeratedIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('RefrigeratedIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $refrigeratedIndicator;

    /**
     * @var null|Characteristics
     */
    #[JMS\Accessor(getter: 'getCharacteristics', setter: 'setCharacteristics')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Characteristics')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Characteristics')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $characteristics;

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
     * @var null|array<SpecialTransportRequirements>
     */
    #[JMS\Accessor(getter: 'getSpecialTransportRequirements', setter: 'setSpecialTransportRequirements')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SpecialTransportRequirements')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\SpecialTransportRequirements>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'SpecialTransportRequirements', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $specialTransportRequirements;

    /**
     * @var null|GrossWeightMeasure
     */
    #[JMS\Accessor(getter: 'getGrossWeightMeasure', setter: 'setGrossWeightMeasure')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('GrossWeightMeasure')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\GrossWeightMeasure')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $grossWeightMeasure;

    /**
     * @var null|GrossVolumeMeasure
     */
    #[JMS\Accessor(getter: 'getGrossVolumeMeasure', setter: 'setGrossVolumeMeasure')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('GrossVolumeMeasure')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\GrossVolumeMeasure')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $grossVolumeMeasure;

    /**
     * @var null|TareWeightMeasure
     */
    #[JMS\Accessor(getter: 'getTareWeightMeasure', setter: 'setTareWeightMeasure')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TareWeightMeasure')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TareWeightMeasure')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $tareWeightMeasure;

    /**
     * @var null|TrackingDeviceCode
     */
    #[JMS\Accessor(getter: 'getTrackingDeviceCode', setter: 'setTrackingDeviceCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TrackingDeviceCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TrackingDeviceCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $trackingDeviceCode;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getPowerIndicator', setter: 'setPowerIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PowerIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $powerIndicator;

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
     * @var null|array<TransportEquipmentSeal>
     */
    #[JMS\Accessor(getter: 'getTransportEquipmentSeal', setter: 'setTransportEquipmentSeal')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TransportEquipmentSeal')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\TransportEquipmentSeal>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'TransportEquipmentSeal', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $transportEquipmentSeal;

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
     * @var null|ProviderParty
     */
    #[JMS\Accessor(getter: 'getProviderParty', setter: 'setProviderParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ProviderParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\ProviderParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $providerParty;

    /**
     * @var null|LoadingProofParty
     */
    #[JMS\Accessor(getter: 'getLoadingProofParty', setter: 'setLoadingProofParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('LoadingProofParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\LoadingProofParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $loadingProofParty;

    /**
     * @var null|SupplierParty
     */
    #[JMS\Accessor(getter: 'getSupplierParty', setter: 'setSupplierParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SupplierParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\SupplierParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $supplierParty;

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
     * @var null|OperatingParty
     */
    #[JMS\Accessor(getter: 'getOperatingParty', setter: 'setOperatingParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('OperatingParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\OperatingParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $operatingParty;

    /**
     * @var null|LoadingLocation
     */
    #[JMS\Accessor(getter: 'getLoadingLocation', setter: 'setLoadingLocation')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('LoadingLocation')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\LoadingLocation')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $loadingLocation;

    /**
     * @var null|UnloadingLocation
     */
    #[JMS\Accessor(getter: 'getUnloadingLocation', setter: 'setUnloadingLocation')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('UnloadingLocation')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\UnloadingLocation')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $unloadingLocation;

    /**
     * @var null|StorageLocation
     */
    #[JMS\Accessor(getter: 'getStorageLocation', setter: 'setStorageLocation')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('StorageLocation')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\StorageLocation')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $storageLocation;

    /**
     * @var null|array<PositioningTransportEvent>
     */
    #[JMS\Accessor(getter: 'getPositioningTransportEvent', setter: 'setPositioningTransportEvent')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PositioningTransportEvent')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\PositioningTransportEvent>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'PositioningTransportEvent', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $positioningTransportEvent;

    /**
     * @var null|array<QuarantineTransportEvent>
     */
    #[JMS\Accessor(getter: 'getQuarantineTransportEvent', setter: 'setQuarantineTransportEvent')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('QuarantineTransportEvent')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\QuarantineTransportEvent>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'QuarantineTransportEvent', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $quarantineTransportEvent;

    /**
     * @var null|array<DeliveryTransportEvent>
     */
    #[JMS\Accessor(getter: 'getDeliveryTransportEvent', setter: 'setDeliveryTransportEvent')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DeliveryTransportEvent')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\DeliveryTransportEvent>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'DeliveryTransportEvent', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $deliveryTransportEvent;

    /**
     * @var null|array<PickupTransportEvent>
     */
    #[JMS\Accessor(getter: 'getPickupTransportEvent', setter: 'setPickupTransportEvent')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PickupTransportEvent')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\PickupTransportEvent>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'PickupTransportEvent', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $pickupTransportEvent;

    /**
     * @var null|array<HandlingTransportEvent>
     */
    #[JMS\Accessor(getter: 'getHandlingTransportEvent', setter: 'setHandlingTransportEvent')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('HandlingTransportEvent')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\HandlingTransportEvent>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'HandlingTransportEvent', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $handlingTransportEvent;

    /**
     * @var null|array<LoadingTransportEvent>
     */
    #[JMS\Accessor(getter: 'getLoadingTransportEvent', setter: 'setLoadingTransportEvent')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('LoadingTransportEvent')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\LoadingTransportEvent>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'LoadingTransportEvent', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $loadingTransportEvent;

    /**
     * @var null|array<TransportEvent>
     */
    #[JMS\Accessor(getter: 'getTransportEvent', setter: 'setTransportEvent')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TransportEvent')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\TransportEvent>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'TransportEvent', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $transportEvent;

    /**
     * @var null|ApplicableTransportMeans
     */
    #[JMS\Accessor(getter: 'getApplicableTransportMeans', setter: 'setApplicableTransportMeans')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ApplicableTransportMeans')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\ApplicableTransportMeans')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $applicableTransportMeans;

    /**
     * @var null|array<HaulageTradingTerms>
     */
    #[JMS\Accessor(getter: 'getHaulageTradingTerms', setter: 'setHaulageTradingTerms')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('HaulageTradingTerms')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\HaulageTradingTerms>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'HaulageTradingTerms', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $haulageTradingTerms;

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
     * @var null|array<PackagedTransportHandlingUnit>
     */
    #[JMS\Accessor(getter: 'getPackagedTransportHandlingUnit', setter: 'setPackagedTransportHandlingUnit')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PackagedTransportHandlingUnit')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\PackagedTransportHandlingUnit>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'PackagedTransportHandlingUnit', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $packagedTransportHandlingUnit;

    /**
     * @var null|array<ServiceAllowanceCharge>
     */
    #[JMS\Accessor(getter: 'getServiceAllowanceCharge', setter: 'setServiceAllowanceCharge')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ServiceAllowanceCharge')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ServiceAllowanceCharge>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ServiceAllowanceCharge', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $serviceAllowanceCharge;

    /**
     * @var null|array<FreightAllowanceCharge>
     */
    #[JMS\Accessor(getter: 'getFreightAllowanceCharge', setter: 'setFreightAllowanceCharge')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('FreightAllowanceCharge')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\FreightAllowanceCharge>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'FreightAllowanceCharge', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $freightAllowanceCharge;

    /**
     * @var null|array<AttachedTransportEquipment>
     */
    #[JMS\Accessor(getter: 'getAttachedTransportEquipment', setter: 'setAttachedTransportEquipment')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AttachedTransportEquipment')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\AttachedTransportEquipment>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'AttachedTransportEquipment', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $attachedTransportEquipment;

    /**
     * @var null|Delivery
     */
    #[JMS\Accessor(getter: 'getDelivery', setter: 'setDelivery')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Delivery')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\Delivery')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $delivery;

    /**
     * @var null|Pickup
     */
    #[JMS\Accessor(getter: 'getPickup', setter: 'setPickup')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Pickup')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\Pickup')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $pickup;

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
     * @var null|array<ContainedInTransportEquipment>
     */
    #[JMS\Accessor(getter: 'getContainedInTransportEquipment', setter: 'setContainedInTransportEquipment')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ContainedInTransportEquipment')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ContainedInTransportEquipment>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ContainedInTransportEquipment', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $containedInTransportEquipment;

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
     * @return null|array<ReferencedConsignmentID>
     */
    public function getReferencedConsignmentID(): ?array
    {
        return $this->referencedConsignmentID;
    }

    /**
     * @param  null|array<ReferencedConsignmentID> $referencedConsignmentID
     * @return static
     */
    public function setReferencedConsignmentID(
        ?array $referencedConsignmentID = null
    ): static {
        $this->referencedConsignmentID = $referencedConsignmentID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetReferencedConsignmentID(): static
    {
        $this->referencedConsignmentID = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearReferencedConsignmentID(): static
    {
        $this->referencedConsignmentID = [];

        return $this;
    }

    /**
     * @return null|ReferencedConsignmentID
     */
    public function firstReferencedConsignmentID(): ?ReferencedConsignmentID
    {
        $referencedConsignmentID = $this->referencedConsignmentID ?? [];
        $referencedConsignmentID = InvoiceSuiteArrayUtils::first($referencedConsignmentID);

        if (false === $referencedConsignmentID) {
            return null;
        }

        return $referencedConsignmentID;
    }

    /**
     * @return null|ReferencedConsignmentID
     */
    public function lastReferencedConsignmentID(): ?ReferencedConsignmentID
    {
        $referencedConsignmentID = $this->referencedConsignmentID ?? [];
        $referencedConsignmentID = InvoiceSuiteArrayUtils::last($referencedConsignmentID);

        if (false === $referencedConsignmentID) {
            return null;
        }

        return $referencedConsignmentID;
    }

    /**
     * @param  ReferencedConsignmentID $referencedConsignmentID
     * @return static
     */
    public function addToReferencedConsignmentID(
        ReferencedConsignmentID $referencedConsignmentID
    ): static {
        $this->referencedConsignmentID[] = $referencedConsignmentID;

        return $this;
    }

    /**
     * @return ReferencedConsignmentID
     */
    public function addToReferencedConsignmentIDWithCreate(): ReferencedConsignmentID
    {
        $this->addToReferencedConsignmentID($referencedConsignmentID = new ReferencedConsignmentID());

        return $referencedConsignmentID;
    }

    /**
     * @param  ReferencedConsignmentID $referencedConsignmentID
     * @return static
     */
    public function addOnceToReferencedConsignmentID(
        ReferencedConsignmentID $referencedConsignmentID
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->referencedConsignmentID)) {
            $this->referencedConsignmentID = [];
        }

        $this->referencedConsignmentID[0] = $referencedConsignmentID;

        return $this;
    }

    /**
     * @return ReferencedConsignmentID
     */
    public function addOnceToReferencedConsignmentIDWithCreate(): ReferencedConsignmentID
    {
        if (!InvoiceSuiteArrayUtils::is($this->referencedConsignmentID)) {
            $this->referencedConsignmentID = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->referencedConsignmentID)) {
            $this->addOnceToReferencedConsignmentID(new ReferencedConsignmentID());
        }

        return $this->referencedConsignmentID[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ReferencedConsignmentID): mixed $callback
     * @return static
     */
    public function forEachReferencedConsignmentID(
        callable $callback
    ): static {
        foreach ($this->referencedConsignmentID ?? [] as $referencedConsignmentID) {
            $callback($referencedConsignmentID);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ReferencedConsignmentID): mixed  $callback
     * @return array<array-key, ReferencedConsignmentID>
     */
    public function filterReferencedConsignmentIDs(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->referencedConsignmentID ?? [], $callback);
    }

    /**
     * @return null|TransportEquipmentTypeCode
     */
    public function getTransportEquipmentTypeCode(): ?TransportEquipmentTypeCode
    {
        return $this->transportEquipmentTypeCode;
    }

    /**
     * @return TransportEquipmentTypeCode
     */
    public function getTransportEquipmentTypeCodeWithCreate(): TransportEquipmentTypeCode
    {
        $this->transportEquipmentTypeCode ??= new TransportEquipmentTypeCode();

        return $this->transportEquipmentTypeCode;
    }

    /**
     * @param  null|TransportEquipmentTypeCode $transportEquipmentTypeCode
     * @return static
     */
    public function setTransportEquipmentTypeCode(
        ?TransportEquipmentTypeCode $transportEquipmentTypeCode = null,
    ): static {
        $this->transportEquipmentTypeCode = $transportEquipmentTypeCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTransportEquipmentTypeCode(): static
    {
        $this->transportEquipmentTypeCode = null;

        return $this;
    }

    /**
     * @return null|ProviderTypeCode
     */
    public function getProviderTypeCode(): ?ProviderTypeCode
    {
        return $this->providerTypeCode;
    }

    /**
     * @return ProviderTypeCode
     */
    public function getProviderTypeCodeWithCreate(): ProviderTypeCode
    {
        $this->providerTypeCode ??= new ProviderTypeCode();

        return $this->providerTypeCode;
    }

    /**
     * @param  null|ProviderTypeCode $providerTypeCode
     * @return static
     */
    public function setProviderTypeCode(
        ?ProviderTypeCode $providerTypeCode = null
    ): static {
        $this->providerTypeCode = $providerTypeCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetProviderTypeCode(): static
    {
        $this->providerTypeCode = null;

        return $this;
    }

    /**
     * @return null|OwnerTypeCode
     */
    public function getOwnerTypeCode(): ?OwnerTypeCode
    {
        return $this->ownerTypeCode;
    }

    /**
     * @return OwnerTypeCode
     */
    public function getOwnerTypeCodeWithCreate(): OwnerTypeCode
    {
        $this->ownerTypeCode ??= new OwnerTypeCode();

        return $this->ownerTypeCode;
    }

    /**
     * @param  null|OwnerTypeCode $ownerTypeCode
     * @return static
     */
    public function setOwnerTypeCode(
        ?OwnerTypeCode $ownerTypeCode = null
    ): static {
        $this->ownerTypeCode = $ownerTypeCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetOwnerTypeCode(): static
    {
        $this->ownerTypeCode = null;

        return $this;
    }

    /**
     * @return null|SizeTypeCode
     */
    public function getSizeTypeCode(): ?SizeTypeCode
    {
        return $this->sizeTypeCode;
    }

    /**
     * @return SizeTypeCode
     */
    public function getSizeTypeCodeWithCreate(): SizeTypeCode
    {
        $this->sizeTypeCode ??= new SizeTypeCode();

        return $this->sizeTypeCode;
    }

    /**
     * @param  null|SizeTypeCode $sizeTypeCode
     * @return static
     */
    public function setSizeTypeCode(
        ?SizeTypeCode $sizeTypeCode = null
    ): static {
        $this->sizeTypeCode = $sizeTypeCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSizeTypeCode(): static
    {
        $this->sizeTypeCode = null;

        return $this;
    }

    /**
     * @return null|DispositionCode
     */
    public function getDispositionCode(): ?DispositionCode
    {
        return $this->dispositionCode;
    }

    /**
     * @return DispositionCode
     */
    public function getDispositionCodeWithCreate(): DispositionCode
    {
        $this->dispositionCode ??= new DispositionCode();

        return $this->dispositionCode;
    }

    /**
     * @param  null|DispositionCode $dispositionCode
     * @return static
     */
    public function setDispositionCode(
        ?DispositionCode $dispositionCode = null
    ): static {
        $this->dispositionCode = $dispositionCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDispositionCode(): static
    {
        $this->dispositionCode = null;

        return $this;
    }

    /**
     * @return null|FullnessIndicationCode
     */
    public function getFullnessIndicationCode(): ?FullnessIndicationCode
    {
        return $this->fullnessIndicationCode;
    }

    /**
     * @return FullnessIndicationCode
     */
    public function getFullnessIndicationCodeWithCreate(): FullnessIndicationCode
    {
        $this->fullnessIndicationCode ??= new FullnessIndicationCode();

        return $this->fullnessIndicationCode;
    }

    /**
     * @param  null|FullnessIndicationCode $fullnessIndicationCode
     * @return static
     */
    public function setFullnessIndicationCode(
        ?FullnessIndicationCode $fullnessIndicationCode = null
    ): static {
        $this->fullnessIndicationCode = $fullnessIndicationCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetFullnessIndicationCode(): static
    {
        $this->fullnessIndicationCode = null;

        return $this;
    }

    /**
     * @return null|bool
     */
    public function getRefrigerationOnIndicator(): ?bool
    {
        return $this->refrigerationOnIndicator;
    }

    /**
     * @param  null|bool $refrigerationOnIndicator
     * @return static
     */
    public function setRefrigerationOnIndicator(
        ?bool $refrigerationOnIndicator = null
    ): static {
        $this->refrigerationOnIndicator = $refrigerationOnIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRefrigerationOnIndicator(): static
    {
        $this->refrigerationOnIndicator = null;

        return $this;
    }

    /**
     * @return null|array<Information>
     */
    public function getInformation(): ?array
    {
        return $this->information;
    }

    /**
     * @param  null|array<Information> $information
     * @return static
     */
    public function setInformation(
        ?array $information = null
    ): static {
        $this->information = $information;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetInformation(): static
    {
        $this->information = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearInformation(): static
    {
        $this->information = [];

        return $this;
    }

    /**
     * @return null|Information
     */
    public function firstInformation(): ?Information
    {
        $information = $this->information ?? [];
        $information = InvoiceSuiteArrayUtils::first($information);

        if (false === $information) {
            return null;
        }

        return $information;
    }

    /**
     * @return null|Information
     */
    public function lastInformation(): ?Information
    {
        $information = $this->information ?? [];
        $information = InvoiceSuiteArrayUtils::last($information);

        if (false === $information) {
            return null;
        }

        return $information;
    }

    /**
     * @param  Information $information
     * @return static
     */
    public function addToInformation(
        Information $information
    ): static {
        $this->information[] = $information;

        return $this;
    }

    /**
     * @return Information
     */
    public function addToInformationWithCreate(): Information
    {
        $this->addToInformation($information = new Information());

        return $information;
    }

    /**
     * @param  Information $information
     * @return static
     */
    public function addOnceToInformation(
        Information $information
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->information)) {
            $this->information = [];
        }

        $this->information[0] = $information;

        return $this;
    }

    /**
     * @return Information
     */
    public function addOnceToInformationWithCreate(): Information
    {
        if (!InvoiceSuiteArrayUtils::is($this->information)) {
            $this->information = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->information)) {
            $this->addOnceToInformation(new Information());
        }

        return $this->information[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Information): mixed $callback
     * @return static
     */
    public function forEachInformation(
        callable $callback
    ): static {
        foreach ($this->information ?? [] as $information) {
            $callback($information);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Information): mixed  $callback
     * @return array<array-key, Information>
     */
    public function filterInformation(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->information ?? [], $callback);
    }

    /**
     * @return null|bool
     */
    public function getReturnabilityIndicator(): ?bool
    {
        return $this->returnabilityIndicator;
    }

    /**
     * @param  null|bool $returnabilityIndicator
     * @return static
     */
    public function setReturnabilityIndicator(
        ?bool $returnabilityIndicator = null
    ): static {
        $this->returnabilityIndicator = $returnabilityIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetReturnabilityIndicator(): static
    {
        $this->returnabilityIndicator = null;

        return $this;
    }

    /**
     * @return null|bool
     */
    public function getLegalStatusIndicator(): ?bool
    {
        return $this->legalStatusIndicator;
    }

    /**
     * @param  null|bool $legalStatusIndicator
     * @return static
     */
    public function setLegalStatusIndicator(
        ?bool $legalStatusIndicator = null
    ): static {
        $this->legalStatusIndicator = $legalStatusIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLegalStatusIndicator(): static
    {
        $this->legalStatusIndicator = null;

        return $this;
    }

    /**
     * @return null|AirFlowPercent
     */
    public function getAirFlowPercent(): ?AirFlowPercent
    {
        return $this->airFlowPercent;
    }

    /**
     * @return AirFlowPercent
     */
    public function getAirFlowPercentWithCreate(): AirFlowPercent
    {
        $this->airFlowPercent ??= new AirFlowPercent();

        return $this->airFlowPercent;
    }

    /**
     * @param  null|AirFlowPercent $airFlowPercent
     * @return static
     */
    public function setAirFlowPercent(
        ?AirFlowPercent $airFlowPercent = null
    ): static {
        $this->airFlowPercent = $airFlowPercent;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAirFlowPercent(): static
    {
        $this->airFlowPercent = null;

        return $this;
    }

    /**
     * @return null|HumidityPercent
     */
    public function getHumidityPercent(): ?HumidityPercent
    {
        return $this->humidityPercent;
    }

    /**
     * @return HumidityPercent
     */
    public function getHumidityPercentWithCreate(): HumidityPercent
    {
        $this->humidityPercent ??= new HumidityPercent();

        return $this->humidityPercent;
    }

    /**
     * @param  null|HumidityPercent $humidityPercent
     * @return static
     */
    public function setHumidityPercent(
        ?HumidityPercent $humidityPercent = null
    ): static {
        $this->humidityPercent = $humidityPercent;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetHumidityPercent(): static
    {
        $this->humidityPercent = null;

        return $this;
    }

    /**
     * @return null|bool
     */
    public function getAnimalFoodApprovedIndicator(): ?bool
    {
        return $this->animalFoodApprovedIndicator;
    }

    /**
     * @param  null|bool $animalFoodApprovedIndicator
     * @return static
     */
    public function setAnimalFoodApprovedIndicator(
        ?bool $animalFoodApprovedIndicator = null
    ): static {
        $this->animalFoodApprovedIndicator = $animalFoodApprovedIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAnimalFoodApprovedIndicator(): static
    {
        $this->animalFoodApprovedIndicator = null;

        return $this;
    }

    /**
     * @return null|bool
     */
    public function getHumanFoodApprovedIndicator(): ?bool
    {
        return $this->humanFoodApprovedIndicator;
    }

    /**
     * @param  null|bool $humanFoodApprovedIndicator
     * @return static
     */
    public function setHumanFoodApprovedIndicator(
        ?bool $humanFoodApprovedIndicator = null
    ): static {
        $this->humanFoodApprovedIndicator = $humanFoodApprovedIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetHumanFoodApprovedIndicator(): static
    {
        $this->humanFoodApprovedIndicator = null;

        return $this;
    }

    /**
     * @return null|bool
     */
    public function getDangerousGoodsApprovedIndicator(): ?bool
    {
        return $this->dangerousGoodsApprovedIndicator;
    }

    /**
     * @param  null|bool $dangerousGoodsApprovedIndicator
     * @return static
     */
    public function setDangerousGoodsApprovedIndicator(
        ?bool $dangerousGoodsApprovedIndicator = null
    ): static {
        $this->dangerousGoodsApprovedIndicator = $dangerousGoodsApprovedIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDangerousGoodsApprovedIndicator(): static
    {
        $this->dangerousGoodsApprovedIndicator = null;

        return $this;
    }

    /**
     * @return null|bool
     */
    public function getRefrigeratedIndicator(): ?bool
    {
        return $this->refrigeratedIndicator;
    }

    /**
     * @param  null|bool $refrigeratedIndicator
     * @return static
     */
    public function setRefrigeratedIndicator(
        ?bool $refrigeratedIndicator = null
    ): static {
        $this->refrigeratedIndicator = $refrigeratedIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRefrigeratedIndicator(): static
    {
        $this->refrigeratedIndicator = null;

        return $this;
    }

    /**
     * @return null|Characteristics
     */
    public function getCharacteristics(): ?Characteristics
    {
        return $this->characteristics;
    }

    /**
     * @return Characteristics
     */
    public function getCharacteristicsWithCreate(): Characteristics
    {
        $this->characteristics ??= new Characteristics();

        return $this->characteristics;
    }

    /**
     * @param  null|Characteristics $characteristics
     * @return static
     */
    public function setCharacteristics(
        ?Characteristics $characteristics = null
    ): static {
        $this->characteristics = $characteristics;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCharacteristics(): static
    {
        $this->characteristics = null;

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
     * @return null|array<SpecialTransportRequirements>
     */
    public function getSpecialTransportRequirements(): ?array
    {
        return $this->specialTransportRequirements;
    }

    /**
     * @param  null|array<SpecialTransportRequirements> $specialTransportRequirements
     * @return static
     */
    public function setSpecialTransportRequirements(
        ?array $specialTransportRequirements = null
    ): static {
        $this->specialTransportRequirements = $specialTransportRequirements;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSpecialTransportRequirements(): static
    {
        $this->specialTransportRequirements = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearSpecialTransportRequirements(): static
    {
        $this->specialTransportRequirements = [];

        return $this;
    }

    /**
     * @return null|SpecialTransportRequirements
     */
    public function firstSpecialTransportRequirements(): ?SpecialTransportRequirements
    {
        $specialTransportRequirements = $this->specialTransportRequirements ?? [];
        $specialTransportRequirements = InvoiceSuiteArrayUtils::first($specialTransportRequirements);

        if (false === $specialTransportRequirements) {
            return null;
        }

        return $specialTransportRequirements;
    }

    /**
     * @return null|SpecialTransportRequirements
     */
    public function lastSpecialTransportRequirements(): ?SpecialTransportRequirements
    {
        $specialTransportRequirements = $this->specialTransportRequirements ?? [];
        $specialTransportRequirements = InvoiceSuiteArrayUtils::last($specialTransportRequirements);

        if (false === $specialTransportRequirements) {
            return null;
        }

        return $specialTransportRequirements;
    }

    /**
     * @param  SpecialTransportRequirements $specialTransportRequirements
     * @return static
     */
    public function addToSpecialTransportRequirements(
        SpecialTransportRequirements $specialTransportRequirements,
    ): static {
        $this->specialTransportRequirements[] = $specialTransportRequirements;

        return $this;
    }

    /**
     * @return SpecialTransportRequirements
     */
    public function addToSpecialTransportRequirementsWithCreate(): SpecialTransportRequirements
    {
        $this->addToSpecialTransportRequirements($specialTransportRequirements = new SpecialTransportRequirements());

        return $specialTransportRequirements;
    }

    /**
     * @param  SpecialTransportRequirements $specialTransportRequirements
     * @return static
     */
    public function addOnceToSpecialTransportRequirements(
        SpecialTransportRequirements $specialTransportRequirements,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->specialTransportRequirements)) {
            $this->specialTransportRequirements = [];
        }

        $this->specialTransportRequirements[0] = $specialTransportRequirements;

        return $this;
    }

    /**
     * @return SpecialTransportRequirements
     */
    public function addOnceToSpecialTransportRequirementsWithCreate(): SpecialTransportRequirements
    {
        if (!InvoiceSuiteArrayUtils::is($this->specialTransportRequirements)) {
            $this->specialTransportRequirements = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->specialTransportRequirements)) {
            $this->addOnceToSpecialTransportRequirements(new SpecialTransportRequirements());
        }

        return $this->specialTransportRequirements[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(SpecialTransportRequirements): mixed $callback
     * @return static
     */
    public function forEachSpecialTransportRequirements(
        callable $callback
    ): static {
        foreach ($this->specialTransportRequirements ?? [] as $specialTransportRequirement) {
            $callback($specialTransportRequirement);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(SpecialTransportRequirements): mixed  $callback
     * @return array<array-key, SpecialTransportRequirements>
     */
    public function filterSpecialTransportRequirements(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->specialTransportRequirements ?? [], $callback);
    }

    /**
     * @return null|GrossWeightMeasure
     */
    public function getGrossWeightMeasure(): ?GrossWeightMeasure
    {
        return $this->grossWeightMeasure;
    }

    /**
     * @return GrossWeightMeasure
     */
    public function getGrossWeightMeasureWithCreate(): GrossWeightMeasure
    {
        $this->grossWeightMeasure ??= new GrossWeightMeasure();

        return $this->grossWeightMeasure;
    }

    /**
     * @param  null|GrossWeightMeasure $grossWeightMeasure
     * @return static
     */
    public function setGrossWeightMeasure(
        ?GrossWeightMeasure $grossWeightMeasure = null
    ): static {
        $this->grossWeightMeasure = $grossWeightMeasure;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetGrossWeightMeasure(): static
    {
        $this->grossWeightMeasure = null;

        return $this;
    }

    /**
     * @return null|GrossVolumeMeasure
     */
    public function getGrossVolumeMeasure(): ?GrossVolumeMeasure
    {
        return $this->grossVolumeMeasure;
    }

    /**
     * @return GrossVolumeMeasure
     */
    public function getGrossVolumeMeasureWithCreate(): GrossVolumeMeasure
    {
        $this->grossVolumeMeasure ??= new GrossVolumeMeasure();

        return $this->grossVolumeMeasure;
    }

    /**
     * @param  null|GrossVolumeMeasure $grossVolumeMeasure
     * @return static
     */
    public function setGrossVolumeMeasure(
        ?GrossVolumeMeasure $grossVolumeMeasure = null
    ): static {
        $this->grossVolumeMeasure = $grossVolumeMeasure;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetGrossVolumeMeasure(): static
    {
        $this->grossVolumeMeasure = null;

        return $this;
    }

    /**
     * @return null|TareWeightMeasure
     */
    public function getTareWeightMeasure(): ?TareWeightMeasure
    {
        return $this->tareWeightMeasure;
    }

    /**
     * @return TareWeightMeasure
     */
    public function getTareWeightMeasureWithCreate(): TareWeightMeasure
    {
        $this->tareWeightMeasure ??= new TareWeightMeasure();

        return $this->tareWeightMeasure;
    }

    /**
     * @param  null|TareWeightMeasure $tareWeightMeasure
     * @return static
     */
    public function setTareWeightMeasure(
        ?TareWeightMeasure $tareWeightMeasure = null
    ): static {
        $this->tareWeightMeasure = $tareWeightMeasure;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTareWeightMeasure(): static
    {
        $this->tareWeightMeasure = null;

        return $this;
    }

    /**
     * @return null|TrackingDeviceCode
     */
    public function getTrackingDeviceCode(): ?TrackingDeviceCode
    {
        return $this->trackingDeviceCode;
    }

    /**
     * @return TrackingDeviceCode
     */
    public function getTrackingDeviceCodeWithCreate(): TrackingDeviceCode
    {
        $this->trackingDeviceCode ??= new TrackingDeviceCode();

        return $this->trackingDeviceCode;
    }

    /**
     * @param  null|TrackingDeviceCode $trackingDeviceCode
     * @return static
     */
    public function setTrackingDeviceCode(
        ?TrackingDeviceCode $trackingDeviceCode = null
    ): static {
        $this->trackingDeviceCode = $trackingDeviceCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTrackingDeviceCode(): static
    {
        $this->trackingDeviceCode = null;

        return $this;
    }

    /**
     * @return null|bool
     */
    public function getPowerIndicator(): ?bool
    {
        return $this->powerIndicator;
    }

    /**
     * @param  null|bool $powerIndicator
     * @return static
     */
    public function setPowerIndicator(
        ?bool $powerIndicator = null
    ): static {
        $this->powerIndicator = $powerIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPowerIndicator(): static
    {
        $this->powerIndicator = null;

        return $this;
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
     * @return null|array<TransportEquipmentSeal>
     */
    public function getTransportEquipmentSeal(): ?array
    {
        return $this->transportEquipmentSeal;
    }

    /**
     * @param  null|array<TransportEquipmentSeal> $transportEquipmentSeal
     * @return static
     */
    public function setTransportEquipmentSeal(
        ?array $transportEquipmentSeal = null
    ): static {
        $this->transportEquipmentSeal = $transportEquipmentSeal;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTransportEquipmentSeal(): static
    {
        $this->transportEquipmentSeal = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearTransportEquipmentSeal(): static
    {
        $this->transportEquipmentSeal = [];

        return $this;
    }

    /**
     * @return null|TransportEquipmentSeal
     */
    public function firstTransportEquipmentSeal(): ?TransportEquipmentSeal
    {
        $transportEquipmentSeal = $this->transportEquipmentSeal ?? [];
        $transportEquipmentSeal = InvoiceSuiteArrayUtils::first($transportEquipmentSeal);

        if (false === $transportEquipmentSeal) {
            return null;
        }

        return $transportEquipmentSeal;
    }

    /**
     * @return null|TransportEquipmentSeal
     */
    public function lastTransportEquipmentSeal(): ?TransportEquipmentSeal
    {
        $transportEquipmentSeal = $this->transportEquipmentSeal ?? [];
        $transportEquipmentSeal = InvoiceSuiteArrayUtils::last($transportEquipmentSeal);

        if (false === $transportEquipmentSeal) {
            return null;
        }

        return $transportEquipmentSeal;
    }

    /**
     * @param  TransportEquipmentSeal $transportEquipmentSeal
     * @return static
     */
    public function addToTransportEquipmentSeal(
        TransportEquipmentSeal $transportEquipmentSeal
    ): static {
        $this->transportEquipmentSeal[] = $transportEquipmentSeal;

        return $this;
    }

    /**
     * @return TransportEquipmentSeal
     */
    public function addToTransportEquipmentSealWithCreate(): TransportEquipmentSeal
    {
        $this->addToTransportEquipmentSeal($transportEquipmentSeal = new TransportEquipmentSeal());

        return $transportEquipmentSeal;
    }

    /**
     * @param  TransportEquipmentSeal $transportEquipmentSeal
     * @return static
     */
    public function addOnceToTransportEquipmentSeal(
        TransportEquipmentSeal $transportEquipmentSeal
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->transportEquipmentSeal)) {
            $this->transportEquipmentSeal = [];
        }

        $this->transportEquipmentSeal[0] = $transportEquipmentSeal;

        return $this;
    }

    /**
     * @return TransportEquipmentSeal
     */
    public function addOnceToTransportEquipmentSealWithCreate(): TransportEquipmentSeal
    {
        if (!InvoiceSuiteArrayUtils::is($this->transportEquipmentSeal)) {
            $this->transportEquipmentSeal = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->transportEquipmentSeal)) {
            $this->addOnceToTransportEquipmentSeal(new TransportEquipmentSeal());
        }

        return $this->transportEquipmentSeal[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TransportEquipmentSeal): mixed $callback
     * @return static
     */
    public function forEachTransportEquipmentSeal(
        callable $callback
    ): static {
        foreach ($this->transportEquipmentSeal ?? [] as $transportEquipmentSeal) {
            $callback($transportEquipmentSeal);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TransportEquipmentSeal): mixed  $callback
     * @return array<array-key, TransportEquipmentSeal>
     */
    public function filterTransportEquipmentSeals(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->transportEquipmentSeal ?? [], $callback);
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
     * @return null|ProviderParty
     */
    public function getProviderParty(): ?ProviderParty
    {
        return $this->providerParty;
    }

    /**
     * @return ProviderParty
     */
    public function getProviderPartyWithCreate(): ProviderParty
    {
        $this->providerParty ??= new ProviderParty();

        return $this->providerParty;
    }

    /**
     * @param  null|ProviderParty $providerParty
     * @return static
     */
    public function setProviderParty(
        ?ProviderParty $providerParty = null
    ): static {
        $this->providerParty = $providerParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetProviderParty(): static
    {
        $this->providerParty = null;

        return $this;
    }

    /**
     * @return null|LoadingProofParty
     */
    public function getLoadingProofParty(): ?LoadingProofParty
    {
        return $this->loadingProofParty;
    }

    /**
     * @return LoadingProofParty
     */
    public function getLoadingProofPartyWithCreate(): LoadingProofParty
    {
        $this->loadingProofParty ??= new LoadingProofParty();

        return $this->loadingProofParty;
    }

    /**
     * @param  null|LoadingProofParty $loadingProofParty
     * @return static
     */
    public function setLoadingProofParty(
        ?LoadingProofParty $loadingProofParty = null
    ): static {
        $this->loadingProofParty = $loadingProofParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLoadingProofParty(): static
    {
        $this->loadingProofParty = null;

        return $this;
    }

    /**
     * @return null|SupplierParty
     */
    public function getSupplierParty(): ?SupplierParty
    {
        return $this->supplierParty;
    }

    /**
     * @return SupplierParty
     */
    public function getSupplierPartyWithCreate(): SupplierParty
    {
        $this->supplierParty ??= new SupplierParty();

        return $this->supplierParty;
    }

    /**
     * @param  null|SupplierParty $supplierParty
     * @return static
     */
    public function setSupplierParty(
        ?SupplierParty $supplierParty = null
    ): static {
        $this->supplierParty = $supplierParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSupplierParty(): static
    {
        $this->supplierParty = null;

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
     * @return null|OperatingParty
     */
    public function getOperatingParty(): ?OperatingParty
    {
        return $this->operatingParty;
    }

    /**
     * @return OperatingParty
     */
    public function getOperatingPartyWithCreate(): OperatingParty
    {
        $this->operatingParty ??= new OperatingParty();

        return $this->operatingParty;
    }

    /**
     * @param  null|OperatingParty $operatingParty
     * @return static
     */
    public function setOperatingParty(
        ?OperatingParty $operatingParty = null
    ): static {
        $this->operatingParty = $operatingParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetOperatingParty(): static
    {
        $this->operatingParty = null;

        return $this;
    }

    /**
     * @return null|LoadingLocation
     */
    public function getLoadingLocation(): ?LoadingLocation
    {
        return $this->loadingLocation;
    }

    /**
     * @return LoadingLocation
     */
    public function getLoadingLocationWithCreate(): LoadingLocation
    {
        $this->loadingLocation ??= new LoadingLocation();

        return $this->loadingLocation;
    }

    /**
     * @param  null|LoadingLocation $loadingLocation
     * @return static
     */
    public function setLoadingLocation(
        ?LoadingLocation $loadingLocation = null
    ): static {
        $this->loadingLocation = $loadingLocation;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLoadingLocation(): static
    {
        $this->loadingLocation = null;

        return $this;
    }

    /**
     * @return null|UnloadingLocation
     */
    public function getUnloadingLocation(): ?UnloadingLocation
    {
        return $this->unloadingLocation;
    }

    /**
     * @return UnloadingLocation
     */
    public function getUnloadingLocationWithCreate(): UnloadingLocation
    {
        $this->unloadingLocation ??= new UnloadingLocation();

        return $this->unloadingLocation;
    }

    /**
     * @param  null|UnloadingLocation $unloadingLocation
     * @return static
     */
    public function setUnloadingLocation(
        ?UnloadingLocation $unloadingLocation = null
    ): static {
        $this->unloadingLocation = $unloadingLocation;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetUnloadingLocation(): static
    {
        $this->unloadingLocation = null;

        return $this;
    }

    /**
     * @return null|StorageLocation
     */
    public function getStorageLocation(): ?StorageLocation
    {
        return $this->storageLocation;
    }

    /**
     * @return StorageLocation
     */
    public function getStorageLocationWithCreate(): StorageLocation
    {
        $this->storageLocation ??= new StorageLocation();

        return $this->storageLocation;
    }

    /**
     * @param  null|StorageLocation $storageLocation
     * @return static
     */
    public function setStorageLocation(
        ?StorageLocation $storageLocation = null
    ): static {
        $this->storageLocation = $storageLocation;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetStorageLocation(): static
    {
        $this->storageLocation = null;

        return $this;
    }

    /**
     * @return null|array<PositioningTransportEvent>
     */
    public function getPositioningTransportEvent(): ?array
    {
        return $this->positioningTransportEvent;
    }

    /**
     * @param  null|array<PositioningTransportEvent> $positioningTransportEvent
     * @return static
     */
    public function setPositioningTransportEvent(
        ?array $positioningTransportEvent = null
    ): static {
        $this->positioningTransportEvent = $positioningTransportEvent;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPositioningTransportEvent(): static
    {
        $this->positioningTransportEvent = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearPositioningTransportEvent(): static
    {
        $this->positioningTransportEvent = [];

        return $this;
    }

    /**
     * @return null|PositioningTransportEvent
     */
    public function firstPositioningTransportEvent(): ?PositioningTransportEvent
    {
        $positioningTransportEvent = $this->positioningTransportEvent ?? [];
        $positioningTransportEvent = InvoiceSuiteArrayUtils::first($positioningTransportEvent);

        if (false === $positioningTransportEvent) {
            return null;
        }

        return $positioningTransportEvent;
    }

    /**
     * @return null|PositioningTransportEvent
     */
    public function lastPositioningTransportEvent(): ?PositioningTransportEvent
    {
        $positioningTransportEvent = $this->positioningTransportEvent ?? [];
        $positioningTransportEvent = InvoiceSuiteArrayUtils::last($positioningTransportEvent);

        if (false === $positioningTransportEvent) {
            return null;
        }

        return $positioningTransportEvent;
    }

    /**
     * @param  PositioningTransportEvent $positioningTransportEvent
     * @return static
     */
    public function addToPositioningTransportEvent(
        PositioningTransportEvent $positioningTransportEvent
    ): static {
        $this->positioningTransportEvent[] = $positioningTransportEvent;

        return $this;
    }

    /**
     * @return PositioningTransportEvent
     */
    public function addToPositioningTransportEventWithCreate(): PositioningTransportEvent
    {
        $this->addToPositioningTransportEvent($positioningTransportEvent = new PositioningTransportEvent());

        return $positioningTransportEvent;
    }

    /**
     * @param  PositioningTransportEvent $positioningTransportEvent
     * @return static
     */
    public function addOnceToPositioningTransportEvent(
        PositioningTransportEvent $positioningTransportEvent
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->positioningTransportEvent)) {
            $this->positioningTransportEvent = [];
        }

        $this->positioningTransportEvent[0] = $positioningTransportEvent;

        return $this;
    }

    /**
     * @return PositioningTransportEvent
     */
    public function addOnceToPositioningTransportEventWithCreate(): PositioningTransportEvent
    {
        if (!InvoiceSuiteArrayUtils::is($this->positioningTransportEvent)) {
            $this->positioningTransportEvent = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->positioningTransportEvent)) {
            $this->addOnceToPositioningTransportEvent(new PositioningTransportEvent());
        }

        return $this->positioningTransportEvent[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(PositioningTransportEvent): mixed $callback
     * @return static
     */
    public function forEachPositioningTransportEvent(
        callable $callback
    ): static {
        foreach ($this->positioningTransportEvent ?? [] as $positioningTransportEvent) {
            $callback($positioningTransportEvent);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(PositioningTransportEvent): mixed  $callback
     * @return array<array-key, PositioningTransportEvent>
     */
    public function filterPositioningTransportEvents(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->positioningTransportEvent ?? [], $callback);
    }

    /**
     * @return null|array<QuarantineTransportEvent>
     */
    public function getQuarantineTransportEvent(): ?array
    {
        return $this->quarantineTransportEvent;
    }

    /**
     * @param  null|array<QuarantineTransportEvent> $quarantineTransportEvent
     * @return static
     */
    public function setQuarantineTransportEvent(
        ?array $quarantineTransportEvent = null
    ): static {
        $this->quarantineTransportEvent = $quarantineTransportEvent;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetQuarantineTransportEvent(): static
    {
        $this->quarantineTransportEvent = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearQuarantineTransportEvent(): static
    {
        $this->quarantineTransportEvent = [];

        return $this;
    }

    /**
     * @return null|QuarantineTransportEvent
     */
    public function firstQuarantineTransportEvent(): ?QuarantineTransportEvent
    {
        $quarantineTransportEvent = $this->quarantineTransportEvent ?? [];
        $quarantineTransportEvent = InvoiceSuiteArrayUtils::first($quarantineTransportEvent);

        if (false === $quarantineTransportEvent) {
            return null;
        }

        return $quarantineTransportEvent;
    }

    /**
     * @return null|QuarantineTransportEvent
     */
    public function lastQuarantineTransportEvent(): ?QuarantineTransportEvent
    {
        $quarantineTransportEvent = $this->quarantineTransportEvent ?? [];
        $quarantineTransportEvent = InvoiceSuiteArrayUtils::last($quarantineTransportEvent);

        if (false === $quarantineTransportEvent) {
            return null;
        }

        return $quarantineTransportEvent;
    }

    /**
     * @param  QuarantineTransportEvent $quarantineTransportEvent
     * @return static
     */
    public function addToQuarantineTransportEvent(
        QuarantineTransportEvent $quarantineTransportEvent
    ): static {
        $this->quarantineTransportEvent[] = $quarantineTransportEvent;

        return $this;
    }

    /**
     * @return QuarantineTransportEvent
     */
    public function addToQuarantineTransportEventWithCreate(): QuarantineTransportEvent
    {
        $this->addToQuarantineTransportEvent($quarantineTransportEvent = new QuarantineTransportEvent());

        return $quarantineTransportEvent;
    }

    /**
     * @param  QuarantineTransportEvent $quarantineTransportEvent
     * @return static
     */
    public function addOnceToQuarantineTransportEvent(
        QuarantineTransportEvent $quarantineTransportEvent
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->quarantineTransportEvent)) {
            $this->quarantineTransportEvent = [];
        }

        $this->quarantineTransportEvent[0] = $quarantineTransportEvent;

        return $this;
    }

    /**
     * @return QuarantineTransportEvent
     */
    public function addOnceToQuarantineTransportEventWithCreate(): QuarantineTransportEvent
    {
        if (!InvoiceSuiteArrayUtils::is($this->quarantineTransportEvent)) {
            $this->quarantineTransportEvent = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->quarantineTransportEvent)) {
            $this->addOnceToQuarantineTransportEvent(new QuarantineTransportEvent());
        }

        return $this->quarantineTransportEvent[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(QuarantineTransportEvent): mixed $callback
     * @return static
     */
    public function forEachQuarantineTransportEvent(
        callable $callback
    ): static {
        foreach ($this->quarantineTransportEvent ?? [] as $quarantineTransportEvent) {
            $callback($quarantineTransportEvent);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(QuarantineTransportEvent): mixed  $callback
     * @return array<array-key, QuarantineTransportEvent>
     */
    public function filterQuarantineTransportEvents(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->quarantineTransportEvent ?? [], $callback);
    }

    /**
     * @return null|array<DeliveryTransportEvent>
     */
    public function getDeliveryTransportEvent(): ?array
    {
        return $this->deliveryTransportEvent;
    }

    /**
     * @param  null|array<DeliveryTransportEvent> $deliveryTransportEvent
     * @return static
     */
    public function setDeliveryTransportEvent(
        ?array $deliveryTransportEvent = null
    ): static {
        $this->deliveryTransportEvent = $deliveryTransportEvent;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDeliveryTransportEvent(): static
    {
        $this->deliveryTransportEvent = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearDeliveryTransportEvent(): static
    {
        $this->deliveryTransportEvent = [];

        return $this;
    }

    /**
     * @return null|DeliveryTransportEvent
     */
    public function firstDeliveryTransportEvent(): ?DeliveryTransportEvent
    {
        $deliveryTransportEvent = $this->deliveryTransportEvent ?? [];
        $deliveryTransportEvent = InvoiceSuiteArrayUtils::first($deliveryTransportEvent);

        if (false === $deliveryTransportEvent) {
            return null;
        }

        return $deliveryTransportEvent;
    }

    /**
     * @return null|DeliveryTransportEvent
     */
    public function lastDeliveryTransportEvent(): ?DeliveryTransportEvent
    {
        $deliveryTransportEvent = $this->deliveryTransportEvent ?? [];
        $deliveryTransportEvent = InvoiceSuiteArrayUtils::last($deliveryTransportEvent);

        if (false === $deliveryTransportEvent) {
            return null;
        }

        return $deliveryTransportEvent;
    }

    /**
     * @param  DeliveryTransportEvent $deliveryTransportEvent
     * @return static
     */
    public function addToDeliveryTransportEvent(
        DeliveryTransportEvent $deliveryTransportEvent
    ): static {
        $this->deliveryTransportEvent[] = $deliveryTransportEvent;

        return $this;
    }

    /**
     * @return DeliveryTransportEvent
     */
    public function addToDeliveryTransportEventWithCreate(): DeliveryTransportEvent
    {
        $this->addToDeliveryTransportEvent($deliveryTransportEvent = new DeliveryTransportEvent());

        return $deliveryTransportEvent;
    }

    /**
     * @param  DeliveryTransportEvent $deliveryTransportEvent
     * @return static
     */
    public function addOnceToDeliveryTransportEvent(
        DeliveryTransportEvent $deliveryTransportEvent
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->deliveryTransportEvent)) {
            $this->deliveryTransportEvent = [];
        }

        $this->deliveryTransportEvent[0] = $deliveryTransportEvent;

        return $this;
    }

    /**
     * @return DeliveryTransportEvent
     */
    public function addOnceToDeliveryTransportEventWithCreate(): DeliveryTransportEvent
    {
        if (!InvoiceSuiteArrayUtils::is($this->deliveryTransportEvent)) {
            $this->deliveryTransportEvent = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->deliveryTransportEvent)) {
            $this->addOnceToDeliveryTransportEvent(new DeliveryTransportEvent());
        }

        return $this->deliveryTransportEvent[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(DeliveryTransportEvent): mixed $callback
     * @return static
     */
    public function forEachDeliveryTransportEvent(
        callable $callback
    ): static {
        foreach ($this->deliveryTransportEvent ?? [] as $deliveryTransportEvent) {
            $callback($deliveryTransportEvent);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(DeliveryTransportEvent): mixed  $callback
     * @return array<array-key, DeliveryTransportEvent>
     */
    public function filterDeliveryTransportEvents(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->deliveryTransportEvent ?? [], $callback);
    }

    /**
     * @return null|array<PickupTransportEvent>
     */
    public function getPickupTransportEvent(): ?array
    {
        return $this->pickupTransportEvent;
    }

    /**
     * @param  null|array<PickupTransportEvent> $pickupTransportEvent
     * @return static
     */
    public function setPickupTransportEvent(
        ?array $pickupTransportEvent = null
    ): static {
        $this->pickupTransportEvent = $pickupTransportEvent;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPickupTransportEvent(): static
    {
        $this->pickupTransportEvent = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearPickupTransportEvent(): static
    {
        $this->pickupTransportEvent = [];

        return $this;
    }

    /**
     * @return null|PickupTransportEvent
     */
    public function firstPickupTransportEvent(): ?PickupTransportEvent
    {
        $pickupTransportEvent = $this->pickupTransportEvent ?? [];
        $pickupTransportEvent = InvoiceSuiteArrayUtils::first($pickupTransportEvent);

        if (false === $pickupTransportEvent) {
            return null;
        }

        return $pickupTransportEvent;
    }

    /**
     * @return null|PickupTransportEvent
     */
    public function lastPickupTransportEvent(): ?PickupTransportEvent
    {
        $pickupTransportEvent = $this->pickupTransportEvent ?? [];
        $pickupTransportEvent = InvoiceSuiteArrayUtils::last($pickupTransportEvent);

        if (false === $pickupTransportEvent) {
            return null;
        }

        return $pickupTransportEvent;
    }

    /**
     * @param  PickupTransportEvent $pickupTransportEvent
     * @return static
     */
    public function addToPickupTransportEvent(
        PickupTransportEvent $pickupTransportEvent
    ): static {
        $this->pickupTransportEvent[] = $pickupTransportEvent;

        return $this;
    }

    /**
     * @return PickupTransportEvent
     */
    public function addToPickupTransportEventWithCreate(): PickupTransportEvent
    {
        $this->addToPickupTransportEvent($pickupTransportEvent = new PickupTransportEvent());

        return $pickupTransportEvent;
    }

    /**
     * @param  PickupTransportEvent $pickupTransportEvent
     * @return static
     */
    public function addOnceToPickupTransportEvent(
        PickupTransportEvent $pickupTransportEvent
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->pickupTransportEvent)) {
            $this->pickupTransportEvent = [];
        }

        $this->pickupTransportEvent[0] = $pickupTransportEvent;

        return $this;
    }

    /**
     * @return PickupTransportEvent
     */
    public function addOnceToPickupTransportEventWithCreate(): PickupTransportEvent
    {
        if (!InvoiceSuiteArrayUtils::is($this->pickupTransportEvent)) {
            $this->pickupTransportEvent = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->pickupTransportEvent)) {
            $this->addOnceToPickupTransportEvent(new PickupTransportEvent());
        }

        return $this->pickupTransportEvent[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(PickupTransportEvent): mixed $callback
     * @return static
     */
    public function forEachPickupTransportEvent(
        callable $callback
    ): static {
        foreach ($this->pickupTransportEvent ?? [] as $pickupTransportEvent) {
            $callback($pickupTransportEvent);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(PickupTransportEvent): mixed  $callback
     * @return array<array-key, PickupTransportEvent>
     */
    public function filterPickupTransportEvents(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->pickupTransportEvent ?? [], $callback);
    }

    /**
     * @return null|array<HandlingTransportEvent>
     */
    public function getHandlingTransportEvent(): ?array
    {
        return $this->handlingTransportEvent;
    }

    /**
     * @param  null|array<HandlingTransportEvent> $handlingTransportEvent
     * @return static
     */
    public function setHandlingTransportEvent(
        ?array $handlingTransportEvent = null
    ): static {
        $this->handlingTransportEvent = $handlingTransportEvent;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetHandlingTransportEvent(): static
    {
        $this->handlingTransportEvent = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearHandlingTransportEvent(): static
    {
        $this->handlingTransportEvent = [];

        return $this;
    }

    /**
     * @return null|HandlingTransportEvent
     */
    public function firstHandlingTransportEvent(): ?HandlingTransportEvent
    {
        $handlingTransportEvent = $this->handlingTransportEvent ?? [];
        $handlingTransportEvent = InvoiceSuiteArrayUtils::first($handlingTransportEvent);

        if (false === $handlingTransportEvent) {
            return null;
        }

        return $handlingTransportEvent;
    }

    /**
     * @return null|HandlingTransportEvent
     */
    public function lastHandlingTransportEvent(): ?HandlingTransportEvent
    {
        $handlingTransportEvent = $this->handlingTransportEvent ?? [];
        $handlingTransportEvent = InvoiceSuiteArrayUtils::last($handlingTransportEvent);

        if (false === $handlingTransportEvent) {
            return null;
        }

        return $handlingTransportEvent;
    }

    /**
     * @param  HandlingTransportEvent $handlingTransportEvent
     * @return static
     */
    public function addToHandlingTransportEvent(
        HandlingTransportEvent $handlingTransportEvent
    ): static {
        $this->handlingTransportEvent[] = $handlingTransportEvent;

        return $this;
    }

    /**
     * @return HandlingTransportEvent
     */
    public function addToHandlingTransportEventWithCreate(): HandlingTransportEvent
    {
        $this->addToHandlingTransportEvent($handlingTransportEvent = new HandlingTransportEvent());

        return $handlingTransportEvent;
    }

    /**
     * @param  HandlingTransportEvent $handlingTransportEvent
     * @return static
     */
    public function addOnceToHandlingTransportEvent(
        HandlingTransportEvent $handlingTransportEvent
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->handlingTransportEvent)) {
            $this->handlingTransportEvent = [];
        }

        $this->handlingTransportEvent[0] = $handlingTransportEvent;

        return $this;
    }

    /**
     * @return HandlingTransportEvent
     */
    public function addOnceToHandlingTransportEventWithCreate(): HandlingTransportEvent
    {
        if (!InvoiceSuiteArrayUtils::is($this->handlingTransportEvent)) {
            $this->handlingTransportEvent = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->handlingTransportEvent)) {
            $this->addOnceToHandlingTransportEvent(new HandlingTransportEvent());
        }

        return $this->handlingTransportEvent[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(HandlingTransportEvent): mixed $callback
     * @return static
     */
    public function forEachHandlingTransportEvent(
        callable $callback
    ): static {
        foreach ($this->handlingTransportEvent ?? [] as $handlingTransportEvent) {
            $callback($handlingTransportEvent);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(HandlingTransportEvent): mixed  $callback
     * @return array<array-key, HandlingTransportEvent>
     */
    public function filterHandlingTransportEvents(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->handlingTransportEvent ?? [], $callback);
    }

    /**
     * @return null|array<LoadingTransportEvent>
     */
    public function getLoadingTransportEvent(): ?array
    {
        return $this->loadingTransportEvent;
    }

    /**
     * @param  null|array<LoadingTransportEvent> $loadingTransportEvent
     * @return static
     */
    public function setLoadingTransportEvent(
        ?array $loadingTransportEvent = null
    ): static {
        $this->loadingTransportEvent = $loadingTransportEvent;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLoadingTransportEvent(): static
    {
        $this->loadingTransportEvent = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearLoadingTransportEvent(): static
    {
        $this->loadingTransportEvent = [];

        return $this;
    }

    /**
     * @return null|LoadingTransportEvent
     */
    public function firstLoadingTransportEvent(): ?LoadingTransportEvent
    {
        $loadingTransportEvent = $this->loadingTransportEvent ?? [];
        $loadingTransportEvent = InvoiceSuiteArrayUtils::first($loadingTransportEvent);

        if (false === $loadingTransportEvent) {
            return null;
        }

        return $loadingTransportEvent;
    }

    /**
     * @return null|LoadingTransportEvent
     */
    public function lastLoadingTransportEvent(): ?LoadingTransportEvent
    {
        $loadingTransportEvent = $this->loadingTransportEvent ?? [];
        $loadingTransportEvent = InvoiceSuiteArrayUtils::last($loadingTransportEvent);

        if (false === $loadingTransportEvent) {
            return null;
        }

        return $loadingTransportEvent;
    }

    /**
     * @param  LoadingTransportEvent $loadingTransportEvent
     * @return static
     */
    public function addToLoadingTransportEvent(
        LoadingTransportEvent $loadingTransportEvent
    ): static {
        $this->loadingTransportEvent[] = $loadingTransportEvent;

        return $this;
    }

    /**
     * @return LoadingTransportEvent
     */
    public function addToLoadingTransportEventWithCreate(): LoadingTransportEvent
    {
        $this->addToLoadingTransportEvent($loadingTransportEvent = new LoadingTransportEvent());

        return $loadingTransportEvent;
    }

    /**
     * @param  LoadingTransportEvent $loadingTransportEvent
     * @return static
     */
    public function addOnceToLoadingTransportEvent(
        LoadingTransportEvent $loadingTransportEvent
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->loadingTransportEvent)) {
            $this->loadingTransportEvent = [];
        }

        $this->loadingTransportEvent[0] = $loadingTransportEvent;

        return $this;
    }

    /**
     * @return LoadingTransportEvent
     */
    public function addOnceToLoadingTransportEventWithCreate(): LoadingTransportEvent
    {
        if (!InvoiceSuiteArrayUtils::is($this->loadingTransportEvent)) {
            $this->loadingTransportEvent = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->loadingTransportEvent)) {
            $this->addOnceToLoadingTransportEvent(new LoadingTransportEvent());
        }

        return $this->loadingTransportEvent[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(LoadingTransportEvent): mixed $callback
     * @return static
     */
    public function forEachLoadingTransportEvent(
        callable $callback
    ): static {
        foreach ($this->loadingTransportEvent ?? [] as $loadingTransportEvent) {
            $callback($loadingTransportEvent);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(LoadingTransportEvent): mixed  $callback
     * @return array<array-key, LoadingTransportEvent>
     */
    public function filterLoadingTransportEvents(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->loadingTransportEvent ?? [], $callback);
    }

    /**
     * @return null|array<TransportEvent>
     */
    public function getTransportEvent(): ?array
    {
        return $this->transportEvent;
    }

    /**
     * @param  null|array<TransportEvent> $transportEvent
     * @return static
     */
    public function setTransportEvent(
        ?array $transportEvent = null
    ): static {
        $this->transportEvent = $transportEvent;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTransportEvent(): static
    {
        $this->transportEvent = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearTransportEvent(): static
    {
        $this->transportEvent = [];

        return $this;
    }

    /**
     * @return null|TransportEvent
     */
    public function firstTransportEvent(): ?TransportEvent
    {
        $transportEvent = $this->transportEvent ?? [];
        $transportEvent = InvoiceSuiteArrayUtils::first($transportEvent);

        if (false === $transportEvent) {
            return null;
        }

        return $transportEvent;
    }

    /**
     * @return null|TransportEvent
     */
    public function lastTransportEvent(): ?TransportEvent
    {
        $transportEvent = $this->transportEvent ?? [];
        $transportEvent = InvoiceSuiteArrayUtils::last($transportEvent);

        if (false === $transportEvent) {
            return null;
        }

        return $transportEvent;
    }

    /**
     * @param  TransportEvent $transportEvent
     * @return static
     */
    public function addToTransportEvent(
        TransportEvent $transportEvent
    ): static {
        $this->transportEvent[] = $transportEvent;

        return $this;
    }

    /**
     * @return TransportEvent
     */
    public function addToTransportEventWithCreate(): TransportEvent
    {
        $this->addToTransportEvent($transportEvent = new TransportEvent());

        return $transportEvent;
    }

    /**
     * @param  TransportEvent $transportEvent
     * @return static
     */
    public function addOnceToTransportEvent(
        TransportEvent $transportEvent
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->transportEvent)) {
            $this->transportEvent = [];
        }

        $this->transportEvent[0] = $transportEvent;

        return $this;
    }

    /**
     * @return TransportEvent
     */
    public function addOnceToTransportEventWithCreate(): TransportEvent
    {
        if (!InvoiceSuiteArrayUtils::is($this->transportEvent)) {
            $this->transportEvent = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->transportEvent)) {
            $this->addOnceToTransportEvent(new TransportEvent());
        }

        return $this->transportEvent[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TransportEvent): mixed $callback
     * @return static
     */
    public function forEachTransportEvent(
        callable $callback
    ): static {
        foreach ($this->transportEvent ?? [] as $transportEvent) {
            $callback($transportEvent);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TransportEvent): mixed  $callback
     * @return array<array-key, TransportEvent>
     */
    public function filterTransportEvents(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->transportEvent ?? [], $callback);
    }

    /**
     * @return null|ApplicableTransportMeans
     */
    public function getApplicableTransportMeans(): ?ApplicableTransportMeans
    {
        return $this->applicableTransportMeans;
    }

    /**
     * @return ApplicableTransportMeans
     */
    public function getApplicableTransportMeansWithCreate(): ApplicableTransportMeans
    {
        $this->applicableTransportMeans ??= new ApplicableTransportMeans();

        return $this->applicableTransportMeans;
    }

    /**
     * @param  null|ApplicableTransportMeans $applicableTransportMeans
     * @return static
     */
    public function setApplicableTransportMeans(
        ?ApplicableTransportMeans $applicableTransportMeans = null
    ): static {
        $this->applicableTransportMeans = $applicableTransportMeans;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetApplicableTransportMeans(): static
    {
        $this->applicableTransportMeans = null;

        return $this;
    }

    /**
     * @return null|array<HaulageTradingTerms>
     */
    public function getHaulageTradingTerms(): ?array
    {
        return $this->haulageTradingTerms;
    }

    /**
     * @param  null|array<HaulageTradingTerms> $haulageTradingTerms
     * @return static
     */
    public function setHaulageTradingTerms(
        ?array $haulageTradingTerms = null
    ): static {
        $this->haulageTradingTerms = $haulageTradingTerms;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetHaulageTradingTerms(): static
    {
        $this->haulageTradingTerms = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearHaulageTradingTerms(): static
    {
        $this->haulageTradingTerms = [];

        return $this;
    }

    /**
     * @return null|HaulageTradingTerms
     */
    public function firstHaulageTradingTerms(): ?HaulageTradingTerms
    {
        $haulageTradingTerms = $this->haulageTradingTerms ?? [];
        $haulageTradingTerms = InvoiceSuiteArrayUtils::first($haulageTradingTerms);

        if (false === $haulageTradingTerms) {
            return null;
        }

        return $haulageTradingTerms;
    }

    /**
     * @return null|HaulageTradingTerms
     */
    public function lastHaulageTradingTerms(): ?HaulageTradingTerms
    {
        $haulageTradingTerms = $this->haulageTradingTerms ?? [];
        $haulageTradingTerms = InvoiceSuiteArrayUtils::last($haulageTradingTerms);

        if (false === $haulageTradingTerms) {
            return null;
        }

        return $haulageTradingTerms;
    }

    /**
     * @param  HaulageTradingTerms $haulageTradingTerms
     * @return static
     */
    public function addToHaulageTradingTerms(
        HaulageTradingTerms $haulageTradingTerms
    ): static {
        $this->haulageTradingTerms[] = $haulageTradingTerms;

        return $this;
    }

    /**
     * @return HaulageTradingTerms
     */
    public function addToHaulageTradingTermsWithCreate(): HaulageTradingTerms
    {
        $this->addToHaulageTradingTerms($haulageTradingTerms = new HaulageTradingTerms());

        return $haulageTradingTerms;
    }

    /**
     * @param  HaulageTradingTerms $haulageTradingTerms
     * @return static
     */
    public function addOnceToHaulageTradingTerms(
        HaulageTradingTerms $haulageTradingTerms
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->haulageTradingTerms)) {
            $this->haulageTradingTerms = [];
        }

        $this->haulageTradingTerms[0] = $haulageTradingTerms;

        return $this;
    }

    /**
     * @return HaulageTradingTerms
     */
    public function addOnceToHaulageTradingTermsWithCreate(): HaulageTradingTerms
    {
        if (!InvoiceSuiteArrayUtils::is($this->haulageTradingTerms)) {
            $this->haulageTradingTerms = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->haulageTradingTerms)) {
            $this->addOnceToHaulageTradingTerms(new HaulageTradingTerms());
        }

        return $this->haulageTradingTerms[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(HaulageTradingTerms): mixed $callback
     * @return static
     */
    public function forEachHaulageTradingTerms(
        callable $callback
    ): static {
        foreach ($this->haulageTradingTerms ?? [] as $haulageTradingTerm) {
            $callback($haulageTradingTerm);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(HaulageTradingTerms): mixed  $callback
     * @return array<array-key, HaulageTradingTerms>
     */
    public function filterHaulageTradingTerms(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->haulageTradingTerms ?? [], $callback);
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
     * @return null|array<PackagedTransportHandlingUnit>
     */
    public function getPackagedTransportHandlingUnit(): ?array
    {
        return $this->packagedTransportHandlingUnit;
    }

    /**
     * @param  null|array<PackagedTransportHandlingUnit> $packagedTransportHandlingUnit
     * @return static
     */
    public function setPackagedTransportHandlingUnit(
        ?array $packagedTransportHandlingUnit = null
    ): static {
        $this->packagedTransportHandlingUnit = $packagedTransportHandlingUnit;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPackagedTransportHandlingUnit(): static
    {
        $this->packagedTransportHandlingUnit = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearPackagedTransportHandlingUnit(): static
    {
        $this->packagedTransportHandlingUnit = [];

        return $this;
    }

    /**
     * @return null|PackagedTransportHandlingUnit
     */
    public function firstPackagedTransportHandlingUnit(): ?PackagedTransportHandlingUnit
    {
        $packagedTransportHandlingUnit = $this->packagedTransportHandlingUnit ?? [];
        $packagedTransportHandlingUnit = InvoiceSuiteArrayUtils::first($packagedTransportHandlingUnit);

        if (false === $packagedTransportHandlingUnit) {
            return null;
        }

        return $packagedTransportHandlingUnit;
    }

    /**
     * @return null|PackagedTransportHandlingUnit
     */
    public function lastPackagedTransportHandlingUnit(): ?PackagedTransportHandlingUnit
    {
        $packagedTransportHandlingUnit = $this->packagedTransportHandlingUnit ?? [];
        $packagedTransportHandlingUnit = InvoiceSuiteArrayUtils::last($packagedTransportHandlingUnit);

        if (false === $packagedTransportHandlingUnit) {
            return null;
        }

        return $packagedTransportHandlingUnit;
    }

    /**
     * @param  PackagedTransportHandlingUnit $packagedTransportHandlingUnit
     * @return static
     */
    public function addToPackagedTransportHandlingUnit(
        PackagedTransportHandlingUnit $packagedTransportHandlingUnit,
    ): static {
        $this->packagedTransportHandlingUnit[] = $packagedTransportHandlingUnit;

        return $this;
    }

    /**
     * @return PackagedTransportHandlingUnit
     */
    public function addToPackagedTransportHandlingUnitWithCreate(): PackagedTransportHandlingUnit
    {
        $this->addToPackagedTransportHandlingUnit($packagedTransportHandlingUnit = new PackagedTransportHandlingUnit());

        return $packagedTransportHandlingUnit;
    }

    /**
     * @param  PackagedTransportHandlingUnit $packagedTransportHandlingUnit
     * @return static
     */
    public function addOnceToPackagedTransportHandlingUnit(
        PackagedTransportHandlingUnit $packagedTransportHandlingUnit,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->packagedTransportHandlingUnit)) {
            $this->packagedTransportHandlingUnit = [];
        }

        $this->packagedTransportHandlingUnit[0] = $packagedTransportHandlingUnit;

        return $this;
    }

    /**
     * @return PackagedTransportHandlingUnit
     */
    public function addOnceToPackagedTransportHandlingUnitWithCreate(): PackagedTransportHandlingUnit
    {
        if (!InvoiceSuiteArrayUtils::is($this->packagedTransportHandlingUnit)) {
            $this->packagedTransportHandlingUnit = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->packagedTransportHandlingUnit)) {
            $this->addOnceToPackagedTransportHandlingUnit(new PackagedTransportHandlingUnit());
        }

        return $this->packagedTransportHandlingUnit[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(PackagedTransportHandlingUnit): mixed $callback
     * @return static
     */
    public function forEachPackagedTransportHandlingUnit(
        callable $callback
    ): static {
        foreach ($this->packagedTransportHandlingUnit ?? [] as $packagedTransportHandlingUnit) {
            $callback($packagedTransportHandlingUnit);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(PackagedTransportHandlingUnit): mixed  $callback
     * @return array<array-key, PackagedTransportHandlingUnit>
     */
    public function filterPackagedTransportHandlingUnits(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->packagedTransportHandlingUnit ?? [], $callback);
    }

    /**
     * @return null|array<ServiceAllowanceCharge>
     */
    public function getServiceAllowanceCharge(): ?array
    {
        return $this->serviceAllowanceCharge;
    }

    /**
     * @param  null|array<ServiceAllowanceCharge> $serviceAllowanceCharge
     * @return static
     */
    public function setServiceAllowanceCharge(
        ?array $serviceAllowanceCharge = null
    ): static {
        $this->serviceAllowanceCharge = $serviceAllowanceCharge;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetServiceAllowanceCharge(): static
    {
        $this->serviceAllowanceCharge = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearServiceAllowanceCharge(): static
    {
        $this->serviceAllowanceCharge = [];

        return $this;
    }

    /**
     * @return null|ServiceAllowanceCharge
     */
    public function firstServiceAllowanceCharge(): ?ServiceAllowanceCharge
    {
        $serviceAllowanceCharge = $this->serviceAllowanceCharge ?? [];
        $serviceAllowanceCharge = InvoiceSuiteArrayUtils::first($serviceAllowanceCharge);

        if (false === $serviceAllowanceCharge) {
            return null;
        }

        return $serviceAllowanceCharge;
    }

    /**
     * @return null|ServiceAllowanceCharge
     */
    public function lastServiceAllowanceCharge(): ?ServiceAllowanceCharge
    {
        $serviceAllowanceCharge = $this->serviceAllowanceCharge ?? [];
        $serviceAllowanceCharge = InvoiceSuiteArrayUtils::last($serviceAllowanceCharge);

        if (false === $serviceAllowanceCharge) {
            return null;
        }

        return $serviceAllowanceCharge;
    }

    /**
     * @param  ServiceAllowanceCharge $serviceAllowanceCharge
     * @return static
     */
    public function addToServiceAllowanceCharge(
        ServiceAllowanceCharge $serviceAllowanceCharge
    ): static {
        $this->serviceAllowanceCharge[] = $serviceAllowanceCharge;

        return $this;
    }

    /**
     * @return ServiceAllowanceCharge
     */
    public function addToServiceAllowanceChargeWithCreate(): ServiceAllowanceCharge
    {
        $this->addToServiceAllowanceCharge($serviceAllowanceCharge = new ServiceAllowanceCharge());

        return $serviceAllowanceCharge;
    }

    /**
     * @param  ServiceAllowanceCharge $serviceAllowanceCharge
     * @return static
     */
    public function addOnceToServiceAllowanceCharge(
        ServiceAllowanceCharge $serviceAllowanceCharge
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->serviceAllowanceCharge)) {
            $this->serviceAllowanceCharge = [];
        }

        $this->serviceAllowanceCharge[0] = $serviceAllowanceCharge;

        return $this;
    }

    /**
     * @return ServiceAllowanceCharge
     */
    public function addOnceToServiceAllowanceChargeWithCreate(): ServiceAllowanceCharge
    {
        if (!InvoiceSuiteArrayUtils::is($this->serviceAllowanceCharge)) {
            $this->serviceAllowanceCharge = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->serviceAllowanceCharge)) {
            $this->addOnceToServiceAllowanceCharge(new ServiceAllowanceCharge());
        }

        return $this->serviceAllowanceCharge[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ServiceAllowanceCharge): mixed $callback
     * @return static
     */
    public function forEachServiceAllowanceCharge(
        callable $callback
    ): static {
        foreach ($this->serviceAllowanceCharge ?? [] as $serviceAllowanceCharge) {
            $callback($serviceAllowanceCharge);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ServiceAllowanceCharge): mixed  $callback
     * @return array<array-key, ServiceAllowanceCharge>
     */
    public function filterServiceAllowanceCharges(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->serviceAllowanceCharge ?? [], $callback);
    }

    /**
     * @return null|array<FreightAllowanceCharge>
     */
    public function getFreightAllowanceCharge(): ?array
    {
        return $this->freightAllowanceCharge;
    }

    /**
     * @param  null|array<FreightAllowanceCharge> $freightAllowanceCharge
     * @return static
     */
    public function setFreightAllowanceCharge(
        ?array $freightAllowanceCharge = null
    ): static {
        $this->freightAllowanceCharge = $freightAllowanceCharge;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetFreightAllowanceCharge(): static
    {
        $this->freightAllowanceCharge = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearFreightAllowanceCharge(): static
    {
        $this->freightAllowanceCharge = [];

        return $this;
    }

    /**
     * @return null|FreightAllowanceCharge
     */
    public function firstFreightAllowanceCharge(): ?FreightAllowanceCharge
    {
        $freightAllowanceCharge = $this->freightAllowanceCharge ?? [];
        $freightAllowanceCharge = InvoiceSuiteArrayUtils::first($freightAllowanceCharge);

        if (false === $freightAllowanceCharge) {
            return null;
        }

        return $freightAllowanceCharge;
    }

    /**
     * @return null|FreightAllowanceCharge
     */
    public function lastFreightAllowanceCharge(): ?FreightAllowanceCharge
    {
        $freightAllowanceCharge = $this->freightAllowanceCharge ?? [];
        $freightAllowanceCharge = InvoiceSuiteArrayUtils::last($freightAllowanceCharge);

        if (false === $freightAllowanceCharge) {
            return null;
        }

        return $freightAllowanceCharge;
    }

    /**
     * @param  FreightAllowanceCharge $freightAllowanceCharge
     * @return static
     */
    public function addToFreightAllowanceCharge(
        FreightAllowanceCharge $freightAllowanceCharge
    ): static {
        $this->freightAllowanceCharge[] = $freightAllowanceCharge;

        return $this;
    }

    /**
     * @return FreightAllowanceCharge
     */
    public function addToFreightAllowanceChargeWithCreate(): FreightAllowanceCharge
    {
        $this->addToFreightAllowanceCharge($freightAllowanceCharge = new FreightAllowanceCharge());

        return $freightAllowanceCharge;
    }

    /**
     * @param  FreightAllowanceCharge $freightAllowanceCharge
     * @return static
     */
    public function addOnceToFreightAllowanceCharge(
        FreightAllowanceCharge $freightAllowanceCharge
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->freightAllowanceCharge)) {
            $this->freightAllowanceCharge = [];
        }

        $this->freightAllowanceCharge[0] = $freightAllowanceCharge;

        return $this;
    }

    /**
     * @return FreightAllowanceCharge
     */
    public function addOnceToFreightAllowanceChargeWithCreate(): FreightAllowanceCharge
    {
        if (!InvoiceSuiteArrayUtils::is($this->freightAllowanceCharge)) {
            $this->freightAllowanceCharge = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->freightAllowanceCharge)) {
            $this->addOnceToFreightAllowanceCharge(new FreightAllowanceCharge());
        }

        return $this->freightAllowanceCharge[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(FreightAllowanceCharge): mixed $callback
     * @return static
     */
    public function forEachFreightAllowanceCharge(
        callable $callback
    ): static {
        foreach ($this->freightAllowanceCharge ?? [] as $freightAllowanceCharge) {
            $callback($freightAllowanceCharge);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(FreightAllowanceCharge): mixed  $callback
     * @return array<array-key, FreightAllowanceCharge>
     */
    public function filterFreightAllowanceCharges(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->freightAllowanceCharge ?? [], $callback);
    }

    /**
     * @return null|array<AttachedTransportEquipment>
     */
    public function getAttachedTransportEquipment(): ?array
    {
        return $this->attachedTransportEquipment;
    }

    /**
     * @param  null|array<AttachedTransportEquipment> $attachedTransportEquipment
     * @return static
     */
    public function setAttachedTransportEquipment(
        ?array $attachedTransportEquipment = null
    ): static {
        $this->attachedTransportEquipment = $attachedTransportEquipment;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAttachedTransportEquipment(): static
    {
        $this->attachedTransportEquipment = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearAttachedTransportEquipment(): static
    {
        $this->attachedTransportEquipment = [];

        return $this;
    }

    /**
     * @return null|AttachedTransportEquipment
     */
    public function firstAttachedTransportEquipment(): ?AttachedTransportEquipment
    {
        $attachedTransportEquipment = $this->attachedTransportEquipment ?? [];
        $attachedTransportEquipment = InvoiceSuiteArrayUtils::first($attachedTransportEquipment);

        if (false === $attachedTransportEquipment) {
            return null;
        }

        return $attachedTransportEquipment;
    }

    /**
     * @return null|AttachedTransportEquipment
     */
    public function lastAttachedTransportEquipment(): ?AttachedTransportEquipment
    {
        $attachedTransportEquipment = $this->attachedTransportEquipment ?? [];
        $attachedTransportEquipment = InvoiceSuiteArrayUtils::last($attachedTransportEquipment);

        if (false === $attachedTransportEquipment) {
            return null;
        }

        return $attachedTransportEquipment;
    }

    /**
     * @param  AttachedTransportEquipment $attachedTransportEquipment
     * @return static
     */
    public function addToAttachedTransportEquipment(
        AttachedTransportEquipment $attachedTransportEquipment
    ): static {
        $this->attachedTransportEquipment[] = $attachedTransportEquipment;

        return $this;
    }

    /**
     * @return AttachedTransportEquipment
     */
    public function addToAttachedTransportEquipmentWithCreate(): AttachedTransportEquipment
    {
        $this->addToAttachedTransportEquipment($attachedTransportEquipment = new AttachedTransportEquipment());

        return $attachedTransportEquipment;
    }

    /**
     * @param  AttachedTransportEquipment $attachedTransportEquipment
     * @return static
     */
    public function addOnceToAttachedTransportEquipment(
        AttachedTransportEquipment $attachedTransportEquipment
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->attachedTransportEquipment)) {
            $this->attachedTransportEquipment = [];
        }

        $this->attachedTransportEquipment[0] = $attachedTransportEquipment;

        return $this;
    }

    /**
     * @return AttachedTransportEquipment
     */
    public function addOnceToAttachedTransportEquipmentWithCreate(): AttachedTransportEquipment
    {
        if (!InvoiceSuiteArrayUtils::is($this->attachedTransportEquipment)) {
            $this->attachedTransportEquipment = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->attachedTransportEquipment)) {
            $this->addOnceToAttachedTransportEquipment(new AttachedTransportEquipment());
        }

        return $this->attachedTransportEquipment[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(AttachedTransportEquipment): mixed $callback
     * @return static
     */
    public function forEachAttachedTransportEquipment(
        callable $callback
    ): static {
        foreach ($this->attachedTransportEquipment ?? [] as $attachedTransportEquipment) {
            $callback($attachedTransportEquipment);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(AttachedTransportEquipment): mixed  $callback
     * @return array<array-key, AttachedTransportEquipment>
     */
    public function filterAttachedTransportEquipment(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->attachedTransportEquipment ?? [], $callback);
    }

    /**
     * @return null|Delivery
     */
    public function getDelivery(): ?Delivery
    {
        return $this->delivery;
    }

    /**
     * @return Delivery
     */
    public function getDeliveryWithCreate(): Delivery
    {
        $this->delivery ??= new Delivery();

        return $this->delivery;
    }

    /**
     * @param  null|Delivery $delivery
     * @return static
     */
    public function setDelivery(
        ?Delivery $delivery = null
    ): static {
        $this->delivery = $delivery;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDelivery(): static
    {
        $this->delivery = null;

        return $this;
    }

    /**
     * @return null|Pickup
     */
    public function getPickup(): ?Pickup
    {
        return $this->pickup;
    }

    /**
     * @return Pickup
     */
    public function getPickupWithCreate(): Pickup
    {
        $this->pickup ??= new Pickup();

        return $this->pickup;
    }

    /**
     * @param  null|Pickup $pickup
     * @return static
     */
    public function setPickup(
        ?Pickup $pickup = null
    ): static {
        $this->pickup = $pickup;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPickup(): static
    {
        $this->pickup = null;

        return $this;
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
     * @return null|array<ContainedInTransportEquipment>
     */
    public function getContainedInTransportEquipment(): ?array
    {
        return $this->containedInTransportEquipment;
    }

    /**
     * @param  null|array<ContainedInTransportEquipment> $containedInTransportEquipment
     * @return static
     */
    public function setContainedInTransportEquipment(
        ?array $containedInTransportEquipment = null
    ): static {
        $this->containedInTransportEquipment = $containedInTransportEquipment;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetContainedInTransportEquipment(): static
    {
        $this->containedInTransportEquipment = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearContainedInTransportEquipment(): static
    {
        $this->containedInTransportEquipment = [];

        return $this;
    }

    /**
     * @return null|ContainedInTransportEquipment
     */
    public function firstContainedInTransportEquipment(): ?ContainedInTransportEquipment
    {
        $containedInTransportEquipment = $this->containedInTransportEquipment ?? [];
        $containedInTransportEquipment = InvoiceSuiteArrayUtils::first($containedInTransportEquipment);

        if (false === $containedInTransportEquipment) {
            return null;
        }

        return $containedInTransportEquipment;
    }

    /**
     * @return null|ContainedInTransportEquipment
     */
    public function lastContainedInTransportEquipment(): ?ContainedInTransportEquipment
    {
        $containedInTransportEquipment = $this->containedInTransportEquipment ?? [];
        $containedInTransportEquipment = InvoiceSuiteArrayUtils::last($containedInTransportEquipment);

        if (false === $containedInTransportEquipment) {
            return null;
        }

        return $containedInTransportEquipment;
    }

    /**
     * @param  ContainedInTransportEquipment $containedInTransportEquipment
     * @return static
     */
    public function addToContainedInTransportEquipment(
        ContainedInTransportEquipment $containedInTransportEquipment,
    ): static {
        $this->containedInTransportEquipment[] = $containedInTransportEquipment;

        return $this;
    }

    /**
     * @return ContainedInTransportEquipment
     */
    public function addToContainedInTransportEquipmentWithCreate(): ContainedInTransportEquipment
    {
        $this->addToContainedInTransportEquipment($containedInTransportEquipment = new ContainedInTransportEquipment());

        return $containedInTransportEquipment;
    }

    /**
     * @param  ContainedInTransportEquipment $containedInTransportEquipment
     * @return static
     */
    public function addOnceToContainedInTransportEquipment(
        ContainedInTransportEquipment $containedInTransportEquipment,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->containedInTransportEquipment)) {
            $this->containedInTransportEquipment = [];
        }

        $this->containedInTransportEquipment[0] = $containedInTransportEquipment;

        return $this;
    }

    /**
     * @return ContainedInTransportEquipment
     */
    public function addOnceToContainedInTransportEquipmentWithCreate(): ContainedInTransportEquipment
    {
        if (!InvoiceSuiteArrayUtils::is($this->containedInTransportEquipment)) {
            $this->containedInTransportEquipment = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->containedInTransportEquipment)) {
            $this->addOnceToContainedInTransportEquipment(new ContainedInTransportEquipment());
        }

        return $this->containedInTransportEquipment[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ContainedInTransportEquipment): mixed $callback
     * @return static
     */
    public function forEachContainedInTransportEquipment(
        callable $callback
    ): static {
        foreach ($this->containedInTransportEquipment ?? [] as $containedInTransportEquipment) {
            $callback($containedInTransportEquipment);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ContainedInTransportEquipment): mixed  $callback
     * @return array<array-key, ContainedInTransportEquipment>
     */
    public function filterContainedInTransportEquipment(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->containedInTransportEquipment ?? [], $callback);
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
}
