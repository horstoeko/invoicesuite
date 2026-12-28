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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Note;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\SubstitutionStatusCode;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL order line aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class OrderLineType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|SubstitutionStatusCode
     */
    #[JMS\Accessor(getter: 'getSubstitutionStatusCode', setter: 'setSubstitutionStatusCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SubstitutionStatusCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\SubstitutionStatusCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $substitutionStatusCode;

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
     * @var null|LineItem
     */
    #[JMS\Accessor(getter: 'getLineItem', setter: 'setLineItem')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('LineItem')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\LineItem')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $lineItem;

    /**
     * @var null|array<SellerProposedSubstituteLineItem>
     */
    #[JMS\Accessor(getter: 'getSellerProposedSubstituteLineItem', setter: 'setSellerProposedSubstituteLineItem')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SellerProposedSubstituteLineItem')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\SellerProposedSubstituteLineItem>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'SellerProposedSubstituteLineItem', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $sellerProposedSubstituteLineItem;

    /**
     * @var null|array<SellerSubstitutedLineItem>
     */
    #[JMS\Accessor(getter: 'getSellerSubstitutedLineItem', setter: 'setSellerSubstitutedLineItem')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SellerSubstitutedLineItem')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\SellerSubstitutedLineItem>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'SellerSubstitutedLineItem', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $sellerSubstitutedLineItem;

    /**
     * @var null|array<BuyerProposedSubstituteLineItem>
     */
    #[JMS\Accessor(getter: 'getBuyerProposedSubstituteLineItem', setter: 'setBuyerProposedSubstituteLineItem')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('BuyerProposedSubstituteLineItem')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\BuyerProposedSubstituteLineItem>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'BuyerProposedSubstituteLineItem', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $buyerProposedSubstituteLineItem;

    /**
     * @var null|CatalogueLineReference
     */
    #[JMS\Accessor(getter: 'getCatalogueLineReference', setter: 'setCatalogueLineReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('CatalogueLineReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\CatalogueLineReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $catalogueLineReference;

    /**
     * @var null|QuotationLineReference
     */
    #[JMS\Accessor(getter: 'getQuotationLineReference', setter: 'setQuotationLineReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('QuotationLineReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\QuotationLineReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $quotationLineReference;

    /**
     * @var null|array<OrderLineReference>
     */
    #[JMS\Accessor(getter: 'getOrderLineReference', setter: 'setOrderLineReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('OrderLineReference')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\OrderLineReference>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'OrderLineReference', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $orderLineReference;

    /**
     * @var null|array<DocumentReference>
     */
    #[JMS\Accessor(getter: 'getDocumentReference', setter: 'setDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DocumentReference')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\DocumentReference>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'DocumentReference', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $documentReference;

    /**
     * @return null|SubstitutionStatusCode
     */
    public function getSubstitutionStatusCode(): ?SubstitutionStatusCode
    {
        return $this->substitutionStatusCode;
    }

    /**
     * @return SubstitutionStatusCode
     */
    public function getSubstitutionStatusCodeWithCreate(): SubstitutionStatusCode
    {
        $this->substitutionStatusCode ??= new SubstitutionStatusCode();

        return $this->substitutionStatusCode;
    }

    /**
     * @param  null|SubstitutionStatusCode $substitutionStatusCode
     * @return static
     */
    public function setSubstitutionStatusCode(
        ?SubstitutionStatusCode $substitutionStatusCode = null
    ): static {
        $this->substitutionStatusCode = $substitutionStatusCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSubstitutionStatusCode(): static
    {
        $this->substitutionStatusCode = null;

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
     * @return null|LineItem
     */
    public function getLineItem(): ?LineItem
    {
        return $this->lineItem;
    }

    /**
     * @return LineItem
     */
    public function getLineItemWithCreate(): LineItem
    {
        $this->lineItem ??= new LineItem();

        return $this->lineItem;
    }

    /**
     * @param  null|LineItem $lineItem
     * @return static
     */
    public function setLineItem(
        ?LineItem $lineItem = null
    ): static {
        $this->lineItem = $lineItem;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLineItem(): static
    {
        $this->lineItem = null;

        return $this;
    }

    /**
     * @return null|array<SellerProposedSubstituteLineItem>
     */
    public function getSellerProposedSubstituteLineItem(): ?array
    {
        return $this->sellerProposedSubstituteLineItem;
    }

    /**
     * @param  null|array<SellerProposedSubstituteLineItem> $sellerProposedSubstituteLineItem
     * @return static
     */
    public function setSellerProposedSubstituteLineItem(
        ?array $sellerProposedSubstituteLineItem = null
    ): static {
        $this->sellerProposedSubstituteLineItem = $sellerProposedSubstituteLineItem;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSellerProposedSubstituteLineItem(): static
    {
        $this->sellerProposedSubstituteLineItem = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearSellerProposedSubstituteLineItem(): static
    {
        $this->sellerProposedSubstituteLineItem = [];

        return $this;
    }

    /**
     * @return null|SellerProposedSubstituteLineItem
     */
    public function firstSellerProposedSubstituteLineItem(): ?SellerProposedSubstituteLineItem
    {
        $sellerProposedSubstituteLineItem = $this->sellerProposedSubstituteLineItem ?? [];
        $sellerProposedSubstituteLineItem = InvoiceSuiteArrayUtils::first($sellerProposedSubstituteLineItem);

        if (false === $sellerProposedSubstituteLineItem) {
            return null;
        }

        return $sellerProposedSubstituteLineItem;
    }

    /**
     * @return null|SellerProposedSubstituteLineItem
     */
    public function lastSellerProposedSubstituteLineItem(): ?SellerProposedSubstituteLineItem
    {
        $sellerProposedSubstituteLineItem = $this->sellerProposedSubstituteLineItem ?? [];
        $sellerProposedSubstituteLineItem = InvoiceSuiteArrayUtils::last($sellerProposedSubstituteLineItem);

        if (false === $sellerProposedSubstituteLineItem) {
            return null;
        }

        return $sellerProposedSubstituteLineItem;
    }

    /**
     * @param  SellerProposedSubstituteLineItem $sellerProposedSubstituteLineItem
     * @return static
     */
    public function addToSellerProposedSubstituteLineItem(
        SellerProposedSubstituteLineItem $sellerProposedSubstituteLineItem,
    ): static {
        $this->sellerProposedSubstituteLineItem[] = $sellerProposedSubstituteLineItem;

        return $this;
    }

    /**
     * @return SellerProposedSubstituteLineItem
     */
    public function addToSellerProposedSubstituteLineItemWithCreate(): SellerProposedSubstituteLineItem
    {
        $this->addToSellerProposedSubstituteLineItem($sellerProposedSubstituteLineItem = new SellerProposedSubstituteLineItem());

        return $sellerProposedSubstituteLineItem;
    }

    /**
     * @param  SellerProposedSubstituteLineItem $sellerProposedSubstituteLineItem
     * @return static
     */
    public function addOnceToSellerProposedSubstituteLineItem(
        SellerProposedSubstituteLineItem $sellerProposedSubstituteLineItem,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->sellerProposedSubstituteLineItem)) {
            $this->sellerProposedSubstituteLineItem = [];
        }

        $this->sellerProposedSubstituteLineItem[0] = $sellerProposedSubstituteLineItem;

        return $this;
    }

    /**
     * @return SellerProposedSubstituteLineItem
     */
    public function addOnceToSellerProposedSubstituteLineItemWithCreate(): SellerProposedSubstituteLineItem
    {
        if (!InvoiceSuiteArrayUtils::is($this->sellerProposedSubstituteLineItem)) {
            $this->sellerProposedSubstituteLineItem = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->sellerProposedSubstituteLineItem)) {
            $this->addOnceToSellerProposedSubstituteLineItem(new SellerProposedSubstituteLineItem());
        }

        return $this->sellerProposedSubstituteLineItem[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(SellerProposedSubstituteLineItem): mixed $callback
     * @return static
     */
    public function forEachSellerProposedSubstituteLineItem(
        callable $callback
    ): static {
        foreach ($this->sellerProposedSubstituteLineItem ?? [] as $sellerProposedSubstituteLineItem) {
            $callback($sellerProposedSubstituteLineItem);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(SellerProposedSubstituteLineItem): mixed  $callback
     * @return array<array-key, SellerProposedSubstituteLineItem>
     */
    public function filterSellerProposedSubstituteLineItems(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->sellerProposedSubstituteLineItem ?? [], $callback);
    }

    /**
     * @return null|array<SellerSubstitutedLineItem>
     */
    public function getSellerSubstitutedLineItem(): ?array
    {
        return $this->sellerSubstitutedLineItem;
    }

    /**
     * @param  null|array<SellerSubstitutedLineItem> $sellerSubstitutedLineItem
     * @return static
     */
    public function setSellerSubstitutedLineItem(
        ?array $sellerSubstitutedLineItem = null
    ): static {
        $this->sellerSubstitutedLineItem = $sellerSubstitutedLineItem;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSellerSubstitutedLineItem(): static
    {
        $this->sellerSubstitutedLineItem = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearSellerSubstitutedLineItem(): static
    {
        $this->sellerSubstitutedLineItem = [];

        return $this;
    }

    /**
     * @return null|SellerSubstitutedLineItem
     */
    public function firstSellerSubstitutedLineItem(): ?SellerSubstitutedLineItem
    {
        $sellerSubstitutedLineItem = $this->sellerSubstitutedLineItem ?? [];
        $sellerSubstitutedLineItem = InvoiceSuiteArrayUtils::first($sellerSubstitutedLineItem);

        if (false === $sellerSubstitutedLineItem) {
            return null;
        }

        return $sellerSubstitutedLineItem;
    }

    /**
     * @return null|SellerSubstitutedLineItem
     */
    public function lastSellerSubstitutedLineItem(): ?SellerSubstitutedLineItem
    {
        $sellerSubstitutedLineItem = $this->sellerSubstitutedLineItem ?? [];
        $sellerSubstitutedLineItem = InvoiceSuiteArrayUtils::last($sellerSubstitutedLineItem);

        if (false === $sellerSubstitutedLineItem) {
            return null;
        }

        return $sellerSubstitutedLineItem;
    }

    /**
     * @param  SellerSubstitutedLineItem $sellerSubstitutedLineItem
     * @return static
     */
    public function addToSellerSubstitutedLineItem(
        SellerSubstitutedLineItem $sellerSubstitutedLineItem
    ): static {
        $this->sellerSubstitutedLineItem[] = $sellerSubstitutedLineItem;

        return $this;
    }

    /**
     * @return SellerSubstitutedLineItem
     */
    public function addToSellerSubstitutedLineItemWithCreate(): SellerSubstitutedLineItem
    {
        $this->addToSellerSubstitutedLineItem($sellerSubstitutedLineItem = new SellerSubstitutedLineItem());

        return $sellerSubstitutedLineItem;
    }

    /**
     * @param  SellerSubstitutedLineItem $sellerSubstitutedLineItem
     * @return static
     */
    public function addOnceToSellerSubstitutedLineItem(
        SellerSubstitutedLineItem $sellerSubstitutedLineItem
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->sellerSubstitutedLineItem)) {
            $this->sellerSubstitutedLineItem = [];
        }

        $this->sellerSubstitutedLineItem[0] = $sellerSubstitutedLineItem;

        return $this;
    }

    /**
     * @return SellerSubstitutedLineItem
     */
    public function addOnceToSellerSubstitutedLineItemWithCreate(): SellerSubstitutedLineItem
    {
        if (!InvoiceSuiteArrayUtils::is($this->sellerSubstitutedLineItem)) {
            $this->sellerSubstitutedLineItem = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->sellerSubstitutedLineItem)) {
            $this->addOnceToSellerSubstitutedLineItem(new SellerSubstitutedLineItem());
        }

        return $this->sellerSubstitutedLineItem[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(SellerSubstitutedLineItem): mixed $callback
     * @return static
     */
    public function forEachSellerSubstitutedLineItem(
        callable $callback
    ): static {
        foreach ($this->sellerSubstitutedLineItem ?? [] as $sellerSubstitutedLineItem) {
            $callback($sellerSubstitutedLineItem);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(SellerSubstitutedLineItem): mixed  $callback
     * @return array<array-key, SellerSubstitutedLineItem>
     */
    public function filterSellerSubstitutedLineItems(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->sellerSubstitutedLineItem ?? [], $callback);
    }

    /**
     * @return null|array<BuyerProposedSubstituteLineItem>
     */
    public function getBuyerProposedSubstituteLineItem(): ?array
    {
        return $this->buyerProposedSubstituteLineItem;
    }

    /**
     * @param  null|array<BuyerProposedSubstituteLineItem> $buyerProposedSubstituteLineItem
     * @return static
     */
    public function setBuyerProposedSubstituteLineItem(
        ?array $buyerProposedSubstituteLineItem = null
    ): static {
        $this->buyerProposedSubstituteLineItem = $buyerProposedSubstituteLineItem;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetBuyerProposedSubstituteLineItem(): static
    {
        $this->buyerProposedSubstituteLineItem = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearBuyerProposedSubstituteLineItem(): static
    {
        $this->buyerProposedSubstituteLineItem = [];

        return $this;
    }

    /**
     * @return null|BuyerProposedSubstituteLineItem
     */
    public function firstBuyerProposedSubstituteLineItem(): ?BuyerProposedSubstituteLineItem
    {
        $buyerProposedSubstituteLineItem = $this->buyerProposedSubstituteLineItem ?? [];
        $buyerProposedSubstituteLineItem = InvoiceSuiteArrayUtils::first($buyerProposedSubstituteLineItem);

        if (false === $buyerProposedSubstituteLineItem) {
            return null;
        }

        return $buyerProposedSubstituteLineItem;
    }

    /**
     * @return null|BuyerProposedSubstituteLineItem
     */
    public function lastBuyerProposedSubstituteLineItem(): ?BuyerProposedSubstituteLineItem
    {
        $buyerProposedSubstituteLineItem = $this->buyerProposedSubstituteLineItem ?? [];
        $buyerProposedSubstituteLineItem = InvoiceSuiteArrayUtils::last($buyerProposedSubstituteLineItem);

        if (false === $buyerProposedSubstituteLineItem) {
            return null;
        }

        return $buyerProposedSubstituteLineItem;
    }

    /**
     * @param  BuyerProposedSubstituteLineItem $buyerProposedSubstituteLineItem
     * @return static
     */
    public function addToBuyerProposedSubstituteLineItem(
        BuyerProposedSubstituteLineItem $buyerProposedSubstituteLineItem,
    ): static {
        $this->buyerProposedSubstituteLineItem[] = $buyerProposedSubstituteLineItem;

        return $this;
    }

    /**
     * @return BuyerProposedSubstituteLineItem
     */
    public function addToBuyerProposedSubstituteLineItemWithCreate(): BuyerProposedSubstituteLineItem
    {
        $this->addToBuyerProposedSubstituteLineItem($buyerProposedSubstituteLineItem = new BuyerProposedSubstituteLineItem());

        return $buyerProposedSubstituteLineItem;
    }

    /**
     * @param  BuyerProposedSubstituteLineItem $buyerProposedSubstituteLineItem
     * @return static
     */
    public function addOnceToBuyerProposedSubstituteLineItem(
        BuyerProposedSubstituteLineItem $buyerProposedSubstituteLineItem,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->buyerProposedSubstituteLineItem)) {
            $this->buyerProposedSubstituteLineItem = [];
        }

        $this->buyerProposedSubstituteLineItem[0] = $buyerProposedSubstituteLineItem;

        return $this;
    }

    /**
     * @return BuyerProposedSubstituteLineItem
     */
    public function addOnceToBuyerProposedSubstituteLineItemWithCreate(): BuyerProposedSubstituteLineItem
    {
        if (!InvoiceSuiteArrayUtils::is($this->buyerProposedSubstituteLineItem)) {
            $this->buyerProposedSubstituteLineItem = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->buyerProposedSubstituteLineItem)) {
            $this->addOnceToBuyerProposedSubstituteLineItem(new BuyerProposedSubstituteLineItem());
        }

        return $this->buyerProposedSubstituteLineItem[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(BuyerProposedSubstituteLineItem): mixed $callback
     * @return static
     */
    public function forEachBuyerProposedSubstituteLineItem(
        callable $callback
    ): static {
        foreach ($this->buyerProposedSubstituteLineItem ?? [] as $buyerProposedSubstituteLineItem) {
            $callback($buyerProposedSubstituteLineItem);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(BuyerProposedSubstituteLineItem): mixed  $callback
     * @return array<array-key, BuyerProposedSubstituteLineItem>
     */
    public function filterBuyerProposedSubstituteLineItems(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->buyerProposedSubstituteLineItem ?? [], $callback);
    }

    /**
     * @return null|CatalogueLineReference
     */
    public function getCatalogueLineReference(): ?CatalogueLineReference
    {
        return $this->catalogueLineReference;
    }

    /**
     * @return CatalogueLineReference
     */
    public function getCatalogueLineReferenceWithCreate(): CatalogueLineReference
    {
        $this->catalogueLineReference ??= new CatalogueLineReference();

        return $this->catalogueLineReference;
    }

    /**
     * @param  null|CatalogueLineReference $catalogueLineReference
     * @return static
     */
    public function setCatalogueLineReference(
        ?CatalogueLineReference $catalogueLineReference = null
    ): static {
        $this->catalogueLineReference = $catalogueLineReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCatalogueLineReference(): static
    {
        $this->catalogueLineReference = null;

        return $this;
    }

    /**
     * @return null|QuotationLineReference
     */
    public function getQuotationLineReference(): ?QuotationLineReference
    {
        return $this->quotationLineReference;
    }

    /**
     * @return QuotationLineReference
     */
    public function getQuotationLineReferenceWithCreate(): QuotationLineReference
    {
        $this->quotationLineReference ??= new QuotationLineReference();

        return $this->quotationLineReference;
    }

    /**
     * @param  null|QuotationLineReference $quotationLineReference
     * @return static
     */
    public function setQuotationLineReference(
        ?QuotationLineReference $quotationLineReference = null
    ): static {
        $this->quotationLineReference = $quotationLineReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetQuotationLineReference(): static
    {
        $this->quotationLineReference = null;

        return $this;
    }

    /**
     * @return null|array<OrderLineReference>
     */
    public function getOrderLineReference(): ?array
    {
        return $this->orderLineReference;
    }

    /**
     * @param  null|array<OrderLineReference> $orderLineReference
     * @return static
     */
    public function setOrderLineReference(
        ?array $orderLineReference = null
    ): static {
        $this->orderLineReference = $orderLineReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetOrderLineReference(): static
    {
        $this->orderLineReference = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearOrderLineReference(): static
    {
        $this->orderLineReference = [];

        return $this;
    }

    /**
     * @return null|OrderLineReference
     */
    public function firstOrderLineReference(): ?OrderLineReference
    {
        $orderLineReference = $this->orderLineReference ?? [];
        $orderLineReference = InvoiceSuiteArrayUtils::first($orderLineReference);

        if (false === $orderLineReference) {
            return null;
        }

        return $orderLineReference;
    }

    /**
     * @return null|OrderLineReference
     */
    public function lastOrderLineReference(): ?OrderLineReference
    {
        $orderLineReference = $this->orderLineReference ?? [];
        $orderLineReference = InvoiceSuiteArrayUtils::last($orderLineReference);

        if (false === $orderLineReference) {
            return null;
        }

        return $orderLineReference;
    }

    /**
     * @param  OrderLineReference $orderLineReference
     * @return static
     */
    public function addToOrderLineReference(
        OrderLineReference $orderLineReference
    ): static {
        $this->orderLineReference[] = $orderLineReference;

        return $this;
    }

    /**
     * @return OrderLineReference
     */
    public function addToOrderLineReferenceWithCreate(): OrderLineReference
    {
        $this->addToOrderLineReference($orderLineReference = new OrderLineReference());

        return $orderLineReference;
    }

    /**
     * @param  OrderLineReference $orderLineReference
     * @return static
     */
    public function addOnceToOrderLineReference(
        OrderLineReference $orderLineReference
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->orderLineReference)) {
            $this->orderLineReference = [];
        }

        $this->orderLineReference[0] = $orderLineReference;

        return $this;
    }

    /**
     * @return OrderLineReference
     */
    public function addOnceToOrderLineReferenceWithCreate(): OrderLineReference
    {
        if (!InvoiceSuiteArrayUtils::is($this->orderLineReference)) {
            $this->orderLineReference = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->orderLineReference)) {
            $this->addOnceToOrderLineReference(new OrderLineReference());
        }

        return $this->orderLineReference[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(OrderLineReference): mixed $callback
     * @return static
     */
    public function forEachOrderLineReference(
        callable $callback
    ): static {
        foreach ($this->orderLineReference ?? [] as $orderLineReference) {
            $callback($orderLineReference);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(OrderLineReference): mixed  $callback
     * @return array<array-key, OrderLineReference>
     */
    public function filterOrderLineReferences(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->orderLineReference ?? [], $callback);
    }

    /**
     * @return null|array<DocumentReference>
     */
    public function getDocumentReference(): ?array
    {
        return $this->documentReference;
    }

    /**
     * @param  null|array<DocumentReference> $documentReference
     * @return static
     */
    public function setDocumentReference(
        ?array $documentReference = null
    ): static {
        $this->documentReference = $documentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDocumentReference(): static
    {
        $this->documentReference = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearDocumentReference(): static
    {
        $this->documentReference = [];

        return $this;
    }

    /**
     * @return null|DocumentReference
     */
    public function firstDocumentReference(): ?DocumentReference
    {
        $documentReference = $this->documentReference ?? [];
        $documentReference = InvoiceSuiteArrayUtils::first($documentReference);

        if (false === $documentReference) {
            return null;
        }

        return $documentReference;
    }

    /**
     * @return null|DocumentReference
     */
    public function lastDocumentReference(): ?DocumentReference
    {
        $documentReference = $this->documentReference ?? [];
        $documentReference = InvoiceSuiteArrayUtils::last($documentReference);

        if (false === $documentReference) {
            return null;
        }

        return $documentReference;
    }

    /**
     * @param  DocumentReference $documentReference
     * @return static
     */
    public function addToDocumentReference(
        DocumentReference $documentReference
    ): static {
        $this->documentReference[] = $documentReference;

        return $this;
    }

    /**
     * @return DocumentReference
     */
    public function addToDocumentReferenceWithCreate(): DocumentReference
    {
        $this->addToDocumentReference($documentReference = new DocumentReference());

        return $documentReference;
    }

    /**
     * @param  DocumentReference $documentReference
     * @return static
     */
    public function addOnceToDocumentReference(
        DocumentReference $documentReference
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->documentReference)) {
            $this->documentReference = [];
        }

        $this->documentReference[0] = $documentReference;

        return $this;
    }

    /**
     * @return DocumentReference
     */
    public function addOnceToDocumentReferenceWithCreate(): DocumentReference
    {
        if (!InvoiceSuiteArrayUtils::is($this->documentReference)) {
            $this->documentReference = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->documentReference)) {
            $this->addOnceToDocumentReference(new DocumentReference());
        }

        return $this->documentReference[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(DocumentReference): mixed $callback
     * @return static
     */
    public function forEachDocumentReference(
        callable $callback
    ): static {
        foreach ($this->documentReference ?? [] as $documentReference) {
            $callback($documentReference);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(DocumentReference): mixed  $callback
     * @return array<array-key, DocumentReference>
     */
    public function filterDocumentReferences(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->documentReference ?? [], $callback);
    }
}
