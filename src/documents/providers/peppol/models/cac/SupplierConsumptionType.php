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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Description;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL supplier consumption aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class SupplierConsumptionType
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
     * @var null|UtilitySupplierParty
     */
    #[JMS\Accessor(getter: 'getUtilitySupplierParty', setter: 'setUtilitySupplierParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('UtilitySupplierParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\UtilitySupplierParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $utilitySupplierParty;

    /**
     * @var null|UtilityCustomerParty
     */
    #[JMS\Accessor(getter: 'getUtilityCustomerParty', setter: 'setUtilityCustomerParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('UtilityCustomerParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\UtilityCustomerParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $utilityCustomerParty;

    /**
     * @var null|Consumption
     */
    #[JMS\Accessor(getter: 'getConsumption', setter: 'setConsumption')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Consumption')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\Consumption')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $consumption;

    /**
     * @var null|Contract
     */
    #[JMS\Accessor(getter: 'getContract', setter: 'setContract')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Contract')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\Contract')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $contract;

    /**
     * @var null|array<ConsumptionLine>
     */
    #[JMS\Accessor(getter: 'getConsumptionLine', setter: 'setConsumptionLine')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ConsumptionLine')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ConsumptionLine>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ConsumptionLine', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $consumptionLine;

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
     * @return null|UtilitySupplierParty
     */
    public function getUtilitySupplierParty(): ?UtilitySupplierParty
    {
        return $this->utilitySupplierParty;
    }

    /**
     * @return UtilitySupplierParty
     */
    public function getUtilitySupplierPartyWithCreate(): UtilitySupplierParty
    {
        $this->utilitySupplierParty ??= new UtilitySupplierParty();

        return $this->utilitySupplierParty;
    }

    /**
     * @param  null|UtilitySupplierParty $utilitySupplierParty
     * @return static
     */
    public function setUtilitySupplierParty(
        ?UtilitySupplierParty $utilitySupplierParty = null
    ): static {
        $this->utilitySupplierParty = $utilitySupplierParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetUtilitySupplierParty(): static
    {
        $this->utilitySupplierParty = null;

        return $this;
    }

    /**
     * @return null|UtilityCustomerParty
     */
    public function getUtilityCustomerParty(): ?UtilityCustomerParty
    {
        return $this->utilityCustomerParty;
    }

    /**
     * @return UtilityCustomerParty
     */
    public function getUtilityCustomerPartyWithCreate(): UtilityCustomerParty
    {
        $this->utilityCustomerParty ??= new UtilityCustomerParty();

        return $this->utilityCustomerParty;
    }

    /**
     * @param  null|UtilityCustomerParty $utilityCustomerParty
     * @return static
     */
    public function setUtilityCustomerParty(
        ?UtilityCustomerParty $utilityCustomerParty = null
    ): static {
        $this->utilityCustomerParty = $utilityCustomerParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetUtilityCustomerParty(): static
    {
        $this->utilityCustomerParty = null;

        return $this;
    }

    /**
     * @return null|Consumption
     */
    public function getConsumption(): ?Consumption
    {
        return $this->consumption;
    }

    /**
     * @return Consumption
     */
    public function getConsumptionWithCreate(): Consumption
    {
        $this->consumption ??= new Consumption();

        return $this->consumption;
    }

    /**
     * @param  null|Consumption $consumption
     * @return static
     */
    public function setConsumption(
        ?Consumption $consumption = null
    ): static {
        $this->consumption = $consumption;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetConsumption(): static
    {
        $this->consumption = null;

        return $this;
    }

    /**
     * @return null|Contract
     */
    public function getContract(): ?Contract
    {
        return $this->contract;
    }

    /**
     * @return Contract
     */
    public function getContractWithCreate(): Contract
    {
        $this->contract ??= new Contract();

        return $this->contract;
    }

    /**
     * @param  null|Contract $contract
     * @return static
     */
    public function setContract(
        ?Contract $contract = null
    ): static {
        $this->contract = $contract;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetContract(): static
    {
        $this->contract = null;

        return $this;
    }

    /**
     * @return null|array<ConsumptionLine>
     */
    public function getConsumptionLine(): ?array
    {
        return $this->consumptionLine;
    }

    /**
     * @param  null|array<ConsumptionLine> $consumptionLine
     * @return static
     */
    public function setConsumptionLine(
        ?array $consumptionLine = null
    ): static {
        $this->consumptionLine = $consumptionLine;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetConsumptionLine(): static
    {
        $this->consumptionLine = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearConsumptionLine(): static
    {
        $this->consumptionLine = [];

        return $this;
    }

    /**
     * @return null|ConsumptionLine
     */
    public function firstConsumptionLine(): ?ConsumptionLine
    {
        $consumptionLine = $this->consumptionLine ?? [];
        $consumptionLine = InvoiceSuiteArrayUtils::first($consumptionLine);

        if (false === $consumptionLine) {
            return null;
        }

        return $consumptionLine;
    }

    /**
     * @return null|ConsumptionLine
     */
    public function lastConsumptionLine(): ?ConsumptionLine
    {
        $consumptionLine = $this->consumptionLine ?? [];
        $consumptionLine = InvoiceSuiteArrayUtils::last($consumptionLine);

        if (false === $consumptionLine) {
            return null;
        }

        return $consumptionLine;
    }

    /**
     * @param  ConsumptionLine $consumptionLine
     * @return static
     */
    public function addToConsumptionLine(
        ConsumptionLine $consumptionLine
    ): static {
        $this->consumptionLine[] = $consumptionLine;

        return $this;
    }

    /**
     * @return ConsumptionLine
     */
    public function addToConsumptionLineWithCreate(): ConsumptionLine
    {
        $this->addToConsumptionLine($consumptionLine = new ConsumptionLine());

        return $consumptionLine;
    }

    /**
     * @param  ConsumptionLine $consumptionLine
     * @return static
     */
    public function addOnceToConsumptionLine(
        ConsumptionLine $consumptionLine
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->consumptionLine)) {
            $this->consumptionLine = [];
        }

        $this->consumptionLine[0] = $consumptionLine;

        return $this;
    }

    /**
     * @return ConsumptionLine
     */
    public function addOnceToConsumptionLineWithCreate(): ConsumptionLine
    {
        if (!InvoiceSuiteArrayUtils::is($this->consumptionLine)) {
            $this->consumptionLine = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->consumptionLine)) {
            $this->addOnceToConsumptionLine(new ConsumptionLine());
        }

        return $this->consumptionLine[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ConsumptionLine): mixed $callback
     * @return static
     */
    public function forEachConsumptionLine(
        callable $callback
    ): static {
        foreach ($this->consumptionLine ?? [] as $consumptionLine) {
            $callback($consumptionLine);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ConsumptionLine): mixed  $callback
     * @return array<array-key, ConsumptionLine>
     */
    public function filterConsumptionLines(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->consumptionLine ?? [], $callback);
    }
}
