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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ElectronicMail;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Name;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Note;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Telefax;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Telephone;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL contact aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class ContactType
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
     * @var null|Telephone
     */
    #[JMS\Accessor(getter: 'getTelephone', setter: 'setTelephone')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Telephone')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Telephone')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $telephone;

    /**
     * @var null|Telefax
     */
    #[JMS\Accessor(getter: 'getTelefax', setter: 'setTelefax')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Telefax')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Telefax')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $telefax;

    /**
     * @var null|ElectronicMail
     */
    #[JMS\Accessor(getter: 'getElectronicMail', setter: 'setElectronicMail')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ElectronicMail')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ElectronicMail')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $electronicMail;

    /**
     * @var null|array<Note>
     */
    #[JMS\Accessor(getter: 'getNote', setter: 'setNote')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Note')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Note>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'Note', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $note;

    /**
     * @var null|array<OtherCommunication>
     */
    #[JMS\Accessor(getter: 'getOtherCommunication', setter: 'setOtherCommunication')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('OtherCommunication')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\OtherCommunication>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'OtherCommunication', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $otherCommunication;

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
     * @return null|Telephone
     */
    public function getTelephone(): ?Telephone
    {
        return $this->telephone;
    }

    /**
     * @return Telephone
     */
    public function getTelephoneWithCreate(): Telephone
    {
        $this->telephone ??= new Telephone();

        return $this->telephone;
    }

    /**
     * @param  null|Telephone $telephone
     * @return static
     */
    public function setTelephone(
        ?Telephone $telephone = null
    ): static {
        $this->telephone = $telephone;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTelephone(): static
    {
        $this->telephone = null;

        return $this;
    }

    /**
     * @return null|Telefax
     */
    public function getTelefax(): ?Telefax
    {
        return $this->telefax;
    }

    /**
     * @return Telefax
     */
    public function getTelefaxWithCreate(): Telefax
    {
        $this->telefax ??= new Telefax();

        return $this->telefax;
    }

    /**
     * @param  null|Telefax $telefax
     * @return static
     */
    public function setTelefax(
        ?Telefax $telefax = null
    ): static {
        $this->telefax = $telefax;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTelefax(): static
    {
        $this->telefax = null;

        return $this;
    }

    /**
     * @return null|ElectronicMail
     */
    public function getElectronicMail(): ?ElectronicMail
    {
        return $this->electronicMail;
    }

    /**
     * @return ElectronicMail
     */
    public function getElectronicMailWithCreate(): ElectronicMail
    {
        $this->electronicMail ??= new ElectronicMail();

        return $this->electronicMail;
    }

    /**
     * @param  null|ElectronicMail $electronicMail
     * @return static
     */
    public function setElectronicMail(
        ?ElectronicMail $electronicMail = null
    ): static {
        $this->electronicMail = $electronicMail;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetElectronicMail(): static
    {
        $this->electronicMail = null;

        return $this;
    }

    /**
     * @return null|array<Note>
     */
    public function getNote(): ?array
    {
        return $this->note;
    }

    /**
     * @param  null|array<Note> $note
     * @return static
     */
    public function setNote(
        ?array $note = null
    ): static {
        $this->note = $note;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetNote(): static
    {
        $this->note = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearNote(): static
    {
        $this->note = [];

        return $this;
    }

    /**
     * @return null|Note
     */
    public function firstNote(): ?Note
    {
        $note = $this->note ?? [];
        $note = InvoiceSuiteArrayUtils::first($note);

        if (false === $note) {
            return null;
        }

        return $note;
    }

    /**
     * @return null|Note
     */
    public function lastNote(): ?Note
    {
        $note = $this->note ?? [];
        $note = InvoiceSuiteArrayUtils::last($note);

        if (false === $note) {
            return null;
        }

        return $note;
    }

    /**
     * @param  Note   $note
     * @return static
     */
    public function addToNote(
        Note $note
    ): static {
        $this->note[] = $note;

        return $this;
    }

    /**
     * @return Note
     */
    public function addToNoteWithCreate(): Note
    {
        $this->addToNote($note = new Note());

        return $note;
    }

    /**
     * @param  Note   $note
     * @return static
     */
    public function addOnceToNote(
        Note $note
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->note)) {
            $this->note = [];
        }

        $this->note[0] = $note;

        return $this;
    }

    /**
     * @return Note
     */
    public function addOnceToNoteWithCreate(): Note
    {
        if (!InvoiceSuiteArrayUtils::is($this->note)) {
            $this->note = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->note)) {
            $this->addOnceToNote(new Note());
        }

        return $this->note[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Note): mixed $callback
     * @return static
     */
    public function forEachNote(
        callable $callback
    ): static {
        foreach ($this->note ?? [] as $note) {
            $callback($note);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Note): mixed  $callback
     * @return array<array-key, Note>
     */
    public function filterNotes(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->note ?? [], $callback);
    }

    /**
     * @return null|array<OtherCommunication>
     */
    public function getOtherCommunication(): ?array
    {
        return $this->otherCommunication;
    }

    /**
     * @param  null|array<OtherCommunication> $otherCommunication
     * @return static
     */
    public function setOtherCommunication(
        ?array $otherCommunication = null
    ): static {
        $this->otherCommunication = $otherCommunication;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetOtherCommunication(): static
    {
        $this->otherCommunication = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearOtherCommunication(): static
    {
        $this->otherCommunication = [];

        return $this;
    }

    /**
     * @return null|OtherCommunication
     */
    public function firstOtherCommunication(): ?OtherCommunication
    {
        $otherCommunication = $this->otherCommunication ?? [];
        $otherCommunication = InvoiceSuiteArrayUtils::first($otherCommunication);

        if (false === $otherCommunication) {
            return null;
        }

        return $otherCommunication;
    }

    /**
     * @return null|OtherCommunication
     */
    public function lastOtherCommunication(): ?OtherCommunication
    {
        $otherCommunication = $this->otherCommunication ?? [];
        $otherCommunication = InvoiceSuiteArrayUtils::last($otherCommunication);

        if (false === $otherCommunication) {
            return null;
        }

        return $otherCommunication;
    }

    /**
     * @param  OtherCommunication $otherCommunication
     * @return static
     */
    public function addToOtherCommunication(
        OtherCommunication $otherCommunication
    ): static {
        $this->otherCommunication[] = $otherCommunication;

        return $this;
    }

    /**
     * @return OtherCommunication
     */
    public function addToOtherCommunicationWithCreate(): OtherCommunication
    {
        $this->addToOtherCommunication($otherCommunication = new OtherCommunication());

        return $otherCommunication;
    }

    /**
     * @param  OtherCommunication $otherCommunication
     * @return static
     */
    public function addOnceToOtherCommunication(
        OtherCommunication $otherCommunication
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->otherCommunication)) {
            $this->otherCommunication = [];
        }

        $this->otherCommunication[0] = $otherCommunication;

        return $this;
    }

    /**
     * @return OtherCommunication
     */
    public function addOnceToOtherCommunicationWithCreate(): OtherCommunication
    {
        if (!InvoiceSuiteArrayUtils::is($this->otherCommunication)) {
            $this->otherCommunication = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->otherCommunication)) {
            $this->addOnceToOtherCommunication(new OtherCommunication());
        }

        return $this->otherCommunication[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(OtherCommunication): mixed $callback
     * @return static
     */
    public function forEachOtherCommunication(
        callable $callback
    ): static {
        foreach ($this->otherCommunication ?? [] as $otherCommunication) {
            $callback($otherCommunication);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(OtherCommunication): mixed  $callback
     * @return array<array-key, OtherCommunication>
     */
    public function filterOtherCommunications(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->otherCommunication ?? [], $callback);
    }
}
