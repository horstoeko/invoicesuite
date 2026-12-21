<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\abstracts;

use DateTimeInterface;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteDocumentHeaderDTO;
use horstoeko\invoicesuite\utils\InvoiceSuiteAttachment;

/**
 * Class representing methods for a reader
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
abstract class InvoiceSuiteAbstractDocumentBaseReader
{
    /**
     * Create a DTO from this document
     *
     * @param  null|InvoiceSuiteDocumentHeaderDTO $newDocumentDTO Data-Transfer-Object
     * @return static
     *
     * @param-out InvoiceSuiteDocumentHeaderDTO $newDocumentDTO
     */
    abstract public function convertToDTO(
        ?InvoiceSuiteDocumentHeaderDTO &$newDocumentDTO
    ): static;

    /**
     * Get DTO from this document
     *
     * @return InvoiceSuiteDocumentHeaderDTO Data-Transfer-Object
     */
    public function toDTO(): InvoiceSuiteDocumentHeaderDTO
    {
        /**
         * @var ?InvoiceSuiteDocumentHeaderDTO $dto
         */
        $dto = null;

        $this->convertToDTO($dto);

        return $dto;
    }

    /**
     * Gets the document number (e.g. invoice number)
     *
     * @param  null|string $newDocumentNo The document no issued by the seller
     * @return static
     *
     * @param-out null|string $newDocumentNo
     */
    abstract public function getDocumentNo(
        ?string &$newDocumentNo
    ): static;

    /**
     * Gets the document type code
     *
     * @param  null|string $newDocumentType The type of the document
     * @return static
     *
     * @param-out null|string $newDocumentType
     */
    abstract public function getDocumentType(
        ?string &$newDocumentType
    ): static;

    /**
     * Gets the document description
     *
     * @param  null|string $newDocumentDescription The documenttype as free text
     * @return static
     *
     * @param-out null|string $newDocumentDescription
     */
    abstract public function getDocumentDescription(
        ?string &$newDocumentDescription
    ): static;

    /**
     * Gets the document language
     *
     * @param  null|string $newDocumentLanguage Language indicator. The language code in which the document was written
     * @return static
     *
     * @param-out null|string $newDocumentLanguage
     */
    abstract public function getDocumentLanguage(
        ?string &$newDocumentLanguage
    ): static;

    /**
     * Gets the document date (e.g. invoice date)
     *
     * @param  null|DateTimeInterface $newDocumentDate Date of the document. The date when the document was issued by the seller
     * @return static
     *
     * @param-out null|DateTimeInterface $newDocumentDate
     */
    abstract public function getDocumentDate(
        ?DateTimeInterface &$newDocumentDate
    ): static;

    /**
     * Gets the document period
     *
     * @param  null|DateTimeInterface $newCompleteDate Contractual due date of the document
     * @return static
     *
     * @param-out null|DateTimeInterface $newCompleteDate
     */
    abstract public function getDocumentCompleteDate(
        ?DateTimeInterface &$newCompleteDate
    ): static;

    /**
     * Gets the document currency
     *
     * @param  null|string $newDocumentCurrency Code for the invoice currency
     * @return static
     *
     * @param-out null|string $newDocumentCurrency
     */
    abstract public function getDocumentCurrency(
        ?string &$newDocumentCurrency
    ): static;

    /**
     * Gets the document tax currency
     *
     * @param  null|string $newDocumentTaxCurrency Code for the tax currency
     * @return static
     *
     * @param-out null|string $newDocumentTaxCurrency
     */
    abstract public function getDocumentTaxCurrency(
        ?string &$newDocumentTaxCurrency
    ): static;

    /**
     * Gets the status of the copy indicator
     *
     * @param  null|bool $newDocumentIsCopy Indicates that the document is a copy
     * @return static
     *
     * @param-out null|bool $newDocumentIsCopy
     */
    abstract public function getDocumentIsCopy(
        ?bool &$newDocumentIsCopy
    ): static;

    /**
     * Gets the status of the test indicator
     *
     * @param  null|bool $newDocumentIsTest Indicates that the document is a test
     * @return static
     *
     * @param-out null|bool $newDocumentIsTest
     */
    abstract public function getDocumentIsTest(
        ?bool &$newDocumentIsTest
    ): static;

    /**
     * Go to the first document of the document
     *
     * @return bool
     */
    abstract public function firstDocumentNote(): bool;

    /**
     * Go to the next document of the document
     *
     * @return bool
     */
    abstract public function nextDocumentNote(): bool;

    /**
     * Get a note to the document.
     *
     * @param  null|string $newContent     Free text containing unstructured information that is relevant to the invoice as a whole
     * @param  null|string $newContentCode Code to classify the content of the free text of the invoice
     * @param  null|string $newSubjectCode Qualification of the free text for the invoice
     * @return static
     *
     * @param-out null|string $newContent
     * @param-out null|string $newContentCode
     * @param-out null|string $newSubjectCode
     */
    abstract public function getDocumentNote(
        ?string &$newContent,
        ?string &$newContentCode,
        ?string &$newSubjectCode
    ): static;

    /**
     * Go to the first billing period
     *
     * @return bool
     */
    abstract public function firstDocumentBillingPeriod(): bool;

    /**
     * Go to the next billing period
     *
     * @return bool
     */
    abstract public function nextDocumentBillingPeriod(): bool;

    /**
     * Get the start and/or end date of the billing period
     *
     * @param  null|DateTimeInterface $newStartDate   Start of the billing period
     * @param  null|DateTimeInterface $newEndDate     End of the billing period
     * @param  null|string            $newDescription Further information of the billing period (Obsolete)
     * @return static
     *
     * @param-out null|DateTimeInterface $newStartDate
     * @param-out null|DateTimeInterface $newEndDate
     * @param-out null|string            $newDescription
     */
    abstract public function getDocumentBillingPeriod(
        ?DateTimeInterface &$newStartDate,
        ?DateTimeInterface &$newEndDate,
        ?string &$newDescription,
    ): static;

    /**
     * Go to the first posting reference
     *
     * @return bool
     */
    abstract public function firstDocumentPostingReference(): bool;

    /**
     * Go to the next posting reference
     *
     * @return bool
     */
    abstract public function nextDocumentPostingReference(): bool;

    /**
     * Get a posting reference
     *
     * @param  null|string $newType      Type of the posting reference
     * @param  null|string $newAccountId Posting reference of the byuer
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newAccountId
     */
    abstract public function getDocumentPostingReference(
        ?string &$newType,
        ?string &$newAccountId
    ): static;

    /**
     * Go to the first associated seller's order confirmation
     *
     * @return bool
     */
    abstract public function firstDocumentSellerOrderReference(): bool;

    /**
     * Go to the next associated seller's order confirmation
     *
     * @return bool
     */
    abstract public function nextDocumentSellerOrderReference(): bool;

    /**
     * Get the associated seller's order confirmation.
     *
     * @param  null|string            $newReferenceNumber Seller's order confirmation number
     * @param  null|DateTimeInterface $newReferenceDate   Seller's order confirmation date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     */
    abstract public function getDocumentSellerOrderReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static;

    /**
     * Go to the first associated buyer's order confirmation
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerOrderReference(): bool;

    /**
     * Go to the next associated buyer's order confirmation
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerOrderReference(): bool;

    /**
     * Get the associated buyer's order confirmation.
     *
     * @param  null|string            $newReferenceNumber Buyer's order number
     * @param  null|DateTimeInterface $newReferenceDate   Buyer's order date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     */
    abstract public function getDocumentBuyerOrderReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static;

    /**
     * Go to the first associated quotation
     *
     * @return bool
     */
    abstract public function firstDocumentQuotationReference(): bool;

    /**
     * Go to the next associated quotation
     *
     * @return bool
     */
    abstract public function nextDocumentQuotationReference(): bool;

    /**
     * Get the associated quotation
     *
     * @param  null|string            $newReferenceNumber Quotation number
     * @param  null|DateTimeInterface $newReferenceDate   Quotation date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     */
    abstract public function getDocumentQuotationReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static;

    /**
     * Go to the first associated contract
     *
     * @return bool
     */
    abstract public function firstDocumentContractReference(): bool;

    /**
     * Go to the next associated contract
     *
     * @return bool
     */
    abstract public function nextDocumentContractReference(): bool;

    /**
     * Get the associated contract
     *
     * @param  null|string            $newReferenceNumber Contract number
     * @param  null|DateTimeInterface $newReferenceDate   Contract date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     */
    abstract public function getDocumentContractReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static;

    /**
     * Go to the first additional associated document
     *
     * @return bool
     */
    abstract public function firstDocumentAdditionalReference(): bool;

    /**
     * Go to the next additional associated document
     *
     * @return bool
     */
    abstract public function nextDocumentAdditionalReference(): bool;

    /**
     * Get an additional associated document
     *
     * @param  null|string                 $newReferenceNumber        Additional document number
     * @param  null|DateTimeInterface      $newReferenceDate          Additional document date
     * @param  null|string                 $newTypeCode               Additional document type code
     * @param  null|string                 $newReferenceTypeCode      Additional document reference-type code
     * @param  null|string                 $newDescription            Additional document description
     * @param  null|InvoiceSuiteAttachment $newInvoiceSuiteAttachment Additional document attachment
     * @return static
     *
     * @param-out null|string                 $newReferenceNumber
     * @param-out null|DateTimeInterface      $newReferenceDate
     * @param-out null|string                 $newTypeCode
     * @param-out null|string                 $newReferenceTypeCode
     * @param-out null|string                 $newDescription
     * @param-out null|InvoiceSuiteAttachment $newInvoiceSuiteAttachment
     */
    abstract public function getDocumentAdditionalReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate,
        ?string &$newTypeCode,
        ?string &$newReferenceTypeCode,
        ?string &$newDescription,
        ?InvoiceSuiteAttachment &$newInvoiceSuiteAttachment
    ): static;

    /**
     * Go to the first additional invoice document (reference to preceding invoice)
     *
     * @return bool
     */
    abstract public function firstDocumentInvoiceReference(): bool;

    /**
     * Go to the next additional invoice document (reference to preceding invoice)
     *
     * @return bool
     */
    abstract public function nextDocumentInvoiceReference(): bool;

    /**
     * Get an additional invoice document (reference to preceding invoice)
     *
     * @param  null|string            $newReferenceNumber Identification of an invoice previously sent
     * @param  null|DateTimeInterface $newReferenceDate   Date of the previous invoice
     * @param  null|string            $newTypeCode        Type code of previous invoice
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     * @param-out null|string            $newTypeCode
     */
    abstract public function getDocumentInvoiceReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate,
        ?string &$newTypeCode
    ): static;

    /**
     * Go to the first additional project reference
     *
     * @return bool
     */
    abstract public function firstDocumentProjectReference(): bool;

    /**
     * Go to the next additional project reference
     *
     * @return bool
     */
    abstract public function nextDocumentProjectReference(): bool;

    /**
     * Get an additional project reference
     *
     * @param  null|string $newReferenceNumber Project number
     * @param  null|string $newName            Project name
     * @return static
     *
     * @param-out null|string $newReferenceNumber
     * @param-out null|string $newName
     */
    abstract public function getDocumentProjectReference(
        ?string &$newReferenceNumber,
        ?string &$newName
    ): static;

    /**
     * Go to the first additional ultimate customer order reference
     *
     * @return bool
     */
    abstract public function firstDocumentUltimateCustomerOrderReference(): bool;

    /**
     * Go to the next additional ultimate customer order reference
     *
     * @return bool
     */
    abstract public function nextDocumentUltimateCustomerOrderReference(): bool;

    /**
     * Get an additional ultimate customer order reference
     *
     * @param  null|string            $newReferenceNumber Ultimate customer order number
     * @param  null|DateTimeInterface $newReferenceDate   Ultimate customer order date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     */
    abstract public function getDocumentUltimateCustomerOrderReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static;

    /**
     * Go to the first additional despatch advice reference
     *
     * @return bool
     */
    abstract public function firstDocumentDespatchAdviceReference(): bool;

    /**
     * Go to the next additional despatch advice reference
     *
     * @return bool
     */
    abstract public function nextDocumentDespatchAdviceReference(): bool;

    /**
     * Get an additional despatch advice reference
     *
     * @param  null|string            $newReferenceNumber Shipping notification number
     * @param  null|DateTimeInterface $newReferenceDate   Shipping notification date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     */
    abstract public function getDocumentDespatchAdviceReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static;

    /**
     * Go to the first additional receiving advice reference
     *
     * @return bool
     */
    abstract public function firstDocumentReceivingAdviceReference(): bool;

    /**
     * Go to the next additional Receiving advice reference
     *
     * @return bool
     */
    abstract public function nextDocumentReceivingAdviceReference(): bool;

    /**
     * Get an additional receiving advice reference
     *
     * @param  null|string            $newReferenceNumber Receipt notification number
     * @param  null|DateTimeInterface $newReferenceDate   Receipt notification date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     */
    abstract public function getDocumentReceivingAdviceReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static;

    /**
     * Go to the first additional delivery note reference
     *
     * @return bool
     */
    abstract public function firstDocumentDeliveryNoteReference(): bool;

    /**
     * Go to the next additional delivery note reference
     *
     * @return bool
     */
    abstract public function nextDocumentDeliveryNoteReference(): bool;

    /**
     * Get an additional delivery note reference
     *
     * @param  null|string            $newReferenceNumber Delivery slip number
     * @param  null|DateTimeInterface $newReferenceDate   Delivery slip date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     */
    abstract public function getDocumentDeliveryNoteReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static;

    /**
     * Get the date of the delivery
     *
     * @param  null|DateTimeInterface $newDate Actual delivery date
     * @return static
     *
     * @param-out null|DateTimeInterface $newDate
     */
    abstract public function getDocumentSupplyChainEvent(
        ?DateTimeInterface &$newDate
    ): static;

    /**
     * Get the identifier assigned by the buyer and used for internal routing
     *
     * @param  null|string $newBuyerReference An identifier assigned by the buyer and used for internal routing
     * @return static
     *
     * @param-out null|string $newBuyerReference
     */
    abstract public function getDocumentBuyerReference(
        ?string &$newBuyerReference
    ): static;

    /**
     * Get information on the delivery conditions
     *
     * @param  null|string $newCode The code indicating the type of delivery for these commercial delivery terms. To be selected from the entries in the list UNTDID 4053 + INCOTERMS
     * @return static
     *
     * @param-out null|string $newCode
     */
    abstract public function getDocumentDeliveryTerms(
        ?string &$newCode = null
    ): static;

    /**
     * Get the name of the seller/supplier party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    abstract public function getDocumentSellerName(
        ?string &$newName
    ): static;

    /**
     * Get the description of the seller/supplier party
     *
     * @param  null|string $newDescription Further legal information that is relevant for the seller
     * @return static
     *
     * @param-out null|string $newDescription
     */
    abstract public function getDocumentSellerDescription(
        ?string &$newDescription
    ): static;

    /**
     * Get the role code of the Seller trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    abstract public function getDocumentSellerRoleCode(
        ?string &$newRoleCode
    ): static;

    /**
     * Go to the first ID of the seller/supplier party
     *
     * @return bool
     */
    abstract public function firstDocumentSellerId(): bool;

    /**
     * Go to the next ID of the seller/supplier party
     *
     * @return bool
     */
    abstract public function nextDocumentSellerId(): bool;

    /**
     * Get the ID of the seller/supplier party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentSellerId(
        ?string &$newId
    ): static;

    /**
     * Go to the first global ID of the seller/supplier party
     *
     * @return bool
     */
    abstract public function firstDocumentSellerGlobalId(): bool;

    /**
     * Go to the next global ID of the seller/supplier party
     *
     * @return bool
     */
    abstract public function nextDocumentSellerGlobalId(): bool;

    /**
     * Get the Global ID of the seller/supplier party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    abstract public function getDocumentSellerGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static;

    /**
     * Go to the first Tax Registration of the seller/supplier party
     *
     * @return bool
     */
    abstract public function firstDocumentSellerTaxRegistration(): bool;

    /**
     * Go to the next Tax Registration of the seller/supplier party
     *
     * @return bool
     */
    abstract public function nextDocumentSellerTaxRegistration(): bool;

    /**
     * Get the Tax Registration of the seller/supplier party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    abstract public function getDocumentSellerTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static;

    /**
     * Go to the first address of the seller/supplier party
     *
     * @return bool
     */
    abstract public function firstDocumentSellerAddress(): bool;

    /**
     * Go to the next address of the seller/supplier party
     *
     * @return bool
     */
    abstract public function nextDocumentSellerAddress(): bool;

    /**
     * Get the address of the seller/supplier party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     *
     * @param-out null|string $newAddressLine1
     * @param-out null|string $newAddressLine2
     * @param-out null|string $newAddressLine3
     * @param-out null|string $newPostcode
     * @param-out null|string $newCity
     * @param-out null|string $newCountryId
     * @param-out null|string $newSubDivision
     */
    abstract public function getDocumentSellerAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static;

    /**
     * Go to the first the legal information of the seller/supplier party
     *
     * @return bool
     */
    abstract public function firstDocumentSellerLegalOrganisation(): bool;

    /**
     * Go to the next the legal information of the seller/supplier party
     *
     * @return bool
     */
    abstract public function nextDocumentSellerLegalOrganisation(): bool;

    /**
     * Get the legal information of the seller/supplier party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    abstract public function getDocumentSellerLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static;

    /**
     * Go to the first contact information of the seller/supplier party
     *
     * @return bool
     */
    abstract public function firstDocumentSellerContact(): bool;

    /**
     * Go to the next contact information of the seller/supplier party
     *
     * @return bool
     */
    abstract public function nextDocumentSellerContact(): bool;

    /**
     * Get the contact information of the seller/supplier party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    abstract public function getDocumentSellerContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static;

    /**
     * Go to the first communication information of the seller/supplier party
     *
     * @return bool
     */
    abstract public function firstDocumentSellerCommunication(): bool;

    /**
     * Go to the next communication information of the seller/supplier party
     *
     * @return bool
     */
    abstract public function nextDocumentSellerCommunication(): bool;

    /**
     * Get communication information of the seller/supplier party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    abstract public function getDocumentSellerCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static;

    /**
     * Get the name of the buyer/customer party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    abstract public function getDocumentBuyerName(
        ?string &$newName
    ): static;

    /**
     * Get the description of the buyer/customer party
     *
     * @param  null|string $newDescription Additional information about the buyer/customer party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    abstract public function getDocumentBuyerDescription(
        ?string &$newDescription
    ): static;

    /**
     * Get the role code of the Buyer trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    abstract public function getDocumentBuyerRoleCode(
        ?string &$newRoleCode
    ): static;

    /**
     * Go to the first ID of the buyer/customer party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerId(): bool;

    /**
     * Go to the next ID of the buyer/customer party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerId(): bool;

    /**
     * Get the ID of the buyer/customer party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentBuyerId(
        ?string &$newId
    ): static;

    /**
     * Go to the first global ID of the buyer/customer party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerGlobalId(): bool;

    /**
     * Go to the next global ID of the buyer/customer party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerGlobalId(): bool;

    /**
     * Get the Global ID of the buyer/customer party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    abstract public function getDocumentBuyerGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static;

    /**
     * Go to the first Tax Registration of the buyer/customer party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerTaxRegistration(): bool;

    /**
     * Go to the next Tax Registration of the buyer/customer party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerTaxRegistration(): bool;

    /**
     * Get the Tax Registration of the buyer/customer party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    abstract public function getDocumentBuyerTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static;

    /**
     * Go to the first address of the buyer/customer party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerAddress(): bool;

    /**
     * Go to the next address of the buyer/customer party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerAddress(): bool;

    /**
     * Get the address of the buyer/customer party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     *
     * @param-out null|string $newAddressLine1
     * @param-out null|string $newAddressLine2
     * @param-out null|string $newAddressLine3
     * @param-out null|string $newPostcode
     * @param-out null|string $newCity
     * @param-out null|string $newCountryId
     * @param-out null|string $newSubDivision
     */
    abstract public function getDocumentBuyerAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static;

    /**
     * Go to the first the legal information of the buyer/customer party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerLegalOrganisation(): bool;

    /**
     * Go to the next the legal information of the buyer/customer party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerLegalOrganisation(): bool;

    /**
     * Get the legal information of the buyer/customer party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    abstract public function getDocumentBuyerLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static;

    /**
     * Go to the first contact information of the buyer/customer party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerContact(): bool;

    /**
     * Go to the next contact information of the buyer/customer party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerContact(): bool;

    /**
     * Get the contact information of the buyer/customer party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    abstract public function getDocumentBuyerContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static;

    /**
     * Go to the first communication information of the buyer/customer party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerCommunication(): bool;

    /**
     * Go to the next communication information of the buyer/customer party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerCommunication(): bool;

    /**
     * Get communication information of the buyer/customer party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    abstract public function getDocumentBuyerCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static;

    /**
     * Get the name of the buyer requisitioner party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    abstract public function getDocumentBuyerRequisitionerName(
        ?string &$newName
    ): static;

    /**
     * Get the description of the buyer requisitioner party
     *
     * @param  null|string $newDescription Additional information about the buyer requisitioner party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    abstract public function getDocumentBuyerRequisitionerDescription(
        ?string &$newDescription
    ): static;

    /**
     * Get the role code of the BuyerRequisitioner trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    abstract public function getDocumentBuyerRequisitionerRoleCode(
        ?string &$newRoleCode
    ): static;

    /**
     * Go to the first ID of the buyer requisitioner party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerRequisitionerId(): bool;

    /**
     * Go to the next ID of the buyer requisitioner party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerRequisitionerId(): bool;

    /**
     * Get the ID of the buyer requisitioner party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentBuyerRequisitionerId(
        ?string &$newId
    ): static;

    /**
     * Go to the first global ID of the buyer requisitioner party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerRequisitionerGlobalId(): bool;

    /**
     * Go to the next global ID of the buyer requisitioner party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerRequisitionerGlobalId(): bool;

    /**
     * Get the Global ID of the buyer requisitioner party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    abstract public function getDocumentBuyerRequisitionerGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static;

    /**
     * Go to the first Tax Registration of the buyer requisitioner party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerRequisitionerTaxRegistration(): bool;

    /**
     * Go to the next Tax Registration of the buyer requisitioner party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerRequisitionerTaxRegistration(): bool;

    /**
     * Get the Tax Registration of the buyer requisitioner party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    abstract public function getDocumentBuyerRequisitionerTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static;

    /**
     * Go to the first address of the buyer requisitioner party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerRequisitionerAddress(): bool;

    /**
     * Go to the next address of the buyer requisitioner party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerRequisitionerAddress(): bool;

    /**
     * Get the address of the buyer requisitioner party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     *
     * @param-out null|string $newAddressLine1
     * @param-out null|string $newAddressLine2
     * @param-out null|string $newAddressLine3
     * @param-out null|string $newPostcode
     * @param-out null|string $newCity
     * @param-out null|string $newCountryId
     * @param-out null|string $newSubDivision
     */
    abstract public function getDocumentBuyerRequisitionerAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static;

    /**
     * Go to the first the legal information of the buyer requisitioner party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerRequisitionerLegalOrganisation(): bool;

    /**
     * Go to the next the legal information of the buyer requisitioner party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerRequisitionerLegalOrganisation(): bool;

    /**
     * Get the legal information of the buyer requisitioner party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    abstract public function getDocumentBuyerRequisitionerLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static;

    /**
     * Go to the first contact information of the buyer requisitioner party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerRequisitionerContact(): bool;

    /**
     * Go to the next contact information of the buyer requisitioner party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerRequisitionerContact(): bool;

    /**
     * Get the contact information of the buyer requisitioner party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    abstract public function getDocumentBuyerRequisitionerContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static;

    /**
     * Go to the first communication information of the buyer requisitioner party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerRequisitionerCommunication(): bool;

    /**
     * Go to the next communication information of the buyer requisitioner party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerRequisitionerCommunication(): bool;

    /**
     * Get communication information of the buyer requisitioner party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    abstract public function getDocumentBuyerRequisitionerCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static;

    /**
     * Get the name of the seller's tax representative party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    abstract public function getDocumentSellerTaxRepresentativeName(
        ?string &$newName
    ): static;

    /**
     * Get the description of the seller's tax representative party
     *
     * @param  null|string $newDescription Additional information about the seller's tax representative party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    abstract public function getDocumentSellerTaxRepresentativeDescription(
        ?string &$newDescription
    ): static;

    /**
     * Get the role code of the SellerTaxRepresentative trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    abstract public function getDocumentSellerTaxRepresentativeRoleCode(
        ?string &$newRoleCode
    ): static;

    /**
     * Go to the first ID of the seller's tax representative party
     *
     * @return bool
     */
    abstract public function firstDocumentSellerTaxRepresentativeId(): bool;

    /**
     * Go to the next ID of the seller's tax representative party
     *
     * @return bool
     */
    abstract public function nextDocumentSellerTaxRepresentativeId(): bool;

    /**
     * Get the ID of the seller's tax representative party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentSellerTaxRepresentativeId(
        ?string &$newId
    ): static;

    /**
     * Go to the first global ID of the seller's tax representative party
     *
     * @return bool
     */
    abstract public function firstDocumentSellerTaxRepresentativeGlobalId(): bool;

    /**
     * Go to the next global ID of the seller's tax representative party
     *
     * @return bool
     */
    abstract public function nextDocumentSellerTaxRepresentativeGlobalId(): bool;

    /**
     * Get the Global ID of the seller's tax representative party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    abstract public function getDocumentSellerTaxRepresentativeGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static;

    /**
     * Go to the first Tax Registration of the seller's tax representative party
     *
     * @return bool
     */
    abstract public function firstDocumentSellerTaxRepresentativeTaxRegistration(): bool;

    /**
     * Go to the next Tax Registration of the seller's tax representative party
     *
     * @return bool
     */
    abstract public function nextDocumentSellerTaxRepresentativeTaxRegistration(): bool;

    /**
     * Get the Tax Registration of the seller's tax representative party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    abstract public function getDocumentSellerTaxRepresentativeTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static;

    /**
     * Go to the first address of the seller's tax representative party
     *
     * @return bool
     */
    abstract public function firstDocumentSellerTaxRepresentativeAddress(): bool;

    /**
     * Go to the next address of the seller's tax representative party
     *
     * @return bool
     */
    abstract public function nextDocumentSellerTaxRepresentativeAddress(): bool;

    /**
     * Get the address of the seller's tax representative party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     *
     * @param-out null|string $newAddressLine1
     * @param-out null|string $newAddressLine2
     * @param-out null|string $newAddressLine3
     * @param-out null|string $newPostcode
     * @param-out null|string $newCity
     * @param-out null|string $newCountryId
     * @param-out null|string $newSubDivision
     */
    abstract public function getDocumentSellerTaxRepresentativeAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static;

    /**
     * Go to the first the legal information of the seller's tax representative party
     *
     * @return bool
     */
    abstract public function firstDocumentSellerTaxRepresentativeLegalOrganisation(): bool;

    /**
     * Go to the next the legal information of the seller's tax representative party
     *
     * @return bool
     */
    abstract public function nextDocumentSellerTaxRepresentativeLegalOrganisation(): bool;

    /**
     * Get the legal information of the seller's tax representative party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    abstract public function getDocumentSellerTaxRepresentativeLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static;

    /**
     * Go to the first contact information of the seller's tax representative party
     *
     * @return bool
     */
    abstract public function firstDocumentSellerTaxRepresentativeContact(): bool;

    /**
     * Go to the next contact information of the seller's tax representative party
     *
     * @return bool
     */
    abstract public function nextDocumentSellerTaxRepresentativeContact(): bool;

    /**
     * Get the contact information of the seller's tax representative party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    abstract public function getDocumentSellerTaxRepresentativeContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static;

    /**
     * Go to the first communication information of the seller's tax representative party
     *
     * @return bool
     */
    abstract public function firstDocumentSellerTaxRepresentativeCommunication(): bool;

    /**
     * Go to the next communication information of the seller's tax representative party
     *
     * @return bool
     */
    abstract public function nextDocumentSellerTaxRepresentativeCommunication(): bool;

    /**
     * Get communication information of the seller's tax representative party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    abstract public function getDocumentSellerTaxRepresentativeCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static;

    /**
     * Get the name of the buyer's tax representative party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    abstract public function getDocumentBuyerTaxRepresentativeName(
        ?string &$newName
    ): static;

    /**
     * Get the description of the buyer's tax representative party
     *
     * @param  null|string $newDescription Additional information about the buyer's tax representative party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    abstract public function getDocumentBuyerTaxRepresentativeDescription(
        ?string &$newDescription
    ): static;

    /**
     * Get the role code of the BuyerTaxRepresentative trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    abstract public function getDocumentBuyerTaxRepresentativeRoleCode(
        ?string &$newRoleCode
    ): static;

    /**
     * Go to the first ID of the buyer's tax representative party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerTaxRepresentativeId(): bool;

    /**
     * Go to the next ID of the buyer's tax representative party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerTaxRepresentativeId(): bool;

    /**
     * Get the ID of the buyer's tax representative party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentBuyerTaxRepresentativeId(
        ?string &$newId
    ): static;

    /**
     * Go to the first global ID of the buyer's tax representative party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerTaxRepresentativeGlobalId(): bool;

    /**
     * Go to the next global ID of the buyer's tax representative party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerTaxRepresentativeGlobalId(): bool;

    /**
     * Get the Global ID of the buyer's tax representative party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    abstract public function getDocumentBuyerTaxRepresentativeGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static;

    /**
     * Go to the first Tax Registration of the buyer's tax representative party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerTaxRepresentativeTaxRegistration(): bool;

    /**
     * Go to the next Tax Registration of the buyer's tax representative party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerTaxRepresentativeTaxRegistration(): bool;

    /**
     * Get the Tax Registration of the buyer's tax representative party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    abstract public function getDocumentBuyerTaxRepresentativeTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static;

    /**
     * Go to the first address of the buyer's tax representative party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerTaxRepresentativeAddress(): bool;

    /**
     * Go to the next address of the buyer's tax representative party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerTaxRepresentativeAddress(): bool;

    /**
     * Get the address of the buyer's tax representative party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     *
     * @param-out null|string $newAddressLine1
     * @param-out null|string $newAddressLine2
     * @param-out null|string $newAddressLine3
     * @param-out null|string $newPostcode
     * @param-out null|string $newCity
     * @param-out null|string $newCountryId
     * @param-out null|string $newSubDivision
     */
    abstract public function getDocumentBuyerTaxRepresentativeAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static;

    /**
     * Go to the first the legal information of the buyer's tax representative party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerTaxRepresentativeLegalOrganisation(): bool;

    /**
     * Go to the next the legal information of the buyer's tax representative party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerTaxRepresentativeLegalOrganisation(): bool;

    /**
     * Get the legal information of the buyer's tax representative party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    abstract public function getDocumentBuyerTaxRepresentativeLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static;

    /**
     * Go to the first contact information of the buyer's tax representative party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerTaxRepresentativeContact(): bool;

    /**
     * Go to the next contact information of the buyer's tax representative party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerTaxRepresentativeContact(): bool;

    /**
     * Get the contact information of the buyer's tax representative party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    abstract public function getDocumentBuyerTaxRepresentativeContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static;

    /**
     * Go to the first communication information of the buyer's tax representative party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerTaxRepresentativeCommunication(): bool;

    /**
     * Go to the next communication information of the buyer's tax representative party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerTaxRepresentativeCommunication(): bool;

    /**
     * Get communication information of the buyer's tax representative party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    abstract public function getDocumentBuyerTaxRepresentativeCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static;

    /**
     * Get the name of the sales agent party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    abstract public function getDocumentSalesAgentName(
        ?string &$newName
    ): static;

    /**
     * Get the description of the sales agent party
     *
     * @param  null|string $newDescription Additional information about the sales agent party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    abstract public function getDocumentSalesAgentDescription(
        ?string &$newDescription
    ): static;

    /**
     * Get the role code of the SalesAgent trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    abstract public function getDocumentSalesAgentRoleCode(
        ?string &$newRoleCode
    ): static;

    /**
     * Go to the first ID of the sales agent party
     *
     * @return bool
     */
    abstract public function firstDocumentSalesAgentId(): bool;

    /**
     * Go to the next ID of the sales agent party
     *
     * @return bool
     */
    abstract public function nextDocumentSalesAgentId(): bool;

    /**
     * Get the ID of the sales agent party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentSalesAgentId(
        ?string &$newId
    ): static;

    /**
     * Go to the first global ID of the sales agent party
     *
     * @return bool
     */
    abstract public function firstDocumentSalesAgentGlobalId(): bool;

    /**
     * Go to the next global ID of the sales agent party
     *
     * @return bool
     */
    abstract public function nextDocumentSalesAgentGlobalId(): bool;

    /**
     * Get the Global ID of the sales agent party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    abstract public function getDocumentSalesAgentGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static;

    /**
     * Go to the first Tax Registration of the sales agent party
     *
     * @return bool
     */
    abstract public function firstDocumentSalesAgentTaxRegistration(): bool;

    /**
     * Go to the next Tax Registration of the sales agent party
     *
     * @return bool
     */
    abstract public function nextDocumentSalesAgentTaxRegistration(): bool;

    /**
     * Get the Tax Registration of the sales agent party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    abstract public function getDocumentSalesAgentTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static;

    /**
     * Go to the first address of the sales agent party
     *
     * @return bool
     */
    abstract public function firstDocumentSalesAgentAddress(): bool;

    /**
     * Go to the next address of the sales agent party
     *
     * @return bool
     */
    abstract public function nextDocumentSalesAgentAddress(): bool;

    /**
     * Get the address of the sales agent party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     *
     * @param-out null|string $newAddressLine1
     * @param-out null|string $newAddressLine2
     * @param-out null|string $newAddressLine3
     * @param-out null|string $newPostcode
     * @param-out null|string $newCity
     * @param-out null|string $newCountryId
     * @param-out null|string $newSubDivision
     */
    abstract public function getDocumentSalesAgentAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static;

    /**
     * Go to the first the legal information of the sales agent party
     *
     * @return bool
     */
    abstract public function firstDocumentSalesAgentLegalOrganisation(): bool;

    /**
     * Go to the next the legal information of the sales agent party
     *
     * @return bool
     */
    abstract public function nextDocumentSalesAgentLegalOrganisation(): bool;

    /**
     * Get the legal information of the sales agent party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    abstract public function getDocumentSalesAgentLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static;

    /**
     * Go to the first contact information of the sales agent party
     *
     * @return bool
     */
    abstract public function firstDocumentSalesAgentContact(): bool;

    /**
     * Go to the next contact information of the sales agent party
     *
     * @return bool
     */
    abstract public function nextDocumentSalesAgentContact(): bool;

    /**
     * Get the contact information of the sales agent party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    abstract public function getDocumentSalesAgentContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static;

    /**
     * Go to the first communication information of the sales agent party
     *
     * @return bool
     */
    abstract public function firstDocumentSalesAgentCommunication(): bool;

    /**
     * Go to the next communication information of the sales agent party
     *
     * @return bool
     */
    abstract public function nextDocumentSalesAgentCommunication(): bool;

    /**
     * Get communication information of the sales agent party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    abstract public function getDocumentSalesAgentCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static;

    /**
     * Get the name of the buyer agent party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    abstract public function getDocumentBuyerAgentName(
        ?string &$newName
    ): static;

    /**
     * Get the description of the buyer agent party
     *
     * @param  null|string $newDescription Additional information about the buyer agent party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    abstract public function getDocumentBuyerAgentDescription(
        ?string &$newDescription
    ): static;

    /**
     * Get the role code of the BuyerAgent trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    abstract public function getDocumentBuyerAgentRoleCode(
        ?string &$newRoleCode
    ): static;

    /**
     * Go to the first ID of the buyer agent party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerAgentId(): bool;

    /**
     * Go to the next ID of the buyer agent party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerAgentId(): bool;

    /**
     * Get the ID of the buyer agent party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentBuyerAgentId(
        ?string &$newId
    ): static;

    /**
     * Go to the first global ID of the buyer agent party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerAgentGlobalId(): bool;

    /**
     * Go to the next global ID of the buyer agent party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerAgentGlobalId(): bool;

    /**
     * Get the Global ID of the buyer agent party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    abstract public function getDocumentBuyerAgentGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static;

    /**
     * Go to the first Tax Registration of the buyer agent party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerAgentTaxRegistration(): bool;

    /**
     * Go to the next Tax Registration of the buyer agent party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerAgentTaxRegistration(): bool;

    /**
     * Get the Tax Registration of the buyer agent party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    abstract public function getDocumentBuyerAgentTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static;

    /**
     * Go to the first address of the buyer agent party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerAgentAddress(): bool;

    /**
     * Go to the next address of the buyer agent party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerAgentAddress(): bool;

    /**
     * Get the address of the buyer agent party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     *
     * @param-out null|string $newAddressLine1
     * @param-out null|string $newAddressLine2
     * @param-out null|string $newAddressLine3
     * @param-out null|string $newPostcode
     * @param-out null|string $newCity
     * @param-out null|string $newCountryId
     * @param-out null|string $newSubDivision
     */
    abstract public function getDocumentBuyerAgentAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static;

    /**
     * Go to the first the legal information of the buyer agent party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerAgentLegalOrganisation(): bool;

    /**
     * Go to the next the legal information of the buyer agent party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerAgentLegalOrganisation(): bool;

    /**
     * Get the legal information of the buyer agent party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    abstract public function getDocumentBuyerAgentLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static;

    /**
     * Go to the first contact information of the buyer agent party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerAgentContact(): bool;

    /**
     * Go to the next contact information of the buyer agent party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerAgentContact(): bool;

    /**
     * Get the contact information of the buyer agent party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    abstract public function getDocumentBuyerAgentContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static;

    /**
     * Go to the first communication information of the buyer agent party
     *
     * @return bool
     */
    abstract public function firstDocumentBuyerAgentCommunication(): bool;

    /**
     * Go to the next communication information of the buyer agent party
     *
     * @return bool
     */
    abstract public function nextDocumentBuyerAgentCommunication(): bool;

    /**
     * Get communication information of the buyer agent party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    abstract public function getDocumentBuyerAgentCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static;

    /**
     * Get the name of the product end-user party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    abstract public function getDocumentProductEndUserName(
        ?string &$newName
    ): static;

    /**
     * Get the description of the product end user party
     *
     * @param  null|string $newDescription Additional information about the product end user party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    abstract public function getDocumentProductEndUserDescription(
        ?string &$newDescription
    ): static;

    /**
     * Get the role code of the ProductEndUser trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    abstract public function getDocumentProductEndUserRoleCode(
        ?string &$newRoleCode
    ): static;

    /**
     * Go to the first ID of the product end-user party
     *
     * @return bool
     */
    abstract public function firstDocumentProductEndUserId(): bool;

    /**
     * Go to the next ID of the product end-user party
     *
     * @return bool
     */
    abstract public function nextDocumentProductEndUserId(): bool;

    /**
     * Get the ID of the product end-user party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentProductEndUserId(
        ?string &$newId
    ): static;

    /**
     * Go to the first global ID of the product end-user party
     *
     * @return bool
     */
    abstract public function firstDocumentProductEndUserGlobalId(): bool;

    /**
     * Go to the next global ID of the product end-user party
     *
     * @return bool
     */
    abstract public function nextDocumentProductEndUserGlobalId(): bool;

    /**
     * Get the Global ID of the product end-user party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    abstract public function getDocumentProductEndUserGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static;

    /**
     * Go to the first Tax Registration of the product end-user party
     *
     * @return bool
     */
    abstract public function firstDocumentProductEndUserTaxRegistration(): bool;

    /**
     * Go to the next Tax Registration of the product end-user party
     *
     * @return bool
     */
    abstract public function nextDocumentProductEndUserTaxRegistration(): bool;

    /**
     * Get the Tax Registration of the product end-user party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    abstract public function getDocumentProductEndUserTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static;

    /**
     * Go to the first address of the product end-user party
     *
     * @return bool
     */
    abstract public function firstDocumentProductEndUserAddress(): bool;

    /**
     * Go to the next address of the product end-user party
     *
     * @return bool
     */
    abstract public function nextDocumentProductEndUserAddress(): bool;

    /**
     * Get the address of the product end-user party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     *
     * @param-out null|string $newAddressLine1
     * @param-out null|string $newAddressLine2
     * @param-out null|string $newAddressLine3
     * @param-out null|string $newPostcode
     * @param-out null|string $newCity
     * @param-out null|string $newCountryId
     * @param-out null|string $newSubDivision
     */
    abstract public function getDocumentProductEndUserAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static;

    /**
     * Go to the first the legal information of the product end-user party
     *
     * @return bool
     */
    abstract public function firstDocumentProductEndUserLegalOrganisation(): bool;

    /**
     * Go to the next the legal information of the product end-user party
     *
     * @return bool
     */
    abstract public function nextDocumentProductEndUserLegalOrganisation(): bool;

    /**
     * Get the legal information of the product end-user party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    abstract public function getDocumentProductEndUserLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static;

    /**
     * Go to the first contact information of the product end-user party
     *
     * @return bool
     */
    abstract public function firstDocumentProductEndUserContact(): bool;

    /**
     * Go to the next contact information of the product end-user party
     *
     * @return bool
     */
    abstract public function nextDocumentProductEndUserContact(): bool;

    /**
     * Get the contact information of the product end-user party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    abstract public function getDocumentProductEndUserContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static;

    /**
     * Go to the first communication information of the product end-user party
     *
     * @return bool
     */
    abstract public function firstDocumentProductEndUserCommunication(): bool;

    /**
     * Go to the next communication information of the product end-user party
     *
     * @return bool
     */
    abstract public function nextDocumentProductEndUserCommunication(): bool;

    /**
     * Get communication information of the product end-user party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    abstract public function getDocumentProductEndUserCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static;

    /**
     * Get the name of the Ship-To party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    abstract public function getDocumentShipToName(
        ?string &$newName
    ): static;

    /**
     * Get the description of the ship-to party
     *
     * @param  null|string $newDescription Additional information about the ship-to party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    abstract public function getDocumentShipToDescription(
        ?string &$newDescription
    ): static;

    /**
     * Get the role code of the ShipTo trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    abstract public function getDocumentShipToRoleCode(
        ?string &$newRoleCode
    ): static;

    /**
     * Go to the first ID of the Ship-To party
     *
     * @return bool
     */
    abstract public function firstDocumentShipToId(): bool;

    /**
     * Go to the next ID of the Ship-To party
     *
     * @return bool
     */
    abstract public function nextDocumentShipToId(): bool;

    /**
     * Get the ID of the Ship-To party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentShipToId(
        ?string &$newId
    ): static;

    /**
     * Go to the first global ID of the Ship-To party
     *
     * @return bool
     */
    abstract public function firstDocumentShipToGlobalId(): bool;

    /**
     * Go to the next global ID of the Ship-To party
     *
     * @return bool
     */
    abstract public function nextDocumentShipToGlobalId(): bool;

    /**
     * Get the Global ID of the Ship-To party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    abstract public function getDocumentShipToGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static;

    /**
     * Go to the first Tax Registration of the Ship-To party
     *
     * @return bool
     */
    abstract public function firstDocumentShipToTaxRegistration(): bool;

    /**
     * Go to the next Tax Registration of the Ship-To party
     *
     * @return bool
     */
    abstract public function nextDocumentShipToTaxRegistration(): bool;

    /**
     * Get the Tax Registration of the Ship-To party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    abstract public function getDocumentShipToTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static;

    /**
     * Go to the first address of the Ship-To party
     *
     * @return bool
     */
    abstract public function firstDocumentShipToAddress(): bool;

    /**
     * Go to the next address of the Ship-To party
     *
     * @return bool
     */
    abstract public function nextDocumentShipToAddress(): bool;

    /**
     * Get the address of the Ship-To party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     *
     * @param-out null|string $newAddressLine1
     * @param-out null|string $newAddressLine2
     * @param-out null|string $newAddressLine3
     * @param-out null|string $newPostcode
     * @param-out null|string $newCity
     * @param-out null|string $newCountryId
     * @param-out null|string $newSubDivision
     */
    abstract public function getDocumentShipToAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static;

    /**
     * Go to the first the legal information of the Ship-To party
     *
     * @return bool
     */
    abstract public function firstDocumentShipToLegalOrganisation(): bool;

    /**
     * Go to the next the legal information of the Ship-To party
     *
     * @return bool
     */
    abstract public function nextDocumentShipToLegalOrganisation(): bool;

    /**
     * Get the legal information of the Ship-To party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    abstract public function getDocumentShipToLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static;

    /**
     * Go to the first contact information of the Ship-To party
     *
     * @return bool
     */
    abstract public function firstDocumentShipToContact(): bool;

    /**
     * Go to the next contact information of the Ship-To party
     *
     * @return bool
     */
    abstract public function nextDocumentShipToContact(): bool;

    /**
     * Get the contact information of the Ship-To party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    abstract public function getDocumentShipToContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static;

    /**
     * Go to the first communication information of the Ship-To party
     *
     * @return bool
     */
    abstract public function firstDocumentShipToCommunication(): bool;

    /**
     * Go to the next communication information of the Ship-To party
     *
     * @return bool
     */
    abstract public function nextDocumentShipToCommunication(): bool;

    /**
     * Get communication information of the Ship-To party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    abstract public function getDocumentShipToCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static;

    /**
     * Get the name of the ultimate Ship-To party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    abstract public function getDocumentUltimateShipToName(
        ?string &$newName
    ): static;

    /**
     * Get the description of the ultimate ship-to party
     *
     * @param  null|string $newDescription Additional information about the ultimate ship-to party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    abstract public function getDocumentUltimateShipToDescription(
        ?string &$newDescription
    ): static;

    /**
     * Get the role code of the UltimateShipTo trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    abstract public function getDocumentUltimateShipToRoleCode(
        ?string &$newRoleCode
    ): static;

    /**
     * Go to the first ID of the ultimate Ship-To party
     *
     * @return bool
     */
    abstract public function firstDocumentUltimateShipToId(): bool;

    /**
     * Go to the next ID of the ultimate Ship-To party
     *
     * @return bool
     */
    abstract public function nextDocumentUltimateShipToId(): bool;

    /**
     * Get the ID of the ultimate Ship-To party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentUltimateShipToId(
        ?string &$newId
    ): static;

    /**
     * Go to the first global ID of the ultimate Ship-To party
     *
     * @return bool
     */
    abstract public function firstDocumentUltimateShipToGlobalId(): bool;

    /**
     * Go to the next global ID of the ultimate Ship-To party
     *
     * @return bool
     */
    abstract public function nextDocumentUltimateShipToGlobalId(): bool;

    /**
     * Get the Global ID of the ultimate Ship-To party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    abstract public function getDocumentUltimateShipToGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static;

    /**
     * Go to the first Tax Registration of the ultimate Ship-To party
     *
     * @return bool
     */
    abstract public function firstDocumentUltimateShipToTaxRegistration(): bool;

    /**
     * Go to the next Tax Registration of the ultimate Ship-To party
     *
     * @return bool
     */
    abstract public function nextDocumentUltimateShipToTaxRegistration(): bool;

    /**
     * Get the Tax Registration of the ultimate Ship-To party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    abstract public function getDocumentUltimateShipToTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static;

    /**
     * Go to the first address of the ultimate Ship-To party
     *
     * @return bool
     */
    abstract public function firstDocumentUltimateShipToAddress(): bool;

    /**
     * Go to the next address of the ultimate Ship-To party
     *
     * @return bool
     */
    abstract public function nextDocumentUltimateShipToAddress(): bool;

    /**
     * Get the address of the ultimate Ship-To party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     *
     * @param-out null|string $newAddressLine1
     * @param-out null|string $newAddressLine2
     * @param-out null|string $newAddressLine3
     * @param-out null|string $newPostcode
     * @param-out null|string $newCity
     * @param-out null|string $newCountryId
     * @param-out null|string $newSubDivision
     */
    abstract public function getDocumentUltimateShipToAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static;

    /**
     * Go to the first the legal information of the ultimate Ship-To party
     *
     * @return bool
     */
    abstract public function firstDocumentUltimateShipToLegalOrganisation(): bool;

    /**
     * Go to the next the legal information of the ultimate Ship-To party
     *
     * @return bool
     */
    abstract public function nextDocumentUltimateShipToLegalOrganisation(): bool;

    /**
     * Get the legal information of the ultimate Ship-To party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    abstract public function getDocumentUltimateShipToLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static;

    /**
     * Go to the first contact information of the ultimate Ship-To party
     *
     * @return bool
     */
    abstract public function firstDocumentUltimateShipToContact(): bool;

    /**
     * Go to the next contact information of the ultimate Ship-To party
     *
     * @return bool
     */
    abstract public function nextDocumentUltimateShipToContact(): bool;

    /**
     * Get the contact information of the ultimate Ship-To party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    abstract public function getDocumentUltimateShipToContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static;

    /**
     * Go to the first communication information of the ultimate Ship-To party
     *
     * @return bool
     */
    abstract public function firstDocumentUltimateShipToCommunication(): bool;

    /**
     * Go to the next communication information of the ultimate Ship-To party
     *
     * @return bool
     */
    abstract public function nextDocumentUltimateShipToCommunication(): bool;

    /**
     * Get communication information of the ultimate Ship-To party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    abstract public function getDocumentUltimateShipToCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static;

    /**
     * Get the name of the Ship-From party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    abstract public function getDocumentShipFromName(
        ?string &$newName
    ): static;

    /**
     * Get the description of the ship-from party
     *
     * @param  null|string $newDescription Additional information about the ship-from party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    abstract public function getDocumentShipFromDescription(
        ?string &$newDescription
    ): static;

    /**
     * Get the role code of the ShipFrom trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    abstract public function getDocumentShipFromRoleCode(
        ?string &$newRoleCode
    ): static;

    /**
     * Go to the first ID of the Ship-From party
     *
     * @return bool
     */
    abstract public function firstDocumentShipFromId(): bool;

    /**
     * Go to the next ID of the Ship-From party
     *
     * @return bool
     */
    abstract public function nextDocumentShipFromId(): bool;

    /**
     * Get the ID of the Ship-From party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentShipFromId(
        ?string &$newId
    ): static;

    /**
     * Go to the first global ID of the Ship-From party
     *
     * @return bool
     */
    abstract public function firstDocumentShipFromGlobalId(): bool;

    /**
     * Go to the next global ID of the Ship-From party
     *
     * @return bool
     */
    abstract public function nextDocumentShipFromGlobalId(): bool;

    /**
     * Get the Global ID of the Ship-From party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    abstract public function getDocumentShipFromGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static;

    /**
     * Go to the first Tax Registration of the Ship-From party
     *
     * @return bool
     */
    abstract public function firstDocumentShipFromTaxRegistration(): bool;

    /**
     * Go to the next Tax Registration of the Ship-From party
     *
     * @return bool
     */
    abstract public function nextDocumentShipFromTaxRegistration(): bool;

    /**
     * Get the Tax Registration of the Ship-From party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    abstract public function getDocumentShipFromTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static;

    /**
     * Go to the first address of the Ship-From party
     *
     * @return bool
     */
    abstract public function firstDocumentShipFromAddress(): bool;

    /**
     * Go to the next address of the Ship-From party
     *
     * @return bool
     */
    abstract public function nextDocumentShipFromAddress(): bool;

    /**
     * Get the address of the Ship-From party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     *
     * @param-out null|string $newAddressLine1
     * @param-out null|string $newAddressLine2
     * @param-out null|string $newAddressLine3
     * @param-out null|string $newPostcode
     * @param-out null|string $newCity
     * @param-out null|string $newCountryId
     * @param-out null|string $newSubDivision
     */
    abstract public function getDocumentShipFromAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static;

    /**
     * Go to the first the legal information of the Ship-From party
     *
     * @return bool
     */
    abstract public function firstDocumentShipFromLegalOrganisation(): bool;

    /**
     * Go to the next the legal information of the Ship-From party
     *
     * @return bool
     */
    abstract public function nextDocumentShipFromLegalOrganisation(): bool;

    /**
     * Get the legal information of the Ship-From party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    abstract public function getDocumentShipFromLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static;

    /**
     * Go to the first contact information of the Ship-From party
     *
     * @return bool
     */
    abstract public function firstDocumentShipFromContact(): bool;

    /**
     * Go to the next contact information of the Ship-From party
     *
     * @return bool
     */
    abstract public function nextDocumentShipFromContact(): bool;

    /**
     * Get the contact information of the Ship-From party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    abstract public function getDocumentShipFromContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static;

    /**
     * Go to the first communication information of the Ship-From party
     *
     * @return bool
     */
    abstract public function firstDocumentShipFromCommunication(): bool;

    /**
     * Go to the next communication information of the Ship-From party
     *
     * @return bool
     */
    abstract public function nextDocumentShipFromCommunication(): bool;

    /**
     * Get communication information of the Ship-From party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    abstract public function getDocumentShipFromCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static;

    /**
     * Get the name of the Invoicer party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    abstract public function getDocumentInvoicerName(
        ?string &$newName
    ): static;

    /**
     * Get the description of the invoicer party
     *
     * @param  null|string $newDescription Additional information about the invoicer party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    abstract public function getDocumentInvoicerDescription(
        ?string &$newDescription
    ): static;

    /**
     * Get the role code of the Invoicer trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    abstract public function getDocumentInvoicerRoleCode(
        ?string &$newRoleCode
    ): static;

    /**
     * Go to the first ID of the Invoicer party
     *
     * @return bool
     */
    abstract public function firstDocumentInvoicerId(): bool;

    /**
     * Go to the next ID of the Invoicer party
     *
     * @return bool
     */
    abstract public function nextDocumentInvoicerId(): bool;

    /**
     * Get the ID of the Invoicer party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentInvoicerId(
        ?string &$newId
    ): static;

    /**
     * Go to the first global ID of the Invoicer party
     *
     * @return bool
     */
    abstract public function firstDocumentInvoicerGlobalId(): bool;

    /**
     * Go to the next global ID of the Invoicer party
     *
     * @return bool
     */
    abstract public function nextDocumentInvoicerGlobalId(): bool;

    /**
     * Get the Global ID of the Invoicer party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    abstract public function getDocumentInvoicerGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static;

    /**
     * Go to the first Tax Registration of the Invoicer party
     *
     * @return bool
     */
    abstract public function firstDocumentInvoicerTaxRegistration(): bool;

    /**
     * Go to the next Tax Registration of the Invoicer party
     *
     * @return bool
     */
    abstract public function nextDocumentInvoicerTaxRegistration(): bool;

    /**
     * Get the Tax Registration of the Invoicer party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    abstract public function getDocumentInvoicerTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static;

    /**
     * Go to the first address of the Invoicer party
     *
     * @return bool
     */
    abstract public function firstDocumentInvoicerAddress(): bool;

    /**
     * Go to the next address of the Invoicer party
     *
     * @return bool
     */
    abstract public function nextDocumentInvoicerAddress(): bool;

    /**
     * Get the address of the Invoicer party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     *
     * @param-out null|string $newAddressLine1
     * @param-out null|string $newAddressLine2
     * @param-out null|string $newAddressLine3
     * @param-out null|string $newPostcode
     * @param-out null|string $newCity
     * @param-out null|string $newCountryId
     * @param-out null|string $newSubDivision
     */
    abstract public function getDocumentInvoicerAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static;

    /**
     * Go to the first the legal information of the Invoicer party
     *
     * @return bool
     */
    abstract public function firstDocumentInvoicerLegalOrganisation(): bool;

    /**
     * Go to the next the legal information of the Invoicer party
     *
     * @return bool
     */
    abstract public function nextDocumentInvoicerLegalOrganisation(): bool;

    /**
     * Get the legal information of the Invoicer party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    abstract public function getDocumentInvoicerLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static;

    /**
     * Go to the first contact information of the Invoicer party
     *
     * @return bool
     */
    abstract public function firstDocumentInvoicerContact(): bool;

    /**
     * Go to the next contact information of the Invoicer party
     *
     * @return bool
     */
    abstract public function nextDocumentInvoicerContact(): bool;

    /**
     * Get the contact information of the Invoicer party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    abstract public function getDocumentInvoicerContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static;

    /**
     * Go to the first communication information of the Invoicer party
     *
     * @return bool
     */
    abstract public function firstDocumentInvoicerCommunication(): bool;

    /**
     * Go to the next communication information of the Invoicer party
     *
     * @return bool
     */
    abstract public function nextDocumentInvoicerCommunication(): bool;

    /**
     * Get communication information of the Invoicer party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    abstract public function getDocumentInvoicerCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static;

    /**
     * Get the name of the Invoicee party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    abstract public function getDocumentInvoiceeName(
        ?string &$newName
    ): static;

    /**
     * Get the description of the invoicee party
     *
     * @param  null|string $newDescription Additional information about the invoicee party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    abstract public function getDocumentInvoiceeDescription(
        ?string &$newDescription
    ): static;

    /**
     * Get the role code of the Invoicee trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    abstract public function getDocumentInvoiceeRoleCode(
        ?string &$newRoleCode
    ): static;

    /**
     * Go to the first ID of the Invoicee party
     *
     * @return bool
     */
    abstract public function firstDocumentInvoiceeId(): bool;

    /**
     * Go to the next ID of the Invoicee party
     *
     * @return bool
     */
    abstract public function nextDocumentInvoiceeId(): bool;

    /**
     * Get the ID of the Invoicee party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentInvoiceeId(
        ?string &$newId
    ): static;

    /**
     * Go to the first global ID of the Invoicee party
     *
     * @return bool
     */
    abstract public function firstDocumentInvoiceeGlobalId(): bool;

    /**
     * Go to the next global ID of the Invoicee party
     *
     * @return bool
     */
    abstract public function nextDocumentInvoiceeGlobalId(): bool;

    /**
     * Get the Global ID of the Invoicee party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    abstract public function getDocumentInvoiceeGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static;

    /**
     * Go to the first Tax Registration of the Invoicee party
     *
     * @return bool
     */
    abstract public function firstDocumentInvoiceeTaxRegistration(): bool;

    /**
     * Go to the next Tax Registration of the Invoicee party
     *
     * @return bool
     */
    abstract public function nextDocumentInvoiceeTaxRegistration(): bool;

    /**
     * Get the Tax Registration of the Invoicee party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    abstract public function getDocumentInvoiceeTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static;

    /**
     * Go to the first address of the Invoicee party
     *
     * @return bool
     */
    abstract public function firstDocumentInvoiceeAddress(): bool;

    /**
     * Go to the next address of the Invoicee party
     *
     * @return bool
     */
    abstract public function nextDocumentInvoiceeAddress(): bool;

    /**
     * Get the address of the Invoicee party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     *
     * @param-out null|string $newAddressLine1
     * @param-out null|string $newAddressLine2
     * @param-out null|string $newAddressLine3
     * @param-out null|string $newPostcode
     * @param-out null|string $newCity
     * @param-out null|string $newCountryId
     * @param-out null|string $newSubDivision
     */
    abstract public function getDocumentInvoiceeAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static;

    /**
     * Go to the first the legal information of the Invoicee party
     *
     * @return bool
     */
    abstract public function firstDocumentInvoiceeLegalOrganisation(): bool;

    /**
     * Go to the next the legal information of the Invoicee party
     *
     * @return bool
     */
    abstract public function nextDocumentInvoiceeLegalOrganisation(): bool;

    /**
     * Get the legal information of the Invoicee party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    abstract public function getDocumentInvoiceeLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static;

    /**
     * Go to the first contact information of the Invoicee party
     *
     * @return bool
     */
    abstract public function firstDocumentInvoiceeContact(): bool;

    /**
     * Go to the next contact information of the Invoicee party
     *
     * @return bool
     */
    abstract public function nextDocumentInvoiceeContact(): bool;

    /**
     * Get the contact information of the Invoicee party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    abstract public function getDocumentInvoiceeContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static;

    /**
     * Go to the first communication information of the Invoicee party
     *
     * @return bool
     */
    abstract public function firstDocumentInvoiceeCommunication(): bool;

    /**
     * Go to the next communication information of the Invoicee party
     *
     * @return bool
     */
    abstract public function nextDocumentInvoiceeCommunication(): bool;

    /**
     * Get communication information of the Invoicee party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    abstract public function getDocumentInvoiceeCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static;

    /**
     * Get the name of the Payee party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    abstract public function getDocumentPayeeName(
        ?string &$newName
    ): static;

    /**
     * Get the description of the payee party
     *
     * @param  null|string $newDescription Additional information about the payee party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    abstract public function getDocumentPayeeDescription(
        ?string &$newDescription
    ): static;

    /**
     * Get the role code of the Payee trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    abstract public function getDocumentPayeeRoleCode(
        ?string &$newRoleCode
    ): static;

    /**
     * Go to the first ID of the Payee party
     *
     * @return bool
     */
    abstract public function firstDocumentPayeeId(): bool;

    /**
     * Go to the next ID of the Payee party
     *
     * @return bool
     */
    abstract public function nextDocumentPayeeId(): bool;

    /**
     * Get the ID of the Payee party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentPayeeId(
        ?string &$newId
    ): static;

    /**
     * Go to the first global ID of the Payee party
     *
     * @return bool
     */
    abstract public function firstDocumentPayeeGlobalId(): bool;

    /**
     * Go to the next global ID of the Payee party
     *
     * @return bool
     */
    abstract public function nextDocumentPayeeGlobalId(): bool;

    /**
     * Get the Global ID of the Payee party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    abstract public function getDocumentPayeeGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static;

    /**
     * Go to the first Tax Registration of the Payee party
     *
     * @return bool
     */
    abstract public function firstDocumentPayeeTaxRegistration(): bool;

    /**
     * Go to the next Tax Registration of the Payee party
     *
     * @return bool
     */
    abstract public function nextDocumentPayeeTaxRegistration(): bool;

    /**
     * Get the Tax Registration of the Payee party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    abstract public function getDocumentPayeeTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static;

    /**
     * Go to the first address of the Payee party
     *
     * @return bool
     */
    abstract public function firstDocumentPayeeAddress(): bool;

    /**
     * Go to the next address of the Payee party
     *
     * @return bool
     */
    abstract public function nextDocumentPayeeAddress(): bool;

    /**
     * Get the address of the Payee party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     *
     * @param-out null|string $newAddressLine1
     * @param-out null|string $newAddressLine2
     * @param-out null|string $newAddressLine3
     * @param-out null|string $newPostcode
     * @param-out null|string $newCity
     * @param-out null|string $newCountryId
     * @param-out null|string $newSubDivision
     */
    abstract public function getDocumentPayeeAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static;

    /**
     * Go to the first the legal information of the Payee party
     *
     * @return bool
     */
    abstract public function firstDocumentPayeeLegalOrganisation(): bool;

    /**
     * Go to the next the legal information of the Payee party
     *
     * @return bool
     */
    abstract public function nextDocumentPayeeLegalOrganisation(): bool;

    /**
     * Get the legal information of the Payee party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    abstract public function getDocumentPayeeLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static;

    /**
     * Go to the first contact information of the Payee party
     *
     * @return bool
     */
    abstract public function firstDocumentPayeeContact(): bool;

    /**
     * Go to the next contact information of the Payee party
     *
     * @return bool
     */
    abstract public function nextDocumentPayeeContact(): bool;

    /**
     * Get the contact information of the Payee party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    abstract public function getDocumentPayeeContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static;

    /**
     * Go to the first communication information of the Payee party
     *
     * @return bool
     */
    abstract public function firstDocumentPayeeCommunication(): bool;

    /**
     * Go to the next communication information of the Payee party
     *
     * @return bool
     */
    abstract public function nextDocumentPayeeCommunication(): bool;

    /**
     * Get communication information of the Payee party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    abstract public function getDocumentPayeeCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static;

    /**
     * Get the name of the Payer party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    abstract public function getDocumentPayerName(
        ?string &$newName
    ): static;

    /**
     * Get the description of the payer party
     *
     * @param  null|string $newDescription Additional information about the payer party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    abstract public function getDocumentPayerDescription(
        ?string &$newDescription
    ): static;

    /**
     * Get the role code of the Payer trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    abstract public function getDocumentPayerRoleCode(
        ?string &$newRoleCode
    ): static;

    /**
     * Go to the first ID of the Payer party
     *
     * @return bool
     */
    abstract public function firstDocumentPayerId(): bool;

    /**
     * Go to the next ID of the Payer party
     *
     * @return bool
     */
    abstract public function nextDocumentPayerId(): bool;

    /**
     * Get the ID of the Payer party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentPayerId(
        ?string &$newId
    ): static;

    /**
     * Go to the first global ID of the Payer party
     *
     * @return bool
     */
    abstract public function firstDocumentPayerGlobalId(): bool;

    /**
     * Go to the next global ID of the Payer party
     *
     * @return bool
     */
    abstract public function nextDocumentPayerGlobalId(): bool;

    /**
     * Get the Global ID of the Payer party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    abstract public function getDocumentPayerGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static;

    /**
     * Go to the first Tax Registration of the Payer party
     *
     * @return bool
     */
    abstract public function firstDocumentPayerTaxRegistration(): bool;

    /**
     * Go to the next Tax Registration of the Payer party
     *
     * @return bool
     */
    abstract public function nextDocumentPayerTaxRegistration(): bool;

    /**
     * Get the Tax Registration of the Payer party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    abstract public function getDocumentPayerTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static;

    /**
     * Go to the first address of the Payer party
     *
     * @return bool
     */
    abstract public function firstDocumentPayerAddress(): bool;

    /**
     * Go to the next address of the Payer party
     *
     * @return bool
     */
    abstract public function nextDocumentPayerAddress(): bool;

    /**
     * Get the address of the Payer party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     *
     * @param-out null|string $newAddressLine1
     * @param-out null|string $newAddressLine2
     * @param-out null|string $newAddressLine3
     * @param-out null|string $newPostcode
     * @param-out null|string $newCity
     * @param-out null|string $newCountryId
     * @param-out null|string $newSubDivision
     */
    abstract public function getDocumentPayerAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static;

    /**
     * Go to the first the legal information of the Payer party
     *
     * @return bool
     */
    abstract public function firstDocumentPayerLegalOrganisation(): bool;

    /**
     * Go to the next the legal information of the Payer party
     *
     * @return bool
     */
    abstract public function nextDocumentPayerLegalOrganisation(): bool;

    /**
     * Get the legal information of the Payer party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    abstract public function getDocumentPayerLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static;

    /**
     * Go to the first contact information of the Payer party
     *
     * @return bool
     */
    abstract public function firstDocumentPayerContact(): bool;

    /**
     * Go to the next contact information of the Payer party
     *
     * @return bool
     */
    abstract public function nextDocumentPayerContact(): bool;

    /**
     * Get the contact information of the Payer party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    abstract public function getDocumentPayerContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static;

    /**
     * Go to the first communication information of the Payer party
     *
     * @return bool
     */
    abstract public function firstDocumentPayerCommunication(): bool;

    /**
     * Go to the next communication information of the Payer party
     *
     * @return bool
     */
    abstract public function nextDocumentPayerCommunication(): bool;

    /**
     * Get communication information of the Payer party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    abstract public function getDocumentPayerCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static;

    /**
     * Go to the first Payment mean
     *
     * @return bool
     */
    abstract public function firstDocumentPaymentMean(): bool;

    /**
     * Go to the next Payment mean
     *
     * @return bool
     */
    abstract public function nextDocumentPaymentMean(): bool;

    /**
     * Get Payment mean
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
     *
     * @param-out null|string $newTypeCode
     * @param-out null|string $newName
     * @param-out null|string $newFinancialCardId
     * @param-out null|string $newFinancialCardHolder
     * @param-out null|string $newBuyerIban
     * @param-out null|string $newPayeeIban
     * @param-out null|string $newPayeeAccountName
     * @param-out null|string $newPayeeProprietaryId
     * @param-out null|string $newPayeeBic
     * @param-out null|string $newPaymentReference
     * @param-out null|string $newMandate
     * @param-out null|string $newBuyerAccountName
     */
    abstract public function getDocumentPaymentMean(
        ?string &$newTypeCode,
        ?string &$newName,
        ?string &$newFinancialCardId,
        ?string &$newFinancialCardHolder,
        ?string &$newBuyerIban,
        ?string &$newPayeeIban,
        ?string &$newPayeeAccountName,
        ?string &$newPayeeProprietaryId,
        ?string &$newPayeeBic,
        ?string &$newPaymentReference,
        ?string &$newMandate,
        ?string &$newBuyerAccountName = null
    ): static;

    /**
     * Go to the first Unique bank details of the payee or the seller
     *
     * @return bool
     */
    abstract public function firstDocumentPaymentCreditorReferenceID(): bool;

    /**
     * Go to the next Unique bank details of the payee or the seller
     *
     * @return bool
     */
    abstract public function nextDocumentPaymentCreditorReferenceID(): bool;

    /**
     * Get Unique bank details of the payee or the seller
     *
     * @param  null|string $newId Creditor identifier
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentPaymentCreditorReferenceID(
        ?string &$newId
    ): static;

    /**
     * Go to the first link to the invoice issued by the seller
     *
     * @return bool
     */
    abstract public function firstDocumentPaymentReference(): bool;

    /**
     * Go to the next link to the invoice issued by the seller
     *
     * @return bool
     */
    abstract public function nextDocumentPaymentReference(): bool;

    /**
     * Get a link to the invoice issued by the seller
     *
     * @param  null|string $newId Creditor identifier
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentPaymentReference(
        ?string &$newId
    ): static;

    /**
     * Go to the first payment term
     *
     * @return bool
     */
    abstract public function firstDocumentPaymentTerm(): bool;

    /**
     * Go to the next payment term
     *
     * @return bool
     */
    abstract public function nextDocumentPaymentTerm(): bool;

    /**
     * Get payment term
     *
     * @param  null|string            $newDescription Text description of the payment terms
     * @param  null|DateTimeInterface $newDueDate     Date by which payment is due
     * @param  null|string            $newMandate     Direct debit mandate identifier
     * @return static
     *
     * @param-out null|string            $newDescription
     * @param-out null|DateTimeInterface $newDueDate
     * @param-out null|string            $newMandate
     */
    abstract public function getDocumentPaymentTerm(
        ?string &$newDescription,
        ?DateTimeInterface &$newDueDate,
        ?string &$newMandate
    ): static;

    /**
     * Go to the first payment discount term in latest resolved payment term
     *
     * @return bool
     */
    abstract public function firstDocumentPaymentDiscountTermsInLastPaymentTerm(): bool;

    /**
     * Go to the last payment discount term in latest resolved payment term
     *
     * @return bool
     */
    abstract public function nextDocumentPaymentDiscountTermsInLastPaymentTerm(): bool;

    /**
     * Get payment discount terms in latest resolved payment terms
     *
     * @param  null|float             $newBaseAmount      Base amount of the payment discount
     * @param  null|float             $newDiscountAmount  Amount of the payment discount
     * @param  null|float             $newDiscountPercent Percentage of the payment discount
     * @param  null|DateTimeInterface $newBaseDate        Due date reference date
     * @param  null|float             $newBasePeriod      Maturity period (basis)
     * @param  null|string            $newBasePeriodUnit  Maturity period (unit)
     * @return static
     *
     * @param-out null|float             $newBaseAmount
     * @param-out null|float             $newDiscountAmount
     * @param-out null|float             $newDiscountPercent
     * @param-out null|DateTimeInterface $newBaseDate
     * @param-out null|float             $newBasePeriod
     * @param-out null|string            $newBasePeriodUnit
     */
    abstract public function getDocumentPaymentDiscountTermsInLastPaymentTerm(
        ?float &$newBaseAmount,
        ?float &$newDiscountAmount,
        ?float &$newDiscountPercent,
        ?DateTimeInterface &$newBaseDate,
        ?float &$newBasePeriod,
        ?string &$newBasePeriodUnit
    ): static;

    /**
     * Go to the first payment penalty term in latest resolved payment term
     *
     * @return bool
     */
    abstract public function firstDocumentPaymentPenaltyTermsInLastPaymentTerm(): bool;

    /**
     * Go to the last payment penalty term in latest resolved payment term
     *
     * @return bool
     */
    abstract public function nextDocumentPaymentPenaltyTermsInLastPaymentTerm(): bool;

    /**
     * Get payment penalty terms in latest resolved payment terms
     *
     * @param  null|float             $newBaseAmount     Base amount of the payment penalty
     * @param  null|float             $newPenaltyAmount  Amount of the payment penalty
     * @param  null|float             $newPenaltyPercent Percentage of the payment penalty
     * @param  null|DateTimeInterface $newBaseDate       Due date reference date
     * @param  null|float             $newBasePeriod     Maturity period (basis)
     * @param  null|string            $newBasePeriodUnit Maturity period (unit)
     * @return static
     *
     * @param-out null|float             $newBaseAmount
     * @param-out null|float             $newPenaltyAmount
     * @param-out null|float             $newPenaltyPercent
     * @param-out null|DateTimeInterface $newBaseDate
     * @param-out null|float             $newBasePeriod
     * @param-out null|string            $newBasePeriodUnit
     */
    abstract public function getDocumentPaymentPenaltyTermsInLastPaymentTerm(
        ?float &$newBaseAmount,
        ?float &$newPenaltyAmount,
        ?float &$newPenaltyPercent,
        ?DateTimeInterface &$newBaseDate,
        ?float &$newBasePeriod,
        ?string &$newBasePeriodUnit
    ): static;

    /**
     * Go to the first Document Tax Breakdown
     *
     * @return bool
     */
    abstract public function firstDocumentTax(): bool;

    /**
     * Go to the next Document Tax Breakdown
     *
     * @return bool
     */
    abstract public function nextDocumentTax(): bool;

    /**
     * Get Document Tax Breakdown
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
     *
     * @param-out null|string            $newTaxCategory
     * @param-out null|string            $newTaxType
     * @param-out null|float             $newBasisAmount
     * @param-out null|float             $newTaxAmount
     * @param-out null|float             $newTaxPercent
     * @param-out null|string            $newExemptionReason
     * @param-out null|string            $newExemptionReasonCode
     * @param-out null|DateTimeInterface $newTaxDueDate
     * @param-out null|string            $newTaxDueCode
     */
    abstract public function getDocumentTax(
        ?string &$newTaxCategory,
        ?string &$newTaxType,
        ?float &$newBasisAmount,
        ?float &$newTaxAmount,
        ?float &$newTaxPercent,
        ?string &$newExemptionReason,
        ?string &$newExemptionReasonCode,
        ?DateTimeInterface &$newTaxDueDate,
        ?string &$newTaxDueCode
    ): static;

    /**
     * Go to the first Document Allowance/Charge
     *
     * @return bool
     */
    abstract public function firstDocumentAllowanceCharge(): bool;

    /**
     * Go to the next Document Allowance/Charge
     *
     * @return bool
     */
    abstract public function nextDocumentAllowanceCharge(): bool;

    /**
     * Get Document Allowance/Charge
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
     *
     * @param-out null|bool   $newChargeIndicator
     * @param-out null|float  $newAllowanceChargeAmount
     * @param-out null|float  $newAllowanceChargeBaseAmount
     * @param-out null|string $newTaxCategory
     * @param-out null|string $newTaxType
     * @param-out null|float  $newTaxPercent
     * @param-out null|string $newAllowanceChargeReason
     * @param-out null|string $newAllowanceChargeReasonCode
     * @param-out null|float  $newAllowanceChargePercent
     */
    abstract public function getDocumentAllowanceCharge(
        ?bool &$newChargeIndicator,
        ?float &$newAllowanceChargeAmount,
        ?float &$newAllowanceChargeBaseAmount,
        ?string &$newTaxCategory,
        ?string &$newTaxType,
        ?float &$newTaxPercent,
        ?string &$newAllowanceChargeReason,
        ?string &$newAllowanceChargeReasonCode,
        ?float &$newAllowanceChargePercent
    ): static;

    /**
     * Go to the first Document Logistic Service Charge
     *
     * @return bool
     */
    abstract public function firstDocumentLogisticServiceCharge(): bool;

    /**
     * Go to the next Document Logistic Service Charge
     *
     * @return bool
     */
    abstract public function nextDocumentLogisticServiceCharge(): bool;

    /**
     * Get Document Logistic Service Charge
     *
     * @param  null|float  $newChargeAmount Amount of the service fee
     * @param  null|string $newDescription  Identification of the service fee
     * @param  null|string $newTaxCategory  Coded description of the tax category
     * @param  null|string $newTaxType      Coded description of the tax type
     * @param  null|float  $newTaxPercent   Tax Rate (Percentage)
     * @return static
     *
     * @param-out null|float  $newChargeAmount
     * @param-out null|string $newDescription
     * @param-out null|string $newTaxCategory
     * @param-out null|string $newTaxType
     * @param-out null|float  $newTaxPercent
     */
    abstract public function getDocumentLogisticServiceCharge(
        ?float &$newChargeAmount,
        ?string &$newDescription,
        ?string &$newTaxCategory,
        ?string &$newTaxType,
        ?float &$newTaxPercent
    ): static;

    /**
     * Get the document summation
     *
     * @param  null|float $newNetAmount           Sum of the net amounts of all invoice lines
     * @param  null|float $newChargeTotalAmount   Sum of the charges
     * @param  null|float $newDiscountTotalAmount Sum of the discounts
     * @param  null|float $newTaxBasisAmount      Total invoice amount excluding sales tax
     * @param  null|float $newTaxTotalAmount      Total amount of the invoice sales tax (in the invoice currency)
     * @param  null|float $newTaxTotalAmount2     VAT total in the tax accounting currency
     * @param  null|float $newGrossAmount         Total invoice amount including sales tax
     * @param  null|float $newDueAmount           Payment amount due
     * @param  null|float $newPrepaidAmount       Prepayment amount
     * @param  null|float $newRoungingAmount      Rounding amount
     * @return static
     *
     * @param-out null|float $newNetAmount
     * @param-out null|float $newChargeTotalAmount
     * @param-out null|float $newDiscountTotalAmount
     * @param-out null|float $newTaxBasisAmount
     * @param-out null|float $newTaxTotalAmount
     * @param-out null|float $newTaxTotalAmount2
     * @param-out null|float $newGrossAmount
     * @param-out null|float $newDueAmount
     * @param-out null|float $newPrepaidAmount
     * @param-out null|float $newRoungingAmount
     */
    abstract public function getDocumentSummation(
        ?float &$newNetAmount,
        ?float &$newChargeTotalAmount,
        ?float &$newDiscountTotalAmount,
        ?float &$newTaxBasisAmount,
        ?float &$newTaxTotalAmount,
        ?float &$newTaxTotalAmount2,
        ?float &$newGrossAmount,
        ?float &$newDueAmount,
        ?float &$newPrepaidAmount,
        ?float &$newRoungingAmount
    ): static;

    /**
     * Go to the first specified advance payment
     *
     * @return bool
     */
    abstract public function firstDocumentSpecifiedAdvancePayment(): bool;

    /**
     * Go to the next specified advance payment
     *
     * @return bool
     */
    abstract public function nextDocumentSpecifiedAdvancePayment(): bool;

    /**
     * Get the current specified advance payment
     *
     * @param  null|float             $newPaidAmount                Amount of the advance payment
     * @param  null|DateTimeInterface $newFormattedReceivedDateTime Date on which the advance payment was received
     * @return static
     *
     * @param-out null|float             $newPaidAmount
     * @param-out null|DateTimeInterface $newFormattedReceivedDateTime
     */
    abstract public function getDocumentSpecifiedAdvancePayment(
        ?float &$newPaidAmount,
        ?DateTimeInterface &$newFormattedReceivedDateTime
    ): static;

    /**
     * Go to the first tax information in the current specified advance payment
     *
     * @return bool
     */
    abstract public function firstDocumentSpecifiedAdvancePaymentIncludedTradeTax(): bool;

    /**
     * Go to the next tax information in the current specified advance payment
     *
     * @return bool
     */
    abstract public function nextDocumentSpecifiedAdvancePaymentIncludedTradeTax(): bool;

    /**
     * Get tax information from the current specified advance payment
     *
     * @param  null|string $newTaxCategory         Coded description of the tax category
     * @param  null|string $newTaxType             Coded description of the tax type
     * @param  null|float  $newTaxAmount           Tax amount included in the advance payment
     * @param  null|float  $newTaxPercent          Tax rate (percentage)
     * @param  null|string $newExemptionReason     Reason for tax exemption (free text)
     * @param  null|string $newExemptionReasonCode Reason for tax exemption (code)
     * @return static
     *
     * @param-out null|string $newTaxCategory
     * @param-out null|string $newTaxType
     * @param-out null|float  $newTaxAmount
     * @param-out null|float  $newTaxPercent
     * @param-out null|string $newExemptionReason
     * @param-out null|string $newExemptionReasonCode
     */
    abstract public function getDocumentSpecifiedAdvancePaymentIncludedTradeTax(
        ?string &$newTaxCategory,
        ?string &$newTaxType,
        ?float &$newTaxAmount,
        ?float &$newTaxPercent,
        ?string &$newExemptionReason,
        ?string &$newExemptionReasonCode
    ): static;

    /**
     * Get the invoice reference from the current specified advance payment
     *
     * @param  null|string            $newReferenceNumber Reference number
     * @param  null|DateTimeInterface $newReferenceDate   Issue date of the reference
     * @param  null|string            $newTypeCode        Type of the referenced document
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     * @param-out null|string            $newTypeCode
     */
    abstract public function getDocumentSpecifiedAdvancePaymentInvoiceSpecifiedReferencedDocument(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate,
        ?string &$newTypeCode
    ): static;

    /**
     * Go to the first document position
     *
     * @return bool
     */
    abstract public function firstDocumentPosition(): bool;

    /**
     * Go to the next document position
     *
     * @return bool
     */
    abstract public function nextDocumentPosition(): bool;

    /**
     * Get position general information
     *
     * @param  null|string $newPositionId           Identification of the position
     * @param  null|string $newParentPositionId     Identification of the parent position
     * @param  null|string $newLineStatusCode       Indicates whether the invoice item contains prices that must be taken into account when calculating the invoice amount or whether only information is included
     * @param  null|string $newLineStatusReasonCode Type to specify whether the invoice line is
     * @return static
     *
     * @param-out null|string $newPositionId
     * @param-out null|string $newParentPositionId
     * @param-out null|string $newLineStatusCode
     * @param-out null|string $newLineStatusReasonCode
     */
    abstract public function getDocumentPosition(
        ?string &$newPositionId,
        ?string &$newParentPositionId,
        ?string &$newLineStatusCode,
        ?string &$newLineStatusReasonCode
    ): static;

    /**
     * Go to the first text information of the latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionNote(): bool;

    /**
     * Go to the next text information of the latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionNote(): bool;

    /**
     * Get text information from latest position
     *
     * @param  null|string $newContent     Text that contains unstructured information that is relevant to the invoice item
     * @param  null|string $newContentCode Code to classify the content of the free text of the invoice
     * @param  null|string $newSubjectCode Code for qualifying the free text for the invoice item
     * @return static
     *
     * @param-out null|string $newContent
     * @param-out null|string $newContentCode
     * @param-out null|string $newSubjectCode
     */
    abstract public function getDocumentPositionNote(
        ?string &$newContent,
        ?string &$newContentCode,
        ?string &$newSubjectCode
    ): static;

    /**
     * Get product details from latest position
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
     *
     * @param-out null|string $newProductId
     * @param-out null|string $newProductName
     * @param-out null|string $newProductDescription
     * @param-out null|string $newProductSellerId
     * @param-out null|string $newProductBuyerId
     * @param-out null|string $newProductGlobalId
     * @param-out null|string $newProductGlobalIdType
     * @param-out null|string $newProductIndustryId
     * @param-out null|string $newProductModelId
     * @param-out null|string $newProductBatchId
     * @param-out null|string $newProductBrandName
     * @param-out null|string $newProductModelName
     * @param-out null|string $newProductOriginTradeCountry
     */
    abstract public function getDocumentPositionProductDetails(
        ?string &$newProductId,
        ?string &$newProductName,
        ?string &$newProductDescription,
        ?string &$newProductSellerId,
        ?string &$newProductBuyerId,
        ?string &$newProductGlobalId,
        ?string &$newProductGlobalIdType,
        ?string &$newProductIndustryId,
        ?string &$newProductModelId,
        ?string &$newProductBatchId,
        ?string &$newProductBrandName,
        ?string &$newProductModelName,
        ?string &$newProductOriginTradeCountry
    ): static;

    /**
     * Go to the first product characteristics from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionProductCharacteristic(): bool;

    /**
     * Go to the next product characteristics from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionProductCharacteristic(): bool;

    /**
     * Get product characteristics from latest position
     *
     * @param  null|string $newProductCharacteristicDescription  Name of the attribute or characteristic ("Colour")
     * @param  null|string $newProductCharacteristicValue        Value of the attribute or characteristic ("Red")
     * @param  null|string $newProductCharacteristicType         Type (Code) of product characteristic
     * @param  null|float  $newProductCharacteristicMeasureValue Value of the characteristic (numerical measured)
     * @param  null|string $newProductCharacteristicMeasureUnit  Unit of value of the characteristic
     * @return static
     *
     * @param-out null|string $newProductCharacteristicDescription
     * @param-out null|string $newProductCharacteristicValue
     * @param-out null|string $newProductCharacteristicType
     * @param-out null|float  $newProductCharacteristicMeasureValue
     * @param-out null|string $newProductCharacteristicMeasureUnit
     */
    abstract public function getDocumentPositionProductCharacteristic(
        ?string &$newProductCharacteristicDescription,
        ?string &$newProductCharacteristicValue,
        ?string &$newProductCharacteristicType,
        ?float &$newProductCharacteristicMeasureValue,
        ?string &$newProductCharacteristicMeasureUnit
    ): static;

    /**
     * Go to the first product classification from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionProductClassification(): bool;

    /**
     * Go to the next product classification from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionProductClassification(): bool;

    /**
     * Get product classification from latest position
     *
     * @param  null|string $newProductClassificationCode          Classification identifier
     * @param  null|string $newProductClassificationListId        Identifier for the identification scheme of the item classification
     * @param  null|string $newProductClassificationListVersionId Version of the identification scheme
     * @param  null|string $newProductClassificationCodeClassname Name with which an article can be classified according to type or quality
     * @return static
     *
     * @param-out null|string $newProductClassificationCode
     * @param-out null|string $newProductClassificationListId
     * @param-out null|string $newProductClassificationListVersionId
     * @param-out null|string $newProductClassificationCodeClassname
     */
    abstract public function getDocumentPositionProductClassification(
        ?string &$newProductClassificationCode,
        ?string &$newProductClassificationListId,
        ?string &$newProductClassificationListVersionId,
        ?string &$newProductClassificationCodeClassname
    ): static;

    /**
     * Go to the first referenced product in latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionReferencedProduct(): bool;

    /**
     * Go to the next referenced product in latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionReferencedProduct(): bool;

    /**
     * Get referenced product from latest position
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
     *
     * @param-out null|string $newProductId
     * @param-out null|string $newProductName
     * @param-out null|string $newProductDescription
     * @param-out null|string $newProductSellerId
     * @param-out null|string $newProductBuyerId
     * @param-out null|string $newProductGlobalId
     * @param-out null|string $newProductGlobalIdType
     * @param-out null|string $newProductIndustryId
     * @param-out null|float  $newProductUnitQuantity
     * @param-out null|string $newProductUnitQuantityUnit
     */
    abstract public function getDocumentPositionReferencedProduct(
        ?string &$newProductId,
        ?string &$newProductName,
        ?string &$newProductDescription,
        ?string &$newProductSellerId,
        ?string &$newProductBuyerId,
        ?string &$newProductGlobalId,
        ?string &$newProductGlobalIdType,
        ?string &$newProductIndustryId,
        ?float &$newProductUnitQuantity,
        ?string &$newProductUnitQuantityUnit
    ): static;

    /**
     * Go to the first associated seller's order confirmation (line reference) from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionSellerOrderReference(): bool;

    /**
     * Go to the next associated seller's order confirmation (line reference) from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionSellerOrderReference(): bool;

    /**
     * Get the associated seller's order confirmation (line reference) from latest position
     *
     * @param  null|string            $newReferenceNumber     Seller's order confirmation number
     * @param  null|string            $newReferenceLineNumber Seller's order confirmation line number
     * @param  null|DateTimeInterface $newReferenceDate       Seller's order confirmation date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|string            $newReferenceLineNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     */
    abstract public function getDocumentPositionSellerOrderReference(
        ?string &$newReferenceNumber,
        ?string &$newReferenceLineNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static;

    /**
     * Go to the first associated buyer's order confirmation (line reference) from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionBuyerOrderReference(): bool;

    /**
     * Go to the next associated buyer's order confirmation (line reference) from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionBuyerOrderReference(): bool;

    /**
     * Get the associated buyer's order confirmation (line reference) from latest position
     *
     * @param  null|string            $newReferenceNumber     Buyer's order confirmation number
     * @param  null|string            $newReferenceLineNumber Buyer's order confirmation line number
     * @param  null|DateTimeInterface $newReferenceDate       Buyer's order confirmation date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|string            $newReferenceLineNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     */
    abstract public function getDocumentPositionBuyerOrderReference(
        ?string &$newReferenceNumber = null,
        ?string &$newReferenceLineNumber = null,
        ?DateTimeInterface &$newReferenceDate = null
    ): static;

    /**
     * Go to the first associated quotation (line reference) from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionQuotationReference(): bool;

    /**
     * Go to the next associated quotation (line reference)
     *
     * @return bool
     */
    abstract public function nextDocumentPositionQuotationReference(): bool;

    /**
     * Get the associated quotation (line reference) from latest position
     *
     * @param  null|string            $newReferenceNumber     Buyer's order confirmation number
     * @param  null|string            $newReferenceLineNumber Buyer's order confirmation line number
     * @param  null|DateTimeInterface $newReferenceDate       Buyer's order confirmation date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|string            $newReferenceLineNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     */
    abstract public function getDocumentPositionQuotationReference(
        ?string &$newReferenceNumber,
        ?string &$newReferenceLineNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static;

    /**
     * Go to the first associated contract (line reference) from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionContractReference(): bool;

    /**
     * Go to the next associated contract (line reference) from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionContractReference(): bool;

    /**
     * Get the associated contract (line reference) from latest position
     *
     * @param  null|string            $newReferenceNumber     Buyer's order confirmation number
     * @param  null|string            $newReferenceLineNumber Buyer's order confirmation line number
     * @param  null|DateTimeInterface $newReferenceDate       Buyer's order confirmation date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|string            $newReferenceLineNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     */
    abstract public function getDocumentPositionContractReference(
        ?string &$newReferenceNumber,
        ?string &$newReferenceLineNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static;

    /**
     * Go to first additional associated document (line reference) from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionAdditionalReference(): bool;

    /**
     * Go to next additional associated document (line reference) from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionAdditionalReference(): bool;

    /**
     * Get an additional associated document (line reference) from latest position
     *
     * @param  null|string                 $newReferenceNumber        Additional document number
     * @param  null|string                 $newReferenceLineNumber    Additional document line number
     * @param  null|DateTimeInterface      $newReferenceDate          Additional document date
     * @param  null|string                 $newTypeCode               Additional document type code
     * @param  null|string                 $newReferenceTypeCode      Additional document reference-type code
     * @param  null|string                 $newDescription            Additional document description
     * @param  null|InvoiceSuiteAttachment $newInvoiceSuiteAttachment Additional document attachment
     * @return static
     *
     * @param-out null|string                 $newReferenceNumber
     * @param-out null|string                 $newReferenceLineNumber
     * @param-out null|DateTimeInterface      $newReferenceDate
     * @param-out null|string                 $newTypeCode
     * @param-out null|string                 $newReferenceTypeCode
     * @param-out null|string                 $newDescription
     * @param-out null|InvoiceSuiteAttachment $newInvoiceSuiteAttachment
     */
    abstract public function getDocumentPositionAdditionalReference(
        ?string &$newReferenceNumber,
        ?string &$newReferenceLineNumber,
        ?DateTimeInterface &$newReferenceDate,
        ?string &$newTypeCode,
        ?string &$newReferenceTypeCode,
        ?string &$newDescription,
        ?InvoiceSuiteAttachment &$newInvoiceSuiteAttachment
    ): static;

    /**
     * Go to the first an additional ultimate customer order reference (line reference) from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionUltimateCustomerOrderReference(): bool;

    /**
     * Go to the next an additional ultimate customer order reference (line reference) from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionUltimateCustomerOrderReference(): bool;

    /**
     * Get an additional ultimate customer order reference (line reference) from latest position
     *
     * @param  null|string            $newReferenceNumber     Ultimate customer order number
     * @param  null|string            $newReferenceLineNumber Ultimate customer order line number
     * @param  null|DateTimeInterface $newReferenceDate       Ultimate customer order date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|string            $newReferenceLineNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     */
    abstract public function getDocumentPositionUltimateCustomerOrderReference(
        ?string &$newReferenceNumber,
        ?string &$newReferenceLineNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static;

    /**
     * Go to the first additional despatch advice reference (line reference) from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionDespatchAdviceReference(): bool;

    /**
     * Go to the next additional despatch advice reference (line reference) from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionDespatchAdviceReference(): bool;

    /**
     * Get an additional despatch advice reference (line reference) from latest position
     *
     * @param  null|string            $newReferenceNumber     Shipping notification number
     * @param  null|string            $newReferenceLineNumber Shipping notification line number
     * @param  null|DateTimeInterface $newReferenceDate       Shipping notification date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|string            $newReferenceLineNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     */
    abstract public function getDocumentPositionDespatchAdviceReference(
        ?string &$newReferenceNumber,
        ?string &$newReferenceLineNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static;

    /**
     * Go to the first additional receiving advice reference (line reference) from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionReceivingAdviceReference(): bool;

    /**
     * Go to the next additional receiving advice reference (line reference) from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionReceivingAdviceReference(): bool;

    /**
     * Get an additional receiving advice reference (line reference) from latest position
     *
     * @param  null|string            $newReferenceNumber     Receipt notification number
     * @param  null|string            $newReferenceLineNumber Receipt notification line number
     * @param  null|DateTimeInterface $newReferenceDate       Receipt notification date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|string            $newReferenceLineNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     */
    abstract public function getDocumentPositionReceivingAdviceReference(
        ?string &$newReferenceNumber,
        ?string &$newReferenceLineNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static;

    /**
     * Go to the first additional delivery note reference (line reference) from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionDeliveryNoteReference(): bool;

    /**
     * Go to the next additional delivery note reference (line reference) from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionDeliveryNoteReference(): bool;

    /**
     * Get an additional delivery note reference (line reference) from latest position
     *
     * @param  null|string            $newReferenceNumber     Delivery slip number
     * @param  null|string            $newReferenceLineNumber Delivery slip line number
     * @param  null|DateTimeInterface $newReferenceDate       Delivery slip date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|string            $newReferenceLineNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     */
    abstract public function getDocumentPositionDeliveryNoteReference(
        ?string &$newReferenceNumber,
        ?string &$newReferenceLineNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static;

    /**
     * Go to the first additional invoice document (reference to preceding invoice) (line reference) from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionInvoiceReference(): bool;

    /**
     * Go to the next additional invoice document (reference to preceding invoice) (line reference) from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionInvoiceReference(): bool;

    /**
     * Get an additional invoice document (reference to preceding invoice) (line reference) from latest position
     *
     * @param  null|string            $newReferenceNumber     Identification of an invoice previously sent
     * @param  null|string            $newReferenceLineNumber Identification of an invoice line previously sent
     * @param  null|DateTimeInterface $newReferenceDate       Date of the previous invoice
     * @param  null|string            $newTypeCode            Type code of previous invoice
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|string            $newReferenceLineNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     * @param-out null|string            $newTypeCode
     */
    abstract public function getDocumentPositionInvoiceReference(
        ?string &$newReferenceNumber,
        ?string &$newReferenceLineNumber,
        ?DateTimeInterface &$newReferenceDate,
        ?string &$newTypeCode
    ): static;

    /**
     * Go to the first additional object reference
     *
     * @return bool
     */
    abstract public function firstDocumentPositionAdditionalObjectReference(): bool;

    /**
     * Go to the next additional object reference
     *
     * @return bool
     */
    abstract public function nextDocumentPositionAdditionalObjectReference(): bool;

    /**
     * Get an additional object reference
     *
     * @param  null|string $newReferenceNumber   Object identification at the level on position-level
     * @param  null|string $newTypeCode          Labelling of the object identifier
     * @param  null|string $newReferenceTypeCode Schema identifier, Type of identifier for an item on which the invoice item is based
     * @return static
     *
     * @param-out null|string $newReferenceNumber
     * @param-out null|string $newTypeCode
     * @param-out null|string $newReferenceTypeCode
     */
    abstract public function getDocumentPositionAdditionalObjectReference(
        ?string &$newReferenceNumber = null,
        ?string &$newTypeCode = null,
        ?string &$newReferenceTypeCode = null
    ): static;

    /**
     * Returns true if a gross price was specified
     *
     * @return bool
     */
    abstract public function firstDcumentPositionGrossPrice(): bool;

    /**
     * Get the position's gross price from latest position
     *
     * @param  null|float  $newGrossPrice                  Unit price excluding sales tax before deduction of the discount on the item price
     * @param  null|float  $newGrossPriceBasisQuantity     Number of item units for which the price applies
     * @param  null|string $newGrossPriceBasisQuantityUnit Unit code of the number of item units for which the price applies
     * @return static
     *
     * @param-out null|float  $newGrossPrice
     * @param-out null|float  $newGrossPriceBasisQuantity
     * @param-out null|string $newGrossPriceBasisQuantityUnit
     */
    abstract public function getDocumentPositionGrossPrice(
        ?float &$newGrossPrice,
        ?float &$newGrossPriceBasisQuantity,
        ?string &$newGrossPriceBasisQuantityUnit
    ): static;

    /**
     * Go to the first discount or charge from the gross price from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionGrossPriceAllowanceCharge(): bool;

    /**
     * Go to the next discount or charge from the gross price from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionGrossPriceAllowanceCharge(): bool;

    /**
     * Get discount or charge from the gross price from latest position
     *
     * @param  null|float  $newGrossPriceAllowanceChargeAmount      Discount amount or charge amount on the item price
     * @param  null|bool   $newIsCharge                             Switch for charge/discount
     * @param  null|float  $newGrossPriceAllowanceChargePercent     Discount or charge on the item price in percent
     * @param  null|float  $newGrossPriceAllowanceChargeBasisAmount Base amount of the discount or charge
     * @param  null|string $newGrossPriceAllowanceChargeReason      Reason for discount or charge (free text)
     * @param  null|string $newGrossPriceAllowanceChargeReasonCode  Reason code for discount or charge (free text)
     * @return static
     *
     * @param-out null|float  $newGrossPriceAllowanceChargeAmount
     * @param-out null|bool   $newIsCharge
     * @param-out null|float  $newGrossPriceAllowanceChargePercent
     * @param-out null|float  $newGrossPriceAllowanceChargeBasisAmount
     * @param-out null|string $newGrossPriceAllowanceChargeReason
     * @param-out null|string $newGrossPriceAllowanceChargeReasonCode
     */
    abstract public function getDocumentPositionGrossPriceAllowanceCharge(
        ?float &$newGrossPriceAllowanceChargeAmount,
        ?bool &$newIsCharge,
        ?float &$newGrossPriceAllowanceChargePercent,
        ?float &$newGrossPriceAllowanceChargeBasisAmount,
        ?string &$newGrossPriceAllowanceChargeReason,
        ?string &$newGrossPriceAllowanceChargeReasonCode
    ): static;

    /**
     * Returns true if a net price was specified
     *
     * @return bool
     */
    abstract public function firstDocumentPositionNetPrice(): bool;

    /**
     * Get the position's net price from latest position
     *
     * @param  null|float  $newNetPrice                  Unit price excluding sales tax after deduction of the discount on the item price
     * @param  null|float  $newNetPriceBasisQuantity     Number of item units for which the price applies
     * @param  null|string $newNetPriceBasisQuantityUnit Unit code of the number of item units for which the price applies
     * @return static
     *
     * @param-out null|float  $newNetPrice
     * @param-out null|float  $newNetPriceBasisQuantity
     * @param-out null|string $newNetPriceBasisQuantityUnit
     */
    abstract public function getDocumentPositionNetPrice(
        ?float &$newNetPrice,
        ?float &$newNetPriceBasisQuantity,
        ?string &$newNetPriceBasisQuantityUnit
    ): static;

    /**
     * Go to the first position's net price included tax from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionNetPriceTax(): bool;

    /**
     * Go to the next position's net price included tax from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionNetPriceTax(): bool;

    /**
     * Get the position's net price included tax from latest position
     *
     * @param  null|string $newTaxCategory         Coded description of the tax category
     * @param  null|string $newTaxType             Coded description of the tax type
     * @param  null|float  $newTaxAmount           Tax total amount
     * @param  null|float  $newTaxPercent          Tax Rate (Percentage)
     * @param  null|string $newExemptionReason     Reason for tax exemption (free text)
     * @param  null|string $newExemptionReasonCode Reason for tax exemption (Code)
     * @return static
     *
     * @param-out null|string $newTaxCategory
     * @param-out null|string $newTaxType
     * @param-out null|float  $newTaxAmount
     * @param-out null|float  $newTaxPercent
     * @param-out null|string $newExemptionReason
     * @param-out null|string $newExemptionReasonCode
     */
    abstract public function getDocumentPositionNetPriceTax(
        ?string &$newTaxCategory,
        ?string &$newTaxType,
        ?float &$newTaxAmount,
        ?float &$newTaxPercent,
        ?string &$newExemptionReason,
        ?string &$newExemptionReasonCode
    ): static;

    /**
     * Get the position's quantities from latest position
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
     *
     * @param-out null|float  $newQuantity
     * @param-out null|string $newQuantityUnit
     * @param-out null|float  $newChargeFreeQuantity
     * @param-out null|string $newChargeFreeQuantityUnit
     * @param-out null|float  $newPackageQuantity
     * @param-out null|string $newPackageQuantityUnit
     * @param-out null|float  $newPerPackageUnitQuantity
     * @param-out null|string $newPerPackageUnitQuantityUnit
     * @param-out null|float  $newRequestedQuantity
     * @param-out null|string $newRequestedQuantityUnit
     * @param-out null|float  $newAgreedQuantity
     * @param-out null|string $newAgreedQuantityUnit
     */
    abstract public function getDocumentPositionQuantities(
        ?float &$newQuantity,
        ?string &$newQuantityUnit,
        ?float &$newChargeFreeQuantity,
        ?string &$newChargeFreeQuantityUnit,
        ?float &$newPackageQuantity,
        ?string &$newPackageQuantityUnit,
        ?float &$newPerPackageUnitQuantity,
        ?string &$newPerPackageUnitQuantityUnit,
        ?float &$newRequestedQuantity,
        ?string &$newRequestedQuantityUnit,
        ?float &$newAgreedQuantity,
        ?string &$newAgreedQuantityUnit,
    ): static;

    /**
     * Get the name of the position-level buyer requisitioner party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    abstract public function getDocumentPositionBuyerRequisitionerName(
        ?string &$newName
    ): static;

    /**
     * Get the description of the position-level buyer requisitioner party
     *
     * @param  null|string $newDescription Additional information about the position-level buyer requisitioner party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    abstract public function getDocumentPositionBuyerRequisitionerDescription(
        ?string &$newDescription
    ): static;

    /**
     * Get the role code of the PositionBuyerRequisitioner trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    abstract public function getDocumentPositionBuyerRequisitionerRoleCode(
        ?string &$newRoleCode
    ): static;

    /**
     * Go to the first ID of the position-level buyer requisitioner party
     *
     * @return bool
     */
    abstract public function firstDocumentPositionBuyerRequisitionerId(): bool;

    /**
     * Go to the next ID of the position-level buyer requisitioner party
     *
     * @return bool
     */
    abstract public function nextDocumentPositionBuyerRequisitionerId(): bool;

    /**
     * Get the ID of the position-level buyer requisitioner party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentPositionBuyerRequisitionerId(
        ?string &$newId
    ): static;

    /**
     * Go to the first global ID of the position-level buyer requisitioner party
     *
     * @return bool
     */
    abstract public function firstDocumentPositionBuyerRequisitionerGlobalId(): bool;

    /**
     * Go to the next global ID of the position-level buyer requisitioner party
     *
     * @return bool
     */
    abstract public function nextDocumentPositionBuyerRequisitionerGlobalId(): bool;

    /**
     * Get the Global ID of the position-level buyer requisitioner party
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    abstract public function getDocumentPositionBuyerRequisitionerGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static;

    /**
     * Go to the first Tax Registration of the position-level buyer requisitioner party
     *
     * @return bool
     */
    abstract public function firstDocumentPositionBuyerRequisitionerTaxRegistration(): bool;

    /**
     * Go to the next Tax Registration of the position-level buyer requisitioner party
     *
     * @return bool
     */
    abstract public function nextDocumentPositionBuyerRequisitionerTaxRegistration(): bool;

    /**
     * Get the Tax Registration of the position-level buyer requisitioner party
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    abstract public function getDocumentPositionBuyerRequisitionerTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static;

    /**
     * Go to the first address of the position-level buyer requisitioner party
     *
     * @return bool
     */
    abstract public function firstDocumentPositionBuyerRequisitionerAddress(): bool;

    /**
     * Go to the next address of the position-level buyer requisitioner party
     *
     * @return bool
     */
    abstract public function nextDocumentPositionBuyerRequisitionerAddress(): bool;

    /**
     * Get the address of the position-level buyer requisitioner party
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     *
     * @param-out null|string $newAddressLine1
     * @param-out null|string $newAddressLine2
     * @param-out null|string $newAddressLine3
     * @param-out null|string $newPostcode
     * @param-out null|string $newCity
     * @param-out null|string $newCountryId
     * @param-out null|string $newSubDivision
     */
    abstract public function getDocumentPositionBuyerRequisitionerAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static;

    /**
     * Go to the first the legal information of the position-level buyer requisitioner party
     *
     * @return bool
     */
    abstract public function firstDocumentPositionBuyerRequisitionerLegalOrganisation(): bool;

    /**
     * Go to the next the legal information of the position-level buyer requisitioner party
     *
     * @return bool
     */
    abstract public function nextDocumentPositionBuyerRequisitionerLegalOrganisation(): bool;

    /**
     * Get the legal information of the position-level buyer requisitioner party
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    abstract public function getDocumentPositionBuyerRequisitionerLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static;

    /**
     * Go to the first contact information of the position-level buyer requisitioner party
     *
     * @return bool
     */
    abstract public function firstDocumentPositionBuyerRequisitionerContact(): bool;

    /**
     * Go to the next contact information of the position-level buyer requisitioner party
     *
     * @return bool
     */
    abstract public function nextDocumentPositionBuyerRequisitionerContact(): bool;

    /**
     * Get the contact information of the position-level buyer requisitioner party
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    abstract public function getDocumentPositionBuyerRequisitionerContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static;

    /**
     * Go to the first communication information of the position-level buyer requisitioner party
     *
     * @return bool
     */
    abstract public function firstDocumentPositionBuyerRequisitionerCommunication(): bool;

    /**
     * Go to the next communication information of the position-level buyer requisitioner party
     *
     * @return bool
     */
    abstract public function nextDocumentPositionBuyerRequisitionerCommunication(): bool;

    /**
     * Get communication information of the position-level buyer requisitioner party
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    abstract public function getDocumentPositionBuyerRequisitionerCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static;

    /**
     * Get the name of the Ship-To party from latest position
     *
     * @param  string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    abstract public function getDocumentPositionShipToName(
        ?string &$newName
    ): static;

    /**
     * Get the description of the position-level ship-to party
     *
     * @param  null|string $newDescription Additional information about the position-level ship-to party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    abstract public function getDocumentPositionShipToDescription(
        ?string &$newDescription
    ): static;

    /**
     * Get the role code of the PositionShipTo trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    abstract public function getDocumentPositionShipToRoleCode(
        ?string &$newRoleCode
    ): static;

    /**
     * Go to the first ID of the Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionShipToId(): bool;

    /**
     * Go to the next ID of the Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionShipToId(): bool;

    /**
     * Get the ID of the Ship-To party from latest position
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentPositionShipToId(
        ?string &$newId
    ): static;

    /**
     * Go to the first ID of the Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionShipToGlobalId(): bool;

    /**
     * Go to the next ID of the Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionShipToGlobalId(): bool;

    /**
     * Get the Global ID of the Ship-To party from latest position
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    abstract public function getDocumentPositionShipToGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static;

    /**
     * Go to the first Tax Registration of the Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionShipToTaxRegistration(): bool;

    /**
     * Go to the next Tax Registration of the Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionShipToTaxRegistration(): bool;

    /**
     * Get the Tax Registration of the Ship-To party from latest position
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    abstract public function getDocumentPositionShipToTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static;

    /**
     * Go to the first address of the Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionShipToAddress(): bool;

    /**
     * Go to the first address of the Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionShipToAddress(): bool;

    /**
     * Get the address of the Ship-To party from latest position
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     *
     * @param-out null|string $newAddressLine1
     * @param-out null|string $newAddressLine2
     * @param-out null|string $newAddressLine3
     * @param-out null|string $newPostcode
     * @param-out null|string $newCity
     * @param-out null|string $newCountryId
     * @param-out null|string $newSubDivision
     */
    abstract public function getDocumentPositionShipToAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static;

    /**
     * Go to the first the legal information of the Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionShipToLegalOrganisation(): bool;

    /**
     * Go to the next the legal information of the Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionShipToLegalOrganisation(): bool;

    /**
     * Get the legal information of the Ship-To party from latest position
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    abstract public function getDocumentPositionShipToLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static;

    /**
     * Go to the first contact information of the Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionShipToContact(): bool;

    /**
     * Go to the next contact information of the Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionShipToContact(): bool;

    /**
     * Get the contact information of the Ship-To party from latest position
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    abstract public function getDocumentPositionShipToContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static;

    /**
     * Go to the first communication information of the Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionShipToCommunication(): bool;

    /**
     * Go to the next communication information of the Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionShipToCommunication(): bool;

    /**
     * Get the communication information of the Ship-To party from latest position
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    abstract public function getDocumentPositionShipToCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static;

    /**
     * Get the name of the ultimate Ship-To party from latest position
     *
     * @param  string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    abstract public function getDocumentPositionUltimateShipToName(
        ?string &$newName
    ): static;

    /**
     * Get the description of the position-level ultimate ship-to party
     *
     * @param  null|string $newDescription Additional information about the position-level ultimate ship-to party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    abstract public function getDocumentPositionUltimateShipToDescription(
        ?string &$newDescription
    ): static;

    /**
     * Get the role code of the PositionUltimateShipTo trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    abstract public function getDocumentPositionUltimateShipToRoleCode(
        ?string &$newRoleCode
    ): static;

    /**
     * Go to the first ID of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionUltimateShipToId(): bool;

    /**
     * Go to the next ID of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionUltimateShipToId(): bool;

    /**
     * Get the ID of the ultimate Ship-To party from latest position
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    abstract public function getDocumentPositionUltimateShipToId(
        ?string &$newId
    ): static;

    /**
     * Go to the first ID of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionUltimateShipToGlobalId(): bool;

    /**
     * Go to the next ID of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionUltimateShipToGlobalId(): bool;

    /**
     * Get the Global ID of the ultimate Ship-To party from latest position
     *
     * @param  null|string $newGlobalId     a global identifier of the party
     * @param  null|string $newGlobalIdType type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    abstract public function getDocumentPositionUltimateShipToGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static;

    /**
     * Go to the first Tax Registration of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionUltimateShipToTaxRegistration(): bool;

    /**
     * Go to the next Tax Registration of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionUltimateShipToTaxRegistration(): bool;

    /**
     * Get the Tax Registration of the ultimate Ship-To party from latest position
     *
     * @param  null|string $newTaxRegistrationType Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    abstract public function getDocumentPositionUltimateShipToTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static;

    /**
     * Go to the first address of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionUltimateShipToAddress(): bool;

    /**
     * Go to the first address of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionUltimateShipToAddress(): bool;

    /**
     * Get the address of the ultimate Ship-To party from latest position
     *
     * @param  null|string $newAddressLine1 The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    country in which the party's address is located
     * @param  null|string $newSubDivision  region or federal state in which the party's address is located
     * @return static
     *
     * @param-out null|string $newAddressLine1
     * @param-out null|string $newAddressLine2
     * @param-out null|string $newAddressLine3
     * @param-out null|string $newPostcode
     * @param-out null|string $newCity
     * @param-out null|string $newCountryId
     * @param-out null|string $newSubDivision
     */
    abstract public function getDocumentPositionUltimateShipToAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static;

    /**
     * Go to the first the legal information of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionUltimateShipToLegalOrganisation(): bool;

    /**
     * Go to the next the legal information of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionUltimateShipToLegalOrganisation(): bool;

    /**
     * Get the legal information of the ultimate Ship-To party from latest position
     *
     * @param  null|string $newType type of the identification number of the legal registration of the party
     * @param  null|string $newId   identification number of the legal registration of the party
     * @param  null|string $newName name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    abstract public function getDocumentPositionUltimateShipToLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static;

    /**
     * Go to the first contact information of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionUltimateShipToContact(): bool;

    /**
     * Go to the next contact information of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionUltimateShipToContact(): bool;

    /**
     * Get the contact information of the ultimate Ship-To party from latest position
     *
     * @param  null|string $newPersonName     name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName name of the department for the contact point
     * @param  null|string $newPhoneNumber    telephone number for the contact point
     * @param  null|string $newFaxNumber      fax number of the contact point
     * @param  null|string $newEmailAddress   E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    abstract public function getDocumentPositionUltimateShipToContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static;

    /**
     * Go to the first communication information of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionUltimateShipToCommunication(): bool;

    /**
     * Go to the next communication information of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionUltimateShipToCommunication(): bool;

    /**
     * Get the communication information of the ultimate Ship-To party from latest position
     *
     * @param  null|string $newType the type for the party's electronic address
     * @param  null|string $newUri  the party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    abstract public function getDocumentPositionUltimateShipToCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static;

    /**
     * Get the date of the delivery from latest position
     *
     * @param  null|DateTimeInterface $newDate
     * @return static
     *
     * @param-out null|DateTimeInterface $newDate
     */
    abstract public function getDocumentPositionSupplyChainEvent(
        ?DateTimeInterface &$newDate
    ): static;

    /**
     * Go to the first billing period
     *
     * @return bool
     */
    abstract public function firstDocumentPositionBillingPeriod(): bool;

    /**
     * Go to the next billing period
     *
     * @return bool
     */
    abstract public function nextDocumentPositionBillingPeriod(): bool;

    /**
     * Get the start and/or end date of the billing period from latest position
     *
     * @param  null|DateTimeInterface $newStartDate   Start of the billing period
     * @param  null|DateTimeInterface $newEndDate     End of the billing period
     * @param  null|string            $newDescription Further information of the billing period (Obsolete)
     * @return static
     *
     * @param-out null|DateTimeInterface $newStartDate
     * @param-out null|DateTimeInterface $newEndDate
     * @param-out null|string            $newDescription
     */
    abstract public function getDocumentPositionBillingPeriod(
        ?DateTimeInterface &$newStartDate,
        ?DateTimeInterface &$newEndDate,
        ?string &$newDescription,
    ): static;

    /**
     * Go to the first position's tax information from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionTax(): bool;

    /**
     * Go to the next position's tax information from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionTax(): bool;

    /**
     * Get the position's tax information from latest position
     *
     * @param  null|string $newTaxCategory         Coded description of the tax category
     * @param  null|string $newTaxType             Coded description of the tax type
     * @param  null|float  $newTaxAmount           Tax total amount
     * @param  null|float  $newTaxPercent          Tax Rate (Percentage)
     * @param  null|string $newExemptionReason     Reason for tax exemption (free text)
     * @param  null|string $newExemptionReasonCode Reason for tax exemption (Code)
     * @return static
     *
     * @param-out null|string $newTaxCategory
     * @param-out null|string $newTaxType
     * @param-out null|float  $newTaxAmount
     * @param-out null|float  $newTaxPercent
     * @param-out null|string $newExemptionReason
     * @param-out null|string $newExemptionReasonCode
     */
    abstract public function getDocumentPositionTax(
        ?string &$newTaxCategory,
        ?string &$newTaxType,
        ?float &$newTaxAmount,
        ?float &$newTaxPercent,
        ?string &$newExemptionReason,
        ?string &$newExemptionReasonCode,
    ): static;

    /**
     * Go to the first Document position Allowance/Charge from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionAllowanceCharge(): bool;

    /**
     * Go to the next Document position Allowance/Charge from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionAllowanceCharge(): bool;

    /**
     * Get Document position Allowance/Charge from latest position
     *
     * @param  null|bool   $newChargeIndicator           Switch that indicates whether the following data refer to an surcharge or a discount, true means that this an charge
     * @param  null|float  $newAllowanceChargeAmount     Amount of the surcharge or discount
     * @param  null|float  $newAllowanceChargeBaseAmount The base amount that may be used in conjunction with the percentage of the surcharge or discount
     * @param  null|string $newAllowanceChargeReason     Reason given in text form for the surcharge or discount
     * @param  null|string $newAllowanceChargeReasonCode Reason given as a code for the surcharge or discount
     * @param  null|float  $newAllowanceChargePercent    Percentage that may be used, in conjunction with the document level allowance base amount, to calculate the document level allowance or charge amount. To state 20%, use value 20
     * @return static
     *
     * @param-out null|bool   $newChargeIndicator
     * @param-out null|float  $newAllowanceChargeAmount
     * @param-out null|float  $newAllowanceChargeBaseAmount
     * @param-out null|string $newAllowanceChargeReason
     * @param-out null|string $newAllowanceChargeReasonCode
     * @param-out null|float  $newAllowanceChargePercent
     */
    abstract public function getDocumentPositionAllowanceCharge(
        ?bool &$newChargeIndicator,
        ?float &$newAllowanceChargeAmount,
        ?float &$newAllowanceChargeBaseAmount,
        ?string &$newAllowanceChargeReason,
        ?string &$newAllowanceChargeReasonCode,
        ?float &$newAllowanceChargePercent
    ): static;

    /**
     * Returns true if a position summation exists
     *
     * @return bool
     */
    abstract public function firstDocumentPositionSummation(): bool;

    /**
     * Get the document position summation from latest position
     *
     * @param  null|float $newNetAmount           Net amount
     * @param  null|float $newChargeTotalAmount   Sum of the charges
     * @param  null|float $newDiscountTotalAmount Sum of the discounts
     * @param  null|float $newTaxTotalAmount      Total amount of the line (in the invoice currency)
     * @param  null|float $newGrossAmount         Total invoice line amount including sales tax
     * @return static
     *
     * @param-out null|float $newNetAmount
     * @param-out null|float $newChargeTotalAmount
     * @param-out null|float $newDiscountTotalAmount
     * @param-out null|float $newTaxTotalAmount
     * @param-out null|float $newGrossAmount
     */
    abstract public function getDocumentPositionSummation(
        ?float &$newNetAmount,
        ?float &$newChargeTotalAmount,
        ?float &$newDiscountTotalAmount,
        ?float &$newTaxTotalAmount,
        ?float &$newGrossAmount
    ): static;

    /**
     * Go to the first posting reference from latest position
     *
     * @return bool
     */
    abstract public function firstDocumentPositionPostingReference(): bool;

    /**
     * Go to the next posting reference from latest position
     *
     * @return bool
     */
    abstract public function nextDocumentPositionPostingReference(): bool;

    /**
     * Get a position's posting reference from latest position
     *
     * @param  null|string $newType      Type of the posting reference
     * @param  null|string $newAccountId Posting reference of the byuer
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newAccountId
     */
    abstract public function getDocumentPositionPostingReference(
        ?string &$newType,
        ?string &$newAccountId
    ): static;
}
