<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\zffx\models\ram;

use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use horstoeko\invoicesuite\documents\providers\zffx\models\qdt\PartyRoleCodeType;
use horstoeko\invoicesuite\documents\providers\zffx\models\udt\IDType;
use horstoeko\invoicesuite\documents\providers\zffx\models\udt\TextType;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * CII aggregate type for trade party data.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class TradePartyType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|array<IDType>
     */
    #[JMS\Accessor(getter: 'getID', setter: 'setID')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('ID')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\zffx\models\udt\IDType>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    #[JMS\XmlList(entry: 'ID', inline: true, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $iD;

    /**
     * @var null|array<IDType>
     */
    #[JMS\Accessor(getter: 'getGlobalID', setter: 'setGlobalID')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('GlobalID')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\zffx\models\udt\IDType>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    #[JMS\XmlList(entry: 'GlobalID', inline: true, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $globalID;

    /**
     * @var null|TextType
     */
    #[JMS\Accessor(getter: 'getName', setter: 'setName')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('Name')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\udt\TextType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $name;

    /**
     * @var null|PartyRoleCodeType
     */
    #[JMS\Accessor(getter: 'getRoleCode', setter: 'setRoleCode')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('RoleCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\qdt\PartyRoleCodeType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $roleCode;

    /**
     * @var null|TextType
     */
    #[JMS\Accessor(getter: 'getDescription', setter: 'setDescription')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('Description')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\udt\TextType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $description;

    /**
     * @var null|LegalOrganizationType
     */
    #[JMS\Accessor(getter: 'getSpecifiedLegalOrganization', setter: 'setSpecifiedLegalOrganization')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('SpecifiedLegalOrganization')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\ram\LegalOrganizationType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $specifiedLegalOrganization;

    /**
     * @var null|array<TradeContactType>
     */
    #[JMS\Accessor(getter: 'getDefinedTradeContact', setter: 'setDefinedTradeContact')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('DefinedTradeContact')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\zffx\models\ram\TradeContactType>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    #[JMS\XmlList(entry: 'DefinedTradeContact', inline: true, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $definedTradeContact;

    /**
     * @var null|TradeAddressType
     */
    #[JMS\Accessor(getter: 'getPostalTradeAddress', setter: 'setPostalTradeAddress')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('PostalTradeAddress')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\ram\TradeAddressType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $postalTradeAddress;

    /**
     * @var null|UniversalCommunicationType
     */
    #[JMS\Accessor(getter: 'getURIUniversalCommunication', setter: 'setURIUniversalCommunication')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('URIUniversalCommunication')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\ram\UniversalCommunicationType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $uRIUniversalCommunication;

    /**
     * @var null|array<TaxRegistrationType>
     */
    #[JMS\Accessor(getter: 'getSpecifiedTaxRegistration', setter: 'setSpecifiedTaxRegistration')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('SpecifiedTaxRegistration')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\zffx\models\ram\TaxRegistrationType>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    #[JMS\XmlList(entry: 'SpecifiedTaxRegistration', inline: true, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $specifiedTaxRegistration;

    /**
     * @return null|array<IDType>
     */
    public function getID(): ?array
    {
        return $this->iD;
    }

    /**
     * @param  null|array<IDType> $iD
     * @return static
     */
    public function setID(
        ?array $iD = null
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
     * @return static
     */
    public function clearID(): static
    {
        $this->iD = [];

        return $this;
    }

    /**
     * @param  IDType $iD
     * @return static
     */
    public function addToID(
        IDType $iD
    ): static {
        $this->iD[] = $iD;

        return $this;
    }

    /**
     * @return IDType
     */
    public function addToIDWithCreate(): IDType
    {
        $this->addToID($iD = new IDType());

        return $iD;
    }

    /**
     * @param  IDType $iD
     * @return static
     */
    public function addOnceToID(
        IDType $iD
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->iD)) {
            $this->iD = [];
        }

        $this->iD[0] = $iD;

        return $this;
    }

    /**
     * @return IDType
     */
    public function addOnceToIDWithCreate(): IDType
    {
        if (!InvoiceSuiteArrayUtils::is($this->iD)) {
            $this->iD = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->iD)) {
            $this->addOnceToID(new IDType());
        }

        return $this->iD[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(IDType): mixed $callback
     * @return static
     */
    public function forEachID(
        callable $callback
    ): static {
        foreach ($this->iD ?? [] as $iD) {
            $callback($iD);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(IDType): mixed  $callback
     * @return array<array-key, IDType>
     */
    public function filterIDs(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->iD ?? [], $callback);
    }

    /**
     * @return null|array<IDType>
     */
    public function getGlobalID(): ?array
    {
        return $this->globalID;
    }

    /**
     * @param  null|array<IDType> $globalID
     * @return static
     */
    public function setGlobalID(
        ?array $globalID = null
    ): static {
        $this->globalID = $globalID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetGlobalID(): static
    {
        $this->globalID = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearGlobalID(): static
    {
        $this->globalID = [];

        return $this;
    }

    /**
     * @param  IDType $globalID
     * @return static
     */
    public function addToGlobalID(
        IDType $globalID
    ): static {
        $this->globalID[] = $globalID;

        return $this;
    }

    /**
     * @return IDType
     */
    public function addToGlobalIDWithCreate(): IDType
    {
        $this->addToGlobalID($globalID = new IDType());

        return $globalID;
    }

    /**
     * @param  IDType $globalID
     * @return static
     */
    public function addOnceToGlobalID(
        IDType $globalID
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->globalID)) {
            $this->globalID = [];
        }

        $this->globalID[0] = $globalID;

        return $this;
    }

    /**
     * @return IDType
     */
    public function addOnceToGlobalIDWithCreate(): IDType
    {
        if (!InvoiceSuiteArrayUtils::is($this->globalID)) {
            $this->globalID = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->globalID)) {
            $this->addOnceToGlobalID(new IDType());
        }

        return $this->globalID[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(IDType): mixed $callback
     * @return static
     */
    public function forEachGlobalID(
        callable $callback
    ): static {
        foreach ($this->globalID ?? [] as $globalID) {
            $callback($globalID);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(IDType): mixed  $callback
     * @return array<array-key, IDType>
     */
    public function filterGlobalIDs(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->globalID ?? [], $callback);
    }

    /**
     * @return null|TextType
     */
    public function getName(): ?TextType
    {
        return $this->name;
    }

    /**
     * @return TextType
     */
    public function getNameWithCreate(): TextType
    {
        $this->name ??= new TextType();

        return $this->name;
    }

    /**
     * @param  null|TextType $name
     * @return static
     */
    public function setName(
        ?TextType $name = null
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
     * @return null|PartyRoleCodeType
     */
    public function getRoleCode(): ?PartyRoleCodeType
    {
        return $this->roleCode;
    }

    /**
     * @return PartyRoleCodeType
     */
    public function getRoleCodeWithCreate(): PartyRoleCodeType
    {
        $this->roleCode ??= new PartyRoleCodeType();

        return $this->roleCode;
    }

    /**
     * @param  null|PartyRoleCodeType $roleCode
     * @return static
     */
    public function setRoleCode(
        ?PartyRoleCodeType $roleCode = null
    ): static {
        $this->roleCode = $roleCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRoleCode(): static
    {
        $this->roleCode = null;

        return $this;
    }

    /**
     * @return null|TextType
     */
    public function getDescription(): ?TextType
    {
        return $this->description;
    }

    /**
     * @return TextType
     */
    public function getDescriptionWithCreate(): TextType
    {
        $this->description ??= new TextType();

        return $this->description;
    }

    /**
     * @param  null|TextType $description
     * @return static
     */
    public function setDescription(
        ?TextType $description = null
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
     * @return null|LegalOrganizationType
     */
    public function getSpecifiedLegalOrganization(): ?LegalOrganizationType
    {
        return $this->specifiedLegalOrganization;
    }

    /**
     * @return LegalOrganizationType
     */
    public function getSpecifiedLegalOrganizationWithCreate(): LegalOrganizationType
    {
        $this->specifiedLegalOrganization ??= new LegalOrganizationType();

        return $this->specifiedLegalOrganization;
    }

    /**
     * @param  null|LegalOrganizationType $specifiedLegalOrganization
     * @return static
     */
    public function setSpecifiedLegalOrganization(
        ?LegalOrganizationType $specifiedLegalOrganization = null
    ): static {
        $this->specifiedLegalOrganization = $specifiedLegalOrganization;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSpecifiedLegalOrganization(): static
    {
        $this->specifiedLegalOrganization = null;

        return $this;
    }

    /**
     * @return null|array<TradeContactType>
     */
    public function getDefinedTradeContact(): ?array
    {
        return $this->definedTradeContact;
    }

    /**
     * @param  null|array<TradeContactType> $definedTradeContact
     * @return static
     */
    public function setDefinedTradeContact(
        ?array $definedTradeContact = null
    ): static {
        $this->definedTradeContact = $definedTradeContact;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDefinedTradeContact(): static
    {
        $this->definedTradeContact = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearDefinedTradeContact(): static
    {
        $this->definedTradeContact = [];

        return $this;
    }

    /**
     * @param  TradeContactType $definedTradeContact
     * @return static
     */
    public function addToDefinedTradeContact(
        TradeContactType $definedTradeContact
    ): static {
        $this->definedTradeContact[] = $definedTradeContact;

        return $this;
    }

    /**
     * @return TradeContactType
     */
    public function addToDefinedTradeContactWithCreate(): TradeContactType
    {
        $this->addToDefinedTradeContact($definedTradeContact = new TradeContactType());

        return $definedTradeContact;
    }

    /**
     * @param  TradeContactType $definedTradeContact
     * @return static
     */
    public function addOnceToDefinedTradeContact(
        TradeContactType $definedTradeContact
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->definedTradeContact)) {
            $this->definedTradeContact = [];
        }

        $this->definedTradeContact[0] = $definedTradeContact;

        return $this;
    }

    /**
     * @return TradeContactType
     */
    public function addOnceToDefinedTradeContactWithCreate(): TradeContactType
    {
        if (!InvoiceSuiteArrayUtils::is($this->definedTradeContact)) {
            $this->definedTradeContact = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->definedTradeContact)) {
            $this->addOnceToDefinedTradeContact(new TradeContactType());
        }

        return $this->definedTradeContact[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TradeContactType): mixed $callback
     * @return static
     */
    public function forEachDefinedTradeContact(
        callable $callback
    ): static {
        foreach ($this->definedTradeContact ?? [] as $definedTradeContact) {
            $callback($definedTradeContact);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TradeContactType): mixed  $callback
     * @return array<array-key, TradeContactType>
     */
    public function filterDefinedTradeContacts(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->definedTradeContact ?? [], $callback);
    }

    /**
     * @return null|TradeAddressType
     */
    public function getPostalTradeAddress(): ?TradeAddressType
    {
        return $this->postalTradeAddress;
    }

    /**
     * @return TradeAddressType
     */
    public function getPostalTradeAddressWithCreate(): TradeAddressType
    {
        $this->postalTradeAddress ??= new TradeAddressType();

        return $this->postalTradeAddress;
    }

    /**
     * @param  null|TradeAddressType $postalTradeAddress
     * @return static
     */
    public function setPostalTradeAddress(
        ?TradeAddressType $postalTradeAddress = null
    ): static {
        $this->postalTradeAddress = $postalTradeAddress;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPostalTradeAddress(): static
    {
        $this->postalTradeAddress = null;

        return $this;
    }

    /**
     * @return null|UniversalCommunicationType
     */
    public function getURIUniversalCommunication(): ?UniversalCommunicationType
    {
        return $this->uRIUniversalCommunication;
    }

    /**
     * @return UniversalCommunicationType
     */
    public function getURIUniversalCommunicationWithCreate(): UniversalCommunicationType
    {
        $this->uRIUniversalCommunication ??= new UniversalCommunicationType();

        return $this->uRIUniversalCommunication;
    }

    /**
     * @param  null|UniversalCommunicationType $uRIUniversalCommunication
     * @return static
     */
    public function setURIUniversalCommunication(
        ?UniversalCommunicationType $uRIUniversalCommunication = null
    ): static {
        $this->uRIUniversalCommunication = $uRIUniversalCommunication;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetURIUniversalCommunication(): static
    {
        $this->uRIUniversalCommunication = null;

        return $this;
    }

    /**
     * @return null|array<TaxRegistrationType>
     */
    public function getSpecifiedTaxRegistration(): ?array
    {
        return $this->specifiedTaxRegistration;
    }

    /**
     * @param  null|array<TaxRegistrationType> $specifiedTaxRegistration
     * @return static
     */
    public function setSpecifiedTaxRegistration(
        ?array $specifiedTaxRegistration = null
    ): static {
        $this->specifiedTaxRegistration = $specifiedTaxRegistration;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSpecifiedTaxRegistration(): static
    {
        $this->specifiedTaxRegistration = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearSpecifiedTaxRegistration(): static
    {
        $this->specifiedTaxRegistration = [];

        return $this;
    }

    /**
     * @param  TaxRegistrationType $specifiedTaxRegistration
     * @return static
     */
    public function addToSpecifiedTaxRegistration(
        TaxRegistrationType $specifiedTaxRegistration
    ): static {
        $this->specifiedTaxRegistration[] = $specifiedTaxRegistration;

        return $this;
    }

    /**
     * @return TaxRegistrationType
     */
    public function addToSpecifiedTaxRegistrationWithCreate(): TaxRegistrationType
    {
        $this->addToSpecifiedTaxRegistration($specifiedTaxRegistration = new TaxRegistrationType());

        return $specifiedTaxRegistration;
    }

    /**
     * @param  TaxRegistrationType $specifiedTaxRegistration
     * @return static
     */
    public function addOnceToSpecifiedTaxRegistration(
        TaxRegistrationType $specifiedTaxRegistration
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->specifiedTaxRegistration)) {
            $this->specifiedTaxRegistration = [];
        }

        $this->specifiedTaxRegistration[0] = $specifiedTaxRegistration;

        return $this;
    }

    /**
     * @return TaxRegistrationType
     */
    public function addOnceToSpecifiedTaxRegistrationWithCreate(): TaxRegistrationType
    {
        if (!InvoiceSuiteArrayUtils::is($this->specifiedTaxRegistration)) {
            $this->specifiedTaxRegistration = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->specifiedTaxRegistration)) {
            $this->addOnceToSpecifiedTaxRegistration(new TaxRegistrationType());
        }

        return $this->specifiedTaxRegistration[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TaxRegistrationType): mixed $callback
     * @return static
     */
    public function forEachSpecifiedTaxRegistration(
        callable $callback
    ): static {
        foreach ($this->specifiedTaxRegistration ?? [] as $specifiedTaxRegistration) {
            $callback($specifiedTaxRegistration);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TaxRegistrationType): mixed  $callback
     * @return array<array-key, TaxRegistrationType>
     */
    public function filterSpecifiedTaxRegistrations(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->specifiedTaxRegistration ?? [], $callback);
    }
}
