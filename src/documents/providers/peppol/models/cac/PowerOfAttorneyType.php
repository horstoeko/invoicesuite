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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Description;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ID;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL power of attorney aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class PowerOfAttorneyType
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
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getIssueDate', setter: 'setIssueDate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('IssueDate')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $issueDate;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getIssueTime', setter: 'setIssueTime')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('IssueTime')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Time')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $issueTime;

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
     * @var null|NotaryParty
     */
    #[JMS\Accessor(getter: 'getNotaryParty', setter: 'setNotaryParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('NotaryParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\NotaryParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $notaryParty;

    /**
     * @var null|AgentParty
     */
    #[JMS\Accessor(getter: 'getAgentParty', setter: 'setAgentParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AgentParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\AgentParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $agentParty;

    /**
     * @var null|array<WitnessParty>
     */
    #[JMS\Accessor(getter: 'getWitnessParty', setter: 'setWitnessParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('WitnessParty')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\WitnessParty>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'WitnessParty', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $witnessParty;

    /**
     * @var null|array<MandateDocumentReference>
     */
    #[JMS\Accessor(getter: 'getMandateDocumentReference', setter: 'setMandateDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MandateDocumentReference')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\MandateDocumentReference>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'MandateDocumentReference', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $mandateDocumentReference;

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
     * @return null|DateTimeInterface
     */
    public function getIssueDate(): ?DateTimeInterface
    {
        return $this->issueDate;
    }

    /**
     * @param  null|DateTimeInterface $issueDate
     * @return static
     */
    public function setIssueDate(
        ?DateTimeInterface $issueDate = null
    ): static {
        $this->issueDate = $issueDate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetIssueDate(): static
    {
        $this->issueDate = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getIssueTime(): ?DateTimeInterface
    {
        return $this->issueTime;
    }

    /**
     * @param  null|DateTimeInterface $issueTime
     * @return static
     */
    public function setIssueTime(
        ?DateTimeInterface $issueTime = null
    ): static {
        $this->issueTime = $issueTime;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetIssueTime(): static
    {
        $this->issueTime = null;

        return $this;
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
     * @return null|NotaryParty
     */
    public function getNotaryParty(): ?NotaryParty
    {
        return $this->notaryParty;
    }

    /**
     * @return NotaryParty
     */
    public function getNotaryPartyWithCreate(): NotaryParty
    {
        $this->notaryParty ??= new NotaryParty();

        return $this->notaryParty;
    }

    /**
     * @param  null|NotaryParty $notaryParty
     * @return static
     */
    public function setNotaryParty(
        ?NotaryParty $notaryParty = null
    ): static {
        $this->notaryParty = $notaryParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetNotaryParty(): static
    {
        $this->notaryParty = null;

        return $this;
    }

    /**
     * @return null|AgentParty
     */
    public function getAgentParty(): ?AgentParty
    {
        return $this->agentParty;
    }

    /**
     * @return AgentParty
     */
    public function getAgentPartyWithCreate(): AgentParty
    {
        $this->agentParty ??= new AgentParty();

        return $this->agentParty;
    }

    /**
     * @param  null|AgentParty $agentParty
     * @return static
     */
    public function setAgentParty(
        ?AgentParty $agentParty = null
    ): static {
        $this->agentParty = $agentParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAgentParty(): static
    {
        $this->agentParty = null;

        return $this;
    }

    /**
     * @return null|array<WitnessParty>
     */
    public function getWitnessParty(): ?array
    {
        return $this->witnessParty;
    }

    /**
     * @param  null|array<WitnessParty> $witnessParty
     * @return static
     */
    public function setWitnessParty(
        ?array $witnessParty = null
    ): static {
        $this->witnessParty = $witnessParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetWitnessParty(): static
    {
        $this->witnessParty = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearWitnessParty(): static
    {
        $this->witnessParty = [];

        return $this;
    }

    /**
     * @return null|WitnessParty
     */
    public function firstWitnessParty(): ?WitnessParty
    {
        $witnessParty = $this->witnessParty ?? [];
        $witnessParty = InvoiceSuiteArrayUtils::first($witnessParty);

        if (false === $witnessParty) {
            return null;
        }

        return $witnessParty;
    }

    /**
     * @return null|WitnessParty
     */
    public function lastWitnessParty(): ?WitnessParty
    {
        $witnessParty = $this->witnessParty ?? [];
        $witnessParty = InvoiceSuiteArrayUtils::last($witnessParty);

        if (false === $witnessParty) {
            return null;
        }

        return $witnessParty;
    }

    /**
     * @param  WitnessParty $witnessParty
     * @return static
     */
    public function addToWitnessParty(
        WitnessParty $witnessParty
    ): static {
        $this->witnessParty[] = $witnessParty;

        return $this;
    }

    /**
     * @return WitnessParty
     */
    public function addToWitnessPartyWithCreate(): WitnessParty
    {
        $this->addToWitnessParty($witnessParty = new WitnessParty());

        return $witnessParty;
    }

    /**
     * @param  WitnessParty $witnessParty
     * @return static
     */
    public function addOnceToWitnessParty(
        WitnessParty $witnessParty
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->witnessParty)) {
            $this->witnessParty = [];
        }

        $this->witnessParty[0] = $witnessParty;

        return $this;
    }

    /**
     * @return WitnessParty
     */
    public function addOnceToWitnessPartyWithCreate(): WitnessParty
    {
        if (!InvoiceSuiteArrayUtils::is($this->witnessParty)) {
            $this->witnessParty = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->witnessParty)) {
            $this->addOnceToWitnessParty(new WitnessParty());
        }

        return $this->witnessParty[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(WitnessParty): mixed $callback
     * @return static
     */
    public function forEachWitnessParty(
        callable $callback
    ): static {
        foreach ($this->witnessParty ?? [] as $witnessParty) {
            $callback($witnessParty);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(WitnessParty): mixed  $callback
     * @return array<array-key, WitnessParty>
     */
    public function filterWitnessParties(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->witnessParty ?? [], $callback);
    }

    /**
     * @return null|array<MandateDocumentReference>
     */
    public function getMandateDocumentReference(): ?array
    {
        return $this->mandateDocumentReference;
    }

    /**
     * @param  null|array<MandateDocumentReference> $mandateDocumentReference
     * @return static
     */
    public function setMandateDocumentReference(
        ?array $mandateDocumentReference = null
    ): static {
        $this->mandateDocumentReference = $mandateDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMandateDocumentReference(): static
    {
        $this->mandateDocumentReference = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearMandateDocumentReference(): static
    {
        $this->mandateDocumentReference = [];

        return $this;
    }

    /**
     * @return null|MandateDocumentReference
     */
    public function firstMandateDocumentReference(): ?MandateDocumentReference
    {
        $mandateDocumentReference = $this->mandateDocumentReference ?? [];
        $mandateDocumentReference = InvoiceSuiteArrayUtils::first($mandateDocumentReference);

        if (false === $mandateDocumentReference) {
            return null;
        }

        return $mandateDocumentReference;
    }

    /**
     * @return null|MandateDocumentReference
     */
    public function lastMandateDocumentReference(): ?MandateDocumentReference
    {
        $mandateDocumentReference = $this->mandateDocumentReference ?? [];
        $mandateDocumentReference = InvoiceSuiteArrayUtils::last($mandateDocumentReference);

        if (false === $mandateDocumentReference) {
            return null;
        }

        return $mandateDocumentReference;
    }

    /**
     * @param  MandateDocumentReference $mandateDocumentReference
     * @return static
     */
    public function addToMandateDocumentReference(
        MandateDocumentReference $mandateDocumentReference
    ): static {
        $this->mandateDocumentReference[] = $mandateDocumentReference;

        return $this;
    }

    /**
     * @return MandateDocumentReference
     */
    public function addToMandateDocumentReferenceWithCreate(): MandateDocumentReference
    {
        $this->addToMandateDocumentReference($mandateDocumentReference = new MandateDocumentReference());

        return $mandateDocumentReference;
    }

    /**
     * @param  MandateDocumentReference $mandateDocumentReference
     * @return static
     */
    public function addOnceToMandateDocumentReference(
        MandateDocumentReference $mandateDocumentReference
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->mandateDocumentReference)) {
            $this->mandateDocumentReference = [];
        }

        $this->mandateDocumentReference[0] = $mandateDocumentReference;

        return $this;
    }

    /**
     * @return MandateDocumentReference
     */
    public function addOnceToMandateDocumentReferenceWithCreate(): MandateDocumentReference
    {
        if (!InvoiceSuiteArrayUtils::is($this->mandateDocumentReference)) {
            $this->mandateDocumentReference = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->mandateDocumentReference)) {
            $this->addOnceToMandateDocumentReference(new MandateDocumentReference());
        }

        return $this->mandateDocumentReference[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(MandateDocumentReference): mixed $callback
     * @return static
     */
    public function forEachMandateDocumentReference(
        callable $callback
    ): static {
        foreach ($this->mandateDocumentReference ?? [] as $mandateDocumentReference) {
            $callback($mandateDocumentReference);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(MandateDocumentReference): mixed  $callback
     * @return array<array-key, MandateDocumentReference>
     */
    public function filterMandateDocumentReferences(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->mandateDocumentReference ?? [], $callback);
    }
}
