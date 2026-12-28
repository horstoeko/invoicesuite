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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AdditionalInformation;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\BrandName;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Description;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Keyword;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ModelName;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Name;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PackQuantity;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PackSizeNumeric;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL item aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class ItemType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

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
     * @var null|PackQuantity
     */
    #[JMS\Accessor(getter: 'getPackQuantity', setter: 'setPackQuantity')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PackQuantity')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PackQuantity')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $packQuantity;

    /**
     * @var null|PackSizeNumeric
     */
    #[JMS\Accessor(getter: 'getPackSizeNumeric', setter: 'setPackSizeNumeric')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PackSizeNumeric')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PackSizeNumeric')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $packSizeNumeric;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getCatalogueIndicator', setter: 'setCatalogueIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('CatalogueIndicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $catalogueIndicator;

    /**
     * @var null|Name
     */
    #[JMS\Accessor(getter: 'getName', setter: 'setName')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Name')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Name')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $name;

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
     * @var null|array<AdditionalInformation>
     */
    #[JMS\Accessor(getter: 'getAdditionalInformation', setter: 'setAdditionalInformation')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AdditionalInformation')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AdditionalInformation>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'AdditionalInformation', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $additionalInformation;

    /**
     * @var null|array<Keyword>
     */
    #[JMS\Accessor(getter: 'getKeyword', setter: 'setKeyword')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Keyword')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Keyword>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'Keyword', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $keyword;

    /**
     * @var null|array<BrandName>
     */
    #[JMS\Accessor(getter: 'getBrandName', setter: 'setBrandName')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('BrandName')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\BrandName>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'BrandName', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $brandName;

    /**
     * @var null|array<ModelName>
     */
    #[JMS\Accessor(getter: 'getModelName', setter: 'setModelName')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ModelName')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ModelName>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'ModelName', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $modelName;

    /**
     * @var null|BuyersItemIdentification
     */
    #[JMS\Accessor(getter: 'getBuyersItemIdentification', setter: 'setBuyersItemIdentification')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('BuyersItemIdentification')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\BuyersItemIdentification')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $buyersItemIdentification;

    /**
     * @var null|SellersItemIdentification
     */
    #[JMS\Accessor(getter: 'getSellersItemIdentification', setter: 'setSellersItemIdentification')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SellersItemIdentification')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\SellersItemIdentification')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $sellersItemIdentification;

    /**
     * @var null|array<ManufacturersItemIdentification>
     */
    #[JMS\Accessor(getter: 'getManufacturersItemIdentification', setter: 'setManufacturersItemIdentification')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ManufacturersItemIdentification')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ManufacturersItemIdentification>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ManufacturersItemIdentification', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $manufacturersItemIdentification;

    /**
     * @var null|StandardItemIdentification
     */
    #[JMS\Accessor(getter: 'getStandardItemIdentification', setter: 'setStandardItemIdentification')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('StandardItemIdentification')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\StandardItemIdentification')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $standardItemIdentification;

    /**
     * @var null|CatalogueItemIdentification
     */
    #[JMS\Accessor(getter: 'getCatalogueItemIdentification', setter: 'setCatalogueItemIdentification')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('CatalogueItemIdentification')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\CatalogueItemIdentification')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $catalogueItemIdentification;

    /**
     * @var null|array<AdditionalItemIdentification>
     */
    #[JMS\Accessor(getter: 'getAdditionalItemIdentification', setter: 'setAdditionalItemIdentification')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AdditionalItemIdentification')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\AdditionalItemIdentification>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'AdditionalItemIdentification', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $additionalItemIdentification;

    /**
     * @var null|CatalogueDocumentReference
     */
    #[JMS\Accessor(getter: 'getCatalogueDocumentReference', setter: 'setCatalogueDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('CatalogueDocumentReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\CatalogueDocumentReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $catalogueDocumentReference;

    /**
     * @var null|array<ItemSpecificationDocumentReference>
     */
    #[JMS\Accessor(getter: 'getItemSpecificationDocumentReference', setter: 'setItemSpecificationDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ItemSpecificationDocumentReference')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ItemSpecificationDocumentReference>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ItemSpecificationDocumentReference', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $itemSpecificationDocumentReference;

    /**
     * @var null|OriginCountry
     */
    #[JMS\Accessor(getter: 'getOriginCountry', setter: 'setOriginCountry')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('OriginCountry')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\OriginCountry')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $originCountry;

    /**
     * @var null|array<CommodityClassification>
     */
    #[JMS\Accessor(getter: 'getCommodityClassification', setter: 'setCommodityClassification')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('CommodityClassification')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\CommodityClassification>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'CommodityClassification', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $commodityClassification;

    /**
     * @var null|array<TransactionConditions>
     */
    #[JMS\Accessor(getter: 'getTransactionConditions', setter: 'setTransactionConditions')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TransactionConditions')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\TransactionConditions>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'TransactionConditions', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $transactionConditions;

    /**
     * @var null|array<HazardousItem>
     */
    #[JMS\Accessor(getter: 'getHazardousItem', setter: 'setHazardousItem')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('HazardousItem')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\HazardousItem>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'HazardousItem', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $hazardousItem;

    /**
     * @var null|array<ClassifiedTaxCategory>
     */
    #[JMS\Accessor(getter: 'getClassifiedTaxCategory', setter: 'setClassifiedTaxCategory')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ClassifiedTaxCategory')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ClassifiedTaxCategory>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ClassifiedTaxCategory', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $classifiedTaxCategory;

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
     * @var null|array<ManufacturerParty>
     */
    #[JMS\Accessor(getter: 'getManufacturerParty', setter: 'setManufacturerParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ManufacturerParty')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ManufacturerParty>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ManufacturerParty', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $manufacturerParty;

    /**
     * @var null|InformationContentProviderParty
     */
    #[JMS\Accessor(getter: 'getInformationContentProviderParty', setter: 'setInformationContentProviderParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('InformationContentProviderParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\InformationContentProviderParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $informationContentProviderParty;

    /**
     * @var null|array<OriginAddress>
     */
    #[JMS\Accessor(getter: 'getOriginAddress', setter: 'setOriginAddress')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('OriginAddress')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\OriginAddress>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'OriginAddress', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $originAddress;

    /**
     * @var null|array<ItemInstance>
     */
    #[JMS\Accessor(getter: 'getItemInstance', setter: 'setItemInstance')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ItemInstance')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ItemInstance>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ItemInstance', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $itemInstance;

    /**
     * @var null|array<Certificate>
     */
    #[JMS\Accessor(getter: 'getCertificate', setter: 'setCertificate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Certificate')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\Certificate>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'Certificate', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $certificate;

    /**
     * @var null|array<Dimension>
     */
    #[JMS\Accessor(getter: 'getDimension', setter: 'setDimension')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Dimension')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\Dimension>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'Dimension', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $dimension;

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
     * @return null|PackQuantity
     */
    public function getPackQuantity(): ?PackQuantity
    {
        return $this->packQuantity;
    }

    /**
     * @return PackQuantity
     */
    public function getPackQuantityWithCreate(): PackQuantity
    {
        $this->packQuantity ??= new PackQuantity();

        return $this->packQuantity;
    }

    /**
     * @param  null|PackQuantity $packQuantity
     * @return static
     */
    public function setPackQuantity(
        ?PackQuantity $packQuantity = null
    ): static {
        $this->packQuantity = $packQuantity;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPackQuantity(): static
    {
        $this->packQuantity = null;

        return $this;
    }

    /**
     * @return null|PackSizeNumeric
     */
    public function getPackSizeNumeric(): ?PackSizeNumeric
    {
        return $this->packSizeNumeric;
    }

    /**
     * @return PackSizeNumeric
     */
    public function getPackSizeNumericWithCreate(): PackSizeNumeric
    {
        $this->packSizeNumeric ??= new PackSizeNumeric();

        return $this->packSizeNumeric;
    }

    /**
     * @param  null|PackSizeNumeric $packSizeNumeric
     * @return static
     */
    public function setPackSizeNumeric(
        ?PackSizeNumeric $packSizeNumeric = null
    ): static {
        $this->packSizeNumeric = $packSizeNumeric;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPackSizeNumeric(): static
    {
        $this->packSizeNumeric = null;

        return $this;
    }

    /**
     * @return null|bool
     */
    public function getCatalogueIndicator(): ?bool
    {
        return $this->catalogueIndicator;
    }

    /**
     * @param  null|bool $catalogueIndicator
     * @return static
     */
    public function setCatalogueIndicator(
        ?bool $catalogueIndicator = null
    ): static {
        $this->catalogueIndicator = $catalogueIndicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCatalogueIndicator(): static
    {
        $this->catalogueIndicator = null;

        return $this;
    }

    /**
     * @return null|Name
     */
    public function getName(): ?Name
    {
        return $this->name;
    }

    /**
     * @return Name
     */
    public function getNameWithCreate(): Name
    {
        $this->name ??= new Name();

        return $this->name;
    }

    /**
     * @param  null|Name $name
     * @return static
     */
    public function setName(
        ?Name $name = null
    ): static {
        $this->name = $name;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetName(): static
    {
        $this->name = null;

        return $this;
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
     * @return null|array<AdditionalInformation>
     */
    public function getAdditionalInformation(): ?array
    {
        return $this->additionalInformation;
    }

    /**
     * @param  null|array<AdditionalInformation> $additionalInformation
     * @return static
     */
    public function setAdditionalInformation(
        ?array $additionalInformation = null
    ): static {
        $this->additionalInformation = $additionalInformation;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAdditionalInformation(): static
    {
        $this->additionalInformation = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearAdditionalInformation(): static
    {
        $this->additionalInformation = [];

        return $this;
    }

    /**
     * @return null|AdditionalInformation
     */
    public function firstAdditionalInformation(): ?AdditionalInformation
    {
        $additionalInformation = $this->additionalInformation ?? [];
        $additionalInformation = InvoiceSuiteArrayUtils::first($additionalInformation);

        if (false === $additionalInformation) {
            return null;
        }

        return $additionalInformation;
    }

    /**
     * @return null|AdditionalInformation
     */
    public function lastAdditionalInformation(): ?AdditionalInformation
    {
        $additionalInformation = $this->additionalInformation ?? [];
        $additionalInformation = InvoiceSuiteArrayUtils::last($additionalInformation);

        if (false === $additionalInformation) {
            return null;
        }

        return $additionalInformation;
    }

    /**
     * @param  AdditionalInformation $additionalInformation
     * @return static
     */
    public function addToAdditionalInformation(
        AdditionalInformation $additionalInformation
    ): static {
        $this->additionalInformation[] = $additionalInformation;

        return $this;
    }

    /**
     * @return AdditionalInformation
     */
    public function addToAdditionalInformationWithCreate(): AdditionalInformation
    {
        $this->addToAdditionalInformation($additionalInformation = new AdditionalInformation());

        return $additionalInformation;
    }

    /**
     * @param  AdditionalInformation $additionalInformation
     * @return static
     */
    public function addOnceToAdditionalInformation(
        AdditionalInformation $additionalInformation
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->additionalInformation)) {
            $this->additionalInformation = [];
        }

        $this->additionalInformation[0] = $additionalInformation;

        return $this;
    }

    /**
     * @return AdditionalInformation
     */
    public function addOnceToAdditionalInformationWithCreate(): AdditionalInformation
    {
        if (!InvoiceSuiteArrayUtils::is($this->additionalInformation)) {
            $this->additionalInformation = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->additionalInformation)) {
            $this->addOnceToAdditionalInformation(new AdditionalInformation());
        }

        return $this->additionalInformation[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(AdditionalInformation): mixed $callback
     * @return static
     */
    public function forEachAdditionalInformation(
        callable $callback
    ): static {
        foreach ($this->additionalInformation ?? [] as $additionalInformation) {
            $callback($additionalInformation);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(AdditionalInformation): mixed  $callback
     * @return array<array-key, AdditionalInformation>
     */
    public function filterAdditionalInformation(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->additionalInformation ?? [], $callback);
    }

    /**
     * @return null|array<Keyword>
     */
    public function getKeyword(): ?array
    {
        return $this->keyword;
    }

    /**
     * @param  null|array<Keyword> $keyword
     * @return static
     */
    public function setKeyword(
        ?array $keyword = null
    ): static {
        $this->keyword = $keyword;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetKeyword(): static
    {
        $this->keyword = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearKeyword(): static
    {
        $this->keyword = [];

        return $this;
    }

    /**
     * @return null|Keyword
     */
    public function firstKeyword(): ?Keyword
    {
        $keyword = $this->keyword ?? [];
        $keyword = InvoiceSuiteArrayUtils::first($keyword);

        if (false === $keyword) {
            return null;
        }

        return $keyword;
    }

    /**
     * @return null|Keyword
     */
    public function lastKeyword(): ?Keyword
    {
        $keyword = $this->keyword ?? [];
        $keyword = InvoiceSuiteArrayUtils::last($keyword);

        if (false === $keyword) {
            return null;
        }

        return $keyword;
    }

    /**
     * @param  Keyword $keyword
     * @return static
     */
    public function addToKeyword(
        Keyword $keyword
    ): static {
        $this->keyword[] = $keyword;

        return $this;
    }

    /**
     * @return Keyword
     */
    public function addToKeywordWithCreate(): Keyword
    {
        $this->addToKeyword($keyword = new Keyword());

        return $keyword;
    }

    /**
     * @param  Keyword $keyword
     * @return static
     */
    public function addOnceToKeyword(
        Keyword $keyword
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->keyword)) {
            $this->keyword = [];
        }

        $this->keyword[0] = $keyword;

        return $this;
    }

    /**
     * @return Keyword
     */
    public function addOnceToKeywordWithCreate(): Keyword
    {
        if (!InvoiceSuiteArrayUtils::is($this->keyword)) {
            $this->keyword = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->keyword)) {
            $this->addOnceToKeyword(new Keyword());
        }

        return $this->keyword[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Keyword): mixed $callback
     * @return static
     */
    public function forEachKeyword(
        callable $callback
    ): static {
        foreach ($this->keyword ?? [] as $keyword) {
            $callback($keyword);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Keyword): mixed  $callback
     * @return array<array-key, Keyword>
     */
    public function filterKeywords(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->keyword ?? [], $callback);
    }

    /**
     * @return null|array<BrandName>
     */
    public function getBrandName(): ?array
    {
        return $this->brandName;
    }

    /**
     * @param  null|array<BrandName> $brandName
     * @return static
     */
    public function setBrandName(
        ?array $brandName = null
    ): static {
        $this->brandName = $brandName;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetBrandName(): static
    {
        $this->brandName = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearBrandName(): static
    {
        $this->brandName = [];

        return $this;
    }

    /**
     * @return null|BrandName
     */
    public function firstBrandName(): ?BrandName
    {
        $brandName = $this->brandName ?? [];
        $brandName = InvoiceSuiteArrayUtils::first($brandName);

        if (false === $brandName) {
            return null;
        }

        return $brandName;
    }

    /**
     * @return null|BrandName
     */
    public function lastBrandName(): ?BrandName
    {
        $brandName = $this->brandName ?? [];
        $brandName = InvoiceSuiteArrayUtils::last($brandName);

        if (false === $brandName) {
            return null;
        }

        return $brandName;
    }

    /**
     * @param  BrandName $brandName
     * @return static
     */
    public function addToBrandName(
        BrandName $brandName
    ): static {
        $this->brandName[] = $brandName;

        return $this;
    }

    /**
     * @return BrandName
     */
    public function addToBrandNameWithCreate(): BrandName
    {
        $this->addToBrandName($brandName = new BrandName());

        return $brandName;
    }

    /**
     * @param  BrandName $brandName
     * @return static
     */
    public function addOnceToBrandName(
        BrandName $brandName
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->brandName)) {
            $this->brandName = [];
        }

        $this->brandName[0] = $brandName;

        return $this;
    }

    /**
     * @return BrandName
     */
    public function addOnceToBrandNameWithCreate(): BrandName
    {
        if (!InvoiceSuiteArrayUtils::is($this->brandName)) {
            $this->brandName = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->brandName)) {
            $this->addOnceToBrandName(new BrandName());
        }

        return $this->brandName[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(BrandName): mixed $callback
     * @return static
     */
    public function forEachBrandName(
        callable $callback
    ): static {
        foreach ($this->brandName ?? [] as $brandName) {
            $callback($brandName);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(BrandName): mixed  $callback
     * @return array<array-key, BrandName>
     */
    public function filterBrandNames(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->brandName ?? [], $callback);
    }

    /**
     * @return null|array<ModelName>
     */
    public function getModelName(): ?array
    {
        return $this->modelName;
    }

    /**
     * @param  null|array<ModelName> $modelName
     * @return static
     */
    public function setModelName(
        ?array $modelName = null
    ): static {
        $this->modelName = $modelName;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetModelName(): static
    {
        $this->modelName = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearModelName(): static
    {
        $this->modelName = [];

        return $this;
    }

    /**
     * @return null|ModelName
     */
    public function firstModelName(): ?ModelName
    {
        $modelName = $this->modelName ?? [];
        $modelName = InvoiceSuiteArrayUtils::first($modelName);

        if (false === $modelName) {
            return null;
        }

        return $modelName;
    }

    /**
     * @return null|ModelName
     */
    public function lastModelName(): ?ModelName
    {
        $modelName = $this->modelName ?? [];
        $modelName = InvoiceSuiteArrayUtils::last($modelName);

        if (false === $modelName) {
            return null;
        }

        return $modelName;
    }

    /**
     * @param  ModelName $modelName
     * @return static
     */
    public function addToModelName(
        ModelName $modelName
    ): static {
        $this->modelName[] = $modelName;

        return $this;
    }

    /**
     * @return ModelName
     */
    public function addToModelNameWithCreate(): ModelName
    {
        $this->addToModelName($modelName = new ModelName());

        return $modelName;
    }

    /**
     * @param  ModelName $modelName
     * @return static
     */
    public function addOnceToModelName(
        ModelName $modelName
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->modelName)) {
            $this->modelName = [];
        }

        $this->modelName[0] = $modelName;

        return $this;
    }

    /**
     * @return ModelName
     */
    public function addOnceToModelNameWithCreate(): ModelName
    {
        if (!InvoiceSuiteArrayUtils::is($this->modelName)) {
            $this->modelName = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->modelName)) {
            $this->addOnceToModelName(new ModelName());
        }

        return $this->modelName[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ModelName): mixed $callback
     * @return static
     */
    public function forEachModelName(
        callable $callback
    ): static {
        foreach ($this->modelName ?? [] as $modelName) {
            $callback($modelName);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ModelName): mixed  $callback
     * @return array<array-key, ModelName>
     */
    public function filterModelNames(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->modelName ?? [], $callback);
    }

    /**
     * @return null|BuyersItemIdentification
     */
    public function getBuyersItemIdentification(): ?BuyersItemIdentification
    {
        return $this->buyersItemIdentification;
    }

    /**
     * @return BuyersItemIdentification
     */
    public function getBuyersItemIdentificationWithCreate(): BuyersItemIdentification
    {
        $this->buyersItemIdentification ??= new BuyersItemIdentification();

        return $this->buyersItemIdentification;
    }

    /**
     * @param  null|BuyersItemIdentification $buyersItemIdentification
     * @return static
     */
    public function setBuyersItemIdentification(
        ?BuyersItemIdentification $buyersItemIdentification = null
    ): static {
        $this->buyersItemIdentification = $buyersItemIdentification;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetBuyersItemIdentification(): static
    {
        $this->buyersItemIdentification = null;

        return $this;
    }

    /**
     * @return null|SellersItemIdentification
     */
    public function getSellersItemIdentification(): ?SellersItemIdentification
    {
        return $this->sellersItemIdentification;
    }

    /**
     * @return SellersItemIdentification
     */
    public function getSellersItemIdentificationWithCreate(): SellersItemIdentification
    {
        $this->sellersItemIdentification ??= new SellersItemIdentification();

        return $this->sellersItemIdentification;
    }

    /**
     * @param  null|SellersItemIdentification $sellersItemIdentification
     * @return static
     */
    public function setSellersItemIdentification(
        ?SellersItemIdentification $sellersItemIdentification = null
    ): static {
        $this->sellersItemIdentification = $sellersItemIdentification;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSellersItemIdentification(): static
    {
        $this->sellersItemIdentification = null;

        return $this;
    }

    /**
     * @return null|array<ManufacturersItemIdentification>
     */
    public function getManufacturersItemIdentification(): ?array
    {
        return $this->manufacturersItemIdentification;
    }

    /**
     * @param  null|array<ManufacturersItemIdentification> $manufacturersItemIdentification
     * @return static
     */
    public function setManufacturersItemIdentification(
        ?array $manufacturersItemIdentification = null
    ): static {
        $this->manufacturersItemIdentification = $manufacturersItemIdentification;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetManufacturersItemIdentification(): static
    {
        $this->manufacturersItemIdentification = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearManufacturersItemIdentification(): static
    {
        $this->manufacturersItemIdentification = [];

        return $this;
    }

    /**
     * @return null|ManufacturersItemIdentification
     */
    public function firstManufacturersItemIdentification(): ?ManufacturersItemIdentification
    {
        $manufacturersItemIdentification = $this->manufacturersItemIdentification ?? [];
        $manufacturersItemIdentification = InvoiceSuiteArrayUtils::first($manufacturersItemIdentification);

        if (false === $manufacturersItemIdentification) {
            return null;
        }

        return $manufacturersItemIdentification;
    }

    /**
     * @return null|ManufacturersItemIdentification
     */
    public function lastManufacturersItemIdentification(): ?ManufacturersItemIdentification
    {
        $manufacturersItemIdentification = $this->manufacturersItemIdentification ?? [];
        $manufacturersItemIdentification = InvoiceSuiteArrayUtils::last($manufacturersItemIdentification);

        if (false === $manufacturersItemIdentification) {
            return null;
        }

        return $manufacturersItemIdentification;
    }

    /**
     * @param  ManufacturersItemIdentification $manufacturersItemIdentification
     * @return static
     */
    public function addToManufacturersItemIdentification(
        ManufacturersItemIdentification $manufacturersItemIdentification,
    ): static {
        $this->manufacturersItemIdentification[] = $manufacturersItemIdentification;

        return $this;
    }

    /**
     * @return ManufacturersItemIdentification
     */
    public function addToManufacturersItemIdentificationWithCreate(): ManufacturersItemIdentification
    {
        $this->addToManufacturersItemIdentification($manufacturersItemIdentification = new ManufacturersItemIdentification());

        return $manufacturersItemIdentification;
    }

    /**
     * @param  ManufacturersItemIdentification $manufacturersItemIdentification
     * @return static
     */
    public function addOnceToManufacturersItemIdentification(
        ManufacturersItemIdentification $manufacturersItemIdentification,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->manufacturersItemIdentification)) {
            $this->manufacturersItemIdentification = [];
        }

        $this->manufacturersItemIdentification[0] = $manufacturersItemIdentification;

        return $this;
    }

    /**
     * @return ManufacturersItemIdentification
     */
    public function addOnceToManufacturersItemIdentificationWithCreate(): ManufacturersItemIdentification
    {
        if (!InvoiceSuiteArrayUtils::is($this->manufacturersItemIdentification)) {
            $this->manufacturersItemIdentification = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->manufacturersItemIdentification)) {
            $this->addOnceToManufacturersItemIdentification(new ManufacturersItemIdentification());
        }

        return $this->manufacturersItemIdentification[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ManufacturersItemIdentification): mixed $callback
     * @return static
     */
    public function forEachManufacturersItemIdentification(
        callable $callback
    ): static {
        foreach ($this->manufacturersItemIdentification ?? [] as $manufacturersItemIdentification) {
            $callback($manufacturersItemIdentification);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ManufacturersItemIdentification): mixed  $callback
     * @return array<array-key, ManufacturersItemIdentification>
     */
    public function filterManufacturersItemIdentifications(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->manufacturersItemIdentification ?? [], $callback);
    }

    /**
     * @return null|StandardItemIdentification
     */
    public function getStandardItemIdentification(): ?StandardItemIdentification
    {
        return $this->standardItemIdentification;
    }

    /**
     * @return StandardItemIdentification
     */
    public function getStandardItemIdentificationWithCreate(): StandardItemIdentification
    {
        $this->standardItemIdentification ??= new StandardItemIdentification();

        return $this->standardItemIdentification;
    }

    /**
     * @param  null|StandardItemIdentification $standardItemIdentification
     * @return static
     */
    public function setStandardItemIdentification(
        ?StandardItemIdentification $standardItemIdentification = null,
    ): static {
        $this->standardItemIdentification = $standardItemIdentification;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetStandardItemIdentification(): static
    {
        $this->standardItemIdentification = null;

        return $this;
    }

    /**
     * @return null|CatalogueItemIdentification
     */
    public function getCatalogueItemIdentification(): ?CatalogueItemIdentification
    {
        return $this->catalogueItemIdentification;
    }

    /**
     * @return CatalogueItemIdentification
     */
    public function getCatalogueItemIdentificationWithCreate(): CatalogueItemIdentification
    {
        $this->catalogueItemIdentification ??= new CatalogueItemIdentification();

        return $this->catalogueItemIdentification;
    }

    /**
     * @param  null|CatalogueItemIdentification $catalogueItemIdentification
     * @return static
     */
    public function setCatalogueItemIdentification(
        ?CatalogueItemIdentification $catalogueItemIdentification = null,
    ): static {
        $this->catalogueItemIdentification = $catalogueItemIdentification;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCatalogueItemIdentification(): static
    {
        $this->catalogueItemIdentification = null;

        return $this;
    }

    /**
     * @return null|array<AdditionalItemIdentification>
     */
    public function getAdditionalItemIdentification(): ?array
    {
        return $this->additionalItemIdentification;
    }

    /**
     * @param  null|array<AdditionalItemIdentification> $additionalItemIdentification
     * @return static
     */
    public function setAdditionalItemIdentification(
        ?array $additionalItemIdentification = null
    ): static {
        $this->additionalItemIdentification = $additionalItemIdentification;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAdditionalItemIdentification(): static
    {
        $this->additionalItemIdentification = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearAdditionalItemIdentification(): static
    {
        $this->additionalItemIdentification = [];

        return $this;
    }

    /**
     * @return null|AdditionalItemIdentification
     */
    public function firstAdditionalItemIdentification(): ?AdditionalItemIdentification
    {
        $additionalItemIdentification = $this->additionalItemIdentification ?? [];
        $additionalItemIdentification = InvoiceSuiteArrayUtils::first($additionalItemIdentification);

        if (false === $additionalItemIdentification) {
            return null;
        }

        return $additionalItemIdentification;
    }

    /**
     * @return null|AdditionalItemIdentification
     */
    public function lastAdditionalItemIdentification(): ?AdditionalItemIdentification
    {
        $additionalItemIdentification = $this->additionalItemIdentification ?? [];
        $additionalItemIdentification = InvoiceSuiteArrayUtils::last($additionalItemIdentification);

        if (false === $additionalItemIdentification) {
            return null;
        }

        return $additionalItemIdentification;
    }

    /**
     * @param  AdditionalItemIdentification $additionalItemIdentification
     * @return static
     */
    public function addToAdditionalItemIdentification(
        AdditionalItemIdentification $additionalItemIdentification,
    ): static {
        $this->additionalItemIdentification[] = $additionalItemIdentification;

        return $this;
    }

    /**
     * @return AdditionalItemIdentification
     */
    public function addToAdditionalItemIdentificationWithCreate(): AdditionalItemIdentification
    {
        $this->addToAdditionalItemIdentification($additionalItemIdentification = new AdditionalItemIdentification());

        return $additionalItemIdentification;
    }

    /**
     * @param  AdditionalItemIdentification $additionalItemIdentification
     * @return static
     */
    public function addOnceToAdditionalItemIdentification(
        AdditionalItemIdentification $additionalItemIdentification,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->additionalItemIdentification)) {
            $this->additionalItemIdentification = [];
        }

        $this->additionalItemIdentification[0] = $additionalItemIdentification;

        return $this;
    }

    /**
     * @return AdditionalItemIdentification
     */
    public function addOnceToAdditionalItemIdentificationWithCreate(): AdditionalItemIdentification
    {
        if (!InvoiceSuiteArrayUtils::is($this->additionalItemIdentification)) {
            $this->additionalItemIdentification = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->additionalItemIdentification)) {
            $this->addOnceToAdditionalItemIdentification(new AdditionalItemIdentification());
        }

        return $this->additionalItemIdentification[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(AdditionalItemIdentification): mixed $callback
     * @return static
     */
    public function forEachAdditionalItemIdentification(
        callable $callback
    ): static {
        foreach ($this->additionalItemIdentification ?? [] as $additionalItemIdentification) {
            $callback($additionalItemIdentification);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(AdditionalItemIdentification): mixed  $callback
     * @return array<array-key, AdditionalItemIdentification>
     */
    public function filterAdditionalItemIdentifications(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->additionalItemIdentification ?? [], $callback);
    }

    /**
     * @return null|CatalogueDocumentReference
     */
    public function getCatalogueDocumentReference(): ?CatalogueDocumentReference
    {
        return $this->catalogueDocumentReference;
    }

    /**
     * @return CatalogueDocumentReference
     */
    public function getCatalogueDocumentReferenceWithCreate(): CatalogueDocumentReference
    {
        $this->catalogueDocumentReference ??= new CatalogueDocumentReference();

        return $this->catalogueDocumentReference;
    }

    /**
     * @param  null|CatalogueDocumentReference $catalogueDocumentReference
     * @return static
     */
    public function setCatalogueDocumentReference(
        ?CatalogueDocumentReference $catalogueDocumentReference = null,
    ): static {
        $this->catalogueDocumentReference = $catalogueDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCatalogueDocumentReference(): static
    {
        $this->catalogueDocumentReference = null;

        return $this;
    }

    /**
     * @return null|array<ItemSpecificationDocumentReference>
     */
    public function getItemSpecificationDocumentReference(): ?array
    {
        return $this->itemSpecificationDocumentReference;
    }

    /**
     * @param  null|array<ItemSpecificationDocumentReference> $itemSpecificationDocumentReference
     * @return static
     */
    public function setItemSpecificationDocumentReference(
        ?array $itemSpecificationDocumentReference = null
    ): static {
        $this->itemSpecificationDocumentReference = $itemSpecificationDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetItemSpecificationDocumentReference(): static
    {
        $this->itemSpecificationDocumentReference = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearItemSpecificationDocumentReference(): static
    {
        $this->itemSpecificationDocumentReference = [];

        return $this;
    }

    /**
     * @return null|ItemSpecificationDocumentReference
     */
    public function firstItemSpecificationDocumentReference(): ?ItemSpecificationDocumentReference
    {
        $itemSpecificationDocumentReference = $this->itemSpecificationDocumentReference ?? [];
        $itemSpecificationDocumentReference = InvoiceSuiteArrayUtils::first($itemSpecificationDocumentReference);

        if (false === $itemSpecificationDocumentReference) {
            return null;
        }

        return $itemSpecificationDocumentReference;
    }

    /**
     * @return null|ItemSpecificationDocumentReference
     */
    public function lastItemSpecificationDocumentReference(): ?ItemSpecificationDocumentReference
    {
        $itemSpecificationDocumentReference = $this->itemSpecificationDocumentReference ?? [];
        $itemSpecificationDocumentReference = InvoiceSuiteArrayUtils::last($itemSpecificationDocumentReference);

        if (false === $itemSpecificationDocumentReference) {
            return null;
        }

        return $itemSpecificationDocumentReference;
    }

    /**
     * @param  ItemSpecificationDocumentReference $itemSpecificationDocumentReference
     * @return static
     */
    public function addToItemSpecificationDocumentReference(
        ItemSpecificationDocumentReference $itemSpecificationDocumentReference,
    ): static {
        $this->itemSpecificationDocumentReference[] = $itemSpecificationDocumentReference;

        return $this;
    }

    /**
     * @return ItemSpecificationDocumentReference
     */
    public function addToItemSpecificationDocumentReferenceWithCreate(): ItemSpecificationDocumentReference
    {
        $this->addToItemSpecificationDocumentReference($itemSpecificationDocumentReference = new ItemSpecificationDocumentReference());

        return $itemSpecificationDocumentReference;
    }

    /**
     * @param  ItemSpecificationDocumentReference $itemSpecificationDocumentReference
     * @return static
     */
    public function addOnceToItemSpecificationDocumentReference(
        ItemSpecificationDocumentReference $itemSpecificationDocumentReference,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->itemSpecificationDocumentReference)) {
            $this->itemSpecificationDocumentReference = [];
        }

        $this->itemSpecificationDocumentReference[0] = $itemSpecificationDocumentReference;

        return $this;
    }

    /**
     * @return ItemSpecificationDocumentReference
     */
    public function addOnceToItemSpecificationDocumentReferenceWithCreate(): ItemSpecificationDocumentReference
    {
        if (!InvoiceSuiteArrayUtils::is($this->itemSpecificationDocumentReference)) {
            $this->itemSpecificationDocumentReference = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->itemSpecificationDocumentReference)) {
            $this->addOnceToItemSpecificationDocumentReference(new ItemSpecificationDocumentReference());
        }

        return $this->itemSpecificationDocumentReference[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ItemSpecificationDocumentReference): mixed $callback
     * @return static
     */
    public function forEachItemSpecificationDocumentReference(
        callable $callback
    ): static {
        foreach ($this->itemSpecificationDocumentReference ?? [] as $itemSpecificationDocumentReference) {
            $callback($itemSpecificationDocumentReference);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ItemSpecificationDocumentReference): mixed  $callback
     * @return array<array-key, ItemSpecificationDocumentReference>
     */
    public function filterItemSpecificationDocumentReferences(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->itemSpecificationDocumentReference ?? [], $callback);
    }

    /**
     * @return null|OriginCountry
     */
    public function getOriginCountry(): ?OriginCountry
    {
        return $this->originCountry;
    }

    /**
     * @return OriginCountry
     */
    public function getOriginCountryWithCreate(): OriginCountry
    {
        $this->originCountry ??= new OriginCountry();

        return $this->originCountry;
    }

    /**
     * @param  null|OriginCountry $originCountry
     * @return static
     */
    public function setOriginCountry(
        ?OriginCountry $originCountry = null
    ): static {
        $this->originCountry = $originCountry;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetOriginCountry(): static
    {
        $this->originCountry = null;

        return $this;
    }

    /**
     * @return null|array<CommodityClassification>
     */
    public function getCommodityClassification(): ?array
    {
        return $this->commodityClassification;
    }

    /**
     * @param  null|array<CommodityClassification> $commodityClassification
     * @return static
     */
    public function setCommodityClassification(
        ?array $commodityClassification = null
    ): static {
        $this->commodityClassification = $commodityClassification;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCommodityClassification(): static
    {
        $this->commodityClassification = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearCommodityClassification(): static
    {
        $this->commodityClassification = [];

        return $this;
    }

    /**
     * @return null|CommodityClassification
     */
    public function firstCommodityClassification(): ?CommodityClassification
    {
        $commodityClassification = $this->commodityClassification ?? [];
        $commodityClassification = InvoiceSuiteArrayUtils::first($commodityClassification);

        if (false === $commodityClassification) {
            return null;
        }

        return $commodityClassification;
    }

    /**
     * @return null|CommodityClassification
     */
    public function lastCommodityClassification(): ?CommodityClassification
    {
        $commodityClassification = $this->commodityClassification ?? [];
        $commodityClassification = InvoiceSuiteArrayUtils::last($commodityClassification);

        if (false === $commodityClassification) {
            return null;
        }

        return $commodityClassification;
    }

    /**
     * @param  CommodityClassification $commodityClassification
     * @return static
     */
    public function addToCommodityClassification(
        CommodityClassification $commodityClassification
    ): static {
        $this->commodityClassification[] = $commodityClassification;

        return $this;
    }

    /**
     * @return CommodityClassification
     */
    public function addToCommodityClassificationWithCreate(): CommodityClassification
    {
        $this->addToCommodityClassification($commodityClassification = new CommodityClassification());

        return $commodityClassification;
    }

    /**
     * @param  CommodityClassification $commodityClassification
     * @return static
     */
    public function addOnceToCommodityClassification(
        CommodityClassification $commodityClassification
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->commodityClassification)) {
            $this->commodityClassification = [];
        }

        $this->commodityClassification[0] = $commodityClassification;

        return $this;
    }

    /**
     * @return CommodityClassification
     */
    public function addOnceToCommodityClassificationWithCreate(): CommodityClassification
    {
        if (!InvoiceSuiteArrayUtils::is($this->commodityClassification)) {
            $this->commodityClassification = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->commodityClassification)) {
            $this->addOnceToCommodityClassification(new CommodityClassification());
        }

        return $this->commodityClassification[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(CommodityClassification): mixed $callback
     * @return static
     */
    public function forEachCommodityClassification(
        callable $callback
    ): static {
        foreach ($this->commodityClassification ?? [] as $commodityClassification) {
            $callback($commodityClassification);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(CommodityClassification): mixed  $callback
     * @return array<array-key, CommodityClassification>
     */
    public function filterCommodityClassifications(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->commodityClassification ?? [], $callback);
    }

    /**
     * @return null|array<TransactionConditions>
     */
    public function getTransactionConditions(): ?array
    {
        return $this->transactionConditions;
    }

    /**
     * @param  null|array<TransactionConditions> $transactionConditions
     * @return static
     */
    public function setTransactionConditions(
        ?array $transactionConditions = null
    ): static {
        $this->transactionConditions = $transactionConditions;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTransactionConditions(): static
    {
        $this->transactionConditions = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearTransactionConditions(): static
    {
        $this->transactionConditions = [];

        return $this;
    }

    /**
     * @return null|TransactionConditions
     */
    public function firstTransactionConditions(): ?TransactionConditions
    {
        $transactionConditions = $this->transactionConditions ?? [];
        $transactionConditions = InvoiceSuiteArrayUtils::first($transactionConditions);

        if (false === $transactionConditions) {
            return null;
        }

        return $transactionConditions;
    }

    /**
     * @return null|TransactionConditions
     */
    public function lastTransactionConditions(): ?TransactionConditions
    {
        $transactionConditions = $this->transactionConditions ?? [];
        $transactionConditions = InvoiceSuiteArrayUtils::last($transactionConditions);

        if (false === $transactionConditions) {
            return null;
        }

        return $transactionConditions;
    }

    /**
     * @param  TransactionConditions $transactionConditions
     * @return static
     */
    public function addToTransactionConditions(
        TransactionConditions $transactionConditions
    ): static {
        $this->transactionConditions[] = $transactionConditions;

        return $this;
    }

    /**
     * @return TransactionConditions
     */
    public function addToTransactionConditionsWithCreate(): TransactionConditions
    {
        $this->addToTransactionConditions($transactionConditions = new TransactionConditions());

        return $transactionConditions;
    }

    /**
     * @param  TransactionConditions $transactionConditions
     * @return static
     */
    public function addOnceToTransactionConditions(
        TransactionConditions $transactionConditions
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->transactionConditions)) {
            $this->transactionConditions = [];
        }

        $this->transactionConditions[0] = $transactionConditions;

        return $this;
    }

    /**
     * @return TransactionConditions
     */
    public function addOnceToTransactionConditionsWithCreate(): TransactionConditions
    {
        if (!InvoiceSuiteArrayUtils::is($this->transactionConditions)) {
            $this->transactionConditions = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->transactionConditions)) {
            $this->addOnceToTransactionConditions(new TransactionConditions());
        }

        return $this->transactionConditions[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TransactionConditions): mixed $callback
     * @return static
     */
    public function forEachTransactionConditions(
        callable $callback
    ): static {
        foreach ($this->transactionConditions ?? [] as $transactionCondition) {
            $callback($transactionCondition);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TransactionConditions): mixed  $callback
     * @return array<array-key, TransactionConditions>
     */
    public function filterTransactionConditions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->transactionConditions ?? [], $callback);
    }

    /**
     * @return null|array<HazardousItem>
     */
    public function getHazardousItem(): ?array
    {
        return $this->hazardousItem;
    }

    /**
     * @param  null|array<HazardousItem> $hazardousItem
     * @return static
     */
    public function setHazardousItem(
        ?array $hazardousItem = null
    ): static {
        $this->hazardousItem = $hazardousItem;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetHazardousItem(): static
    {
        $this->hazardousItem = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearHazardousItem(): static
    {
        $this->hazardousItem = [];

        return $this;
    }

    /**
     * @return null|HazardousItem
     */
    public function firstHazardousItem(): ?HazardousItem
    {
        $hazardousItem = $this->hazardousItem ?? [];
        $hazardousItem = InvoiceSuiteArrayUtils::first($hazardousItem);

        if (false === $hazardousItem) {
            return null;
        }

        return $hazardousItem;
    }

    /**
     * @return null|HazardousItem
     */
    public function lastHazardousItem(): ?HazardousItem
    {
        $hazardousItem = $this->hazardousItem ?? [];
        $hazardousItem = InvoiceSuiteArrayUtils::last($hazardousItem);

        if (false === $hazardousItem) {
            return null;
        }

        return $hazardousItem;
    }

    /**
     * @param  HazardousItem $hazardousItem
     * @return static
     */
    public function addToHazardousItem(
        HazardousItem $hazardousItem
    ): static {
        $this->hazardousItem[] = $hazardousItem;

        return $this;
    }

    /**
     * @return HazardousItem
     */
    public function addToHazardousItemWithCreate(): HazardousItem
    {
        $this->addToHazardousItem($hazardousItem = new HazardousItem());

        return $hazardousItem;
    }

    /**
     * @param  HazardousItem $hazardousItem
     * @return static
     */
    public function addOnceToHazardousItem(
        HazardousItem $hazardousItem
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->hazardousItem)) {
            $this->hazardousItem = [];
        }

        $this->hazardousItem[0] = $hazardousItem;

        return $this;
    }

    /**
     * @return HazardousItem
     */
    public function addOnceToHazardousItemWithCreate(): HazardousItem
    {
        if (!InvoiceSuiteArrayUtils::is($this->hazardousItem)) {
            $this->hazardousItem = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->hazardousItem)) {
            $this->addOnceToHazardousItem(new HazardousItem());
        }

        return $this->hazardousItem[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(HazardousItem): mixed $callback
     * @return static
     */
    public function forEachHazardousItem(
        callable $callback
    ): static {
        foreach ($this->hazardousItem ?? [] as $hazardousItem) {
            $callback($hazardousItem);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(HazardousItem): mixed  $callback
     * @return array<array-key, HazardousItem>
     */
    public function filterHazardousItems(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->hazardousItem ?? [], $callback);
    }

    /**
     * @return null|array<ClassifiedTaxCategory>
     */
    public function getClassifiedTaxCategory(): ?array
    {
        return $this->classifiedTaxCategory;
    }

    /**
     * @param  null|array<ClassifiedTaxCategory> $classifiedTaxCategory
     * @return static
     */
    public function setClassifiedTaxCategory(
        ?array $classifiedTaxCategory = null
    ): static {
        $this->classifiedTaxCategory = $classifiedTaxCategory;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetClassifiedTaxCategory(): static
    {
        $this->classifiedTaxCategory = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearClassifiedTaxCategory(): static
    {
        $this->classifiedTaxCategory = [];

        return $this;
    }

    /**
     * @return null|ClassifiedTaxCategory
     */
    public function firstClassifiedTaxCategory(): ?ClassifiedTaxCategory
    {
        $classifiedTaxCategory = $this->classifiedTaxCategory ?? [];
        $classifiedTaxCategory = InvoiceSuiteArrayUtils::first($classifiedTaxCategory);

        if (false === $classifiedTaxCategory) {
            return null;
        }

        return $classifiedTaxCategory;
    }

    /**
     * @return null|ClassifiedTaxCategory
     */
    public function lastClassifiedTaxCategory(): ?ClassifiedTaxCategory
    {
        $classifiedTaxCategory = $this->classifiedTaxCategory ?? [];
        $classifiedTaxCategory = InvoiceSuiteArrayUtils::last($classifiedTaxCategory);

        if (false === $classifiedTaxCategory) {
            return null;
        }

        return $classifiedTaxCategory;
    }

    /**
     * @param  ClassifiedTaxCategory $classifiedTaxCategory
     * @return static
     */
    public function addToClassifiedTaxCategory(
        ClassifiedTaxCategory $classifiedTaxCategory
    ): static {
        $this->classifiedTaxCategory[] = $classifiedTaxCategory;

        return $this;
    }

    /**
     * @return ClassifiedTaxCategory
     */
    public function addToClassifiedTaxCategoryWithCreate(): ClassifiedTaxCategory
    {
        $this->addToClassifiedTaxCategory($classifiedTaxCategory = new ClassifiedTaxCategory());

        return $classifiedTaxCategory;
    }

    /**
     * @param  ClassifiedTaxCategory $classifiedTaxCategory
     * @return static
     */
    public function addOnceToClassifiedTaxCategory(
        ClassifiedTaxCategory $classifiedTaxCategory
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->classifiedTaxCategory)) {
            $this->classifiedTaxCategory = [];
        }

        $this->classifiedTaxCategory[0] = $classifiedTaxCategory;

        return $this;
    }

    /**
     * @return ClassifiedTaxCategory
     */
    public function addOnceToClassifiedTaxCategoryWithCreate(): ClassifiedTaxCategory
    {
        if (!InvoiceSuiteArrayUtils::is($this->classifiedTaxCategory)) {
            $this->classifiedTaxCategory = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->classifiedTaxCategory)) {
            $this->addOnceToClassifiedTaxCategory(new ClassifiedTaxCategory());
        }

        return $this->classifiedTaxCategory[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ClassifiedTaxCategory): mixed $callback
     * @return static
     */
    public function forEachClassifiedTaxCategory(
        callable $callback
    ): static {
        foreach ($this->classifiedTaxCategory ?? [] as $classifiedTaxCategory) {
            $callback($classifiedTaxCategory);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ClassifiedTaxCategory): mixed  $callback
     * @return array<array-key, ClassifiedTaxCategory>
     */
    public function filterClassifiedTaxCategories(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->classifiedTaxCategory ?? [], $callback);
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

    /**
     * @return null|array<ManufacturerParty>
     */
    public function getManufacturerParty(): ?array
    {
        return $this->manufacturerParty;
    }

    /**
     * @param  null|array<ManufacturerParty> $manufacturerParty
     * @return static
     */
    public function setManufacturerParty(
        ?array $manufacturerParty = null
    ): static {
        $this->manufacturerParty = $manufacturerParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetManufacturerParty(): static
    {
        $this->manufacturerParty = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearManufacturerParty(): static
    {
        $this->manufacturerParty = [];

        return $this;
    }

    /**
     * @return null|ManufacturerParty
     */
    public function firstManufacturerParty(): ?ManufacturerParty
    {
        $manufacturerParty = $this->manufacturerParty ?? [];
        $manufacturerParty = InvoiceSuiteArrayUtils::first($manufacturerParty);

        if (false === $manufacturerParty) {
            return null;
        }

        return $manufacturerParty;
    }

    /**
     * @return null|ManufacturerParty
     */
    public function lastManufacturerParty(): ?ManufacturerParty
    {
        $manufacturerParty = $this->manufacturerParty ?? [];
        $manufacturerParty = InvoiceSuiteArrayUtils::last($manufacturerParty);

        if (false === $manufacturerParty) {
            return null;
        }

        return $manufacturerParty;
    }

    /**
     * @param  ManufacturerParty $manufacturerParty
     * @return static
     */
    public function addToManufacturerParty(
        ManufacturerParty $manufacturerParty
    ): static {
        $this->manufacturerParty[] = $manufacturerParty;

        return $this;
    }

    /**
     * @return ManufacturerParty
     */
    public function addToManufacturerPartyWithCreate(): ManufacturerParty
    {
        $this->addToManufacturerParty($manufacturerParty = new ManufacturerParty());

        return $manufacturerParty;
    }

    /**
     * @param  ManufacturerParty $manufacturerParty
     * @return static
     */
    public function addOnceToManufacturerParty(
        ManufacturerParty $manufacturerParty
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->manufacturerParty)) {
            $this->manufacturerParty = [];
        }

        $this->manufacturerParty[0] = $manufacturerParty;

        return $this;
    }

    /**
     * @return ManufacturerParty
     */
    public function addOnceToManufacturerPartyWithCreate(): ManufacturerParty
    {
        if (!InvoiceSuiteArrayUtils::is($this->manufacturerParty)) {
            $this->manufacturerParty = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->manufacturerParty)) {
            $this->addOnceToManufacturerParty(new ManufacturerParty());
        }

        return $this->manufacturerParty[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ManufacturerParty): mixed $callback
     * @return static
     */
    public function forEachManufacturerParty(
        callable $callback
    ): static {
        foreach ($this->manufacturerParty ?? [] as $manufacturerParty) {
            $callback($manufacturerParty);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ManufacturerParty): mixed  $callback
     * @return array<array-key, ManufacturerParty>
     */
    public function filterManufacturerParties(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->manufacturerParty ?? [], $callback);
    }

    /**
     * @return null|InformationContentProviderParty
     */
    public function getInformationContentProviderParty(): ?InformationContentProviderParty
    {
        return $this->informationContentProviderParty;
    }

    /**
     * @return InformationContentProviderParty
     */
    public function getInformationContentProviderPartyWithCreate(): InformationContentProviderParty
    {
        $this->informationContentProviderParty ??= new InformationContentProviderParty();

        return $this->informationContentProviderParty;
    }

    /**
     * @param  null|InformationContentProviderParty $informationContentProviderParty
     * @return static
     */
    public function setInformationContentProviderParty(
        ?InformationContentProviderParty $informationContentProviderParty = null,
    ): static {
        $this->informationContentProviderParty = $informationContentProviderParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetInformationContentProviderParty(): static
    {
        $this->informationContentProviderParty = null;

        return $this;
    }

    /**
     * @return null|array<OriginAddress>
     */
    public function getOriginAddress(): ?array
    {
        return $this->originAddress;
    }

    /**
     * @param  null|array<OriginAddress> $originAddress
     * @return static
     */
    public function setOriginAddress(
        ?array $originAddress = null
    ): static {
        $this->originAddress = $originAddress;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetOriginAddress(): static
    {
        $this->originAddress = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearOriginAddress(): static
    {
        $this->originAddress = [];

        return $this;
    }

    /**
     * @return null|OriginAddress
     */
    public function firstOriginAddress(): ?OriginAddress
    {
        $originAddress = $this->originAddress ?? [];
        $originAddress = InvoiceSuiteArrayUtils::first($originAddress);

        if (false === $originAddress) {
            return null;
        }

        return $originAddress;
    }

    /**
     * @return null|OriginAddress
     */
    public function lastOriginAddress(): ?OriginAddress
    {
        $originAddress = $this->originAddress ?? [];
        $originAddress = InvoiceSuiteArrayUtils::last($originAddress);

        if (false === $originAddress) {
            return null;
        }

        return $originAddress;
    }

    /**
     * @param  OriginAddress $originAddress
     * @return static
     */
    public function addToOriginAddress(
        OriginAddress $originAddress
    ): static {
        $this->originAddress[] = $originAddress;

        return $this;
    }

    /**
     * @return OriginAddress
     */
    public function addToOriginAddressWithCreate(): OriginAddress
    {
        $this->addToOriginAddress($originAddress = new OriginAddress());

        return $originAddress;
    }

    /**
     * @param  OriginAddress $originAddress
     * @return static
     */
    public function addOnceToOriginAddress(
        OriginAddress $originAddress
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->originAddress)) {
            $this->originAddress = [];
        }

        $this->originAddress[0] = $originAddress;

        return $this;
    }

    /**
     * @return OriginAddress
     */
    public function addOnceToOriginAddressWithCreate(): OriginAddress
    {
        if (!InvoiceSuiteArrayUtils::is($this->originAddress)) {
            $this->originAddress = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->originAddress)) {
            $this->addOnceToOriginAddress(new OriginAddress());
        }

        return $this->originAddress[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(OriginAddress): mixed $callback
     * @return static
     */
    public function forEachOriginAddress(
        callable $callback
    ): static {
        foreach ($this->originAddress ?? [] as $originAddress) {
            $callback($originAddress);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(OriginAddress): mixed  $callback
     * @return array<array-key, OriginAddress>
     */
    public function filterOriginAddress(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->originAddress ?? [], $callback);
    }

    /**
     * @return null|array<ItemInstance>
     */
    public function getItemInstance(): ?array
    {
        return $this->itemInstance;
    }

    /**
     * @param  null|array<ItemInstance> $itemInstance
     * @return static
     */
    public function setItemInstance(
        ?array $itemInstance = null
    ): static {
        $this->itemInstance = $itemInstance;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetItemInstance(): static
    {
        $this->itemInstance = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearItemInstance(): static
    {
        $this->itemInstance = [];

        return $this;
    }

    /**
     * @return null|ItemInstance
     */
    public function firstItemInstance(): ?ItemInstance
    {
        $itemInstance = $this->itemInstance ?? [];
        $itemInstance = InvoiceSuiteArrayUtils::first($itemInstance);

        if (false === $itemInstance) {
            return null;
        }

        return $itemInstance;
    }

    /**
     * @return null|ItemInstance
     */
    public function lastItemInstance(): ?ItemInstance
    {
        $itemInstance = $this->itemInstance ?? [];
        $itemInstance = InvoiceSuiteArrayUtils::last($itemInstance);

        if (false === $itemInstance) {
            return null;
        }

        return $itemInstance;
    }

    /**
     * @param  ItemInstance $itemInstance
     * @return static
     */
    public function addToItemInstance(
        ItemInstance $itemInstance
    ): static {
        $this->itemInstance[] = $itemInstance;

        return $this;
    }

    /**
     * @return ItemInstance
     */
    public function addToItemInstanceWithCreate(): ItemInstance
    {
        $this->addToItemInstance($itemInstance = new ItemInstance());

        return $itemInstance;
    }

    /**
     * @param  ItemInstance $itemInstance
     * @return static
     */
    public function addOnceToItemInstance(
        ItemInstance $itemInstance
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->itemInstance)) {
            $this->itemInstance = [];
        }

        $this->itemInstance[0] = $itemInstance;

        return $this;
    }

    /**
     * @return ItemInstance
     */
    public function addOnceToItemInstanceWithCreate(): ItemInstance
    {
        if (!InvoiceSuiteArrayUtils::is($this->itemInstance)) {
            $this->itemInstance = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->itemInstance)) {
            $this->addOnceToItemInstance(new ItemInstance());
        }

        return $this->itemInstance[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ItemInstance): mixed $callback
     * @return static
     */
    public function forEachItemInstance(
        callable $callback
    ): static {
        foreach ($this->itemInstance ?? [] as $itemInstance) {
            $callback($itemInstance);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ItemInstance): mixed  $callback
     * @return array<array-key, ItemInstance>
     */
    public function filterItemInstances(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->itemInstance ?? [], $callback);
    }

    /**
     * @return null|array<Certificate>
     */
    public function getCertificate(): ?array
    {
        return $this->certificate;
    }

    /**
     * @param  null|array<Certificate> $certificate
     * @return static
     */
    public function setCertificate(
        ?array $certificate = null
    ): static {
        $this->certificate = $certificate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCertificate(): static
    {
        $this->certificate = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearCertificate(): static
    {
        $this->certificate = [];

        return $this;
    }

    /**
     * @return null|Certificate
     */
    public function firstCertificate(): ?Certificate
    {
        $certificate = $this->certificate ?? [];
        $certificate = InvoiceSuiteArrayUtils::first($certificate);

        if (false === $certificate) {
            return null;
        }

        return $certificate;
    }

    /**
     * @return null|Certificate
     */
    public function lastCertificate(): ?Certificate
    {
        $certificate = $this->certificate ?? [];
        $certificate = InvoiceSuiteArrayUtils::last($certificate);

        if (false === $certificate) {
            return null;
        }

        return $certificate;
    }

    /**
     * @param  Certificate $certificate
     * @return static
     */
    public function addToCertificate(
        Certificate $certificate
    ): static {
        $this->certificate[] = $certificate;

        return $this;
    }

    /**
     * @return Certificate
     */
    public function addToCertificateWithCreate(): Certificate
    {
        $this->addToCertificate($certificate = new Certificate());

        return $certificate;
    }

    /**
     * @param  Certificate $certificate
     * @return static
     */
    public function addOnceToCertificate(
        Certificate $certificate
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->certificate)) {
            $this->certificate = [];
        }

        $this->certificate[0] = $certificate;

        return $this;
    }

    /**
     * @return Certificate
     */
    public function addOnceToCertificateWithCreate(): Certificate
    {
        if (!InvoiceSuiteArrayUtils::is($this->certificate)) {
            $this->certificate = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->certificate)) {
            $this->addOnceToCertificate(new Certificate());
        }

        return $this->certificate[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Certificate): mixed $callback
     * @return static
     */
    public function forEachCertificate(
        callable $callback
    ): static {
        foreach ($this->certificate ?? [] as $certificate) {
            $callback($certificate);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Certificate): mixed  $callback
     * @return array<array-key, Certificate>
     */
    public function filterCertificates(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->certificate ?? [], $callback);
    }

    /**
     * @return null|array<Dimension>
     */
    public function getDimension(): ?array
    {
        return $this->dimension;
    }

    /**
     * @param  null|array<Dimension> $dimension
     * @return static
     */
    public function setDimension(
        ?array $dimension = null
    ): static {
        $this->dimension = $dimension;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDimension(): static
    {
        $this->dimension = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearDimension(): static
    {
        $this->dimension = [];

        return $this;
    }

    /**
     * @return null|Dimension
     */
    public function firstDimension(): ?Dimension
    {
        $dimension = $this->dimension ?? [];
        $dimension = InvoiceSuiteArrayUtils::first($dimension);

        if (false === $dimension) {
            return null;
        }

        return $dimension;
    }

    /**
     * @return null|Dimension
     */
    public function lastDimension(): ?Dimension
    {
        $dimension = $this->dimension ?? [];
        $dimension = InvoiceSuiteArrayUtils::last($dimension);

        if (false === $dimension) {
            return null;
        }

        return $dimension;
    }

    /**
     * @param  Dimension $dimension
     * @return static
     */
    public function addToDimension(
        Dimension $dimension
    ): static {
        $this->dimension[] = $dimension;

        return $this;
    }

    /**
     * @return Dimension
     */
    public function addToDimensionWithCreate(): Dimension
    {
        $this->addToDimension($dimension = new Dimension());

        return $dimension;
    }

    /**
     * @param  Dimension $dimension
     * @return static
     */
    public function addOnceToDimension(
        Dimension $dimension
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->dimension)) {
            $this->dimension = [];
        }

        $this->dimension[0] = $dimension;

        return $this;
    }

    /**
     * @return Dimension
     */
    public function addOnceToDimensionWithCreate(): Dimension
    {
        if (!InvoiceSuiteArrayUtils::is($this->dimension)) {
            $this->dimension = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->dimension)) {
            $this->addOnceToDimension(new Dimension());
        }

        return $this->dimension[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Dimension): mixed $callback
     * @return static
     */
    public function forEachDimension(
        callable $callback
    ): static {
        foreach ($this->dimension ?? [] as $dimension) {
            $callback($dimension);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Dimension): mixed  $callback
     * @return array<array-key, Dimension>
     */
    public function filterDimensions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->dimension ?? [], $callback);
    }
}
