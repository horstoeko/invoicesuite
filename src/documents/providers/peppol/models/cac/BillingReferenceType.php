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
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL billing reference aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class BillingReferenceType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|InvoiceDocumentReference
     */
    #[JMS\Accessor(getter: 'getInvoiceDocumentReference', setter: 'setInvoiceDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('InvoiceDocumentReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\InvoiceDocumentReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $invoiceDocumentReference;

    /**
     * @var null|SelfBilledInvoiceDocumentReference
     */
    #[JMS\Accessor(getter: 'getSelfBilledInvoiceDocumentReference', setter: 'setSelfBilledInvoiceDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SelfBilledInvoiceDocumentReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\SelfBilledInvoiceDocumentReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $selfBilledInvoiceDocumentReference;

    /**
     * @var null|CreditNoteDocumentReference
     */
    #[JMS\Accessor(getter: 'getCreditNoteDocumentReference', setter: 'setCreditNoteDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('CreditNoteDocumentReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\CreditNoteDocumentReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $creditNoteDocumentReference;

    /**
     * @var null|SelfBilledCreditNoteDocumentReference
     */
    #[JMS\Accessor(getter: 'getSelfBilledCreditNoteDocumentReference', setter: 'setSelfBilledCreditNoteDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SelfBilledCreditNoteDocumentReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\SelfBilledCreditNoteDocumentReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $selfBilledCreditNoteDocumentReference;

    /**
     * @var null|DebitNoteDocumentReference
     */
    #[JMS\Accessor(getter: 'getDebitNoteDocumentReference', setter: 'setDebitNoteDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DebitNoteDocumentReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\DebitNoteDocumentReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $debitNoteDocumentReference;

    /**
     * @var null|ReminderDocumentReference
     */
    #[JMS\Accessor(getter: 'getReminderDocumentReference', setter: 'setReminderDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ReminderDocumentReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\ReminderDocumentReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $reminderDocumentReference;

    /**
     * @var null|AdditionalDocumentReference
     */
    #[JMS\Accessor(getter: 'getAdditionalDocumentReference', setter: 'setAdditionalDocumentReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AdditionalDocumentReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\AdditionalDocumentReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $additionalDocumentReference;

    /**
     * @var null|array<BillingReferenceLine>
     */
    #[JMS\Accessor(getter: 'getBillingReferenceLine', setter: 'setBillingReferenceLine')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('BillingReferenceLine')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\BillingReferenceLine>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'BillingReferenceLine', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $billingReferenceLine;

    /**
     * @return null|InvoiceDocumentReference
     */
    public function getInvoiceDocumentReference(): ?InvoiceDocumentReference
    {
        return $this->invoiceDocumentReference;
    }

    /**
     * @return InvoiceDocumentReference
     */
    public function getInvoiceDocumentReferenceWithCreate(): InvoiceDocumentReference
    {
        $this->invoiceDocumentReference ??= new InvoiceDocumentReference();

        return $this->invoiceDocumentReference;
    }

    /**
     * @param  null|InvoiceDocumentReference $invoiceDocumentReference
     * @return static
     */
    public function setInvoiceDocumentReference(
        ?InvoiceDocumentReference $invoiceDocumentReference = null
    ): static {
        $this->invoiceDocumentReference = $invoiceDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetInvoiceDocumentReference(): static
    {
        $this->invoiceDocumentReference = null;

        return $this;
    }

    /**
     * @return null|SelfBilledInvoiceDocumentReference
     */
    public function getSelfBilledInvoiceDocumentReference(): ?SelfBilledInvoiceDocumentReference
    {
        return $this->selfBilledInvoiceDocumentReference;
    }

    /**
     * @return SelfBilledInvoiceDocumentReference
     */
    public function getSelfBilledInvoiceDocumentReferenceWithCreate(): SelfBilledInvoiceDocumentReference
    {
        $this->selfBilledInvoiceDocumentReference ??= new SelfBilledInvoiceDocumentReference();

        return $this->selfBilledInvoiceDocumentReference;
    }

    /**
     * @param  null|SelfBilledInvoiceDocumentReference $selfBilledInvoiceDocumentReference
     * @return static
     */
    public function setSelfBilledInvoiceDocumentReference(
        ?SelfBilledInvoiceDocumentReference $selfBilledInvoiceDocumentReference = null,
    ): static {
        $this->selfBilledInvoiceDocumentReference = $selfBilledInvoiceDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSelfBilledInvoiceDocumentReference(): static
    {
        $this->selfBilledInvoiceDocumentReference = null;

        return $this;
    }

    /**
     * @return null|CreditNoteDocumentReference
     */
    public function getCreditNoteDocumentReference(): ?CreditNoteDocumentReference
    {
        return $this->creditNoteDocumentReference;
    }

    /**
     * @return CreditNoteDocumentReference
     */
    public function getCreditNoteDocumentReferenceWithCreate(): CreditNoteDocumentReference
    {
        $this->creditNoteDocumentReference ??= new CreditNoteDocumentReference();

        return $this->creditNoteDocumentReference;
    }

    /**
     * @param  null|CreditNoteDocumentReference $creditNoteDocumentReference
     * @return static
     */
    public function setCreditNoteDocumentReference(
        ?CreditNoteDocumentReference $creditNoteDocumentReference = null,
    ): static {
        $this->creditNoteDocumentReference = $creditNoteDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCreditNoteDocumentReference(): static
    {
        $this->creditNoteDocumentReference = null;

        return $this;
    }

    /**
     * @return null|SelfBilledCreditNoteDocumentReference
     */
    public function getSelfBilledCreditNoteDocumentReference(): ?SelfBilledCreditNoteDocumentReference
    {
        return $this->selfBilledCreditNoteDocumentReference;
    }

    /**
     * @return SelfBilledCreditNoteDocumentReference
     */
    public function getSelfBilledCreditNoteDocumentReferenceWithCreate(): SelfBilledCreditNoteDocumentReference
    {
        $this->selfBilledCreditNoteDocumentReference ??= new SelfBilledCreditNoteDocumentReference();

        return $this->selfBilledCreditNoteDocumentReference;
    }

    /**
     * @param  null|SelfBilledCreditNoteDocumentReference $selfBilledCreditNoteDocumentReference
     * @return static
     */
    public function setSelfBilledCreditNoteDocumentReference(
        ?SelfBilledCreditNoteDocumentReference $selfBilledCreditNoteDocumentReference = null,
    ): static {
        $this->selfBilledCreditNoteDocumentReference = $selfBilledCreditNoteDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSelfBilledCreditNoteDocumentReference(): static
    {
        $this->selfBilledCreditNoteDocumentReference = null;

        return $this;
    }

    /**
     * @return null|DebitNoteDocumentReference
     */
    public function getDebitNoteDocumentReference(): ?DebitNoteDocumentReference
    {
        return $this->debitNoteDocumentReference;
    }

    /**
     * @return DebitNoteDocumentReference
     */
    public function getDebitNoteDocumentReferenceWithCreate(): DebitNoteDocumentReference
    {
        $this->debitNoteDocumentReference ??= new DebitNoteDocumentReference();

        return $this->debitNoteDocumentReference;
    }

    /**
     * @param  null|DebitNoteDocumentReference $debitNoteDocumentReference
     * @return static
     */
    public function setDebitNoteDocumentReference(
        ?DebitNoteDocumentReference $debitNoteDocumentReference = null,
    ): static {
        $this->debitNoteDocumentReference = $debitNoteDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDebitNoteDocumentReference(): static
    {
        $this->debitNoteDocumentReference = null;

        return $this;
    }

    /**
     * @return null|ReminderDocumentReference
     */
    public function getReminderDocumentReference(): ?ReminderDocumentReference
    {
        return $this->reminderDocumentReference;
    }

    /**
     * @return ReminderDocumentReference
     */
    public function getReminderDocumentReferenceWithCreate(): ReminderDocumentReference
    {
        $this->reminderDocumentReference ??= new ReminderDocumentReference();

        return $this->reminderDocumentReference;
    }

    /**
     * @param  null|ReminderDocumentReference $reminderDocumentReference
     * @return static
     */
    public function setReminderDocumentReference(
        ?ReminderDocumentReference $reminderDocumentReference = null
    ): static {
        $this->reminderDocumentReference = $reminderDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetReminderDocumentReference(): static
    {
        $this->reminderDocumentReference = null;

        return $this;
    }

    /**
     * @return null|AdditionalDocumentReference
     */
    public function getAdditionalDocumentReference(): ?AdditionalDocumentReference
    {
        return $this->additionalDocumentReference;
    }

    /**
     * @return AdditionalDocumentReference
     */
    public function getAdditionalDocumentReferenceWithCreate(): AdditionalDocumentReference
    {
        $this->additionalDocumentReference ??= new AdditionalDocumentReference();

        return $this->additionalDocumentReference;
    }

    /**
     * @param  null|AdditionalDocumentReference $additionalDocumentReference
     * @return static
     */
    public function setAdditionalDocumentReference(
        ?AdditionalDocumentReference $additionalDocumentReference = null,
    ): static {
        $this->additionalDocumentReference = $additionalDocumentReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAdditionalDocumentReference(): static
    {
        $this->additionalDocumentReference = null;

        return $this;
    }

    /**
     * @return null|array<BillingReferenceLine>
     */
    public function getBillingReferenceLine(): ?array
    {
        return $this->billingReferenceLine;
    }

    /**
     * @param  null|array<BillingReferenceLine> $billingReferenceLine
     * @return static
     */
    public function setBillingReferenceLine(
        ?array $billingReferenceLine = null
    ): static {
        $this->billingReferenceLine = $billingReferenceLine;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetBillingReferenceLine(): static
    {
        $this->billingReferenceLine = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearBillingReferenceLine(): static
    {
        $this->billingReferenceLine = [];

        return $this;
    }

    /**
     * @return null|BillingReferenceLine
     */
    public function firstBillingReferenceLine(): ?BillingReferenceLine
    {
        $billingReferenceLine = $this->billingReferenceLine ?? [];
        $billingReferenceLine = InvoiceSuiteArrayUtils::first($billingReferenceLine);

        if (false === $billingReferenceLine) {
            return null;
        }

        return $billingReferenceLine;
    }

    /**
     * @return null|BillingReferenceLine
     */
    public function lastBillingReferenceLine(): ?BillingReferenceLine
    {
        $billingReferenceLine = $this->billingReferenceLine ?? [];
        $billingReferenceLine = InvoiceSuiteArrayUtils::last($billingReferenceLine);

        if (false === $billingReferenceLine) {
            return null;
        }

        return $billingReferenceLine;
    }

    /**
     * @param  BillingReferenceLine $billingReferenceLine
     * @return static
     */
    public function addToBillingReferenceLine(
        BillingReferenceLine $billingReferenceLine
    ): static {
        $this->billingReferenceLine[] = $billingReferenceLine;

        return $this;
    }

    /**
     * @return BillingReferenceLine
     */
    public function addToBillingReferenceLineWithCreate(): BillingReferenceLine
    {
        $this->addToBillingReferenceLine($billingReferenceLine = new BillingReferenceLine());

        return $billingReferenceLine;
    }

    /**
     * @param  BillingReferenceLine $billingReferenceLine
     * @return static
     */
    public function addOnceToBillingReferenceLine(
        BillingReferenceLine $billingReferenceLine
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->billingReferenceLine)) {
            $this->billingReferenceLine = [];
        }

        $this->billingReferenceLine[0] = $billingReferenceLine;

        return $this;
    }

    /**
     * @return BillingReferenceLine
     */
    public function addOnceToBillingReferenceLineWithCreate(): BillingReferenceLine
    {
        if (!InvoiceSuiteArrayUtils::is($this->billingReferenceLine)) {
            $this->billingReferenceLine = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->billingReferenceLine)) {
            $this->addOnceToBillingReferenceLine(new BillingReferenceLine());
        }

        return $this->billingReferenceLine[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(BillingReferenceLine): mixed $callback
     * @return static
     */
    public function forEachBillingReferenceLine(
        callable $callback
    ): static {
        foreach ($this->billingReferenceLine ?? [] as $billingReferenceLine) {
            $callback($billingReferenceLine);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(BillingReferenceLine): mixed  $callback
     * @return array<array-key, BillingReferenceLine>
     */
    public function filterBillingReferenceLines(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->billingReferenceLine ?? [], $callback);
    }
}
