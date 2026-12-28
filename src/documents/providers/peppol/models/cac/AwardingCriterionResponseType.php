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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Amount;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AwardingCriterionDescription;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AwardingCriterionID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Description;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Quantity;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL awarding criterion response aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class AwardingCriterionResponseType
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
     * @var null|AwardingCriterionID
     */
    #[JMS\Accessor(getter: 'getAwardingCriterionID', setter: 'setAwardingCriterionID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AwardingCriterionID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AwardingCriterionID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $awardingCriterionID;

    /**
     * @var null|array<AwardingCriterionDescription>
     */
    #[JMS\Accessor(getter: 'getAwardingCriterionDescription', setter: 'setAwardingCriterionDescription')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AwardingCriterionDescription')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AwardingCriterionDescription>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'AwardingCriterionDescription', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $awardingCriterionDescription;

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
     * @var null|Amount
     */
    #[JMS\Accessor(getter: 'getAmount', setter: 'setAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Amount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Amount')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $amount;

    /**
     * @var null|array<SubordinateAwardingCriterionResponse>
     */
    #[JMS\Accessor(getter: 'getSubordinateAwardingCriterionResponse', setter: 'setSubordinateAwardingCriterionResponse')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SubordinateAwardingCriterionResponse')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\SubordinateAwardingCriterionResponse>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'SubordinateAwardingCriterionResponse', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $subordinateAwardingCriterionResponse;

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
     * @return null|AwardingCriterionID
     */
    public function getAwardingCriterionID(): ?AwardingCriterionID
    {
        return $this->awardingCriterionID;
    }

    /**
     * @return AwardingCriterionID
     */
    public function getAwardingCriterionIDWithCreate(): AwardingCriterionID
    {
        $this->awardingCriterionID ??= new AwardingCriterionID();

        return $this->awardingCriterionID;
    }

    /**
     * @param  null|AwardingCriterionID $awardingCriterionID
     * @return static
     */
    public function setAwardingCriterionID(
        ?AwardingCriterionID $awardingCriterionID = null
    ): static {
        $this->awardingCriterionID = $awardingCriterionID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAwardingCriterionID(): static
    {
        $this->awardingCriterionID = null;

        return $this;
    }

    /**
     * @return null|array<AwardingCriterionDescription>
     */
    public function getAwardingCriterionDescription(): ?array
    {
        return $this->awardingCriterionDescription;
    }

    /**
     * @param  null|array<AwardingCriterionDescription> $awardingCriterionDescription
     * @return static
     */
    public function setAwardingCriterionDescription(
        ?array $awardingCriterionDescription = null
    ): static {
        $this->awardingCriterionDescription = $awardingCriterionDescription;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAwardingCriterionDescription(): static
    {
        $this->awardingCriterionDescription = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearAwardingCriterionDescription(): static
    {
        $this->awardingCriterionDescription = [];

        return $this;
    }

    /**
     * @return null|AwardingCriterionDescription
     */
    public function firstAwardingCriterionDescription(): ?AwardingCriterionDescription
    {
        $awardingCriterionDescription = $this->awardingCriterionDescription ?? [];
        $awardingCriterionDescription = InvoiceSuiteArrayUtils::first($awardingCriterionDescription);

        if (false === $awardingCriterionDescription) {
            return null;
        }

        return $awardingCriterionDescription;
    }

    /**
     * @return null|AwardingCriterionDescription
     */
    public function lastAwardingCriterionDescription(): ?AwardingCriterionDescription
    {
        $awardingCriterionDescription = $this->awardingCriterionDescription ?? [];
        $awardingCriterionDescription = InvoiceSuiteArrayUtils::last($awardingCriterionDescription);

        if (false === $awardingCriterionDescription) {
            return null;
        }

        return $awardingCriterionDescription;
    }

    /**
     * @param  AwardingCriterionDescription $awardingCriterionDescription
     * @return static
     */
    public function addToAwardingCriterionDescription(
        AwardingCriterionDescription $awardingCriterionDescription,
    ): static {
        $this->awardingCriterionDescription[] = $awardingCriterionDescription;

        return $this;
    }

    /**
     * @return AwardingCriterionDescription
     */
    public function addToAwardingCriterionDescriptionWithCreate(): AwardingCriterionDescription
    {
        $this->addToAwardingCriterionDescription($awardingCriterionDescription = new AwardingCriterionDescription());

        return $awardingCriterionDescription;
    }

    /**
     * @param  AwardingCriterionDescription $awardingCriterionDescription
     * @return static
     */
    public function addOnceToAwardingCriterionDescription(
        AwardingCriterionDescription $awardingCriterionDescription,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->awardingCriterionDescription)) {
            $this->awardingCriterionDescription = [];
        }

        $this->awardingCriterionDescription[0] = $awardingCriterionDescription;

        return $this;
    }

    /**
     * @return AwardingCriterionDescription
     */
    public function addOnceToAwardingCriterionDescriptionWithCreate(): AwardingCriterionDescription
    {
        if (!InvoiceSuiteArrayUtils::is($this->awardingCriterionDescription)) {
            $this->awardingCriterionDescription = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->awardingCriterionDescription)) {
            $this->addOnceToAwardingCriterionDescription(new AwardingCriterionDescription());
        }

        return $this->awardingCriterionDescription[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(AwardingCriterionDescription): mixed $callback
     * @return static
     */
    public function forEachAwardingCriterionDescription(
        callable $callback
    ): static {
        foreach ($this->awardingCriterionDescription ?? [] as $awardingCriterionDescription) {
            $callback($awardingCriterionDescription);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(AwardingCriterionDescription): mixed  $callback
     * @return array<array-key, AwardingCriterionDescription>
     */
    public function filterAwardingCriterionDescriptions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->awardingCriterionDescription ?? [], $callback);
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
     * @return null|Amount
     */
    public function getAmount(): ?Amount
    {
        return $this->amount;
    }

    /**
     * @return Amount
     */
    public function getAmountWithCreate(): Amount
    {
        $this->amount ??= new Amount();

        return $this->amount;
    }

    /**
     * @param  null|Amount $amount
     * @return static
     */
    public function setAmount(
        ?Amount $amount = null
    ): static {
        $this->amount = $amount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAmount(): static
    {
        $this->amount = null;

        return $this;
    }

    /**
     * @return null|array<SubordinateAwardingCriterionResponse>
     */
    public function getSubordinateAwardingCriterionResponse(): ?array
    {
        return $this->subordinateAwardingCriterionResponse;
    }

    /**
     * @param  null|array<SubordinateAwardingCriterionResponse> $subordinateAwardingCriterionResponse
     * @return static
     */
    public function setSubordinateAwardingCriterionResponse(
        ?array $subordinateAwardingCriterionResponse = null
    ): static {
        $this->subordinateAwardingCriterionResponse = $subordinateAwardingCriterionResponse;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSubordinateAwardingCriterionResponse(): static
    {
        $this->subordinateAwardingCriterionResponse = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearSubordinateAwardingCriterionResponse(): static
    {
        $this->subordinateAwardingCriterionResponse = [];

        return $this;
    }

    /**
     * @return null|SubordinateAwardingCriterionResponse
     */
    public function firstSubordinateAwardingCriterionResponse(): ?SubordinateAwardingCriterionResponse
    {
        $subordinateAwardingCriterionResponse = $this->subordinateAwardingCriterionResponse ?? [];
        $subordinateAwardingCriterionResponse = InvoiceSuiteArrayUtils::first($subordinateAwardingCriterionResponse);

        if (false === $subordinateAwardingCriterionResponse) {
            return null;
        }

        return $subordinateAwardingCriterionResponse;
    }

    /**
     * @return null|SubordinateAwardingCriterionResponse
     */
    public function lastSubordinateAwardingCriterionResponse(): ?SubordinateAwardingCriterionResponse
    {
        $subordinateAwardingCriterionResponse = $this->subordinateAwardingCriterionResponse ?? [];
        $subordinateAwardingCriterionResponse = InvoiceSuiteArrayUtils::last($subordinateAwardingCriterionResponse);

        if (false === $subordinateAwardingCriterionResponse) {
            return null;
        }

        return $subordinateAwardingCriterionResponse;
    }

    /**
     * @param  SubordinateAwardingCriterionResponse $subordinateAwardingCriterionResponse
     * @return static
     */
    public function addToSubordinateAwardingCriterionResponse(
        SubordinateAwardingCriterionResponse $subordinateAwardingCriterionResponse,
    ): static {
        $this->subordinateAwardingCriterionResponse[] = $subordinateAwardingCriterionResponse;

        return $this;
    }

    /**
     * @return SubordinateAwardingCriterionResponse
     */
    public function addToSubordinateAwardingCriterionResponseWithCreate(): SubordinateAwardingCriterionResponse
    {
        $this->addToSubordinateAwardingCriterionResponse($subordinateAwardingCriterionResponse = new SubordinateAwardingCriterionResponse());

        return $subordinateAwardingCriterionResponse;
    }

    /**
     * @param  SubordinateAwardingCriterionResponse $subordinateAwardingCriterionResponse
     * @return static
     */
    public function addOnceToSubordinateAwardingCriterionResponse(
        SubordinateAwardingCriterionResponse $subordinateAwardingCriterionResponse,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->subordinateAwardingCriterionResponse)) {
            $this->subordinateAwardingCriterionResponse = [];
        }

        $this->subordinateAwardingCriterionResponse[0] = $subordinateAwardingCriterionResponse;

        return $this;
    }

    /**
     * @return SubordinateAwardingCriterionResponse
     */
    public function addOnceToSubordinateAwardingCriterionResponseWithCreate(): SubordinateAwardingCriterionResponse
    {
        if (!InvoiceSuiteArrayUtils::is($this->subordinateAwardingCriterionResponse)) {
            $this->subordinateAwardingCriterionResponse = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->subordinateAwardingCriterionResponse)) {
            $this->addOnceToSubordinateAwardingCriterionResponse(new SubordinateAwardingCriterionResponse());
        }

        return $this->subordinateAwardingCriterionResponse[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(SubordinateAwardingCriterionResponse): mixed $callback
     * @return static
     */
    public function forEachSubordinateAwardingCriterionResponse(
        callable $callback
    ): static {
        foreach ($this->subordinateAwardingCriterionResponse ?? [] as $subordinateAwardingCriterionResponse) {
            $callback($subordinateAwardingCriterionResponse);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(SubordinateAwardingCriterionResponse): mixed  $callback
     * @return array<array-key, SubordinateAwardingCriterionResponse>
     */
    public function filterSubordinateAwardingCriterionResponses(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->subordinateAwardingCriterionResponse ?? [], $callback);
    }
}
