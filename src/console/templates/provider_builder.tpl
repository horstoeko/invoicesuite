<?php

declare(strict_types=1);

namespace {{NAMESPACE}};

use DateTimeInterface;
use horstoeko\invoicesuite\documents\abstracts\InvoiceSuiteAbstractDocumentFormatBuilder;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteDocumentHeaderDTO;
use horstoeko\invoicesuite\utils\InvoiceSuiteAttachment;

/**
 * Class representing methods for a builder
 */
class {{BUILDER_CLASS_NAME}} extends InvoiceSuiteAbstractDocumentFormatBuilder
{
    /**
     * Create a document by a DTO
     *
     * @param  InvoiceSuiteDocumentHeaderDTO $newDocumentDTO Data-Transfer-Object
     * @return static
     */
    public function createFromDTO(
        InvoiceSuiteDocumentHeaderDTO $newDocumentDTO
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Sets the new document number (e.g. invoice number)
     *
     * @param  null|string $newDocumentNo The document no issued by the seller
     * @return static
     */
    public function setDocumentNo(
        ?string $newDocumentNo = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Sets the new document type code
     *
     * @param  null|string $newDocumentType The type of the document
     * @return static
     */
    public function setDocumentType(
        ?string $newDocumentType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Sets the new document description
     *
     * @param  null|string $newDocumentDescription The documenttype as free text
     * @return static
     */
    public function setDocumentDescription(
        ?string $newDocumentDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Sets the new document language
     *
     * @param  null|string $newDocumentLanguage Language indicator. The language code in which the document was written
     * @return static
     */
    public function setDocumentLanguage(
        ?string $newDocumentLanguage = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Sets the new document date (e.g. invoice date)
     *
     * @param  null|DateTimeInterface $newDocumentDate Date of the document. The date when the document was issued by the seller
     * @return static
     */
    public function setDocumentDate(
        ?DateTimeInterface $newDocumentDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Sets the new document period
     *
     * @param  null|DateTimeInterface $newCompleteDate Contractual due date of the document
     * @return static
     */
    public function setDocumentCompleteDate(
        ?DateTimeInterface $newCompleteDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Sets the new document currency
     *
     * @param  null|string $newDocumentCurrency Code for the invoice currency
     * @return static
     */
    public function setDocumentCurrency(
        ?string $newDocumentCurrency = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Sets the new document tax currency
     *
     * @param  null|string $newDocumentTaxCurrency Code for the tax currency
     * @return static
     */
    public function setDocumentTaxCurrency(
        ?string $newDocumentTaxCurrency = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Sets the new status of the copy indicator
     *
     * @param  null|bool $newDocumentIsCopy Indicates that the document is a copy
     * @return static
     */
    public function setDocumentIsCopy(
        ?bool $newDocumentIsCopy = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Sets the new status of the test indicator
     *
     * @param  null|bool $newDocumentIsTest Indicates that the document is a test
     * @return static
     */
    public function setDocumentIsTest(
        ?bool $newDocumentIsTest = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a note to the document. This clears all added notes
     *
     * @param  null|string $newContent     Free text containing unstructured information that is relevant to the invoice as a whole
     * @param  null|string $newContentCode Code to classify the content of the free text of the invoice
     * @param  null|string $newSubjectCode Qualification of the free text for the invoice
     * @return static
     */
    public function setDocumentNote(
        ?string $newContent = null,
        ?string $newContentCode = null,
        ?string $newSubjectCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a note to the document
     *
     * @param  null|string $newContent     Free text containing unstructured information that is relevant to the invoice as a whole
     * @param  null|string $newContentCode Code to classify the content of the free text of the invoice
     * @param  null|string $newSubjectCode Qualification of the free text for the invoice
     * @return static
     */
    public function addDocumentNote(
        ?string $newContent = null,
        ?string $newContentCode = null,
        ?string $newSubjectCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the start and/or end date of the billing period
     *
     * @param  null|DateTimeInterface $newStartDate   Start of the billing period
     * @param  null|DateTimeInterface $newEndDate     End of the billing period
     * @param  null|string            $newDescription Further information of the billing period (Obsolete)
     * @return static
     */
    public function setDocumentBillingPeriod(
        ?DateTimeInterface $newStartDate = null,
        ?DateTimeInterface $newEndDate = null,
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a the start and/or end date of the billing period
     *
     * @param  null|DateTimeInterface $newStartDate   Start of the billing period
     * @param  null|DateTimeInterface $newEndDate     End of the billing period
     * @param  null|string            $newDescription Further information of the billing period (Obsolete)
     * @return static
     */
    public function addDocumentBillingPeriod(
        ?DateTimeInterface $newStartDate = null,
        ?DateTimeInterface $newEndDate = null,
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a posting reference
     *
     * @param  null|string $newType      Type of the posting reference
     * @param  null|string $newAccountId Posting reference of the byuer
     * @return static
     */
    public function setDocumentPostingReference(
        ?string $newType = null,
        ?string $newAccountId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a posting reference
     *
     * @param  null|string $newType      Type of the posting reference
     * @param  null|string $newAccountId Posting reference of the byuer
     * @return static
     */
    public function addDocumentPostingReference(
        ?string $newType = null,
        ?string $newAccountId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the associated seller's order confirmation.
     *
     * @param  null|string            $newReferenceNumber Seller's order confirmation number
     * @param  null|DateTimeInterface $newReferenceDate   Seller's order confirmation date
     * @return static
     */
    public function setDocumentSellerOrderReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an associated seller's order confirmation.
     *
     * @param  null|string            $newReferenceNumber Seller's order confirmation number
     * @param  null|DateTimeInterface $newReferenceDate   Seller's order confirmation date
     * @return static
     */
    public function addDocumentSellerOrderReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the associated buyer's order
     *
     * @param  null|string            $newReferenceNumber Buyers's order number
     * @param  null|DateTimeInterface $newReferenceDate   Buyer's order date
     * @return static
     */
    public function setDocumentBuyerOrderReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an associated buyer's order
     *
     * @param  null|string            $newReferenceNumber Buyers's order number
     * @param  null|DateTimeInterface $newReferenceDate   Buyer's order date
     * @return static
     */
    public function addDocumentBuyerOrderReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the associated quotation
     *
     * @param  null|string            $newReferenceNumber Quotation number
     * @param  null|DateTimeInterface $newReferenceDate   quotation date
     * @return static
     */
    public function setDocumentQuotationReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an associated quotation
     *
     * @param  null|string            $newReferenceNumber quotation number
     * @param  null|DateTimeInterface $newReferenceDate   quotation date
     * @return static
     */
    public function addDocumentQuotationReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the associated contract
     *
     * @param  string                 $newReferenceNumber Contract number
     * @param  null|DateTimeInterface $newReferenceDate   Contract date
     * @return static
     */
    public function setDocumentContractReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add am associated contract
     *
     * @param  string                 $newReferenceNumber Contract number
     * @param  null|DateTimeInterface $newReferenceDate   Contract date
     * @return static
     */
    public function addDocumentContractReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set an additional associated document
     *
     * @param  null|string                 $newReferenceNumber        Additional document number
     * @param  null|DateTimeInterface      $newReferenceDate          Additional document date
     * @param  null|string                 $newTypeCode               Additional document type code
     * @param  null|string                 $newReferenceTypeCode      Additional document reference-type code
     * @param  null|string                 $newDescription            Additional document description
     * @param  null|InvoiceSuiteAttachment $newInvoiceSuiteAttachment Additional document attachment
     * @return static
     */
    public function setDocumentAdditionalReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null,
        ?string $newTypeCode = null,
        ?string $newReferenceTypeCode = null,
        ?string $newDescription = null,
        ?InvoiceSuiteAttachment $newInvoiceSuiteAttachment = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an additional associated document
     *
     * @param  null|string                 $newReferenceNumber        Additional document number
     * @param  null|DateTimeInterface      $newReferenceDate          Additional document date
     * @param  null|string                 $newTypeCode               Additional document type code
     * @param  null|string                 $newReferenceTypeCode      Additional document reference-type code
     * @param  null|string                 $newDescription            Additional document description
     * @param  null|InvoiceSuiteAttachment $newInvoiceSuiteAttachment Additional document attachment
     * @return static
     */
    public function addDocumentAdditionalReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null,
        ?string $newTypeCode = null,
        ?string $newReferenceTypeCode = null,
        ?string $newDescription = null,
        ?InvoiceSuiteAttachment $newInvoiceSuiteAttachment = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set an additional invoice document (reference to preceding invoice)
     *
     * @param  null|string            $newReferenceNumber Identification of an invoice previously sent
     * @param  null|DateTimeInterface $newReferenceDate   Date of the previous invoice
     * @param  null|string            $newTypeCode        Type code of previous invoice
     * @return static
     */
    public function setDocumentInvoiceReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null,
        ?string $newTypeCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an additional invoice document (reference to preceding invoice)
     *
     * @param  null|string            $newReferenceNumber Identification of an invoice previously sent
     * @param  null|DateTimeInterface $newReferenceDate   Date of the previous invoice
     * @param  null|string            $newTypeCode        Type code of previous invoice
     * @return static
     */
    public function addDocumentInvoiceReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null,
        ?string $newTypeCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set an additional project reference
     *
     * @param  null|string $newReferenceNumber Project number
     * @param  null|string $newName            Project name
     * @return static
     */
    public function setDocumentProjectReference(
        ?string $newReferenceNumber = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an additional project reference
     *
     * @param  null|string $newReferenceNumber Project number
     * @param  null|string $newName            Project name
     * @return static
     */
    public function addDocumentProjectReference(
        ?string $newReferenceNumber = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set an additional ultimate customer order reference
     *
     * @param  null|string            $newReferenceNumber
     * @param  null|DateTimeInterface $newReferenceDate
     * @return static
     */
    public function setDocumentUltimateCustomerOrderReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an additional ultimate customer order reference
     *
     * @param  null|string            $newReferenceNumber
     * @param  null|DateTimeInterface $newReferenceDate
     * @return static
     */
    public function addDocumentUltimateCustomerOrderReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set an additional despatch advice reference
     *
     * @param  null|string            $newReferenceNumber Shipping notification number
     * @param  null|DateTimeInterface $newReferenceDate   Shipping notification date
     * @return static
     */
    public function setDocumentDespatchAdviceReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an additional despatch advice reference
     *
     * @param  null|string            $newReferenceNumber Shipping notification number
     * @param  null|DateTimeInterface $newReferenceDate   Shipping notification date
     * @return static
     */
    public function addDocumentDespatchAdviceReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set an additional receiving advice reference
     *
     * @param  null|string            $newReferenceNumber Receipt notification number
     * @param  null|DateTimeInterface $newReferenceDate   Receipt notification date
     * @return static
     */
    public function setDocumentReceivingAdviceReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set an additional receiving advice reference
     *
     * @param  null|string            $newReferenceNumber Receipt notification number
     * @param  null|DateTimeInterface $newReferenceDate   Receipt notification date
     * @return static
     */
    public function addDocumentReceivingAdviceReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set an additional delivery note
     *
     * @param  null|string            $newReferenceNumber Delivery slip number
     * @param  null|DateTimeInterface $newReferenceDate   Delivery slip date
     * @return static
     */
    public function setDocumentDeliveryNoteReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an additional delivery note
     *
     * @param  null|string            $newReferenceNumber Delivery slip number
     * @param  null|DateTimeInterface $newReferenceDate   Delivery slip date
     * @return static
     */
    public function addDocumentDeliveryNoteReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the date of the delivery
     *
     * @param  null|DateTimeInterface $newDate Actual delivery date
     * @return static
     */
    public function setDocumentSupplyChainEvent(
        ?DateTimeInterface $newDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the identifier assigned by the buyer and used for internal routing
     *
     * @param  null|string $newBuyerReference An identifier assigned by the buyer and used for internal routing
     * @return static
     */
    public function setDocumentBuyerReference(
        ?string $newBuyerReference = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set information on the delivery conditions
     *
     * @param  null|string $newCode The code indicating the type of delivery for these commercial delivery terms. To be selected from the entries in the list UNTDID 4053 + INCOTERMS
     * @return static
     */
    public function setDocumentDeliveryTerms(
        ?string $newCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the name of the seller/supplier party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function setDocumentSellerName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a name of the seller/supplier party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function addDocumentSellerName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a description of the seller/supplier party
     *
     * @param  null|string $newDescription Further legal information that is relevant for the seller
     * @return static
     */
    public function setDocumentSellerDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a description of the seller/supplier party
     *
     * @param  null|string $newDescription Further legal information that is relevant for the seller
     * @return static
     */
    public function addDocumentSellerDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the role code of the Seller trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     */
    public function setDocumentSellerRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add the role code of the Seller trade party.
     *
     * @param  null|string $newRoleCode Party role code (UNTDID 3035)
     * @return static
     */
    public function addDocumentSellerRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the ID of the seller/supplier party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function setDocumentSellerId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the seller/supplier party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function addDocumentSellerId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Global ID of the seller/supplier party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function setDocumentSellerGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the seller/supplier party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function addDocumentSellerGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Tax Registration of the seller/supplier party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function setDocumentSellerTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an Tax Registration to the seller/supplier party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function addDocumentSellerTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the address of the seller/supplier party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function setDocumentSellerAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an address to the seller/supplier party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function addDocumentSellerAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the legal information of the seller/supplier party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function setDocumentSellerLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a legal information of the seller/supplier party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function addDocumentSellerLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the contact information of the seller/supplier party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function setDocumentSellerContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add contact information of the seller/supplier party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function addDocumentSellerContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set communication information of the seller/supplier party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function setDocumentSellerCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add communication information of the seller/supplier party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function addDocumentSellerCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the name of the buyer/customer party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function setDocumentBuyerName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a name of the buyer/customer party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function addDocumentBuyerName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a description of the buyer/customer party
     *
     * @param  null|string $newDescription Additional information about the buyer/customer party
     * @return static
     */
    public function setDocumentBuyerDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a description of the buyer/customer party
     *
     * @param  null|string $newDescription Additional information about the buyer/customer party
     * @return static
     */
    public function addDocumentBuyerDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the role code of the Buyer trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     */
    public function setDocumentBuyerRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add the role code of the Buyer trade party.
     *
     * @param  null|string $newRoleCode Party role code (UNTDID 3035)
     * @return static
     */
    public function addDocumentBuyerRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the ID of the buyer/customer party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function setDocumentBuyerId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the buyer/customer party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function addDocumentBuyerId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Global ID of the buyer/customer party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function setDocumentBuyerGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the buyer/customer party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function addDocumentBuyerGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Tax Registration of the buyer/customer party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function setDocumentBuyerTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an Tax Registration to the buyer/customer party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function addDocumentBuyerTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the address of the buyer/customer party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function setDocumentBuyerAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an address to the buyer/customer party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function addDocumentBuyerAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the legal information of the buyer/customer party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function setDocumentBuyerLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a legal information of the buyer/customer party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function addDocumentBuyerLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the contact information of the buyer/customer party
     *
     * @param  null|string $newPersonName
     * @param  null|string $newDepartmentName
     * @param  null|string $newPhoneNumber
     * @param  null|string $newFaxNumber
     * @param  null|string $newEmailAddress
     * @return static
     */
    public function setDocumentBuyerContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add contact information of the buyer/customer party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function addDocumentBuyerContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set communication information of the buyer/customer party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function setDocumentBuyerCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a communication information of the buyer/customer party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function addDocumentBuyerCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the name of the buyer requisitioner party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function setDocumentBuyerRequisitionerName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a name of the buyer requisitioner party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function addDocumentBuyerRequisitionerName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a description of the buyer requisitioner party
     *
     * @param  null|string $newDescription Additional information about the buyer requisitioner party
     * @return static
     */
    public function setDocumentBuyerRequisitionerDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a description of the buyer requisitioner party
     *
     * @param  null|string $newDescription Additional information about the buyer requisitioner party
     * @return static
     */
    public function addDocumentBuyerRequisitionerDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the role code of the BuyerRequisitioner trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     */
    public function setDocumentBuyerRequisitionerRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add the role code of the BuyerRequisitioner trade party.
     *
     * @param  null|string $newRoleCode Party role code (UNTDID 3035)
     * @return static
     */
    public function addDocumentBuyerRequisitionerRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the ID of the buyer requisitioner party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function setDocumentBuyerRequisitionerId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the buyer requisitioner party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function addDocumentBuyerRequisitionerId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Global ID of the buyer requisitioner party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function setDocumentBuyerRequisitionerGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the buyer requisitioner party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function addDocumentBuyerRequisitionerGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Tax Registration of the buyer requisitioner party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function setDocumentBuyerRequisitionerTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an Tax Registration to the buyer requisitioner party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function addDocumentBuyerRequisitionerTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the address of the buyer requisitioner party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function setDocumentBuyerRequisitionerAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an address to the buyer requisitioner party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function addDocumentBuyerRequisitionerAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the legal information of the buyer requisitioner party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function setDocumentBuyerRequisitionerLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a legal information of the buyer requisitioner party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function addDocumentBuyerRequisitionerLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the contact information of the buyer requisitioner party
     *
     * @param  null|string $newPersonName
     * @param  null|string $newDepartmentName
     * @param  null|string $newPhoneNumber
     * @param  null|string $newFaxNumber
     * @param  null|string $newEmailAddress
     * @return static
     */
    public function setDocumentBuyerRequisitionerContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add contact information of the buyer requisitioner party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function addDocumentBuyerRequisitionerContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set communication information of the buyer requisitioner party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function setDocumentBuyerRequisitionerCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a communication information of the buyer requisitioner party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function addDocumentBuyerRequisitionerCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the name of the seller's tax representative party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function setDocumentSellerTaxRepresentativeName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a name of the seller's tax representative party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function addDocumentSellerTaxRepresentativeName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a description of the seller's tax representative party
     *
     * @param  null|string $newDescription Additional information about the seller's tax representative party
     * @return static
     */
    public function setDocumentSellerTaxRepresentativeDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a description of the seller's tax representative party
     *
     * @param  null|string $newDescription Additional information about the seller's tax representative party
     * @return static
     */
    public function addDocumentSellerTaxRepresentativeDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the role code of the SellerTaxRepresentative trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     */
    public function setDocumentSellerTaxRepresentativeRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add the role code of the SellerTaxRepresentative trade party.
     *
     * @param  null|string $newRoleCode Party role code (UNTDID 3035)
     * @return static
     */
    public function addDocumentSellerTaxRepresentativeRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the ID of the seller's tax representative party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function setDocumentSellerTaxRepresentativeId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the seller's tax representative party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function addDocumentSellerTaxRepresentativeId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Global ID of the seller's tax representative party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function setDocumentSellerTaxRepresentativeGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the seller's tax representative party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function addDocumentSellerTaxRepresentativeGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Tax Registration of the seller's tax representative party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function setDocumentSellerTaxRepresentativeTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an Tax Registration to the seller's tax representative party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function addDocumentSellerTaxRepresentativeTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the address of the seller's tax representative party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function setDocumentSellerTaxRepresentativeAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an address to the seller's tax representative party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function addDocumentSellerTaxRepresentativeAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the legal information of the seller's tax representative party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function setDocumentSellerTaxRepresentativeLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a legal information of the seller's tax representative party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function addDocumentSellerTaxRepresentativeLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the contact information of the seller's tax representative party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function setDocumentSellerTaxRepresentativeContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add contact information of the seller's tax representative party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function addDocumentSellerTaxRepresentativeContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set communication information of the seller's tax representative party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function setDocumentSellerTaxRepresentativeCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a communication information of the seller's tax representative party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function addDocumentSellerTaxRepresentativeCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the name of the buyer's tax representative party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function setDocumentBuyerTaxRepresentativeName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a name of the buyer's tax representative party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function addDocumentBuyerTaxRepresentativeName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a description of the buyer's tax representative party
     *
     * @param  null|string $newDescription Additional information about the buyer's tax representative party
     * @return static
     */
    public function setDocumentBuyerTaxRepresentativeDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a description of the buyer's tax representative party
     *
     * @param  null|string $newDescription Additional information about the buyer's tax representative party
     * @return static
     */
    public function addDocumentBuyerTaxRepresentativeDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the role code of the BuyerTaxRepresentative trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     */
    public function setDocumentBuyerTaxRepresentativeRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add the role code of the BuyerTaxRepresentative trade party.
     *
     * @param  null|string $newRoleCode Party role code (UNTDID 3035)
     * @return static
     */
    public function addDocumentBuyerTaxRepresentativeRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the ID of the buyer's tax representative party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function setDocumentBuyerTaxRepresentativeId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the buyer's tax representative party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function addDocumentBuyerTaxRepresentativeId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Global ID of the buyer's tax representative party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function setDocumentBuyerTaxRepresentativeGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the buyer's tax representative party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function addDocumentBuyerTaxRepresentativeGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Tax Registration of the buyer's tax representative party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function setDocumentBuyerTaxRepresentativeTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an Tax Registration to the buyer's tax representative party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function addDocumentBuyerTaxRepresentativeTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the address of the buyer's tax representative party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function setDocumentBuyerTaxRepresentativeAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an address to the buyer's tax representative party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function addDocumentBuyerTaxRepresentativeAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the legal information of the buyer's tax representative party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function setDocumentBuyerTaxRepresentativeLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a legal information of the buyer's tax representative party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function addDocumentBuyerTaxRepresentativeLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the contact information of the buyer's tax representative party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function setDocumentBuyerTaxRepresentativeContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add contact information of the buyer's tax representative party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function addDocumentBuyerTaxRepresentativeContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set communication information of the buyer's tax representative party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function setDocumentBuyerTaxRepresentativeCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a communication information of the buyer's tax representative party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function addDocumentBuyerTaxRepresentativeCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the name of the sales agent party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function setDocumentSalesAgentName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a name of the sales agent party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function addDocumentSalesAgentName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a description of the sales agent party
     *
     * @param  null|string $newDescription Additional information about the sales agent party
     * @return static
     */
    public function setDocumentSalesAgentDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a description of the sales agent party
     *
     * @param  null|string $newDescription Additional information about the sales agent party
     * @return static
     */
    public function addDocumentSalesAgentDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the role code of the SalesAgent trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     */
    public function setDocumentSalesAgentRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add the role code of the SalesAgent trade party.
     *
     * @param  null|string $newRoleCode Party role code (UNTDID 3035)
     * @return static
     */
    public function addDocumentSalesAgentRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the ID of the sales agent party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function setDocumentSalesAgentId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the sales agent party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function addDocumentSalesAgentId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Global ID of the sales agent party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function setDocumentSalesAgentGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the sales agent party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function addDocumentSalesAgentGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Tax Registration of the sales agent party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function setDocumentSalesAgentTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an Tax Registration to the sales agent party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function addDocumentSalesAgentTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the address of the sales agent party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function setDocumentSalesAgentAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an address to the sales agent party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function addDocumentSalesAgentAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the legal information of the sales agent party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function setDocumentSalesAgentLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a legal information of the sales agent party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function addDocumentSalesAgentLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the contact information of the sales agent party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function setDocumentSalesAgentContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add contact information of the sales agent party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function addDocumentSalesAgentContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set communication information of the sales agent party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function setDocumentSalesAgentCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a communication information of the sales agent party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function addDocumentSalesAgentCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the name of the buyer agent party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function setDocumentBuyerAgentName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a name of the buyer agent party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function addDocumentBuyerAgentName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a description of the buyer agent party
     *
     * @param  null|string $newDescription Additional information about the buyer agent party
     * @return static
     */
    public function setDocumentBuyerAgentDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a description of the buyer agent party
     *
     * @param  null|string $newDescription Additional information about the buyer agent party
     * @return static
     */
    public function addDocumentBuyerAgentDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the role code of the BuyerAgent trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     */
    public function setDocumentBuyerAgentRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add the role code of the BuyerAgent trade party.
     *
     * @param  null|string $newRoleCode Party role code (UNTDID 3035)
     * @return static
     */
    public function addDocumentBuyerAgentRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the ID of the buyer agent party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function setDocumentBuyerAgentId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the buyer agent party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function addDocumentBuyerAgentId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Global ID of the buyer agent party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function setDocumentBuyerAgentGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the buyer agent party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function addDocumentBuyerAgentGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Tax Registration of the buyer agent party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function setDocumentBuyerAgentTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an Tax Registration to the buyer agent party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function addDocumentBuyerAgentTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the address of the buyer agent party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function setDocumentBuyerAgentAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an address to the buyer agent party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function addDocumentBuyerAgentAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the legal information of the buyer agent party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function setDocumentBuyerAgentLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a legal information of the buyer agent party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function addDocumentBuyerAgentLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the contact information of the buyer agent party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function setDocumentBuyerAgentContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add contact information of the buyer agent party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function addDocumentBuyerAgentContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set communication information of the buyer agent party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function setDocumentBuyerAgentCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a communication information of the buyer agent party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function addDocumentBuyerAgentCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the name of the product end-user party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function setDocumentProductEndUserName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a name of the product end-user party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function addDocumentProductEndUserName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a description of the product end user party
     *
     * @param  null|string $newDescription Additional information about the product end user party
     * @return static
     */
    public function setDocumentProductEndUserDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a description of the product end user party
     *
     * @param  null|string $newDescription Additional information about the product end user party
     * @return static
     */
    public function addDocumentProductEndUserDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the role code of the ProductEndUser trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     */
    public function setDocumentProductEndUserRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add the role code of the ProductEndUser trade party.
     *
     * @param  null|string $newRoleCode Party role code (UNTDID 3035)
     * @return static
     */
    public function addDocumentProductEndUserRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the ID of the product end-user party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function setDocumentProductEndUserId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the product end-user party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function addDocumentProductEndUserId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Global ID of the product end-user party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function setDocumentProductEndUserGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the product end-user party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function addDocumentProductEndUserGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Tax Registration of the product end-user party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function setDocumentProductEndUserTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an Tax Registration to the product end-user party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function addDocumentProductEndUserTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the address of the product end-user party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function setDocumentProductEndUserAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an address to the product end-user party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function addDocumentProductEndUserAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the legal information of the product end-user party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function setDocumentProductEndUserLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a legal information of the product end-user party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function addDocumentProductEndUserLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the contact information of the product end-user party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function setDocumentProductEndUserContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add contact information of the product end-user party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function addDocumentProductEndUserContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set communication information of the product end-user party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function setDocumentProductEndUserCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a communication information of the product end-user party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function addDocumentProductEndUserCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the name of the Ship-To party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function setDocumentShipToName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a name of the Ship-To party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function addDocumentShipToName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a description of the ship-to party
     *
     * @param  null|string $newDescription Additional information about the ship-to party
     * @return static
     */
    public function setDocumentShipToDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a description of the ship-to party
     *
     * @param  null|string $newDescription Additional information about the ship-to party
     * @return static
     */
    public function addDocumentShipToDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the role code of the ShipTo trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     */
    public function setDocumentShipToRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add the role code of the ShipTo trade party.
     *
     * @param  null|string $newRoleCode Party role code (UNTDID 3035)
     * @return static
     */
    public function addDocumentShipToRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the ID of the Ship-To party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function setDocumentShipToId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the Ship-To party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function addDocumentShipToId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Global ID of the Ship-To party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function setDocumentShipToGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the Ship-To party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function addDocumentShipToGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Tax Registration of the Ship-To party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function setDocumentShipToTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an Tax Registration to the Ship-To party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function addDocumentShipToTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the address of the Ship-To party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function setDocumentShipToAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an address to the Ship-To party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function addDocumentShipToAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the legal information of the Ship-To party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function setDocumentShipToLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a legal information of the Ship-To party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function addDocumentShipToLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the contact information of the Ship-To party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function setDocumentShipToContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add contact information of the Ship-To party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function addDocumentShipToContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set communication information of the Ship-To party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function setDocumentShipToCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a communication information of the Ship-To party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function addDocumentShipToCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the name of the ultimate Ship-To party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function setDocumentUltimateShipToName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a name of the ultimate Ship-To party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function addDocumentUltimateShipToName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a description of the ultimate ship-to party
     *
     * @param  null|string $newDescription Additional information about the ultimate ship-to party
     * @return static
     */
    public function setDocumentUltimateShipToDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a description of the ultimate ship-to party
     *
     * @param  null|string $newDescription Additional information about the ultimate ship-to party
     * @return static
     */
    public function addDocumentUltimateShipToDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the role code of the UltimateShipTo trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     */
    public function setDocumentUltimateShipToRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add the role code of the UltimateShipTo trade party.
     *
     * @param  null|string $newRoleCode Party role code (UNTDID 3035)
     * @return static
     */
    public function addDocumentUltimateShipToRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the ID of the ultimate Ship-To party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function setDocumentUltimateShipToId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the ultimate Ship-To party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function addDocumentUltimateShipToId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Global ID of the ultimate Ship-To party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function setDocumentUltimateShipToGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the ultimate Ship-To party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function addDocumentUltimateShipToGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Tax Registration of the ultimate Ship-To party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function setDocumentUltimateShipToTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an Tax Registration to the ultimate Ship-To party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function addDocumentUltimateShipToTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the address of the ultimate Ship-To party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function setDocumentUltimateShipToAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an address to the ultimate Ship-To party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function addDocumentUltimateShipToAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the legal information of the ultimate Ship-To party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function setDocumentUltimateShipToLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a legal information of the ultimate Ship-To party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function addDocumentUltimateShipToLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the contact information of the ultimate Ship-To party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function setDocumentUltimateShipToContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add contact information of the ultimate Ship-To party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function addDocumentUltimateShipToContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set communication information of the ultimate Ship-To party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function setDocumentUltimateShipToCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a communication information of the ultimate Ship-To party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function addDocumentUltimateShipToCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the name of the Ship-From party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function setDocumentShipFromName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a name of the Ship-From party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function addDocumentShipFromName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a description of the ship-from party
     *
     * @param  null|string $newDescription Additional information about the ship-from party
     * @return static
     */
    public function setDocumentShipFromDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a description of the ship-from party
     *
     * @param  null|string $newDescription Additional information about the ship-from party
     * @return static
     */
    public function addDocumentShipFromDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the role code of the ShipFrom trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     */
    public function setDocumentShipFromRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add the role code of the ShipFrom trade party.
     *
     * @param  null|string $newRoleCode Party role code (UNTDID 3035)
     * @return static
     */
    public function addDocumentShipFromRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the ID of the Ship-From party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function setDocumentShipFromId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the Ship-From party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function addDocumentShipFromId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Global ID of the Ship-From party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function setDocumentShipFromGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the Ship-From party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function addDocumentShipFromGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Tax Registration of the Ship-From party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function setDocumentShipFromTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an Tax Registration to the Ship-From party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function addDocumentShipFromTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the address of the Ship-From party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function setDocumentShipFromAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an address to the Ship-From party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function addDocumentShipFromAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the legal information of the Ship-From party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function setDocumentShipFromLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a legal information of the Ship-From party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function addDocumentShipFromLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the contact information of the Ship-From party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function setDocumentShipFromContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add contact information of the Ship-From party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function addDocumentShipFromContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set communication information of the Ship-From party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function setDocumentShipFromCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a communication information of the Ship-From party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function addDocumentShipFromCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the name of the Invoicer party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function setDocumentInvoicerName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a name of the Invoicer party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function addDocumentInvoicerName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a description of the invoicer party
     *
     * @param  null|string $newDescription Additional information about the invoicer party
     * @return static
     */
    public function setDocumentInvoicerDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a description of the invoicer party
     *
     * @param  null|string $newDescription Additional information about the invoicer party
     * @return static
     */
    public function addDocumentInvoicerDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the role code of the Invoicer trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     */
    public function setDocumentInvoicerRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add the role code of the Invoicer trade party.
     *
     * @param  null|string $newRoleCode Party role code (UNTDID 3035)
     * @return static
     */
    public function addDocumentInvoicerRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the ID of the Invoicer party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function setDocumentInvoicerId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the Invoicer party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function addDocumentInvoicerId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Global ID of the Invoicer party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function setDocumentInvoicerGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the Invoicer party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function addDocumentInvoicerGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Tax Registration of the Invoicer party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function setDocumentInvoicerTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an Tax Registration to the Invoicer party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function addDocumentInvoicerTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the address of the Invoicer party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function setDocumentInvoicerAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an address to the Invoicer party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function addDocumentInvoicerAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the legal information of the Invoicer party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function setDocumentInvoicerLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a legal information of the Invoicer party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function addDocumentInvoicerLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the contact information of the Invoicer party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function setDocumentInvoicerContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add contact information of the Invoicer party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function addDocumentInvoicerContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set communication information of the Invoicer party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function setDocumentInvoicerCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a communication information of the Invoicer party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function addDocumentInvoicerCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the name of the Invoicee party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function setDocumentInvoiceeName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a name of the Invoicee party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function addDocumentInvoiceeName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a description of the invoicee party
     *
     * @param  null|string $newDescription Additional information about the invoicee party
     * @return static
     */
    public function setDocumentInvoiceeDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a description of the invoicee party
     *
     * @param  null|string $newDescription Additional information about the invoicee party
     * @return static
     */
    public function addDocumentInvoiceeDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the role code of the Invoicee trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     */
    public function setDocumentInvoiceeRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add the role code of the Invoicee trade party.
     *
     * @param  null|string $newRoleCode Party role code (UNTDID 3035)
     * @return static
     */
    public function addDocumentInvoiceeRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the ID of the Invoicee party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function setDocumentInvoiceeId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the Invoicee party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function addDocumentInvoiceeId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Global ID of the Invoicee party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function setDocumentInvoiceeGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the Invoicee party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function addDocumentInvoiceeGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Tax Registration of the Invoicee party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function setDocumentInvoiceeTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an Tax Registration to the Invoicee party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function addDocumentInvoiceeTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the address of the Invoicee party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function setDocumentInvoiceeAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an address to the Invoicee party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function addDocumentInvoiceeAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the legal information of the Invoicee party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function setDocumentInvoiceeLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a legal information of the Invoicee party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function addDocumentInvoiceeLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the contact information of the Invoicee party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function setDocumentInvoiceeContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add contact information of the Invoicee party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function addDocumentInvoiceeContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set communication information of the Invoicee party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function setDocumentInvoiceeCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a communication information of the Invoicee party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function addDocumentInvoiceeCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the name of the Payee party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function setDocumentPayeeName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a name of the Payee party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function addDocumentPayeeName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a description of the payee party
     *
     * @param  null|string $newDescription Additional information about the payee party
     * @return static
     */
    public function setDocumentPayeeDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a description of the payee party
     *
     * @param  null|string $newDescription Additional information about the payee party
     * @return static
     */
    public function addDocumentPayeeDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the role code of the Payee trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     */
    public function setDocumentPayeeRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add the role code of the Payee trade party.
     *
     * @param  null|string $newRoleCode Party role code (UNTDID 3035)
     * @return static
     */
    public function addDocumentPayeeRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the ID of the Payee party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function setDocumentPayeeId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the Payee party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function addDocumentPayeeId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Global ID of the Payee party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function setDocumentPayeeGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the Payee party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function addDocumentPayeeGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Tax Registration of the Payee party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function setDocumentPayeeTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an Tax Registration to the Payee party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function addDocumentPayeeTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the address of the Payee party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function setDocumentPayeeAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an address to the Payee party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function addDocumentPayeeAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the legal information of the Payee party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function setDocumentPayeeLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a legal information of the Payee party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function addDocumentPayeeLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the contact information of the Payee party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function setDocumentPayeeContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add contact information of the Payee party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function addDocumentPayeeContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set communication information of the Payee party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function setDocumentPayeeCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a communication information of the Payee party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function addDocumentPayeeCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the name of the Payer party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function setDocumentPayerName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a name of the Payer party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function addDocumentPayerName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a description of the payer party
     *
     * @param  null|string $newDescription Additional information about the payer party
     * @return static
     */
    public function setDocumentPayerDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a description of the payer party
     *
     * @param  null|string $newDescription Additional information about the payer party
     * @return static
     */
    public function addDocumentPayerDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the role code of the Payer trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     */
    public function setDocumentPayerRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add the role code of the Payer trade party.
     *
     * @param  null|string $newRoleCode Party role code (UNTDID 3035)
     * @return static
     */
    public function addDocumentPayerRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the ID of the Payer party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function setDocumentPayerId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the Payer party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function addDocumentPayerId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Global ID of the Payer party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function setDocumentPayerGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the Payer party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function addDocumentPayerGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Tax Registration of the Payer party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function setDocumentPayerTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an Tax Registration to the Payer party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function addDocumentPayerTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the address of the Payer party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function setDocumentPayerAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an address to the Payer party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function addDocumentPayerAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the legal information of the Payer party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function setDocumentPayerLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a legal information of the Payer party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function addDocumentPayerLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the contact information of the Payer party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function setDocumentPayerContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add contact information of the Payer party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function addDocumentPayerContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set communication information of the Payer party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function setDocumentPayerCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a communication information of the Payer party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function addDocumentPayerCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set Payment mean
     *
     * @param  null|string $newTypeCode            Expected or used means of payment expressed as a code
     * @param  null|string $newName                Expected or used means of payment expressed in text form
     * @param  null|string $newFinancialCardId     Primary account number (PAN) of the payment card
     * @param  null|string $newFinancialCardHolder Name of the payment card holder
     * @param  null|string $newBuyerIban           Identifier of the account to be debited
     * @param  null|string $newPayeeIban           Payment account identifier
     * @param  null|string $newPayeeAccountName    Name of the payment account
     * @param  null|string $newPayeeProprietaryId  National account number (not for SEPA)
     * @param  null|string $newPayeeBic            Identifier of the payment service provider
     * @param  null|string $newPaymentReference    Text value used to link the payment to the invoice issued by the seller
     * @param  null|string $newMandate             Identification of the mandate reference
     * @param  null|string $newBuyerAccountName    Name of the account to be debited
     * @return static
     */
    public function setDocumentPaymentMean(
        ?string $newTypeCode = null,
        ?string $newName = null,
        ?string $newFinancialCardId = null,
        ?string $newFinancialCardHolder = null,
        ?string $newBuyerIban = null,
        ?string $newPayeeIban = null,
        ?string $newPayeeAccountName = null,
        ?string $newPayeeProprietaryId = null,
        ?string $newPayeeBic = null,
        ?string $newPaymentReference = null,
        ?string $newMandate = null,
        ?string $newBuyerAccountName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add Payment mean
     *
     * @param  null|string $newTypeCode            Expected or used means of payment expressed as a code
     * @param  null|string $newName                Expected or used means of payment expressed in text form
     * @param  null|string $newFinancialCardId     Primary account number (PAN) of the payment card
     * @param  null|string $newFinancialCardHolder Name of the payment card holder
     * @param  null|string $newBuyerIban           Identifier of the account to be debited
     * @param  null|string $newPayeeIban           Payment account identifier
     * @param  null|string $newPayeeAccountName    Name of the payment account
     * @param  null|string $newPayeeProprietaryId  National account number (not for SEPA)
     * @param  null|string $newPayeeBic            Identifier of the payment service provider
     * @param  null|string $newPaymentReference    Text value used to link the payment to the invoice issued by the seller
     * @param  null|string $newMandate             Identification of the mandate reference
     * @param  null|string $newBuyerAccountName    Name of the account to be debited
     * @return static
     */
    public function addDocumentPaymentMean(
        ?string $newTypeCode = null,
        ?string $newName = null,
        ?string $newFinancialCardId = null,
        ?string $newFinancialCardHolder = null,
        ?string $newBuyerIban = null,
        ?string $newPayeeIban = null,
        ?string $newPayeeAccountName = null,
        ?string $newPayeeProprietaryId = null,
        ?string $newPayeeBic = null,
        ?string $newPaymentReference = null,
        ?string $newMandate = null,
        ?string $newBuyerAccountName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set Payment mean (as SEPA credit transfer, German: Überweisung)
     *
     * @param  null|string $newPayeeIban          Payment account identifier
     * @param  null|string $newPayeeAccountName   Name of the payment account
     * @param  null|string $newPayeeProprietaryId National account number (not for SEPA)
     * @param  null|string $newPayeeBic           Identifier of the payment service provider
     * @param  null|string $newPaymentReference   Text value used to link the payment to the invoice issued by the seller
     * @return static
     */
    public function setDocumentPaymentMeanAsCreditTransferSepa(
        ?string $newPayeeIban = null,
        ?string $newPayeeAccountName = null,
        ?string $newPayeeProprietaryId = null,
        ?string $newPayeeBic = null,
        ?string $newPaymentReference = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add Payment mean (as SEPA credit transfer, German: Überweisung)
     *
     * @param  null|string $newPayeeIban          Payment account identifier
     * @param  null|string $newPayeeAccountName   Name of the payment account
     * @param  null|string $newPayeeProprietaryId National account number (not for SEPA)
     * @param  null|string $newPayeeBic           Identifier of the payment service provider
     * @param  null|string $newPaymentReference   Text value used to link the payment to the invoice issued by the seller
     * @return static
     */
    public function addDocumentPaymentMeanAsCreditTransferSepa(
        ?string $newPayeeIban = null,
        ?string $newPayeeAccountName = null,
        ?string $newPayeeProprietaryId = null,
        ?string $newPayeeBic = null,
        ?string $newPaymentReference = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set Payment mean (as non-SEPA credit transfer, German: Überweisung)
     *
     * @param  null|string $newPayeeIban          Payment account identifier
     * @param  null|string $newPayeeAccountName   Name of the payment account
     * @param  null|string $newPayeeProprietaryId National account number (not for SEPA)
     * @param  null|string $newPayeeBic           Identifier of the payment service provider
     * @param  null|string $newPaymentReference   Text value used to link the payment to the invoice issued by the seller
     * @return static
     */
    public function setDocumentPaymentMeanAsCreditTransferNoSepa(
        ?string $newPayeeIban = null,
        ?string $newPayeeAccountName = null,
        ?string $newPayeeProprietaryId = null,
        ?string $newPayeeBic = null,
        ?string $newPaymentReference = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add Payment mean (as non-SEPA credit transfer, German: Überweisung)
     *
     * @param  null|string $newPayeeIban          Payment account identifier
     * @param  null|string $newPayeeAccountName   Name of the payment account
     * @param  null|string $newPayeeProprietaryId National account number (not for SEPA)
     * @param  null|string $newPayeeBic           Identifier of the payment service provider
     * @param  null|string $newPaymentReference   Text value used to link the payment to the invoice issued by the seller
     * @return static
     */
    public function addDocumentPaymentMeanAsCreditTransferNoSepa(
        ?string $newPayeeIban = null,
        ?string $newPayeeAccountName = null,
        ?string $newPayeeProprietaryId = null,
        ?string $newPayeeBic = null,
        ?string $newPaymentReference = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set Payment mean (as SEPA direct debit, German: Lastschrift)
     *
     * @param  null|string $newBuyerIban        Identifier of the account to be debited
     * @param  null|string $newMandate          Identification of the mandate reference
     * @param  null|string $newBuyerAccountName Name of the account to be debited
     * @return static
     */
    public function setDocumentPaymentMeanAsDirectDebitSepa(
        ?string $newBuyerIban = null,
        ?string $newMandate = null,
        ?string $newBuyerAccountName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add Payment mean (as SEPA direct debit, German: Lastschrift)
     *
     * @param  null|string $newBuyerIban        Identifier of the account to be debited
     * @param  null|string $newMandate          Identification of the mandate reference
     * @param  null|string $newBuyerAccountName Name of the account to be debited
     * @return static
     */
    public function addDocumentPaymentMeanAsDirectDebitSepa(
        ?string $newBuyerIban = null,
        ?string $newMandate = null,
        ?string $newBuyerAccountName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set Payment mean (as non-SEPA direct debit, German: Lastschrift)
     *
     * @param  null|string $newBuyerIban        Identifier of the account to be debited
     * @param  null|string $newMandate          Identification of the mandate reference
     * @param  null|string $newBuyerAccountName Name of the account to be debited
     * @return static
     */
    public function setDocumentPaymentMeanAsDirectDebitNoSepa(
        ?string $newBuyerIban = null,
        ?string $newMandate = null,
        ?string $newBuyerAccountName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add Payment mean (as non SEPA direct debit, German: Lastschrift)
     *
     * @param  null|string $newBuyerIban        Identifier of the account to be debited
     * @param  null|string $newMandate          Identification of the mandate reference
     * @param  null|string $newBuyerAccountName Name of the account to be debited
     * @return static
     */
    public function addDocumentPaymentMeanAsDirectDebitNoSepa(
        ?string $newBuyerIban = null,
        ?string $newMandate = null,
        ?string $newBuyerAccountName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set Payment mean (as payment card)
     *
     * @param  null|string $newFinancialCardId     Primary account number (PAN) of the payment card
     * @param  null|string $newFinancialCardHolder Name of the payment card holder
     * @return static
     */
    public function setDocumentPaymentMeanAsPaymentCard(
        ?string $newFinancialCardId = null,
        ?string $newFinancialCardHolder = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add Payment mean (as payment card)
     *
     * @param  null|string $newFinancialCardId     Primary account number (PAN) of the payment card
     * @param  null|string $newFinancialCardHolder Name of the payment card holder
     * @return static
     */
    public function addDocumentPaymentMeanAsPaymentCard(
        ?string $newFinancialCardId = null,
        ?string $newFinancialCardHolder = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set Unique bank details of the payee or the seller
     *
     * @param  null|string $newId Creditor identifier
     * @return static
     */
    public function setDocumentPaymentCreditorReferenceID(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add Unique bank details of the payee or the seller
     *
     * @param  null|string $newId Creditor identifier
     * @return static
     */
    public function addDocumentPaymentCreditorReferenceID(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a link to the invoice issued by the seller
     *
     * @param  null|string $newId A text value used to link the payment to the invoice issued by the seller
     * @return static
     */
    public function setDocumentPaymentReference(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a link to the invoice issued by the seller
     *
     * @param  null|string $newId A text value used to link the payment to the invoice issued by the seller
     * @return static
     */
    public function addDocumentPaymentReference(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set payment term
     *
     * @param  null|string            $newDescription Text description of the payment terms
     * @param  null|DateTimeInterface $newDueDate     Date by which payment is due
     * @param  null|string            $newMandate     Identification of the mandate reference
     * @return static
     */
    public function setDocumentPaymentTerm(
        ?string $newDescription = null,
        ?DateTimeInterface $newDueDate = null,
        ?string $newMandate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add payment term
     *
     * @param  null|string            $newDescription Text description of the payment terms
     * @param  null|DateTimeInterface $newDueDate     Date by which payment is due
     * @param  null|string            $newMandate     Identification of the mandate reference
     * @return static
     */
    public function addDocumentPaymentTerm(
        ?string $newDescription = null,
        ?DateTimeInterface $newDueDate = null,
        ?string $newMandate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set payment discount terms in last added payment terms
     *
     * @param  null|float             $newBaseAmount      Base amount of the payment discount
     * @param  null|float             $newDiscountAmount  Amount of the payment discount
     * @param  null|float             $newDiscountPercent Percentage of the payment discount
     * @param  null|DateTimeInterface $newBaseDate        Due date reference date
     * @param  null|float             $newBasePeriod      Maturity period (basis)
     * @param  null|string            $newBasePeriodUnit  Maturity period (unit)
     * @return static
     */
    public function setDocumentPaymentDiscountTermsInLastPaymentTerm(
        ?float $newBaseAmount = null,
        ?float $newDiscountAmount = null,
        ?float $newDiscountPercent = null,
        ?DateTimeInterface $newBaseDate = null,
        ?float $newBasePeriod = null,
        ?string $newBasePeriodUnit = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add payment discount terms in last added payment terms
     *
     * @param  null|float             $newBaseAmount      Base amount of the payment discount
     * @param  null|float             $newDiscountAmount  Amount of the payment discount
     * @param  null|float             $newDiscountPercent Percentage of the payment discount
     * @param  null|DateTimeInterface $newBaseDate        Due date reference date
     * @param  null|float             $newBasePeriod      Maturity period (basis)
     * @param  null|string            $newBasePeriodUnit  Maturity period (unit)
     * @return static
     */
    public function addDocumentPaymentDiscountTermsInLastPaymentTerm(
        ?float $newBaseAmount = null,
        ?float $newDiscountAmount = null,
        ?float $newDiscountPercent = null,
        ?DateTimeInterface $newBaseDate = null,
        ?float $newBasePeriod = null,
        ?string $newBasePeriodUnit = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set payment penalty terms in last added payment terms
     *
     * @param  null|float             $newBaseAmount     Base amount of the payment penalty
     * @param  null|float             $newPenaltyAmount  Amount of the payment penalty
     * @param  null|float             $newPenaltyPercent Percentage of the payment penalty
     * @param  null|DateTimeInterface $newBaseDate       Due date reference date
     * @param  null|float             $newBasePeriod     Maturity period (basis)
     * @param  null|string            $newBasePeriodUnit Maturity period (unit)
     * @return static
     */
    public function setDocumentPaymentPenaltyTermsInLastPaymentTerm(
        ?float $newBaseAmount = null,
        ?float $newPenaltyAmount = null,
        ?float $newPenaltyPercent = null,
        ?DateTimeInterface $newBaseDate = null,
        ?float $newBasePeriod = null,
        ?string $newBasePeriodUnit = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add payment penalty terms in last added payment terms
     *
     * @param  null|float             $newBaseAmount     Base amount of the payment penalty
     * @param  null|float             $newPenaltyAmount  Amount of the payment penalty
     * @param  null|float             $newPenaltyPercent Percentage of the payment penalty
     * @param  null|DateTimeInterface $newBaseDate       Due date reference date
     * @param  null|float             $newBasePeriod     Maturity period (basis)
     * @param  null|string            $newBasePeriodUnit Maturity period (unit)
     * @return static
     */
    public function addDocumentPaymentPenaltyTermsInLastPaymentTerm(
        ?float $newBaseAmount = null,
        ?float $newPenaltyAmount = null,
        ?float $newPenaltyPercent = null,
        ?DateTimeInterface $newBaseDate = null,
        ?float $newBasePeriod = null,
        ?string $newBasePeriodUnit = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set Document Tax Breakdown
     *
     * @param  null|string            $newTaxCategory         Coded description of the tax category
     * @param  null|string            $newTaxType             Coded description of the tax type
     * @param  null|float             $newBasisAmount         Tax base amount
     * @param  null|float             $newTaxAmount           Tax total amount
     * @param  null|float             $newTaxPercent          Tax Rate (Percentage)
     * @param  null|string            $newExemptionReason     Reason for tax exemption (free text)
     * @param  null|string            $newExemptionReasonCode Reason for tax exemption (Code)
     * @param  null|DateTimeInterface $newTaxDueDate          Date on which tax is due
     * @param  null|string            $newTaxDueCode          Code for the date on which tax is due
     * @return static
     */
    public function setDocumentTax(
        ?string $newTaxCategory = null,
        ?string $newTaxType = null,
        ?float $newBasisAmount = null,
        ?float $newTaxAmount = null,
        ?float $newTaxPercent = null,
        ?string $newExemptionReason = null,
        ?string $newExemptionReasonCode = null,
        ?DateTimeInterface $newTaxDueDate = null,
        ?string $newTaxDueCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add Document Tax Breakdown
     *
     * @param  null|string            $newTaxCategory         Coded description of the tax category
     * @param  null|string            $newTaxType             Coded description of the tax type
     * @param  null|float             $newBasisAmount         Tax base amount
     * @param  null|float             $newTaxAmount           Tax total amount
     * @param  null|float             $newTaxPercent          Tax Rate (Percentage)
     * @param  null|string            $newExemptionReason     Reason for tax exemption (free text)
     * @param  null|string            $newExemptionReasonCode Reason for tax exemption (Code)
     * @param  null|DateTimeInterface $newTaxDueDate          Date on which tax is due
     * @param  null|string            $newTaxDueCode          Code for the date on which tax is due
     * @return static
     */
    public function addDocumentTax(
        ?string $newTaxCategory = null,
        ?string $newTaxType = null,
        ?float $newBasisAmount = null,
        ?float $newTaxAmount = null,
        ?float $newTaxPercent = null,
        ?string $newExemptionReason = null,
        ?string $newExemptionReasonCode = null,
        ?DateTimeInterface $newTaxDueDate = null,
        ?string $newTaxDueCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set Document Allowance/Charge
     *
     * @param  null|bool   $newChargeIndicator           Switch that indicates whether the following data refer to an surcharge or a discount, true means that this an charge
     * @param  null|float  $newAllowanceChargeAmount     Amount of the surcharge or discount
     * @param  null|float  $newAllowanceChargeBaseAmount The base amount that may be used in conjunction with the percentage of the surcharge or discount
     * @param  null|string $newTaxCategory               Coded description of the tax category
     * @param  null|string $newTaxType                   Coded description of the tax type
     * @param  null|float  $newTaxPercent                Tax Rate (Percentage)
     * @param  null|string $newAllowanceChargeReason     Reason given in text form for the surcharge or discount
     * @param  null|string $newAllowanceChargeReasonCode Reason given as a code for the surcharge or discount
     * @param  null|float  $newAllowanceChargePercent    Percentage that may be used, in conjunction with the document level allowance base amount, to calculate the document level allowance or charge amount. To state 20%, use value 20
     * @return static
     */
    public function setDocumentAllowanceCharge(
        ?bool $newChargeIndicator = null,
        ?float $newAllowanceChargeAmount = null,
        ?float $newAllowanceChargeBaseAmount = null,
        ?string $newTaxCategory = null,
        ?string $newTaxType = null,
        ?float $newTaxPercent = null,
        ?string $newAllowanceChargeReason = null,
        ?string $newAllowanceChargeReasonCode = null,
        ?float $newAllowanceChargePercent = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add Document Allowance/Charge
     *
     * @param  null|bool   $newChargeIndicator           Switch that indicates whether the following data refer to an surcharge or a discount, true means that this an charge
     * @param  null|float  $newAllowanceChargeAmount     Amount of the surcharge or discount
     * @param  null|float  $newAllowanceChargeBaseAmount The base amount that may be used in conjunction with the percentage of the surcharge or discount
     * @param  null|string $newTaxCategory               Coded description of the tax category
     * @param  null|string $newTaxType                   Coded description of the tax type
     * @param  null|float  $newTaxPercent                Tax Rate (Percentage)
     * @param  null|string $newAllowanceChargeReason     Reason given in text form for the surcharge or discount
     * @param  null|string $newAllowanceChargeReasonCode Reason given as a code for the surcharge or discount
     * @param  null|float  $newAllowanceChargePercent    Percentage that may be used, in conjunction with the document level allowance base amount, to calculate the document level allowance or charge amount. To state 20%, use value 20
     * @return static
     */
    public function addDocumentAllowanceCharge(
        ?bool $newChargeIndicator = null,
        ?float $newAllowanceChargeAmount = null,
        ?float $newAllowanceChargeBaseAmount = null,
        ?string $newTaxCategory = null,
        ?string $newTaxType = null,
        ?float $newTaxPercent = null,
        ?string $newAllowanceChargeReason = null,
        ?string $newAllowanceChargeReasonCode = null,
        ?float $newAllowanceChargePercent = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set Document Logistic Service Charge
     *
     * @param  null|float  $newChargeAmount Amount of the service fee
     * @param  null|string $newDescription  Identification of the service fee
     * @param  null|string $newTaxCategory  Coded description of the tax category
     * @param  null|string $newTaxType      Coded description of the tax type
     * @param  null|float  $newTaxPercent   Tax Rate (Percentage)
     * @return static
     */
    public function setDocumentLogisticServiceCharge(
        ?float $newChargeAmount = null,
        ?string $newDescription = null,
        ?string $newTaxCategory = null,
        ?string $newTaxType = null,
        ?float $newTaxPercent = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add Document Logistic Service Charge
     *
     * @param  null|float  $newChargeAmount Amount of the service fee
     * @param  null|string $newDescription  Identification of the service fee
     * @param  null|string $newTaxCategory  Coded description of the tax category
     * @param  null|string $newTaxType      Coded description of the tax type
     * @param  null|float  $newTaxPercent   Tax Rate (Percentage)
     * @return static
     */
    public function addDocumentLogisticServiceCharge(
        ?float $newChargeAmount = null,
        ?string $newDescription = null,
        ?string $newTaxCategory = null,
        ?string $newTaxType = null,
        ?float $newTaxPercent = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Prepare the document-level summation (Sets all values to zero)
     *
     * @return static
     */
    public function prepareDocumentSummation(): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the document summation
     *
     * @param  null|float $newNetAmount           Sum of the net amounts of all invoice lines
     * @param  null|float $newChargeTotalAmount   Sum of the charges
     * @param  null|float $newDiscountTotalAmount Sum of the discounts
     * @param  null|float $newTaxBasisAmount      Total invoice amount excluding sales tax
     * @param  null|float $newTaxTotalAmount      Total amount of the invoice sales tax (in the invoice currency)
     * @param  null|float $newGrossAmount         Total invoice amount including sales tax
     * @param  null|float $newDueAmount           Payment amount due
     * @param  null|float $newPrepaidAmount       Prepayment amount
     * @param  null|float $newRoungingAmount      Rounding amount
     * @return static
     */
    public function setDocumentSummation(
        ?float $newNetAmount = null,
        ?float $newChargeTotalAmount = null,
        ?float $newDiscountTotalAmount = null,
        ?float $newTaxBasisAmount = null,
        ?float $newTaxTotalAmount = null,
        ?float $newTaxTotalAmount2 = null,
        ?float $newGrossAmount = null,
        ?float $newDueAmount = null,
        ?float $newPrepaidAmount = null,
        ?float $newRoungingAmount = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the specified advance payment
     *
     * @param  null|float             $newPaidAmount                Amount of the advance payment
     * @param  null|DateTimeInterface $newFormattedReceivedDateTime Date on which the advance payment was received
     * @return static
     */
    public function setDocumentSpecifiedAdvancePayment(
        ?float $newPaidAmount = null,
        ?DateTimeInterface $newFormattedReceivedDateTime = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a specified advance payment
     *
     * @param  null|float             $newPaidAmount                Amount of the advance payment
     * @param  null|DateTimeInterface $newFormattedReceivedDateTime Date on which the advance payment was received
     * @return static
     */
    public function addDocumentSpecifiedAdvancePayment(
        ?float $newPaidAmount = null,
        ?DateTimeInterface $newFormattedReceivedDateTime = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set tax information in the last specified advance payment
     *
     * @param  null|string $newTaxCategory         Coded description of the tax category
     * @param  null|string $newTaxType             Coded description of the tax type
     * @param  null|float  $newTaxAmount           Tax amount included in the advance payment
     * @param  null|float  $newTaxPercent          Tax rate (percentage)
     * @param  null|string $newExemptionReason     Reason for tax exemption (free text)
     * @param  null|string $newExemptionReasonCode Reason for tax exemption (code)
     * @return static
     */
    public function setDocumentSpecifiedAdvancePaymentIncludedTradeTax(
        ?string $newTaxCategory = null,
        ?string $newTaxType = null,
        ?float $newTaxAmount = null,
        ?float $newTaxPercent = null,
        ?string $newExemptionReason = null,
        ?string $newExemptionReasonCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add tax information to the last specified advance payment
     *
     * @param  null|string $newTaxCategory         Coded description of the tax category
     * @param  null|string $newTaxType             Coded description of the tax type
     * @param  null|float  $newTaxAmount           Tax amount included in the advance payment
     * @param  null|float  $newTaxPercent          Tax rate (percentage)
     * @param  null|string $newExemptionReason     Reason for tax exemption (free text)
     * @param  null|string $newExemptionReasonCode Reason for tax exemption (code)
     * @return static
     */
    public function addDocumentSpecifiedAdvancePaymentIncludedTradeTax(
        ?string $newTaxCategory = null,
        ?string $newTaxType = null,
        ?float $newTaxAmount = null,
        ?float $newTaxPercent = null,
        ?string $newExemptionReason = null,
        ?string $newExemptionReasonCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the invoice reference in the last specified advance payment
     *
     * @param  null|string            $newReferenceNumber Reference number
     * @param  null|DateTimeInterface $newReferenceDate   Issue date of the reference
     * @param  null|string            $newTypeCode        Type of the referenced document
     * @return static
     */
    public function setDocumentSpecifiedAdvancePaymentInvoiceReference(
        ?string $newReferenceNumber = null,
        ?DateTimeInterface $newReferenceDate = null,
        ?string $newTypeCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a new position to document
     *
     * @param  null|string $newPositionId           Identification of the position
     * @param  null|string $newParentPositionId     Identification of the parent position
     * @param  null|string $newLineStatusCode       Indicates whether the invoice item contains prices that must be taken into account when calculating the invoice amount or whether only information is included
     * @param  null|string $newLineStatusReasonCode Type to specify whether the invoice line is
     * @return static
     */
    public function addDocumentPosition(
        ?string $newPositionId = null,
        ?string $newParentPositionId = null,
        ?string $newLineStatusCode = null,
        ?string $newLineStatusReasonCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set text information to latest added position
     *
     * @param  null|string $newContent     Text that contains unstructured information that is relevant to the invoice item
     * @param  null|string $newContentCode Code to classify the content of the free text of the invoice
     * @param  null|string $newSubjectCode Code for qualifying the free text for the invoice item
     * @return static
     */
    public function setDocumentPositionNote(
        ?string $newContent = null,
        ?string $newContentCode = null,
        ?string $newSubjectCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add text information to latest added position
     *
     * @param  null|string $newContent     Text that contains unstructured information that is relevant to the invoice item
     * @param  null|string $newContentCode Code to classify the content of the free text of the invoice
     * @param  null|string $newSubjectCode Code for qualifying the free text for the invoice item
     * @return static
     */
    public function addDocumentPositionNote(
        ?string $newContent = null,
        ?string $newContentCode = null,
        ?string $newSubjectCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add product details to latest added position
     *
     * @param  null|string $newProductId                 ID of the product (product id, Order-X interoperable)
     * @param  null|string $newProductName               Name of the product (product name)
     * @param  null|string $newProductDescription        Product description of the item, the item description makes it possible to describe the item
     * @param  null|string $newProductSellerId           Identifier assigned to the product by the seller
     * @param  null|string $newProductBuyerId            Identifier assigned to the product by the buyer
     * @param  null|string $newProductGlobalId           Product global id
     * @param  null|string $newProductGlobalIdType       Type of the product global id
     * @param  null|string $newProductIndustryId         Id assigned by the industry
     * @param  null|string $newProductModelId            Unique model identifier of the product
     * @param  null|string $newProductBatchId            Batch (lot) identifier of the product
     * @param  null|string $newProductBrandName          Brand name of the product
     * @param  null|string $newProductModelName          Model name of the product
     * @param  null|string $newProductOriginTradeCountry Code indicating the country the goods came from
     * @return static
     */
    public function setDocumentPositionProductDetails(
        ?string $newProductId = null,
        ?string $newProductName = null,
        ?string $newProductDescription = null,
        ?string $newProductSellerId = null,
        ?string $newProductBuyerId = null,
        ?string $newProductGlobalId = null,
        ?string $newProductGlobalIdType = null,
        ?string $newProductIndustryId = null,
        ?string $newProductModelId = null,
        ?string $newProductBatchId = null,
        ?string $newProductBrandName = null,
        ?string $newProductModelName = null,
        ?string $newProductOriginTradeCountry = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set product characteristics in latest added position
     *
     * @param  null|string $newProductCharacteristicDescription  Name of the attribute or characteristic ("Colour")
     * @param  null|string $newProductCharacteristicValue        Value of the attribute or characteristic ("Red")
     * @param  null|string $newProductCharacteristicType         Type (Code) of product characteristic
     * @param  null|float  $newProductCharacteristicMeasureValue Value of the characteristic (numerical measured)
     * @param  null|string $newProductCharacteristicMeasureUnit  Unit of value of the characteristic
     * @return static
     */
    public function setDocumentPositionProductCharacteristic(
        ?string $newProductCharacteristicDescription = null,
        ?string $newProductCharacteristicValue = null,
        ?string $newProductCharacteristicType = null,
        ?float $newProductCharacteristicMeasureValue = null,
        ?string $newProductCharacteristicMeasureUnit = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add product characteristics in latest added position
     *
     * @param  null|string $newProductCharacteristicDescription  Name of the attribute or characteristic ("Colour")
     * @param  null|string $newProductCharacteristicValue        Value of the attribute or characteristic ("Red")
     * @param  null|string $newProductCharacteristicType         Type (Code) of product characteristic
     * @param  null|float  $newProductCharacteristicMeasureValue Value of the characteristic (numerical measured)
     * @param  null|string $newProductCharacteristicMeasureUnit  Unit of value of the characteristic
     * @return static
     */
    public function addDocumentPositionProductCharacteristic(
        ?string $newProductCharacteristicDescription = null,
        ?string $newProductCharacteristicValue = null,
        ?string $newProductCharacteristicType = null,
        ?float $newProductCharacteristicMeasureValue = null,
        ?string $newProductCharacteristicMeasureUnit = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set product classification in latest added position
     *
     * @param  null|string $newProductClassificationCode          Classification identifier
     * @param  null|string $newProductClassificationListId        Identifier for the identification scheme of the item classification
     * @param  null|string $newProductClassificationListVersionId Version of the identification scheme
     * @param  null|string $newProductClassificationCodeClassname Name with which an article can be classified according to type or quality
     * @return static
     */
    public function setDocumentPositionProductClassification(
        ?string $newProductClassificationCode = null,
        ?string $newProductClassificationListId = null,
        ?string $newProductClassificationListVersionId = null,
        ?string $newProductClassificationCodeClassname = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add product classification in latest added position
     *
     * @param  null|string $newProductClassificationCode          Classification identifier
     * @param  null|string $newProductClassificationListId        Identifier for the identification scheme of the item classification
     * @param  null|string $newProductClassificationListVersionId Version of the identification scheme
     * @param  null|string $newProductClassificationCodeClassname Name with which an article can be classified according to type or quality
     * @return static
     */
    public function addDocumentPositionProductClassification(
        ?string $newProductClassificationCode = null,
        ?string $newProductClassificationListId = null,
        ?string $newProductClassificationListVersionId = null,
        ?string $newProductClassificationCodeClassname = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set referenced product in latest added position
     *
     * @param  null|string $newProductId               ID of the product (product id, Order-X interoperable)
     * @param  null|string $newProductName             Name of the product (product name)
     * @param  null|string $newProductDescription      Product description of the item, the item description makes it possible to describe the item
     * @param  null|string $newProductSellerId         Identifier assigned to the product by the seller
     * @param  null|string $newProductBuyerId          Identifier assigned to the product by the buyer
     * @param  null|string $newProductGlobalId         Product global id
     * @param  null|string $newProductGlobalIdType     Type of the product global id
     * @param  null|string $newProductIndustryId       Id assigned by the industry
     * @param  null|float  $newProductUnitQuantity     Quantity Quantity of the referenced product contained
     * @param  null|string $newProductUnitQuantityUnit Unit code of the quantity of the referenced product contained
     * @return static
     */
    public function setDocumentPositionReferencedProduct(
        ?string $newProductId = null,
        ?string $newProductName = null,
        ?string $newProductDescription = null,
        ?string $newProductSellerId = null,
        ?string $newProductBuyerId = null,
        ?string $newProductGlobalId = null,
        ?string $newProductGlobalIdType = null,
        ?string $newProductIndustryId = null,
        ?float $newProductUnitQuantity = null,
        ?string $newProductUnitQuantityUnit = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add referenced product in latest added position
     *
     * @param  null|string $newProductId               ID of the product (product id, Order-X interoperable)
     * @param  null|string $newProductName             Name of the product (product name)
     * @param  null|string $newProductDescription      Product description of the item, the item description makes it possible to describe the item
     * @param  null|string $newProductSellerId         Identifier assigned to the product by the seller
     * @param  null|string $newProductBuyerId          Identifier assigned to the product by the buyer
     * @param  null|string $newProductGlobalId         Product global id
     * @param  null|string $newProductGlobalIdType     Type of the product global id
     * @param  null|string $newProductIndustryId       Id assigned by the industry
     * @param  null|float  $newProductUnitQuantity     Quantity Quantity of the referenced product contained
     * @param  null|string $newProductUnitQuantityUnit Unit code of the quantity of the referenced product contained
     * @return static
     */
    public function addDocumentPositionReferencedProduct(
        ?string $newProductId = null,
        ?string $newProductName = null,
        ?string $newProductDescription = null,
        ?string $newProductSellerId = null,
        ?string $newProductBuyerId = null,
        ?string $newProductGlobalId = null,
        ?string $newProductGlobalIdType = null,
        ?string $newProductIndustryId = null,
        ?float $newProductUnitQuantity = null,
        ?string $newProductUnitQuantityUnit = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the associated seller's order confirmation (line reference).
     *
     * @param  null|string            $newReferenceNumber     Seller's order confirmation number
     * @param  null|string            $newReferenceLineNumber Seller's order confirmation line number
     * @param  null|DateTimeInterface $newReferenceDate       Seller's order confirmation date
     * @return static
     */
    public function setDocumentPositionSellerOrderReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an associated seller's order confirmation (line reference).
     *
     * @param  null|string            $newReferenceNumber     Seller's order confirmation number
     * @param  null|string            $newReferenceLineNumber Seller's order confirmation line number
     * @param  null|DateTimeInterface $newReferenceDate       Seller's order confirmation date
     * @return static
     */
    public function addDocumentPositionSellerOrderReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the associated buyer's order confirmation (line reference).
     *
     * @param  null|string            $newReferenceNumber     Buyer's order confirmation number
     * @param  null|string            $newReferenceLineNumber Buyer's order confirmation line number
     * @param  null|DateTimeInterface $newReferenceDate       Buyer's order confirmation date
     * @return static
     */
    public function setDocumentPositionBuyerOrderReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an associated buyer's order confirmation (line reference).
     *
     * @param  null|string            $newReferenceNumber     Buyer's order confirmation number
     * @param  null|string            $newReferenceLineNumber Buyer's order confirmation line number
     * @param  null|DateTimeInterface $newReferenceDate       Buyer's order confirmation date
     * @return static
     */
    public function addDocumentPositionBuyerOrderReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the associated quotation (line reference).
     *
     * @param  null|string            $newReferenceNumber     Buyer's order confirmation number
     * @param  null|string            $newReferenceLineNumber Buyer's order confirmation line number
     * @param  null|DateTimeInterface $newReferenceDate       Buyer's order confirmation date
     * @return static
     */
    public function setDocumentPositionQuotationReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an associated quotation (line reference).
     *
     * @param  null|string            $newReferenceNumber     Buyer's order confirmation number
     * @param  null|string            $newReferenceLineNumber Buyer's order confirmation line number
     * @param  null|DateTimeInterface $newReferenceDate       Buyer's order confirmation date
     * @return static
     */
    public function addDocumentPositionQuotationReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the associated contract (line reference).
     *
     * @param  null|string            $newReferenceNumber     Buyer's order confirmation number
     * @param  null|string            $newReferenceLineNumber Buyer's order confirmation line number
     * @param  null|DateTimeInterface $newReferenceDate       Buyer's order confirmation date
     * @return static
     */
    public function setDocumentPositionContractReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an associated contract (line reference).
     *
     * @param  null|string            $newReferenceNumber     Buyer's order confirmation number
     * @param  null|string            $newReferenceLineNumber Buyer's order confirmation line number
     * @param  null|DateTimeInterface $newReferenceDate       Buyer's order confirmation date
     * @return static
     */
    public function addDocumentPositionContractReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set an additional associated document (line reference)
     *
     * @param  null|string                 $newReferenceNumber        Additional document number
     * @param  null|string                 $newReferenceLineNumber    Additional document line number
     * @param  null|DateTimeInterface      $newReferenceDate          Additional document date
     * @param  null|string                 $newTypeCode               Additional document type code
     * @param  null|string                 $newReferenceTypeCode      Additional document reference-type code
     * @param  null|string                 $newDescription            Additional document description
     * @param  null|InvoiceSuiteAttachment $newInvoiceSuiteAttachment Additional document attachment
     * @return static
     */
    public function setDocumentPositionAdditionalReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null,
        ?string $newTypeCode = null,
        ?string $newReferenceTypeCode = null,
        ?string $newDescription = null,
        ?InvoiceSuiteAttachment $newInvoiceSuiteAttachment = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an additional associated document (line reference)
     *
     * @param  null|string                 $newReferenceNumber        Additional document number
     * @param  null|string                 $newReferenceLineNumber    Additional document line number
     * @param  null|DateTimeInterface      $newReferenceDate          Additional document date
     * @param  null|string                 $newTypeCode               Additional document type code
     * @param  null|string                 $newReferenceTypeCode      Additional document reference-type code
     * @param  null|string                 $newDescription            Additional document description
     * @param  null|InvoiceSuiteAttachment $newInvoiceSuiteAttachment Additional document attachment
     * @return static
     */
    public function addDocumentPositionAdditionalReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null,
        ?string $newTypeCode = null,
        ?string $newReferenceTypeCode = null,
        ?string $newDescription = null,
        ?InvoiceSuiteAttachment $newInvoiceSuiteAttachment = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set an additional ultimate customer order reference (line reference)
     *
     * @param  null|string            $newReferenceNumber     Ultimate customer order number
     * @param  null|string            $newReferenceLineNumber Ultimate customer order line number
     * @param  null|DateTimeInterface $newReferenceDate       Ultimate customer order date
     * @return static
     */
    public function setDocumentPositionUltimateCustomerOrderReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an additional ultimate customer order reference (line reference)
     *
     * @param  null|string            $newReferenceNumber     Ultimate customer order number
     * @param  null|string            $newReferenceLineNumber Ultimate customer order line number
     * @param  null|DateTimeInterface $newReferenceDate       Ultimate customer order date
     * @return static
     */
    public function addDocumentPositionUltimateCustomerOrderReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set an additional despatch advice reference
     *
     * @param  null|string            $newReferenceNumber     Shipping notification number
     * @param  null|string            $newReferenceLineNumber Shipping notification line number
     * @param  null|DateTimeInterface $newReferenceDate       Shipping notification date
     * @return static
     */
    public function setDocumentPositionDespatchAdviceReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an additional despatch advice reference
     *
     * @param  null|string            $newReferenceNumber     Shipping notification number
     * @param  null|string            $newReferenceLineNumber Shipping notification line number
     * @param  null|DateTimeInterface $newReferenceDate       Shipping notification date
     * @return static
     */
    public function addDocumentPositionDespatchAdviceReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set an additional receiving advice reference
     *
     * @param  null|string            $newReferenceNumber     Receipt notification number
     * @param  null|string            $newReferenceLineNumber Receipt notification line number
     * @param  null|DateTimeInterface $newReferenceDate       Receipt notification date
     * @return static
     */
    public function setDocumentPositionReceivingAdviceReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an additional receiving advice reference
     *
     * @param  null|string            $newReferenceNumber     Receipt notification number
     * @param  null|string            $newReferenceLineNumber Receipt notification line number
     * @param  null|DateTimeInterface $newReferenceDate       Receipt notification date
     * @return static
     */
    public function addDocumentPositionReceivingAdviceReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set an additional delivery note
     *
     * @param  null|string            $newReferenceNumber     Delivery slip number
     * @param  null|string            $newReferenceLineNumber Delivery slip line number
     * @param  null|DateTimeInterface $newReferenceDate       Delivery slip date
     * @return static
     */
    public function setDocumentPositionDeliveryNoteReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an additional delivery note
     *
     * @param  null|string            $newReferenceNumber     Delivery slip number
     * @param  null|string            $newReferenceLineNumber Delivery slip line number
     * @param  null|DateTimeInterface $newReferenceDate       Delivery slip date
     * @return static
     */
    public function addDocumentPositionDeliveryNoteReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set an additional invoice document (reference to preceding invoice)
     *
     * @param  null|string            $newReferenceNumber     Identification of an invoice previously sent
     * @param  null|string            $newReferenceLineNumber Identification of an invoice line previously sent
     * @param  null|DateTimeInterface $newReferenceDate       Date of the previous invoice
     * @param  null|string            $newTypeCode            Type code of previous invoice
     * @return static
     */
    public function setDocumentPositionInvoiceReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null,
        ?string $newTypeCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an additional invoice document (reference to preceding invoice)
     *
     * @param  null|string            $newReferenceNumber     Identification of an invoice previously sent
     * @param  null|string            $newReferenceLineNumber Identification of an invoice line previously sent
     * @param  null|DateTimeInterface $newReferenceDate       Date of the previous invoice
     * @param  null|string            $newTypeCode            Type code of previous invoice
     * @return static
     */
    public function addDocumentPositionInvoiceReference(
        ?string $newReferenceNumber = null,
        ?string $newReferenceLineNumber = null,
        ?DateTimeInterface $newReferenceDate = null,
        ?string $newTypeCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set an additional object reference
     *
     * @param  null|string $newReferenceNumber   Object identification at the level on position-level
     * @param  null|string $newTypeCode          Labelling of the object identifier
     * @param  null|string $newReferenceTypeCode Schema identifier, Type of identifier for an item on which the invoice item is based
     * @return static
     */
    public function setDocumentPositionAdditionalObjectReference(
        ?string $newReferenceNumber = null,
        ?string $newTypeCode = null,
        ?string $newReferenceTypeCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an additional object reference
     *
     * @param  null|string $newReferenceNumber   Object identification at the level on position-level
     * @param  null|string $newTypeCode          Labelling of the object identifier
     * @param  null|string $newReferenceTypeCode Schema identifier, Type of identifier for an item on which the invoice item is based
     * @return static
     */
    public function addDocumentPositionAdditionalObjectReference(
        ?string $newReferenceNumber = null,
        ?string $newTypeCode = null,
        ?string $newReferenceTypeCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the position's gross price
     *
     * @param  null|float  $newGrossPrice                  Unit price excluding sales tax before deduction of the discount on the item price
     * @param  null|float  $newGrossPriceBasisQuantity     Number of item units for which the price applies
     * @param  null|string $newGrossPriceBasisQuantityUnit Unit code of the number of item units for which the price applies
     * @return static
     */
    public function setDocumentPositionGrossPrice(
        ?float $newGrossPrice = null,
        ?float $newGrossPriceBasisQuantity = null,
        ?string $newGrossPriceBasisQuantityUnit = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set discount or charge to the gross price
     *
     * @param  null|float  $newGrossPriceAllowanceChargeAmount      Discount amount or charge amount on the item price
     * @param  null|bool   $newIsCharge                             Switch for charge/discount
     * @param  null|float  $newGrossPriceAllowanceChargePercent     Discount or charge on the item price in percent
     * @param  null|float  $newGrossPriceAllowanceChargeBasisAmount Base amount of the discount or charge
     * @param  null|string $newGrossPriceAllowanceChargeReason      Reason for discount or charge (free text)
     * @param  null|string $newGrossPriceAllowanceChargeReasonCode  Reason code for discount or charge (free text)
     * @return static
     */
    public function setDocumentPositionGrossPriceAllowanceCharge(
        ?float $newGrossPriceAllowanceChargeAmount = null,
        ?bool $newIsCharge = null,
        ?float $newGrossPriceAllowanceChargePercent = null,
        ?float $newGrossPriceAllowanceChargeBasisAmount = null,
        ?string $newGrossPriceAllowanceChargeReason = null,
        ?string $newGrossPriceAllowanceChargeReasonCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add discount or charge to the gross price
     *
     * @param  null|float  $newGrossPriceAllowanceChargeAmount      Discount amount or charge amount on the item price
     * @param  null|bool   $newIsCharge                             Switch for charge/discount
     * @param  null|float  $newGrossPriceAllowanceChargePercent     Discount or charge on the item price in percent
     * @param  null|float  $newGrossPriceAllowanceChargeBasisAmount Base amount of the discount or charge
     * @param  null|string $newGrossPriceAllowanceChargeReason      Reason for discount or charge (free text)
     * @param  null|string $newGrossPriceAllowanceChargeReasonCode  Reason code for discount or charge (free text)
     * @return static
     */
    public function addDocumentPositionGrossPriceAllowanceCharge(
        ?float $newGrossPriceAllowanceChargeAmount = null,
        ?bool $newIsCharge = null,
        ?float $newGrossPriceAllowanceChargePercent = null,
        ?float $newGrossPriceAllowanceChargeBasisAmount = null,
        ?string $newGrossPriceAllowanceChargeReason = null,
        ?string $newGrossPriceAllowanceChargeReasonCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the position's net price
     *
     * @param  null|float  $newNetPrice                  Unit price excluding sales tax after deduction of the discount on the item price
     * @param  null|float  $newNetPriceBasisQuantity     Number of item units for which the price applies
     * @param  null|string $newNetPriceBasisQuantityUnit Unit code of the number of item units for which the price applies
     * @return static
     */
    public function setDocumentPositionNetPrice(
        ?float $newNetPrice = null,
        ?float $newNetPriceBasisQuantity = null,
        ?string $newNetPriceBasisQuantityUnit = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the position's net price included tax
     *
     * @param  null|string $newTaxCategory         Coded description of the tax category
     * @param  null|string $newTaxType             Coded description of the tax type
     * @param  null|float  $newTaxAmount           Tax total amount
     * @param  null|float  $newTaxPercent          Tax Rate (Percentage)
     * @param  null|string $newExemptionReason     Reason for tax exemption (free text)
     * @param  null|string $newExemptionReasonCode Reason for tax exemption (Code)
     * @return static
     */
    public function setDocumentPositionNetPriceTax(
        ?string $newTaxCategory = null,
        ?string $newTaxType = null,
        ?float $newTaxAmount = null,
        ?float $newTaxPercent = null,
        ?string $newExemptionReason = null,
        ?string $newExemptionReasonCode = null,
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add the position's net price included tax
     *
     * @param  null|string $newTaxCategory         Coded description of the tax category
     * @param  null|string $newTaxType             Coded description of the tax type
     * @param  null|float  $newTaxAmount           Tax total amount
     * @param  null|float  $newTaxPercent          Tax Rate (Percentage)
     * @param  null|string $newExemptionReason     Reason for tax exemption (free text)
     * @param  null|string $newExemptionReasonCode Reason for tax exemption (Code)
     * @return static
     */
    public function addDocumentPositionNetPriceTax(
        ?string $newTaxCategory = null,
        ?string $newTaxType = null,
        ?float $newTaxAmount = null,
        ?float $newTaxPercent = null,
        ?string $newExemptionReason = null,
        ?string $newExemptionReasonCode = null,
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the position's quantities
     *
     * @param  null|float  $newQuantity                   Invoiced quantity
     * @param  null|string $newQuantityUnit               Invoiced quantity unit
     * @param  null|float  $newChargeFreeQuantity         Charge Free quantity
     * @param  null|string $newChargeFreeQuantityUnit     Charge Free quantity unit
     * @param  null|float  $newPackageQuantity            Package quantity
     * @param  null|string $newPackageQuantityUnit        Package quantity unit
     * @param  null|float  $newPerPackageUnitQuantity     Per Package unit quantity
     * @param  null|string $newPerPackageUnitQuantityUnit Per Package unit quantity unit
     * @param  null|float  $newRequestedQuantity          Requested quantity
     * @param  null|string $newRequestedQuantityUnit      Requested quantity unit
     * @param  null|float  $newAgreedQuantity             Agreed quantity
     * @param  null|string $newAgreedQuantityUnit         Agreed quantity unit
     * @return static
     */
    public function setDocumentPositionQuantities(
        ?float $newQuantity = null,
        ?string $newQuantityUnit = null,
        ?float $newChargeFreeQuantity = null,
        ?string $newChargeFreeQuantityUnit = null,
        ?float $newPackageQuantity = null,
        ?string $newPackageQuantityUnit = null,
        ?float $newPerPackageUnitQuantity = null,
        ?string $newPerPackageUnitQuantityUnit = null,
        ?float $newRequestedQuantity = null,
        ?string $newRequestedQuantityUnit = null,
        ?float $newAgreedQuantity = null,
        ?string $newAgreedQuantityUnit = null,
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the name of the position-level buyer requisitioner party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function setDocumentPositionBuyerRequisitionerName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a name of the position-level buyer requisitioner party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function addDocumentPositionBuyerRequisitionerName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a description of the position-level buyer requisitioner party
     *
     * @param  null|string $newDescription Additional information about the position-level buyer requisitioner party
     * @return static
     */
    public function setDocumentPositionBuyerRequisitionerDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a description of the position-level buyer requisitioner party
     *
     * @param  null|string $newDescription Additional information about the position-level buyer requisitioner party
     * @return static
     */
    public function addDocumentPositionBuyerRequisitionerDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the role code of the PositionBuyerRequisitioner trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     */
    public function setDocumentPositionBuyerRequisitionerRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add the role code of the PositionBuyerRequisitioner trade party.
     *
     * @param  null|string $newRoleCode Party role code (UNTDID 3035)
     * @return static
     */
    public function addDocumentPositionBuyerRequisitionerRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the ID of the position-level buyer requisitioner party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function setDocumentPositionBuyerRequisitionerId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the position-level buyer requisitioner party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function addDocumentPositionBuyerRequisitionerId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Global ID of the position-level buyer requisitioner party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function setDocumentPositionBuyerRequisitionerGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the position-level buyer requisitioner party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function addDocumentPositionBuyerRequisitionerGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Tax Registration of the position-level buyer requisitioner party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function setDocumentPositionBuyerRequisitionerTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an Tax Registration to the position-level buyer requisitioner party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function addDocumentPositionBuyerRequisitionerTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the address of the position-level buyer requisitioner party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function setDocumentPositionBuyerRequisitionerAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an address to the position-level buyer requisitioner party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function addDocumentPositionBuyerRequisitionerAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the legal information of the position-level buyer requisitioner party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function setDocumentPositionBuyerRequisitionerLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a legal information of the position-level buyer requisitioner party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function addDocumentPositionBuyerRequisitionerLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the contact information of the position-level buyer requisitioner party
     *
     * @param  null|string $newPersonName
     * @param  null|string $newDepartmentName
     * @param  null|string $newPhoneNumber
     * @param  null|string $newFaxNumber
     * @param  null|string $newEmailAddress
     * @return static
     */
    public function setDocumentPositionBuyerRequisitionerContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add contact information of the position-level buyer requisitioner party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function addDocumentPositionBuyerRequisitionerContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set communication information of the position-level buyer requisitioner party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function setDocumentPositionBuyerRequisitionerCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a communication information of the position-level buyer requisitioner party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function addDocumentPositionBuyerRequisitionerCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the name of the Ship-To party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function setDocumentPositionShipToName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a name of the Ship-To party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function addDocumentPositionShipToName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a description of the position-level ship-to party
     *
     * @param  null|string $newDescription Additional information about the position-level ship-to party
     * @return static
     */
    public function setDocumentPositionShipToDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a description of the position-level ship-to party
     *
     * @param  null|string $newDescription Additional information about the position-level ship-to party
     * @return static
     */
    public function addDocumentPositionShipToDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the role code of the PositionShipTo trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     */
    public function setDocumentPositionShipToRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add the role code of the PositionShipTo trade party.
     *
     * @param  null|string $newRoleCode Party role code (UNTDID 3035)
     * @return static
     */
    public function addDocumentPositionShipToRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the ID of the Ship-To party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function setDocumentPositionShipToId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the Ship-To party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function addDocumentPositionShipToId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Global ID of the Ship-To party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function setDocumentPositionShipToGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the Ship-To party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function addDocumentPositionShipToGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Tax Registration of the Ship-To party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function setDocumentPositionShipToTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an Tax Registration to the Ship-To party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function addDocumentPositionShipToTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the address of the Ship-To party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function setDocumentPositionShipToAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an address to the Ship-To party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function addDocumentPositionShipToAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the legal information of the Ship-To party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function setDocumentPositionShipToLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a legal information of the Ship-To party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function addDocumentPositionShipToLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the contact information of the Ship-To party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function setDocumentPositionShipToContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add contact information of the Ship-To party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function addDocumentPositionShipToContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add communication information of the Ship-To party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function setDocumentPositionShipToCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a communication information of the Ship-To party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function addDocumentPositionShipToCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the name of the ultimate Ship-To party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function setDocumentPositionUltimateShipToName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a name of the ultimate Ship-To party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     */
    public function addDocumentPositionUltimateShipToName(
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a description of the position-level ultimate ship-to party
     *
     * @param  null|string $newDescription Additional information about the position-level ultimate ship-to party
     * @return static
     */
    public function setDocumentPositionUltimateShipToDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a description of the position-level ultimate ship-to party
     *
     * @param  null|string $newDescription Additional information about the position-level ultimate ship-to party
     * @return static
     */
    public function addDocumentPositionUltimateShipToDescription(
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the role code of the PositionUltimateShipTo trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     */
    public function setDocumentPositionUltimateShipToRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add the role code of the PositionUltimateShipTo trade party.
     *
     * @param  null|string $newRoleCode Party role code (UNTDID 3035)
     * @return static
     */
    public function addDocumentPositionUltimateShipToRoleCode(
        ?string $newRoleCode = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the ID of the ultimate Ship-To party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function setDocumentPositionUltimateShipToId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the ultimate Ship-To party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     */
    public function addDocumentPositionUltimateShipToId(
        ?string $newId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Global ID of the ultimate Ship-To party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function setDocumentPositionUltimateShipToGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an ID to the ultimate Ship-To party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     */
    public function addDocumentPositionUltimateShipToGlobalId(
        ?string $newGlobalId = null,
        ?string $newGlobalIdType = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the Tax Registration of the ultimate Ship-To party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function setDocumentPositionUltimateShipToTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add an Tax Registration to the ultimate Ship-To party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     */
    public function addDocumentPositionUltimateShipToTaxRegistration(
        ?string $newTaxRegistrationType = null,
        ?string $newTaxRegistrationId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the address of the ultimate Ship-To party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function setDocumentPositionUltimateShipToAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a address of the ultimate Ship-To party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     */
    public function addDocumentPositionUltimateShipToAddress(
        ?string $newAddressLine1 = null,
        ?string $newAddressLine2 = null,
        ?string $newAddressLine3 = null,
        ?string $newPostcode = null,
        ?string $newCity = null,
        ?string $newCountryId = null,
        ?string $newSubDivision = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the legal information of the ultimate Ship-To party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function setDocumentPositionUltimateShipToLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a legal information of the ultimate Ship-To party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     */
    public function addDocumentPositionUltimateShipToLegalOrganisation(
        ?string $newType = null,
        ?string $newId = null,
        ?string $newName = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the contact information of the ultimate Ship-To party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function setDocumentPositionUltimateShipToContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add contact information of the ultimate Ship-To party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     */
    public function addDocumentPositionUltimateShipToContact(
        ?string $newPersonName = null,
        ?string $newDepartmentName = null,
        ?string $newPhoneNumber = null,
        ?string $newFaxNumber = null,
        ?string $newEmailAddress = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add communication information of the ultimate Ship-To party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function setDocumentPositionUltimateShipToCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add communication information of the ultimate Ship-To party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     */
    public function addDocumentPositionUltimateShipToCommunication(
        ?string $newType = null,
        ?string $newUri = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the date of the delivery
     *
     * @param  null|DateTimeInterface $newDate
     * @return static
     */
    public function setDocumentPositionSupplyChainEvent(
        ?DateTimeInterface $newDate = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the position's start and/or end date of the billing period
     *
     * @param  null|DateTimeInterface $newStartDate   Start of the billing period
     * @param  null|DateTimeInterface $newEndDate     End of the billing period
     * @param  null|string            $newDescription Further information of the billing period (Obsolete)
     * @return static
     */
    public function setDocumentPositionBillingPeriod(
        ?DateTimeInterface $newStartDate = null,
        ?DateTimeInterface $newEndDate = null,
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a position's start and/or end date of the billing period
     *
     * @param  null|DateTimeInterface $newStartDate   Start of the billing period
     * @param  null|DateTimeInterface $newEndDate     End of the billing period
     * @param  null|string            $newDescription Further information of the billing period (Obsolete)
     * @return static
     */
    public function addDocumentPositionBillingPeriod(
        ?DateTimeInterface $newStartDate = null,
        ?DateTimeInterface $newEndDate = null,
        ?string $newDescription = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the position's tax information
     *
     * @param  null|string $newTaxCategory         Coded description of the tax category
     * @param  null|string $newTaxType             Coded description of the tax type
     * @param  null|float  $newTaxAmount           Tax total amount
     * @param  null|float  $newTaxPercent          Tax Rate (Percentage)
     * @param  null|string $newExemptionReason     Reason for tax exemption (free text)
     * @param  null|string $newExemptionReasonCode Reason for tax exemption (Code)
     * @return static
     */
    public function setDocumentPositionTax(
        ?string $newTaxCategory = null,
        ?string $newTaxType = null,
        ?float $newTaxAmount = null,
        ?float $newTaxPercent = null,
        ?string $newExemptionReason = null,
        ?string $newExemptionReasonCode = null,
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a position's tax information
     *
     * @param  null|string $newTaxCategory         Coded description of the tax category
     * @param  null|string $newTaxType             Coded description of the tax type
     * @param  null|float  $newTaxAmount           Tax total amount
     * @param  null|float  $newTaxPercent          Tax Rate (Percentage)
     * @param  null|string $newExemptionReason     Reason for tax exemption (free text)
     * @param  null|string $newExemptionReasonCode Reason for tax exemption (Code)
     * @return static
     */
    public function addDocumentPositionTax(
        ?string $newTaxCategory = null,
        ?string $newTaxType = null,
        ?float $newTaxAmount = null,
        ?float $newTaxPercent = null,
        ?string $newExemptionReason = null,
        ?string $newExemptionReasonCode = null,
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set Document position Allowance/Charge
     *
     * @param  null|bool   $newChargeIndicator           Switch that indicates whether the following data refer to an surcharge or a discount, true means that this an charge
     * @param  null|float  $newAllowanceChargeAmount     Amount of the surcharge or discount
     * @param  null|float  $newAllowanceChargeBaseAmount The base amount that may be used in conjunction with the percentage of the surcharge or discount
     * @param  null|string $newAllowanceChargeReason     Reason given in text form for the surcharge or discount
     * @param  null|string $newAllowanceChargeReasonCode Reason given as a code for the surcharge or discount
     * @param  null|float  $newAllowanceChargePercent    Percentage that may be used, in conjunction with the document level allowance base amount, to calculate the document level allowance or charge amount. To state 20%, use value 20
     * @return static
     */
    public function setDocumentPositionAllowanceCharge(
        ?bool $newChargeIndicator = null,
        ?float $newAllowanceChargeAmount = null,
        ?float $newAllowanceChargeBaseAmount = null,
        ?string $newAllowanceChargeReason = null,
        ?string $newAllowanceChargeReasonCode = null,
        ?float $newAllowanceChargePercent = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add Document position Allowance/Charge
     *
     * @param  null|bool   $newChargeIndicator           Switch that indicates whether the following data refer to an surcharge or a discount, true means that this an charge
     * @param  null|float  $newAllowanceChargeAmount     Amount of the surcharge or discount
     * @param  null|float  $newAllowanceChargeBaseAmount The base amount that may be used in conjunction with the percentage of the surcharge or discount
     * @param  null|string $newAllowanceChargeReason     Reason given in text form for the surcharge or discount
     * @param  null|string $newAllowanceChargeReasonCode Reason given as a code for the surcharge or discount
     * @param  null|float  $newAllowanceChargePercent    Percentage that may be used, in conjunction with the document level allowance base amount, to calculate the document level allowance or charge amount. To state 20%, use value 20
     * @return static
     */
    public function addDocumentPositionAllowanceCharge(
        ?bool $newChargeIndicator = null,
        ?float $newAllowanceChargeAmount = null,
        ?float $newAllowanceChargeBaseAmount = null,
        ?string $newAllowanceChargeReason = null,
        ?string $newAllowanceChargeReasonCode = null,
        ?float $newAllowanceChargePercent = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set the document position summation
     *
     * @param  null|float $newNetAmount           Net amount
     * @param  null|float $newChargeTotalAmount   Sum of the charges
     * @param  null|float $newDiscountTotalAmount Sum of the discounts
     * @param  null|float $newTaxTotalAmount      Total amount of the line (in the invoice currency)
     * @param  null|float $newGrossAmount         Total invoice line amount including sales tax
     * @return static
     */
    public function setDocumentPositionSummation(
        ?float $newNetAmount = null,
        ?float $newChargeTotalAmount = null,
        ?float $newDiscountTotalAmount = null,
        ?float $newTaxTotalAmount = null,
        ?float $newGrossAmount = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Set a position's posting reference
     *
     * @param  null|string $newType      Type of the posting reference
     * @param  null|string $newAccountId Posting reference of the byuer
     * @return static
     */
    public function setDocumentPositionPostingReference(
        ?string $newType = null,
        ?string $newAccountId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Add a position's posting reference
     *
     * @param  null|string $newType      Type of the posting reference
     * @param  null|string $newAccountId Posting reference of the byuer
     * @return static
     */
    public function addDocumentPositionPostingReference(
        ?string $newType = null,
        ?string $newAccountId = null
    ): static
    {
        $this->traceMethodEnter(__METHOD__);

        // TODO: Implement method.

        $this->traceMethodExit(__METHOD__);

        return $this;
    }
}
