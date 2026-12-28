<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\zffx;

use DateTimeInterface;
use horstoeko\invoicesuite\documents\abstracts\InvoiceSuiteAbstractDocumentFormatReader;
use horstoeko\invoicesuite\documents\concerns\HandlesReaderPointers;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteAddressDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteAllowanceChargeDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteCommunicationDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteContactDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteDateRangeDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteDocumentHeaderDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteDocumentPositionDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteIdDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteMeasureDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteNoteDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteOrganisationDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePartyDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePaymentMeanDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePaymentTermDiscountDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePaymentTermDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePaymentTermPenaltyDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePeriodDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePriceGrossDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitePriceNetDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteProductCharacteristicDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteProductClassificationDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteProductDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteProjectDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteQuantityDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteReferenceDocumentDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteReferenceDocumentExtDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteReferenceDocumentLineDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteReferenceDocumentLineExtDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteReferenceProductDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteServiceChargeDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteSpecifiedAdvancePaymentDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteSummationDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuitesummationLineDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteTaxDTO;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\AdvancePaymentType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\LegalOrganizationType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\LogisticsServiceChargeType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\NoteType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\ProcuringProjectType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\ProductCharacteristicType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\ProductClassificationType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\ReferencedDocumentType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\ReferencedProductType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\SpecifiedPeriodType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\SupplyChainTradeLineItemType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\TaxRegistrationType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\TradeAccountingAccountType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\TradeAddressType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\TradeAllowanceChargeType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\TradeContactType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\TradePaymentDiscountTermsType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\TradePaymentPenaltyTermsType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\TradePaymentTermsType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\TradeProductType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\TradeSettlementPaymentMeansType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\TradeTaxType;
use horstoeko\invoicesuite\documents\providers\zffx\models\ram\UniversalCommunicationType;
use horstoeko\invoicesuite\documents\providers\zffx\models\rsm\CrossIndustryInvoiceType;
use horstoeko\invoicesuite\documents\providers\zffx\models\udt\IDType;
use horstoeko\invoicesuite\exceptions\InvoiceSuiteInvalidArgumentException;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteAttachment;
use horstoeko\invoicesuite\utils\InvoiceSuiteDateTimeUtils;
use horstoeko\invoicesuite\utils\InvoiceSuitePointerUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;
use ValueError;

/**
 * Reader for ZUGFeRD and Factur-X documents.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class InvoiceSuiteZfFxProviderReader extends InvoiceSuiteAbstractDocumentFormatReader
{
    use HandlesReaderPointers;
    use InvoiceSuiteZfFxChecksProfiles;

    /**
     * Create a DTO from this document
     *
     * @param  null|InvoiceSuiteDocumentHeaderDTO $newDocumentDTO Data-Transfer-Object
     * @return static
     *
     * @param-out InvoiceSuiteDocumentHeaderDTO $newDocumentDTO
     *
     * @throws InvoiceSuiteInvalidArgumentException
     * @throws ValueError
     */
    public function convertToDTO(
        ?InvoiceSuiteDocumentHeaderDTO &$newDocumentDTO
    ): static {
        $this->traceMethodEnter(__METHOD__);

        // Initialize

        $this->resetCurrentDocumentSubPointers();

        // Create DTO

        $newDocumentDTO = new InvoiceSuiteDocumentHeaderDTO();

        // Document-Level General information

        $this->getDocumentNo($newDocumentNo);
        $newDocumentDTO->setNumber($newDocumentNo);

        $this->getDocumentType($newDocumentType);
        $newDocumentDTO->setType($newDocumentType);

        $this->getDocumentDescription($newDocumentDescription);
        $newDocumentDTO->setDescription($newDocumentDescription);

        $this->getDocumentLanguage($newDocumentLanguage);
        $newDocumentDTO->setLanguage($newDocumentLanguage);

        $this->getDocumentDate($newDocumentDate);
        $newDocumentDTO->setDate($newDocumentDate);

        $this->getDocumentCompleteDate($newDocumentCompleteDate);
        $newDocumentDTO->setCompleteDate($newDocumentCompleteDate);

        $this->getDocumentCurrency($newDocumentCurrency);
        $newDocumentDTO->setCurrency($newDocumentCurrency);

        $this->getDocumentTaxCurrency($newDocumentTaxCurrency);
        $newDocumentDTO->setTaxCurrency($newDocumentTaxCurrency);

        $this->getDocumentIsCopy($newDocumentIsCopy);
        $newDocumentDTO->setIsCopy($newDocumentIsCopy);

        $this->getDocumentIsTest($newDocumentIsTest);
        $newDocumentDTO->setIsTest($newDocumentIsTest);

        // Document-Level Notes

        while ($this->nextDocumentNote()) {
            $this->getDocumentNote(
                $newDocumentNoteContent,
                $newDocumentNoteContentCode,
                $newDocumentNoteSubjectCode
            );

            $newDocumentDTO->addNote(
                new InvoiceSuiteNoteDTO(
                    $newDocumentNoteContent,
                    $newDocumentNoteContentCode,
                    $newDocumentNoteSubjectCode
                )
            );
        }

        // Document-Level Billing period

        while ($this->nextDocumentBillingPeriod()) {
            $this->getDocumentBillingPeriod(
                $newDocumentBillingPeriodStartDate,
                $newDocumentBillingPeriodEndDate,
                $newDocumentBillingPeriodDescription
            );

            $newDocumentDTO->addBillingPeriod(
                new InvoiceSuiteDateRangeDTO(
                    $newDocumentBillingPeriodStartDate,
                    $newDocumentBillingPeriodEndDate,
                    $newDocumentBillingPeriodDescription
                )
            );
        }

        // Document-Level Posting Reference

        while ($this->nextDocumentPostingReference()) {
            $this->getDocumentPostingReference(
                $newDocumentPostingReferenceType,
                $newDocumentPostingReferenceAccountId
            );

            $newDocumentDTO->addPostingReference(
                new InvoiceSuiteIdDTO(
                    $newDocumentPostingReferenceAccountId,
                    $newDocumentPostingReferenceType
                )
            );
        }

        // Document-Level Seller Order Reference

        while ($this->nextDocumentSellerOrderReference()) {
            $this->getDocumentSellerOrderReference(
                $newDocumentSellerOrderReferenceNumber,
                $newDocumentSellerOrderReferenceDate
            );

            $newDocumentDTO->addSellerOrderReference(
                new InvoiceSuiteReferenceDocumentDTO(
                    $newDocumentSellerOrderReferenceNumber,
                    $newDocumentSellerOrderReferenceDate
                )
            );
        }

        // Document-Level Buyer Order Reference

        while ($this->nextDocumentBuyerOrderReference()) {
            $this->getDocumentBuyerOrderReference(
                $newDocumentBuyerOrderReferenceNumber,
                $newDocumentBuyerOrderReferenceDate
            );

            $newDocumentDTO->addBuyerOrderReference(
                new InvoiceSuiteReferenceDocumentDTO(
                    $newDocumentBuyerOrderReferenceNumber,
                    $newDocumentBuyerOrderReferenceDate
                )
            );
        }

        // Document-Level Quotation Reference

        while ($this->nextDocumentQuotationReference()) {
            $this->getDocumentQuotationReference(
                $newDocumentQuotationReferenceNumber,
                $newDocumentQuotationReferenceDate
            );

            $newDocumentDTO->addQuotationReference(
                new InvoiceSuiteReferenceDocumentDTO(
                    $newDocumentQuotationReferenceNumber,
                    $newDocumentQuotationReferenceDate
                )
            );
        }

        // Document-Level Contract Reference

        while ($this->nextDocumentContractReference()) {
            $this->getDocumentContractReference(
                $newDocumentContractReferenceNumber,
                $newDocumentContractReferenceDate
            );

            $newDocumentDTO->addContractReference(
                new InvoiceSuiteReferenceDocumentDTO(
                    $newDocumentContractReferenceNumber,
                    $newDocumentContractReferenceDate
                )
            );
        }

        // Document-Level Additional Reference

        while ($this->nextDocumentAdditionalReference()) {
            $this->getDocumentAdditionalReference(
                $newDocumentAdditionalReferenceNumber,
                $newDocumentAdditionalReferenceDate,
                $newDocumentAdditionalReferenceTypeCode,
                $newDocumentAdditionalReferenceReferenceTypeCode,
                $newDocumentAdditionalReferenceDescription,
                $newDocumentAdditionalReferenceAttachment
            );

            $newDocumentDTO->addAdditionalReference(
                new InvoiceSuiteReferenceDocumentExtDTO(
                    $newDocumentAdditionalReferenceNumber,
                    $newDocumentAdditionalReferenceDate,
                    $newDocumentAdditionalReferenceTypeCode,
                    $newDocumentAdditionalReferenceReferenceTypeCode,
                    $newDocumentAdditionalReferenceDescription,
                    $newDocumentAdditionalReferenceAttachment
                )
            );
        }

        // Document-Level Invoice Reference

        while ($this->nextDocumentInvoiceReference()) {
            $this->getDocumentInvoiceReference(
                $newDocumentInvoiceReferenceNumber,
                $newDocumentInvoiceReferenceDate,
                $newDocumentInvoiceReferenceTypeCode
            );

            $newDocumentDTO->addInvoiceReference(
                new InvoiceSuiteReferenceDocumentExtDTO(
                    $newDocumentInvoiceReferenceNumber,
                    $newDocumentInvoiceReferenceDate,
                    $newDocumentInvoiceReferenceTypeCode
                )
            );
        }

        // Document-Level Project Reference

        while ($this->nextDocumentProjectReference()) {
            $this->getDocumentProjectReference(
                $newDocumentProjectReferenceNumber,
                $newDocumentProjectReferenceName
            );

            $newDocumentDTO->addProjectReference(
                new InvoiceSuiteProjectDTO(
                    $newDocumentProjectReferenceNumber,
                    $newDocumentProjectReferenceName
                )
            );
        }

        // Document-Level Ultimate Customer Order Reference

        while ($this->nextDocumentUltimateCustomerOrderReference()) {
            $this->getDocumentUltimateCustomerOrderReference(
                $newDocumentUltimateCustomerOrderReferenceNumber,
                $newDocumentUltimateCustomerOrderReferenceDate
            );

            $newDocumentDTO->addUltimateCustomerOrderReference(
                new InvoiceSuiteReferenceDocumentDTO(
                    $newDocumentUltimateCustomerOrderReferenceNumber,
                    $newDocumentUltimateCustomerOrderReferenceDate
                )
            );
        }

        // Document-Level Despatch Advice Reference

        while ($this->nextDocumentDespatchAdviceReference()) {
            $this->getDocumentDespatchAdviceReference(
                $newDocumentDespatchAdviceReferenceNumber,
                $newDocumentDespatchAdviceReferenceDate
            );

            $newDocumentDTO->addDespatchAdviceReference(
                new InvoiceSuiteReferenceDocumentDTO(
                    $newDocumentDespatchAdviceReferenceNumber,
                    $newDocumentDespatchAdviceReferenceDate
                )
            );
        }

        // Document-Level Receiving Advice Reference

        while ($this->nextDocumentReceivingAdviceReference()) {
            $this->getDocumentReceivingAdviceReference(
                $newDocumentReceivingAdviceReferenceNumber,
                $newDocumentReceivingAdviceReferenceDate
            );

            $newDocumentDTO->addReceivingAdviceReference(
                new InvoiceSuiteReferenceDocumentDTO(
                    $newDocumentReceivingAdviceReferenceNumber,
                    $newDocumentReceivingAdviceReferenceDate
                )
            );
        }

        // Document-Level Delivery Note Reference

        while ($this->nextDocumentDeliveryNoteReference()) {
            $this->getDocumentDeliveryNoteReference(
                $newDocumentDeliveryNoteReferenceNumber,
                $newDocumentDeliveryNoteReferenceDate
            );

            $newDocumentDTO->addDeliveryNoteReference(
                new InvoiceSuiteReferenceDocumentDTO(
                    $newDocumentDeliveryNoteReferenceNumber,
                    $newDocumentDeliveryNoteReferenceDate
                )
            );
        }

        // Document-Level Supply Chain Event

        $this->getDocumentSupplyChainEvent($newDocumentSupplyChainEvent);

        $newDocumentDTO->addSupplyChainEvent($newDocumentSupplyChainEvent);

        // Document-Level Buyer Reference

        $this->getDocumentBuyerReference($newDocumentBuyerReference);

        $newDocumentDTO->addBuyerReference(new InvoiceSuiteIdDTO($newDocumentBuyerReference));

        // Document-Level Delivery Terms

        $this->getDocumentDeliveryTerms($newDocumentDeliveryTerms);

        $newDocumentDTO->addDeliveryTerm(new InvoiceSuiteIdDTO($newDocumentDeliveryTerms));

        // Document-Level Seller/Supplier Party

        $newDocumentDTO->setSellerParty(new InvoiceSuitePartyDTO());

        $this->getDocumentSellerName($newDocumentSellerName);
        $newDocumentDTO->getSellerParty()->addName($newDocumentSellerName);

        $this->getDocumentSellerDescription($newDocumentSellerDescription);
        $newDocumentDTO->getSellerParty()->addDescription($newDocumentSellerDescription);

        $this->getDocumentSellerRoleCode($newDocumentSellerRoleCode);
        $newDocumentDTO->getSellerParty()->addRoleCode($newDocumentSellerRoleCode);

        while ($this->nextDocumentSellerId()) {
            $this->getDocumentSellerId(
                $newDocumentSellerId
            );

            $newDocumentDTO->getSellerParty()->addId(
                new InvoiceSuiteIdDTO(
                    $newDocumentSellerId
                )
            );
        }

        while ($this->nextDocumentSellerGlobalId()) {
            $this->getDocumentSellerGlobalId(
                $newDocumentSellerGlobalId,
                $newDocumentSellerGlobalIdType
            );

            $newDocumentDTO->getSellerParty()->addGlobalId(
                new InvoiceSuiteIdDTO(
                    $newDocumentSellerGlobalId,
                    $newDocumentSellerGlobalIdType
                )
            );
        }

        while ($this->nextDocumentSellerTaxRegistration()) {
            $this->getDocumentSellerTaxRegistration(
                $newDocumentSellerTaxRegistationType,
                $newDocumentSellerTaxRegistationId
            );

            $newDocumentDTO->getSellerParty()->addTaxRegistration(
                new InvoiceSuiteIdDTO(
                    $newDocumentSellerTaxRegistationId,
                    $newDocumentSellerTaxRegistationType
                )
            );
        }

        while ($this->nextDocumentSellerAddress()) {
            $this->getDocumentSellerAddress(
                $documentSellerAddressLine1,
                $documentSellerAddressLine2,
                $documentSellerAddressLine3,
                $documentSellerAddressPostCode,
                $documentSellerAddressCity,
                $documentSellerAddressCountry,
                $documentSellerAddressSubDivision
            );

            $newDocumentDTO->getSellerParty()->addAddress(new InvoiceSuiteAddressDTO(
                $documentSellerAddressLine1,
                $documentSellerAddressLine2,
                $documentSellerAddressLine3,
                $documentSellerAddressPostCode,
                $documentSellerAddressCity,
                $documentSellerAddressCountry,
                $documentSellerAddressSubDivision
            ));
        }

        while ($this->nextDocumentSellerLegalOrganisation()) {
            $this->getDocumentSellerLegalOrganisation(
                $newDocumentSellerLegalOrganisationType,
                $newDocumentSellerLegalOrganisationId,
                $newDocumentSellerLegalOrganisationName
            );

            $newDocumentDTO->getSellerParty()->addLegalOrganisation(new InvoiceSuiteOrganisationDTO(
                $newDocumentSellerLegalOrganisationId,
                $newDocumentSellerLegalOrganisationType,
                $newDocumentSellerLegalOrganisationName
            ));
        }

        while ($this->nextDocumentSellerContact()) {
            $this->getDocumentSellerContact(
                $newDocumentSellerContactPersonName,
                $newDocumentSellerContactDepartmentName,
                $newDocumentSellerContactPhoneNumber,
                $newDocumentSellerContactFaxNumber,
                $newDocumentSellerContactEmailAddress
            );

            $newDocumentDTO->getSellerParty()->addContact(
                new InvoiceSuiteContactDTO(
                    $newDocumentSellerContactPersonName,
                    $newDocumentSellerContactDepartmentName,
                    $newDocumentSellerContactPhoneNumber,
                    $newDocumentSellerContactFaxNumber,
                    $newDocumentSellerContactEmailAddress
                )
            );
        }

        while ($this->nextDocumentSellerCommunication()) {
            $this->getDocumentSellerCommunication(
                $newDocumentSellerCommunicationType,
                $newDocumentSellerCommunicationUri
            );

            $newDocumentDTO->getSellerParty()->addCommunication(
                new InvoiceSuiteCommunicationDTO(
                    $newDocumentSellerCommunicationUri,
                    $newDocumentSellerCommunicationType
                )
            );
        }

        // Document-Level Buyer/Customer Party

        $newDocumentDTO->setBuyerParty(new InvoiceSuitePartyDTO());

        $this->getDocumentBuyerName($newDocumentBuyerName);
        $newDocumentDTO->getBuyerParty()->addName($newDocumentBuyerName);

        $this->getDocumentBuyerDescription($newDocumentBuyerDescription);
        $newDocumentDTO->getBuyerParty()->addDescription($newDocumentBuyerDescription);

        $this->getDocumentBuyerRoleCode($newDocumentBuyerRoleCode);
        $newDocumentDTO->getBuyerParty()->addRoleCode($newDocumentBuyerRoleCode);

        while ($this->nextDocumentBuyerId()) {
            $this->getDocumentBuyerId(
                $newDocumentBuyerId
            );

            $newDocumentDTO->getBuyerParty()->addId(
                new InvoiceSuiteIdDTO(
                    $newDocumentBuyerId
                )
            );
        }

        while ($this->nextDocumentBuyerGlobalId()) {
            $this->getDocumentBuyerGlobalId(
                $newDocumentBuyerGlobalId,
                $newDocumentBuyerGlobalIdType
            );

            $newDocumentDTO->getBuyerParty()->addGlobalId(
                new InvoiceSuiteIdDTO(
                    $newDocumentBuyerGlobalId,
                    $newDocumentBuyerGlobalIdType
                )
            );
        }

        while ($this->nextDocumentBuyerTaxRegistration()) {
            $this->getDocumentBuyerTaxRegistration(
                $newDocumentBuyerTaxRegistationType,
                $newDocumentBuyerTaxRegistationId
            );

            $newDocumentDTO->getBuyerParty()->addTaxRegistration(
                new InvoiceSuiteIdDTO(
                    $newDocumentBuyerTaxRegistationId,
                    $newDocumentBuyerTaxRegistationType
                )
            );
        }

        while ($this->nextDocumentBuyerAddress()) {
            $this->getDocumentBuyerAddress(
                $documentBuyerAddressLine1,
                $documentBuyerAddressLine2,
                $documentBuyerAddressLine3,
                $documentBuyerAddressPostCode,
                $documentBuyerAddressCity,
                $documentBuyerAddressCountry,
                $documentBuyerAddressSubDivision
            );

            $newDocumentDTO->getBuyerParty()->addAddress(new InvoiceSuiteAddressDTO(
                $documentBuyerAddressLine1,
                $documentBuyerAddressLine2,
                $documentBuyerAddressLine3,
                $documentBuyerAddressPostCode,
                $documentBuyerAddressCity,
                $documentBuyerAddressCountry,
                $documentBuyerAddressSubDivision
            ));
        }

        while ($this->nextDocumentBuyerLegalOrganisation()) {
            $this->getDocumentBuyerLegalOrganisation(
                $newDocumentBuyerLegalOrganisationType,
                $newDocumentBuyerLegalOrganisationId,
                $newDocumentBuyerLegalOrganisationName
            );

            $newDocumentDTO->getBuyerParty()->addLegalOrganisation(new InvoiceSuiteOrganisationDTO(
                $newDocumentBuyerLegalOrganisationId,
                $newDocumentBuyerLegalOrganisationType,
                $newDocumentBuyerLegalOrganisationName
            ));
        }

        while ($this->nextDocumentBuyerContact()) {
            $this->getDocumentBuyerContact(
                $newDocumentBuyerContactPersonName,
                $newDocumentBuyerContactDepartmentName,
                $newDocumentBuyerContactPhoneNumber,
                $newDocumentBuyerContactFaxNumber,
                $newDocumentBuyerContactEmailAddress
            );

            $newDocumentDTO->getBuyerParty()->addContact(
                new InvoiceSuiteContactDTO(
                    $newDocumentBuyerContactPersonName,
                    $newDocumentBuyerContactDepartmentName,
                    $newDocumentBuyerContactPhoneNumber,
                    $newDocumentBuyerContactFaxNumber,
                    $newDocumentBuyerContactEmailAddress
                )
            );
        }

        while ($this->nextDocumentBuyerCommunication()) {
            $this->getDocumentBuyerCommunication(
                $newDocumentBuyerCommunicationType,
                $newDocumentBuyerCommunicationUri
            );

            $newDocumentDTO->getBuyerParty()->addCommunication(
                new InvoiceSuiteCommunicationDTO(
                    $newDocumentBuyerCommunicationUri,
                    $newDocumentBuyerCommunicationType
                )
            );
        }

        // Document-Level Buyer Requisitioner Party

        $newDocumentDTO->setBuyerRequisitionerParty(new InvoiceSuitePartyDTO());

        $this->getDocumentBuyerRequisitionerName($newDocumentBuyerRequisitionerName);
        $newDocumentDTO->getBuyerRequisitionerParty()->addName($newDocumentBuyerRequisitionerName);

        $this->getDocumentBuyerRequisitionerDescription($newDocumentBuyerRequisitionerDescription);
        $newDocumentDTO->getBuyerRequisitionerParty()->addDescription($newDocumentBuyerRequisitionerDescription);

        $this->getDocumentBuyerRequisitionerRoleCode($newDocumentBuyerRequisitionerRoleCode);
        $newDocumentDTO->getBuyerRequisitionerParty()->addRoleCode($newDocumentBuyerRequisitionerRoleCode);

        while ($this->nextDocumentBuyerRequisitionerId()) {
            $this->getDocumentBuyerRequisitionerId(
                $newDocumentBuyerRequisitionerId
            );

            $newDocumentDTO->getBuyerRequisitionerParty()->addId(
                new InvoiceSuiteIdDTO(
                    $newDocumentBuyerRequisitionerId
                )
            );
        }

        while ($this->nextDocumentBuyerRequisitionerGlobalId()) {
            $this->getDocumentBuyerRequisitionerGlobalId(
                $newDocumentBuyerRequisitionerGlobalId,
                $newDocumentBuyerRequisitionerGlobalIdType
            );

            $newDocumentDTO->getBuyerRequisitionerParty()->addGlobalId(
                new InvoiceSuiteIdDTO(
                    $newDocumentBuyerRequisitionerGlobalId,
                    $newDocumentBuyerRequisitionerGlobalIdType
                )
            );
        }

        while ($this->nextDocumentBuyerRequisitionerTaxRegistration()) {
            $this->getDocumentBuyerRequisitionerTaxRegistration(
                $newDocumentBuyerRequisitionerTaxRegistationType,
                $newDocumentBuyerRequisitionerTaxRegistationId
            );

            $newDocumentDTO->getBuyerRequisitionerParty()->addTaxRegistration(
                new InvoiceSuiteIdDTO(
                    $newDocumentBuyerRequisitionerTaxRegistationId,
                    $newDocumentBuyerRequisitionerTaxRegistationType
                )
            );
        }

        while ($this->nextDocumentBuyerRequisitionerAddress()) {
            $this->getDocumentBuyerRequisitionerAddress(
                $documentBuyerRequisitionerAddressLine1,
                $documentBuyerRequisitionerAddressLine2,
                $documentBuyerRequisitionerAddressLine3,
                $documentBuyerRequisitionerAddressPostCode,
                $documentBuyerRequisitionerAddressCity,
                $documentBuyerRequisitionerAddressCountry,
                $documentBuyerRequisitionerAddressSubDivision
            );

            $newDocumentDTO->getBuyerRequisitionerParty()->addAddress(new InvoiceSuiteAddressDTO(
                $documentBuyerRequisitionerAddressLine1,
                $documentBuyerRequisitionerAddressLine2,
                $documentBuyerRequisitionerAddressLine3,
                $documentBuyerRequisitionerAddressPostCode,
                $documentBuyerRequisitionerAddressCity,
                $documentBuyerRequisitionerAddressCountry,
                $documentBuyerRequisitionerAddressSubDivision
            ));
        }

        while ($this->nextDocumentBuyerRequisitionerLegalOrganisation()) {
            $this->getDocumentBuyerRequisitionerLegalOrganisation(
                $newDocumentBuyerRequisitionerLegalOrganisationType,
                $newDocumentBuyerRequisitionerLegalOrganisationId,
                $newDocumentBuyerRequisitionerLegalOrganisationName
            );

            $newDocumentDTO->getBuyerRequisitionerParty()->addLegalOrganisation(new InvoiceSuiteOrganisationDTO(
                $newDocumentBuyerRequisitionerLegalOrganisationId,
                $newDocumentBuyerRequisitionerLegalOrganisationType,
                $newDocumentBuyerRequisitionerLegalOrganisationName
            ));
        }

        while ($this->nextDocumentBuyerRequisitionerContact()) {
            $this->getDocumentBuyerRequisitionerContact(
                $newDocumentBuyerRequisitionerContactPersonName,
                $newDocumentBuyerRequisitionerContactDepartmentName,
                $newDocumentBuyerRequisitionerContactPhoneNumber,
                $newDocumentBuyerRequisitionerContactFaxNumber,
                $newDocumentBuyerRequisitionerContactEmailAddress
            );

            $newDocumentDTO->getBuyerRequisitionerParty()->addContact(
                new InvoiceSuiteContactDTO(
                    $newDocumentBuyerRequisitionerContactPersonName,
                    $newDocumentBuyerRequisitionerContactDepartmentName,
                    $newDocumentBuyerRequisitionerContactPhoneNumber,
                    $newDocumentBuyerRequisitionerContactFaxNumber,
                    $newDocumentBuyerRequisitionerContactEmailAddress
                )
            );
        }

        while ($this->nextDocumentBuyerRequisitionerCommunication()) {
            $this->getDocumentBuyerRequisitionerCommunication(
                $newDocumentBuyerRequisitionerCommunicationType,
                $newDocumentBuyerRequisitionerCommunicationUri
            );

            $newDocumentDTO->getBuyerRequisitionerParty()->addCommunication(
                new InvoiceSuiteCommunicationDTO(
                    $newDocumentBuyerRequisitionerCommunicationUri,
                    $newDocumentBuyerRequisitionerCommunicationType
                )
            );
        }

        // Document-Level Seller's tax representative party

        $newDocumentDTO->setSellerTaxRepresentativeParty(new InvoiceSuitePartyDTO());

        $this->getDocumentSellerTaxRepresentativeName($newDocumentSellerTaxRepresentativeName);
        $newDocumentDTO->getSellerTaxRepresentativeParty()->addName($newDocumentSellerTaxRepresentativeName);

        $this->getDocumentSellerTaxRepresentativeDescription($newDocumentSellerTaxRepresentativeDescription);
        $newDocumentDTO->getSellerTaxRepresentativeParty()->addDescription($newDocumentSellerTaxRepresentativeDescription);

        $this->getDocumentSellerTaxRepresentativeRoleCode($newDocumentSellerTaxRepresentativeRoleCode);
        $newDocumentDTO->getSellerTaxRepresentativeParty()->addRoleCode($newDocumentSellerTaxRepresentativeRoleCode);

        while ($this->nextDocumentSellerTaxRepresentativeId()) {
            $this->getDocumentSellerTaxRepresentativeId(
                $newDocumentSellerTaxRepresentativeId
            );

            $newDocumentDTO->getSellerTaxRepresentativeParty()->addId(
                new InvoiceSuiteIdDTO(
                    $newDocumentSellerTaxRepresentativeId
                )
            );
        }

        while ($this->nextDocumentSellerTaxRepresentativeGlobalId()) {
            $this->getDocumentSellerTaxRepresentativeGlobalId(
                $newDocumentSellerTaxRepresentativeGlobalId,
                $newDocumentSellerTaxRepresentativeGlobalIdType
            );

            $newDocumentDTO->getSellerTaxRepresentativeParty()->addGlobalId(
                new InvoiceSuiteIdDTO(
                    $newDocumentSellerTaxRepresentativeGlobalId,
                    $newDocumentSellerTaxRepresentativeGlobalIdType
                )
            );
        }

        while ($this->nextDocumentSellerTaxRepresentativeTaxRegistration()) {
            $this->getDocumentSellerTaxRepresentativeTaxRegistration(
                $newDocumentSellerTaxRepresentativeTaxRegistationType,
                $newDocumentSellerTaxRepresentativeTaxRegistationId
            );

            $newDocumentDTO->getSellerTaxRepresentativeParty()->addTaxRegistration(
                new InvoiceSuiteIdDTO(
                    $newDocumentSellerTaxRepresentativeTaxRegistationId,
                    $newDocumentSellerTaxRepresentativeTaxRegistationType
                )
            );
        }

        while ($this->nextDocumentSellerTaxRepresentativeAddress()) {
            $this->getDocumentSellerTaxRepresentativeAddress(
                $documentSellerTaxRepresentativeAddressLine1,
                $documentSellerTaxRepresentativeAddressLine2,
                $documentSellerTaxRepresentativeAddressLine3,
                $documentSellerTaxRepresentativeAddressPostCode,
                $documentSellerTaxRepresentativeAddressCity,
                $documentSellerTaxRepresentativeAddressCountry,
                $documentSellerTaxRepresentativeAddressSubDivision
            );

            $newDocumentDTO->getSellerTaxRepresentativeParty()->addAddress(new InvoiceSuiteAddressDTO(
                $documentSellerTaxRepresentativeAddressLine1,
                $documentSellerTaxRepresentativeAddressLine2,
                $documentSellerTaxRepresentativeAddressLine3,
                $documentSellerTaxRepresentativeAddressPostCode,
                $documentSellerTaxRepresentativeAddressCity,
                $documentSellerTaxRepresentativeAddressCountry,
                $documentSellerTaxRepresentativeAddressSubDivision
            ));
        }

        while ($this->nextDocumentSellerTaxRepresentativeLegalOrganisation()) {
            $this->getDocumentSellerTaxRepresentativeLegalOrganisation(
                $newDocumentSellerTaxRepresentativeLegalOrganisationType,
                $newDocumentSellerTaxRepresentativeLegalOrganisationId,
                $newDocumentSellerTaxRepresentativeLegalOrganisationName
            );

            $newDocumentDTO->getSellerTaxRepresentativeParty()->addLegalOrganisation(new InvoiceSuiteOrganisationDTO(
                $newDocumentSellerTaxRepresentativeLegalOrganisationId,
                $newDocumentSellerTaxRepresentativeLegalOrganisationType,
                $newDocumentSellerTaxRepresentativeLegalOrganisationName
            ));
        }

        while ($this->nextDocumentSellerTaxRepresentativeContact()) {
            $this->getDocumentSellerTaxRepresentativeContact(
                $newDocumentSellerTaxRepresentativeContactPersonName,
                $newDocumentSellerTaxRepresentativeContactDepartmentName,
                $newDocumentSellerTaxRepresentativeContactPhoneNumber,
                $newDocumentSellerTaxRepresentativeContactFaxNumber,
                $newDocumentSellerTaxRepresentativeContactEmailAddress
            );

            $newDocumentDTO->getSellerTaxRepresentativeParty()->addContact(
                new InvoiceSuiteContactDTO(
                    $newDocumentSellerTaxRepresentativeContactPersonName,
                    $newDocumentSellerTaxRepresentativeContactDepartmentName,
                    $newDocumentSellerTaxRepresentativeContactPhoneNumber,
                    $newDocumentSellerTaxRepresentativeContactFaxNumber,
                    $newDocumentSellerTaxRepresentativeContactEmailAddress
                )
            );
        }

        while ($this->nextDocumentSellerTaxRepresentativeCommunication()) {
            $this->getDocumentSellerTaxRepresentativeCommunication(
                $newDocumentSellerTaxRepresentativeCommunicationType,
                $newDocumentSellerTaxRepresentativeCommunicationUri
            );

            $newDocumentDTO->getSellerTaxRepresentativeParty()->addCommunication(
                new InvoiceSuiteCommunicationDTO(
                    $newDocumentSellerTaxRepresentativeCommunicationUri,
                    $newDocumentSellerTaxRepresentativeCommunicationType
                )
            );
        }

        // Document-Level Buyer's tax representative party

        $newDocumentDTO->setBuyerTaxRepresentativeParty(new InvoiceSuitePartyDTO());

        $this->getDocumentBuyerTaxRepresentativeName($newDocumentBuyerTaxRepresentativeName);
        $newDocumentDTO->getBuyerTaxRepresentativeParty()->addName($newDocumentBuyerTaxRepresentativeName);

        $this->getDocumentBuyerTaxRepresentativeDescription($newDocumentBuyerTaxRepresentativeDescription);
        $newDocumentDTO->getBuyerTaxRepresentativeParty()->addDescription($newDocumentBuyerTaxRepresentativeDescription);

        $this->getDocumentBuyerTaxRepresentativeRoleCode($newDocumentBuyerTaxRepresentativeRoleCode);
        $newDocumentDTO->getBuyerTaxRepresentativeParty()->addRoleCode($newDocumentBuyerTaxRepresentativeRoleCode);

        while ($this->nextDocumentBuyerTaxRepresentativeId()) {
            $this->getDocumentBuyerTaxRepresentativeId(
                $newDocumentBuyerTaxRepresentativeId
            );

            $newDocumentDTO->getBuyerTaxRepresentativeParty()->addId(
                new InvoiceSuiteIdDTO(
                    $newDocumentBuyerTaxRepresentativeId
                )
            );
        }

        while ($this->nextDocumentBuyerTaxRepresentativeGlobalId()) {
            $this->getDocumentBuyerTaxRepresentativeGlobalId(
                $newDocumentBuyerTaxRepresentativeGlobalId,
                $newDocumentBuyerTaxRepresentativeGlobalIdType
            );

            $newDocumentDTO->getBuyerTaxRepresentativeParty()->addGlobalId(
                new InvoiceSuiteIdDTO(
                    $newDocumentBuyerTaxRepresentativeGlobalId,
                    $newDocumentBuyerTaxRepresentativeGlobalIdType
                )
            );
        }

        while ($this->nextDocumentBuyerTaxRepresentativeTaxRegistration()) {
            $this->getDocumentBuyerTaxRepresentativeTaxRegistration(
                $newDocumentBuyerTaxRepresentativeTaxRegistationType,
                $newDocumentBuyerTaxRepresentativeTaxRegistationId
            );

            $newDocumentDTO->getBuyerTaxRepresentativeParty()->addTaxRegistration(
                new InvoiceSuiteIdDTO(
                    $newDocumentBuyerTaxRepresentativeTaxRegistationId,
                    $newDocumentBuyerTaxRepresentativeTaxRegistationType
                )
            );
        }

        while ($this->nextDocumentBuyerTaxRepresentativeAddress()) {
            $this->getDocumentBuyerTaxRepresentativeAddress(
                $documentBuyerTaxRepresentativeAddressLine1,
                $documentBuyerTaxRepresentativeAddressLine2,
                $documentBuyerTaxRepresentativeAddressLine3,
                $documentBuyerTaxRepresentativeAddressPostCode,
                $documentBuyerTaxRepresentativeAddressCity,
                $documentBuyerTaxRepresentativeAddressCountry,
                $documentBuyerTaxRepresentativeAddressSubDivision
            );

            $newDocumentDTO->getBuyerTaxRepresentativeParty()->addAddress(new InvoiceSuiteAddressDTO(
                $documentBuyerTaxRepresentativeAddressLine1,
                $documentBuyerTaxRepresentativeAddressLine2,
                $documentBuyerTaxRepresentativeAddressLine3,
                $documentBuyerTaxRepresentativeAddressPostCode,
                $documentBuyerTaxRepresentativeAddressCity,
                $documentBuyerTaxRepresentativeAddressCountry,
                $documentBuyerTaxRepresentativeAddressSubDivision
            ));
        }

        while ($this->nextDocumentBuyerTaxRepresentativeLegalOrganisation()) {
            $this->getDocumentBuyerTaxRepresentativeLegalOrganisation(
                $newDocumentBuyerTaxRepresentativeLegalOrganisationType,
                $newDocumentBuyerTaxRepresentativeLegalOrganisationId,
                $newDocumentBuyerTaxRepresentativeLegalOrganisationName
            );

            $newDocumentDTO->getBuyerTaxRepresentativeParty()->addLegalOrganisation(new InvoiceSuiteOrganisationDTO(
                $newDocumentBuyerTaxRepresentativeLegalOrganisationId,
                $newDocumentBuyerTaxRepresentativeLegalOrganisationType,
                $newDocumentBuyerTaxRepresentativeLegalOrganisationName
            ));
        }

        while ($this->nextDocumentBuyerTaxRepresentativeContact()) {
            $this->getDocumentBuyerTaxRepresentativeContact(
                $newDocumentBuyerTaxRepresentativeContactPersonName,
                $newDocumentBuyerTaxRepresentativeContactDepartmentName,
                $newDocumentBuyerTaxRepresentativeContactPhoneNumber,
                $newDocumentBuyerTaxRepresentativeContactFaxNumber,
                $newDocumentBuyerTaxRepresentativeContactEmailAddress
            );

            $newDocumentDTO->getBuyerTaxRepresentativeParty()->addContact(
                new InvoiceSuiteContactDTO(
                    $newDocumentBuyerTaxRepresentativeContactPersonName,
                    $newDocumentBuyerTaxRepresentativeContactDepartmentName,
                    $newDocumentBuyerTaxRepresentativeContactPhoneNumber,
                    $newDocumentBuyerTaxRepresentativeContactFaxNumber,
                    $newDocumentBuyerTaxRepresentativeContactEmailAddress
                )
            );
        }

        while ($this->nextDocumentBuyerTaxRepresentativeCommunication()) {
            $this->getDocumentBuyerTaxRepresentativeCommunication(
                $newDocumentBuyerTaxRepresentativeCommunicationType,
                $newDocumentBuyerTaxRepresentativeCommunicationUri
            );

            $newDocumentDTO->getBuyerTaxRepresentativeParty()->addCommunication(
                new InvoiceSuiteCommunicationDTO(
                    $newDocumentBuyerTaxRepresentativeCommunicationUri,
                    $newDocumentBuyerTaxRepresentativeCommunicationType
                )
            );
        }

        // Document-Level Sales Agent party

        $newDocumentDTO->setSalesAgentParty(new InvoiceSuitePartyDTO());

        $this->getDocumentSalesAgentName($newDocumentSalesAgentName);
        $newDocumentDTO->getSalesAgentParty()->addName($newDocumentSalesAgentName);

        $this->getDocumentSalesAgentDescription($newDocumentSalesAgentDescription);
        $newDocumentDTO->getSalesAgentParty()->addDescription($newDocumentSalesAgentDescription);

        $this->getDocumentSalesAgentRoleCode($newDocumentSalesAgentRoleCode);
        $newDocumentDTO->getSalesAgentParty()->addRoleCode($newDocumentSalesAgentRoleCode);

        while ($this->nextDocumentSalesAgentId()) {
            $this->getDocumentSalesAgentId(
                $newDocumentSalesAgentId
            );

            $newDocumentDTO->getSalesAgentParty()->addId(
                new InvoiceSuiteIdDTO(
                    $newDocumentSalesAgentId
                )
            );
        }

        while ($this->nextDocumentSalesAgentGlobalId()) {
            $this->getDocumentSalesAgentGlobalId(
                $newDocumentSalesAgentGlobalId,
                $newDocumentSalesAgentGlobalIdType
            );

            $newDocumentDTO->getSalesAgentParty()->addGlobalId(
                new InvoiceSuiteIdDTO(
                    $newDocumentSalesAgentGlobalId,
                    $newDocumentSalesAgentGlobalIdType
                )
            );
        }

        while ($this->nextDocumentSalesAgentTaxRegistration()) {
            $this->getDocumentSalesAgentTaxRegistration(
                $newDocumentSalesAgentTaxRegistationType,
                $newDocumentSalesAgentTaxRegistationId
            );

            $newDocumentDTO->getSalesAgentParty()->addTaxRegistration(
                new InvoiceSuiteIdDTO(
                    $newDocumentSalesAgentTaxRegistationId,
                    $newDocumentSalesAgentTaxRegistationType
                )
            );
        }

        while ($this->nextDocumentSalesAgentAddress()) {
            $this->getDocumentSalesAgentAddress(
                $documentSalesAgentAddressLine1,
                $documentSalesAgentAddressLine2,
                $documentSalesAgentAddressLine3,
                $documentSalesAgentAddressPostCode,
                $documentSalesAgentAddressCity,
                $documentSalesAgentAddressCountry,
                $documentSalesAgentAddressSubDivision
            );

            $newDocumentDTO->getSalesAgentParty()->addAddress(new InvoiceSuiteAddressDTO(
                $documentSalesAgentAddressLine1,
                $documentSalesAgentAddressLine2,
                $documentSalesAgentAddressLine3,
                $documentSalesAgentAddressPostCode,
                $documentSalesAgentAddressCity,
                $documentSalesAgentAddressCountry,
                $documentSalesAgentAddressSubDivision
            ));
        }

        while ($this->nextDocumentSalesAgentLegalOrganisation()) {
            $this->getDocumentSalesAgentLegalOrganisation(
                $newDocumentSalesAgentLegalOrganisationType,
                $newDocumentSalesAgentLegalOrganisationId,
                $newDocumentSalesAgentLegalOrganisationName
            );

            $newDocumentDTO->getSalesAgentParty()->addLegalOrganisation(new InvoiceSuiteOrganisationDTO(
                $newDocumentSalesAgentLegalOrganisationId,
                $newDocumentSalesAgentLegalOrganisationType,
                $newDocumentSalesAgentLegalOrganisationName
            ));
        }

        while ($this->nextDocumentSalesAgentContact()) {
            $this->getDocumentSalesAgentContact(
                $newDocumentSalesAgentContactPersonName,
                $newDocumentSalesAgentContactDepartmentName,
                $newDocumentSalesAgentContactPhoneNumber,
                $newDocumentSalesAgentContactFaxNumber,
                $newDocumentSalesAgentContactEmailAddress
            );

            $newDocumentDTO->getSalesAgentParty()->addContact(
                new InvoiceSuiteContactDTO(
                    $newDocumentSalesAgentContactPersonName,
                    $newDocumentSalesAgentContactDepartmentName,
                    $newDocumentSalesAgentContactPhoneNumber,
                    $newDocumentSalesAgentContactFaxNumber,
                    $newDocumentSalesAgentContactEmailAddress
                )
            );
        }

        while ($this->nextDocumentSalesAgentCommunication()) {
            $this->getDocumentSalesAgentCommunication(
                $newDocumentSalesAgentCommunicationType,
                $newDocumentSalesAgentCommunicationUri
            );

            $newDocumentDTO->getSalesAgentParty()->addCommunication(
                new InvoiceSuiteCommunicationDTO(
                    $newDocumentSalesAgentCommunicationUri,
                    $newDocumentSalesAgentCommunicationType
                )
            );
        }

        // Document-Level Buyer Agent party

        $newDocumentDTO->setBuyerAgentParty(new InvoiceSuitePartyDTO());

        $this->getDocumentBuyerAgentName($newDocumentBuyerAgentName);
        $newDocumentDTO->getBuyerAgentParty()->addName($newDocumentBuyerAgentName);

        $this->getDocumentBuyerAgentDescription($newDocumentBuyerAgentDescription);
        $newDocumentDTO->getBuyerAgentParty()->addDescription($newDocumentBuyerAgentDescription);

        $this->getDocumentBuyerAgentRoleCode($newDocumentBuyerAgentRoleCode);
        $newDocumentDTO->getBuyerAgentParty()->addRoleCode($newDocumentBuyerAgentRoleCode);

        while ($this->nextDocumentBuyerAgentId()) {
            $this->getDocumentBuyerAgentId(
                $newDocumentBuyerAgentId
            );

            $newDocumentDTO->getBuyerAgentParty()->addId(
                new InvoiceSuiteIdDTO(
                    $newDocumentBuyerAgentId
                )
            );
        }

        while ($this->nextDocumentBuyerAgentGlobalId()) {
            $this->getDocumentBuyerAgentGlobalId(
                $newDocumentBuyerAgentGlobalId,
                $newDocumentBuyerAgentGlobalIdType
            );

            $newDocumentDTO->getBuyerAgentParty()->addGlobalId(
                new InvoiceSuiteIdDTO(
                    $newDocumentBuyerAgentGlobalId,
                    $newDocumentBuyerAgentGlobalIdType
                )
            );
        }

        while ($this->nextDocumentBuyerAgentTaxRegistration()) {
            $this->getDocumentBuyerAgentTaxRegistration(
                $newDocumentBuyerAgentTaxRegistrationType,
                $newDocumentBuyerAgentTaxRegistrationId
            );

            $newDocumentDTO->getBuyerAgentParty()->addTaxRegistration(
                new InvoiceSuiteIdDTO(
                    $newDocumentBuyerAgentTaxRegistrationId,
                    $newDocumentBuyerAgentTaxRegistrationType
                )
            );
        }

        while ($this->nextDocumentBuyerAgentAddress()) {
            $this->getDocumentBuyerAgentAddress(
                $documentBuyerAgentAddressLine1,
                $documentBuyerAgentAddressLine2,
                $documentBuyerAgentAddressLine3,
                $documentBuyerAgentAddressPostCode,
                $documentBuyerAgentAddressCity,
                $documentBuyerAgentAddressCountry,
                $documentBuyerAgentAddressSubDivision
            );

            $newDocumentDTO->getBuyerAgentParty()->addAddress(new InvoiceSuiteAddressDTO(
                $documentBuyerAgentAddressLine1,
                $documentBuyerAgentAddressLine2,
                $documentBuyerAgentAddressLine3,
                $documentBuyerAgentAddressPostCode,
                $documentBuyerAgentAddressCity,
                $documentBuyerAgentAddressCountry,
                $documentBuyerAgentAddressSubDivision
            ));
        }

        while ($this->nextDocumentBuyerAgentLegalOrganisation()) {
            $this->getDocumentBuyerAgentLegalOrganisation(
                $newDocumentBuyerAgentLegalOrganisationType,
                $newDocumentBuyerAgentLegalOrganisationId,
                $newDocumentBuyerAgentLegalOrganisationName
            );

            $newDocumentDTO->getBuyerAgentParty()->addLegalOrganisation(new InvoiceSuiteOrganisationDTO(
                $newDocumentBuyerAgentLegalOrganisationId,
                $newDocumentBuyerAgentLegalOrganisationType,
                $newDocumentBuyerAgentLegalOrganisationName
            ));
        }

        while ($this->nextDocumentBuyerAgentContact()) {
            $this->getDocumentBuyerAgentContact(
                $newDocumentBuyerAgentContactPersonName,
                $newDocumentBuyerAgentContactDepartmentName,
                $newDocumentBuyerAgentContactPhoneNumber,
                $newDocumentBuyerAgentContactFaxNumber,
                $newDocumentBuyerAgentContactEmailAddress
            );

            $newDocumentDTO->getBuyerAgentParty()->addContact(
                new InvoiceSuiteContactDTO(
                    $newDocumentBuyerAgentContactPersonName,
                    $newDocumentBuyerAgentContactDepartmentName,
                    $newDocumentBuyerAgentContactPhoneNumber,
                    $newDocumentBuyerAgentContactFaxNumber,
                    $newDocumentBuyerAgentContactEmailAddress
                )
            );
        }

        while ($this->nextDocumentBuyerAgentCommunication()) {
            $this->getDocumentBuyerAgentCommunication(
                $newDocumentBuyerAgentCommunicationType,
                $newDocumentBuyerAgentCommunicationUri
            );

            $newDocumentDTO->getBuyerAgentParty()->addCommunication(
                new InvoiceSuiteCommunicationDTO(
                    $newDocumentBuyerAgentCommunicationUri,
                    $newDocumentBuyerAgentCommunicationType
                )
            );
        }

        // Document-Level Product End-User Party

        $newDocumentDTO->setProductEndUserParty(new InvoiceSuitePartyDTO());

        $this->getDocumentProductEndUserName($newDocumentProductEndUserName);
        $newDocumentDTO->getProductEndUserParty()->addName($newDocumentProductEndUserName);

        $this->getDocumentProductEndUserDescription($newDocumentProductEndUserDescription);
        $newDocumentDTO->getProductEndUserParty()->addDescription($newDocumentProductEndUserDescription);

        $this->getDocumentProductEndUserRoleCode($newDocumentProductEndUserRoleCode);
        $newDocumentDTO->getProductEndUserParty()->addRoleCode($newDocumentProductEndUserRoleCode);

        while ($this->nextDocumentProductEndUserId()) {
            $this->getDocumentProductEndUserId(
                $newDocumentProductEndUserId
            );

            $newDocumentDTO->getProductEndUserParty()->addId(
                new InvoiceSuiteIdDTO(
                    $newDocumentProductEndUserId
                )
            );
        }

        while ($this->nextDocumentProductEndUserGlobalId()) {
            $this->getDocumentProductEndUserGlobalId(
                $newDocumentProductEndUserGlobalId,
                $newDocumentProductEndUserGlobalIdType
            );

            $newDocumentDTO->getProductEndUserParty()->addGlobalId(
                new InvoiceSuiteIdDTO(
                    $newDocumentProductEndUserGlobalId,
                    $newDocumentProductEndUserGlobalIdType
                )
            );
        }

        while ($this->nextDocumentProductEndUserTaxRegistration()) {
            $this->getDocumentProductEndUserTaxRegistration(
                $newDocumentProductEndUserTaxRegistationType,
                $newDocumentProductEndUserTaxRegistationId
            );

            $newDocumentDTO->getProductEndUserParty()->addTaxRegistration(
                new InvoiceSuiteIdDTO(
                    $newDocumentProductEndUserTaxRegistationId,
                    $newDocumentProductEndUserTaxRegistationType
                )
            );
        }

        while ($this->nextDocumentProductEndUserAddress()) {
            $this->getDocumentProductEndUserAddress(
                $documentProductEndUserAddressLine1,
                $documentProductEndUserAddressLine2,
                $documentProductEndUserAddressLine3,
                $documentProductEndUserAddressPostCode,
                $documentProductEndUserAddressCity,
                $documentProductEndUserAddressCountry,
                $documentProductEndUserAddressSubDivision
            );

            $newDocumentDTO->getProductEndUserParty()->addAddress(new InvoiceSuiteAddressDTO(
                $documentProductEndUserAddressLine1,
                $documentProductEndUserAddressLine2,
                $documentProductEndUserAddressLine3,
                $documentProductEndUserAddressPostCode,
                $documentProductEndUserAddressCity,
                $documentProductEndUserAddressCountry,
                $documentProductEndUserAddressSubDivision
            ));
        }

        while ($this->nextDocumentProductEndUserLegalOrganisation()) {
            $this->getDocumentProductEndUserLegalOrganisation(
                $newDocumentProductEndUserLegalOrganisationType,
                $newDocumentProductEndUserLegalOrganisationId,
                $newDocumentProductEndUserLegalOrganisationName
            );

            $newDocumentDTO->getProductEndUserParty()->addLegalOrganisation(new InvoiceSuiteOrganisationDTO(
                $newDocumentProductEndUserLegalOrganisationId,
                $newDocumentProductEndUserLegalOrganisationType,
                $newDocumentProductEndUserLegalOrganisationName
            ));
        }

        while ($this->nextDocumentProductEndUserContact()) {
            $this->getDocumentProductEndUserContact(
                $newDocumentProductEndUserContactPersonName,
                $newDocumentProductEndUserContactDepartmentName,
                $newDocumentProductEndUserContactPhoneNumber,
                $newDocumentProductEndUserContactFaxNumber,
                $newDocumentProductEndUserContactEmailAddress
            );

            $newDocumentDTO->getProductEndUserParty()->addContact(
                new InvoiceSuiteContactDTO(
                    $newDocumentProductEndUserContactPersonName,
                    $newDocumentProductEndUserContactDepartmentName,
                    $newDocumentProductEndUserContactPhoneNumber,
                    $newDocumentProductEndUserContactFaxNumber,
                    $newDocumentProductEndUserContactEmailAddress
                )
            );
        }

        while ($this->nextDocumentProductEndUserCommunication()) {
            $this->getDocumentProductEndUserCommunication(
                $newDocumentProductEndUserCommunicationType,
                $newDocumentProductEndUserCommunicationUri
            );

            $newDocumentDTO->getProductEndUserParty()->addCommunication(
                new InvoiceSuiteCommunicationDTO(
                    $newDocumentProductEndUserCommunicationUri,
                    $newDocumentProductEndUserCommunicationType
                )
            );
        }

        // Document-Level Ship-To Party

        $newDocumentDTO->setShipToParty(new InvoiceSuitePartyDTO());

        $this->getDocumentShipToName($newDocumentShipToName);
        $newDocumentDTO->getShipToParty()->addName($newDocumentShipToName);

        $this->getDocumentShipToDescription($newDocumentShipToDescription);
        $newDocumentDTO->getShipToParty()->addDescription($newDocumentShipToDescription);

        $this->getDocumentShipToRoleCode($newDocumentShipToRoleCode);
        $newDocumentDTO->getShipToParty()->addRoleCode($newDocumentShipToRoleCode);

        while ($this->nextDocumentShipToId()) {
            $this->getDocumentShipToId(
                $newDocumentShipToId
            );

            $newDocumentDTO->getShipToParty()->addId(
                new InvoiceSuiteIdDTO(
                    $newDocumentShipToId
                )
            );
        }

        while ($this->nextDocumentShipToGlobalId()) {
            $this->getDocumentShipToGlobalId(
                $newDocumentShipToGlobalId,
                $newDocumentShipToGlobalIdType
            );

            $newDocumentDTO->getShipToParty()->addGlobalId(
                new InvoiceSuiteIdDTO(
                    $newDocumentShipToGlobalId,
                    $newDocumentShipToGlobalIdType
                )
            );
        }

        while ($this->nextDocumentShipToTaxRegistration()) {
            $this->getDocumentShipToTaxRegistration(
                $newDocumentShipToTaxRegistationType,
                $newDocumentShipToTaxRegistationId
            );

            $newDocumentDTO->getShipToParty()->addTaxRegistration(
                new InvoiceSuiteIdDTO(
                    $newDocumentShipToTaxRegistationId,
                    $newDocumentShipToTaxRegistationType
                )
            );
        }

        while ($this->nextDocumentShipToAddress()) {
            $this->getDocumentShipToAddress(
                $documentShipToAddressLine1,
                $documentShipToAddressLine2,
                $documentShipToAddressLine3,
                $documentShipToAddressPostCode,
                $documentShipToAddressCity,
                $documentShipToAddressCountry,
                $documentShipToAddressSubDivision
            );

            $newDocumentDTO->getShipToParty()->addAddress(new InvoiceSuiteAddressDTO(
                $documentShipToAddressLine1,
                $documentShipToAddressLine2,
                $documentShipToAddressLine3,
                $documentShipToAddressPostCode,
                $documentShipToAddressCity,
                $documentShipToAddressCountry,
                $documentShipToAddressSubDivision
            ));
        }

        while ($this->nextDocumentShipToLegalOrganisation()) {
            $this->getDocumentShipToLegalOrganisation(
                $newDocumentShipToLegalOrganisationType,
                $newDocumentShipToLegalOrganisationId,
                $newDocumentShipToLegalOrganisationName
            );

            $newDocumentDTO->getShipToParty()->addLegalOrganisation(new InvoiceSuiteOrganisationDTO(
                $newDocumentShipToLegalOrganisationId,
                $newDocumentShipToLegalOrganisationType,
                $newDocumentShipToLegalOrganisationName
            ));
        }

        while ($this->nextDocumentShipToContact()) {
            $this->getDocumentShipToContact(
                $newDocumentShipToContactPersonName,
                $newDocumentShipToContactDepartmentName,
                $newDocumentShipToContactPhoneNumber,
                $newDocumentShipToContactFaxNumber,
                $newDocumentShipToContactEmailAddress
            );

            $newDocumentDTO->getShipToParty()->addContact(
                new InvoiceSuiteContactDTO(
                    $newDocumentShipToContactPersonName,
                    $newDocumentShipToContactDepartmentName,
                    $newDocumentShipToContactPhoneNumber,
                    $newDocumentShipToContactFaxNumber,
                    $newDocumentShipToContactEmailAddress
                )
            );
        }

        while ($this->nextDocumentShipToCommunication()) {
            $this->getDocumentShipToCommunication(
                $newDocumentShipToCommunicationType,
                $newDocumentShipToCommunicationUri
            );

            $newDocumentDTO->getShipToParty()->addCommunication(
                new InvoiceSuiteCommunicationDTO(
                    $newDocumentShipToCommunicationUri,
                    $newDocumentShipToCommunicationType
                )
            );
        }

        // Document-Level Ultimate Ship-To Party

        $newDocumentDTO->setUltimateShipToParty(new InvoiceSuitePartyDTO());

        $this->getDocumentUltimateShipToName($newDocumentUltimateShipToName);
        $newDocumentDTO->getUltimateShipToParty()->addName($newDocumentUltimateShipToName);

        $this->getDocumentUltimateShipToDescription($newDocumentUltimateShipToDescription);
        $newDocumentDTO->getUltimateShipToParty()->addDescription($newDocumentUltimateShipToDescription);

        $this->getDocumentUltimateShipToRoleCode($newDocumentUltimateShipToRoleCode);
        $newDocumentDTO->getUltimateShipToParty()->addRoleCode($newDocumentUltimateShipToRoleCode);

        while ($this->nextDocumentUltimateShipToId()) {
            $this->getDocumentUltimateShipToId(
                $newDocumentUltimateShipToId
            );

            $newDocumentDTO->getUltimateShipToParty()->addId(
                new InvoiceSuiteIdDTO(
                    $newDocumentUltimateShipToId
                )
            );
        }

        while ($this->nextDocumentUltimateShipToGlobalId()) {
            $this->getDocumentUltimateShipToGlobalId(
                $newDocumentUltimateShipToGlobalId,
                $newDocumentUltimateShipToGlobalIdType
            );

            $newDocumentDTO->getUltimateShipToParty()->addGlobalId(
                new InvoiceSuiteIdDTO(
                    $newDocumentUltimateShipToGlobalId,
                    $newDocumentUltimateShipToGlobalIdType
                )
            );
        }

        while ($this->nextDocumentUltimateShipToTaxRegistration()) {
            $this->getDocumentUltimateShipToTaxRegistration(
                $newDocumentUltimateShipToTaxRegistationType,
                $newDocumentUltimateShipToTaxRegistationId
            );

            $newDocumentDTO->getUltimateShipToParty()->addTaxRegistration(
                new InvoiceSuiteIdDTO(
                    $newDocumentUltimateShipToTaxRegistationId,
                    $newDocumentUltimateShipToTaxRegistationType
                )
            );
        }

        while ($this->nextDocumentUltimateShipToAddress()) {
            $this->getDocumentUltimateShipToAddress(
                $documentUltimateShipToAddressLine1,
                $documentUltimateShipToAddressLine2,
                $documentUltimateShipToAddressLine3,
                $documentUltimateShipToAddressPostCode,
                $documentUltimateShipToAddressCity,
                $documentUltimateShipToAddressCountry,
                $documentUltimateShipToAddressSubDivision
            );

            $newDocumentDTO->getUltimateShipToParty()->addAddress(new InvoiceSuiteAddressDTO(
                $documentUltimateShipToAddressLine1,
                $documentUltimateShipToAddressLine2,
                $documentUltimateShipToAddressLine3,
                $documentUltimateShipToAddressPostCode,
                $documentUltimateShipToAddressCity,
                $documentUltimateShipToAddressCountry,
                $documentUltimateShipToAddressSubDivision
            ));
        }

        while ($this->nextDocumentUltimateShipToLegalOrganisation()) {
            $this->getDocumentUltimateShipToLegalOrganisation(
                $newDocumentUltimateShipToLegalOrganisationType,
                $newDocumentUltimateShipToLegalOrganisationId,
                $newDocumentUltimateShipToLegalOrganisationName
            );

            $newDocumentDTO->getUltimateShipToParty()->addLegalOrganisation(new InvoiceSuiteOrganisationDTO(
                $newDocumentUltimateShipToLegalOrganisationId,
                $newDocumentUltimateShipToLegalOrganisationType,
                $newDocumentUltimateShipToLegalOrganisationName
            ));
        }

        while ($this->nextDocumentUltimateShipToContact()) {
            $this->getDocumentUltimateShipToContact(
                $newDocumentUltimateShipToContactPersonName,
                $newDocumentUltimateShipToContactDepartmentName,
                $newDocumentUltimateShipToContactPhoneNumber,
                $newDocumentUltimateShipToContactFaxNumber,
                $newDocumentUltimateShipToContactEmailAddress
            );

            $newDocumentDTO->getUltimateShipToParty()->addContact(
                new InvoiceSuiteContactDTO(
                    $newDocumentUltimateShipToContactPersonName,
                    $newDocumentUltimateShipToContactDepartmentName,
                    $newDocumentUltimateShipToContactPhoneNumber,
                    $newDocumentUltimateShipToContactFaxNumber,
                    $newDocumentUltimateShipToContactEmailAddress
                )
            );
        }

        while ($this->nextDocumentUltimateShipToCommunication()) {
            $this->getDocumentUltimateShipToCommunication(
                $newDocumentUltimateShipToCommunicationType,
                $newDocumentUltimateShipToCommunicationUri
            );

            $newDocumentDTO->getUltimateShipToParty()->addCommunication(
                new InvoiceSuiteCommunicationDTO(
                    $newDocumentUltimateShipToCommunicationUri,
                    $newDocumentUltimateShipToCommunicationType
                )
            );
        }

        // Document-Level Ship-From Party

        $newDocumentDTO->setShipFromParty(new InvoiceSuitePartyDTO());

        $this->getDocumentShipFromName($newDocumentShipFromName);
        $newDocumentDTO->getShipFromParty()->addName($newDocumentShipFromName);

        $this->getDocumentShipFromDescription($newDocumentShipFromDescription);
        $newDocumentDTO->getShipFromParty()->addDescription($newDocumentShipFromDescription);

        $this->getDocumentShipFromRoleCode($newDocumentShipFromRoleCode);
        $newDocumentDTO->getShipFromParty()->addRoleCode($newDocumentShipFromRoleCode);

        while ($this->nextDocumentShipFromId()) {
            $this->getDocumentShipFromId(
                $newDocumentShipFromId
            );

            $newDocumentDTO->getShipFromParty()->addId(
                new InvoiceSuiteIdDTO(
                    $newDocumentShipFromId
                )
            );
        }

        while ($this->nextDocumentShipFromGlobalId()) {
            $this->getDocumentShipFromGlobalId(
                $newDocumentShipFromGlobalId,
                $newDocumentShipFromGlobalIdType
            );

            $newDocumentDTO->getShipFromParty()->addGlobalId(
                new InvoiceSuiteIdDTO(
                    $newDocumentShipFromGlobalId,
                    $newDocumentShipFromGlobalIdType
                )
            );
        }

        while ($this->nextDocumentShipFromTaxRegistration()) {
            $this->getDocumentShipFromTaxRegistration(
                $newDocumentShipFromTaxRegistationType,
                $newDocumentShipFromTaxRegistationId
            );

            $newDocumentDTO->getShipFromParty()->addTaxRegistration(
                new InvoiceSuiteIdDTO(
                    $newDocumentShipFromTaxRegistationId,
                    $newDocumentShipFromTaxRegistationType
                )
            );
        }

        while ($this->nextDocumentShipFromAddress()) {
            $this->getDocumentShipFromAddress(
                $documentShipFromAddressLine1,
                $documentShipFromAddressLine2,
                $documentShipFromAddressLine3,
                $documentShipFromAddressPostCode,
                $documentShipFromAddressCity,
                $documentShipFromAddressCountry,
                $documentShipFromAddressSubDivision
            );

            $newDocumentDTO->getShipFromParty()->addAddress(new InvoiceSuiteAddressDTO(
                $documentShipFromAddressLine1,
                $documentShipFromAddressLine2,
                $documentShipFromAddressLine3,
                $documentShipFromAddressPostCode,
                $documentShipFromAddressCity,
                $documentShipFromAddressCountry,
                $documentShipFromAddressSubDivision
            ));
        }

        while ($this->nextDocumentShipFromLegalOrganisation()) {
            $this->getDocumentShipFromLegalOrganisation(
                $newDocumentShipFromLegalOrganisationType,
                $newDocumentShipFromLegalOrganisationId,
                $newDocumentShipFromLegalOrganisationName
            );

            $newDocumentDTO->getShipFromParty()->addLegalOrganisation(new InvoiceSuiteOrganisationDTO(
                $newDocumentShipFromLegalOrganisationId,
                $newDocumentShipFromLegalOrganisationType,
                $newDocumentShipFromLegalOrganisationName
            ));
        }

        while ($this->nextDocumentShipFromContact()) {
            $this->getDocumentShipFromContact(
                $newDocumentShipFromContactPersonName,
                $newDocumentShipFromContactDepartmentName,
                $newDocumentShipFromContactPhoneNumber,
                $newDocumentShipFromContactFaxNumber,
                $newDocumentShipFromContactEmailAddress
            );

            $newDocumentDTO->getShipFromParty()->addContact(
                new InvoiceSuiteContactDTO(
                    $newDocumentShipFromContactPersonName,
                    $newDocumentShipFromContactDepartmentName,
                    $newDocumentShipFromContactPhoneNumber,
                    $newDocumentShipFromContactFaxNumber,
                    $newDocumentShipFromContactEmailAddress
                )
            );
        }

        while ($this->nextDocumentShipFromCommunication()) {
            $this->getDocumentShipFromCommunication(
                $newDocumentShipFromCommunicationType,
                $newDocumentShipFromCommunicationUri
            );

            $newDocumentDTO->getShipFromParty()->addCommunication(
                new InvoiceSuiteCommunicationDTO(
                    $newDocumentShipFromCommunicationUri,
                    $newDocumentShipFromCommunicationType
                )
            );
        }

        // Document-Level Invoicer Party

        $newDocumentDTO->setInvoicerParty(new InvoiceSuitePartyDTO());

        $this->getDocumentInvoicerName($newDocumentInvoicerName);
        $newDocumentDTO->getInvoicerParty()->addName($newDocumentInvoicerName);

        $this->getDocumentInvoicerDescription($newDocumentInvoicerDescription);
        $newDocumentDTO->getInvoicerParty()->addDescription($newDocumentInvoicerDescription);

        $this->getDocumentInvoicerRoleCode($newDocumentInvoicerRoleCode);
        $newDocumentDTO->getInvoicerParty()->addRoleCode($newDocumentInvoicerRoleCode);

        while ($this->nextDocumentInvoicerId()) {
            $this->getDocumentInvoicerId(
                $newDocumentInvoicerId
            );

            $newDocumentDTO->getInvoicerParty()->addId(
                new InvoiceSuiteIdDTO(
                    $newDocumentInvoicerId
                )
            );
        }

        while ($this->nextDocumentInvoicerGlobalId()) {
            $this->getDocumentInvoicerGlobalId(
                $newDocumentInvoicerGlobalId,
                $newDocumentInvoicerGlobalIdType
            );

            $newDocumentDTO->getInvoicerParty()->addGlobalId(
                new InvoiceSuiteIdDTO(
                    $newDocumentInvoicerGlobalId,
                    $newDocumentInvoicerGlobalIdType
                )
            );
        }

        while ($this->nextDocumentInvoicerTaxRegistration()) {
            $this->getDocumentInvoicerTaxRegistration(
                $newDocumentInvoicerTaxRegistationType,
                $newDocumentInvoicerTaxRegistationId
            );

            $newDocumentDTO->getInvoicerParty()->addTaxRegistration(
                new InvoiceSuiteIdDTO(
                    $newDocumentInvoicerTaxRegistationId,
                    $newDocumentInvoicerTaxRegistationType
                )
            );
        }

        while ($this->nextDocumentInvoicerAddress()) {
            $this->getDocumentInvoicerAddress(
                $documentInvoicerAddressLine1,
                $documentInvoicerAddressLine2,
                $documentInvoicerAddressLine3,
                $documentInvoicerAddressPostCode,
                $documentInvoicerAddressCity,
                $documentInvoicerAddressCountry,
                $documentInvoicerAddressSubDivision
            );

            $newDocumentDTO->getInvoicerParty()->addAddress(new InvoiceSuiteAddressDTO(
                $documentInvoicerAddressLine1,
                $documentInvoicerAddressLine2,
                $documentInvoicerAddressLine3,
                $documentInvoicerAddressPostCode,
                $documentInvoicerAddressCity,
                $documentInvoicerAddressCountry,
                $documentInvoicerAddressSubDivision
            ));
        }

        while ($this->nextDocumentInvoicerLegalOrganisation()) {
            $this->getDocumentInvoicerLegalOrganisation(
                $newDocumentInvoicerLegalOrganisationType,
                $newDocumentInvoicerLegalOrganisationId,
                $newDocumentInvoicerLegalOrganisationName
            );

            $newDocumentDTO->getInvoicerParty()->addLegalOrganisation(new InvoiceSuiteOrganisationDTO(
                $newDocumentInvoicerLegalOrganisationId,
                $newDocumentInvoicerLegalOrganisationType,
                $newDocumentInvoicerLegalOrganisationName
            ));
        }

        while ($this->nextDocumentInvoicerContact()) {
            $this->getDocumentInvoicerContact(
                $newDocumentInvoicerContactPersonName,
                $newDocumentInvoicerContactDepartmentName,
                $newDocumentInvoicerContactPhoneNumber,
                $newDocumentInvoicerContactFaxNumber,
                $newDocumentInvoicerContactEmailAddress
            );

            $newDocumentDTO->getInvoicerParty()->addContact(
                new InvoiceSuiteContactDTO(
                    $newDocumentInvoicerContactPersonName,
                    $newDocumentInvoicerContactDepartmentName,
                    $newDocumentInvoicerContactPhoneNumber,
                    $newDocumentInvoicerContactFaxNumber,
                    $newDocumentInvoicerContactEmailAddress
                )
            );
        }

        while ($this->nextDocumentInvoicerCommunication()) {
            $this->getDocumentInvoicerCommunication(
                $newDocumentInvoicerCommunicationType,
                $newDocumentInvoicerCommunicationUri
            );

            $newDocumentDTO->getInvoicerParty()->addCommunication(
                new InvoiceSuiteCommunicationDTO(
                    $newDocumentInvoicerCommunicationUri,
                    $newDocumentInvoicerCommunicationType
                )
            );
        }

        // Document-Level Invoicee Party

        $newDocumentDTO->setInvoiceeParty(new InvoiceSuitePartyDTO());

        $this->getDocumentInvoiceeName($newDocumentInvoiceeName);
        $newDocumentDTO->getInvoiceeParty()->addName($newDocumentInvoiceeName);

        $this->getDocumentInvoiceeDescription($newDocumentInvoiceeDescription);
        $newDocumentDTO->getInvoiceeParty()->addDescription($newDocumentInvoiceeDescription);

        $this->getDocumentInvoiceeRoleCode($newDocumentInvoiceeRoleCode);
        $newDocumentDTO->getInvoiceeParty()->addRoleCode($newDocumentInvoiceeRoleCode);

        while ($this->nextDocumentInvoiceeId()) {
            $this->getDocumentInvoiceeId(
                $newDocumentInvoiceeId
            );

            $newDocumentDTO->getInvoiceeParty()->addId(
                new InvoiceSuiteIdDTO(
                    $newDocumentInvoiceeId
                )
            );
        }

        while ($this->nextDocumentInvoiceeGlobalId()) {
            $this->getDocumentInvoiceeGlobalId(
                $newDocumentInvoiceeGlobalId,
                $newDocumentInvoiceeGlobalIdType
            );

            $newDocumentDTO->getInvoiceeParty()->addGlobalId(
                new InvoiceSuiteIdDTO(
                    $newDocumentInvoiceeGlobalId,
                    $newDocumentInvoiceeGlobalIdType
                )
            );
        }

        while ($this->nextDocumentInvoiceeTaxRegistration()) {
            $this->getDocumentInvoiceeTaxRegistration(
                $newDocumentInvoiceeTaxRegistationType,
                $newDocumentInvoiceeTaxRegistationId
            );

            $newDocumentDTO->getInvoiceeParty()->addTaxRegistration(
                new InvoiceSuiteIdDTO(
                    $newDocumentInvoiceeTaxRegistationId,
                    $newDocumentInvoiceeTaxRegistationType
                )
            );
        }

        while ($this->nextDocumentInvoiceeAddress()) {
            $this->getDocumentInvoiceeAddress(
                $documentInvoiceeAddressLine1,
                $documentInvoiceeAddressLine2,
                $documentInvoiceeAddressLine3,
                $documentInvoiceeAddressPostCode,
                $documentInvoiceeAddressCity,
                $documentInvoiceeAddressCountry,
                $documentInvoiceeAddressSubDivision
            );

            $newDocumentDTO->getInvoiceeParty()->addAddress(new InvoiceSuiteAddressDTO(
                $documentInvoiceeAddressLine1,
                $documentInvoiceeAddressLine2,
                $documentInvoiceeAddressLine3,
                $documentInvoiceeAddressPostCode,
                $documentInvoiceeAddressCity,
                $documentInvoiceeAddressCountry,
                $documentInvoiceeAddressSubDivision
            ));
        }

        while ($this->nextDocumentInvoiceeLegalOrganisation()) {
            $this->getDocumentInvoiceeLegalOrganisation(
                $newDocumentInvoiceeLegalOrganisationType,
                $newDocumentInvoiceeLegalOrganisationId,
                $newDocumentInvoiceeLegalOrganisationName
            );

            $newDocumentDTO->getInvoiceeParty()->addLegalOrganisation(new InvoiceSuiteOrganisationDTO(
                $newDocumentInvoiceeLegalOrganisationId,
                $newDocumentInvoiceeLegalOrganisationType,
                $newDocumentInvoiceeLegalOrganisationName
            ));
        }

        while ($this->nextDocumentInvoiceeContact()) {
            $this->getDocumentInvoiceeContact(
                $newDocumentInvoiceeContactPersonName,
                $newDocumentInvoiceeContactDepartmentName,
                $newDocumentInvoiceeContactPhoneNumber,
                $newDocumentInvoiceeContactFaxNumber,
                $newDocumentInvoiceeContactEmailAddress
            );

            $newDocumentDTO->getInvoiceeParty()->addContact(
                new InvoiceSuiteContactDTO(
                    $newDocumentInvoiceeContactPersonName,
                    $newDocumentInvoiceeContactDepartmentName,
                    $newDocumentInvoiceeContactPhoneNumber,
                    $newDocumentInvoiceeContactFaxNumber,
                    $newDocumentInvoiceeContactEmailAddress
                )
            );
        }

        while ($this->nextDocumentInvoiceeCommunication()) {
            $this->getDocumentInvoiceeCommunication(
                $newDocumentInvoiceeCommunicationType,
                $newDocumentInvoiceeCommunicationUri
            );

            $newDocumentDTO->getInvoiceeParty()->addCommunication(
                new InvoiceSuiteCommunicationDTO(
                    $newDocumentInvoiceeCommunicationUri,
                    $newDocumentInvoiceeCommunicationType
                )
            );
        }

        // Document-Level Payee Party

        $newDocumentDTO->setPayeeParty(new InvoiceSuitePartyDTO());

        $this->getDocumentPayeeName($newDocumentPayeeName);
        $newDocumentDTO->getPayeeParty()->addName($newDocumentPayeeName);

        $this->getDocumentPayeeDescription($newDocumentPayeeDescription);
        $newDocumentDTO->getPayeeParty()->addDescription($newDocumentPayeeDescription);

        $this->getDocumentPayeeRoleCode($newDocumentPayeeRoleCode);
        $newDocumentDTO->getPayeeParty()->addRoleCode($newDocumentPayeeRoleCode);

        while ($this->nextDocumentPayeeId()) {
            $this->getDocumentPayeeId(
                $newDocumentPayeeId
            );

            $newDocumentDTO->getPayeeParty()->addId(
                new InvoiceSuiteIdDTO(
                    $newDocumentPayeeId
                )
            );
        }

        while ($this->nextDocumentPayeeGlobalId()) {
            $this->getDocumentPayeeGlobalId(
                $newDocumentPayeeGlobalId,
                $newDocumentPayeeGlobalIdType
            );

            $newDocumentDTO->getPayeeParty()->addGlobalId(
                new InvoiceSuiteIdDTO(
                    $newDocumentPayeeGlobalId,
                    $newDocumentPayeeGlobalIdType
                )
            );
        }

        while ($this->nextDocumentPayeeTaxRegistration()) {
            $this->getDocumentPayeeTaxRegistration(
                $newDocumentPayeeTaxRegistationType,
                $newDocumentPayeeTaxRegistationId
            );

            $newDocumentDTO->getPayeeParty()->addTaxRegistration(
                new InvoiceSuiteIdDTO(
                    $newDocumentPayeeTaxRegistationId,
                    $newDocumentPayeeTaxRegistationType
                )
            );
        }

        while ($this->nextDocumentPayeeAddress()) {
            $this->getDocumentPayeeAddress(
                $documentPayeeAddressLine1,
                $documentPayeeAddressLine2,
                $documentPayeeAddressLine3,
                $documentPayeeAddressPostCode,
                $documentPayeeAddressCity,
                $documentPayeeAddressCountry,
                $documentPayeeAddressSubDivision
            );

            $newDocumentDTO->getPayeeParty()->addAddress(new InvoiceSuiteAddressDTO(
                $documentPayeeAddressLine1,
                $documentPayeeAddressLine2,
                $documentPayeeAddressLine3,
                $documentPayeeAddressPostCode,
                $documentPayeeAddressCity,
                $documentPayeeAddressCountry,
                $documentPayeeAddressSubDivision
            ));
        }

        while ($this->nextDocumentPayeeLegalOrganisation()) {
            $this->getDocumentPayeeLegalOrganisation(
                $newDocumentPayeeLegalOrganisationType,
                $newDocumentPayeeLegalOrganisationId,
                $newDocumentPayeeLegalOrganisationName
            );

            $newDocumentDTO->getPayeeParty()->addLegalOrganisation(new InvoiceSuiteOrganisationDTO(
                $newDocumentPayeeLegalOrganisationId,
                $newDocumentPayeeLegalOrganisationType,
                $newDocumentPayeeLegalOrganisationName
            ));
        }

        while ($this->nextDocumentPayeeContact()) {
            $this->getDocumentPayeeContact(
                $newDocumentPayeeContactPersonName,
                $newDocumentPayeeContactDepartmentName,
                $newDocumentPayeeContactPhoneNumber,
                $newDocumentPayeeContactFaxNumber,
                $newDocumentPayeeContactEmailAddress
            );

            $newDocumentDTO->getPayeeParty()->addContact(
                new InvoiceSuiteContactDTO(
                    $newDocumentPayeeContactPersonName,
                    $newDocumentPayeeContactDepartmentName,
                    $newDocumentPayeeContactPhoneNumber,
                    $newDocumentPayeeContactFaxNumber,
                    $newDocumentPayeeContactEmailAddress
                )
            );
        }

        while ($this->nextDocumentPayeeCommunication()) {
            $this->getDocumentPayeeCommunication(
                $newDocumentPayeeCommunicationType,
                $newDocumentPayeeCommunicationUri
            );

            $newDocumentDTO->getPayeeParty()->addCommunication(
                new InvoiceSuiteCommunicationDTO(
                    $newDocumentPayeeCommunicationUri,
                    $newDocumentPayeeCommunicationType
                )
            );
        }

        // Document-Level Payer Party

        $newDocumentDTO->setPayerParty(new InvoiceSuitePartyDTO());

        $this->getDocumentPayerName($newDocumentPayerName);
        $newDocumentDTO->getPayerParty()->addName($newDocumentPayerName);

        $this->getDocumentPayerDescription($newDocumentPayerDescription);
        $newDocumentDTO->getPayerParty()->addDescription($newDocumentPayerDescription);

        $this->getDocumentPayerRoleCode($newDocumentPayerRoleCode);
        $newDocumentDTO->getPayerParty()->addRoleCode($newDocumentPayerRoleCode);

        while ($this->nextDocumentPayerId()) {
            $this->getDocumentPayerId(
                $newDocumentPayerId
            );

            $newDocumentDTO->getPayerParty()->addId(
                new InvoiceSuiteIdDTO(
                    $newDocumentPayerId
                )
            );
        }

        while ($this->nextDocumentPayerGlobalId()) {
            $this->getDocumentPayerGlobalId(
                $newDocumentPayerGlobalId,
                $newDocumentPayerGlobalIdType
            );

            $newDocumentDTO->getPayerParty()->addGlobalId(
                new InvoiceSuiteIdDTO(
                    $newDocumentPayerGlobalId,
                    $newDocumentPayerGlobalIdType
                )
            );
        }

        while ($this->nextDocumentPayerTaxRegistration()) {
            $this->getDocumentPayerTaxRegistration(
                $newDocumentPayerTaxRegistationType,
                $newDocumentPayerTaxRegistationId
            );

            $newDocumentDTO->getPayerParty()->addTaxRegistration(
                new InvoiceSuiteIdDTO(
                    $newDocumentPayerTaxRegistationId,
                    $newDocumentPayerTaxRegistationType
                )
            );
        }

        while ($this->nextDocumentPayerAddress()) {
            $this->getDocumentPayerAddress(
                $documentPayerAddressLine1,
                $documentPayerAddressLine2,
                $documentPayerAddressLine3,
                $documentPayerAddressPostCode,
                $documentPayerAddressCity,
                $documentPayerAddressCountry,
                $documentPayerAddressSubDivision
            );

            $newDocumentDTO->getPayerParty()->addAddress(new InvoiceSuiteAddressDTO(
                $documentPayerAddressLine1,
                $documentPayerAddressLine2,
                $documentPayerAddressLine3,
                $documentPayerAddressPostCode,
                $documentPayerAddressCity,
                $documentPayerAddressCountry,
                $documentPayerAddressSubDivision
            ));
        }

        while ($this->nextDocumentPayerLegalOrganisation()) {
            $this->getDocumentPayerLegalOrganisation(
                $newDocumentPayerLegalOrganisationType,
                $newDocumentPayerLegalOrganisationId,
                $newDocumentPayerLegalOrganisationName
            );

            $newDocumentDTO->getPayerParty()->addLegalOrganisation(new InvoiceSuiteOrganisationDTO(
                $newDocumentPayerLegalOrganisationId,
                $newDocumentPayerLegalOrganisationType,
                $newDocumentPayerLegalOrganisationName
            ));
        }

        while ($this->nextDocumentPayerContact()) {
            $this->getDocumentPayerContact(
                $newDocumentPayerContactPersonName,
                $newDocumentPayerContactDepartmentName,
                $newDocumentPayerContactPhoneNumber,
                $newDocumentPayerContactFaxNumber,
                $newDocumentPayerContactEmailAddress
            );

            $newDocumentDTO->getPayerParty()->addContact(
                new InvoiceSuiteContactDTO(
                    $newDocumentPayerContactPersonName,
                    $newDocumentPayerContactDepartmentName,
                    $newDocumentPayerContactPhoneNumber,
                    $newDocumentPayerContactFaxNumber,
                    $newDocumentPayerContactEmailAddress
                )
            );
        }

        while ($this->nextDocumentPayerCommunication()) {
            $this->getDocumentPayerCommunication(
                $newDocumentPayerCommunicationType,
                $newDocumentPayerCommunicationUri
            );

            $newDocumentDTO->getPayerParty()->addCommunication(
                new InvoiceSuiteCommunicationDTO(
                    $newDocumentPayerCommunicationUri,
                    $newDocumentPayerCommunicationType
                )
            );
        }

        // Document-Level Payment Means

        while ($this->nextDocumentPaymentMean()) {
            $this->getDocumentPaymentMean(
                $newDocumentPaymentMeanTypeCode,
                $newDocumentPaymentMeanName,
                $newDocumentPaymentMeanFinancialCardId,
                $newDocumentPaymentMeanFinancialCardHolder,
                $newDocumentPaymentMeanBuyerIban,
                $newDocumentPaymentMeanPayeeIban,
                $newDocumentPaymentMeanPayeeAccountName,
                $newDocumentPaymentMeanPayeeProprietaryId,
                $newDocumentPaymentMeanPayeeBic,
                $newDocumentPaymentMeanPaymentReference,
                $newDocumentPaymentMeanMandate,
                $newDocumentPaymentMeanBuyerAccountName
            );

            $newDocumentDTO->addPaymentMean(
                new InvoiceSuitePaymentMeanDTO(
                    $newDocumentPaymentMeanTypeCode,
                    $newDocumentPaymentMeanName,
                    $newDocumentPaymentMeanFinancialCardId,
                    $newDocumentPaymentMeanFinancialCardHolder,
                    $newDocumentPaymentMeanBuyerIban,
                    $newDocumentPaymentMeanPayeeIban,
                    $newDocumentPaymentMeanPayeeAccountName,
                    $newDocumentPaymentMeanPayeeProprietaryId,
                    $newDocumentPaymentMeanPayeeBic,
                    $newDocumentPaymentMeanPaymentReference,
                    $newDocumentPaymentMeanMandate,
                    buyerAccountName: $newDocumentPaymentMeanBuyerAccountName
                )
            );
        }

        // Document-Level Creditor reference

        while ($this->nextDocumentPaymentCreditorReferenceID()) {
            $this->getDocumentPaymentCreditorReferenceID($newDocumentCreditorReferenceId);
            $newDocumentDTO->addCreditorReference(new InvoiceSuiteIdDTO($newDocumentCreditorReferenceId));
        }

        // Document-Level Payment Reference

        while ($this->nextDocumentPaymentReference()) {
            $this->getDocumentPaymentReference($newDocumentPaymentReference);
            $newDocumentDTO->addPaymentReference(new InvoiceSuiteIdDTO($newDocumentPaymentReference));
        }

        // Document-Level Payment Terms

        while ($this->nextDocumentPaymentTerm()) {
            $this->getDocumentPaymentTerm(
                $newDocumentPaymentTermDescription,
                $newDocumentPaymentTermDueDate,
                $newDocumentPaymentTermMandate
            );

            $documentPaymentTermDTO = new InvoiceSuitePaymentTermDTO(
                $newDocumentPaymentTermDescription,
                $newDocumentPaymentTermDueDate,
                mandate: $newDocumentPaymentTermMandate
            );

            while ($this->nextDocumentPaymentDiscountTermsInLastPaymentTerm()) {
                $this->getDocumentPaymentDiscountTermsInLastPaymentTerm(
                    $newDocumentPaymentTermDiscountBaseAmount,
                    $newDocumentPaymentTermDiscountAmount,
                    $newDocumentPaymentTermDiscountPercent,
                    $newDocumentPaymentTermDiscountBaseDate,
                    $newDocumentPaymentTermDiscountBasePeriod,
                    $newDocumentPaymentTermDiscountBasePeriodUnit
                );

                $documentPaymentTermDTO->addDiscountTerm(
                    new InvoiceSuitePaymentTermDiscountDTO(
                        $newDocumentPaymentTermDiscountBaseAmount,
                        $newDocumentPaymentTermDiscountAmount,
                        $newDocumentPaymentTermDiscountPercent,
                        $newDocumentPaymentTermDiscountBaseDate,
                        new InvoiceSuitePeriodDTO(
                            $newDocumentPaymentTermDiscountBasePeriod,
                            $newDocumentPaymentTermDiscountBasePeriodUnit
                        )
                    )
                );
            }

            while ($this->nextDocumentPaymentPenaltyTermsInLastPaymentTerm()) {
                $this->getDocumentPaymentPenaltyTermsInLastPaymentTerm(
                    $newDocumentPaymentTermPenaltyBaseAmount,
                    $newDocumentPaymentTermPenaltyAmount,
                    $newDocumentPaymentTermPenaltyPercent,
                    $newDocumentPaymentTermPenaltyBaseDate,
                    $newDocumentPaymentTermPenaltyBasePeriod,
                    $newDocumentPaymentTermPenaltyBasePeriodUnit
                );

                $documentPaymentTermDTO->addPenaltyTerm(
                    new InvoiceSuitePaymentTermPenaltyDTO(
                        $newDocumentPaymentTermPenaltyBaseAmount,
                        $newDocumentPaymentTermPenaltyAmount,
                        $newDocumentPaymentTermPenaltyPercent,
                        $newDocumentPaymentTermPenaltyBaseDate,
                        new InvoiceSuitePeriodDTO(
                            $newDocumentPaymentTermPenaltyBasePeriod,
                            $newDocumentPaymentTermPenaltyBasePeriodUnit
                        )
                    )
                );
            }

            $newDocumentDTO->addPaymentTerm($documentPaymentTermDTO);
        }

        // Document-Level Taxes

        while ($this->nextDocumentTax()) {
            $this->getDocumentTax(
                $newDocumentTaxCategory,
                $newDocumentTaxType,
                $newDocumentTaxBasisAmount,
                $newDocumentTaxAmount,
                $newDocumentTaxPercent,
                $newDocumentTaxExemptionReason,
                $newDocumentTaxExemptionReasonCode,
                $newDocumentTaxDueDate,
                $newDocumentTaxDueCode
            );

            $newDocumentDTO->addTax(
                new InvoiceSuiteTaxDTO(
                    $newDocumentTaxCategory,
                    $newDocumentTaxType,
                    $newDocumentTaxBasisAmount,
                    $newDocumentTaxAmount,
                    $newDocumentTaxPercent,
                    $newDocumentTaxExemptionReason,
                    $newDocumentTaxExemptionReasonCode,
                    $newDocumentTaxDueDate,
                    $newDocumentTaxDueCode
                )
            );
        }

        // Document-Level Allowances/Charges

        while ($this->nextDocumentAllowanceCharge()) {
            $this->getDocumentAllowanceCharge(
                $newDocumentAllowanceChargeChargeIndicator,
                $newDocumentAllowanceChargeAmount,
                $newDocumentAllowanceChargeBaseAmount,
                $newDocumentAllowanceChargeTaxCategory,
                $newDocumentAllowanceChargeTaxType,
                $newDocumentAllowanceChargeTaxPercent,
                $newDocumentAllowanceChargeReason,
                $newDocumentAllowanceChargeReasonCode,
                $newDocumentAllowanceChargePercent
            );

            $newDocumentDTO->addAllowanceCharge(
                new InvoiceSuiteAllowanceChargeDTO(
                    $newDocumentAllowanceChargeChargeIndicator,
                    $newDocumentAllowanceChargeAmount,
                    $newDocumentAllowanceChargeBaseAmount,
                    $newDocumentAllowanceChargePercent,
                    $newDocumentAllowanceChargeTaxCategory,
                    $newDocumentAllowanceChargeTaxType,
                    $newDocumentAllowanceChargeTaxPercent,
                    $newDocumentAllowanceChargeReason,
                    $newDocumentAllowanceChargeReasonCode
                )
            );
        }

        // Document-Level Logistic Service Charges

        while ($this->nextDocumentLogisticServiceCharge()) {
            $this->getDocumentLogisticServiceCharge(
                $newDocumentLogServiceChargeAmount,
                $newDocumentLogServiceChargeDescription,
                $newDocumentLogServiceChargeTaxCategory,
                $newDocumentLogServiceChargeTaxType,
                $newDocumentLogServiceChargeTaxPercent
            );

            $newDocumentDTO->addServiceCharge(
                new InvoiceSuiteServiceChargeDTO(
                    $newDocumentLogServiceChargeAmount,
                    $newDocumentLogServiceChargeDescription,
                    $newDocumentLogServiceChargeTaxCategory,
                    $newDocumentLogServiceChargeTaxType,
                    $newDocumentLogServiceChargeTaxPercent
                )
            );
        }

        // Document-Level Summation

        $this->getDocumentSummation(
            $newDocumentNetAmount,
            $newDocumentChargeTotalAmount,
            $newDocumentDiscountTotalAmount,
            $newDocumentTaxBasisAmount,
            $newDocumentTaxTotalAmount,
            $newDocumentTaxTotalAmount2,
            $newDocumentGrossAmount,
            $newDocumentDueAmount,
            $newDocumentPrepaidAmount,
            $newDocumentRoungingAmount
        );

        $newDocumentDTO->addSummation(
            new InvoiceSuiteSummationDTO(
                $newDocumentNetAmount,
                $newDocumentChargeTotalAmount,
                $newDocumentDiscountTotalAmount,
                $newDocumentTaxBasisAmount,
                $newDocumentTaxTotalAmount,
                $newDocumentTaxTotalAmount2,
                $newDocumentGrossAmount,
                $newDocumentDueAmount,
                $newDocumentPrepaidAmount,
                $newDocumentRoungingAmount
            )
        );

        // Document-Level Specified Advance Payments

        while ($this->nextDocumentSpecifiedAdvancePayment()) {
            $this->getDocumentSpecifiedAdvancePayment(
                $newDocumentSpecifiedAdvancePaymentPaidAmount,
                $newDocumentSpecifiedAdvancePaymentReceivedDateTime
            );

            $specifiedAdvancePaymentDTO = new InvoiceSuiteSpecifiedAdvancePaymentDTO(
                $newDocumentSpecifiedAdvancePaymentPaidAmount,
                $newDocumentSpecifiedAdvancePaymentReceivedDateTime
            );

            while ($this->nextDocumentSpecifiedAdvancePaymentIncludedTradeTax()) {
                $this->getDocumentSpecifiedAdvancePaymentIncludedTradeTax(
                    $newDocumentSpecifiedAdvancePaymentTaxCategory,
                    $newDocumentSpecifiedAdvancePaymentTaxType,
                    $newDocumentSpecifiedAdvancePaymentTaxAmount,
                    $newDocumentSpecifiedAdvancePaymentTaxPercent,
                    $newDocumentSpecifiedAdvancePaymentTaxExemptionReason,
                    $newDocumentSpecifiedAdvancePaymentTaxExemptionReasonCode
                );

                $specifiedAdvancePaymentDTO->addIncludedTradeTax(
                    new InvoiceSuiteTaxDTO(
                        $newDocumentSpecifiedAdvancePaymentTaxCategory,
                        $newDocumentSpecifiedAdvancePaymentTaxType,
                        null,
                        $newDocumentSpecifiedAdvancePaymentTaxAmount,
                        $newDocumentSpecifiedAdvancePaymentTaxPercent,
                        $newDocumentSpecifiedAdvancePaymentTaxExemptionReason,
                        $newDocumentSpecifiedAdvancePaymentTaxExemptionReasonCode
                    )
                );
            }

            $this->getDocumentSpecifiedAdvancePaymentInvoiceSpecifiedReferencedDocument(
                $newDocumentSpecifiedAdvancePaymentReferenceNumber,
                $newDocumentSpecifiedAdvancePaymentReferenceDate,
                $newDocumentSpecifiedAdvancePaymentReferenceTypeCode
            );

            if (!InvoiceSuiteStringUtils::stringIsNullOrEmpty($newDocumentSpecifiedAdvancePaymentReferenceNumber)) {
                $specifiedAdvancePaymentDTO->setInvoiceSpecifiedReferencedDocument(
                    new InvoiceSuiteReferenceDocumentExtDTO(
                        $newDocumentSpecifiedAdvancePaymentReferenceNumber,
                        $newDocumentSpecifiedAdvancePaymentReferenceDate,
                        $newDocumentSpecifiedAdvancePaymentReferenceTypeCode
                    )
                );
            }

            $newDocumentDTO->addSpecifiedAdvancePayment($specifiedAdvancePaymentDTO);
        }

        // Positions

        while ($this->nextDocumentPosition()) {
            $this->getDocumentPosition(
                $newDocumentPositionId,
                $newDocumentPositionParentPositionId,
                $newDocumentPositionLineStatusCode,
                $newDocumentPositionLineStatusReasonCode
            );

            $newDocumentPositionDTO = new InvoiceSuiteDocumentPositionDTO(
                $newDocumentPositionId,
                $newDocumentPositionParentPositionId,
                $newDocumentPositionLineStatusCode,
                $newDocumentPositionLineStatusReasonCode
            );

            while ($this->nextDocumentPositionNote()) {
                $this->getDocumentPositionNote(
                    $newDocumentPositionNoteContent,
                    $newDocumentPositionNoteContentCode,
                    $newDocumentPositionNoteSubjectCode
                );

                $newDocumentPositionDTO->addNote(
                    new InvoiceSuiteNoteDTO(
                        $newDocumentPositionNoteContent,
                        $newDocumentPositionNoteContentCode,
                        $newDocumentPositionNoteSubjectCode
                    )
                );
            }

            $this->getDocumentPositionProductDetails(
                $newDocumentPositionProductId,
                $newDocumentPositionProductName,
                $newDocumentPositionProductDescription,
                $newDocumentPositionProductSellerId,
                $newDocumentPositionProductBuyerId,
                $newDocumentPositionProductGlobalId,
                $newDocumentPositionProductGlobalIdType,
                $newDocumentPositionProductIndustryId,
                $newDocumentPositionProductModelId,
                $newDocumentPositionProductBatchId,
                $newDocumentPositionProductBrandName,
                $newDocumentPositionProductModelName,
                $newDocumentPositionProductOriginTradeCountry
            );

            $newDocumentPositionProductDTO = new InvoiceSuiteProductDTO(
                $newDocumentPositionProductId,
                $newDocumentPositionProductName,
                $newDocumentPositionProductDescription,
                $newDocumentPositionProductSellerId,
                $newDocumentPositionProductBuyerId,
                new InvoiceSuiteIdDTO(
                    $newDocumentPositionProductGlobalId,
                    $newDocumentPositionProductGlobalIdType
                ),
                $newDocumentPositionProductIndustryId,
                $newDocumentPositionProductModelId,
                $newDocumentPositionProductBatchId,
                $newDocumentPositionProductBrandName,
                $newDocumentPositionProductModelName,
                $newDocumentPositionProductOriginTradeCountry
            );

            while ($this->nextDocumentPositionProductCharacteristic()) {
                $this->getDocumentPositionProductCharacteristic(
                    $newDocumentPositionProductCharacteristicDescription,
                    $newDocumentPositionProductCharacteristicValue,
                    $newDocumentPositionProductCharacteristicType,
                    $newDocumentPositionProductCharacteristicMeasureValue,
                    $newDocumentPositionProductCharacteristicMeasureUnit
                );

                $newDocumentPositionProductDTO->addCharacteristic(
                    new InvoiceSuiteProductCharacteristicDTO(
                        $newDocumentPositionProductCharacteristicDescription,
                        $newDocumentPositionProductCharacteristicValue,
                        $newDocumentPositionProductCharacteristicType,
                        new InvoiceSuiteMeasureDTO(
                            $newDocumentPositionProductCharacteristicMeasureValue,
                            $newDocumentPositionProductCharacteristicMeasureUnit
                        )
                    )
                );
            }

            while ($this->nextDocumentPositionProductClassification()) {
                $this->getDocumentPositionProductClassification(
                    $newDocumentPositionProductClassificationCode,
                    $newDocumentPositionProductClassificationListId,
                    $newDocumentPositionProductClassificationListVersionId,
                    $newDocumentPositionProductClassificationCodeClassname
                );

                $newDocumentPositionProductDTO->addClassification(
                    new InvoiceSuiteProductClassificationDTO(
                        $newDocumentPositionProductClassificationCode,
                        $newDocumentPositionProductClassificationCodeClassname,
                        $newDocumentPositionProductClassificationListId,
                        $newDocumentPositionProductClassificationListVersionId
                    )
                );
            }

            while ($this->nextDocumentPositionReferencedProduct()) {
                $this->getDocumentPositionReferencedProduct(
                    $newDocumentPositionReferencedProductId,
                    $newDocumentPositionReferencedProductName,
                    $newDocumentPositionReferencedProductDescription,
                    $newDocumentPositionReferencedProductSellerId,
                    $newDocumentPositionReferencedProductBuyerId,
                    $newDocumentPositionReferencedProductGlobalId,
                    $newDocumentPositionReferencedProductGlobalIdType,
                    $newDocumentPositionReferencedProductIndustryId,
                    $newDocumentPositionReferencedProductUnitQuantity,
                    $newDocumentPositionReferencedProductUnitQuantityUnit
                );

                $newDocumentPositionProductDTO->addReferenceProduct(
                    new InvoiceSuiteReferenceProductDTO(
                        $newDocumentPositionReferencedProductId,
                        $newDocumentPositionReferencedProductName,
                        $newDocumentPositionReferencedProductDescription,
                        $newDocumentPositionReferencedProductSellerId,
                        $newDocumentPositionReferencedProductBuyerId,
                        new InvoiceSuiteIdDTO(
                            $newDocumentPositionReferencedProductGlobalId,
                            $newDocumentPositionReferencedProductGlobalIdType
                        ),
                        $newDocumentPositionReferencedProductIndustryId,
                        new InvoiceSuiteQuantityDTO(
                            $newDocumentPositionReferencedProductUnitQuantity,
                            $newDocumentPositionReferencedProductUnitQuantityUnit
                        )
                    )
                );
            }

            $newDocumentPositionDTO->setProduct($newDocumentPositionProductDTO);

            while ($this->nextDocumentPositionSellerOrderReference()) {
                $this->getDocumentPositionSellerOrderReference(
                    $newDocumentPositionSellerOrderReferenceNumber,
                    $newDocumentPositionSellerOrderReferenceLineNumber,
                    $newDocumentPositionSellerOrderReferenceDate
                );

                $newDocumentPositionDTO->addSellerOrderReference(
                    new InvoiceSuiteReferenceDocumentLineDTO(
                        $newDocumentPositionSellerOrderReferenceNumber,
                        $newDocumentPositionSellerOrderReferenceLineNumber,
                        $newDocumentPositionSellerOrderReferenceDate
                    )
                );
            }

            while ($this->nextDocumentPositionBuyerOrderReference()) {
                $this->getDocumentPositionBuyerOrderReference(
                    $newDocumentPositionBuyerOrderReferenceNumber,
                    $newDocumentPositionBuyerOrderReferenceLineNumber,
                    $newDocumentPositionBuyerOrderReferenceDate
                );

                $newDocumentPositionDTO->addBuyerOrderReference(
                    new InvoiceSuiteReferenceDocumentLineDTO(
                        $newDocumentPositionBuyerOrderReferenceNumber,
                        $newDocumentPositionBuyerOrderReferenceLineNumber,
                        $newDocumentPositionBuyerOrderReferenceDate
                    )
                );
            }

            while ($this->nextDocumentPositionQuotationReference()) {
                $this->getDocumentPositionQuotationReference(
                    $newDocumentPositionQuotationReferenceNumber,
                    $newDocumentPositionQuotationReferenceLineNumber,
                    $newDocumentPositionQuotationReferenceDate
                );

                $newDocumentPositionDTO->addQuotationReference(
                    new InvoiceSuiteReferenceDocumentLineDTO(
                        $newDocumentPositionQuotationReferenceNumber,
                        $newDocumentPositionQuotationReferenceLineNumber,
                        $newDocumentPositionQuotationReferenceDate
                    )
                );
            }

            while ($this->nextDocumentPositionContractReference()) {
                $this->getDocumentPositionContractReference(
                    $newDocumentPositionContractReferenceNumber,
                    $newDocumentPositionContractReferenceLineNumber,
                    $newDocumentPositionContractReferenceDate
                );

                $newDocumentPositionDTO->addContractReference(
                    new InvoiceSuiteReferenceDocumentLineDTO(
                        $newDocumentPositionContractReferenceNumber,
                        $newDocumentPositionContractReferenceLineNumber,
                        $newDocumentPositionContractReferenceDate
                    )
                );
            }

            while ($this->nextDocumentPositionAdditionalReference()) {
                $this->getDocumentPositionAdditionalReference(
                    $newDocumentPositionAdditionalReferenceNumber,
                    $newDocumentPositionAdditionalReferenceLineNumber,
                    $newDocumentPositionAdditionalReferenceDate,
                    $newDocumentPositionAdditionalReferenceTypeCode,
                    $newDocumentPositionAdditionalReferenceReferenceTypeCode,
                    $newDocumentPositionAdditionalReferenceDescription,
                    $newDocumentPositionAdditionalReferenceAttachment
                );

                $newDocumentPositionDTO->addAdditionalReference(
                    new InvoiceSuiteReferenceDocumentLineExtDTO(
                        $newDocumentPositionAdditionalReferenceNumber,
                        $newDocumentPositionAdditionalReferenceLineNumber,
                        $newDocumentPositionAdditionalReferenceDate,
                        $newDocumentPositionAdditionalReferenceTypeCode,
                        $newDocumentPositionAdditionalReferenceReferenceTypeCode,
                        $newDocumentPositionAdditionalReferenceDescription,
                        $newDocumentPositionAdditionalReferenceAttachment
                    )
                );
            }

            while ($this->nextDocumentPositionUltimateCustomerOrderReference()) {
                $this->getDocumentPositionUltimateCustomerOrderReference(
                    $newDocumentPositionUltimateCustomerOrderReferenceNumber,
                    $newDocumentPositionUltimateCustomerOrderReferenceLineNumber,
                    $newDocumentPositionUltimateCustomerOrderReferenceDate
                );

                $newDocumentPositionDTO->addUltimateCustomerOrderReference(
                    new InvoiceSuiteReferenceDocumentLineDTO(
                        $newDocumentPositionUltimateCustomerOrderReferenceNumber,
                        $newDocumentPositionUltimateCustomerOrderReferenceLineNumber,
                        $newDocumentPositionUltimateCustomerOrderReferenceDate
                    )
                );
            }

            while ($this->nextDocumentPositionDespatchAdviceReference()) {
                $this->getDocumentPositionDespatchAdviceReference(
                    $newDocumentPositionDespatchAdviceReferenceNumber,
                    $newDocumentPositionDespatchAdviceReferenceLineNumber,
                    $newDocumentPositionDespatchAdviceReferenceDate
                );

                $newDocumentPositionDTO->addDespatchAdviceReference(
                    new InvoiceSuiteReferenceDocumentLineDTO(
                        $newDocumentPositionDespatchAdviceReferenceNumber,
                        $newDocumentPositionDespatchAdviceReferenceLineNumber,
                        $newDocumentPositionDespatchAdviceReferenceDate
                    )
                );
            }

            while ($this->nextDocumentPositionReceivingAdviceReference()) {
                $this->getDocumentPositionReceivingAdviceReference(
                    $newDocumentPositionReceivingAdviceReferenceNumber,
                    $newDocumentPositionReceivingAdviceReferenceLineNumber,
                    $newDocumentPositionReceivingAdviceReferenceDate
                );

                $newDocumentPositionDTO->addReceivingAdviceReference(
                    new InvoiceSuiteReferenceDocumentLineDTO(
                        $newDocumentPositionReceivingAdviceReferenceNumber,
                        $newDocumentPositionReceivingAdviceReferenceLineNumber,
                        $newDocumentPositionReceivingAdviceReferenceDate
                    )
                );
            }

            while ($this->nextDocumentPositionDeliveryNoteReference()) {
                $this->getDocumentPositionDeliveryNoteReference(
                    $newDocumentPositionDeliveryNoteReferenceNumber,
                    $newDocumentPositionDeliveryNoteReferenceLineNumber,
                    $newDocumentPositionDeliveryNoteReferenceDate
                );

                $newDocumentPositionDTO->addDeliveryNoteReference(
                    new InvoiceSuiteReferenceDocumentLineDTO(
                        $newDocumentPositionDeliveryNoteReferenceNumber,
                        $newDocumentPositionDeliveryNoteReferenceLineNumber,
                        $newDocumentPositionDeliveryNoteReferenceDate
                    )
                );
            }

            while ($this->nextDocumentPositionInvoiceReference()) {
                $this->getDocumentPositionInvoiceReference(
                    $newDocumentPositionInvoiceReferenceNumber,
                    $newDocumentPositionInvoiceReferenceLineNumber,
                    $newDocumentPositionInvoiceReferenceDate,
                    $newDocumentPositionInvoiceReferenceTypeCode
                );

                $newDocumentPositionDTO->addInvoiceReference(
                    new InvoiceSuiteReferenceDocumentLineExtDTO(
                        $newDocumentPositionInvoiceReferenceNumber,
                        $newDocumentPositionInvoiceReferenceLineNumber,
                        $newDocumentPositionInvoiceReferenceDate,
                        $newDocumentPositionInvoiceReferenceTypeCode
                    )
                );
            }

            while ($this->nextDocumentPositionAdditionalObjectReference()) {
                $this->getDocumentPositionAdditionalObjectReference(
                    $newDocumentPositionAdditionalObjectReferenceNumber,
                    $newDocumentPositionAdditionalObjectReferenceTypeCode,
                    $newDocumentPositionAdditionalObjectReferenceReferenceTypeCode
                );

                $newDocumentPositionDTO->addAdditionalObjectReference(
                    new InvoiceSuiteReferenceDocumentExtDTO(
                        referenceNumber: $newDocumentPositionAdditionalObjectReferenceNumber,
                        typeCode: $newDocumentPositionAdditionalObjectReferenceTypeCode,
                        referenceTypeCode: $newDocumentPositionAdditionalObjectReferenceReferenceTypeCode
                    )
                );
            }

            // Position Gross Price

            if ($this->firstDcumentPositionGrossPrice()) {
                $this->getDocumentPositionGrossPrice(
                    $newDocumentPositionGrossPrice,
                    $newDocumentPositionGrossPriceBasisQuantity,
                    $newDocumentPositionGrossPriceBasisQuantityUnit
                );

                $newDocumentPositionGrossPriceDTO = new InvoiceSuitePriceGrossDTO(
                    $newDocumentPositionGrossPrice,
                    new InvoiceSuiteQuantityDTO(
                        $newDocumentPositionGrossPriceBasisQuantity,
                        $newDocumentPositionGrossPriceBasisQuantityUnit
                    )
                );

                while ($this->nextDocumentPositionGrossPriceAllowanceCharge()) {
                    $this->getDocumentPositionGrossPriceAllowanceCharge(
                        $newDocumentPositionGrossPriceAllowanceChargeAmount,
                        $newDocumentPositionGrossPriceAllowanceIsCharge,
                        $newDocumentPositionGrossPriceAllowanceChargePercent,
                        $newDocumentPositionGrossPriceAllowanceChargeBasisAmount,
                        $newDocumentPositionGrossPriceAllowanceChargeReason,
                        $newDocumentPositionGrossPriceAllowanceChargeReasonCode
                    );

                    $newDocumentPositionGrossPriceDTO->addAllowanceCharge(
                        new InvoiceSuiteAllowanceChargeDTO(
                            $newDocumentPositionGrossPriceAllowanceIsCharge,
                            $newDocumentPositionGrossPriceAllowanceChargeAmount,
                            $newDocumentPositionGrossPriceAllowanceChargeBasisAmount,
                            $newDocumentPositionGrossPriceAllowanceChargePercent,
                            null,
                            null,
                            null,
                            $newDocumentPositionGrossPriceAllowanceChargeReason,
                            $newDocumentPositionGrossPriceAllowanceChargeReasonCode
                        )
                    );
                }

                $newDocumentPositionDTO->setGrossPrice($newDocumentPositionGrossPriceDTO);
            }

            // Position Net Price

            if ($this->firstDocumentPositionNetPrice()) {
                $this->getDocumentPositionNetPrice(
                    $newDocumentPositionNetPrice,
                    $newDocumentPositionNetPriceBasisQuantity,
                    $newDocumentPositionNetPriceBasisQuantityUnit
                );

                $newDocumentPositionNetPriceDTO = new InvoiceSuitePriceNetDTO(
                    $newDocumentPositionNetPrice,
                    new InvoiceSuiteQuantityDTO(
                        $newDocumentPositionNetPriceBasisQuantity,
                        $newDocumentPositionNetPriceBasisQuantityUnit
                    )
                );

                while ($this->nextDocumentPositionNetPriceTax()) {
                    $this->getDocumentPositionNetPriceTax(
                        $newDocumentPositionNetPriceTaxCategory,
                        $newDocumentPositionNetPriceTaxType,
                        $newDocumentPositionNetPriceTaxAmount,
                        $newDocumentPositionNetPriceTaxPercent,
                        $newDocumentPositionNetPriceTaxExemptionReason,
                        $newDocumentPositionNetPriceTaxExemptionReasonCode
                    );

                    $newDocumentPositionNetPriceDTO->addTax(
                        new InvoiceSuiteTaxDTO(
                            $newDocumentPositionNetPriceTaxCategory,
                            $newDocumentPositionNetPriceTaxType,
                            null,
                            $newDocumentPositionNetPriceTaxAmount,
                            $newDocumentPositionNetPriceTaxPercent,
                            $newDocumentPositionNetPriceTaxExemptionReason,
                            $newDocumentPositionNetPriceTaxExemptionReasonCode
                        )
                    );
                }

                $newDocumentPositionDTO->setNetPrice($newDocumentPositionNetPriceDTO);
            }

            // Position Quantities

            $this->getDocumentPositionQuantities(
                $newDocumentPositionQuantity,
                $newDocumentPositionQuantityUnit,
                $newDocumentPositionChargeFreeQuantity,
                $newDocumentPositionChargeFreeQuantityUnit,
                $newDocumentPositionPackageQuantity,
                $newDocumentPositionPackageQuantityUnit,
                $newDocumentPositionPerPackageQuantity,
                $newDocumentPositionPerPackageQuantityUnit,
                $newDocumentPositionRequestedQuantity,
                $newDocumentPositionRequestedQuantityUnit,
                $newDocumentPositionAgreedQuantity,
                $newDocumentPositionAgreedQuantityUnit
            );

            $newDocumentPositionDTO->setQuantityBilled(new InvoiceSuiteQuantityDTO($newDocumentPositionQuantity, $newDocumentPositionQuantityUnit));
            $newDocumentPositionDTO->setQuantityChargeFree(new InvoiceSuiteQuantityDTO($newDocumentPositionChargeFreeQuantity, $newDocumentPositionChargeFreeQuantityUnit));
            $newDocumentPositionDTO->setQuantityPackage(new InvoiceSuiteQuantityDTO($newDocumentPositionPackageQuantity, $newDocumentPositionPackageQuantityUnit));
            $newDocumentPositionDTO->setQuantityPerPackage(new InvoiceSuiteQuantityDTO($newDocumentPositionPerPackageQuantity, $newDocumentPositionPerPackageQuantityUnit));
            $newDocumentPositionDTO->setQuantityRequested(new InvoiceSuiteQuantityDTO($newDocumentPositionRequestedQuantity, $newDocumentPositionRequestedQuantityUnit));
            $newDocumentPositionDTO->setQuantityAgreed(new InvoiceSuiteQuantityDTO($newDocumentPositionAgreedQuantity, $newDocumentPositionAgreedQuantityUnit));

            // Position Buyer Requisitioner

            $newDocumentPositionDTO->setBuyerRequisitionerParty(new InvoiceSuitePartyDTO());

            $this->getDocumentPositionBuyerRequisitionerName($newDocumentPositionBuyerRequisitionerName);

            $newDocumentPositionDTO->getBuyerRequisitionerParty()->addName($newDocumentPositionBuyerRequisitionerName);

            $this->getDocumentPositionBuyerRequisitionerDescription($newDocumentPositionBuyerRequisitionerDescription);
            $newDocumentPositionDTO->getBuyerRequisitionerParty()->addDescription($newDocumentPositionBuyerRequisitionerDescription);

            $this->getDocumentPositionBuyerRequisitionerRoleCode($newDocumentPositionBuyerRequisitionerRoleCode);
            $newDocumentPositionDTO->getBuyerRequisitionerParty()->addRoleCode($newDocumentPositionBuyerRequisitionerRoleCode);

            while ($this->nextDocumentPositionBuyerRequisitionerId()) {
                $this->getDocumentPositionBuyerRequisitionerId(
                    $newDocumentPositionBuyerRequisitionerId
                );

                $newDocumentPositionDTO->getBuyerRequisitionerParty()->addId(
                    new InvoiceSuiteIdDTO(
                        $newDocumentPositionBuyerRequisitionerId
                    )
                );
            }

            while ($this->nextDocumentPositionBuyerRequisitionerGlobalId()) {
                $this->getDocumentPositionBuyerRequisitionerGlobalId(
                    $newDocumentPositionBuyerRequisitionerGlobalId,
                    $newDocumentPositionBuyerRequisitionerGlobalIdType
                );

                $newDocumentPositionDTO->getBuyerRequisitionerParty()->addGlobalId(
                    new InvoiceSuiteIdDTO(
                        $newDocumentPositionBuyerRequisitionerGlobalId,
                        $newDocumentPositionBuyerRequisitionerGlobalIdType
                    )
                );
            }

            while ($this->nextDocumentPositionBuyerRequisitionerTaxRegistration()) {
                $this->getDocumentPositionBuyerRequisitionerTaxRegistration(
                    $newDocumentPositionBuyerRequisitionerTaxRegistationType,
                    $newDocumentPositionBuyerRequisitionerTaxRegistationId
                );

                $newDocumentPositionDTO->getBuyerRequisitionerParty()->addTaxRegistration(
                    new InvoiceSuiteIdDTO(
                        $newDocumentPositionBuyerRequisitionerTaxRegistationId,
                        $newDocumentPositionBuyerRequisitionerTaxRegistationType
                    )
                );
            }

            while ($this->nextDocumentPositionBuyerRequisitionerAddress()) {
                $this->getDocumentPositionBuyerRequisitionerAddress(
                    $documentPositionBuyerRequisitionerAddressLine1,
                    $documentPositionBuyerRequisitionerAddressLine2,
                    $documentPositionBuyerRequisitionerAddressLine3,
                    $documentPositionBuyerRequisitionerAddressPostCode,
                    $documentPositionBuyerRequisitionerAddressCity,
                    $documentPositionBuyerRequisitionerAddressCountry,
                    $documentPositionBuyerRequisitionerAddressSubDivision
                );

                $newDocumentPositionDTO->getBuyerRequisitionerParty()->addAddress(new InvoiceSuiteAddressDTO(
                    $documentPositionBuyerRequisitionerAddressLine1,
                    $documentPositionBuyerRequisitionerAddressLine2,
                    $documentPositionBuyerRequisitionerAddressLine3,
                    $documentPositionBuyerRequisitionerAddressPostCode,
                    $documentPositionBuyerRequisitionerAddressCity,
                    $documentPositionBuyerRequisitionerAddressCountry,
                    $documentPositionBuyerRequisitionerAddressSubDivision
                ));
            }

            while ($this->nextDocumentPositionBuyerRequisitionerLegalOrganisation()) {
                $this->getDocumentPositionBuyerRequisitionerLegalOrganisation(
                    $newDocumentPositionBuyerRequisitionerLegalOrganisationType,
                    $newDocumentPositionBuyerRequisitionerLegalOrganisationId,
                    $newDocumentPositionBuyerRequisitionerLegalOrganisationName
                );

                $newDocumentPositionDTO->getBuyerRequisitionerParty()->addLegalOrganisation(new InvoiceSuiteOrganisationDTO(
                    $newDocumentPositionBuyerRequisitionerLegalOrganisationId,
                    $newDocumentPositionBuyerRequisitionerLegalOrganisationType,
                    $newDocumentPositionBuyerRequisitionerLegalOrganisationName
                ));
            }

            while ($this->nextDocumentPositionBuyerRequisitionerContact()) {
                $this->getDocumentPositionBuyerRequisitionerContact(
                    $newDocumentPositionBuyerRequisitionerContactPersonName,
                    $newDocumentPositionBuyerRequisitionerContactDepartmentName,
                    $newDocumentPositionBuyerRequisitionerContactPhoneNumber,
                    $newDocumentPositionBuyerRequisitionerContactFaxNumber,
                    $newDocumentPositionBuyerRequisitionerContactEmailAddress
                );

                $newDocumentPositionDTO->getBuyerRequisitionerParty()->addContact(
                    new InvoiceSuiteContactDTO(
                        $newDocumentPositionBuyerRequisitionerContactPersonName,
                        $newDocumentPositionBuyerRequisitionerContactDepartmentName,
                        $newDocumentPositionBuyerRequisitionerContactPhoneNumber,
                        $newDocumentPositionBuyerRequisitionerContactFaxNumber,
                        $newDocumentPositionBuyerRequisitionerContactEmailAddress
                    )
                );
            }

            while ($this->nextDocumentPositionBuyerRequisitionerCommunication()) {
                $this->getDocumentPositionBuyerRequisitionerCommunication(
                    $newDocumentPositionBuyerRequisitionerCommunicationType,
                    $newDocumentPositionBuyerRequisitionerCommunicationUri
                );

                $newDocumentPositionDTO->getBuyerRequisitionerParty()->addCommunication(
                    new InvoiceSuiteCommunicationDTO(
                        $newDocumentPositionBuyerRequisitionerCommunicationUri,
                        $newDocumentPositionBuyerRequisitionerCommunicationType
                    )
                );
            }

            // Position Ship-To

            $newDocumentPositionDTO->setShipToParty(new InvoiceSuitePartyDTO());

            $this->getDocumentPositionShipToName($newDocumentPositionShipToName);

            $newDocumentPositionDTO->getShipToParty()->addName($newDocumentPositionShipToName);

            $this->getDocumentPositionShipToDescription($newDocumentPositionShipToDescription);
            $newDocumentPositionDTO->getShipToParty()->addDescription($newDocumentPositionShipToDescription);

            $this->getDocumentPositionShipToRoleCode($newDocumentPositionShipToRoleCode);
            $newDocumentPositionDTO->getShipToParty()->addRoleCode($newDocumentPositionShipToRoleCode);

            while ($this->nextDocumentPositionShipToId()) {
                $this->getDocumentPositionShipToId(
                    $newDocumentPositionShipToId
                );

                $newDocumentPositionDTO->getShipToParty()->addId(
                    new InvoiceSuiteIdDTO(
                        $newDocumentPositionShipToId
                    )
                );
            }

            while ($this->nextDocumentPositionShipToGlobalId()) {
                $this->getDocumentPositionShipToGlobalId(
                    $newDocumentPositionShipToGlobalId,
                    $newDocumentPositionShipToGlobalIdType
                );

                $newDocumentPositionDTO->getShipToParty()->addGlobalId(
                    new InvoiceSuiteIdDTO(
                        $newDocumentPositionShipToGlobalId,
                        $newDocumentPositionShipToGlobalIdType
                    )
                );
            }

            while ($this->nextDocumentPositionShipToTaxRegistration()) {
                $this->getDocumentPositionShipToTaxRegistration(
                    $newDocumentPositionShipToTaxRegistationType,
                    $newDocumentPositionShipToTaxRegistationId
                );

                $newDocumentPositionDTO->getShipToParty()->addTaxRegistration(
                    new InvoiceSuiteIdDTO(
                        $newDocumentPositionShipToTaxRegistationId,
                        $newDocumentPositionShipToTaxRegistationType
                    )
                );
            }

            while ($this->nextDocumentPositionShipToAddress()) {
                $this->getDocumentPositionShipToAddress(
                    $documentShipToAddressLine1,
                    $documentShipToAddressLine2,
                    $documentShipToAddressLine3,
                    $documentShipToAddressPostCode,
                    $documentShipToAddressCity,
                    $documentShipToAddressCountry,
                    $documentShipToAddressSubDivision
                );

                $newDocumentPositionDTO->getShipToParty()->addAddress(new InvoiceSuiteAddressDTO(
                    $documentShipToAddressLine1,
                    $documentShipToAddressLine2,
                    $documentShipToAddressLine3,
                    $documentShipToAddressPostCode,
                    $documentShipToAddressCity,
                    $documentShipToAddressCountry,
                    $documentShipToAddressSubDivision
                ));
            }

            while ($this->nextDocumentPositionShipToLegalOrganisation()) {
                $this->getDocumentPositionShipToLegalOrganisation(
                    $newDocumentPositionShipToLegalOrganisationType,
                    $newDocumentPositionShipToLegalOrganisationId,
                    $newDocumentPositionShipToLegalOrganisationName
                );

                $newDocumentPositionDTO->getShipToParty()->addLegalOrganisation(new InvoiceSuiteOrganisationDTO(
                    $newDocumentPositionShipToLegalOrganisationId,
                    $newDocumentPositionShipToLegalOrganisationType,
                    $newDocumentPositionShipToLegalOrganisationName
                ));
            }

            while ($this->nextDocumentPositionShipToContact()) {
                $this->getDocumentPositionShipToContact(
                    $newDocumentPositionShipToContactPersonName,
                    $newDocumentPositionShipToContactDepartmentName,
                    $newDocumentPositionShipToContactPhoneNumber,
                    $newDocumentPositionShipToContactFaxNumber,
                    $newDocumentPositionShipToContactEmailAddress
                );

                $newDocumentPositionDTO->getShipToParty()->addContact(
                    new InvoiceSuiteContactDTO(
                        $newDocumentPositionShipToContactPersonName,
                        $newDocumentPositionShipToContactDepartmentName,
                        $newDocumentPositionShipToContactPhoneNumber,
                        $newDocumentPositionShipToContactFaxNumber,
                        $newDocumentPositionShipToContactEmailAddress
                    )
                );
            }

            while ($this->nextDocumentPositionShipToCommunication()) {
                $this->getDocumentPositionShipToCommunication(
                    $newDocumentPositionShipToCommunicationType,
                    $newDocumentPositionShipToCommunicationUri
                );

                $newDocumentPositionDTO->getShipToParty()->addCommunication(
                    new InvoiceSuiteCommunicationDTO(
                        $newDocumentPositionShipToCommunicationUri,
                        $newDocumentPositionShipToCommunicationType
                    )
                );
            }

            // Position Ultimate Ship-To

            $newDocumentPositionDTO->setUltimateShipToParty(new InvoiceSuitePartyDTO());

            $this->getDocumentPositionUltimateShipToName($newDocumentPositionUltimateShipToName);

            $newDocumentPositionDTO->getUltimateShipToParty()->addName($newDocumentPositionUltimateShipToName);

            $this->getDocumentPositionUltimateShipToDescription($newDocumentPositionUltimateShipToDescription);
            $newDocumentPositionDTO->getUltimateShipToParty()->addDescription($newDocumentPositionUltimateShipToDescription);

            $this->getDocumentPositionUltimateShipToRoleCode($newDocumentPositionUltimateShipToRoleCode);
            $newDocumentPositionDTO->getUltimateShipToParty()->addRoleCode($newDocumentPositionUltimateShipToRoleCode);

            while ($this->nextDocumentPositionUltimateShipToId()) {
                $this->getDocumentPositionUltimateShipToId(
                    $newDocumentPositionUltimateShipToId
                );

                $newDocumentPositionDTO->getUltimateShipToParty()->addId(
                    new InvoiceSuiteIdDTO(
                        $newDocumentPositionUltimateShipToId
                    )
                );
            }

            while ($this->nextDocumentPositionUltimateShipToGlobalId()) {
                $this->getDocumentPositionUltimateShipToGlobalId(
                    $newDocumentPositionUltimateShipToGlobalId,
                    $newDocumentPositionUltimateShipToGlobalIdType
                );

                $newDocumentPositionDTO->getUltimateShipToParty()->addGlobalId(
                    new InvoiceSuiteIdDTO(
                        $newDocumentPositionUltimateShipToGlobalId,
                        $newDocumentPositionUltimateShipToGlobalIdType
                    )
                );
            }

            while ($this->nextDocumentPositionUltimateShipToTaxRegistration()) {
                $this->getDocumentPositionUltimateShipToTaxRegistration(
                    $newDocumentPositionUltimateShipToTaxRegistationType,
                    $newDocumentPositionUltimateShipToTaxRegistationId
                );

                $newDocumentPositionDTO->getUltimateShipToParty()->addTaxRegistration(
                    new InvoiceSuiteIdDTO(
                        $newDocumentPositionUltimateShipToTaxRegistationId,
                        $newDocumentPositionUltimateShipToTaxRegistationType
                    )
                );
            }

            while ($this->nextDocumentPositionUltimateShipToAddress()) {
                $this->getDocumentPositionUltimateShipToAddress(
                    $documentUltimateShipToAddressLine1,
                    $documentUltimateShipToAddressLine2,
                    $documentUltimateShipToAddressLine3,
                    $documentUltimateShipToAddressPostCode,
                    $documentUltimateShipToAddressCity,
                    $documentUltimateShipToAddressCountry,
                    $documentUltimateShipToAddressSubDivision
                );

                $newDocumentPositionDTO->getUltimateShipToParty()->addAddress(new InvoiceSuiteAddressDTO(
                    $documentUltimateShipToAddressLine1,
                    $documentUltimateShipToAddressLine2,
                    $documentUltimateShipToAddressLine3,
                    $documentUltimateShipToAddressPostCode,
                    $documentUltimateShipToAddressCity,
                    $documentUltimateShipToAddressCountry,
                    $documentUltimateShipToAddressSubDivision
                ));
            }

            while ($this->nextDocumentPositionUltimateShipToLegalOrganisation()) {
                $this->getDocumentPositionUltimateShipToLegalOrganisation(
                    $newDocumentPositionUltimateShipToLegalOrganisationType,
                    $newDocumentPositionUltimateShipToLegalOrganisationId,
                    $newDocumentPositionUltimateShipToLegalOrganisationName
                );

                $newDocumentPositionDTO->getUltimateShipToParty()->addLegalOrganisation(new InvoiceSuiteOrganisationDTO(
                    $newDocumentPositionUltimateShipToLegalOrganisationId,
                    $newDocumentPositionUltimateShipToLegalOrganisationType,
                    $newDocumentPositionUltimateShipToLegalOrganisationName
                ));
            }

            while ($this->nextDocumentPositionUltimateShipToContact()) {
                $this->getDocumentPositionUltimateShipToContact(
                    $newDocumentPositionUltimateShipToContactPersonName,
                    $newDocumentPositionUltimateShipToContactDepartmentName,
                    $newDocumentPositionUltimateShipToContactPhoneNumber,
                    $newDocumentPositionUltimateShipToContactFaxNumber,
                    $newDocumentPositionUltimateShipToContactEmailAddress
                );

                $newDocumentPositionDTO->getUltimateShipToParty()->addContact(
                    new InvoiceSuiteContactDTO(
                        $newDocumentPositionUltimateShipToContactPersonName,
                        $newDocumentPositionUltimateShipToContactDepartmentName,
                        $newDocumentPositionUltimateShipToContactPhoneNumber,
                        $newDocumentPositionUltimateShipToContactFaxNumber,
                        $newDocumentPositionUltimateShipToContactEmailAddress
                    )
                );
            }

            while ($this->nextDocumentPositionUltimateShipToCommunication()) {
                $this->getDocumentPositionUltimateShipToCommunication(
                    $newDocumentPositionUltimateShipToCommunicationType,
                    $newDocumentPositionUltimateShipToCommunicationUri
                );

                $newDocumentPositionDTO->getUltimateShipToParty()->addCommunication(
                    new InvoiceSuiteCommunicationDTO(
                        $newDocumentPositionUltimateShipToCommunicationUri,
                        $newDocumentPositionUltimateShipToCommunicationType
                    )
                );
            }

            // Position supply chain event

            $this->getDocumentPositionSupplyChainEvent($newDocumentPositionSupplyChainEvent);

            $newDocumentPositionDTO->addSupplyChainEvent($newDocumentPositionSupplyChainEvent);

            // Position billing period

            while ($this->nextDocumentPositionBillingPeriod()) {
                $this->getDocumentPositionBillingPeriod(
                    $newDocumentPositionBillingPeriodStartDate,
                    $newDocumentPositionBillingPeriodEndDate,
                    $newDocumentPositionBillingPeriodDescription
                );

                $newDocumentPositionDTO->addBillingPeriod(
                    new InvoiceSuiteDateRangeDTO(
                        $newDocumentPositionBillingPeriodStartDate,
                        $newDocumentPositionBillingPeriodEndDate,
                        $newDocumentPositionBillingPeriodDescription
                    )
                );
            }

            // Position taxes

            while ($this->nextDocumentPositionTax()) {
                $this->getDocumentPositionTax(
                    $newDocumentPositionTaxCategory,
                    $newDocumentPositionTaxType,
                    $newDocumentPositionTaxAmount,
                    $newDocumentPositionTaxPercent,
                    $newDocumentPositionTaxExemptionReason,
                    $newDocumentPositionTaxExemptionReasonCode,
                );

                $newDocumentPositionDTO->addTax(
                    new InvoiceSuiteTaxDTO(
                        $newDocumentPositionTaxCategory,
                        $newDocumentPositionTaxType,
                        null,
                        $newDocumentPositionTaxAmount,
                        $newDocumentPositionTaxPercent,
                        $newDocumentPositionTaxExemptionReason,
                        $newDocumentPositionTaxExemptionReasonCode
                    )
                );
            }

            // Position allowances/charges

            while ($this->nextDocumentPositionAllowanceCharge()) {
                $this->getDocumentPositionAllowanceCharge(
                    $newDocumentPositionAllowanceChargeIsCharge,
                    $newDocumentPositionAllowanceChargeAmount,
                    $newDocumentPositionAllowanceChargeBaseAmount,
                    $newDocumentPositionAllowanceChargeReason,
                    $newDocumentPositionAllowanceChargeReasonCode,
                    $newDocumentPositionAllowanceChargePercent
                );

                $newDocumentPositionDTO->addAllowanceCharge(
                    new InvoiceSuiteAllowanceChargeDTO(
                        $newDocumentPositionAllowanceChargeIsCharge,
                        $newDocumentPositionAllowanceChargeAmount,
                        $newDocumentPositionAllowanceChargeBaseAmount,
                        $newDocumentPositionAllowanceChargePercent,
                        null,
                        null,
                        null,
                        $newDocumentPositionAllowanceChargeReason,
                        $newDocumentPositionAllowanceChargeReasonCode
                    )
                );
            }

            // Position summation

            if ($this->firstDocumentPositionSummation()) {
                $this->getDocumentPositionSummation(
                    $newDocumentPositionNetAmount,
                    $newDocumentPositionChargeTotalAmount,
                    $newDocumentPositionDiscountTotalAmount,
                    $newDocumentPositionTaxTotalAmount,
                    $newDocumentPositionGrossAmount
                );

                $newDocumentPositionDTO->setSummation(
                    new InvoiceSuitesummationLineDTO(
                        $newDocumentPositionNetAmount,
                        $newDocumentPositionChargeTotalAmount,
                        $newDocumentPositionDiscountTotalAmount,
                        $newDocumentPositionTaxTotalAmount,
                        $newDocumentPositionGrossAmount
                    )
                );
            }

            // Position posting references

            while ($this->nextDocumentPositionPostingReference()) {
                $this->getDocumentPositionPostingReference(
                    $newDocumentPositionPostingReferenceType,
                    $newDocumentPositionPostingReferenceAccountId
                );

                $newDocumentPositionDTO->addPostingReference(
                    new InvoiceSuiteIdDTO(
                        $newDocumentPositionPostingReferenceAccountId,
                        $newDocumentPositionPostingReferenceType
                    )
                );
            }

            // Finally add the position

            $newDocumentDTO->addPosition($newDocumentPositionDTO);
        }

        // Finished

        $this->resetCurrentDocumentSubPointers();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Gets the document number (e.g. invoice number)
     *
     * @param  null|string $newDocumentNo __BT-1, From MINIMUM__ The document no issued by the seller
     * @return static
     *
     * @param-out null|string $newDocumentNo
     */
    public function getDocumentNo(
        ?string &$newDocumentNo
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDocumentNo = null;

        if ($this->supportsNotAtLeastMinimumWithTrace(__METHOD__)) {
            return $this;
        }

        $newDocumentNo = $this->getCrossIndustryRootObject()->getExchangedDocument()?->getID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Gets the document type code
     *
     * @param  null|string $newDocumentType __BT-3, From MINIMUM__ The type of the document
     * @return static
     *
     * @param-out null|string $newDocumentType
     */
    public function getDocumentType(
        ?string &$newDocumentType
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDocumentType = null;

        if ($this->supportsNotAtLeastMinimumWithTrace(__METHOD__)) {
            return $this;
        }

        $newDocumentType = $this->getCrossIndustryRootObject()->getExchangedDocument()?->getTypeCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Gets the document description
     *
     * @param  null|string $newDocumentDescription __BT-X-2, From EXTENDED__ The documenttype as free text
     * @return static
     *
     * @param-out null|string $newDocumentDescription
     */
    public function getDocumentDescription(
        ?string &$newDocumentDescription
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDocumentDescription = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newDocumentDescription = $this->getCrossIndustryRootObject()->getExchangedDocument()?->getName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Gets the document language
     *
     * @param  null|string $newDocumentLanguage __BT-X-4, From EXTENDED__ Language indicator. The language code in which the document was written
     * @return static
     *
     * @param-out null|string $newDocumentLanguage
     */
    public function getDocumentLanguage(
        ?string &$newDocumentLanguage
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDocumentLanguage = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newDocumentLanguage = $this->getCrossIndustryRootObject()->getExchangedDocument()?->getLanguageID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Gets the document date (e.g. invoice date)
     *
     * @param  null|DateTimeInterface $newDocumentDate __BT-2-00, From MINIMUM__ Date of the document. The date when the document was issued by the seller
     * @return static
     *
     * @param-out null|DateTimeInterface $newDocumentDate
     *
     * @throws ValueError
     */
    public function getDocumentDate(
        ?DateTimeInterface &$newDocumentDate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDocumentDate = null;

        if ($this->supportsNotAtLeastMinimumWithTrace(__METHOD__)) {
            return $this;
        }

        $newDocumentDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $this->getCrossIndustryRootObject()->getExchangedDocument()?->getIssueDateTime()?->getDateTimeString()?->getValue() ?? '',
            $this->getCrossIndustryRootObject()->getExchangedDocument()?->getIssueDateTime()?->getDateTimeString()?->getFormat() ?? '',
        );

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Gets the document period
     *
     * @param  null|DateTimeInterface $newCompleteDate __BT-X-6-000, From EXTENDED__ Contractual due date of the document
     * @return static
     *
     * @param-out null|DateTimeInterface $newCompleteDate
     *
     * @throws ValueError
     */
    public function getDocumentCompleteDate(
        ?DateTimeInterface &$newCompleteDate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newCompleteDate = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newCompleteDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $this->getCrossIndustryRootObject()->getExchangedDocument()?->getEffectiveSpecifiedPeriod()?->getCompleteDateTime()?->getDateTimeString()?->getValue() ?? '',
            $this->getCrossIndustryRootObject()->getExchangedDocument()?->getEffectiveSpecifiedPeriod()?->getCompleteDateTime()?->getDateTimeString()?->getFormat() ?? '',
        );

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Gets the document currency
     *
     * @param  null|string $newDocumentCurrency __BT-5, From MINIMUM__ Code for the invoice currency
     * @return static
     *
     * @param-out null|string $newDocumentCurrency
     */
    public function getDocumentCurrency(
        ?string &$newDocumentCurrency
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDocumentCurrency = null;

        if ($this->supportsNotAtLeastMinimumWithTrace(__METHOD__)) {
            return $this;
        }

        $newDocumentCurrency = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()
            ?->getApplicableHeaderTradeSettlement()
            ?->getInvoiceCurrencyCode()
            ?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Gets the new document tax currency
     *
     * @param  null|string $newDocumentTaxCurrency __BT-6, From BASIC WL__ Code for the tax currency
     * @return static
     *
     * @param-out null|string $newDocumentTaxCurrency
     */
    public function getDocumentTaxCurrency(
        ?string &$newDocumentTaxCurrency
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDocumentTaxCurrency = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        $newDocumentTaxCurrency = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()
            ?->getApplicableHeaderTradeSettlement()
            ?->getTaxCurrencyCode()
            ?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Gets the new status of the copy indicator
     *
     * @param  null|bool $newDocumentIsCopy __BT-X-1-00, From EXTENDED__ Indicates that the document is a copy
     * @return static
     *
     * @param-out null|bool $newDocumentIsCopy
     */
    public function getDocumentIsCopy(
        ?bool &$newDocumentIsCopy = null
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDocumentIsCopy = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newDocumentIsCopy = $this->getCrossIndustryRootObject()->getExchangedDocument()
            ?->getCopyIndicator()
            ?->getIndicator();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Gets the status of the test indicator
     *
     * @param  null|bool $newDocumentIsTest __BT-X-3-00, From EXTENDED__ Indicates that the document is a test
     * @return static
     *
     * @param-out null|bool $newDocumentIsTest
     */
    public function getDocumentIsTest(
        ?bool &$newDocumentIsTest
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDocumentIsTest = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newDocumentIsTest = $this->getCrossIndustryRootObject()->getExchangedDocumentContext()
            ?->getTestIndicator()
            ?->getIndicator();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first document of the document
     *
     * @return bool
     */
    public function firstDocumentNote(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getExchangedDocument()?->getIncludedNote() ?? []
            ),
            'documentnote'
        );
    }

    /**
     * Go to the next document of the document
     *
     * @return bool
     */
    public function nextDocumentNote(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getExchangedDocument()?->getIncludedNote() ?? []
            ),
            'documentnote'
        );
    }

    /**
     * Get a note to the document.
     *
     * @param  null|string $newContent     __BT-22, From BASIC WL__ Free text containing unstructured information that is relevant to the invoice as a whole
     * @param  null|string $newContentCode __BT-X-5, From EXTENDED__ Code to classify the content of the free text of the invoice
     * @param  null|string $newSubjectCode __BT-21, From BASIC WL__ Qualification of the free text for the invoice
     * @return static
     *
     * @param-out null|string $newContent
     * @param-out null|string $newContentCode
     * @param-out null|string $newSubjectCode
     */
    public function getDocumentNote(
        ?string &$newContent,
        ?string &$newContentCode,
        ?string &$newSubjectCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newContent = null;
        $newContentCode = null;
        $newSubjectCode = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<NoteType>
         */
        $documentNotes = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getExchangedDocument()?->getIncludedNote() ?? []);

        /**
         * @var NoteType
         */
        $documentNote = $documentNotes[InvoiceSuitePointerUtils::getValue('documentnote')];

        $newContent = $documentNote->getContent()?->getValue();
        $newContentCode = $this->supportsAtLeastExtended() ? ($documentNote->getContentCode()?->getValue()) : null;
        $newSubjectCode = $documentNote->getSubjectCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first billing period
     *
     * @return bool
     */
    public function firstDocumentBillingPeriod(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getBillingSpecifiedPeriod() ?? []
            ),
            'documentbillingperiod'
        );
    }

    /**
     * Go to the next billing period
     *
     * @return bool
     */
    public function nextDocumentBillingPeriod(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getBillingSpecifiedPeriod() ?? []
            ),
            'documentbillingperiod'
        );
    }

    /**
     * Get the start and/or end date of the billing period
     *
     * @param  null|DateTimeInterface $newStartDate   __BT-73, From BASIC WL__ Start of the billing period
     * @param  null|DateTimeInterface $newEndDate     __BT-74, From BASIC WL__ End of the billing period
     * @param  null|string            $newDescription __BT-X-264, From EXTENDED__ Further information of the billing period (Obsolete)
     * @return static
     *
     * @param-out null|DateTimeInterface $newStartDate
     * @param-out null|DateTimeInterface $newEndDate
     * @param-out null|string            $newDescription
     *
     * @throws ValueError
     */
    public function getDocumentBillingPeriod(
        ?DateTimeInterface &$newStartDate,
        ?DateTimeInterface &$newEndDate,
        ?string &$newDescription,
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newStartDate = null;
        $newEndDate = null;
        $newDescription = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<SpecifiedPeriodType>
         */
        $billingPeriods = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getBillingSpecifiedPeriod() ?? []);

        /**
         * @var SpecifiedPeriodType
         */
        $billingPeriod = $billingPeriods[InvoiceSuitePointerUtils::getValue('documentbillingperiod')];

        $newStartDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $billingPeriod->getStartDateTime()?->getDateTimeString()->getValue(),
            $billingPeriod->getStartDateTime()?->getDateTimeString()->getFormat(),
        );
        $newEndDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $billingPeriod->getEndDateTime()?->getDateTimeString()->getValue(),
            $billingPeriod->getEndDateTime()?->getDateTimeString()->getFormat(),
        );
        $newDescription = $this->supportsAtLeastExtended() ? ($billingPeriod->getDescription()?->getValue()) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first posting reference
     *
     * @return bool
     */
    public function firstDocumentPostingReference(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::limitToOneWhen(
                $this->supportsNotAtLeastExtended(),
                InvoiceSuiteArrayUtils::ensure(
                    $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getReceivableSpecifiedTradeAccountingAccount() ?? []
                )
            ),
            'documentpostingreference'
        );
    }

    /**
     * Go to the next posting reference
     *
     * @return bool
     */
    public function nextDocumentPostingReference(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) { // EXTENDED 0..n OTHER 0..1
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::limitToOneWhen(
                $this->supportsNotAtLeastExtended(),
                InvoiceSuiteArrayUtils::ensure(
                    $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getReceivableSpecifiedTradeAccountingAccount() ?? []
                )
            ),
            'documentpostingreference'
        );
    }

    /**
     * Get a posting reference
     *
     * @param  null|string $newType      __BT-X-290, From EXTENDED__ Type of the posting reference
     * @param  null|string $newAccountId __BT-19, From BASIC WL__ Posting reference of the byuer
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newAccountId
     */
    public function getDocumentPostingReference(
        ?string &$newType,
        ?string &$newAccountId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newAccountId = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAccountingAccountType>
         */
        $documentPostingReferences = InvoiceSuiteArrayUtils::limitToOneWhen(
            $this->supportsNotAtLeastExtended(),
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getReceivableSpecifiedTradeAccountingAccount() ?? []
            )
        );

        /**
         * @var TradeAccountingAccountType
         */
        $documentPostingReference = $documentPostingReferences[InvoiceSuitePointerUtils::getValue('documentpostingreference')];

        $newType = $this->supportsAtLeastExtended() ? ($documentPostingReference->getTypeCode()?->getValue()) : null;
        $newAccountId = $documentPostingReference->getID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first associated seller's order confirmation
     *
     * @return bool
     */
    public function firstDocumentSellerOrderReference(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerOrderReferencedDocument() ?? []
            ),
            'documentsellerorderreference'
        );
    }

    /**
     * Go to the next associated seller's order confirmation
     *
     * @return bool
     */
    public function nextDocumentSellerOrderReference(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerOrderReferencedDocument() ?? []
            ),
            'documentsellerorderreference'
        );
    }

    /**
     * Get the associated seller's order confirmation.
     *
     * @param  null|string            $newReferenceNumber __BT-14, From EN 16931__ Seller's order confirmation number
     * @param  null|DateTimeInterface $newReferenceDate   __BT-X-146, From EXTENDED__ Seller's order confirmation date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     *
     * @throws ValueError
     */
    public function getDocumentSellerOrderReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceDate = null;

        if ($this->supportsNotAtLeastEn16931WithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentSellerOrderReferences = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerOrderReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentSellerOrderReference = $documentSellerOrderReferences[InvoiceSuitePointerUtils::getValue('documentsellerorderreference')];

        $newReferenceNumber = $documentSellerOrderReference->getIssuerAssignedID()?->getValue();
        $newReferenceDate = $this->supportsAtLeastExtended() ? InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentSellerOrderReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue() ?? '',
            $documentSellerOrderReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat() ?? '',
        ) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first associated buyer's order confirmation
     *
     * @return bool
     */
    public function firstDocumentBuyerOrderReference(): bool
    {
        if ($this->supportsNotAtLeastMinimum()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerOrderReferencedDocument() ?? []
            ),
            'documentbuyerorderreference'
        );
    }

    /**
     * Go to the next associated buyer's order confirmation
     *
     * @return bool
     */
    public function nextDocumentBuyerOrderReference(): bool
    {
        if ($this->supportsNotAtLeastMinimum()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerOrderReferencedDocument() ?? []
            ),
            'documentbuyerorderreference'
        );
    }

    /**
     * Get the associated buyer's order confirmation.
     *
     * @param  null|string            $newReferenceNumber __BT-13, From MINIMUM__ Buyers's order number
     * @param  null|DateTimeInterface $newReferenceDate   __BT-X-147, From EXTENDED__ Buyer's order date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     *
     * @throws ValueError
     */
    public function getDocumentBuyerOrderReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceDate = null;

        if ($this->supportsNotAtLeastMinimumWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentBuyerOrderReferences = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerOrderReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentBuyerOrderReference = $documentBuyerOrderReferences[InvoiceSuitePointerUtils::getValue('documentbuyerorderreference')];

        $newReferenceNumber = $documentBuyerOrderReference->getIssuerAssignedID()?->getValue();
        $newReferenceDate = $this->supportsAtLeastExtended() ? InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentBuyerOrderReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue() ?? '',
            $documentBuyerOrderReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat() ?? '',
        ) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first associated quotation
     *
     * @return bool
     */
    public function firstDocumentQuotationReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getQuotationReferencedDocument() ?? []
            ),
            'documentquotationreference'
        );
    }

    /**
     * Go to the next associated quotation
     *
     * @return bool
     */
    public function nextDocumentQuotationReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getQuotationReferencedDocument() ?? []
            ),
            'documentquotationreference'
        );
    }

    /**
     * Get the associated quotation
     *
     * @param  null|string            $newReferenceNumber __BT-X-403, From EXTENDED__ Quotation number
     * @param  null|DateTimeInterface $newReferenceDate   __BT-X-404, From EXTENDED__ Quotation date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     *
     * @throws ValueError
     */
    public function getDocumentQuotationReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceDate = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentQuotationReferences = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getQuotationReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentQuotationReference = $documentQuotationReferences[InvoiceSuitePointerUtils::getValue('documentquotationreference')];

        $newReferenceNumber = $documentQuotationReference->getIssuerAssignedID()?->getValue();
        $newReferenceDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentQuotationReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue() ?? '',
            $documentQuotationReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat() ?? '',
        );

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first associated contract
     *
     * @return bool
     */
    public function firstDocumentContractReference(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getContractReferencedDocument() ?? []
            ),
            'documentcontractreference'
        );
    }

    /**
     * Go to the next associated contract
     *
     * @return bool
     */
    public function nextDocumentContractReference(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getContractReferencedDocument() ?? []
            ),
            'documentcontractreference'
        );
    }

    /**
     * Get the associated contract
     *
     * @param  string                 $newReferenceNumber __BT-12, From BASIC WL__ Contract number
     * @param  null|DateTimeInterface $newReferenceDate   __BT-X-26, From EXTENDED__ Contract date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     *
     * @throws ValueError
     */
    public function getDocumentContractReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceDate = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentContractReferences = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getContractReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentContractReference = $documentContractReferences[InvoiceSuitePointerUtils::getValue('documentcontractreference')];

        $newReferenceNumber = $documentContractReference->getIssuerAssignedID()?->getValue();
        $newReferenceDate = $this->supportsAtLeastExtended() ? InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentContractReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue() ?? '',
            $documentContractReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat() ?? '',
        ) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first additional associated document
     *
     * @return bool
     */
    public function firstDocumentAdditionalReference(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getAdditionalReferencedDocument() ?? []
            ),
            'documentadditionalreference'
        );
    }

    /**
     * Go to the next additional associated document
     *
     * @return bool
     */
    public function nextDocumentAdditionalReference(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getAdditionalReferencedDocument() ?? []
            ),
            'documentadditionalreference'
        );
    }

    /**
     * Get an additional associated document
     *
     * @param  null|string                 $newReferenceNumber        __BT-122, BT-17, BT-18, From EN 16931__ Additional document number
     * @param  null|DateTimeInterface      $newReferenceDate          __BT-X-149, From EXTENDED__ Additional document date
     * @param  null|string                 $newTypeCode               __BT-122-0, BT-17-0, BT-18-0, From EN 16931__ Additional document type code
     * @param  null|string                 $newReferenceTypeCode      __BT-18-1, From EN 16931__ Additional document reference-type code
     * @param  null|string                 $newDescription            __BT-123, From EN 16931__ Additional document description
     * @param  null|InvoiceSuiteAttachment $newInvoiceSuiteAttachment __BT-125, From EN 16931__ Additional document attachment
     * @return static
     *
     * @param-out null|string                 $newReferenceNumber
     * @param-out null|DateTimeInterface      $newReferenceDate
     * @param-out null|string                 $newTypeCode
     * @param-out null|string                 $newReferenceTypeCode
     * @param-out null|string                 $newDescription
     * @param-out null|InvoiceSuiteAttachment $newInvoiceSuiteAttachment
     *
     * @throws InvoiceSuiteInvalidArgumentException
     * @throws ValueError
     */
    public function getDocumentAdditionalReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate,
        ?string &$newTypeCode,
        ?string &$newReferenceTypeCode,
        ?string &$newDescription,
        ?InvoiceSuiteAttachment &$newInvoiceSuiteAttachment
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceDate = null;
        $newTypeCode = null;
        $newReferenceTypeCode = null;
        $newDescription = null;
        $newInvoiceSuiteAttachment = null;

        if ($this->supportsNotAtLeastEn16931WithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentAdditionalReferences = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getAdditionalReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentAdditionalReference = $documentAdditionalReferences[InvoiceSuitePointerUtils::getValue('documentadditionalreference')];

        $newReferenceNumber = $documentAdditionalReference->getIssuerAssignedID()?->getValue();
        $newReferenceDate = $this->supportsAtLeastExtended() ? InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentAdditionalReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue() ?? '',
            $documentAdditionalReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat() ?? '',
        ) : null;
        $newTypeCode = $documentAdditionalReference->getTypeCode()?->getValue();
        $newReferenceTypeCode = $documentAdditionalReference->getReferenceTypeCode()?->getValue();
        $newDescription = $documentAdditionalReference->getName()?->getValue();

        if (!is_null($documentAdditionalReference->getAttachmentBinaryObject())) {
            $newInvoiceSuiteAttachment = InvoiceSuiteAttachment::fromBase64String(
                $documentAdditionalReference->getAttachmentBinaryObject()->getValue(),
                $documentAdditionalReference->getAttachmentBinaryObject()->getFilename()
            );
        }

        if (!is_null($documentAdditionalReference->getURIID())) {
            $newInvoiceSuiteAttachment = InvoiceSuiteAttachment::fromUrl($documentAdditionalReference->getURIID()->getValue() ?? '');
        }

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first additional invoice document (reference to preceding invoice)
     *
     * @return bool
     */
    public function firstDocumentInvoiceReference(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceReferencedDocument() ?? []
            ),
            'documentinvoicereference'
        );
    }

    /**
     * Go to the next additional invoice document (reference to preceding invoice)
     *
     * @return bool
     */
    public function nextDocumentInvoiceReference(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceReferencedDocument() ?? []
            ),
            'documentinvoicereference'
        );
    }

    /**
     * Get an additional invoice document (reference to preceding invoice)
     *
     * @param  null|string            $newReferenceNumber __BT-25, From BASIC WL__ Identification of an invoice previously sent
     * @param  null|DateTimeInterface $newReferenceDate   __BT-26, From BASIC WL__Date of the previous invoice
     * @param  null|string            $newTypeCode        __BT-X-555, From EXTENDED__ Type code of previous invoice
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     * @param-out null|string            $newTypeCode
     *
     * @throws ValueError
     */
    public function getDocumentInvoiceReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate,
        ?string &$newTypeCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceDate = null;
        $newTypeCode = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentInvoiceReferences = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentInvoiceReference = $documentInvoiceReferences[InvoiceSuitePointerUtils::getValue('documentinvoicereference')];

        $newReferenceNumber = $documentInvoiceReference->getIssuerAssignedID()?->getValue();
        $newReferenceDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentInvoiceReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue() ?? '',
            $documentInvoiceReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat() ?? '',
        );
        $newTypeCode = $this->supportsAtLeastExtended() ? ($documentInvoiceReference->getTypeCode()?->getValue()) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first additional project reference
     *
     * @return bool
     */
    public function firstDocumentProjectReference(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSpecifiedProcuringProject() ?? []
            ),
            'documentprojectreference'
        );
    }

    /**
     * Go to the next additional project reference
     *
     * @return bool
     */
    public function nextDocumentProjectReference(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSpecifiedProcuringProject() ?? []
            ),
            'documentprojectreference'
        );
    }

    /**
     * Get an additional project reference
     *
     * @param  null|string $newReferenceNumber __BT-11, From EN 16931__ Project number
     * @param  null|string $newName            __BT-11-0, From EN 16931__ Project name
     * @return static
     *
     * @param-out null|string $newReferenceNumber
     * @param-out null|string $newName
     */
    public function getDocumentProjectReference(
        ?string &$newReferenceNumber,
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newName = null;

        if ($this->supportsNotAtLeastEn16931WithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ProcuringProjectType>
         */
        $documentProjectReferences = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSpecifiedProcuringProject() ?? []);

        /**
         * @var ProcuringProjectType
         */
        $documentProjectReference = $documentProjectReferences[InvoiceSuitePointerUtils::getValue('documentprojectreference')];

        $newReferenceNumber = $documentProjectReference->getID()?->getValue();
        $newName = $documentProjectReference->getName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first additional ultimate customer order reference
     *
     * @return bool
     */
    public function firstDocumentUltimateCustomerOrderReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getUltimateCustomerOrderReferencedDocument() ?? []
            ),
            'documentultimatecustomerorderreference'
        );
    }

    /**
     * Go to the next additional ultimate customer order reference
     *
     * @return bool
     */
    public function nextDocumentUltimateCustomerOrderReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getUltimateCustomerOrderReferencedDocument() ?? []
            ),
            'documentultimatecustomerorderreference'
        );
    }

    /**
     * Get an additional ultimate customer order reference
     *
     * @param  null|string            $newReferenceNumber __BT-X-150, From EXTENDED__
     * @param  null|DateTimeInterface $newReferenceDate   __BT-X-151, From EXTENDED__
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     *
     * @throws ValueError
     */
    public function getDocumentUltimateCustomerOrderReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceDate = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentUltimateCustomerOrderReferences = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getUltimateCustomerOrderReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentUltimateCustomerOrderReference = $documentUltimateCustomerOrderReferences[InvoiceSuitePointerUtils::getValue('documentultimatecustomerorderreference')];

        $newReferenceNumber = $documentUltimateCustomerOrderReference->getIssuerAssignedID()?->getValue();
        $newReferenceDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentUltimateCustomerOrderReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue(),
            $documentUltimateCustomerOrderReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat()
        );

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first additional despatch advice reference
     *
     * @return bool
     */
    public function firstDocumentDespatchAdviceReference(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getDespatchAdviceReferencedDocument() ?? []
            ),
            'documentdespatchadvicereference'
        );
    }

    /**
     * Go to the next additional despatch advice reference
     *
     * @return bool
     */
    public function nextDocumentDespatchAdviceReference(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getDespatchAdviceReferencedDocument() ?? []
            ),
            'documentdespatchadvicereference'
        );
    }

    /**
     * Get an additional despatch advice reference
     *
     * @param  null|string            $newReferenceNumber __BT-16, From BASIC WL__ Shipping notification number
     * @param  null|DateTimeInterface $newReferenceDate   __BT-X-200, From EXTENDED__ Shipping notification date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     *
     * @throws ValueError
     */
    public function getDocumentDespatchAdviceReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceDate = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentDespatchAdviceReferences = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getDespatchAdviceReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentDespatchAdviceReference = $documentDespatchAdviceReferences[InvoiceSuitePointerUtils::getValue('documentdespatchadvicereference')];

        $newReferenceNumber = $documentDespatchAdviceReference->getIssuerAssignedID()?->getValue();
        $newReferenceDate = $this->supportsAtLeastExtended() ? InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentDespatchAdviceReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue(),
            $documentDespatchAdviceReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat()
        ) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first additional Receiving advice reference
     *
     * @return bool
     */
    public function firstDocumentReceivingAdviceReference(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getReceivingAdviceReferencedDocument() ?? []
            ),
            'documentreceivingadvicereference'
        );
    }

    /**
     * Go to the next additional receiving advice reference
     *
     * @return bool
     */
    public function nextDocumentReceivingAdviceReference(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getReceivingAdviceReferencedDocument() ?? []
            ),
            'documentreceivingadvicereference'
        );
    }

    /**
     * Get an additional receiving advice reference
     *
     * @param  null|string            $newReferenceNumber __BT-15, From EN 16931__ Receipt notification number
     * @param  null|DateTimeInterface $newReferenceDate   __BT-X-201, From EXTENDED__ Receipt notification date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     *
     * @throws ValueError
     */
    public function getDocumentReceivingAdviceReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceDate = null;

        if ($this->supportsNotAtLeastEn16931WithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentReceivingAdviceReferences = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getReceivingAdviceReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentReceivingAdviceReference = $documentReceivingAdviceReferences[InvoiceSuitePointerUtils::getValue('documentreceivingadvicereference')];

        $newReferenceNumber = $documentReceivingAdviceReference->getIssuerAssignedID()?->getValue();
        $newReferenceDate = $this->supportsAtLeastExtended() ? InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentReceivingAdviceReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue(),
            $documentReceivingAdviceReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat()
        ) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first additional delivery note reference
     *
     * @return bool
     */
    public function firstDocumentDeliveryNoteReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getDeliveryNoteReferencedDocument() ?? []
            ),
            'documentdeliverynotereference'
        );
    }

    /**
     * Go to the next additional delivery note reference
     *
     * @return bool
     */
    public function nextDocumentDeliveryNoteReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getDeliveryNoteReferencedDocument() ?? []
            ),
            'documentdeliverynotereference'
        );
    }

    /**
     * Get an additional delivery note reference
     *
     * @param  null|string            $newReferenceNumber __BT-X-202, From EXTENDED__ Delivery slip number
     * @param  null|DateTimeInterface $newReferenceDate   __BT-X-203, From EXTENDED__ Delivery slip date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     *
     * @throws ValueError
     */
    public function getDocumentDeliveryNoteReference(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceDate = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentDeliveryNoteReferences = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getDeliveryNoteReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentDeliveryNoteReference = $documentDeliveryNoteReferences[InvoiceSuitePointerUtils::getValue('documentdeliverynotereference')];

        $newReferenceNumber = $documentDeliveryNoteReference->getIssuerAssignedID()?->getValue();
        $newReferenceDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentDeliveryNoteReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue(),
            $documentDeliveryNoteReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat()
        );

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the date of the delivery
     *
     * @param  null|DateTimeInterface $newDate __BT-72, From BASIC WL__ Actual delivery date
     * @return static
     *
     * @param-out null|DateTimeInterface $newDate
     *
     * @throws ValueError
     */
    public function getDocumentSupplyChainEvent(
        ?DateTimeInterface &$newDate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDate = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        $newDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getActualDeliverySupplyChainEvent()?->getOccurrenceDateTime()?->getDateTimeString()?->getValue(),
            $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getActualDeliverySupplyChainEvent()?->getOccurrenceDateTime()?->getDateTimeString()?->getFormat()
        );

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the identifier assigned by the buyer and used for internal routing
     *
     * @param  null|string $newBuyerReference __BT-10, From MINIMUM__ An identifier assigned by the buyer and used for internal routing
     * @return static
     *
     * @param-out null|string $newBuyerReference
     */
    public function getDocumentBuyerReference(
        ?string &$newBuyerReference
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newBuyerReference = null;

        if ($this->supportsNotAtLeastMinimumWithTrace(__METHOD__)) {
            return $this;
        }

        $newBuyerReference = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerReference()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get information on the delivery conditions
     *
     * @param  null|string $newCode __BT-X-145, From EXTENDED__ The code indicating the type of delivery for these commercial delivery terms. To be selected from the entries in the list UNTDID 4053 + INCOTERMS
     * @return static
     *
     * @param-out null|string $newCode
     */
    public function getDocumentDeliveryTerms(
        ?string &$newCode = null
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newCode = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getApplicableTradeDeliveryTerms()?->getDeliveryTypeCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the name of the seller/supplier party
     *
     * @param  null|string $newName __BT-27, From MINIMUM__ The full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    public function getDocumentSellerName(
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newName = null;

        if ($this->supportsNotAtLeastMinimumWithTrace(__METHOD__)) {
            return $this;
        }

        $newName = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the description of the seller/supplier party
     *
     * @param  null|string $newDescription __BT-33, From EN 16931__ Further legal information that is relevant for the seller
     * @return static
     *
     * @param-out null|string $newDescription
     */
    public function getDocumentSellerDescription(
        ?string &$newDescription
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDescription = null;

        if ($this->supportsNotAtLeastEn16931WithTrace(__METHOD__)) {
            return $this;
        }

        $newDescription = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getDescription()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the role code of the Seller trade party.
     *
     * @param  null|string $newRoleCode __BT-X-543, From EXTENDED__ Party role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    public function getDocumentSellerRoleCode(
        ?string &$newRoleCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newRoleCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newRoleCode = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getRoleCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the seller/supplier party
     *
     * @return bool
     */
    public function firstDocumentSellerId(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getID() ?? []
            ),
            'documentsellerid'
        );
    }

    /**
     * Go to the next ID of the seller/supplier party
     *
     * @return bool
     */
    public function nextDocumentSellerId(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getID() ?? []
            ),
            'documentsellerid'
        );
    }

    /**
     * Get the ID of the seller/supplier party
     *
     * @param  null|string $newId __BT-29, From BASIC WL__ An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentSellerId(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentSellerIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getID() ?? []);

        /**
         * @var IDType
         */
        $documentSellerId = $documentSellerIds[InvoiceSuitePointerUtils::getValue('documentsellerid')];

        $newId = $documentSellerId->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the seller/supplier party
     *
     * @return bool
     */
    public function firstDocumentSellerGlobalId(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getGlobalID() ?? []
            ),
            'documentsellerglobalid'
        );
    }

    /**
     * Go to the next ID of the seller/supplier party
     *
     * @return bool
     */
    public function nextDocumentSellerGlobalId(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getGlobalID() ?? []
            ),
            'documentsellerglobalid'
        );
    }

    /**
     * Get the Global ID of the seller/supplier party
     *
     * @param  null|string $newGlobalId     __BT-29-0, From BASIC WL__ A global identifier of the party
     * @param  null|string $newGlobalIdType __BT-29-1, From BASIC WL__ Type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    public function getDocumentSellerGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGlobalId = null;
        $newGlobalIdType = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentSellerGlobalIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getGlobalID() ?? []);

        /**
         * @var IDType
         */
        $documentSellerGlobalId = $documentSellerGlobalIds[InvoiceSuitePointerUtils::getValue('documentsellerglobalid')];

        $newGlobalId = $documentSellerGlobalId->getValue();
        $newGlobalIdType = $documentSellerGlobalId->getSchemeID();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Tax Registration of the seller/supplier party
     *
     * @return bool
     */
    public function firstDocumentSellerTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastMinimum()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentsellertaxregistration'
        );
    }

    /**
     * Go to the next Tax Registration of the seller/supplier party
     *
     * @return bool
     */
    public function nextDocumentSellerTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastMinimum()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentsellertaxregistration'
        );
    }

    /**
     * Get the Tax Registration of the seller/supplier party
     *
     * @param  null|string $newTaxRegistrationType __BT-31-0/BT-32-0, From MINIMUM__ Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   __BT-31/BT-32, From MINIMUM__ Tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    public function getDocumentSellerTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxRegistrationType = null;
        $newTaxRegistrationId = null;

        if ($this->supportsNotAtLeastMinimumWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TaxRegistrationType>
         */
        $documentSellerTaxRegistrations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getSpecifiedTaxRegistration() ?? []);

        /**
         * @var TaxRegistrationType
         */
        $documentSellerTaxRegistration = $documentSellerTaxRegistrations[InvoiceSuitePointerUtils::getValue('documentsellertaxregistration')];

        $newTaxRegistrationType = $documentSellerTaxRegistration->getID()?->getSchemeID();
        $newTaxRegistrationId = $documentSellerTaxRegistration->getID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first address of the seller/supplier party
     *
     * @return bool
     */
    public function firstDocumentSellerAddress(): bool
    {
        if ($this->supportsNotAtLeastMinimum()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentselleraddress'
        );
    }

    /**
     * Go to the next address of the seller/supplier party
     *
     * @return bool
     */
    public function nextDocumentSellerAddress(): bool
    {
        if ($this->supportsNotAtLeastMinimum()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentselleraddress'
        );
    }

    /**
     * Set the address of the seller/supplier party
     *
     * @param  null|string $newAddressLine1 __BT-35, From BASIC WL__ The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 __BT-36, From BASIC WL__ Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 __BT-162, From BASIC WL__ Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     __BT-38, From BASIC WL__ Zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         __BT-37, From BASIC WL__ Name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    __BT-40, From MINIMUM__ Country in which the party's address is located
     * @param  null|string $newSubDivision  __BT-39, From BASIC WL__ Region or federal state in which the party's address is located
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
    public function getDocumentSellerAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newAddressLine1 = null;
        $newAddressLine2 = null;
        $newAddressLine3 = null;
        $newPostcode = null;
        $newCity = null;
        $newCountryId = null;
        $newSubDivision = null;

        if ($this->supportsNotAtLeastMinimumWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAddressType>
         */
        $documentSellerAddresses = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getPostalTradeAddress() ?? []);

        /**
         * @var TradeAddressType
         */
        $documentSellerAddress = $documentSellerAddresses[InvoiceSuitePointerUtils::getValue('documentselleraddress')];

        $newAddressLine1 = $this->supportsAtLeastBasicWl() ? ($documentSellerAddress->getLineOne()?->getValue()) : null;
        $newAddressLine2 = $this->supportsAtLeastBasicWl() ? ($documentSellerAddress->getLineTwo()?->getValue()) : null;
        $newAddressLine3 = $this->supportsAtLeastBasicWl() ? ($documentSellerAddress->getLineThree()?->getValue()) : null;
        $newPostcode = $this->supportsAtLeastBasicWl() ? ($documentSellerAddress->getPostcodeCode()?->getValue()) : null;
        $newCity = $this->supportsAtLeastBasicWl() ? ($documentSellerAddress->getCityName()?->getValue()) : null;
        $newCountryId = $documentSellerAddress->getCountryID()?->getValue();
        $newSubDivision = $this->supportsAtLeastBasicWl() ? ($documentSellerAddress->getCountrySubDivisionName()?->getValue()) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first the legal information of the seller/supplier party
     *
     * @return bool
     */
    public function firstDocumentSellerLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastMinimum()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentsellerlegalorganisation'
        );
    }

    /**
     * Go to the next the legal information of the seller/supplier party
     *
     * @return bool
     */
    public function nextDocumentSellerLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastMinimum()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentsellerlegalorganisation'
        );
    }

    /**
     * Get the legal information of the seller/supplier party
     *
     * @param  null|string $newType __BT-30-1, From MINIMUM__ Type of the identification number of the legal registration of the party
     * @param  null|string $newId   __BT-30, From MINIMUM__ Identification number of the legal registration of the party
     * @param  null|string $newName __BT-28, From BASIC WL__ Name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    public function getDocumentSellerLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newId = null;
        $newName = null;

        if ($this->supportsNotAtLeastMinimumWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<LegalOrganizationType>
         */
        $documentSellerLegalOrganisations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getSpecifiedLegalOrganization() ?? []);

        /**
         * @var LegalOrganizationType
         */
        $documentSellerLegalOrganisation = $documentSellerLegalOrganisations[InvoiceSuitePointerUtils::getValue('documentsellerlegalorganisation')];

        $newType = $documentSellerLegalOrganisation->getID()?->getSchemeID();
        $newId = $documentSellerLegalOrganisation->getID()?->getValue();
        $newName = $this->supportsAtLeastBasicWl() ? ($documentSellerLegalOrganisation->getTradingBusinessName()?->getValue()) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first contact information of the seller/supplier party
     *
     * @return bool
     */
    public function firstDocumentSellerContact(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::limitToOneWhen(
                $this->supportsNotAtLeastExtended(),
                InvoiceSuiteArrayUtils::ensure(
                    $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getDefinedTradeContact() ?? []
                )
            ),
            'documentsellercontact'
        );
    }

    /**
     * Go to the next contact information of the seller/supplier party
     *
     * @return bool
     */
    public function nextDocumentSellerContact(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::limitToOneWhen(
                $this->supportsNotAtLeastExtended(),
                InvoiceSuiteArrayUtils::ensure(
                    $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getDefinedTradeContact() ?? []
                )
            ),
            'documentsellercontact'
        );
    }

    /**
     * Get the contact information of the seller/supplier party
     *
     * @param  null|string $newPersonName     __BT-41, From EN 16931__ Name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName __BT-41-0, From EN 16931__ Name of the department for the contact point
     * @param  null|string $newPhoneNumber    __BT-42, From EN 16931__ Telephone number for the contact point
     * @param  null|string $newFaxNumber      __BT-X-107, From EXTENDED__ Fax number of the contact point
     * @param  null|string $newEmailAddress   __BT-43, From EN 16931__ E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    public function getDocumentSellerContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newPersonName = null;
        $newDepartmentName = null;
        $newPhoneNumber = null;
        $newFaxNumber = null;
        $newEmailAddress = null;

        if ($this->supportsNotAtLeastEn16931WithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeContactType>
         */
        $documentSellerContacts = InvoiceSuiteArrayUtils::limitToOneWhen(
            $this->supportsNotAtLeastExtended(),
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getDefinedTradeContact() ?? []
            )
        );

        /**
         * @var TradeContactType
         */
        $documentSellerContact = $documentSellerContacts[InvoiceSuitePointerUtils::getValue('documentsellercontact')];

        $newPersonName = $documentSellerContact->getPersonName()?->getValue();
        $newDepartmentName = $documentSellerContact->getDepartmentName()?->getValue();
        $newPhoneNumber = $documentSellerContact->getTelephoneUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newFaxNumber = $this->supportsAtLeastExtended() ? ($documentSellerContact->getFaxUniversalCommunication()?->getCompleteNumber()?->getValue()) : null;
        $newEmailAddress = $documentSellerContact->getEmailURIUniversalCommunication()?->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first communication information of the seller/supplier party
     *
     * @return bool
     */
    public function firstDocumentSellerCommunication(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentsellerecommunication'
        );
    }

    /**
     * Go to the next communication information of the seller/supplier party
     *
     * @return bool
     */
    public function nextDocumentSellerCommunication(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentsellerecommunication'
        );
    }

    /**
     * Get communication information of the seller/supplier party
     *
     * @param  null|string $newType __BT-34-1, From BASIC WL__ The type for the party's electronic address
     * @param  null|string $newUri  __BT-34, From BASIC WL__ The party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    public function getDocumentSellerCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newUri = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<UniversalCommunicationType>
         */
        $documentSellerElectronicCommunications = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTradeParty()?->getURIUniversalCommunication() ?? []);

        /**
         * @var UniversalCommunicationType
         */
        $documentSellerElectronicCommunication = $documentSellerElectronicCommunications[InvoiceSuitePointerUtils::getValue('documentsellerecommunication')];

        $newType = $documentSellerElectronicCommunication->getURIID()?->getSchemeID();
        $newUri = $documentSellerElectronicCommunication->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the name of the buyer/customer party
     *
     * @param  null|string $newName __BT-44, From MINIMUM__ The full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    public function getDocumentBuyerName(
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newName = null;

        if ($this->supportsNotAtLeastMinimumWithTrace(__METHOD__)) {
            return $this;
        }

        $newName = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the description of the buyer/customer party
     *
     * @param  null|string $newDescription __BT-X-334, From EXTENDED__ Additional information about the buyer/customer party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    public function getDocumentBuyerDescription(
        ?string &$newDescription
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDescription = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newDescription = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getDescription()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the role code of the Buyer trade party.
     *
     * @param  null|string $newRoleCode __BT-X-544, From EXTENDED__ Party role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    public function getDocumentBuyerRoleCode(
        ?string &$newRoleCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newRoleCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newRoleCode = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getRoleCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the buyer/customer party
     *
     * @return bool
     */
    public function firstDocumentBuyerId(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getID() ?? []
            ),
            'documentbuyerid'
        );
    }

    /**
     * Go to the next ID of the buyer/customer party
     *
     * @return bool
     */
    public function nextDocumentBuyerId(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getID() ?? []
            ),
            'documentbuyerid'
        );
    }

    /**
     * Get the ID of the buyer/customer party
     *
     * @param  null|string $newId __BT-46, From BASIC WL__ An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentBuyerId(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentBuyerIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getID() ?? []);

        /**
         * @var IDType
         */
        $documentBuyerId = $documentBuyerIds[InvoiceSuitePointerUtils::getValue('documentbuyerid')];

        $newId = $documentBuyerId->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the buyer/customer party
     *
     * @return bool
     */
    public function firstDocumentBuyerGlobalId(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getGlobalID() ?? []
            ),
            'documentbuyerglobalid'
        );
    }

    /**
     * Go to the next ID of the buyer/customer party
     *
     * @return bool
     */
    public function nextDocumentBuyerGlobalId(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getGlobalID() ?? []
            ),
            'documentbuyerglobalid'
        );
    }

    /**
     * Get the Global ID of the buyer/customer party
     *
     * @param  null|string $newGlobalId     __BT-46-0, From BASIC WL__ A global identifier of the party
     * @param  null|string $newGlobalIdType __BT-46-1, From BASIC WL__ Type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    public function getDocumentBuyerGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGlobalId = null;
        $newGlobalIdType = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentBuyerGlobalIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getGlobalID() ?? []);

        /**
         * @var IDType
         */
        $documentBuyerGlobalId = $documentBuyerGlobalIds[InvoiceSuitePointerUtils::getValue('documentbuyerglobalid')];

        $newGlobalId = $documentBuyerGlobalId->getValue();
        $newGlobalIdType = $documentBuyerGlobalId->getSchemeID();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Tax Registration of the buyer/customer party
     *
     * @return bool
     */
    public function firstDocumentBuyerTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentbuyertaxregistration'
        );
    }

    /**
     * Go to the next Tax Registration of the buyer/customer party
     *
     * @return bool
     */
    public function nextDocumentBuyerTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentbuyertaxregistration'
        );
    }

    /**
     * Get the Tax Registration of the buyer/customer party
     *
     * @param  null|string $newTaxRegistrationType __BT-48-0, From BASIC WL__ Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   __BT-48, From BASIC WL__ Tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    public function getDocumentBuyerTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxRegistrationType = null;
        $newTaxRegistrationId = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TaxRegistrationType>
         */
        $documentBuyerTaxRegistrations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getSpecifiedTaxRegistration() ?? []);

        /**
         * @var TaxRegistrationType
         */
        $documentBuyerTaxRegistration = $documentBuyerTaxRegistrations[InvoiceSuitePointerUtils::getValue('documentbuyertaxregistration')];

        $newTaxRegistrationType = $documentBuyerTaxRegistration->getID()?->getSchemeID();
        $newTaxRegistrationId = $documentBuyerTaxRegistration->getID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first address of the buyer/customer party
     *
     * @return bool
     */
    public function firstDocumentBuyerAddress(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentbuyeraddress'
        );
    }

    /**
     * Go to the next address of the buyer/customer party
     *
     * @return bool
     */
    public function nextDocumentBuyerAddress(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentbuyeraddress'
        );
    }

    /**
     * Set the address of the buyer/customer party
     *
     * @param  null|string $newAddressLine1 __BT-50, From BASIC WL__ The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 __BT-51, From BASIC WL__ Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 __BT-163, From BASIC WL__ Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     __BT-53, From BASIC WL__ Zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         __BT-52, From BASIC WL__ Name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    __BT-55, From BASIC WL__ Country in which the party's address is located
     * @param  null|string $newSubDivision  __BT-54, From BASIC WL__ Region or federal state in which the party's address is located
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
    public function getDocumentBuyerAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newAddressLine1 = null;
        $newAddressLine2 = null;
        $newAddressLine3 = null;
        $newPostcode = null;
        $newCity = null;
        $newCountryId = null;
        $newSubDivision = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAddressType>
         */
        $documentBuyerAddresses = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getPostalTradeAddress() ?? []);

        /**
         * @var TradeAddressType
         */
        $documentBuyerAddress = $documentBuyerAddresses[InvoiceSuitePointerUtils::getValue('documentbuyeraddress')];

        $newAddressLine1 = $documentBuyerAddress->getLineOne()?->getValue();
        $newAddressLine2 = $documentBuyerAddress->getLineTwo()?->getValue();
        $newAddressLine3 = $documentBuyerAddress->getLineThree()?->getValue();
        $newPostcode = $documentBuyerAddress->getPostcodeCode()?->getValue();
        $newCity = $documentBuyerAddress->getCityName()?->getValue();
        $newCountryId = $documentBuyerAddress->getCountryID()?->getValue();
        $newSubDivision = $documentBuyerAddress->getCountrySubDivisionName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first the legal information of the buyer/customer party
     *
     * @return bool
     */
    public function firstDocumentBuyerLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastMinimum()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentbuyerlegalorganisation'
        );
    }

    /**
     * Go to the next the legal information of the buyer/customer party
     *
     * @return bool
     */
    public function nextDocumentBuyerLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastMinimum()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentbuyerlegalorganisation'
        );
    }

    /**
     * Get the legal information of the buyer/customer party
     *
     * @param  null|string $newType __BT-47-1, From MINIMUM__ Type of the identification number of the legal registration of the party
     * @param  null|string $newId   __BT-47, From MINIMUM__ Identification number of the legal registration of the party
     * @param  null|string $newName __BT-45, From EN 16931__ Name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    public function getDocumentBuyerLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newId = null;
        $newName = null;

        if ($this->supportsNotAtLeastMinimumWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<LegalOrganizationType>
         */
        $documentBuyerLegalOrganisations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getSpecifiedLegalOrganization() ?? []);

        /**
         * @var LegalOrganizationType
         */
        $documentBuyerLegalOrganisation = $documentBuyerLegalOrganisations[InvoiceSuitePointerUtils::getValue('documentbuyerlegalorganisation')];

        $newType = $documentBuyerLegalOrganisation->getID()?->getSchemeID();
        $newId = $documentBuyerLegalOrganisation->getID()?->getValue();
        $newName = $this->supportsAtLeastEn16931() ? ($documentBuyerLegalOrganisation->getTradingBusinessName()?->getValue()) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first contact information of the buyer/customer party
     *
     * @return bool
     */
    public function firstDocumentBuyerContact(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::limitToOneWhen(
                $this->supportsNotAtLeastExtended(),
                InvoiceSuiteArrayUtils::ensure(
                    $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getDefinedTradeContact() ?? []
                )
            ),
            'documentbuyercontact'
        );
    }

    /**
     * Go to the next contact information of the buyer/customer party
     *
     * @return bool
     */
    public function nextDocumentBuyerContact(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::limitToOneWhen(
                $this->supportsNotAtLeastExtended(),
                InvoiceSuiteArrayUtils::ensure(
                    $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getDefinedTradeContact() ?? []
                )
            ),
            'documentbuyercontact'
        );
    }

    /**
     * Get the contact information of the buyer/customer party
     *
     * @param  null|string $newPersonName     __BT-56, From EN 16931__ Name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName __BT-56-0, From EN 16931__ Name of the department for the contact point
     * @param  null|string $newPhoneNumber    __BT-57, From EN 16931__ Telephone number for the contact point
     * @param  null|string $newFaxNumber      __BT-X-115, From EXTENDED__ Fax number of the contact point
     * @param  null|string $newEmailAddress   __BT-58, From EN 16931__ E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    public function getDocumentBuyerContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newPersonName = null;
        $newDepartmentName = null;
        $newPhoneNumber = null;
        $newFaxNumber = null;
        $newEmailAddress = null;

        if ($this->supportsNotAtLeastEn16931WithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeContactType>
         */
        $documentBuyerContacts = InvoiceSuiteArrayUtils::limitToOneWhen(
            $this->supportsNotAtLeastExtended(),
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getDefinedTradeContact() ?? []
            )
        );

        /**
         * @var TradeContactType
         */
        $documentBuyerContact = $documentBuyerContacts[InvoiceSuitePointerUtils::getValue('documentbuyercontact')];

        $newPersonName = $documentBuyerContact->getPersonName()?->getValue();
        $newDepartmentName = $documentBuyerContact->getDepartmentName()?->getValue();
        $newPhoneNumber = $documentBuyerContact->getTelephoneUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newFaxNumber = $this->supportsAtLeastExtended() ? ($documentBuyerContact->getFaxUniversalCommunication()?->getCompleteNumber()?->getValue()) : null;
        $newEmailAddress = $documentBuyerContact->getEmailURIUniversalCommunication()?->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first communication information of the buyer/customer party
     *
     * @return bool
     */
    public function firstDocumentBuyerCommunication(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentbuyerecommunication'
        );
    }

    /**
     * Go to the next communication information of the buyer/customer party
     *
     * @return bool
     */
    public function nextDocumentBuyerCommunication(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentbuyerecommunication'
        );
    }

    /**
     * Get communication information of the buyer/customer party
     *
     * @param  null|string $newType __BT-49-1, From BASIC WL__ The type for the party's electronic address
     * @param  null|string $newUri  __BT-49, From BASIC WL__ The party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    public function getDocumentBuyerCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newUri = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<UniversalCommunicationType>
         */
        $documentBuyerElectronicCommunications = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTradeParty()?->getURIUniversalCommunication() ?? []);

        /**
         * @var UniversalCommunicationType
         */
        $documentBuyerElectronicCommunication = $documentBuyerElectronicCommunications[InvoiceSuitePointerUtils::getValue('documentbuyerecommunication')];

        $newType = $documentBuyerElectronicCommunication->getURIID()?->getSchemeID();
        $newUri = $documentBuyerElectronicCommunication->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the name of the buyer requisitioner party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    public function getDocumentBuyerRequisitionerName(
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newName = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the description of the buyer requisitioner party
     *
     * @param  null|string $newDescription Additional information about the buyer requisitioner party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    public function getDocumentBuyerRequisitionerDescription(
        ?string &$newDescription
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDescription = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the role code of the BuyerRequisitioner trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    public function getDocumentBuyerRequisitionerRoleCode(
        ?string &$newRoleCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newRoleCode = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the buyer requisitioner party
     *
     * @return bool
     */
    public function firstDocumentBuyerRequisitionerId(): bool
    {
        return false;
    }

    /**
     * Go to the next ID of the buyer requisitioner party
     *
     * @return bool
     */
    public function nextDocumentBuyerRequisitionerId(): bool
    {
        return false;
    }

    /**
     * Get the ID of the buyer requisitioner party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentBuyerRequisitionerId(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first global ID of the buyer requisitioner party
     *
     * @return bool
     */
    public function firstDocumentBuyerRequisitionerGlobalId(): bool
    {
        return false;
    }

    /**
     * Go to the next global ID of the buyer requisitioner party
     *
     * @return bool
     */
    public function nextDocumentBuyerRequisitionerGlobalId(): bool
    {
        return false;
    }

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
    public function getDocumentBuyerRequisitionerGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGlobalId = null;
        $newGlobalIdType = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Tax Registration of the buyer requisitioner party
     *
     * @return bool
     */
    public function firstDocumentBuyerRequisitionerTaxRegistration(): bool
    {
        return false;
    }

    /**
     * Go to the next Tax Registration of the buyer requisitioner party
     *
     * @return bool
     */
    public function nextDocumentBuyerRequisitionerTaxRegistration(): bool
    {
        return false;
    }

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
    public function getDocumentBuyerRequisitionerTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxRegistrationType = null;
        $newTaxRegistrationId = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first address of the buyer requisitioner party
     *
     * @return bool
     */
    public function firstDocumentBuyerRequisitionerAddress(): bool
    {
        return false;
    }

    /**
     * Go to the next address of the buyer requisitioner party
     *
     * @return bool
     */
    public function nextDocumentBuyerRequisitionerAddress(): bool
    {
        return false;
    }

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
    public function getDocumentBuyerRequisitionerAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newAddressLine1 = null;
        $newAddressLine2 = null;
        $newAddressLine3 = null;
        $newPostcode = null;
        $newCity = null;
        $newCountryId = null;
        $newSubDivision = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first the legal information of the buyer requisitioner party
     *
     * @return bool
     */
    public function firstDocumentBuyerRequisitionerLegalOrganisation(): bool
    {
        return false;
    }

    /**
     * Go to the next the legal information of the buyer requisitioner party
     *
     * @return bool
     */
    public function nextDocumentBuyerRequisitionerLegalOrganisation(): bool
    {
        return false;
    }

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
    public function getDocumentBuyerRequisitionerLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newId = null;
        $newName = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first contact information of the buyer requisitioner party
     *
     * @return bool
     */
    public function firstDocumentBuyerRequisitionerContact(): bool
    {
        return false;
    }

    /**
     * Go to the next contact information of the buyer requisitioner party
     *
     * @return bool
     */
    public function nextDocumentBuyerRequisitionerContact(): bool
    {
        return false;
    }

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
    public function getDocumentBuyerRequisitionerContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newPersonName = null;
        $newDepartmentName = null;
        $newPhoneNumber = null;
        $newFaxNumber = null;
        $newEmailAddress = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first communication information of the buyer requisitioner party
     *
     * @return bool
     */
    public function firstDocumentBuyerRequisitionerCommunication(): bool
    {
        return false;
    }

    /**
     * Go to the next communication information of the buyer requisitioner party
     *
     * @return bool
     */
    public function nextDocumentBuyerRequisitionerCommunication(): bool
    {
        return false;
    }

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
    public function getDocumentBuyerRequisitionerCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newUri = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the name of the seller's tax representative party
     *
     * @param  null|string $newName __BT-62, From BASIC WL__ The full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    public function getDocumentSellerTaxRepresentativeName(
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newName = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        $newName = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the description of the seller's tax representative party
     *
     * @param  null|string $newDescription Additional information about the seller's tax representative party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    public function getDocumentSellerTaxRepresentativeDescription(
        ?string &$newDescription
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDescription = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the role code of the SellerTaxRepresentative trade party.
     *
     * @param  null|string $newRoleCode __BT-X-547, From EXTENDED__ Party role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    public function getDocumentSellerTaxRepresentativeRoleCode(
        ?string &$newRoleCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newRoleCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newRoleCode = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getRoleCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the seller's tax representative party
     *
     * @return bool
     */
    public function firstDocumentSellerTaxRepresentativeId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getID() ?? []
            ),
            'documentsellertaxrepresentativeid'
        );
    }

    /**
     * Go to the next ID of the seller's tax representative party
     *
     * @return bool
     */
    public function nextDocumentSellerTaxRepresentativeId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getID() ?? []
            ),
            'documentsellertaxrepresentativeid'
        );
    }

    /**
     * Get the ID of the seller's tax representative party
     *
     * @param  null|string $newId __BT-X-116, From EXTENDED__ An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentSellerTaxRepresentativeId(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentSellerTaxRepresentativeIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getID() ?? []);

        /**
         * @var IDType
         */
        $documentSellerTaxRepresentativeId = $documentSellerTaxRepresentativeIds[InvoiceSuitePointerUtils::getValue('documentsellertaxrepresentativeid')];

        $newId = $documentSellerTaxRepresentativeId->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the seller's tax representative party
     *
     * @return bool
     */
    public function firstDocumentSellerTaxRepresentativeGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getGlobalID() ?? []
            ),
            'documentsellertaxrepresentativeglobalid'
        );
    }

    /**
     * Go to the next ID of the seller's tax representative party
     *
     * @return bool
     */
    public function nextDocumentSellerTaxRepresentativeGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getGlobalID() ?? []
            ),
            'documentsellertaxrepresentativeglobalid'
        );
    }

    /**
     * Get the Global ID of the seller's tax representative party
     *
     * @param  null|string $newGlobalId     __BT-X-117, From EXTENDED__ A global identifier of the party
     * @param  null|string $newGlobalIdType __BT-X-117-1, From EXTENDED__ Type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    public function getDocumentSellerTaxRepresentativeGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGlobalId = null;
        $newGlobalIdType = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentSellerTaxRepresentativeGlobalIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getGlobalID() ?? []);

        /**
         * @var IDType
         */
        $documentSellerTaxRepresentativeGlobalId = $documentSellerTaxRepresentativeGlobalIds[InvoiceSuitePointerUtils::getValue('documentsellertaxrepresentativeglobalid')];

        $newGlobalId = $documentSellerTaxRepresentativeGlobalId->getValue();
        $newGlobalIdType = $documentSellerTaxRepresentativeGlobalId->getSchemeID();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Tax Registration of the seller's tax representative party
     *
     * @return bool
     */
    public function firstDocumentSellerTaxRepresentativeTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentsellertaxrepresentativetaxregistration'
        );
    }

    /**
     * Go to the next Tax Registration of the seller's tax representative party
     *
     * @return bool
     */
    public function nextDocumentSellerTaxRepresentativeTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentsellertaxrepresentativetaxregistration'
        );
    }

    /**
     * Get the Tax Registration of the seller's tax representative party
     *
     * @param  null|string $newTaxRegistrationType __BT-63-0, From BASIC WL__ Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   __BT-63, From BASIC WL__ Tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    public function getDocumentSellerTaxRepresentativeTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxRegistrationType = null;
        $newTaxRegistrationId = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TaxRegistrationType>
         */
        $documentSellerTaxRepresentativeTaxRegistrations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getSpecifiedTaxRegistration() ?? []);

        /**
         * @var TaxRegistrationType
         */
        $documentSellerTaxRepresentativeTaxRegistration = $documentSellerTaxRepresentativeTaxRegistrations[InvoiceSuitePointerUtils::getValue('documentsellertaxrepresentativetaxregistration')];

        $newTaxRegistrationType = $documentSellerTaxRepresentativeTaxRegistration->getID()?->getSchemeID();
        $newTaxRegistrationId = $documentSellerTaxRepresentativeTaxRegistration->getID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first address of the seller's tax representative party
     *
     * @return bool
     */
    public function firstDocumentSellerTaxRepresentativeAddress(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentsellertaxrepresentativeaddress'
        );
    }

    /**
     * Go to the next address of the seller's tax representative party
     *
     * @return bool
     */
    public function nextDocumentSellerTaxRepresentativeAddress(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentsellertaxrepresentativeaddress'
        );
    }

    /**
     * Set the address of the seller's tax representative party
     *
     * @param  null|string $newAddressLine1 __BT-64, From BASIC WL__ The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 __BT-65, From BASIC WL__ Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 __BT-164, From BASIC WL__ Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     __BT-67, From BASIC WL__ Zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         __BT-66, From BASIC WL__ Name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    __BT-69, From BASIC WL__ Country in which the party's address is located
     * @param  null|string $newSubDivision  __BT-68, From BASIC WL__ Region or federal state in which the party's address is located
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
    public function getDocumentSellerTaxRepresentativeAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newAddressLine1 = null;
        $newAddressLine2 = null;
        $newAddressLine3 = null;
        $newPostcode = null;
        $newCity = null;
        $newCountryId = null;
        $newSubDivision = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAddressType>
         */
        $documentSellerTaxRepresentativeAddresses = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getPostalTradeAddress() ?? []);

        /**
         * @var TradeAddressType
         */
        $documentSellerTaxRepresentativeAddress = $documentSellerTaxRepresentativeAddresses[InvoiceSuitePointerUtils::getValue('documentsellertaxrepresentativeaddress')];

        $newAddressLine1 = $documentSellerTaxRepresentativeAddress->getLineOne()?->getValue();
        $newAddressLine2 = $documentSellerTaxRepresentativeAddress->getLineTwo()?->getValue();
        $newAddressLine3 = $documentSellerTaxRepresentativeAddress->getLineThree()?->getValue();
        $newPostcode = $documentSellerTaxRepresentativeAddress->getPostcodeCode()?->getValue();
        $newCity = $documentSellerTaxRepresentativeAddress->getCityName()?->getValue();
        $newCountryId = $documentSellerTaxRepresentativeAddress->getCountryID()?->getValue();
        $newSubDivision = $documentSellerTaxRepresentativeAddress->getCountrySubDivisionName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first the legal information of the seller's tax representative party
     *
     * @return bool
     */
    public function firstDocumentSellerTaxRepresentativeLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentsellertaxrepresentativelegalorganisation'
        );
    }

    /**
     * Go to the next the legal information of the seller's tax representative party
     *
     * @return bool
     */
    public function nextDocumentSellerTaxRepresentativeLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentsellertaxrepresentativelegalorganisation'
        );
    }

    /**
     * Get the legal information of the seller's tax representative party
     *
     * @param  null|string $newType __BT-X-118-0, From EXTENDED__ Type of the identification number of the legal registration of the party
     * @param  null|string $newId   __BT-X-118, From EXTENDED__ Identification number of the legal registration of the party
     * @param  null|string $newName __BT-X-119, From EXTENDED__ Name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    public function getDocumentSellerTaxRepresentativeLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newId = null;
        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<LegalOrganizationType>
         */
        $documentSellerTaxRepresentativeLegalOrganisations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getSpecifiedLegalOrganization() ?? []);

        /**
         * @var LegalOrganizationType
         */
        $documentSellerTaxRepresentativeLegalOrganisation = $documentSellerTaxRepresentativeLegalOrganisations[InvoiceSuitePointerUtils::getValue('documentsellertaxrepresentativelegalorganisation')];

        $newType = $documentSellerTaxRepresentativeLegalOrganisation->getID()?->getSchemeID();
        $newId = $documentSellerTaxRepresentativeLegalOrganisation->getID()?->getValue();
        $newName = $documentSellerTaxRepresentativeLegalOrganisation->getTradingBusinessName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first contact information of the seller's tax representative party
     *
     * @return bool
     */
    public function firstDocumentSellerTaxRepresentativeContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentsellertaxrepresentativecontact'
        );
    }

    /**
     * Go to the next contact information of the seller's tax representative party
     *
     * @return bool
     */
    public function nextDocumentSellerTaxRepresentativeContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentsellertaxrepresentativecontact'
        );
    }

    /**
     * Get the contact information of the seller's tax representative party
     *
     * @param  null|string $newPersonName     __BT-X-120, From EXTENDED__ Name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName __BT-X-121, From EXTENDED__ Name of the department for the contact point
     * @param  null|string $newPhoneNumber    __BT-X-122, From EXTENDED__ Telephone number for the contact point
     * @param  null|string $newFaxNumber      __BT-X-123, From EXTENDED__ Fax number of the contact point
     * @param  null|string $newEmailAddress   __BT-X-124, From EXTENDED__ E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    public function getDocumentSellerTaxRepresentativeContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newPersonName = null;
        $newDepartmentName = null;
        $newPhoneNumber = null;
        $newFaxNumber = null;
        $newEmailAddress = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeContactType>
         */
        $documentSellerTaxRepresentativeContacts = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getDefinedTradeContact() ?? []);

        /**
         * @var TradeContactType
         */
        $documentSellerTaxRepresentativeContact = $documentSellerTaxRepresentativeContacts[InvoiceSuitePointerUtils::getValue('documentsellertaxrepresentativecontact')];

        $newPersonName = $documentSellerTaxRepresentativeContact->getPersonName()?->getValue();
        $newDepartmentName = $documentSellerTaxRepresentativeContact->getDepartmentName()?->getValue();
        $newPhoneNumber = $documentSellerTaxRepresentativeContact->getTelephoneUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newFaxNumber = $documentSellerTaxRepresentativeContact->getFaxUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newEmailAddress = $documentSellerTaxRepresentativeContact->getEmailURIUniversalCommunication()?->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first communication information of the seller's tax representative party
     *
     * @return bool
     */
    public function firstDocumentSellerTaxRepresentativeCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentsellertaxrepresentativeecommunication'
        );
    }

    /**
     * Go to the next communication information of the seller's tax representative party
     *
     * @return bool
     */
    public function nextDocumentSellerTaxRepresentativeCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentsellertaxrepresentativeecommunication'
        );
    }

    /**
     * Get communication information of the seller's tax representative party
     *
     * @param  null|string $newType __BT-X-125-0, From EXTENDED__ The type for the party's electronic address
     * @param  null|string $newUri  __BT-X-125, From EXTENDED__ The party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    public function getDocumentSellerTaxRepresentativeCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newUri = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<UniversalCommunicationType>
         */
        $documentSellerTaxRepresentativeElectronicCommunications = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSellerTaxRepresentativeTradeParty()?->getURIUniversalCommunication() ?? []);

        /**
         * @var UniversalCommunicationType
         */
        $documentSellerTaxRepresentativeElectronicCommunication = $documentSellerTaxRepresentativeElectronicCommunications[InvoiceSuitePointerUtils::getValue('documentsellertaxrepresentativeecommunication')];

        $newType = $documentSellerTaxRepresentativeElectronicCommunication->getURIID()?->getSchemeID();
        $newUri = $documentSellerTaxRepresentativeElectronicCommunication->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the name of the buyer's tax representative party
     *
     * @param  null|string $newName __BT-X-362, From EXTENDED__ The full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    public function getDocumentBuyerTaxRepresentativeName(
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newName = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        $newName = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the description of the buyer's tax representative party
     *
     * @param  null|string $newDescription Additional information about the buyer's tax representative party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    public function getDocumentBuyerTaxRepresentativeDescription(
        ?string &$newDescription
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDescription = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the role code of the BuyerTaxRepresentative trade party.
     *
     * @param  null|string $newRoleCode __BT-X-546, From EXTENDED__ Party role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    public function getDocumentBuyerTaxRepresentativeRoleCode(
        ?string &$newRoleCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newRoleCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newRoleCode = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getRoleCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the buyer's tax representative party
     *
     * @return bool
     */
    public function firstDocumentBuyerTaxRepresentativeId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getID() ?? []
            ),
            'documentbuyertaxrepresentativeid'
        );
    }

    /**
     * Go to the next ID of the buyer's tax representative party
     *
     * @return bool
     */
    public function nextDocumentBuyerTaxRepresentativeId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getID() ?? []
            ),
            'documentbuyertaxrepresentativeid'
        );
    }

    /**
     * Get the ID of the buyer's tax representative party
     *
     * @param  null|string $newId __BT-X-364, From EXTENDED__ An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentBuyerTaxRepresentativeId(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentBuyerTaxRepresentativeIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getID() ?? []);

        /**
         * @var IDType
         */
        $documentBuyerTaxRepresentativeId = $documentBuyerTaxRepresentativeIds[InvoiceSuitePointerUtils::getValue('documentbuyertaxrepresentativeid')];

        $newId = $documentBuyerTaxRepresentativeId->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the buyer's tax representative party
     *
     * @return bool
     */
    public function firstDocumentBuyerTaxRepresentativeGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getGlobalID() ?? []
            ),
            'documentbuyertaxrepresentativeglobalid'
        );
    }

    /**
     * Go to the next ID of the buyer's tax representative party
     *
     * @return bool
     */
    public function nextDocumentBuyerTaxRepresentativeGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getGlobalID() ?? []
            ),
            'documentbuyertaxrepresentativeglobalid'
        );
    }

    /**
     * Get the Global ID of the buyer's tax representative party
     *
     * @param  null|string $newGlobalId     __BT-X-365, From EXTENDED__ A global identifier of the party
     * @param  null|string $newGlobalIdType __BT-X-365-0, From EXTENDED__ Type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    public function getDocumentBuyerTaxRepresentativeGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGlobalId = null;
        $newGlobalIdType = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentBuyerTaxRepresentativeGlobalIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getGlobalID() ?? []);

        /**
         * @var IDType
         */
        $documentBuyerTaxRepresentativeGlobalId = $documentBuyerTaxRepresentativeGlobalIds[InvoiceSuitePointerUtils::getValue('documentbuyertaxrepresentativeglobalid')];

        $newGlobalId = $documentBuyerTaxRepresentativeGlobalId->getValue();
        $newGlobalIdType = $documentBuyerTaxRepresentativeGlobalId->getSchemeID();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Tax Registration of the buyer's tax representative party
     *
     * @return bool
     */
    public function firstDocumentBuyerTaxRepresentativeTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentbuyertaxrepresentativetaxregistration'
        );
    }

    /**
     * Go to the next Tax Registration of the buyer's tax representative party
     *
     * @return bool
     */
    public function nextDocumentBuyerTaxRepresentativeTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentbuyertaxrepresentativetaxregistration'
        );
    }

    /**
     * Get the Tax Registration of the buyer's tax representative party
     *
     * @param  null|string $newTaxRegistrationType __BT-367-0, From EXTENDED__ Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   __BT-367, From EXTENDED__ Tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    public function getDocumentBuyerTaxRepresentativeTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxRegistrationType = null;
        $newTaxRegistrationId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TaxRegistrationType>
         */
        $documentBuyerTaxRepresentativeTaxRegistrations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getSpecifiedTaxRegistration() ?? []);

        /**
         * @var TaxRegistrationType
         */
        $documentBuyerTaxRepresentativeTaxRegistration = $documentBuyerTaxRepresentativeTaxRegistrations[InvoiceSuitePointerUtils::getValue('documentbuyertaxrepresentativetaxregistration')];

        $newTaxRegistrationType = $documentBuyerTaxRepresentativeTaxRegistration->getID()?->getSchemeID();
        $newTaxRegistrationId = $documentBuyerTaxRepresentativeTaxRegistration->getID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first address of the buyer's tax representative party
     *
     * @return bool
     */
    public function firstDocumentBuyerTaxRepresentativeAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentbuyertaxrepresentativeaddress'
        );
    }

    /**
     * Go to the next address of the buyer's tax representative party
     *
     * @return bool
     */
    public function nextDocumentBuyerTaxRepresentativeAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentbuyertaxrepresentativeaddress'
        );
    }

    /**
     * Set the address of the buyer's tax representative party
     *
     * @param  null|string $newAddressLine1 __BT-376, From EXTENDED__ The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 __BT-377, From EXTENDED__ Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 __BT-378, From EXTENDED__ Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     __BT-375, From EXTENDED__ Zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         __BT-379, From EXTENDED__ Name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    __BT-380, From EXTENDED__ Country in which the party's address is located
     * @param  null|string $newSubDivision  __BT-381, From EXTENDED__ Region or federal state in which the party's address is located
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
    public function getDocumentBuyerTaxRepresentativeAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newAddressLine1 = null;
        $newAddressLine2 = null;
        $newAddressLine3 = null;
        $newPostcode = null;
        $newCity = null;
        $newCountryId = null;
        $newSubDivision = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAddressType>
         */
        $documentBuyerTaxRepresentativeAddresses = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getPostalTradeAddress() ?? []);

        /**
         * @var TradeAddressType
         */
        $documentBuyerTaxRepresentativeAddress = $documentBuyerTaxRepresentativeAddresses[InvoiceSuitePointerUtils::getValue('documentbuyertaxrepresentativeaddress')];

        $newAddressLine1 = $documentBuyerTaxRepresentativeAddress->getLineOne()?->getValue();
        $newAddressLine2 = $documentBuyerTaxRepresentativeAddress->getLineTwo()?->getValue();
        $newAddressLine3 = $documentBuyerTaxRepresentativeAddress->getLineThree()?->getValue();
        $newPostcode = $documentBuyerTaxRepresentativeAddress->getPostcodeCode()?->getValue();
        $newCity = $documentBuyerTaxRepresentativeAddress->getCityName()?->getValue();
        $newCountryId = $documentBuyerTaxRepresentativeAddress->getCountryID()?->getValue();
        $newSubDivision = $documentBuyerTaxRepresentativeAddress->getCountrySubDivisionName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first the legal information of the buyer's tax representative party
     *
     * @return bool
     */
    public function firstDocumentBuyerTaxRepresentativeLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentbuyertaxrepresentativelegalorganisation'
        );
    }

    /**
     * Go to the next the legal information of the buyer's tax representative party
     *
     * @return bool
     */
    public function nextDocumentBuyerTaxRepresentativeLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentbuyertaxrepresentativelegalorganisation'
        );
    }

    /**
     * Get the legal information of the buyer's tax representative party
     *
     * @param  null|string $newType __BT-X-366-0, From EXTENDED__ Type of the identification number of the legal registration of the party
     * @param  null|string $newId   __BT-X-366, From EXTENDED__ Identification number of the legal registration of the party
     * @param  null|string $newName __BT-X-363, From EXTENDED__ Name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    public function getDocumentBuyerTaxRepresentativeLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newId = null;
        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<LegalOrganizationType>
         */
        $documentBuyerTaxRepresentativeLegalOrganisations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getSpecifiedLegalOrganization() ?? []);

        /**
         * @var LegalOrganizationType
         */
        $documentBuyerTaxRepresentativeLegalOrganisation = $documentBuyerTaxRepresentativeLegalOrganisations[InvoiceSuitePointerUtils::getValue('documentbuyertaxrepresentativelegalorganisation')];

        $newType = $documentBuyerTaxRepresentativeLegalOrganisation->getID()?->getSchemeID();
        $newId = $documentBuyerTaxRepresentativeLegalOrganisation->getID()?->getValue();
        $newName = $documentBuyerTaxRepresentativeLegalOrganisation->getTradingBusinessName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first contact information of the buyer's tax representative party
     *
     * @return bool
     */
    public function firstDocumentBuyerTaxRepresentativeContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentbuyertaxrepresentativecontact'
        );
    }

    /**
     * Go to the next contact information of the buyer's tax representative party
     *
     * @return bool
     */
    public function nextDocumentBuyerTaxRepresentativeContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentbuyertaxrepresentativecontact'
        );
    }

    /**
     * Get the contact information of the buyer's tax representative party
     *
     * @param  null|string $newPersonName     __BT-X-369, From EXTENDED__ Name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName __BT-X-370, From EXTENDED__ Name of the department for the contact point
     * @param  null|string $newPhoneNumber    __BT-X-372, From EXTENDED__ Telephone number for the contact point
     * @param  null|string $newFaxNumber      __BT-X-373, From EXTENDED__ Fax number of the contact point
     * @param  null|string $newEmailAddress   __BT-X-374, From EXTENDED__ E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    public function getDocumentBuyerTaxRepresentativeContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newPersonName = null;
        $newDepartmentName = null;
        $newPhoneNumber = null;
        $newFaxNumber = null;
        $newEmailAddress = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeContactType>
         */
        $documentBuyerTaxRepresentativeContacts = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getDefinedTradeContact() ?? []);

        /**
         * @var TradeContactType
         */
        $documentBuyerTaxRepresentativeContact = $documentBuyerTaxRepresentativeContacts[InvoiceSuitePointerUtils::getValue('documentbuyertaxrepresentativecontact')];

        $newPersonName = $documentBuyerTaxRepresentativeContact->getPersonName()?->getValue();
        $newDepartmentName = $documentBuyerTaxRepresentativeContact->getDepartmentName()?->getValue();
        $newPhoneNumber = $documentBuyerTaxRepresentativeContact->getTelephoneUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newFaxNumber = $documentBuyerTaxRepresentativeContact->getFaxUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newEmailAddress = $documentBuyerTaxRepresentativeContact->getEmailURIUniversalCommunication()?->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first communication information of the buyer's tax representative party
     *
     * @return bool
     */
    public function firstDocumentBuyerTaxRepresentativeCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentbuyertaxrepresentativeecommunication'
        );
    }

    /**
     * Go to the next communication information of the buyer's tax representative party
     *
     * @return bool
     */
    public function nextDocumentBuyerTaxRepresentativeCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentbuyertaxrepresentativeecommunication'
        );
    }

    /**
     * Get communication information of the buyer's tax representative party
     *
     * @param  null|string $newType __BT-X-368-0, From EXTENDED__ The type for the party's electronic address
     * @param  null|string $newUri  __BT-X-368, From EXTENDED__ The party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    public function getDocumentBuyerTaxRepresentativeCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newUri = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<UniversalCommunicationType>
         */
        $documentBuyerTaxRepresentativeElectronicCommunications = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerTaxRepresentativeTradeParty()?->getURIUniversalCommunication() ?? []);

        /**
         * @var UniversalCommunicationType
         */
        $documentBuyerTaxRepresentativeElectronicCommunication = $documentBuyerTaxRepresentativeElectronicCommunications[InvoiceSuitePointerUtils::getValue('documentbuyertaxrepresentativeecommunication')];

        $newType = $documentBuyerTaxRepresentativeElectronicCommunication->getURIID()?->getSchemeID();
        $newUri = $documentBuyerTaxRepresentativeElectronicCommunication->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the name of the sales agent party
     *
     * @param  null|string $newName __BT-X-335, From EXTENDED__ The full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    public function getDocumentSalesAgentName(
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newName = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        $newName = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the description of the sales agent party
     *
     * @param  null|string $newDescription Additional information about the sales agent party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    public function getDocumentSalesAgentDescription(
        ?string &$newDescription
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDescription = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the role code of the SalesAgent trade party.
     *
     * @param  null|string $newRoleCode __BT-X-545, From EXTENDED__ Party role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    public function getDocumentSalesAgentRoleCode(
        ?string &$newRoleCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newRoleCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newRoleCode = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getRoleCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the sales agent party
     *
     * @return bool
     */
    public function firstDocumentSalesAgentId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getID() ?? []
            ),
            'documentsalesagentid'
        );
    }

    /**
     * Go to the next ID of the sales agent party
     *
     * @return bool
     */
    public function nextDocumentSalesAgentId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getID() ?? []
            ),
            'documentsalesagentid'
        );
    }

    /**
     * Get the ID of the sales agent party
     *
     * @param  null|string $newId __BT-X-337, From EXTENDED__ An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentSalesAgentId(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentSalesAgentIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getID() ?? []);

        /**
         * @var IDType
         */
        $documentSalesAgentId = $documentSalesAgentIds[InvoiceSuitePointerUtils::getValue('documentsalesagentid')];

        $newId = $documentSalesAgentId->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the sales agent party
     *
     * @return bool
     */
    public function firstDocumentSalesAgentGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getGlobalID() ?? []
            ),
            'documentsalesagentglobalid'
        );
    }

    /**
     * Go to the next ID of the sales agent party
     *
     * @return bool
     */
    public function nextDocumentSalesAgentGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getGlobalID() ?? []
            ),
            'documentsalesagentglobalid'
        );
    }

    /**
     * Get the Global ID of the sales agent party
     *
     * @param  null|string $newGlobalId     __BT-X-338, From EXTENDED__ A global identifier of the party
     * @param  null|string $newGlobalIdType __BT-X-338-0, From EXTENDED__ Type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    public function getDocumentSalesAgentGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGlobalId = null;
        $newGlobalIdType = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentSalesAgentGlobalIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getGlobalID() ?? []);

        /**
         * @var IDType
         */
        $documentSalesAgentGlobalId = $documentSalesAgentGlobalIds[InvoiceSuitePointerUtils::getValue('documentsalesagentglobalid')];

        $newGlobalId = $documentSalesAgentGlobalId->getValue();
        $newGlobalIdType = $documentSalesAgentGlobalId->getSchemeID();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Tax Registration of the sales agent party
     *
     * @return bool
     */
    public function firstDocumentSalesAgentTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentsalesagenttaxregistration'
        );
    }

    /**
     * Go to the next Tax Registration of the sales agent party
     *
     * @return bool
     */
    public function nextDocumentSalesAgentTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentsalesagenttaxregistration'
        );
    }

    /**
     * Get the Tax Registration of the sales agent party
     *
     * @param  null|string $newTaxRegistrationType __BT-340-0, From EXTENDED__ Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   __BT-340, From EXTENDED__ Tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    public function getDocumentSalesAgentTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxRegistrationType = null;
        $newTaxRegistrationId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TaxRegistrationType>
         */
        $documentSalesAgentTaxRegistrations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getSpecifiedTaxRegistration() ?? []);

        /**
         * @var TaxRegistrationType
         */
        $documentSalesAgentTaxRegistration = $documentSalesAgentTaxRegistrations[InvoiceSuitePointerUtils::getValue('documentsalesagenttaxregistration')];

        $newTaxRegistrationType = $documentSalesAgentTaxRegistration->getID()?->getSchemeID();
        $newTaxRegistrationId = $documentSalesAgentTaxRegistration->getID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first address of the sales agent party
     *
     * @return bool
     */
    public function firstDocumentSalesAgentAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentsalesagentaddress'
        );
    }

    /**
     * Go to the next address of the sales agent party
     *
     * @return bool
     */
    public function nextDocumentSalesAgentAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentsalesagentaddress'
        );
    }

    /**
     * Set the address of the sales agent party
     *
     * @param  null|string $newAddressLine1 __BT-349, From EXTENDED__ The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 __BT-350, From EXTENDED__ Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 __BT-351, From EXTENDED__ Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     __BT-348, From EXTENDED__ Zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         __BT-352, From EXTENDED__ Name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    __BT-353, From EXTENDED__ Country in which the party's address is located
     * @param  null|string $newSubDivision  __BT-354, From EXTENDED__ Region or federal state in which the party's address is located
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
    public function getDocumentSalesAgentAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newAddressLine1 = null;
        $newAddressLine2 = null;
        $newAddressLine3 = null;
        $newPostcode = null;
        $newCity = null;
        $newCountryId = null;
        $newSubDivision = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAddressType>
         */
        $documentSalesAgentAddresses = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getPostalTradeAddress() ?? []);

        /**
         * @var TradeAddressType
         */
        $documentSalesAgentAddress = $documentSalesAgentAddresses[InvoiceSuitePointerUtils::getValue('documentsalesagentaddress')];

        $newAddressLine1 = $documentSalesAgentAddress->getLineOne()?->getValue();
        $newAddressLine2 = $documentSalesAgentAddress->getLineTwo()?->getValue();
        $newAddressLine3 = $documentSalesAgentAddress->getLineThree()?->getValue();
        $newPostcode = $documentSalesAgentAddress->getPostcodeCode()?->getValue();
        $newCity = $documentSalesAgentAddress->getCityName()?->getValue();
        $newCountryId = $documentSalesAgentAddress->getCountryID()?->getValue();
        $newSubDivision = $documentSalesAgentAddress->getCountrySubDivisionName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first the legal information of the sales agent party
     *
     * @return bool
     */
    public function firstDocumentSalesAgentLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentsalesagentlegalorganisation'
        );
    }

    /**
     * Go to the next the legal information of the sales agent party
     *
     * @return bool
     */
    public function nextDocumentSalesAgentLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentsalesagentlegalorganisation'
        );
    }

    /**
     * Get the legal information of the sales agent party
     *
     * @param  null|string $newType __BT-X-339-0, From EXTENDED__ Type of the identification number of the legal registration of the party
     * @param  null|string $newId   __BT-X-339, From EXTENDED__ Identification number of the legal registration of the party
     * @param  null|string $newName __BT-X-336, From EXTENDED__ Name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    public function getDocumentSalesAgentLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newId = null;
        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<LegalOrganizationType>
         */
        $documentSalesAgentLegalOrganisations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getSpecifiedLegalOrganization() ?? []);

        /**
         * @var LegalOrganizationType
         */
        $documentSalesAgentLegalOrganisation = $documentSalesAgentLegalOrganisations[InvoiceSuitePointerUtils::getValue('documentsalesagentlegalorganisation')];

        $newType = $documentSalesAgentLegalOrganisation->getID()?->getSchemeID();
        $newId = $documentSalesAgentLegalOrganisation->getID()?->getValue();
        $newName = $documentSalesAgentLegalOrganisation->getTradingBusinessName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first contact information of the sales agent party
     *
     * @return bool
     */
    public function firstDocumentSalesAgentContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentsalesagentcontact'
        );
    }

    /**
     * Go to the next contact information of the sales agent party
     *
     * @return bool
     */
    public function nextDocumentSalesAgentContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentsalesagentcontact'
        );
    }

    /**
     * Get the contact information of the sales agent party
     *
     * @param  null|string $newPersonName     __BT-X-342, From EXTENDED__ Name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName __BT-X-343, From EXTENDED__ Name of the department for the contact point
     * @param  null|string $newPhoneNumber    __BT-X-344, From EXTENDED__ Telephone number for the contact point
     * @param  null|string $newFaxNumber      __BT-X-345, From EXTENDED__ Fax number of the contact point
     * @param  null|string $newEmailAddress   __BT-X-346, From EXTENDED__ E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    public function getDocumentSalesAgentContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newPersonName = null;
        $newDepartmentName = null;
        $newPhoneNumber = null;
        $newFaxNumber = null;
        $newEmailAddress = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeContactType>
         */
        $documentSalesAgentContacts = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getDefinedTradeContact() ?? []);

        /**
         * @var TradeContactType
         */
        $documentSalesAgentContact = $documentSalesAgentContacts[InvoiceSuitePointerUtils::getValue('documentsalesagentcontact')];

        $newPersonName = $documentSalesAgentContact->getPersonName()?->getValue();
        $newDepartmentName = $documentSalesAgentContact->getDepartmentName()?->getValue();
        $newPhoneNumber = $documentSalesAgentContact->getTelephoneUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newFaxNumber = $documentSalesAgentContact->getFaxUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newEmailAddress = $documentSalesAgentContact->getEmailURIUniversalCommunication()?->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first communication information of the sales agent party
     *
     * @return bool
     */
    public function firstDocumentSalesAgentCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentsalesagentcommunication'
        );
    }

    /**
     * Go to the next communication information of the sales agent party
     *
     * @return bool
     */
    public function nextDocumentSalesAgentCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentsalesagentcommunication'
        );
    }

    /**
     * Get communication information of the sales agent party
     *
     * @param  null|string $newType __BT-X-341-0, From EXTENDED__ The type for the party's electronic address
     * @param  null|string $newUri  __BT-X-341, From EXTENDED__ The party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    public function getDocumentSalesAgentCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newUri = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<UniversalCommunicationType>
         */
        $documentsalesagentlectronicCommunications = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getSalesAgentTradeParty()?->getURIUniversalCommunication() ?? []);

        /**
         * @var UniversalCommunicationType
         */
        $documentsalesagentlectronicCommunication = $documentsalesagentlectronicCommunications[InvoiceSuitePointerUtils::getValue('documentsalesagentcommunication')];

        $newType = $documentsalesagentlectronicCommunication->getURIID()?->getSchemeID();
        $newUri = $documentsalesagentlectronicCommunication->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the name of the buyer agent party
     *
     * @param  null|string $newName __BT-X-406, From EXTENDED__ The full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    public function getDocumentBuyerAgentName(
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newName = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        $newName = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the description of the buyer agent party
     *
     * @param  null|string $newDescription Additional information about the buyer agent party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    public function getDocumentBuyerAgentDescription(
        ?string &$newDescription
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDescription = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the role code of the BuyerAgent trade party.
     *
     * @param  null|string $newRoleCode __BT-X-549, From EXTENDED__ Party role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    public function getDocumentBuyerAgentRoleCode(
        ?string &$newRoleCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newRoleCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newRoleCode = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getRoleCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the buyer agent party
     *
     * @return bool
     */
    public function firstDocumentBuyerAgentId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getID() ?? []
            ),
            'documentbuyeragentid'
        );
    }

    /**
     * Go to the next ID of the buyer agent party
     *
     * @return bool
     */
    public function nextDocumentBuyerAgentId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getID() ?? []
            ),
            'documentbuyeragentid'
        );
    }

    /**
     * Get the ID of the buyer agent party
     *
     * @param  null|string $newId __BT-X-408, From EXTENDED__ An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentBuyerAgentId(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentBuyerAgentIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getID() ?? []);

        /**
         * @var IDType
         */
        $documentBuyerAgentId = $documentBuyerAgentIds[InvoiceSuitePointerUtils::getValue('documentbuyeragentid')];

        $newId = $documentBuyerAgentId->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the buyer agent party
     *
     * @return bool
     */
    public function firstDocumentBuyerAgentGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getGlobalID() ?? []
            ),
            'documentbuyeragentglobalid'
        );
    }

    /**
     * Go to the next ID of the buyer agent party
     *
     * @return bool
     */
    public function nextDocumentBuyerAgentGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getGlobalID() ?? []
            ),
            'documentbuyeragentglobalid'
        );
    }

    /**
     * Get the Global ID of the buyer agent party
     *
     * @param  null|string $newGlobalId     __BT-X-409, From EXTENDED__ A global identifier of the party
     * @param  null|string $newGlobalIdType __BT-X-409-0, From EXTENDED__ Type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    public function getDocumentBuyerAgentGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGlobalId = null;
        $newGlobalIdType = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentBuyerAgentGlobalIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getGlobalID() ?? []);

        /**
         * @var IDType
         */
        $documentBuyerAgentGlobalId = $documentBuyerAgentGlobalIds[InvoiceSuitePointerUtils::getValue('documentbuyeragentglobalid')];

        $newGlobalId = $documentBuyerAgentGlobalId->getValue();
        $newGlobalIdType = $documentBuyerAgentGlobalId->getSchemeID();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Tax Registration of the buyer agent party
     *
     * @return bool
     */
    public function firstDocumentBuyerAgentTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentbuyeragenttaxregistration'
        );
    }

    /**
     * Go to the next Tax Registration of the buyer agent party
     *
     * @return bool
     */
    public function nextDocumentBuyerAgentTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentbuyeragenttaxregistration'
        );
    }

    /**
     * Get the Tax Registration of the buyer agent party
     *
     * @param  null|string $newTaxRegistrationType __BT-X-411-0, From EXTENDED__ Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   __BT-X-411, From EXTENDED__ Tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    public function getDocumentBuyerAgentTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxRegistrationType = null;
        $newTaxRegistrationId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TaxRegistrationType>
         */
        $documentBuyerAgentTaxRegistrations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getSpecifiedTaxRegistration() ?? []);

        /**
         * @var TaxRegistrationType
         */
        $documentBuyerAgentTaxRegistration = $documentBuyerAgentTaxRegistrations[InvoiceSuitePointerUtils::getValue('documentbuyeragenttaxregistration')];

        $newTaxRegistrationType = $documentBuyerAgentTaxRegistration->getID()?->getSchemeID();
        $newTaxRegistrationId = $documentBuyerAgentTaxRegistration->getID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first address of the buyer agent party
     *
     * @return bool
     */
    public function firstDocumentBuyerAgentAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentbuyeragentaddress'
        );
    }

    /**
     * Go to the next address of the buyer agent party
     *
     * @return bool
     */
    public function nextDocumentBuyerAgentAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentbuyeragentaddress'
        );
    }

    /**
     * Set the address of the buyer agent party
     *
     * @param  null|string $newAddressLine1 __BT-X-420, From EXTENDED__ The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 __BT-X-421, From EXTENDED__ Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 __BT-X-422, From EXTENDED__ Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     __BT-X-419, From EXTENDED__ Zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         __BT-X-423, From EXTENDED__ Name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    __BT-X-424, From EXTENDED__ Country in which the party's address is located
     * @param  null|string $newSubDivision  __BT-X-425, From EXTENDED__ Region or federal state in which the party's address is located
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
    public function getDocumentBuyerAgentAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newAddressLine1 = null;
        $newAddressLine2 = null;
        $newAddressLine3 = null;
        $newPostcode = null;
        $newCity = null;
        $newCountryId = null;
        $newSubDivision = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAddressType>
         */
        $documentBuyerAgentAddresses = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getPostalTradeAddress() ?? []);

        /**
         * @var TradeAddressType
         */
        $documentBuyerAgentAddress = $documentBuyerAgentAddresses[InvoiceSuitePointerUtils::getValue('documentbuyeragentaddress')];

        $newAddressLine1 = $documentBuyerAgentAddress->getLineOne()?->getValue();
        $newAddressLine2 = $documentBuyerAgentAddress->getLineTwo()?->getValue();
        $newAddressLine3 = $documentBuyerAgentAddress->getLineThree()?->getValue();
        $newPostcode = $documentBuyerAgentAddress->getPostcodeCode()?->getValue();
        $newCity = $documentBuyerAgentAddress->getCityName()?->getValue();
        $newCountryId = $documentBuyerAgentAddress->getCountryID()?->getValue();
        $newSubDivision = $documentBuyerAgentAddress->getCountrySubDivisionName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first the legal information of the buyer agent party
     *
     * @return bool
     */
    public function firstDocumentBuyerAgentLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentbuyeragentlegalorganisation'
        );
    }

    /**
     * Go to the next the legal information of the buyer agent party
     *
     * @return bool
     */
    public function nextDocumentBuyerAgentLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentbuyeragentlegalorganisation'
        );
    }

    /**
     * Get the legal information of the buyer agent party
     *
     * @param  null|string $newType __BT-X-410-0, From EXTENDED__ Type of the identification number of the legal registration of the party
     * @param  null|string $newId   __BT-X-410, From EXTENDED__ Identification number of the legal registration of the party
     * @param  null|string $newName __BT-X-407, From EXTENDED__ Name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    public function getDocumentBuyerAgentLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newId = null;
        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<LegalOrganizationType>
         */
        $documentBuyerAgentLegalOrganisations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getSpecifiedLegalOrganization() ?? []);

        /**
         * @var LegalOrganizationType
         */
        $documentBuyerAgentLegalOrganisation = $documentBuyerAgentLegalOrganisations[InvoiceSuitePointerUtils::getValue('documentbuyeragentlegalorganisation')];

        $newType = $documentBuyerAgentLegalOrganisation->getID()?->getSchemeID();
        $newId = $documentBuyerAgentLegalOrganisation->getID()?->getValue();
        $newName = $documentBuyerAgentLegalOrganisation->getTradingBusinessName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first contact information of the buyer agent party
     *
     * @return bool
     */
    public function firstDocumentBuyerAgentContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentbuyeragentcontact'
        );
    }

    /**
     * Go to the next contact information of the buyer agent party
     *
     * @return bool
     */
    public function nextDocumentBuyerAgentContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentbuyeragentcontact'
        );
    }

    /**
     * Get the contact information of the buyer agent party
     *
     * @param  null|string $newPersonName     __BT-X-413, From EXTENDED__ Name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName __BT-X-414, From EXTENDED__ Name of the department for the contact point
     * @param  null|string $newPhoneNumber    __BT-X-416, From EXTENDED__ Telephone number for the contact point
     * @param  null|string $newFaxNumber      __BT-X-417, From EXTENDED__ Fax number of the contact point
     * @param  null|string $newEmailAddress   __BT-X-418, From EXTENDED__ E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    public function getDocumentBuyerAgentContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newPersonName = null;
        $newDepartmentName = null;
        $newPhoneNumber = null;
        $newFaxNumber = null;
        $newEmailAddress = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeContactType>
         */
        $documentBuyerAgentContacts = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getDefinedTradeContact() ?? []);

        /**
         * @var TradeContactType
         */
        $documentBuyerAgentContact = $documentBuyerAgentContacts[InvoiceSuitePointerUtils::getValue('documentbuyeragentcontact')];

        $newPersonName = $documentBuyerAgentContact->getPersonName()?->getValue();
        $newDepartmentName = $documentBuyerAgentContact->getDepartmentName()?->getValue();
        $newPhoneNumber = $documentBuyerAgentContact->getTelephoneUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newFaxNumber = $documentBuyerAgentContact->getFaxUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newEmailAddress = $documentBuyerAgentContact->getEmailURIUniversalCommunication()?->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first communication information of the buyer agent party
     *
     * @return bool
     */
    public function firstDocumentBuyerAgentCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentbuyeragentcommunication'
        );
    }

    /**
     * Go to the next communication information of the buyer agent party
     *
     * @return bool
     */
    public function nextDocumentBuyerAgentCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentbuyeragentcommunication'
        );
    }

    /**
     * Get communication information of the buyer agent party
     *
     * @param  null|string $newType __BT-X-412-0, From EXTENDED__ The type for the party's electronic address
     * @param  null|string $newUri  __BT-X-412, From EXTENDED__ The party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    public function getDocumentBuyerAgentCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newUri = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<UniversalCommunicationType>
         */
        $documentBuyerAgentElectronicCommunications = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getBuyerAgentTradeParty()?->getURIUniversalCommunication() ?? []);

        /**
         * @var UniversalCommunicationType
         */
        $documentBuyerAgentElectronicCommunication = $documentBuyerAgentElectronicCommunications[InvoiceSuitePointerUtils::getValue('documentbuyeragentcommunication')];

        $newType = $documentBuyerAgentElectronicCommunication->getURIID()?->getSchemeID();
        $newUri = $documentBuyerAgentElectronicCommunication->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the name of the product end-user party
     *
     * @param  null|string $newName __BT-X-128, From EXTENDED__ The full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    public function getDocumentProductEndUserName(
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newName = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the description of the product end user party
     *
     * @param  null|string $newDescription Additional information about the product end user party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    public function getDocumentProductEndUserDescription(
        ?string &$newDescription
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDescription = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the role code of the ProductEndUser trade party.
     *
     * @param  null|string $newRoleCode __BT-X-548, From EXTENDED__ Party role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    public function getDocumentProductEndUserRoleCode(
        ?string &$newRoleCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newRoleCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newRoleCode = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getRoleCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the product end-user party
     *
     * @return bool
     */
    public function firstDocumentProductEndUserId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getID() ?? []
            ),
            'documentproductenduserid'
        );
    }

    /**
     * Go to the next ID of the product end-user party
     *
     * @return bool
     */
    public function nextDocumentProductEndUserId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getID() ?? []
            ),
            'documentproductenduserid'
        );
    }

    /**
     * Get the ID of the product end-user party
     *
     * @param  null|string $newId __BT-X-126, From EXTENDED__ An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentProductEndUserId(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentProductEndUserIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getID() ?? []);

        /**
         * @var IDType
         */
        $documentProductEndUserId = $documentProductEndUserIds[InvoiceSuitePointerUtils::getValue('documentproductenduserid')];

        $newId = $documentProductEndUserId->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the product end-user party
     *
     * @return bool
     */
    public function firstDocumentProductEndUserGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getGlobalID() ?? []
            ),
            'documentproductenduserglobalid'
        );
    }

    /**
     * Go to the next ID of the product end-user party
     *
     * @return bool
     */
    public function nextDocumentProductEndUserGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getGlobalID() ?? []
            ),
            'documentproductenduserglobalid'
        );
    }

    /**
     * Get the Global ID of the product end-user party
     *
     * @param  null|string $newGlobalId     __BT-X-127, From EXTENDED__ A global identifier of the party
     * @param  null|string $newGlobalIdType __BT-X-127-0, From EXTENDED__ Type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    public function getDocumentProductEndUserGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGlobalId = null;
        $newGlobalIdType = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentProductEndUserGlobalIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getGlobalID() ?? []);

        /**
         * @var IDType
         */
        $documentProductEndUserGlobalId = $documentProductEndUserGlobalIds[InvoiceSuitePointerUtils::getValue('documentproductenduserglobalid')];

        $newGlobalId = $documentProductEndUserGlobalId->getValue();
        $newGlobalIdType = $documentProductEndUserGlobalId->getSchemeID();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Tax Registration of the product end-user party
     *
     * @return bool
     */
    public function firstDocumentProductEndUserTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentproductendusertaxregistration'
        );
    }

    /**
     * Go to the next Tax Registration of the product end-user party
     *
     * @return bool
     */
    public function nextDocumentProductEndUserTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentproductendusertaxregistration'
        );
    }

    /**
     * Get the Tax Registration of the product end-user party
     *
     * @param  null|string $newTaxRegistrationType __BT-, From __ Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   __BT-, From __ Tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    public function getDocumentProductEndUserTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxRegistrationType = null;
        $newTaxRegistrationId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TaxRegistrationType>
         */
        $documentProductEndUserTaxRegistrations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getSpecifiedTaxRegistration() ?? []);

        /**
         * @var TaxRegistrationType
         */
        $documentProductEndUserTaxRegistration = $documentProductEndUserTaxRegistrations[InvoiceSuitePointerUtils::getValue('documentproductendusertaxregistration')];

        $newTaxRegistrationType = $documentProductEndUserTaxRegistration->getID()?->getSchemeID();
        $newTaxRegistrationId = $documentProductEndUserTaxRegistration->getID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first address of the product end-user party
     *
     * @return bool
     */
    public function firstDocumentProductEndUserAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentproductenduseraddress'
        );
    }

    /**
     * Go to the next address of the product end-user party
     *
     * @return bool
     */
    public function nextDocumentProductEndUserAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentproductenduseraddress'
        );
    }

    /**
     * Set the address of the product end-user party
     *
     * @param  null|string $newAddressLine1 __BT-X-397, From EXTENDED__ The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 __BT-X-398, From EXTENDED__ Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 __BT-X-399, From EXTENDED__ Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     __BT-X-396, From EXTENDED__ Zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         __BT-X-400, From EXTENDED__ Name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    __BT-X-401, From EXTENDED__ Country in which the party's address is located
     * @param  null|string $newSubDivision  __BT-X-402, From EXTENDED__ Region or federal state in which the party's address is located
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
    public function getDocumentProductEndUserAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newAddressLine1 = null;
        $newAddressLine2 = null;
        $newAddressLine3 = null;
        $newPostcode = null;
        $newCity = null;
        $newCountryId = null;
        $newSubDivision = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAddressType>
         */
        $documentProductEndUserAddresses = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getPostalTradeAddress() ?? []);

        /**
         * @var TradeAddressType
         */
        $documentProductEndUserAddress = $documentProductEndUserAddresses[InvoiceSuitePointerUtils::getValue('documentproductenduseraddress')];

        $newAddressLine1 = $documentProductEndUserAddress->getLineOne()?->getValue();
        $newAddressLine2 = $documentProductEndUserAddress->getLineTwo()?->getValue();
        $newAddressLine3 = $documentProductEndUserAddress->getLineThree()?->getValue();
        $newPostcode = $documentProductEndUserAddress->getPostcodeCode()?->getValue();
        $newCity = $documentProductEndUserAddress->getCityName()?->getValue();
        $newCountryId = $documentProductEndUserAddress->getCountryID()?->getValue();
        $newSubDivision = $documentProductEndUserAddress->getCountrySubDivisionName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first the legal information of the product end-user party
     *
     * @return bool
     */
    public function firstDocumentProductEndUserLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentproductenduserlegalorganisation'
        );
    }

    /**
     * Go to the next the legal information of the product end-user party
     *
     * @return bool
     */
    public function nextDocumentProductEndUserLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentproductenduserlegalorganisation'
        );
    }

    /**
     * Get the legal information of the product end-user party
     *
     * @param  null|string $newType __BT-X-129-0, From EXTENDED__ Type of the identification number of the legal registration of the party
     * @param  null|string $newId   __BT-X-129, From EXTENDED__ Identification number of the legal registration of the party
     * @param  null|string $newName __BT-X-130, From EXTENDED__ Name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    public function getDocumentProductEndUserLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newId = null;
        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<LegalOrganizationType>
         */
        $documentProductEndUserLegalOrganisations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getSpecifiedLegalOrganization() ?? []);

        /**
         * @var LegalOrganizationType
         */
        $documentProductEndUserLegalOrganisation = $documentProductEndUserLegalOrganisations[InvoiceSuitePointerUtils::getValue('documentproductenduserlegalorganisation')];

        $newType = $documentProductEndUserLegalOrganisation->getID()?->getSchemeID();
        $newId = $documentProductEndUserLegalOrganisation->getID()?->getValue();
        $newName = $documentProductEndUserLegalOrganisation->getTradingBusinessName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first contact information of the product end-user party
     *
     * @return bool
     */
    public function firstDocumentProductEndUserContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentproductendusercontact'
        );
    }

    /**
     * Go to the next contact information of the product end-user party
     *
     * @return bool
     */
    public function nextDocumentProductEndUserContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentproductendusercontact'
        );
    }

    /**
     * Get the contact information of the product end-user party
     *
     * @param  null|string $newPersonName     __BT-X-131, From EXTENDED__ Name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName __BT-X-132, From EXTENDED__ Name of the department for the contact point
     * @param  null|string $newPhoneNumber    __BT-X-133, From EXTENDED__ Telephone number for the contact point
     * @param  null|string $newFaxNumber      __BT-X-134, From EXTENDED__ Fax number of the contact point
     * @param  null|string $newEmailAddress   __BT-X-135, From EXTENDED__ E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    public function getDocumentProductEndUserContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newPersonName = null;
        $newDepartmentName = null;
        $newPhoneNumber = null;
        $newFaxNumber = null;
        $newEmailAddress = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeContactType>
         */
        $documentProductEndUserContacts = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getDefinedTradeContact() ?? []);

        /**
         * @var TradeContactType
         */
        $documentProductEndUserContact = $documentProductEndUserContacts[InvoiceSuitePointerUtils::getValue('documentproductendusercontact')];

        $newPersonName = $documentProductEndUserContact->getPersonName()?->getValue();
        $newDepartmentName = $documentProductEndUserContact->getDepartmentName()?->getValue();
        $newPhoneNumber = $documentProductEndUserContact->getTelephoneUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newFaxNumber = $documentProductEndUserContact->getFaxUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newEmailAddress = $documentProductEndUserContact->getEmailURIUniversalCommunication()?->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first communication information of the product end-user party
     *
     * @return bool
     */
    public function firstDocumentProductEndUserCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentproductenduserecommunication'
        );
    }

    /**
     * Go to the next communication information of the product end-user party
     *
     * @return bool
     */
    public function nextDocumentProductEndUserCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentproductenduserecommunication'
        );
    }

    /**
     * Get communication information of the product end-user party
     *
     * @param  null|string $newType __BT-X-143-0, From EXTENDED__ The type for the party's electronic address
     * @param  null|string $newUri  __BT-X-143, From EXTENDED__ The party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    public function getDocumentProductEndUserCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newUri = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<UniversalCommunicationType>
         */
        $documentProductEndUserElectronicCommunications = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeAgreement()?->getProductEndUserTradeParty()?->getURIUniversalCommunication() ?? []);

        /**
         * @var UniversalCommunicationType
         */
        $documentProductEndUserElectronicCommunication = $documentProductEndUserElectronicCommunications[InvoiceSuitePointerUtils::getValue('documentproductenduserecommunication')];

        $newType = $documentProductEndUserElectronicCommunication->getURIID()?->getSchemeID();
        $newUri = $documentProductEndUserElectronicCommunication->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the name of the Ship-To party
     *
     * @param  null|string $newName __BT-70, From BASIC WL__ The full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    public function getDocumentShipToName(
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newName = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        $newName = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the description of the ship-to party
     *
     * @param  null|string $newDescription Additional information about the ship-to party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    public function getDocumentShipToDescription(
        ?string &$newDescription
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDescription = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the role code of the ShipTo trade party.
     *
     * @param  null|string $newRoleCode __BT-X-550, From EXTENDED__ Party role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    public function getDocumentShipToRoleCode(
        ?string &$newRoleCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newRoleCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newRoleCode = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getRoleCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the Ship-To party
     *
     * @return bool
     */
    public function firstDocumentShipToId(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getID() ?? []
            ),
            'documentshiptoid'
        );
    }

    /**
     * Go to the next ID of the Ship-To party
     *
     * @return bool
     */
    public function nextDocumentShipToId(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getID() ?? []
            ),
            'documentshiptoid'
        );
    }

    /**
     * Get the ID of the Ship-To party
     *
     * @param  null|string $newId __BT-71, From BASIC WL__ An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentShipToId(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentShipToIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getID() ?? []);

        /**
         * @var IDType
         */
        $documentShipToId = $documentShipToIds[InvoiceSuitePointerUtils::getValue('documentshiptoid')];

        $newId = $documentShipToId->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the Ship-To party
     *
     * @return bool
     */
    public function firstDocumentShipToGlobalId(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getGlobalID() ?? []
            ),
            'documentshiptoglobalid'
        );
    }

    /**
     * Go to the next ID of the Ship-To party
     *
     * @return bool
     */
    public function nextDocumentShipToGlobalId(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getGlobalID() ?? []
            ),
            'documentshiptoglobalid'
        );
    }

    /**
     * Get the Global ID of the Ship-To party
     *
     * @param  null|string $newGlobalId     __BT-71-0, From BASIC WL__ A global identifier of the party
     * @param  null|string $newGlobalIdType __BT-71-1, From BASIC WL__ Type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    public function getDocumentShipToGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGlobalId = null;
        $newGlobalIdType = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentShipToGlobalIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getGlobalID() ?? []);

        /**
         * @var IDType
         */
        $documentShipToGlobalId = $documentShipToGlobalIds[InvoiceSuitePointerUtils::getValue('documentshiptoglobalid')];

        $newGlobalId = $documentShipToGlobalId->getValue();
        $newGlobalIdType = $documentShipToGlobalId->getSchemeID();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Tax Registration of the Ship-To party
     *
     * @return bool
     */
    public function firstDocumentShipToTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentshiptotaxregistration'
        );
    }

    /**
     * Go to the next Tax Registration of the Ship-To party
     *
     * @return bool
     */
    public function nextDocumentShipToTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentshiptotaxregistration'
        );
    }

    /**
     * Get the Tax Registration of the Ship-To party
     *
     * @param  null|string $newTaxRegistrationType __BT-X-161-0, From EXTENDED__ Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   __BT-X-161, From EXTENDED__ Tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    public function getDocumentShipToTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxRegistrationType = null;
        $newTaxRegistrationId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TaxRegistrationType>
         */
        $documentShipToTaxRegistrations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getSpecifiedTaxRegistration() ?? []);

        /**
         * @var TaxRegistrationType
         */
        $documentShipToTaxRegistration = $documentShipToTaxRegistrations[InvoiceSuitePointerUtils::getValue('documentshiptotaxregistration')];

        $newTaxRegistrationType = $documentShipToTaxRegistration->getID()?->getSchemeID();
        $newTaxRegistrationId = $documentShipToTaxRegistration->getID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first address of the Ship-To party
     *
     * @return bool
     */
    public function firstDocumentShipToAddress(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentshiptoaddress'
        );
    }

    /**
     * Go to the next address of the Ship-To party
     *
     * @return bool
     */
    public function nextDocumentShipToAddress(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentshiptoaddress'
        );
    }

    /**
     * Set the address of the Ship-To party
     *
     * @param  null|string $newAddressLine1 __BT-75, From BASIC WL__ The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 __BT-76, From BASIC WL__ Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 __BT-165, From BASIC WL__ Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     __BT-78, From BASIC WL__ Zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         __BT-77, From BASIC WL__ Name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    __BT-80, From BASIC WL__ Country in which the party's address is located
     * @param  null|string $newSubDivision  __BT-79, From BASIC WL__ Region or federal state in which the party's address is located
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
    public function getDocumentShipToAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newAddressLine1 = null;
        $newAddressLine2 = null;
        $newAddressLine3 = null;
        $newPostcode = null;
        $newCity = null;
        $newCountryId = null;
        $newSubDivision = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAddressType>
         */
        $documentShipToAddresses = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getPostalTradeAddress() ?? []);

        /**
         * @var TradeAddressType
         */
        $documentShipToAddress = $documentShipToAddresses[InvoiceSuitePointerUtils::getValue('documentshiptoaddress')];

        $newAddressLine1 = $documentShipToAddress->getLineOne()?->getValue();
        $newAddressLine2 = $documentShipToAddress->getLineTwo()?->getValue();
        $newAddressLine3 = $documentShipToAddress->getLineThree()?->getValue();
        $newPostcode = $documentShipToAddress->getPostcodeCode()?->getValue();
        $newCity = $documentShipToAddress->getCityName()?->getValue();
        $newCountryId = $documentShipToAddress->getCountryID()?->getValue();
        $newSubDivision = $documentShipToAddress->getCountrySubDivisionName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first the legal information of the Ship-To party
     *
     * @return bool
     */
    public function firstDocumentShipToLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentshiptolegalorganisation'
        );
    }

    /**
     * Go to the next the legal information of the Ship-To party
     *
     * @return bool
     */
    public function nextDocumentShipToLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentshiptolegalorganisation'
        );
    }

    /**
     * Get the legal information of the Ship-To party
     *
     * @param  null|string $newType __BT-X-153-0, From EXTENDED__ Type of the identification number of the legal registration of the party
     * @param  null|string $newId   __BT-X-153, From EXTENDED__ Identification number of the legal registration of the party
     * @param  null|string $newName __BT-X-154, From EXTENDED__ Name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    public function getDocumentShipToLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newId = null;
        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<LegalOrganizationType>
         */
        $documentShipToLegalOrganisations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getSpecifiedLegalOrganization() ?? []);

        /**
         * @var LegalOrganizationType
         */
        $documentShipToLegalOrganisation = $documentShipToLegalOrganisations[InvoiceSuitePointerUtils::getValue('documentshiptolegalorganisation')];

        $newType = $documentShipToLegalOrganisation->getID()?->getSchemeID();
        $newId = $documentShipToLegalOrganisation->getID()?->getValue();
        $newName = $documentShipToLegalOrganisation->getTradingBusinessName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first contact information of the Ship-To party
     *
     * @return bool
     */
    public function firstDocumentShipToContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentshiptocontact'
        );
    }

    /**
     * Go to the next contact information of the Ship-To party
     *
     * @return bool
     */
    public function nextDocumentShipToContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentshiptocontact'
        );
    }

    /**
     * Get the contact information of the Ship-To party
     *
     * @param  null|string $newPersonName     __BT-X-155, From EXTENDED__ Name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName __BT-X-156, From EXTENDED__ Name of the department for the contact point
     * @param  null|string $newPhoneNumber    __BT-X-157, From EXTENDED__ Telephone number for the contact point
     * @param  null|string $newFaxNumber      __BT-X-158, From EXTENDED__ Fax number of the contact point
     * @param  null|string $newEmailAddress   __BT-X-159, From EXTENDED__ E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    public function getDocumentShipToContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newPersonName = null;
        $newDepartmentName = null;
        $newPhoneNumber = null;
        $newFaxNumber = null;
        $newEmailAddress = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeContactType>
         */
        $documentShipToContacts = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getDefinedTradeContact() ?? []);

        /**
         * @var TradeContactType
         */
        $documentShipToContact = $documentShipToContacts[InvoiceSuitePointerUtils::getValue('documentshiptocontact')];

        $newPersonName = $documentShipToContact->getPersonName()?->getValue();
        $newDepartmentName = $documentShipToContact->getDepartmentName()?->getValue();
        $newPhoneNumber = $documentShipToContact->getTelephoneUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newFaxNumber = $documentShipToContact->getFaxUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newEmailAddress = $documentShipToContact->getEmailURIUniversalCommunication()?->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first communication information of the Ship-To party
     *
     * @return bool
     */
    public function firstDocumentShipToCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentshiptoecommunication'
        );
    }

    /**
     * Go to the next communication information of the Ship-To party
     *
     * @return bool
     */
    public function nextDocumentShipToCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentshiptoecommunication'
        );
    }

    /**
     * Get communication information of the Ship-To party
     *
     * @param  null|string $newType __BT-X-160, From EXTENDED__ The type for the party's electronic address
     * @param  null|string $newUri  __BT-X-160-0, From EXTENDED__ The party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    public function getDocumentShipToCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newUri = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<UniversalCommunicationType>
         */
        $documentShipToElectronicCommunications = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipToTradeParty()?->getURIUniversalCommunication() ?? []);

        /**
         * @var UniversalCommunicationType
         */
        $documentShipToElectronicCommunication = $documentShipToElectronicCommunications[InvoiceSuitePointerUtils::getValue('documentshiptoecommunication')];

        $newType = $documentShipToElectronicCommunication->getURIID()?->getSchemeID();
        $newUri = $documentShipToElectronicCommunication->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the name of the ultimate Ship-To party
     *
     * @param  null|string $newName __BT-X-164, From EXTENDED__ The full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    public function getDocumentUltimateShipToName(
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newName = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the description of the ultimate ship-to party
     *
     * @param  null|string $newDescription Additional information about the ultimate ship-to party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    public function getDocumentUltimateShipToDescription(
        ?string &$newDescription
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDescription = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the role code of the UltimateShipTo trade party.
     *
     * @param  null|string $newRoleCode __BT-X-551, From EXTENDED__ Party role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    public function getDocumentUltimateShipToRoleCode(
        ?string &$newRoleCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newRoleCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newRoleCode = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getRoleCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the ultimate Ship-To party
     *
     * @return bool
     */
    public function firstDocumentUltimateShipToId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getID() ?? []
            ),
            'documentultimateshiptoid'
        );
    }

    /**
     * Go to the next ID of the ultimate Ship-To party
     *
     * @return bool
     */
    public function nextDocumentUltimateShipToId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getID() ?? []
            ),
            'documentultimateshiptoid'
        );
    }

    /**
     * Get the ID of the ultimate Ship-To party
     *
     * @param  null|string $newId __BT-X-162, From EXTENDED__ An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentUltimateShipToId(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentUltimateShipToIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getID() ?? []);

        /**
         * @var IDType
         */
        $documentUltimateShipToId = $documentUltimateShipToIds[InvoiceSuitePointerUtils::getValue('documentultimateshiptoid')];

        $newId = $documentUltimateShipToId->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the ultimate Ship-To party
     *
     * @return bool
     */
    public function firstDocumentUltimateShipToGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getGlobalID() ?? []
            ),
            'documentultimateshiptoglobalid'
        );
    }

    /**
     * Go to the next ID of the ultimate Ship-To party
     *
     * @return bool
     */
    public function nextDocumentUltimateShipToGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getGlobalID() ?? []
            ),
            'documentultimateshiptoglobalid'
        );
    }

    /**
     * Get the Global ID of the ultimate Ship-To party
     *
     * @param  null|string $newGlobalId     __BT-X-163, From EXTENDED__ A global identifier of the party
     * @param  null|string $newGlobalIdType __BT-X-163-0, From EXTENDED__ Type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    public function getDocumentUltimateShipToGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGlobalId = null;
        $newGlobalIdType = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentUltimateShipToGlobalIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getGlobalID() ?? []);

        /**
         * @var IDType
         */
        $documentUltimateShipToGlobalId = $documentUltimateShipToGlobalIds[InvoiceSuitePointerUtils::getValue('documentultimateshiptoglobalid')];

        $newGlobalId = $documentUltimateShipToGlobalId->getValue();
        $newGlobalIdType = $documentUltimateShipToGlobalId->getSchemeID();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Tax Registration of the ultimate Ship-To party
     *
     * @return bool
     */
    public function firstDocumentUltimateShipToTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentultimateshiptotaxregistration'
        );
    }

    /**
     * Go to the next Tax Registration of the ultimate Ship-To party
     *
     * @return bool
     */
    public function nextDocumentUltimateShipToTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentultimateshiptotaxregistration'
        );
    }

    /**
     * Get the Tax Registration of the ultimate Ship-To party
     *
     * @param  null|string $newTaxRegistrationType __BT-X-180-0, From EXTENDED__ Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   __BT-X-180, From EXTENDED__ Tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    public function getDocumentUltimateShipToTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxRegistrationType = null;
        $newTaxRegistrationId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TaxRegistrationType>
         */
        $documentUltimateShipToTaxRegistrations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getSpecifiedTaxRegistration() ?? []);

        /**
         * @var TaxRegistrationType
         */
        $documentUltimateShipToTaxRegistration = $documentUltimateShipToTaxRegistrations[InvoiceSuitePointerUtils::getValue('documentultimateshiptotaxregistration')];

        $newTaxRegistrationType = $documentUltimateShipToTaxRegistration->getID()?->getSchemeID();
        $newTaxRegistrationId = $documentUltimateShipToTaxRegistration->getID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first address of the ultimate Ship-To party
     *
     * @return bool
     */
    public function firstDocumentUltimateShipToAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentultimateshiptoaddress'
        );
    }

    /**
     * Go to the next address of the ultimate Ship-To party
     *
     * @return bool
     */
    public function nextDocumentUltimateShipToAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentultimateshiptoaddress'
        );
    }

    /**
     * Set the address of the ultimate Ship-To party
     *
     * @param  null|string $newAddressLine1 __BT-X-173, From EXTENDED__ The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 __BT-X-174, From EXTENDED__ Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 __BT-X-175, From EXTENDED__ Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     __BT-X-172, From EXTENDED__ Zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         __BT-X-176, From EXTENDED__ Name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    __BT-X-177, From EXTENDED__ Country in which the party's address is located
     * @param  null|string $newSubDivision  __BT-X-178, From EXTENDED__ Region or federal state in which the party's address is located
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
    public function getDocumentUltimateShipToAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newAddressLine1 = null;
        $newAddressLine2 = null;
        $newAddressLine3 = null;
        $newPostcode = null;
        $newCity = null;
        $newCountryId = null;
        $newSubDivision = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAddressType>
         */
        $documentUltimateShipToAddresses = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getPostalTradeAddress() ?? []);

        /**
         * @var TradeAddressType
         */
        $documentUltimateShipToAddress = $documentUltimateShipToAddresses[InvoiceSuitePointerUtils::getValue('documentultimateshiptoaddress')];

        $newAddressLine1 = $documentUltimateShipToAddress->getLineOne()?->getValue();
        $newAddressLine2 = $documentUltimateShipToAddress->getLineTwo()?->getValue();
        $newAddressLine3 = $documentUltimateShipToAddress->getLineThree()?->getValue();
        $newPostcode = $documentUltimateShipToAddress->getPostcodeCode()?->getValue();
        $newCity = $documentUltimateShipToAddress->getCityName()?->getValue();
        $newCountryId = $documentUltimateShipToAddress->getCountryID()?->getValue();
        $newSubDivision = $documentUltimateShipToAddress->getCountrySubDivisionName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first the legal information of the ultimate Ship-To party
     *
     * @return bool
     */
    public function firstDocumentUltimateShipToLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentultimateshiptolegalorganisation'
        );
    }

    /**
     * Go to the next the legal information of the ultimate Ship-To party
     *
     * @return bool
     */
    public function nextDocumentUltimateShipToLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentultimateshiptolegalorganisation'
        );
    }

    /**
     * Get the legal information of the ultimate Ship-To party
     *
     * @param  null|string $newType __BT-X-165-0, From EXTENDED__ Type of the identification number of the legal registration of the party
     * @param  null|string $newId   __BT-X-165, From EXTENDED__ Identification number of the legal registration of the party
     * @param  null|string $newName __BT-X-166, From EXTENDED__ Name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    public function getDocumentUltimateShipToLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newId = null;
        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<LegalOrganizationType>
         */
        $documentUltimateShipToLegalOrganisations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getSpecifiedLegalOrganization() ?? []);

        /**
         * @var LegalOrganizationType
         */
        $documentUltimateShipToLegalOrganisation = $documentUltimateShipToLegalOrganisations[InvoiceSuitePointerUtils::getValue('documentultimateshiptolegalorganisation')];

        $newType = $documentUltimateShipToLegalOrganisation->getID()?->getSchemeID();
        $newId = $documentUltimateShipToLegalOrganisation->getID()?->getValue();
        $newName = $documentUltimateShipToLegalOrganisation->getTradingBusinessName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first contact information of the ultimate Ship-To party
     *
     * @return bool
     */
    public function firstDocumentUltimateShipToContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentultimateshiptocontact'
        );
    }

    /**
     * Go to the next contact information of the ultimate Ship-To party
     *
     * @return bool
     */
    public function nextDocumentUltimateShipToContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentultimateshiptocontact'
        );
    }

    /**
     * Get the contact information of the ultimate Ship-To party
     *
     * @param  null|string $newPersonName     __BT-X-167, From EXTENDED__ Name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName __BT-X-168, From EXTENDED__ Name of the department for the contact point
     * @param  null|string $newPhoneNumber    __BT-X-169, From EXTENDED__ Telephone number for the contact point
     * @param  null|string $newFaxNumber      __BT-X-170, From EXTENDED__ Fax number of the contact point
     * @param  null|string $newEmailAddress   __BT-X-171, From EXTENDED__ E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    public function getDocumentUltimateShipToContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newPersonName = null;
        $newDepartmentName = null;
        $newPhoneNumber = null;
        $newFaxNumber = null;
        $newEmailAddress = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeContactType>
         */
        $documentUltimateShipToContacts = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getDefinedTradeContact() ?? []);

        /**
         * @var TradeContactType
         */
        $documentUltimateShipToContact = $documentUltimateShipToContacts[InvoiceSuitePointerUtils::getValue('documentultimateshiptocontact')];

        $newPersonName = $documentUltimateShipToContact->getPersonName()?->getValue();
        $newDepartmentName = $documentUltimateShipToContact->getDepartmentName()?->getValue();
        $newPhoneNumber = $documentUltimateShipToContact->getTelephoneUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newFaxNumber = $documentUltimateShipToContact->getFaxUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newEmailAddress = $documentUltimateShipToContact->getEmailURIUniversalCommunication()?->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first communication information of the ultimate Ship-To party
     *
     * @return bool
     */
    public function firstDocumentUltimateShipToCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentultimateshiptoecommunication'
        );
    }

    /**
     * Go to the next communication information of the ultimate Ship-To party
     *
     * @return bool
     */
    public function nextDocumentUltimateShipToCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentultimateshiptoecommunication'
        );
    }

    /**
     * Get communication information of the ultimate Ship-To party
     *
     * @param  null|string $newType __BT-X-83, From EXTENDED__ The type for the party's electronic address
     * @param  null|string $newUri  __BT-X-83-0, From EXTENDED__ The party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    public function getDocumentUltimateShipToCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newUri = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<UniversalCommunicationType>
         */
        $documentUltimateShipToElectronicCommunications = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getUltimateShipToTradeParty()?->getURIUniversalCommunication() ?? []);

        /**
         * @var UniversalCommunicationType
         */
        $documentUltimateShipToElectronicCommunication = $documentUltimateShipToElectronicCommunications[InvoiceSuitePointerUtils::getValue('documentultimateshiptoecommunication')];

        $newType = $documentUltimateShipToElectronicCommunication->getURIID()?->getSchemeID();
        $newUri = $documentUltimateShipToElectronicCommunication->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the name of the Ship-From party
     *
     * @param  null|string $newName __BT-X-183, From EXTENDED__ The full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    public function getDocumentShipFromName(
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newName = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the description of the ship-from party
     *
     * @param  null|string $newDescription Additional information about the ship-from party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    public function getDocumentShipFromDescription(
        ?string &$newDescription
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDescription = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the role code of the ShipFrom trade party.
     *
     * @param  null|string $newRoleCode __BT-X-552, From EXTENDED__ Party role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    public function getDocumentShipFromRoleCode(
        ?string &$newRoleCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newRoleCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newRoleCode = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getRoleCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the Ship-From party
     *
     * @return bool
     */
    public function firstDocumentShipFromId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getID() ?? []
            ),
            'documentshipfromid'
        );
    }

    /**
     * Go to the next ID of the Ship-From party
     *
     * @return bool
     */
    public function nextDocumentShipFromId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getID() ?? []
            ),
            'documentshipfromid'
        );
    }

    /**
     * Get the ID of the Ship-From party
     *
     * @param  null|string $newId __BT-X-181, From EXTENDED__ An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentShipFromId(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentShipFromIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getID() ?? []);

        /**
         * @var IDType
         */
        $documentShipFromId = $documentShipFromIds[InvoiceSuitePointerUtils::getValue('documentshipfromid')];

        $newId = $documentShipFromId->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the Ship-From party
     *
     * @return bool
     */
    public function firstDocumentShipFromGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getGlobalID() ?? []
            ),
            'documentshipfromglobalid'
        );
    }

    /**
     * Go to the next ID of the Ship-From party
     *
     * @return bool
     */
    public function nextDocumentShipFromGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getGlobalID() ?? []
            ),
            'documentshipfromglobalid'
        );
    }

    /**
     * Get the Global ID of the Ship-From party
     *
     * @param  null|string $newGlobalId     __BT-X-182, From EXTENDED__ A global identifier of the party
     * @param  null|string $newGlobalIdType __BT-X-182-0, From EXTENDED__ Type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    public function getDocumentShipFromGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGlobalId = null;
        $newGlobalIdType = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentShipFromGlobalIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getGlobalID() ?? []);

        /**
         * @var IDType
         */
        $documentShipFromGlobalId = $documentShipFromGlobalIds[InvoiceSuitePointerUtils::getValue('documentshipfromglobalid')];

        $newGlobalId = $documentShipFromGlobalId->getValue();
        $newGlobalIdType = $documentShipFromGlobalId->getSchemeID();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Tax Registration of the Ship-From party
     *
     * @return bool
     */
    public function firstDocumentShipFromTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentshipfromtaxregistration'
        );
    }

    /**
     * Go to the next Tax Registration of the Ship-From party
     *
     * @return bool
     */
    public function nextDocumentShipFromTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentshipfromtaxregistration'
        );
    }

    /**
     * Get the Tax Registration of the Ship-From party
     *
     * @param  null|string $newTaxRegistrationType __BT-X-199-0, From EXTENDED__ Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   __BT-X-199, From EXTENDED__ Tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    public function getDocumentShipFromTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxRegistrationType = null;
        $newTaxRegistrationId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TaxRegistrationType>
         */
        $documentShipFromTaxRegistrations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getSpecifiedTaxRegistration() ?? []);

        /**
         * @var TaxRegistrationType
         */
        $documentShipFromTaxRegistration = $documentShipFromTaxRegistrations[InvoiceSuitePointerUtils::getValue('documentshipfromtaxregistration')];

        $newTaxRegistrationType = $documentShipFromTaxRegistration->getID()?->getSchemeID();
        $newTaxRegistrationId = $documentShipFromTaxRegistration->getID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first address of the Ship-From party
     *
     * @return bool
     */
    public function firstDocumentShipFromAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentshipfromaddress'
        );
    }

    /**
     * Go to the next address of the Ship-From party
     *
     * @return bool
     */
    public function nextDocumentShipFromAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentshipfromaddress'
        );
    }

    /**
     * Set the address of the Ship-From party
     *
     * @param  null|string $newAddressLine1 __BT-X-192, From EXTENDED__ The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 __BT-X-193, From EXTENDED__ Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 __BT-X-194, From EXTENDED__ Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     __BT-X-191, From EXTENDED__ Zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         __BT-X-195, From EXTENDED__ Name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    __BT-X-196, From EXTENDED__ Country in which the party's address is located
     * @param  null|string $newSubDivision  __BT-X-197, From EXTENDED__ Region or federal state in which the party's address is located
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
    public function getDocumentShipFromAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newAddressLine1 = null;
        $newAddressLine2 = null;
        $newAddressLine3 = null;
        $newPostcode = null;
        $newCity = null;
        $newCountryId = null;
        $newSubDivision = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAddressType>
         */
        $documentShipFromAddresses = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getPostalTradeAddress() ?? []);

        /**
         * @var TradeAddressType
         */
        $documentShipFromAddress = $documentShipFromAddresses[InvoiceSuitePointerUtils::getValue('documentshipfromaddress')];

        $newAddressLine1 = $documentShipFromAddress->getLineOne()?->getValue();
        $newAddressLine2 = $documentShipFromAddress->getLineTwo()?->getValue();
        $newAddressLine3 = $documentShipFromAddress->getLineThree()?->getValue();
        $newPostcode = $documentShipFromAddress->getPostcodeCode()?->getValue();
        $newCity = $documentShipFromAddress->getCityName()?->getValue();
        $newCountryId = $documentShipFromAddress->getCountryID()?->getValue();
        $newSubDivision = $documentShipFromAddress->getCountrySubDivisionName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first the legal information of the Ship-From party
     *
     * @return bool
     */
    public function firstDocumentShipFromLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentshipfromlegalorganisation'
        );
    }

    /**
     * Go to the next the legal information of the Ship-From party
     *
     * @return bool
     */
    public function nextDocumentShipFromLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentshipfromlegalorganisation'
        );
    }

    /**
     * Get the legal information of the Ship-From party
     *
     * @param  null|string $newType __BT-X-184-0, From EXTENDED__ Type of the identification number of the legal registration of the party
     * @param  null|string $newId   __BT-X-184, From EXTENDED__ Identification number of the legal registration of the party
     * @param  null|string $newName __BT-X-185, From EXTENDED__ Name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    public function getDocumentShipFromLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newId = null;
        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<LegalOrganizationType>
         */
        $documentShipFromLegalOrganisations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getSpecifiedLegalOrganization() ?? []);

        /**
         * @var LegalOrganizationType
         */
        $documentShipFromLegalOrganisation = $documentShipFromLegalOrganisations[InvoiceSuitePointerUtils::getValue('documentshipfromlegalorganisation')];

        $newType = $documentShipFromLegalOrganisation->getID()?->getSchemeID();
        $newId = $documentShipFromLegalOrganisation->getID()?->getValue();
        $newName = $documentShipFromLegalOrganisation->getTradingBusinessName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first contact information of the Ship-From party
     *
     * @return bool
     */
    public function firstDocumentShipFromContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentshipfromcontact'
        );
    }

    /**
     * Go to the next contact information of the Ship-From party
     *
     * @return bool
     */
    public function nextDocumentShipFromContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentshipfromcontact'
        );
    }

    /**
     * Get the contact information of the Ship-From party
     *
     * @param  null|string $newPersonName     __BT-X-186, From EXTENDED__ Name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName __BT-X-187, From EXTENDED__ Name of the department for the contact point
     * @param  null|string $newPhoneNumber    __BT-X-188, From EXTENDED__ Telephone number for the contact point
     * @param  null|string $newFaxNumber      __BT-X-189, From EXTENDED__ Fax number of the contact point
     * @param  null|string $newEmailAddress   __BT-X-190, From EXTENDED__ E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    public function getDocumentShipFromContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newPersonName = null;
        $newDepartmentName = null;
        $newPhoneNumber = null;
        $newFaxNumber = null;
        $newEmailAddress = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeContactType>
         */
        $documentShipFromContacts = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getDefinedTradeContact() ?? []);

        /**
         * @var TradeContactType
         */
        $documentShipFromContact = $documentShipFromContacts[InvoiceSuitePointerUtils::getValue('documentshipfromcontact')];

        $newPersonName = $documentShipFromContact->getPersonName()?->getValue();
        $newDepartmentName = $documentShipFromContact->getDepartmentName()?->getValue();
        $newPhoneNumber = $documentShipFromContact->getTelephoneUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newFaxNumber = $documentShipFromContact->getFaxUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newEmailAddress = $documentShipFromContact->getEmailURIUniversalCommunication()?->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first communication information of the Ship-From party
     *
     * @return bool
     */
    public function firstDocumentShipFromCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentshipfromecommunication'
        );
    }

    /**
     * Go to the next communication information of the Ship-From party
     *
     * @return bool
     */
    public function nextDocumentShipFromCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentshipfromecommunication'
        );
    }

    /**
     * Get communication information of the Ship-From party
     *
     * @param  null|string $newType __BT-X-199, From EXTENDED__ The type for the party's electronic address
     * @param  null|string $newUri  __BT-X-199-0, From EXTENDED__ The party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    public function getDocumentShipFromCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newUri = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<UniversalCommunicationType>
         */
        $documentShipFromElectronicCommunications = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeDelivery()?->getShipFromTradeParty()?->getURIUniversalCommunication() ?? []);

        /**
         * @var UniversalCommunicationType
         */
        $documentShipFromElectronicCommunication = $documentShipFromElectronicCommunications[InvoiceSuitePointerUtils::getValue('documentshipfromecommunication')];

        $newType = $documentShipFromElectronicCommunication->getURIID()?->getSchemeID();
        $newUri = $documentShipFromElectronicCommunication->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the name of the Invoicer party
     *
     * @param  null|string $newName __BT-X-207, From EXTENDED__ The full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    public function getDocumentInvoicerName(
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newName = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the description of the invoicer party
     *
     * @param  null|string $newDescription Additional information about the invoicer party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    public function getDocumentInvoicerDescription(
        ?string &$newDescription
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDescription = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the role code of the Invoicer trade party.
     *
     * @param  null|string $newRoleCode __BT-X-553, From EXTENDED__ Party role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    public function getDocumentInvoicerRoleCode(
        ?string &$newRoleCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newRoleCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newRoleCode = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getRoleCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the Invoicer party
     *
     * @return bool
     */
    public function firstDocumentInvoicerId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getID() ?? []
            ),
            'documentinvoicerid'
        );
    }

    /**
     * Go to the next ID of the Invoicer party
     *
     * @return bool
     */
    public function nextDocumentInvoicerId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getID() ?? []
            ),
            'documentinvoicerid'
        );
    }

    /**
     * Get the ID of the Invoicer party
     *
     * @param  null|string $newId __BT-X-205, From EXTENDED__ An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentInvoicerId(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentInvoicerIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getID() ?? []);

        /**
         * @var IDType
         */
        $documentInvoicerId = $documentInvoicerIds[InvoiceSuitePointerUtils::getValue('documentinvoicerid')];

        $newId = $documentInvoicerId->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the Invoicer party
     *
     * @return bool
     */
    public function firstDocumentInvoicerGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getGlobalID() ?? []
            ),
            'documentinvoicerglobalid'
        );
    }

    /**
     * Go to the next ID of the Invoicer party
     *
     * @return bool
     */
    public function nextDocumentInvoicerGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getGlobalID() ?? []
            ),
            'documentinvoicerglobalid'
        );
    }

    /**
     * Get the Global ID of the Invoicer party
     *
     * @param  null|string $newGlobalId     __BT-X-206, From EXTENDED__ A global identifier of the party
     * @param  null|string $newGlobalIdType __BT-X-206-0, From EXTENDED__ Type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    public function getDocumentInvoicerGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGlobalId = null;
        $newGlobalIdType = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentInvoicerGlobalIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getGlobalID() ?? []);

        /**
         * @var IDType
         */
        $documentInvoicerGlobalId = $documentInvoicerGlobalIds[InvoiceSuitePointerUtils::getValue('documentinvoicerglobalid')];

        $newGlobalId = $documentInvoicerGlobalId->getValue();
        $newGlobalIdType = $documentInvoicerGlobalId->getSchemeID();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Tax Registration of the Invoicer party
     *
     * @return bool
     */
    public function firstDocumentInvoicerTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentinvoicertaxregistration'
        );
    }

    /**
     * Go to the next Tax Registration of the Invoicer party
     *
     * @return bool
     */
    public function nextDocumentInvoicerTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentinvoicertaxregistration'
        );
    }

    /**
     * Get the Tax Registration of the Invoicer party
     *
     * @param  null|string $newTaxRegistrationType __BT-X-223-0, From EXTENDED__ Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   __BT-X-223, From EXTENDED__ Tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    public function getDocumentInvoicerTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxRegistrationType = null;
        $newTaxRegistrationId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TaxRegistrationType>
         */
        $documentInvoicerTaxRegistrations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getSpecifiedTaxRegistration() ?? []);

        /**
         * @var TaxRegistrationType
         */
        $documentInvoicerTaxRegistration = $documentInvoicerTaxRegistrations[InvoiceSuitePointerUtils::getValue('documentinvoicertaxregistration')];

        $newTaxRegistrationType = $documentInvoicerTaxRegistration->getID()?->getSchemeID();
        $newTaxRegistrationId = $documentInvoicerTaxRegistration->getID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first address of the Invoicer party
     *
     * @return bool
     */
    public function firstDocumentInvoicerAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentinvoiceraddress'
        );
    }

    /**
     * Go to the next address of the Invoicer party
     *
     * @return bool
     */
    public function nextDocumentInvoicerAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentinvoiceraddress'
        );
    }

    /**
     * Set the address of the Invoicer party
     *
     * @param  null|string $newAddressLine1 __BT-X-216, From EXTENDED__ The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 __BT-X-217, From EXTENDED__ Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 __BT-X-218, From EXTENDED__ Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     __BT-X-215, From EXTENDED__ Zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         __BT-X-219, From EXTENDED__ Name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    __BT-X-220, From EXTENDED__ Country in which the party's address is located
     * @param  null|string $newSubDivision  __BT-X-221, From EXTENDED__ Region or federal state in which the party's address is located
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
    public function getDocumentInvoicerAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newAddressLine1 = null;
        $newAddressLine2 = null;
        $newAddressLine3 = null;
        $newPostcode = null;
        $newCity = null;
        $newCountryId = null;
        $newSubDivision = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAddressType>
         */
        $documentInvoicerAddresses = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getPostalTradeAddress() ?? []);

        /**
         * @var TradeAddressType
         */
        $documentInvoicerAddress = $documentInvoicerAddresses[InvoiceSuitePointerUtils::getValue('documentinvoiceraddress')];

        $newAddressLine1 = $documentInvoicerAddress->getLineOne()?->getValue();
        $newAddressLine2 = $documentInvoicerAddress->getLineTwo()?->getValue();
        $newAddressLine3 = $documentInvoicerAddress->getLineThree()?->getValue();
        $newPostcode = $documentInvoicerAddress->getPostcodeCode()?->getValue();
        $newCity = $documentInvoicerAddress->getCityName()?->getValue();
        $newCountryId = $documentInvoicerAddress->getCountryID()?->getValue();
        $newSubDivision = $documentInvoicerAddress->getCountrySubDivisionName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first the legal information of the Invoicer party
     *
     * @return bool
     */
    public function firstDocumentInvoicerLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentinvoicerlegalorganisation'
        );
    }

    /**
     * Go to the next the legal information of the Invoicer party
     *
     * @return bool
     */
    public function nextDocumentInvoicerLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentinvoicerlegalorganisation'
        );
    }

    /**
     * Get the legal information of the Invoicer party
     *
     * @param  null|string $newType __BT-X-208-0, From EXTENDED__ Type of the identification number of the legal registration of the party
     * @param  null|string $newId   __BT-X-208, From EXTENDED__ Identification number of the legal registration of the party
     * @param  null|string $newName __BT-X-209, From EXTENDED__ Name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    public function getDocumentInvoicerLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newId = null;
        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<LegalOrganizationType>
         */
        $documentInvoicerLegalOrganisations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getSpecifiedLegalOrganization() ?? []);

        /**
         * @var LegalOrganizationType
         */
        $documentInvoicerLegalOrganisation = $documentInvoicerLegalOrganisations[InvoiceSuitePointerUtils::getValue('documentinvoicerlegalorganisation')];

        $newType = $documentInvoicerLegalOrganisation->getID()?->getSchemeID();
        $newId = $documentInvoicerLegalOrganisation->getID()?->getValue();
        $newName = $documentInvoicerLegalOrganisation->getTradingBusinessName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first contact information of the Invoicer party
     *
     * @return bool
     */
    public function firstDocumentInvoicerContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentinvoicercontact'
        );
    }

    /**
     * Go to the next contact information of the Invoicer party
     *
     * @return bool
     */
    public function nextDocumentInvoicerContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentinvoicercontact'
        );
    }

    /**
     * Get the contact information of the Invoicer party
     *
     * @param  null|string $newPersonName     __BT-X-210, From EXTENDED__ Name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName __BT-X-211, From EXTENDED__ Name of the department for the contact point
     * @param  null|string $newPhoneNumber    __BT-X-212, From EXTENDED__ Telephone number for the contact point
     * @param  null|string $newFaxNumber      __BT-X-213, From EXTENDED__ Fax number of the contact point
     * @param  null|string $newEmailAddress   __BT-X-214, From EXTENDED__ E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    public function getDocumentInvoicerContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newPersonName = null;
        $newDepartmentName = null;
        $newPhoneNumber = null;
        $newFaxNumber = null;
        $newEmailAddress = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeContactType>
         */
        $documentInvoicerContacts = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getDefinedTradeContact() ?? []);

        /**
         * @var TradeContactType
         */
        $documentInvoicerContact = $documentInvoicerContacts[InvoiceSuitePointerUtils::getValue('documentinvoicercontact')];

        $newPersonName = $documentInvoicerContact->getPersonName()?->getValue();
        $newDepartmentName = $documentInvoicerContact->getDepartmentName()?->getValue();
        $newPhoneNumber = $documentInvoicerContact->getTelephoneUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newFaxNumber = $documentInvoicerContact->getFaxUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newEmailAddress = $documentInvoicerContact->getEmailURIUniversalCommunication()?->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first communication information of the Invoicer party
     *
     * @return bool
     */
    public function firstDocumentInvoicerCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentinvoicerecommunication'
        );
    }

    /**
     * Go to the next communication information of the Invoicer party
     *
     * @return bool
     */
    public function nextDocumentInvoicerCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentinvoicerecommunication'
        );
    }

    /**
     * Get communication information of the Invoicer party
     *
     * @param  null|string $newType __BT-X-222-0, From EXTENDED__ The type for the party's electronic address
     * @param  null|string $newUri  __BT-X-222, From EXTENDED__ The party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    public function getDocumentInvoicerCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newUri = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<UniversalCommunicationType>
         */
        $documentInvoicerElectronicCommunications = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoicerTradeParty()?->getURIUniversalCommunication() ?? []);

        /**
         * @var UniversalCommunicationType
         */
        $documentInvoicerElectronicCommunication = $documentInvoicerElectronicCommunications[InvoiceSuitePointerUtils::getValue('documentinvoicerecommunication')];

        $newType = $documentInvoicerElectronicCommunication->getURIID()?->getSchemeID();
        $newUri = $documentInvoicerElectronicCommunication->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the name of the Invoicee party
     *
     * @param  null|string $newName __BT-X-226, From EXTENDED__ The full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    public function getDocumentInvoiceeName(
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newName = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the description of the invoicee party
     *
     * @param  null|string $newDescription Additional information about the invoicee party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    public function getDocumentInvoiceeDescription(
        ?string &$newDescription
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDescription = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the role code of the Invoicee trade party.
     *
     * @param  null|string $newRoleCode __BT-X-554, From EXTENDED__ Party role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    public function getDocumentInvoiceeRoleCode(
        ?string &$newRoleCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newRoleCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newRoleCode = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getRoleCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the Invoicee party
     *
     * @return bool
     */
    public function firstDocumentInvoiceeId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getID() ?? []
            ),
            'documentinvoiceeid'
        );
    }

    /**
     * Go to the next ID of the Invoicee party
     *
     * @return bool
     */
    public function nextDocumentInvoiceeId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getID() ?? []
            ),
            'documentinvoiceeid'
        );
    }

    /**
     * Get the ID of the Invoicee party
     *
     * @param  null|string $newId __BT-X-224, From EXTENDED__ An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentInvoiceeId(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentInvoiceeIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getID() ?? []);

        /**
         * @var IDType
         */
        $documentInvoiceeId = $documentInvoiceeIds[InvoiceSuitePointerUtils::getValue('documentinvoiceeid')];

        $newId = $documentInvoiceeId->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the Invoicee party
     *
     * @return bool
     */
    public function firstDocumentInvoiceeGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getGlobalID() ?? []
            ),
            'documentinvoiceeglobalid'
        );
    }

    /**
     * Go to the next ID of the Invoicee party
     *
     * @return bool
     */
    public function nextDocumentInvoiceeGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getGlobalID() ?? []
            ),
            'documentinvoiceeglobalid'
        );
    }

    /**
     * Get the Global ID of the Invoicee party
     *
     * @param  null|string $newGlobalId     __BT-X-225, From EXTENDED__ A global identifier of the party
     * @param  null|string $newGlobalIdType __BT-X-225-0, From EXTENDED__ Type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    public function getDocumentInvoiceeGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGlobalId = null;
        $newGlobalIdType = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentInvoiceeGlobalIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getGlobalID() ?? []);

        /**
         * @var IDType
         */
        $documentInvoiceeGlobalId = $documentInvoiceeGlobalIds[InvoiceSuitePointerUtils::getValue('documentinvoiceeglobalid')];

        $newGlobalId = $documentInvoiceeGlobalId->getValue();
        $newGlobalIdType = $documentInvoiceeGlobalId->getSchemeID();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Tax Registration of the Invoicee party
     *
     * @return bool
     */
    public function firstDocumentInvoiceeTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentinvoiceetaxregistration'
        );
    }

    /**
     * Go to the next Tax Registration of the Invoicee party
     *
     * @return bool
     */
    public function nextDocumentInvoiceeTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentinvoiceetaxregistration'
        );
    }

    /**
     * Get the Tax Registration of the Invoicee party
     *
     * @param  null|string $newTaxRegistrationType __BT-X-242-0, From EXTENDED__ Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   __BT-X-242, From EXTENDED__ Tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    public function getDocumentInvoiceeTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxRegistrationType = null;
        $newTaxRegistrationId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TaxRegistrationType>
         */
        $documentInvoiceeTaxRegistrations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getSpecifiedTaxRegistration() ?? []);

        /**
         * @var TaxRegistrationType
         */
        $documentInvoiceeTaxRegistration = $documentInvoiceeTaxRegistrations[InvoiceSuitePointerUtils::getValue('documentinvoiceetaxregistration')];

        $newTaxRegistrationType = $documentInvoiceeTaxRegistration->getID()?->getSchemeID();
        $newTaxRegistrationId = $documentInvoiceeTaxRegistration->getID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first address of the Invoicee party
     *
     * @return bool
     */
    public function firstDocumentInvoiceeAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentinvoiceeaddress'
        );
    }

    /**
     * Go to the next address of the Invoicee party
     *
     * @return bool
     */
    public function nextDocumentInvoiceeAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentinvoiceeaddress'
        );
    }

    /**
     * Set the address of the Invoicee party
     *
     * @param  null|string $newAddressLine1 __BT-X-235, From EXTENDED__ The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 __BT-X-236, From EXTENDED__ Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 __BT-X-237, From EXTENDED__ Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     __BT-X-234, From EXTENDED__ Zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         __BT-X-238, From EXTENDED__ Name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    __BT-X-239, From EXTENDED__ Country in which the party's address is located
     * @param  null|string $newSubDivision  __BT-X-240, From EXTENDED__ Region or federal state in which the party's address is located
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
    public function getDocumentInvoiceeAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newAddressLine1 = null;
        $newAddressLine2 = null;
        $newAddressLine3 = null;
        $newPostcode = null;
        $newCity = null;
        $newCountryId = null;
        $newSubDivision = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAddressType>
         */
        $documentInvoiceeAddresses = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getPostalTradeAddress() ?? []);

        /**
         * @var TradeAddressType
         */
        $documentInvoiceeAddress = $documentInvoiceeAddresses[InvoiceSuitePointerUtils::getValue('documentinvoiceeaddress')];

        $newAddressLine1 = $documentInvoiceeAddress->getLineOne()?->getValue();
        $newAddressLine2 = $documentInvoiceeAddress->getLineTwo()?->getValue();
        $newAddressLine3 = $documentInvoiceeAddress->getLineThree()?->getValue();
        $newPostcode = $documentInvoiceeAddress->getPostcodeCode()?->getValue();
        $newCity = $documentInvoiceeAddress->getCityName()?->getValue();
        $newCountryId = $documentInvoiceeAddress->getCountryID()?->getValue();
        $newSubDivision = $documentInvoiceeAddress->getCountrySubDivisionName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first the legal information of the Invoicee party
     *
     * @return bool
     */
    public function firstDocumentInvoiceeLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentinvoiceelegalorganisation'
        );
    }

    /**
     * Go to the next the legal information of the Invoicee party
     *
     * @return bool
     */
    public function nextDocumentInvoiceeLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentinvoiceelegalorganisation'
        );
    }

    /**
     * Get the legal information of the Invoicee party
     *
     * @param  null|string $newType __BT-X-227-0, From EXTENDED__ Type of the identification number of the legal registration of the party
     * @param  null|string $newId   __BT-X-227, From EXTENDED__ Identification number of the legal registration of the party
     * @param  null|string $newName __BT-X-228, From EXTENDED__ Name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    public function getDocumentInvoiceeLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newId = null;
        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<LegalOrganizationType>
         */
        $documentInvoiceeLegalOrganisations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getSpecifiedLegalOrganization() ?? []);

        /**
         * @var LegalOrganizationType
         */
        $documentInvoiceeLegalOrganisation = $documentInvoiceeLegalOrganisations[InvoiceSuitePointerUtils::getValue('documentinvoiceelegalorganisation')];

        $newType = $documentInvoiceeLegalOrganisation->getID()?->getSchemeID();
        $newId = $documentInvoiceeLegalOrganisation->getID()?->getValue();
        $newName = $documentInvoiceeLegalOrganisation->getTradingBusinessName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first contact information of the Invoicee party
     *
     * @return bool
     */
    public function firstDocumentInvoiceeContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentinvoiceecontact'
        );
    }

    /**
     * Go to the next contact information of the Invoicee party
     *
     * @return bool
     */
    public function nextDocumentInvoiceeContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentinvoiceecontact'
        );
    }

    /**
     * Get the contact information of the Invoicee party
     *
     * @param  null|string $newPersonName     __BT-X-229, From EXTENDED__ Name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName __BT-X-230, From EXTENDED__ Name of the department for the contact point
     * @param  null|string $newPhoneNumber    __BT-X-231, From EXTENDED__ Telephone number for the contact point
     * @param  null|string $newFaxNumber      __BT-X-232, From EXTENDED__ Fax number of the contact point
     * @param  null|string $newEmailAddress   __BT-X-233, From EXTENDED__ E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    public function getDocumentInvoiceeContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newPersonName = null;
        $newDepartmentName = null;
        $newPhoneNumber = null;
        $newFaxNumber = null;
        $newEmailAddress = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeContactType>
         */
        $documentInvoiceeContacts = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getDefinedTradeContact() ?? []);

        /**
         * @var TradeContactType
         */
        $documentInvoiceeContact = $documentInvoiceeContacts[InvoiceSuitePointerUtils::getValue('documentinvoiceecontact')];

        $newPersonName = $documentInvoiceeContact->getPersonName()?->getValue();
        $newDepartmentName = $documentInvoiceeContact->getDepartmentName()?->getValue();
        $newPhoneNumber = $documentInvoiceeContact->getTelephoneUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newFaxNumber = $documentInvoiceeContact->getFaxUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newEmailAddress = $documentInvoiceeContact->getEmailURIUniversalCommunication()?->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first communication information of the Invoicee party
     *
     * @return bool
     */
    public function firstDocumentInvoiceeCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentinvoiceeecommunication'
        );
    }

    /**
     * Go to the next communication information of the Invoicee party
     *
     * @return bool
     */
    public function nextDocumentInvoiceeCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentinvoiceeecommunication'
        );
    }

    /**
     * Get communication information of the Invoicee party
     *
     * @param  null|string $newType __BT-X-241-0, From EXTENDED__ The type for the party's electronic address
     * @param  null|string $newUri  __BT-X-241, From EXTENDED__ The party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    public function getDocumentInvoiceeCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newUri = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<UniversalCommunicationType>
         */
        $documentInvoiceeElectronicCommunications = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getInvoiceeTradeParty()?->getURIUniversalCommunication() ?? []);

        /**
         * @var UniversalCommunicationType
         */
        $documentInvoiceeElectronicCommunication = $documentInvoiceeElectronicCommunications[InvoiceSuitePointerUtils::getValue('documentinvoiceeecommunication')];

        $newType = $documentInvoiceeElectronicCommunication->getURIID()?->getSchemeID();
        $newUri = $documentInvoiceeElectronicCommunication->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the name of the Payee party
     *
     * @param  null|string $newName __BT-59, From BASIC WL__ The full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    public function getDocumentPayeeName(
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newName = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        $newName = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the description of the payee party
     *
     * @param  null|string $newDescription Additional information about the payee party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    public function getDocumentPayeeDescription(
        ?string &$newDescription
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDescription = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the role code of the Payee trade party.
     *
     * @param  null|string $newRoleCode __BT-X-468, From EXTENDED__ Party role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    public function getDocumentPayeeRoleCode(
        ?string &$newRoleCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newRoleCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newRoleCode = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getRoleCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the Payee party
     *
     * @return bool
     */
    public function firstDocumentPayeeId(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getID() ?? []
            ),
            'documentpayeeid'
        );
    }

    /**
     * Go to the next ID of the Payee party
     *
     * @return bool
     */
    public function nextDocumentPayeeId(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getID() ?? []
            ),
            'documentpayeeid'
        );
    }

    /**
     * Get the ID of the Payee party
     *
     * @param  null|string $newId __BT-60, From BASIC WL__ An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentPayeeId(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentPayeeIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getID() ?? []);

        /**
         * @var IDType
         */
        $documentPayeeId = $documentPayeeIds[InvoiceSuitePointerUtils::getValue('documentpayeeid')];

        $newId = $documentPayeeId->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the Payee party
     *
     * @return bool
     */
    public function firstDocumentPayeeGlobalId(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getGlobalID() ?? []
            ),
            'documentpayeeglobalid'
        );
    }

    /**
     * Go to the next ID of the Payee party
     *
     * @return bool
     */
    public function nextDocumentPayeeGlobalId(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getGlobalID() ?? []
            ),
            'documentpayeeglobalid'
        );
    }

    /**
     * Get the Global ID of the Payee party
     *
     * @param  null|string $newGlobalId     __BT-60-0, From BASIC WL__ A global identifier of the party
     * @param  null|string $newGlobalIdType __BT-60-1, From BASIC WL__ Type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    public function getDocumentPayeeGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGlobalId = null;
        $newGlobalIdType = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentPayeeGlobalIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getGlobalID() ?? []);

        /**
         * @var IDType
         */
        $documentPayeeGlobalId = $documentPayeeGlobalIds[InvoiceSuitePointerUtils::getValue('documentpayeeglobalid')];

        $newGlobalId = $documentPayeeGlobalId->getValue();
        $newGlobalIdType = $documentPayeeGlobalId->getSchemeID();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Tax Registration of the Payee party
     *
     * @return bool
     */
    public function firstDocumentPayeeTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentpayeetaxregistration'
        );
    }

    /**
     * Go to the next Tax Registration of the Payee party
     *
     * @return bool
     */
    public function nextDocumentPayeeTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentpayeetaxregistration'
        );
    }

    /**
     * Get the Tax Registration of the Payee party
     *
     * @param  null|string $newTaxRegistrationType __BT-X-257-0, From EXTENDED__ Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   __BT-X-257, From EXTENDED__ Tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    public function getDocumentPayeeTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxRegistrationType = null;
        $newTaxRegistrationId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TaxRegistrationType>
         */
        $documentPayeeTaxRegistrations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getSpecifiedTaxRegistration() ?? []);

        /**
         * @var TaxRegistrationType
         */
        $documentPayeeTaxRegistration = $documentPayeeTaxRegistrations[InvoiceSuitePointerUtils::getValue('documentpayeetaxregistration')];

        $newTaxRegistrationType = $documentPayeeTaxRegistration->getID()?->getSchemeID();
        $newTaxRegistrationId = $documentPayeeTaxRegistration->getID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first address of the Payee party
     *
     * @return bool
     */
    public function firstDocumentPayeeAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentpayeeaddress'
        );
    }

    /**
     * Go to the next address of the Payee party
     *
     * @return bool
     */
    public function nextDocumentPayeeAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentpayeeaddress'
        );
    }

    /**
     * Get the address of the Payee party
     *
     * @param  null|string $newAddressLine1 __BT-X-250, From EXTENDED__ The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 __BT-X-251, From EXTENDED__ Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 __BT-X-252, From EXTENDED__ Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     __BT-X-249, From EXTENDED__ Zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         __BT-X-253, From EXTENDED__ Name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    __BT-X-254, From EXTENDED__ Country in which the party's address is located
     * @param  null|string $newSubDivision  __BT-X-255, From EXTENDED__ Region or federal state in which the party's address is located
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
    public function getDocumentPayeeAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newAddressLine1 = null;
        $newAddressLine2 = null;
        $newAddressLine3 = null;
        $newPostcode = null;
        $newCity = null;
        $newCountryId = null;
        $newSubDivision = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAddressType>
         */
        $documentPayeeAddresses = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getPostalTradeAddress() ?? []);

        /**
         * @var TradeAddressType
         */
        $documentPayeeAddress = $documentPayeeAddresses[InvoiceSuitePointerUtils::getValue('documentpayeeaddress')];

        $newAddressLine1 = $documentPayeeAddress->getLineOne()?->getValue();
        $newAddressLine2 = $documentPayeeAddress->getLineTwo()?->getValue();
        $newAddressLine3 = $documentPayeeAddress->getLineThree()?->getValue();
        $newPostcode = $documentPayeeAddress->getPostcodeCode()?->getValue();
        $newCity = $documentPayeeAddress->getCityName()?->getValue();
        $newCountryId = $documentPayeeAddress->getCountryID()?->getValue();
        $newSubDivision = $documentPayeeAddress->getCountrySubDivisionName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first the legal information of the Payee party
     *
     * @return bool
     */
    public function firstDocumentPayeeLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentpayeelegalorganisation'
        );
    }

    /**
     * Go to the next the legal information of the Payee party
     *
     * @return bool
     */
    public function nextDocumentPayeeLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentpayeelegalorganisation'
        );
    }

    /**
     * Get the legal information of the Payee party
     *
     * @param  null|string $newType __BT-61-1, From BASIC WL__ Type of the identification number of the legal registration of the party
     * @param  null|string $newId   __BT-61, From BASIC WL__ Identification number of the legal registration of the party
     * @param  null|string $newName __BT-X-243, From EXTENDED__ Name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    public function getDocumentPayeeLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newId = null;
        $newName = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<LegalOrganizationType>
         */
        $documentPayeeLegalOrganisations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getSpecifiedLegalOrganization() ?? []);

        /**
         * @var LegalOrganizationType
         */
        $documentPayeeLegalOrganisation = $documentPayeeLegalOrganisations[InvoiceSuitePointerUtils::getValue('documentpayeelegalorganisation')];

        $newType = $documentPayeeLegalOrganisation->getID()?->getSchemeID();
        $newId = $documentPayeeLegalOrganisation->getID()?->getValue();
        $newName = $this->supportsAtLeastExtended() ? ($documentPayeeLegalOrganisation->getTradingBusinessName()?->getValue()) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first contact information of the Payee party
     *
     * @return bool
     */
    public function firstDocumentPayeeContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentpayeecontact'
        );
    }

    /**
     * Go to the next contact information of the Payee party
     *
     * @return bool
     */
    public function nextDocumentPayeeContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentpayeecontact'
        );
    }

    /**
     * Get the contact information of the Payee party
     *
     * @param  null|string $newPersonName     __BT-X-244, From EXTENDED__ Name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName __BT-X-245, From EXTENDED__ Name of the department for the contact point
     * @param  null|string $newPhoneNumber    __BT-X-246, From EXTENDED__ Telephone number for the contact point
     * @param  null|string $newFaxNumber      __BT-X-247, From EXTENDED__ Fax number of the contact point
     * @param  null|string $newEmailAddress   __BT-X-248, From EXTENDED__ E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    public function getDocumentPayeeContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newPersonName = null;
        $newDepartmentName = null;
        $newPhoneNumber = null;
        $newFaxNumber = null;
        $newEmailAddress = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeContactType>
         */
        $documentPayeeContacts = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getDefinedTradeContact() ?? []);

        /**
         * @var TradeContactType
         */
        $documentPayeeContact = $documentPayeeContacts[InvoiceSuitePointerUtils::getValue('documentpayeecontact')];

        $newPersonName = $documentPayeeContact->getPersonName()?->getValue();
        $newDepartmentName = $documentPayeeContact->getDepartmentName()?->getValue();
        $newPhoneNumber = $documentPayeeContact->getTelephoneUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newFaxNumber = $documentPayeeContact->getFaxUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newEmailAddress = $documentPayeeContact->getEmailURIUniversalCommunication()?->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first communication information of the Payee party
     *
     * @return bool
     */
    public function firstDocumentPayeeCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentpayeecommunication'
        );
    }

    /**
     * Go to the next communication information of the Payee party
     *
     * @return bool
     */
    public function nextDocumentPayeeCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentpayeecommunication'
        );
    }

    /**
     * Get communication information of the Payee party
     *
     * @param  null|string $newType __BT-X-256-0, From EXTENDED__ The type for the party's electronic address
     * @param  null|string $newUri  __BT-X-256, From EXTENDED__ The party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    public function getDocumentPayeeCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newUri = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<UniversalCommunicationType>
         */
        $documentPayeeElectronicCommunications = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayeeTradeParty()?->getURIUniversalCommunication() ?? []);

        /**
         * @var UniversalCommunicationType
         */
        $documentPayeeElectronicCommunication = $documentPayeeElectronicCommunications[InvoiceSuitePointerUtils::getValue('documentpayeecommunication')];

        $newType = $documentPayeeElectronicCommunication->getURIID()?->getSchemeID();
        $newUri = $documentPayeeElectronicCommunication->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the name of the Payer party
     *
     * @param  null|string $newName __BT-X-476, From EXTENDED__ The full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    public function getDocumentPayerName(
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newName = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the description of the payer party
     *
     * @param  null|string $newDescription Additional information about the payer party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    public function getDocumentPayerDescription(
        ?string &$newDescription
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDescription = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the role code of the Payer trade party.
     *
     * @param  null|string $newRoleCode __BT-X-483, From EXTENDED__ Party role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    public function getDocumentPayerRoleCode(
        ?string &$newRoleCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newRoleCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newRoleCode = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getRoleCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the Payer party
     *
     * @return bool
     */
    public function firstDocumentPayerId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getID() ?? []
            ),
            'documentpayerid'
        );
    }

    /**
     * Go to the next ID of the Payer party
     *
     * @return bool
     */
    public function nextDocumentPayerId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getID() ?? []
            ),
            'documentpayerid'
        );
    }

    /**
     * Get the ID of the Payer party
     *
     * @param  null|string $newId __BT-X-478, From EXTENDED__ An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentPayerId(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentPayerIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getID() ?? []);

        /**
         * @var IDType
         */
        $documentPayerId = $documentPayerIds[InvoiceSuitePointerUtils::getValue('documentpayerid')];

        $newId = $documentPayerId->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the Payer party
     *
     * @return bool
     */
    public function firstDocumentPayerGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getGlobalID() ?? []
            ),
            'documentpayerglobalid'
        );
    }

    /**
     * Go to the next ID of the Payer party
     *
     * @return bool
     */
    public function nextDocumentPayerGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getGlobalID() ?? []
            ),
            'documentpayerglobalid'
        );
    }

    /**
     * Get the Global ID of the Payer party
     *
     * @param  null|string $newGlobalId     __BT-X-479, From EXTENDED__ A global identifier of the party
     * @param  null|string $newGlobalIdType __BT-X-479-0, From EXTENDED__  Type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    public function getDocumentPayerGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGlobalId = null;
        $newGlobalIdType = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentPayerGlobalIds = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getGlobalID() ?? []);

        /**
         * @var IDType
         */
        $documentPayerGlobalId = $documentPayerGlobalIds[InvoiceSuitePointerUtils::getValue('documentpayerglobalid')];

        $newGlobalId = $documentPayerGlobalId->getValue();
        $newGlobalIdType = $documentPayerGlobalId->getSchemeID();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Tax Registration of the Payer party
     *
     * @return bool
     */
    public function firstDocumentPayerTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentpayertaxregistration'
        );
    }

    /**
     * Go to the next Tax Registration of the Payer party
     *
     * @return bool
     */
    public function nextDocumentPayerTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentpayertaxregistration'
        );
    }

    /**
     * Get the Tax Registration of the Payer party
     *
     * @param  null|string $newTaxRegistrationType __BT-, From EXTENDED__ Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   __BT-, From EXTENDED__ Tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    public function getDocumentPayerTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxRegistrationType = null;
        $newTaxRegistrationId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TaxRegistrationType>
         */
        $documentPayerTaxRegistrations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getSpecifiedTaxRegistration() ?? []);

        /**
         * @var TaxRegistrationType
         */
        $documentPayerTaxRegistration = $documentPayerTaxRegistrations[InvoiceSuitePointerUtils::getValue('documentpayertaxregistration')];

        $newTaxRegistrationType = $documentPayerTaxRegistration->getID()?->getSchemeID();
        $newTaxRegistrationId = $documentPayerTaxRegistration->getID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first address of the Payer party
     *
     * @return bool
     */
    public function firstDocumentPayerAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentpayeraddress'
        );
    }

    /**
     * Go to the next address of the Payer party
     *
     * @return bool
     */
    public function nextDocumentPayerAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentpayeraddress'
        );
    }

    /**
     * Get the address of the Payer party
     *
     * @param  null|string $newAddressLine1 __BT-X-498, From EXTENDED__ The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 __BT-X-499, From EXTENDED__ Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 __BT-X-500, From EXTENDED__ Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     __BT-X-497, From EXTENDED__ Zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         __BT-X-501, From EXTENDED__ Name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    __BT-X-502, From EXTENDED__ Country in which the party's address is located
     * @param  null|string $newSubDivision  __BT-X-503, From EXTENDED__ Region or federal state in which the party's address is located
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
    public function getDocumentPayerAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newAddressLine1 = null;
        $newAddressLine2 = null;
        $newAddressLine3 = null;
        $newPostcode = null;
        $newCity = null;
        $newCountryId = null;
        $newSubDivision = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAddressType>
         */
        $documentPayerAddresses = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getPostalTradeAddress() ?? []);

        /**
         * @var TradeAddressType
         */
        $documentPayerAddress = $documentPayerAddresses[InvoiceSuitePointerUtils::getValue('documentpayeraddress')];

        $newAddressLine1 = $documentPayerAddress->getLineOne()?->getValue();
        $newAddressLine2 = $documentPayerAddress->getLineTwo()?->getValue();
        $newAddressLine3 = $documentPayerAddress->getLineThree()?->getValue();
        $newPostcode = $documentPayerAddress->getPostcodeCode()?->getValue();
        $newCity = $documentPayerAddress->getCityName()?->getValue();
        $newCountryId = $documentPayerAddress->getCountryID()?->getValue();
        $newSubDivision = $documentPayerAddress->getCountrySubDivisionName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first the legal information of the Payer party
     *
     * @return bool
     */
    public function firstDocumentPayerLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentpayerlegalorganisation'
        );
    }

    /**
     * Go to the next the legal information of the Payer party
     *
     * @return bool
     */
    public function nextDocumentPayerLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentpayerlegalorganisation'
        );
    }

    /**
     * Get the legal information of the Payer party
     *
     * @param  null|string $newType __BT-X-480-0, From EXTENDED__ Type of the identification number of the legal registration of the party
     * @param  null|string $newId   __BT-X-480, From EXTENDED__ Identification number of the legal registration of the party
     * @param  null|string $newName __BT-X-477, From EXTENDED__ Name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    public function getDocumentPayerLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newId = null;
        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<LegalOrganizationType>
         */
        $documentPayerLegalOrganisations = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getSpecifiedLegalOrganization() ?? []);

        /**
         * @var LegalOrganizationType
         */
        $documentPayerLegalOrganisation = $documentPayerLegalOrganisations[InvoiceSuitePointerUtils::getValue('documentpayerlegalorganisation')];

        $newType = $documentPayerLegalOrganisation->getID()?->getSchemeID();
        $newId = $documentPayerLegalOrganisation->getID()?->getValue();
        $newName = $documentPayerLegalOrganisation->getTradingBusinessName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first contact information of the Payer party
     *
     * @return bool
     */
    public function firstDocumentPayerContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentpayercontact'
        );
    }

    /**
     * Go to the next contact information of the Payer party
     *
     * @return bool
     */
    public function nextDocumentPayerContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentpayercontact'
        );
    }

    /**
     * Get the contact information of the Payer party
     *
     * @param  null|string $newPersonName     __BT-X-484, From EXTENDED__ Name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName __BT-X-485, From EXTENDED__ Name of the department for the contact point
     * @param  null|string $newPhoneNumber    __BT-X-487, From EXTENDED__ Telephone number for the contact point
     * @param  null|string $newFaxNumber      __BT-X-488, From EXTENDED__ Fax number of the contact point
     * @param  null|string $newEmailAddress   __BT-X-489, From EXTENDED__ E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    public function getDocumentPayerContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newPersonName = null;
        $newDepartmentName = null;
        $newPhoneNumber = null;
        $newFaxNumber = null;
        $newEmailAddress = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeContactType>
         */
        $documentPayerContacts = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getDefinedTradeContact() ?? []);

        /**
         * @var TradeContactType
         */
        $documentPayerContact = $documentPayerContacts[InvoiceSuitePointerUtils::getValue('documentpayercontact')];

        $newPersonName = $documentPayerContact->getPersonName()?->getValue();
        $newDepartmentName = $documentPayerContact->getDepartmentName()?->getValue();
        $newPhoneNumber = $documentPayerContact->getTelephoneUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newFaxNumber = $documentPayerContact->getFaxUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newEmailAddress = $documentPayerContact->getEmailURIUniversalCommunication()?->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first communication information of the Payer party
     *
     * @return bool
     */
    public function firstDocumentPayerCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentpayercommunication'
        );
    }

    /**
     * Go to the next communication information of the Payer party
     *
     * @return bool
     */
    public function nextDocumentPayerCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentpayercommunication'
        );
    }

    /**
     * Get communication information of the Payer party
     *
     * @param  null|string $newType
     * @param  null|string $newUri
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    public function getDocumentPayerCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newUri = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<UniversalCommunicationType>
         */
        $documentPayerElectronicCommunications = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPayerTradeParty()?->getURIUniversalCommunication() ?? []);

        /**
         * @var UniversalCommunicationType
         */
        $documentPayerElectronicCommunication = $documentPayerElectronicCommunications[InvoiceSuitePointerUtils::getValue('documentpayercommunication')];

        $newType = $documentPayerElectronicCommunication->getURIID()?->getSchemeID();
        $newUri = $documentPayerElectronicCommunication->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Payment mean
     *
     * @return bool
     */
    public function firstDocumentPaymentMean(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedTradeSettlementPaymentMeans() ?? []
            ),
            'documentpaymentmean'
        );
    }

    /**
     * Go to the next Payment mean
     *
     * @return bool
     */
    public function nextDocumentPaymentMean(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedTradeSettlementPaymentMeans() ?? []
            ),
            'documentpaymentmean'
        );
    }

    /**
     * Get Payment mean
     *
     * @param  null|string $newTypeCode            __BT-81, From BASIC WL__ Expected or used means of payment expressed as a code
     * @param  null|string $newName                __BT-82, From EN 16931__ Expected or used means of payment expressed in text form
     * @param  null|string $newFinancialCardId     __BT-87, From EN 16931__ Primary account number (PAN) of the payment card
     * @param  null|string $newFinancialCardHolder __BT-88, From EN 16931__ Name of the payment card holder
     * @param  null|string $newBuyerIban           __BT-91, From BASIC WL__ Identifier of the account to be debited
     * @param  null|string $newPayeeIban           __BT-84, From BASIC WL__ Payment account identifier
     * @param  null|string $newPayeeAccountName    __BT-85, From EN 16931__ Name of the payment account
     * @param  null|string $newPayeeProprietaryId  __BT-84-0, From BASIC WL__ National account number (not for SEPA)
     * @param  null|string $newPayeeBic            __BT-86, From EN 16931__ Identifier of the payment service provider
     * @param  null|string $newPaymentReference    __BT-83, From BASIC WL__ Text value used to link the payment to the invoice issued by the seller
     * @param  null|string $newMandate             __BT-89, From BASIC WL__ Identification of the mandate reference
     * @param  null|string $newBuyerAccountName    __BT-216, From EXTENDED__ Name of the account to be debited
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
    public function getDocumentPaymentMean(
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
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTypeCode = null;
        $newName = null;
        $newFinancialCardId = null;
        $newFinancialCardHolder = null;
        $newBuyerIban = null;
        $newPayeeIban = null;
        $newPayeeAccountName = null;
        $newPayeeProprietaryId = null;
        $newPayeeBic = null;
        $newPaymentReference = null;
        $newMandate = null;
        $newBuyerAccountName = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeSettlementPaymentMeansType>
         */
        $documentPaymentMeans = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedTradeSettlementPaymentMeans() ?? [];

        /**
         * @var TradeSettlementPaymentMeansType
         */
        $documentPaymentMean = $documentPaymentMeans[InvoiceSuitePointerUtils::getValue('documentpaymentmean')];

        $newTypeCode = $documentPaymentMean->getTypeCode()?->getValue();
        $newName = $this->supportsAtLeastEn16931() ? ($documentPaymentMean->getInformation()?->getValue()) : null;
        $newFinancialCardId = $this->supportsAtLeastEn16931() ? ($documentPaymentMean->getApplicableTradeSettlementFinancialCard()?->getID()?->getValue()) : null;
        $newFinancialCardHolder = $this->supportsAtLeastEn16931() ? ($documentPaymentMean->getApplicableTradeSettlementFinancialCard()?->getCardholderName()?->getValue()) : null;
        $newBuyerIban = $documentPaymentMean->getPayerPartyDebtorFinancialAccount()?->getIBANID()?->getValue();
        $newBuyerAccountName = $documentPaymentMean->getPayerPartyDebtorFinancialAccount()?->getAccountName()?->getValue();
        $newPayeeIban = $documentPaymentMean->getPayeePartyCreditorFinancialAccount()?->getIBANID()?->getValue();
        $newPayeeAccountName = $this->supportsAtLeastEn16931() ? ($documentPaymentMean->getPayeePartyCreditorFinancialAccount()?->getAccountName()?->getValue()) : null;
        $newPayeeProprietaryId = $documentPaymentMean->getPayeePartyCreditorFinancialAccount()?->getProprietaryID()?->getValue();
        $newPayeeBic = $this->supportsAtLeastEn16931() ? ($documentPaymentMean->getPayeeSpecifiedCreditorFinancialInstitution()?->getBICID()?->getValue()) : null;
        $newPaymentReference = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPaymentReference()?->getValue();

        $paymentTerms = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedTradePaymentTerms() ?? []);
        $paymentTerms = InvoiceSuiteArrayUtils::filter($paymentTerms, static fn (TradePaymentTermsType $paymentTerm): bool => ($paymentTerm->getDirectDebitMandateID()?->getValue() ?? '') !== '');

        $paymentTerm = InvoiceSuiteArrayUtils::first($paymentTerms);

        $newMandate = false !== $paymentTerm ? ($paymentTerm->getDirectDebitMandateID()?->getValue()) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Unique bank details of the payee or the seller
     *
     * @return bool
     */
    public function firstDocumentPaymentCreditorReferenceID(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getCreditorReferenceID() ?? []
            ),
            'documentcreditorreference'
        );
    }

    /**
     * Go to the next Unique bank details of the payee or the seller
     *
     * @return bool
     */
    public function nextDocumentPaymentCreditorReferenceID(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getCreditorReferenceID() ?? []
            ),
            'documentcreditorreference'
        );
    }

    /**
     * Get Unique bank details of the payee or the seller
     *
     * @param  null|string $newId __BT-90, From BASIC WL__ Creditor identifier
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentPaymentCreditorReferenceID(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentCreditorReferences = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getCreditorReferenceID() ?? []);

        /**
         * @var IDType
         */
        $documentCreditorReference = $documentCreditorReferences[InvoiceSuitePointerUtils::getValue('documentcreditorreference')];

        $newId = $documentCreditorReference->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first link to the invoice issued by the seller
     *
     * @return bool
     */
    public function firstDocumentPaymentReference(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPaymentReference() ?? []
            ),
            'documentpaymentreference'
        );
    }

    /**
     * Go to the next link to the invoice issued by the seller
     *
     * @return bool
     */
    public function nextDocumentPaymentReference(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPaymentReference() ?? []
            ),
            'documentpaymentreference'
        );
    }

    /**
     * Get a link to the invoice issued by the seller
     *
     * @param  null|string $newId __BT-83, From BASIC WL__ A text value used to link the payment to the invoice issued by the seller
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentPaymentReference(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $documentPaymentReferences = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getPaymentReference() ?? []);

        /**
         * @var IDType
         */
        $documentPaymentReference = $documentPaymentReferences[InvoiceSuitePointerUtils::getValue('documentpaymentreference')];

        $newId = $documentPaymentReference->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first payment term
     *
     * @return bool
     */
    public function firstDocumentPaymentTerm(): bool
    {
        InvoiceSuitePointerUtils::resetSingle('documentpaymenttermpaymentdiscount');
        InvoiceSuitePointerUtils::resetSingle('documentpaymenttermpaymentpenalty');

        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::limitToOneWhen(
                $this->supportsNotAtLeastExtended(),
                InvoiceSuiteArrayUtils::ensure(
                    $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedTradePaymentTerms() ?? []
                )
            ),
            'documentpaymentterm'
        );
    }

    /**
     * Go to the next payment term
     *
     * @return bool
     */
    public function nextDocumentPaymentTerm(): bool
    {
        InvoiceSuitePointerUtils::resetSingle('documentpaymenttermpaymentdiscount');
        InvoiceSuitePointerUtils::resetSingle('documentpaymenttermpaymentpenalty');

        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::limitToOneWhen(
                $this->supportsNotAtLeastExtended(),
                InvoiceSuiteArrayUtils::ensure(
                    $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedTradePaymentTerms() ?? []
                )
            ),
            'documentpaymentterm'
        );
    }

    /**
     * Get payment term
     *
     * @param  null|string            $newDescription __BT-20, From _BASIC WL__ Text description of the payment terms
     * @param  null|DateTimeInterface $newDueDate     __BT-9, From BASIC WL__ Date by which payment is due
     * @param  null|string            $newMandate     __BT-89, From BASIC WL__ Identification of the mandate reference
     * @return static
     *
     * @param-out null|string            $newDescription
     * @param-out null|DateTimeInterface $newDueDate
     * @param-out null|string            $newMandate
     *
     * @throws ValueError
     */
    public function getDocumentPaymentTerm(
        ?string &$newDescription,
        ?DateTimeInterface &$newDueDate,
        ?string &$newMandate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        InvoiceSuitePointerUtils::resetSingle('documentpaymenttermpaymentdiscount');
        InvoiceSuitePointerUtils::resetSingle('documentpaymenttermpaymentpenalty');

        $newDescription = null;
        $newDueDate = null;
        $newMandate = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradePaymentTermsType>
         */
        $documentPaymentTerms = InvoiceSuiteArrayUtils::limitToOneWhen(
            $this->supportsNotAtLeastExtended(),
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedTradePaymentTerms() ?? []
            )
        );

        /**
         * @var TradePaymentTermsType
         */
        $documentPaymentTerm = $documentPaymentTerms[InvoiceSuitePointerUtils::getValue('documentpaymentterm')];

        $newDescription = $documentPaymentTerm->getDescription()?->getValue();
        $newDueDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentPaymentTerm->getDueDateDateTime()?->getDateTimeString()?->getValue() ?? '',
            $documentPaymentTerm->getDueDateDateTime()?->getDateTimeString()?->getFormat() ?? '',
        );
        $newMandate = $documentPaymentTerm->getDirectDebitMandateID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first payment discount term in latest resolved payment term
     *
     * @return bool
     */
    public function firstDocumentPaymentDiscountTermsInLastPaymentTerm(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        /**
         * @var array<TradePaymentTermsType>
         */
        $documentPaymentTerms = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedTradePaymentTerms() ?? []);

        /**
         * @var TradePaymentTermsType
         */
        $documentPaymentTerm = $documentPaymentTerms[InvoiceSuitePointerUtils::getValue('documentpaymentterm')];

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $documentPaymentTerm->getApplicableTradePaymentDiscountTerms() ?? []
            ),
            'documentpaymenttermpaymentdiscount'
        );
    }

    /**
     * Go to the last payment discount term in latest resolved payment term
     *
     * @return bool
     */
    public function nextDocumentPaymentDiscountTermsInLastPaymentTerm(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        /**
         * @var array<TradePaymentTermsType>
         */
        $documentPaymentTerms = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedTradePaymentTerms() ?? []);

        /**
         * @var TradePaymentTermsType
         */
        $documentPaymentTerm = $documentPaymentTerms[InvoiceSuitePointerUtils::getValue('documentpaymentterm')];

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $documentPaymentTerm->getApplicableTradePaymentDiscountTerms() ?? []
            ),
            'documentpaymenttermpaymentdiscount'
        );
    }

    /**
     * Get payment discount terms in latest resolved payment terms
     *
     * @param  null|float             $newBaseAmount      __BT-X-285, From EXTENDED__ Base amount of the payment discount
     * @param  null|float             $newDiscountAmount  __BT-X-287, From EXTENDED__ Amount of the payment discount
     * @param  null|float             $newDiscountPercent __BT-X-286, From EXTENDED__ Percentage of the payment discount
     * @param  null|DateTimeInterface $newBaseDate        __BT-X-282, From EXTENDED__ Due date reference date
     * @param  null|float             $newBasePeriod      __BT-X-283, From EXTENDED__ Maturity period (basis)
     * @param  null|string            $newBasePeriodUnit  __BT-X-284, From EXTENDED__ Maturity period (unit)
     * @return static
     *
     * @param-out null|float             $newBaseAmount
     * @param-out null|float             $newDiscountAmount
     * @param-out null|float             $newDiscountPercent
     * @param-out null|DateTimeInterface $newBaseDate
     * @param-out null|float             $newBasePeriod
     * @param-out null|string            $newBasePeriodUnit
     *
     * @throws ValueError
     */
    public function getDocumentPaymentDiscountTermsInLastPaymentTerm(
        ?float &$newBaseAmount,
        ?float &$newDiscountAmount,
        ?float &$newDiscountPercent,
        ?DateTimeInterface &$newBaseDate,
        ?float &$newBasePeriod,
        ?string &$newBasePeriodUnit
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newBaseAmount = null;
        $newDiscountAmount = null;
        $newDiscountPercent = null;
        $newBaseDate = null;
        $newBasePeriod = null;
        $newBasePeriodUnit = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradePaymentTermsType>
         */
        $documentPaymentTerms = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedTradePaymentTerms() ?? []);

        /**
         * @var TradePaymentTermsType
         */
        $documentPaymentTerm = $documentPaymentTerms[InvoiceSuitePointerUtils::getValue('documentpaymentterm')];

        /**
         * @var array<TradePaymentDiscountTermsType>
         */
        $documentPaymentTermsPaymentDiscountTerms = InvoiceSuiteArrayUtils::ensure($documentPaymentTerm->getApplicableTradePaymentDiscountTerms() ?? []);

        /**
         * @var TradePaymentDiscountTermsType
         */
        $documentPaymentTermsPaymentDiscountTerm = $documentPaymentTermsPaymentDiscountTerms[InvoiceSuitePointerUtils::getValue('documentpaymenttermpaymentdiscount')];

        $newBaseAmount = $documentPaymentTermsPaymentDiscountTerm->getBasisAmount()?->getValue();
        $newDiscountAmount = $documentPaymentTermsPaymentDiscountTerm->getActualDiscountAmount()?->getValue();
        $newDiscountPercent = $documentPaymentTermsPaymentDiscountTerm->getCalculationPercent()?->getValue();
        $newBaseDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentPaymentTermsPaymentDiscountTerm->getBasisDateTime()?->getDateTimeString()?->getValue(),
            $documentPaymentTermsPaymentDiscountTerm->getBasisDateTime()?->getDateTimeString()?->getFormat(),
        );
        $newBasePeriod = $documentPaymentTermsPaymentDiscountTerm->getBasisPeriodMeasure()?->getValue();
        $newBasePeriodUnit = $documentPaymentTermsPaymentDiscountTerm->getBasisPeriodMeasure()?->getUnitCode();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first payment penalty term in latest resolved payment term
     *
     * @return bool
     */
    public function firstDocumentPaymentPenaltyTermsInLastPaymentTerm(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        /**
         * @var array<TradePaymentTermsType>
         */
        $documentPaymentTerms = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedTradePaymentTerms() ?? []);

        /**
         * @var TradePaymentTermsType
         */
        $documentPaymentTerm = $documentPaymentTerms[InvoiceSuitePointerUtils::getValue('documentpaymentterm')];

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $documentPaymentTerm->getApplicableTradePaymentPenaltyTerms() ?? []
            ),
            'documentpaymenttermpaymentpenalty'
        );
    }

    /**
     * Go to the last payment penalty term in latest resolved payment term
     *
     * @return bool
     */
    public function nextDocumentPaymentPenaltyTermsInLastPaymentTerm(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        /**
         * @var array<TradePaymentTermsType>
         */
        $documentPaymentTerms = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedTradePaymentTerms() ?? []);

        /**
         * @var TradePaymentTermsType
         */
        $documentPaymentTerm = $documentPaymentTerms[InvoiceSuitePointerUtils::getValue('documentpaymentterm')];

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $documentPaymentTerm->getApplicableTradePaymentPenaltyTerms() ?? []
            ),
            'documentpaymenttermpaymentpenalty'
        );
    }

    /**
     * Get payment penalty terms in latest resolved payment terms
     *
     * @param  null|float             $newBaseAmount     __BT-X-285, From EXTENDED__ Base amount of the payment penalty
     * @param  null|float             $newPenaltyAmount  __BT-X-287, From EXTENDED__ Amount of the payment penalty
     * @param  null|float             $newPenaltyPercent __BT-X-286, From EXTENDED__ Percentage of the payment penalty
     * @param  null|DateTimeInterface $newBaseDate       __BT-X-282, From EXTENDED__ Due date reference date
     * @param  null|float             $newBasePeriod     __BT-X-283, From EXTENDED__ Maturity period (basis)
     * @param  null|string            $newBasePeriodUnit __BT-X-284, From EXTENDED__ Maturity period (unit)
     * @return static
     *
     * @param-out null|float             $newBaseAmount
     * @param-out null|float             $newPenaltyAmount
     * @param-out null|float             $newPenaltyPercent
     * @param-out null|DateTimeInterface $newBaseDate
     * @param-out null|float             $newBasePeriod
     * @param-out null|string            $newBasePeriodUnit
     *
     * @throws ValueError
     */
    public function getDocumentPaymentPenaltyTermsInLastPaymentTerm(
        ?float &$newBaseAmount,
        ?float &$newPenaltyAmount,
        ?float &$newPenaltyPercent,
        ?DateTimeInterface &$newBaseDate,
        ?float &$newBasePeriod,
        ?string &$newBasePeriodUnit
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newBaseAmount = null;
        $newPenaltyAmount = null;
        $newPenaltyPercent = null;
        $newBaseDate = null;
        $newBasePeriod = null;
        $newBasePeriodUnit = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradePaymentTermsType>
         */
        $documentPaymentTerms = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedTradePaymentTerms() ?? []);

        /**
         * @var TradePaymentTermsType
         */
        $documentPaymentTerm = $documentPaymentTerms[InvoiceSuitePointerUtils::getValue('documentpaymentterm')];

        /**
         * @var array<TradePaymentPenaltyTermsType>
         */
        $documentPaymentTermsPaymentPenaltyTerms = InvoiceSuiteArrayUtils::ensure($documentPaymentTerm->getApplicableTradePaymentPenaltyTerms() ?? []);

        /**
         * @var TradePaymentPenaltyTermsType
         */
        $documentPaymentTermsPaymentPenaltyTerm = $documentPaymentTermsPaymentPenaltyTerms[InvoiceSuitePointerUtils::getValue('documentpaymenttermpaymentpenalty')];

        $newBaseAmount = $documentPaymentTermsPaymentPenaltyTerm->getBasisAmount()?->getValue();
        $newPenaltyAmount = $documentPaymentTermsPaymentPenaltyTerm->getActualPenaltyAmount()?->getValue();
        $newPenaltyPercent = $documentPaymentTermsPaymentPenaltyTerm->getCalculationPercent()?->getValue();
        $newBaseDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentPaymentTermsPaymentPenaltyTerm->getBasisDateTime()?->getDateTimeString()?->getValue(),
            $documentPaymentTermsPaymentPenaltyTerm->getBasisDateTime()?->getDateTimeString()?->getFormat(),
        );
        $newBasePeriod = $documentPaymentTermsPaymentPenaltyTerm->getBasisPeriodMeasure()?->getValue();
        $newBasePeriodUnit = $documentPaymentTermsPaymentPenaltyTerm->getBasisPeriodMeasure()?->getUnitCode();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Document Tax Breakdown
     *
     * @return bool
     */
    public function firstDocumentTax(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getApplicableTradeTax() ?? []
            ),
            'documenttax'
        );
    }

    /**
     * Go to the next Document Tax Breakdown
     *
     * @return bool
     */
    public function nextDocumentTax(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getApplicableTradeTax() ?? []
            ),
            'documenttax'
        );
    }

    /**
     * Get Document Tax Breakdown
     *
     * @param  null|string            $newTaxCategory         __BT-118, From BASIC WL__ Coded description of the tax category
     * @param  null|string            $newTaxType             __BT-118-0, From BASIC WL__ Coded description of the tax type
     * @param  null|float             $newBasisAmount         __BT-116, From BASIC WL__ Tax base amount
     * @param  null|float             $newTaxAmount           __BT-117, From BASIC WL__ Tax total amount
     * @param  null|float             $newTaxPercent          __BT-119, From BASIC WL__ Tax Rate (Percentage)
     * @param  null|string            $newExemptionReason     __BT-120, From BASIC WL__ Reason for tax exemption (free text)
     * @param  null|string            $newExemptionReasonCode __BT-121, From BASIC WL__ Reason for tax exemption (Code)
     * @param  null|DateTimeInterface $newTaxDueDate          __BT-7-00, From EN 16931__ Date on which tax is due
     * @param  null|string            $newTaxDueCode          __BT-8, From BASIC WL__ Code for the date on which tax is due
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
     *
     * @throws ValueError
     */
    public function getDocumentTax(
        ?string &$newTaxCategory,
        ?string &$newTaxType,
        ?float &$newBasisAmount,
        ?float &$newTaxAmount,
        ?float &$newTaxPercent,
        ?string &$newExemptionReason,
        ?string &$newExemptionReasonCode,
        ?DateTimeInterface &$newTaxDueDate,
        ?string &$newTaxDueCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxCategory = null;
        $newTaxType = null;
        $newBasisAmount = null;
        $newTaxAmount = null;
        $newTaxPercent = null;
        $newExemptionReason = null;
        $newExemptionReasonCode = null;
        $newTaxDueDate = null;
        $newTaxDueCode = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeTaxType>
         */
        $documentTaxes = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getApplicableTradeTax() ?? []);

        /**
         * @var TradeTaxType
         */
        $documentTax = $documentTaxes[InvoiceSuitePointerUtils::getValue('documenttax')];

        $newTaxCategory = $documentTax->getCategoryCode()?->getValue();
        $newTaxType = $documentTax->getTypeCode()?->getValue();
        $newBasisAmount = $documentTax->getBasisAmount()?->getValue();
        $newTaxAmount = $documentTax->getCalculatedAmount()?->getValue();
        $newTaxPercent = $documentTax->getRateApplicablePercent()?->getValue();
        $newExemptionReason = $documentTax->getExemptionReason()?->getValue();
        $newExemptionReasonCode = $documentTax->getExemptionReasonCode()?->getValue();
        $newTaxDueDate = $this->supportsAtLeastEn16931() ? InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentTax->getTaxPointDate()?->getDateString()?->getValue(),
            $documentTax->getTaxPointDate()?->getDateString()?->getFormat()
        ) : null;
        $newTaxDueCode = $documentTax->getDueDateTypeCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Document Allowance/Charge
     *
     * @return bool
     */
    public function firstDocumentAllowanceCharge(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedTradeAllowanceCharge() ?? []
            ),
            'documentallowancecharge'
        );
    }

    /**
     * Go to the next Document Allowance/Charge
     *
     * @return bool
     */
    public function nextDocumentAllowanceCharge(): bool
    {
        if ($this->supportsNotAtLeastBasicWl()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedTradeAllowanceCharge() ?? []
            ),
            'documentallowancecharge'
        );
    }

    /**
     * Get Document Allowance/Charge
     *
     * @param  null|bool   $newChargeIndicator           __BT-20-1/BT-21-1, From BASIC WL__ Switch that indicates whether the following data refer to an surcharge or a discount, true means that this an charge
     * @param  null|float  $newAllowanceChargeAmount     __BT-92/BT-99, From BASIC WL__ Amount of the surcharge or discount
     * @param  null|float  $newAllowanceChargeBaseAmount __BT-93/BT-100, From BASIC WL__ The base amount that may be used in conjunction with the percentage of the surcharge or discount
     * @param  null|string $newTaxCategory               __BT-95/BT-102, From BASIC WL__ Coded description of the tax category
     * @param  null|string $newTaxType                   __BT-95-0/BT-102-0, From BASIC WL__ Coded description of the tax type
     * @param  null|float  $newTaxPercent                __BT-96/BT-103, From BASIC WL__ Tax Rate (Percentage)
     * @param  null|string $newAllowanceChargeReason     __BT-98/BT-105, From BASIC WL__ Reason given in text form for the surcharge or discount
     * @param  null|string $newAllowanceChargeReasonCode __BT-97/BT-104, From BASIC WL__ Reason given as a code for the surcharge or discount
     * @param  null|float  $newAllowanceChargePercent    __BT-94/BT-101, From BASIC WL__ Percentage that may be used, in conjunction with the document level allowance base amount, to calculate the document level allowance or charge amount. To state 20%, use value 20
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
    public function getDocumentAllowanceCharge(
        ?bool &$newChargeIndicator,
        ?float &$newAllowanceChargeAmount,
        ?float &$newAllowanceChargeBaseAmount,
        ?string &$newTaxCategory,
        ?string &$newTaxType,
        ?float &$newTaxPercent,
        ?string &$newAllowanceChargeReason,
        ?string &$newAllowanceChargeReasonCode,
        ?float &$newAllowanceChargePercent
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newChargeIndicator = null;
        $newAllowanceChargeAmount = null;
        $newAllowanceChargeBaseAmount = null;
        $newTaxCategory = null;
        $newTaxType = null;
        $newTaxPercent = null;
        $newAllowanceChargeReason = null;
        $newAllowanceChargeReasonCode = null;
        $newAllowanceChargePercent = null;

        if ($this->supportsNotAtLeastBasicWlWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAllowanceChargeType>
         */
        $documentAllowanceCharges = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedTradeAllowanceCharge() ?? []);

        /**
         * @var TradeAllowanceChargeType
         */
        $documentAllowanceCharge = $documentAllowanceCharges[InvoiceSuitePointerUtils::getValue('documentallowancecharge')];

        $newChargeIndicator = $documentAllowanceCharge->getChargeIndicator()?->getIndicator();
        $newAllowanceChargeAmount = $documentAllowanceCharge->getActualAmount()?->getValue();
        $newAllowanceChargeBaseAmount = $documentAllowanceCharge->getBasisAmount()?->getValue();
        $newTaxCategory = $documentAllowanceCharge->getCategoryTradeTax()?->getCategoryCode()?->getValue();
        $newTaxType = $documentAllowanceCharge->getCategoryTradeTax()?->getTypeCode()?->getValue();
        $newTaxPercent = $documentAllowanceCharge->getCategoryTradeTax()?->getRateApplicablePercent()?->getValue();
        $newAllowanceChargeReason = $documentAllowanceCharge->getReason()?->getValue();
        $newAllowanceChargeReasonCode = $documentAllowanceCharge->getReasonCode()?->getValue();
        $newAllowanceChargePercent = $documentAllowanceCharge->getCalculationPercent()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Document Logistic Service Charge
     *
     * @return bool
     */
    public function firstDocumentLogisticServiceCharge(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedLogisticsServiceCharge() ?? []
            ),
            'documentlogservicecharge'
        );
    }

    /**
     * Go to the next Document Logistic Service Charge
     *
     * @return bool
     */
    public function nextDocumentLogisticServiceCharge(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedLogisticsServiceCharge() ?? []
            ),
            'documentlogservicecharge'
        );
    }

    /**
     * Get Document Logistic Service Charge
     *
     * @param  null|float  $newChargeAmount __BT-X-272, From EXTENDED__ Amount of the service fee
     * @param  null|string $newDescription  __BT-X-271, From EXTENDED__ Identification of the service fee
     * @param  null|string $newTaxCategory  __BT-X-273, From EXTENDED__ Coded description of the tax category
     * @param  null|string $newTaxType      __BT-X-273-0, From EXTENDED__ Coded description of the tax type
     * @param  null|float  $newTaxPercent   __BT-X-274, From EXTENDED__ Tax Rate (Percentage)
     * @return static
     *
     * @param-out null|float  $newChargeAmount
     * @param-out null|string $newDescription
     * @param-out null|string $newTaxCategory
     * @param-out null|string $newTaxType
     * @param-out null|float  $newTaxPercent
     */
    public function getDocumentLogisticServiceCharge(
        ?float &$newChargeAmount,
        ?string &$newDescription,
        ?string &$newTaxCategory,
        ?string &$newTaxType,
        ?float &$newTaxPercent
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newChargeAmount = null;
        $newDescription = null;
        $newTaxCategory = null;
        $newTaxType = null;
        $newTaxPercent = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<LogisticsServiceChargeType>
         */
        $documentLogisticServiceCharges = InvoiceSuiteArrayUtils::ensure($this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedLogisticsServiceCharge() ?? []);

        /**
         * @var LogisticsServiceChargeType
         */
        $documentLogisticServiceCharge = $documentLogisticServiceCharges[InvoiceSuitePointerUtils::getValue('documentlogservicecharge')];

        $documentLogisticServiceChargeTaxes = $documentLogisticServiceCharge->getAppliedTradeTax() ?? [];
        $documentLogisticServiceChargeTax = InvoiceSuiteArrayUtils::first($documentLogisticServiceChargeTaxes);

        $newChargeAmount = $documentLogisticServiceCharge->getAppliedAmount()?->getValue();
        $newDescription = $documentLogisticServiceCharge->getDescription()?->getValue();
        $newTaxCategory = false !== $documentLogisticServiceChargeTax ? ($documentLogisticServiceChargeTax->getCategoryCode()?->getValue()) : null;
        $newTaxType = false !== $documentLogisticServiceChargeTax ? ($documentLogisticServiceChargeTax->getTypeCode()?->getValue()) : null;
        $newTaxPercent = false !== $documentLogisticServiceChargeTax ? ($documentLogisticServiceChargeTax->getRateApplicablePercent()?->getValue()) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the document summation
     *
     * @param  null|float $newNetAmount           __BT-106, From BASIC WL__ Sum of the net amounts of all invoice lines
     * @param  null|float $newChargeTotalAmount   __BT-108, From BASIC WL__ Sum of the charges
     * @param  null|float $newDiscountTotalAmount __BT-107, From BASIC WL__ Sum of the discounts
     * @param  null|float $newTaxBasisAmount      __BT-109, From MINIMUM__ Total invoice amount excluding sales tax
     * @param  null|float $newTaxTotalAmount      __BT-110, From MINIMUM__ Total amount of the invoice sales tax (in the invoice currency)
     * @param  null|float $newTaxTotalAmount2     __BT-111, From BASIC WL__ Total amount of the invoice sales tax (in the ledger currency)
     * @param  null|float $newGrossAmount         __BT-112, From MINIMUM__ Total invoice amount including sales tax
     * @param  null|float $newDueAmount           __BT-115, From MINIMUM__ Payment amount due
     * @param  null|float $newPrepaidAmount       __BT-113, From BASIC WL__ Prepayment amount
     * @param  null|float $newRoungingAmount      __BT-114, From EN16931__ Rounding amount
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
    public function getDocumentSummation(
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
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newNetAmount = null;
        $newChargeTotalAmount = null;
        $newDiscountTotalAmount = null;
        $newTaxBasisAmount = null;
        $newTaxTotalAmount = null;
        $newTaxTotalAmount2 = null;
        $newGrossAmount = null;
        $newDueAmount = null;
        $newPrepaidAmount = null;
        $newRoungingAmount = null;

        if ($this->supportsNotAtLeastMinimumWithTrace(__METHOD__)) {
            return $this;
        }

        $documentSummation = $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedTradeSettlementHeaderMonetarySummation();

        $taxTotalAmounts = $documentSummation?->getTaxTotalAmount() ?? [];
        $taxTotalAmount = InvoiceSuiteArrayUtils::first($taxTotalAmounts);
        $taxTotalAmount2 = InvoiceSuiteArrayUtils::next($taxTotalAmounts);

        $newNetAmount = $this->supportsAtLeastBasicWl() ? ($documentSummation?->getLineTotalAmount()?->getValue()) : null;
        $newChargeTotalAmount = $this->supportsAtLeastBasicWl() ? ($documentSummation?->getChargeTotalAmount()?->getValue()) : null;
        $newDiscountTotalAmount = $this->supportsAtLeastBasicWl() ? ($documentSummation?->getAllowanceTotalAmount()?->getValue()) : null;
        $newTaxBasisAmount = $documentSummation?->getTaxBasisTotalAmount()?->getValue();
        $newTaxTotalAmount = false !== $taxTotalAmount ? ($taxTotalAmount->getValue()) : null;
        $newTaxTotalAmount2 = $this->supportsAtLeastBasicWl() ? (false !== $taxTotalAmount2 ? ($taxTotalAmount2->getValue()) : null) : null;
        $newGrossAmount = $documentSummation?->getGrandTotalAmount()?->getValue();
        $newDueAmount = $documentSummation?->getDuePayableAmount()?->getValue();
        $newPrepaidAmount = $this->supportsAtLeastBasicWl() ? ($documentSummation?->getTotalPrepaidAmount()?->getValue()) : null;
        $newRoungingAmount = $documentSummation?->getRoundingAmount()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first specified advance payment
     *
     * @return bool
     */
    public function firstDocumentSpecifiedAdvancePayment(): bool
    {
        InvoiceSuitePointerUtils::resetSingle('documentspecifiedadvancepaymentincludedtradetax');

        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedAdvancePayment() ?? []
            ),
            'documentspecifiedadvancepayment'
        );
    }

    /**
     * Go to the next specified advance payment
     *
     * @return bool
     */
    public function nextDocumentSpecifiedAdvancePayment(): bool
    {
        InvoiceSuitePointerUtils::resetSingle('documentspecifiedadvancepaymentincludedtradetax');

        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedAdvancePayment() ?? []
            ),
            'documentspecifiedadvancepayment'
        );
    }

    /**
     * Get the current specified advance payment
     *
     * @param  null|float             $newPaidAmount                __BT-X-291, From EXTENDED__ Amount of the advance payment
     * @param  null|DateTimeInterface $newFormattedReceivedDateTime __BT-X-292, From EXTENDED__ Date on which the advance payment was received
     * @return static
     *
     * @param-out null|float             $newPaidAmount
     * @param-out null|DateTimeInterface $newFormattedReceivedDateTime
     *
     * @throws ValueError
     */
    public function getDocumentSpecifiedAdvancePayment(
        ?float &$newPaidAmount,
        ?DateTimeInterface &$newFormattedReceivedDateTime
    ): static {
        $this->traceMethodEnter(__METHOD__);

        InvoiceSuitePointerUtils::resetSingle('documentspecifiedadvancepaymentincludedtradetax');

        $newPaidAmount = null;
        $newFormattedReceivedDateTime = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<AdvancePaymentType>
         */
        $specifiedAdvancePayments = InvoiceSuiteArrayUtils::ensure(
            $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedAdvancePayment() ?? []
        );

        /**
         * @var AdvancePaymentType
         */
        $specifiedAdvancePayment = $specifiedAdvancePayments[InvoiceSuitePointerUtils::getValue('documentspecifiedadvancepayment')];

        $newPaidAmount = $specifiedAdvancePayment->getPaidAmount()?->getValue();
        $newFormattedReceivedDateTime = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $specifiedAdvancePayment->getFormattedReceivedDateTime()?->getDateTimeString()?->getValue() ?? '',
            $specifiedAdvancePayment->getFormattedReceivedDateTime()?->getDateTimeString()?->getFormat() ?? ''
        );

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first tax information in the current specified advance payment
     *
     * @return bool
     */
    public function firstDocumentSpecifiedAdvancePaymentIncludedTradeTax(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        /**
         * @var array<AdvancePaymentType>
         */
        $specifiedAdvancePayments = InvoiceSuiteArrayUtils::ensure(
            $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedAdvancePayment() ?? []
        );

        /**
         * @var AdvancePaymentType
         */
        $specifiedAdvancePayment = $specifiedAdvancePayments[InvoiceSuitePointerUtils::getValue('documentspecifiedadvancepayment')];

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure($specifiedAdvancePayment->getIncludedTradeTax() ?? []),
            'documentspecifiedadvancepaymentincludedtradetax'
        );
    }

    /**
     * Go to the next tax information in the current specified advance payment
     *
     * @return bool
     */
    public function nextDocumentSpecifiedAdvancePaymentIncludedTradeTax(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        /**
         * @var array<AdvancePaymentType>
         */
        $specifiedAdvancePayments = InvoiceSuiteArrayUtils::ensure(
            $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedAdvancePayment() ?? []
        );

        /**
         * @var AdvancePaymentType
         */
        $specifiedAdvancePayment = $specifiedAdvancePayments[InvoiceSuitePointerUtils::getValue('documentspecifiedadvancepayment')];

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure($specifiedAdvancePayment->getIncludedTradeTax() ?? []),
            'documentspecifiedadvancepaymentincludedtradetax'
        );
    }

    /**
     * Get tax information from the current specified advance payment
     *
     * @param  null|string $newTaxCategory         __BT-X-296, From EXTENDED__ Coded description of the tax category
     * @param  null|string $newTaxType             __BT-X-294, From EXTENDED__ Coded description of the tax type
     * @param  null|float  $newTaxAmount           __BT-X-293, From EXTENDED__ Tax amount included in the advance payment
     * @param  null|float  $newTaxPercent          __BT-X-298, From EXTENDED__ Tax rate (percentage)
     * @param  null|string $newExemptionReason     __BT-X-295, From EXTENDED__ Reason for tax exemption (free text)
     * @param  null|string $newExemptionReasonCode __BT-X-297, From EXTENDED__ Reason for tax exemption (code)
     * @return static
     *
     * @param-out null|string $newTaxCategory
     * @param-out null|string $newTaxType
     * @param-out null|float  $newTaxAmount
     * @param-out null|float  $newTaxPercent
     * @param-out null|string $newExemptionReason
     * @param-out null|string $newExemptionReasonCode
     */
    public function getDocumentSpecifiedAdvancePaymentIncludedTradeTax(
        ?string &$newTaxCategory,
        ?string &$newTaxType,
        ?float &$newTaxAmount,
        ?float &$newTaxPercent,
        ?string &$newExemptionReason,
        ?string &$newExemptionReasonCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxCategory = null;
        $newTaxType = null;
        $newTaxAmount = null;
        $newTaxPercent = null;
        $newExemptionReason = null;
        $newExemptionReasonCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<AdvancePaymentType>
         */
        $specifiedAdvancePayments = InvoiceSuiteArrayUtils::ensure(
            $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedAdvancePayment() ?? []
        );

        /**
         * @var AdvancePaymentType
         */
        $specifiedAdvancePayment = $specifiedAdvancePayments[InvoiceSuitePointerUtils::getValue('documentspecifiedadvancepayment')];

        /**
         * @var array<TradeTaxType>
         */
        $includedTradeTaxes = InvoiceSuiteArrayUtils::ensure($specifiedAdvancePayment->getIncludedTradeTax() ?? []);

        /**
         * @var TradeTaxType
         */
        $includedTradeTax = $includedTradeTaxes[InvoiceSuitePointerUtils::getValue('documentspecifiedadvancepaymentincludedtradetax')];

        $newTaxCategory = $includedTradeTax->getCategoryCode()?->getValue();
        $newTaxType = $includedTradeTax->getTypeCode()?->getValue();
        $newTaxAmount = $includedTradeTax->getCalculatedAmount()?->getValue();
        $newTaxPercent = $includedTradeTax->getRateApplicablePercent()?->getValue();
        $newExemptionReason = $includedTradeTax->getExemptionReason()?->getValue();
        $newExemptionReasonCode = $includedTradeTax->getExemptionReasonCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the invoice reference from the current specified advance payment
     *
     * @param  null|string            $newReferenceNumber __BT-X-558, From EXTENDED__ Reference number
     * @param  null|DateTimeInterface $newReferenceDate   __BT-X-560, From EXTENDED__ Issue date of the reference
     * @param  null|string            $newTypeCode        __BT-X-559, From EXTENDED__ Type of the referenced document
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     * @param-out null|string            $newTypeCode
     *
     * @throws ValueError
     */
    public function getDocumentSpecifiedAdvancePaymentInvoiceSpecifiedReferencedDocument(
        ?string &$newReferenceNumber,
        ?DateTimeInterface &$newReferenceDate,
        ?string &$newTypeCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceDate = null;
        $newTypeCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<AdvancePaymentType>
         */
        $specifiedAdvancePayments = InvoiceSuiteArrayUtils::ensure(
            $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getApplicableHeaderTradeSettlement()?->getSpecifiedAdvancePayment() ?? []
        );

        /**
         * @var AdvancePaymentType
         */
        $specifiedAdvancePayment = $specifiedAdvancePayments[InvoiceSuitePointerUtils::getValue('documentspecifiedadvancepayment')];
        $invoiceReference = $specifiedAdvancePayment->getInvoiceSpecifiedReferencedDocument();

        $newReferenceNumber = $invoiceReference?->getIssuerAssignedID()?->getValue();
        $newReferenceDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $invoiceReference?->getFormattedIssueDateTime()?->getDateTimeString()?->getValue() ?? '',
            $invoiceReference?->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat() ?? ''
        );
        $newTypeCode = $invoiceReference?->getTypeCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first document position
     *
     * @return bool
     */
    public function firstDocumentPosition(): bool
    {
        $this->resetCurrentDocumentPositionSubPointers();

        if ($this->supportsNotAtLeastBasic()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getIncludedSupplyChainTradeLineItem() ?? []
            ),
            'documentposition'
        );
    }

    /**
     * Go to the next document position
     *
     * @return bool
     */
    public function nextDocumentPosition(): bool
    {
        $this->resetCurrentDocumentPositionSubPointers();

        if ($this->supportsNotAtLeastBasic()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getIncludedSupplyChainTradeLineItem() ?? []
            ),
            'documentposition'
        );
    }

    /**
     * Get position general information
     *
     * @param  null|string $newPositionId           __BT-126, From BASIC__ Identification of the position
     * @param  null|string $newParentPositionId     __BT-X-304, From EXTENDED__ Identification of the parent position
     * @param  null|string $newLineStatusCode       __BT-X-7, From EXTENDED__ Indicates whether the invoice item contains prices that must be taken into account when calculating the invoice amount or whether only information is included
     * @param  null|string $newLineStatusReasonCode __BT-X-8, From EXTENDED__ Type to specify whether the invoice line is
     * @return static
     *
     * @param-out null|string $newPositionId
     * @param-out null|string $newParentPositionId
     * @param-out null|string $newLineStatusCode
     * @param-out null|string $newLineStatusReasonCode
     */
    public function getDocumentPosition(
        ?string &$newPositionId,
        ?string &$newParentPositionId,
        ?string &$newLineStatusCode,
        ?string &$newLineStatusReasonCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newPositionId = null;
        $newParentPositionId = null;
        $newLineStatusCode = null;
        $newLineStatusReasonCode = null;

        if ($this->supportsNotAtLeastBasicWithTrace(__METHOD__)) {
            return $this;
        }

        $documentPosition = $this->resolveCurrentDocumentPosition();

        $newPositionId = $documentPosition->getAssociatedDocumentLineDocument()?->getLineID()?->getValue();
        $newParentPositionId = $this->supportsAtLeastExtended() ? ($documentPosition->getAssociatedDocumentLineDocument()?->getParentLineID()?->getValue()) : null;
        $newLineStatusCode = $this->supportsAtLeastExtended() ? ($documentPosition->getAssociatedDocumentLineDocument()?->getLineStatusCode()?->getValue()) : null;
        $newLineStatusReasonCode = $this->supportsAtLeastExtended() ? ($documentPosition->getAssociatedDocumentLineDocument()?->getLineStatusReasonCode()?->getValue()) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first text information of the latest position
     *
     * @return bool
     */
    public function firstDocumentPositionNote(): bool
    {
        if ($this->supportsNotAtLeastBasic()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::limitToOneWhen(
                $this->supportsNotAtLeastExtended(),
                InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getAssociatedDocumentLineDocument()?->getIncludedNote() ?? []),
            ),
            'documentpositionnote'
        );
    }

    /**
     * Go to the next text information of the latest position
     *
     * @return bool
     */
    public function nextDocumentPositionNote(): bool
    {
        if ($this->supportsNotAtLeastBasic()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::limitToOneWhen(
                $this->supportsNotAtLeastExtended(),
                InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getAssociatedDocumentLineDocument()?->getIncludedNote() ?? []),
            ),
            'documentpositionnote'
        );
    }

    /**
     * Get text information from latest position
     *
     * @param  null|string $newContent     __BT-127, From BASIC__ Text that contains unstructured information that is relevant to the invoice item
     * @param  null|string $newContentCode __BT-X-9, From EXTENDED__ Code to classify the content of the free text of the invoice
     * @param  null|string $newSubjectCode __BT-X-10, From EXTENDED__ Code for qualifying the free text for the invoice item
     * @return static
     *
     * @param-out null|string $newContent
     * @param-out null|string $newContentCode
     * @param-out null|string $newSubjectCode
     */
    public function getDocumentPositionNote(
        ?string &$newContent,
        ?string &$newContentCode,
        ?string &$newSubjectCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newContent = null;
        $newContentCode = null;
        $newSubjectCode = null;

        if ($this->supportsNotAtLeastBasicWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<NoteType>
         */
        $documentPositionNotes = InvoiceSuiteArrayUtils::limitToOneWhen(
            $this->supportsNotAtLeastExtended(),
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getAssociatedDocumentLineDocument()?->getIncludedNote() ?? []
            )
        );

        /**
         * @var NoteType
         */
        $documentPositionNote = $documentPositionNotes[InvoiceSuitePointerUtils::getValue('documentpositionnote')];

        $newContent = $documentPositionNote->getContent()?->getValue();
        $newContentCode = $this->supportsAtLeastExtended() ? ($documentPositionNote->getContentCode()?->getValue()) : null;
        $newSubjectCode = $this->supportsAtLeastExtended() ? ($documentPositionNote->getSubjectCode()?->getValue()) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get product details from latest position
     *
     * @param  null|string $newProductId                 __BT-X-305, From EXTENDED__ ID of the product (product id, Order-X interoperable)
     * @param  null|string $newProductName               __BT-153, From BASIC__ Name of the product (product name)
     * @param  null|string $newProductDescription        __BT-154, From EN 16931__ Product description of the item, the item description makes it possible to describe the item
     * @param  null|string $newProductSellerId           __BT-155, From EN 16931__ Identifier assigned to the product by the seller
     * @param  null|string $newProductBuyerId            __BT-156, From EN 16931__ Identifier assigned to the product by the buyer
     * @param  null|string $newProductGlobalId           __BT-157, From BASIC__ Product global id
     * @param  null|string $newProductGlobalIdType       __BT-157-1, From BASIC__ Type of the product global id
     * @param  null|string $newProductIndustryId         __BT-X-309, From EXTENDED__ Id assigned by the industry
     * @param  null|string $newProductModelId            __BT-X-533, From EXTENDED__ Unique model identifier of the product
     * @param  null|string $newProductBatchId            __BT-X-534, From EXTENDED__ Batch (lot) identifier of the product
     * @param  null|string $newProductBrandName          __BT-X-535, From EXTENDED__ Brand name of the product
     * @param  null|string $newProductModelName          __BT-X-536, From EXTENDED__ Model name of the product
     * @param  null|string $newProductOriginTradeCountry __BT-159, From EN 16931__ Code indicating the country the goods came from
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
    public function getDocumentPositionProductDetails(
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
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newProductId = null;
        $newProductName = null;
        $newProductDescription = null;
        $newProductSellerId = null;
        $newProductBuyerId = null;
        $newProductGlobalId = null;
        $newProductGlobalIdType = null;
        $newProductIndustryId = null;
        $newProductModelId = null;
        $newProductBatchId = null;
        $newProductBrandName = null;
        $newProductModelName = null;
        $newProductOriginTradeCountry = null;

        if ($this->supportsNotAtLeastBasicWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var null|TradeProductType
         */
        $documentPositionProduct = $this->resolveCurrentDocumentPosition()->getSpecifiedTradeProduct();

        /**
         * @var array<IDType>
         */
        $documentPositionProductBatchIds = $documentPositionProduct?->getBatchID() ?? [];

        /**
         * @var IDType
         */
        $documentPositionProductBatchId = InvoiceSuiteArrayUtils::first($documentPositionProductBatchIds);

        $newProductId = $this->supportsAtLeastExtended() ? ($documentPositionProduct?->getID()?->getValue()) : null;
        $newProductName = $documentPositionProduct?->getName()?->getValue();
        $newProductDescription = $this->supportsAtLeastEn16931() ? ($documentPositionProduct?->getDescription()?->getValue()) : null;
        $newProductSellerId = $this->supportsAtLeastEn16931() ? ($documentPositionProduct?->getSellerAssignedID()?->getValue()) : null;
        $newProductBuyerId = $this->supportsAtLeastEn16931() ? ($documentPositionProduct?->getBuyerAssignedID()?->getValue()) : null;
        $newProductGlobalId = $documentPositionProduct?->getGlobalID()?->getValue();
        $newProductGlobalIdType = $documentPositionProduct?->getGlobalID()?->getSchemeID();
        $newProductIndustryId = $this->supportsAtLeastExtended() ? ($documentPositionProduct?->getIndustryAssignedID()?->getValue()) : null;
        $newProductModelId = $this->supportsAtLeastExtended() ? ($documentPositionProduct?->getModelID()?->getValue()) : null;
        $newProductBatchId = $this->supportsAtLeastExtended() ? (false !== $documentPositionProductBatchId ? ($documentPositionProductBatchId->getValue()) : null) : null;
        $newProductBrandName = $this->supportsAtLeastExtended() ? ($documentPositionProduct?->getBrandName()?->getValue()) : null;
        $newProductModelName = $this->supportsAtLeastExtended() ? ($documentPositionProduct?->getModelName()?->getValue()) : null;
        $newProductOriginTradeCountry = $this->supportsAtLeastEn16931() ? ($documentPositionProduct?->getOriginTradeCountry()?->getID()?->getValue()) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first product characteristics from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionProductCharacteristic(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedTradeProduct()?->getApplicableProductCharacteristic() ?? []),
            'documentpositionproductcharacteristic'
        );
    }

    /**
     * Go to the next product characteristics from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionProductCharacteristic(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedTradeProduct()?->getApplicableProductCharacteristic() ?? []),
            'documentpositionproductcharacteristic'
        );
    }

    /**
     * Get product characteristics from latest position
     *
     * @param  null|string $newProductCharacteristicDescription  __BT-160, From EN 16931__ Name of the attribute or characteristic ("Colour")
     * @param  null|string $newProductCharacteristicValue        __BT-161, From EN 16931__ Value of the attribute or characteristic ("Red")
     * @param  null|string $newProductCharacteristicType         __BT-X-11, From EXTENDED__ Type (Code) of product characteristic
     * @param  null|float  $newProductCharacteristicMeasureValue __BT-X-12, From EXTENDED__ Value of the characteristic (numerical measured)
     * @param  null|string $newProductCharacteristicMeasureUnit  __BT-X-12-0, From EXTENDED__ Unit of value of the characteristic
     * @return static
     *
     * @param-out null|string $newProductCharacteristicDescription
     * @param-out null|string $newProductCharacteristicValue
     * @param-out null|string $newProductCharacteristicType
     * @param-out null|float  $newProductCharacteristicMeasureValue
     * @param-out null|string $newProductCharacteristicMeasureUnit
     */
    public function getDocumentPositionProductCharacteristic(
        ?string &$newProductCharacteristicDescription,
        ?string &$newProductCharacteristicValue,
        ?string &$newProductCharacteristicType,
        ?float &$newProductCharacteristicMeasureValue,
        ?string &$newProductCharacteristicMeasureUnit
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newProductCharacteristicDescription = null;
        $newProductCharacteristicValue = null;
        $newProductCharacteristicType = null;
        $newProductCharacteristicMeasureValue = null;
        $newProductCharacteristicMeasureUnit = null;

        if ($this->supportsNotAtLeastEn16931WithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ProductCharacteristicType>
         */
        $documentPositionProductCharacteristics = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedTradeProduct()?->getApplicableProductCharacteristic() ?? []);

        /**
         * @var ProductCharacteristicType
         */
        $documentPositionProductCharacteristic = $documentPositionProductCharacteristics[InvoiceSuitePointerUtils::getValue('documentpositionproductcharacteristic')];

        $newProductCharacteristicDescription = $documentPositionProductCharacteristic->getDescription()?->getValue();
        $newProductCharacteristicValue = $documentPositionProductCharacteristic->getValue()?->getValue();
        $newProductCharacteristicType = $this->supportsAtLeastExtended() ? ($documentPositionProductCharacteristic->getTypeCode()?->getValue()) : null;
        $newProductCharacteristicMeasureValue = $this->supportsAtLeastExtended() ? ($documentPositionProductCharacteristic->getValueMeasure()?->getValue()) : null;
        $newProductCharacteristicMeasureUnit = $this->supportsAtLeastExtended() ? ($documentPositionProductCharacteristic->getValueMeasure()?->getUnitCode()) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first product classification from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionProductClassification(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedTradeProduct()?->getDesignatedProductClassification() ?? []),
            'documentpositionproductclassification'
        );
    }

    /**
     * Go to the next product classification from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionProductClassification(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedTradeProduct()?->getDesignatedProductClassification() ?? []),
            'documentpositionproductclassification'
        );
    }

    /**
     * Get product classification from latest position
     *
     * @param  null|string $newProductClassificationCode          __BT-158, From EN 16931__ Classification identifier
     * @param  null|string $newProductClassificationListId        __BT-158-1, From EN 16931__ Identifier for the identification scheme of the item classification
     * @param  null|string $newProductClassificationListVersionId __BT-158-2, From EN 16931__ Version of the identification scheme
     * @param  null|string $newProductClassificationCodeClassname __BT-X-138, From EXTENDED__ Name with which an article can be classified according to type or quality
     * @return static
     *
     * @param-out null|string $newProductClassificationCode
     * @param-out null|string $newProductClassificationListId
     * @param-out null|string $newProductClassificationListVersionId
     * @param-out null|string $newProductClassificationCodeClassname
     */
    public function getDocumentPositionProductClassification(
        ?string &$newProductClassificationCode,
        ?string &$newProductClassificationListId,
        ?string &$newProductClassificationListVersionId,
        ?string &$newProductClassificationCodeClassname
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newProductClassificationCode = null;
        $newProductClassificationListId = null;
        $newProductClassificationListVersionId = null;
        $newProductClassificationCodeClassname = null;

        if ($this->supportsNotAtLeastEn16931WithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ProductClassificationType>
         */
        $documentPositionProductClassifications = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedTradeProduct()?->getDesignatedProductClassification() ?? []);

        /**
         * @var ProductClassificationType
         */
        $documentPositionProductClassification = $documentPositionProductClassifications[InvoiceSuitePointerUtils::getValue('documentpositionproductclassification')];

        $newProductClassificationCode = $documentPositionProductClassification->getClassCode()?->getValue();
        $newProductClassificationListId = $this->supportsAtLeastEn16931() ? ($documentPositionProductClassification->getClassCode()?->getListID()) : null;
        $newProductClassificationListVersionId = $this->supportsAtLeastEn16931() ? ($documentPositionProductClassification->getClassCode()?->getListVersionID()) : null;
        $newProductClassificationCodeClassname = $this->supportsAtLeastExtended() ? ($documentPositionProductClassification->getClassName()?->getValue()) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first referenced product in latest position
     *
     * @return bool
     */
    public function firstDocumentPositionReferencedProduct(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedTradeProduct()?->getIncludedReferencedProduct() ?? []),
            'documentpositionproductreferencedproduct'
        );
    }

    /**
     * Go to the next referenced product in latest position
     *
     * @return bool
     */
    public function nextDocumentPositionReferencedProduct(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedTradeProduct()?->getIncludedReferencedProduct() ?? []),
            'documentpositionproductreferencedproduct'
        );
    }

    /**
     * Get referenced product from latest position
     *
     * @param  null|string $newProductId               __BT-X-308, From EXTENDED__ ID of the product (product id, Order-X interoperable)
     * @param  null|string $newProductName             __BT-X-18, From EXTENDED__ Name of the product (product name)
     * @param  null|string $newProductDescription      __BT-X-19, From EXTENDED__ Product description of the item, the item description makes it possible to describe the item
     * @param  null|string $newProductSellerId         __BT-X-16, From EXTENDED__ Identifier assigned to the product by the seller
     * @param  null|string $newProductBuyerId          __BT-X-17, From EXTENDED__ Identifier assigned to the product by the buyer
     * @param  null|string $newProductGlobalId         __BT-X-15, From EXTENDED__ Product global id
     * @param  null|string $newProductGlobalIdType     __BT-X-15-1, From EXTENDED__ Type of the product global id
     * @param  null|string $newProductIndustryId       __BT-X-309, From EXTENDED__ Id assigned by the industry
     * @param  null|float  $newProductUnitQuantity     __BT-X-20, From EXTENDED__ Quantity Quantity of the referenced product contained
     * @param  null|string $newProductUnitQuantityUnit __BT-X-20-1, From EXTENDED__ Unit code of the quantity of the referenced product contained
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
    public function getDocumentPositionReferencedProduct(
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
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newProductId = null;
        $newProductName = null;
        $newProductDescription = null;
        $newProductSellerId = null;
        $newProductBuyerId = null;
        $newProductGlobalId = null;
        $newProductGlobalIdType = null;
        $newProductIndustryId = null;
        $newProductUnitQuantity = null;
        $newProductUnitQuantityUnit = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedProductType>
         */
        $documentPositionProductReferencedProducts = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedTradeProduct()?->getIncludedReferencedProduct() ?? []);

        /**
         * @var ReferencedProductType
         */
        $documentPositionProductReferencedProduct = $documentPositionProductReferencedProducts[InvoiceSuitePointerUtils::getValue('documentpositionproductreferencedproduct')];

        /**
         * @var array<IDType>
         */
        $productGlobalIds = $documentPositionProductReferencedProduct->getGlobalID() ?? [];

        /**
         * @var false|IDType
         */
        $productGlobalId = InvoiceSuiteArrayUtils::first($productGlobalIds);

        $newProductId = $documentPositionProductReferencedProduct->getID()?->getValue();
        $newProductName = $documentPositionProductReferencedProduct->getName()?->getValue();
        $newProductDescription = $documentPositionProductReferencedProduct->getDescription()?->getValue();
        $newProductSellerId = $documentPositionProductReferencedProduct->getSellerAssignedID()?->getValue();
        $newProductBuyerId = $documentPositionProductReferencedProduct->getBuyerAssignedID()?->getValue();
        $newProductGlobalId = false !== $productGlobalId ? ($productGlobalId->getValue()) : null;
        $newProductGlobalIdType = false !== $productGlobalId ? ($productGlobalId->getSchemeID()) : null;
        $newProductIndustryId = $documentPositionProductReferencedProduct->getIndustryAssignedID()?->getValue();
        $newProductUnitQuantity = $documentPositionProductReferencedProduct->getUnitQuantity()?->getValue();
        $newProductUnitQuantityUnit = $documentPositionProductReferencedProduct->getUnitQuantity()?->getUnitCode();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first associated seller's order confirmation (line reference) from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionSellerOrderReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getSellerOrderReferencedDocument() ?? []),
            'documentpositionsellerorderreference'
        );
    }

    /**
     * Go to the next associated seller's order confirmation (line reference) from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionSellerOrderReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getSellerOrderReferencedDocument() ?? []),
            'documentpositionsellerorderreference'
        );
    }

    /**
     * Get the associated seller's order confirmation (line reference) from latest position
     *
     * @param  null|string            $newReferenceNumber     __BT-X-537, From EXTENDED__ Seller's order confirmation number
     * @param  null|string            $newReferenceLineNumber __BT-X-538, From EXTENDED__ Seller's order confirmation line number
     * @param  null|DateTimeInterface $newReferenceDate       __BT-X-539, From EXTENDED__ Seller's order confirmation date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|string            $newReferenceLineNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     *
     * @throws ValueError
     */
    public function getDocumentPositionSellerOrderReference(
        ?string &$newReferenceNumber,
        ?string &$newReferenceLineNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceLineNumber = null;
        $newReferenceDate = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentPositionSellerOrderReferences = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getSellerOrderReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentPositionSellerOrderReference = $documentPositionSellerOrderReferences[InvoiceSuitePointerUtils::getValue('documentpositionsellerorderreference')];

        $newReferenceNumber = $documentPositionSellerOrderReference->getIssuerAssignedID()?->getValue();
        $newReferenceLineNumber = $documentPositionSellerOrderReference->getLineID()?->getValue();
        $newReferenceDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentPositionSellerOrderReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue(),
            $documentPositionSellerOrderReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat()
        );

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first associated buyer's order confirmation (line reference) from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionBuyerOrderReference(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getBuyerOrderReferencedDocument() ?? []),
            'documentpositionbuyerorderreference'
        );
    }

    /**
     * Go to the next associated buyer's order confirmation (line reference) from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionBuyerOrderReference(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getBuyerOrderReferencedDocument() ?? []),
            'documentpositionbuyerorderreference'
        );
    }

    /**
     * Get the associated buyer's order confirmation (line reference).
     *
     * @param  null|string            $newReferenceNumber     __BT-X-21, From EXTENDED__ Buyer's order confirmation number
     * @param  null|string            $newReferenceLineNumber __BT-132, From EN 16931__ Buyer's order confirmation line number
     * @param  null|DateTimeInterface $newReferenceDate       __BT-X-22, From EXTENDED__ Buyer's order confirmation date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|string            $newReferenceLineNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     *
     * @throws ValueError
     */
    public function getDocumentPositionBuyerOrderReference(
        ?string &$newReferenceNumber = null,
        ?string &$newReferenceLineNumber = null,
        ?DateTimeInterface &$newReferenceDate = null
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceLineNumber = null;
        $newReferenceDate = null;

        if ($this->supportsNotAtLeastEn16931WithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentPositionBuyerOrderReferences = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getBuyerOrderReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentPositionBuyerOrderReference = $documentPositionBuyerOrderReferences[InvoiceSuitePointerUtils::getValue('documentpositionbuyerorderreference')];

        $newReferenceNumber = $this->supportsAtLeastExtended() ? ($documentPositionBuyerOrderReference->getIssuerAssignedID()?->getValue()) : null;
        $newReferenceLineNumber = $documentPositionBuyerOrderReference->getLineID()?->getValue();
        $newReferenceDate = $this->supportsAtLeastExtended() ? InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentPositionBuyerOrderReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue(),
            $documentPositionBuyerOrderReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat()
        ) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first associated quotation (line reference)
     *
     * @return bool
     */
    public function firstDocumentPositionQuotationReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getQuotationReferencedDocument() ?? []),
            'documentpositionquotationreference'
        );
    }

    /**
     * Go to the next associated quotation (line reference)
     *
     * @return bool
     */
    public function nextDocumentPositionQuotationReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getQuotationReferencedDocument() ?? []),
            'documentpositionquotationreference'
        );
    }

    /**
     * Get the associated quotation (line reference).
     *
     * @param  null|string            $newReferenceNumber     __BT-X-310, From EXTENDED__ Buyer's order confirmation number
     * @param  null|string            $newReferenceLineNumber __BT-X-311, From EXTENDED__ Buyer's order confirmation line number
     * @param  null|DateTimeInterface $newReferenceDate       __BT-X-312, From EXTENDED__ Buyer's order confirmation date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|string            $newReferenceLineNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     *
     * @throws ValueError
     */
    public function getDocumentPositionQuotationReference(
        ?string &$newReferenceNumber,
        ?string &$newReferenceLineNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceLineNumber = null;
        $newReferenceDate = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentPositionQuotationReferences = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getQuotationReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentPositionQuotationReference = $documentPositionQuotationReferences[InvoiceSuitePointerUtils::getValue('documentpositionquotationreference')];

        $newReferenceNumber = $documentPositionQuotationReference->getIssuerAssignedID()?->getValue();
        $newReferenceLineNumber = $documentPositionQuotationReference->getLineID()?->getValue();
        $newReferenceDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentPositionQuotationReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue(),
            $documentPositionQuotationReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat()
        );

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first associated contract (line reference) from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionContractReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getContractReferencedDocument() ?? []),
            'documentpositioncontractreference'
        );
    }

    /**
     * Go to the next associated contract (line reference) from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionContractReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getContractReferencedDocument() ?? []),
            'documentpositioncontractreference'
        );
    }

    /**
     * Get the associated contract (line reference) from latest position
     *
     * @param  null|string            $newReferenceNumber     __BT-X-24, From EXTENDED__ Buyer's order confirmation number
     * @param  null|string            $newReferenceLineNumber __BT-X-25, From EXTENDED__ Buyer's order confirmation line number
     * @param  null|DateTimeInterface $newReferenceDate       __BT-X-26, From EXTENDED__ Buyer's order confirmation date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|string            $newReferenceLineNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     *
     * @throws ValueError
     */
    public function getDocumentPositionContractReference(
        ?string &$newReferenceNumber,
        ?string &$newReferenceLineNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceLineNumber = null;
        $newReferenceDate = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentPositionContractReferences = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getContractReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentPositionContractReference = $documentPositionContractReferences[InvoiceSuitePointerUtils::getValue('documentpositioncontractreference')];

        $newReferenceNumber = $documentPositionContractReference->getIssuerAssignedID()?->getValue();
        $newReferenceLineNumber = $documentPositionContractReference->getLineID()?->getValue();
        $newReferenceDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentPositionContractReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue(),
            $documentPositionContractReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat()
        );

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to first additional associated document (line reference) from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionAdditionalReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getAdditionalReferencedDocument() ?? []),
            'documentpositionadditionalreference'
        );
    }

    /**
     * Go to next additional associated document (line reference) from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionAdditionalReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getAdditionalReferencedDocument() ?? []),
            'documentpositionadditionalreference'
        );
    }

    /**
     * Get an additional associated document (line reference) from latest position
     *
     * @param  null|string                 $newReferenceNumber        __BT-X-27, From EXTENDED__ Additional document number
     * @param  null|string                 $newReferenceLineNumber    __BT-X-29, From EXTENDED__ Additional document line number
     * @param  null|DateTimeInterface      $newReferenceDate          __BT-X-33, From EXTENDED__ Additional document date
     * @param  null|string                 $newTypeCode               __BT-X-30, From EXTENDED__ Additional document type code
     * @param  null|string                 $newReferenceTypeCode      __BT-X-32, From EXTENDED__ Additional document reference-type code
     * @param  null|string                 $newDescription            __BT-X-299, From EXTENDED__ Additional document description
     * @param  null|InvoiceSuiteAttachment $newInvoiceSuiteAttachment __BT-X-31, From EXTENDED__ Additional document attachment
     * @return static
     *
     * @param-out null|string                 $newReferenceNumber
     * @param-out null|string                 $newReferenceLineNumber
     * @param-out null|DateTimeInterface      $newReferenceDate
     * @param-out null|string                 $newTypeCode
     * @param-out null|string                 $newReferenceTypeCode
     * @param-out null|string                 $newDescription
     * @param-out null|InvoiceSuiteAttachment $newInvoiceSuiteAttachment
     *
     * @throws InvoiceSuiteInvalidArgumentException
     * @throws ValueError
     */
    public function getDocumentPositionAdditionalReference(
        ?string &$newReferenceNumber,
        ?string &$newReferenceLineNumber,
        ?DateTimeInterface &$newReferenceDate,
        ?string &$newTypeCode,
        ?string &$newReferenceTypeCode,
        ?string &$newDescription,
        ?InvoiceSuiteAttachment &$newInvoiceSuiteAttachment
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceLineNumber = null;
        $newReferenceDate = null;
        $newTypeCode = null;
        $newReferenceTypeCode = null;
        $newDescription = null;
        $newInvoiceSuiteAttachment = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentPositionAdditionalReferences = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getAdditionalReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentPositionAdditionalReference = $documentPositionAdditionalReferences[InvoiceSuitePointerUtils::getValue('documentpositionadditionalreference')];

        $newReferenceNumber = $documentPositionAdditionalReference->getIssuerAssignedID()?->getValue();
        $newReferenceLineNumber = $documentPositionAdditionalReference->getLineID()?->getValue();
        $newReferenceDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentPositionAdditionalReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue(),
            $documentPositionAdditionalReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat()
        );
        $newTypeCode = $documentPositionAdditionalReference->getTypeCode()?->getValue();
        $newReferenceTypeCode = $documentPositionAdditionalReference->getReferenceTypeCode()?->getValue();
        $newDescription = $documentPositionAdditionalReference->getName()?->getValue();
        $newInvoiceSuiteAttachment = null;

        if (!is_null($documentPositionAdditionalReference->getAttachmentBinaryObject())) {
            $newInvoiceSuiteAttachment = InvoiceSuiteAttachment::fromBase64String(
                $documentPositionAdditionalReference->getAttachmentBinaryObject()->getValue(),
                $documentPositionAdditionalReference->getAttachmentBinaryObject()->getFilename()
            );
        }

        if (!is_null($documentPositionAdditionalReference->getURIID())) {
            $newInvoiceSuiteAttachment = InvoiceSuiteAttachment::fromUrl($documentPositionAdditionalReference->getURIID()->getValue() ?? '');
        }

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first an additional ultimate customer order reference (line reference) from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionUltimateCustomerOrderReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getUltimateCustomerOrderReferencedDocument() ?? []),
            'documentpositionultimatecustomerorderreference'
        );
    }

    /**
     * Go to the next an additional ultimate customer order reference (line reference) from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionUltimateCustomerOrderReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getUltimateCustomerOrderReferencedDocument() ?? []),
            'documentpositionultimatecustomerorderreference'
        );
    }

    /**
     * Get an additional ultimate customer order reference (line reference) from latest position
     *
     * @param  null|string            $newReferenceNumber     __BT-X-43, From EXTENDED__ Ultimate customer order number
     * @param  null|string            $newReferenceLineNumber __BT-X-44, From EXTENDED__ Ultimate customer order line number
     * @param  null|DateTimeInterface $newReferenceDate       __BT-X-45, From EXTENDED__ Ultimate customer order date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|string            $newReferenceLineNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     *
     * @throws ValueError
     */
    public function getDocumentPositionUltimateCustomerOrderReference(
        ?string &$newReferenceNumber,
        ?string &$newReferenceLineNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceLineNumber = null;
        $newReferenceDate = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentPositionUltimateCustomerOrderReferences = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getUltimateCustomerOrderReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentPositionUltimateCustomerOrderReference = $documentPositionUltimateCustomerOrderReferences[InvoiceSuitePointerUtils::getValue('documentpositionultimatecustomerorderreference')];

        $newReferenceNumber = $documentPositionUltimateCustomerOrderReference->getIssuerAssignedID()?->getValue();
        $newReferenceLineNumber = $documentPositionUltimateCustomerOrderReference->getLineID()?->getValue();
        $newReferenceDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentPositionUltimateCustomerOrderReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue(),
            $documentPositionUltimateCustomerOrderReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat()
        );

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first additional despatch advice reference (line reference) from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionDespatchAdviceReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getDespatchAdviceReferencedDocument() ?? []),
            'documentpositiondespatchadvicereference'
        );
    }

    /**
     * Go to the next additional despatch advice reference (line reference) from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionDespatchAdviceReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getDespatchAdviceReferencedDocument() ?? []),
            'documentpositiondespatchadvicereference'
        );
    }

    /**
     * Get an additional despatch advice reference (line reference) from latest position
     *
     * @param  null|string            $newReferenceNumber     __BT-X-86, From EXTENDED__ Shipping notification number
     * @param  null|string            $newReferenceLineNumber __BT-X-87, From EXTENDED__ Shipping notification line number
     * @param  null|DateTimeInterface $newReferenceDate       __BT-X-88, From EXTENDED__ Shipping notification date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|string            $newReferenceLineNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     *
     * @throws ValueError
     */
    public function getDocumentPositionDespatchAdviceReference(
        ?string &$newReferenceNumber,
        ?string &$newReferenceLineNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceLineNumber = null;
        $newReferenceDate = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentPositionDespatchAdviceReferences = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getDespatchAdviceReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentPositionDespatchAdviceReference = $documentPositionDespatchAdviceReferences[InvoiceSuitePointerUtils::getValue('documentpositiondespatchadvicereference')];

        $newReferenceNumber = $documentPositionDespatchAdviceReference->getIssuerAssignedID()?->getValue();
        $newReferenceLineNumber = $documentPositionDespatchAdviceReference->getLineID()?->getValue();
        $newReferenceDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentPositionDespatchAdviceReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue(),
            $documentPositionDespatchAdviceReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat()
        );

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first additional receiving advice reference (line reference) from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionReceivingAdviceReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getReceivingAdviceReferencedDocument() ?? []),
            'documentpositionreceivingadvicereference'
        );
    }

    /**
     * Go to the next additional receiving advice reference (line reference) from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionReceivingAdviceReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getReceivingAdviceReferencedDocument() ?? []),
            'documentpositionreceivingadvicereference'
        );
    }

    /**
     * Get an additional receiving advice reference (line reference) from latest position
     *
     * @param  null|string            $newReferenceNumber     __BT-X-89, From EXTENDED__ Receipt notification number
     * @param  null|string            $newReferenceLineNumber __BT-X-90, From EXTENDED__ Receipt notification line number
     * @param  null|DateTimeInterface $newReferenceDate       __BT-X-91, From EXTENDED__ Receipt notification date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|string            $newReferenceLineNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     *
     * @throws ValueError
     */
    public function getDocumentPositionReceivingAdviceReference(
        ?string &$newReferenceNumber,
        ?string &$newReferenceLineNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceLineNumber = null;
        $newReferenceDate = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentPositionReceivingAdviceReferences = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getReceivingAdviceReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentPositionReceivingAdviceReference = $documentPositionReceivingAdviceReferences[InvoiceSuitePointerUtils::getValue('documentpositionreceivingadvicereference')];

        $newReferenceNumber = $documentPositionReceivingAdviceReference->getIssuerAssignedID()?->getValue();
        $newReferenceLineNumber = $documentPositionReceivingAdviceReference->getLineID()?->getValue();
        $newReferenceDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentPositionReceivingAdviceReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue(),
            $documentPositionReceivingAdviceReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat()
        );

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first additional delivery note reference (line reference) from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionDeliveryNoteReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getDeliveryNoteReferencedDocument() ?? []),
            'documentpositiondeliverynotereference'
        );
    }

    /**
     * Go to the next additional delivery note reference (line reference) from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionDeliveryNoteReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getDeliveryNoteReferencedDocument() ?? []),
            'documentpositiondeliverynotereference'
        );
    }

    /**
     * Get an additional delivery note reference (line reference) from latest position
     *
     * @param  null|string            $newReferenceNumber     __BT-X-92, From EXTENDED__ Delivery slip number
     * @param  null|string            $newReferenceLineNumber __BT-X-93, From EXTENDED__ Delivery slip line number
     * @param  null|DateTimeInterface $newReferenceDate       __BT-X-94, From EXTENDED__ Delivery slip date
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|string            $newReferenceLineNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     *
     * @throws ValueError
     */
    public function getDocumentPositionDeliveryNoteReference(
        ?string &$newReferenceNumber,
        ?string &$newReferenceLineNumber,
        ?DateTimeInterface &$newReferenceDate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceLineNumber = null;
        $newReferenceDate = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentPositionDeliveryNoteReferences = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getDeliveryNoteReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentPositionDeliveryNoteReference = $documentPositionDeliveryNoteReferences[InvoiceSuitePointerUtils::getValue('documentpositiondeliverynotereference')];

        $newReferenceNumber = $documentPositionDeliveryNoteReference->getIssuerAssignedID()?->getValue();
        $newReferenceLineNumber = $documentPositionDeliveryNoteReference->getLineID()?->getValue();
        $newReferenceDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentPositionDeliveryNoteReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue(),
            $documentPositionDeliveryNoteReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat()
        );

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first additional invoice document (reference to preceding invoice) (line reference) from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionInvoiceReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getInvoiceReferencedDocument() ?? []),
            'documentpositioninvoicereference'
        );
    }

    /**
     * Go to the next additional invoice document (reference to preceding invoice) (line reference) from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionInvoiceReference(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getInvoiceReferencedDocument() ?? []),
            'documentpositioninvoicereference'
        );
    }

    /**
     * Get an additional invoice document (reference to preceding invoice) (line reference) from latest position
     *
     * @param  null|string            $newReferenceNumber     __BT-X-331, From EXTENDED__ Identification of an invoice previously sent
     * @param  null|string            $newReferenceLineNumber __BT-X-540, From EXTENDED__ Identification of an invoice line previously sent
     * @param  null|DateTimeInterface $newReferenceDate       __BT-X-333, From EXTENDED__ Date of the previous invoice
     * @param  null|string            $newTypeCode            __BT-X-332, From EXTENDED__ Type code of previous invoice
     * @return static
     *
     * @param-out null|string            $newReferenceNumber
     * @param-out null|string            $newReferenceLineNumber
     * @param-out null|DateTimeInterface $newReferenceDate
     * @param-out null|string            $newTypeCode
     *
     * @throws ValueError
     */
    public function getDocumentPositionInvoiceReference(
        ?string &$newReferenceNumber,
        ?string &$newReferenceLineNumber,
        ?DateTimeInterface &$newReferenceDate,
        ?string &$newTypeCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newReferenceLineNumber = null;
        $newReferenceDate = null;
        $newTypeCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentPositionInvoiceReferences = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getInvoiceReferencedDocument() ?? []);

        /**
         * @var ReferencedDocumentType
         */
        $documentPositionInvoiceReference = $documentPositionInvoiceReferences[InvoiceSuitePointerUtils::getValue('documentpositioninvoicereference')];

        $newReferenceNumber = $documentPositionInvoiceReference->getIssuerAssignedID()?->getValue();
        $newReferenceLineNumber = $documentPositionInvoiceReference->getLineID()?->getValue();
        $newReferenceDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $documentPositionInvoiceReference->getFormattedIssueDateTime()?->getDateTimeString()?->getValue(),
            $documentPositionInvoiceReference->getFormattedIssueDateTime()?->getDateTimeString()?->getFormat()
        );
        $newTypeCode = $documentPositionInvoiceReference->getTypeCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first additional object reference
     *
     * @return bool
     */
    public function firstDocumentPositionAdditionalObjectReference(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::limitToOneWhen(
                $this->supportsNotAtLeastExtended(),
                InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getAdditionalReferencedDocument() ?? []),
            ),
            'documentpositionadditionalobjectreference'
        );
    }

    /**
     * Go to the next additional object reference
     *
     * @return bool
     */
    public function nextDocumentPositionAdditionalObjectReference(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) { // EXTENDED 0..n OTHER 0..1
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::limitToOneWhen(
                $this->supportsNotAtLeastExtended(),
                InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getAdditionalReferencedDocument() ?? []),
            ),
            'documentpositionadditionalobjectreference'
        );
    }

    /**
     * Get an additional object reference
     *
     * @param  null|string $newReferenceNumber   __BT-128, From EN 16931__ Object identification at the level on position-level
     * @param  null|string $newTypeCode          __BT-128-0, From EN 16931__ Labelling of the object identifier
     * @param  null|string $newReferenceTypeCode __BT-128-1, From EN 16931__ Schema identifier, Type of identifier for an item on which the invoice item is based
     * @return static
     *
     * @param-out null|string $newReferenceNumber
     * @param-out null|string $newTypeCode
     * @param-out null|string $newReferenceTypeCode
     */
    public function getDocumentPositionAdditionalObjectReference(
        ?string &$newReferenceNumber = null,
        ?string &$newTypeCode = null,
        ?string &$newReferenceTypeCode = null
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newReferenceNumber = null;
        $newTypeCode = null;
        $newReferenceTypeCode = null;

        if ($this->supportsNotAtLeastEn16931WithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<ReferencedDocumentType>
         */
        $documentPositionAdditionalObjectReferences = InvoiceSuiteArrayUtils::limitToOneWhen(
            $this->supportsNotAtLeastExtended(),
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getAdditionalReferencedDocument() ?? []
            )
        );

        /**
         * @var ReferencedDocumentType
         */
        $documentPositionAdditionalObjectReference = $documentPositionAdditionalObjectReferences[InvoiceSuitePointerUtils::getValue('documentpositionadditionalobjectreference')];

        $newReferenceNumber = $documentPositionAdditionalObjectReference->getIssuerAssignedID()?->getValue();
        $newTypeCode = $documentPositionAdditionalObjectReference->getTypeCode()?->getValue();
        $newReferenceTypeCode = $documentPositionAdditionalObjectReference->getReferenceTypeCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Returns true if a gross price was specified
     *
     * @return bool
     */
    public function firstDcumentPositionGrossPrice(): bool
    {
        if ($this->supportsNotAtLeastBasic()) {
            return false;
        }

        return !is_null($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getGrossPriceProductTradePrice());
    }

    /**
     * Get the position's gross price from latest position
     *
     * @param  null|float  $newGrossPrice                  __BT-148, From BASIC__ Unit price excluding sales tax before deduction of the discount on the item price
     * @param  null|float  $newGrossPriceBasisQuantity     __BT-149-1, From BASIC__ Number of item units for which the price applies
     * @param  null|string $newGrossPriceBasisQuantityUnit __BT-150-1, From BASIC__ Unit code of the number of item units for which the price applies
     * @return static
     *
     * @param-out null|float  $newGrossPrice
     * @param-out null|float  $newGrossPriceBasisQuantity
     * @param-out null|string $newGrossPriceBasisQuantityUnit
     */
    public function getDocumentPositionGrossPrice(
        ?float &$newGrossPrice,
        ?float &$newGrossPriceBasisQuantity,
        ?string &$newGrossPriceBasisQuantityUnit
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGrossPrice = null;
        $newGrossPriceBasisQuantity = null;
        $newGrossPriceBasisQuantityUnit = null;

        if ($this->supportsNotAtLeastBasicWithTrace(__METHOD__)) {
            return $this;
        }

        $newGrossPrice = $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getGrossPriceProductTradePrice()?->getChargeAmount()?->getValue();
        $newGrossPriceBasisQuantity = $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getGrossPriceProductTradePrice()?->getBasisQuantity()?->getValue();
        $newGrossPriceBasisQuantityUnit = $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getGrossPriceProductTradePrice()?->getBasisQuantity()?->getUnitCode();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first discount or charge from the gross price from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionGrossPriceAllowanceCharge(): bool
    {
        if ($this->supportsNotAtLeastBasic()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getGrossPriceProductTradePrice()?->getAppliedTradeAllowanceCharge() ?? []),
            'documentpositiongrosspriceallowancecharge'
        );
    }

    /**
     * Go to the next discount or charge from the gross price from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionGrossPriceAllowanceCharge(): bool
    {
        if ($this->supportsNotAtLeastBasic()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getGrossPriceProductTradePrice()?->getAppliedTradeAllowanceCharge() ?? []),
            'documentpositiongrosspriceallowancecharge'
        );
    }

    /**
     * Get discount or charge from the gross price from latest position
     *
     * @param  null|float  $newGrossPriceAllowanceChargeAmount      __BT-147, From BASIC__ Discount amount or charge amount on the item price
     * @param  null|bool   $newIsCharge                             __BT-147-02, From BASIC__ Switch for charge/discount
     * @param  null|float  $newGrossPriceAllowanceChargePercent     __BT-X-34, From EXTENDED__ Discount or charge on the item price in percent
     * @param  null|float  $newGrossPriceAllowanceChargeBasisAmount __BT-X-35, From EXTENDED__ Base amount of the discount or charge
     * @param  null|string $newGrossPriceAllowanceChargeReason      __BT-X-36, From EXTENDED__ Reason for discount or charge (free text)
     * @param  null|string $newGrossPriceAllowanceChargeReasonCode  __BT-X-313, From EXTENDED__ Reason code for discount or charge (free text)
     * @return static
     *
     * @param-out null|float  $newGrossPriceAllowanceChargeAmount
     * @param-out null|bool   $newIsCharge
     * @param-out null|float  $newGrossPriceAllowanceChargePercent
     * @param-out null|float  $newGrossPriceAllowanceChargeBasisAmount
     * @param-out null|string $newGrossPriceAllowanceChargeReason
     * @param-out null|string $newGrossPriceAllowanceChargeReasonCode
     */
    public function getDocumentPositionGrossPriceAllowanceCharge(
        ?float &$newGrossPriceAllowanceChargeAmount,
        ?bool &$newIsCharge,
        ?float &$newGrossPriceAllowanceChargePercent,
        ?float &$newGrossPriceAllowanceChargeBasisAmount,
        ?string &$newGrossPriceAllowanceChargeReason,
        ?string &$newGrossPriceAllowanceChargeReasonCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGrossPriceAllowanceChargeAmount = null;
        $newIsCharge = null;
        $newGrossPriceAllowanceChargePercent = null;
        $newGrossPriceAllowanceChargeBasisAmount = null;
        $newGrossPriceAllowanceChargeReason = null;
        $newGrossPriceAllowanceChargeReasonCode = null;

        if ($this->supportsNotAtLeastBasicWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAllowanceChargeType>
         */
        $positionGrossPriceAllowanceCharges = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getGrossPriceProductTradePrice()?->getAppliedTradeAllowanceCharge() ?? []);

        /**
         * @var TradeAllowanceChargeType
         */
        $positionGrossPriceAllowanceCharge = $positionGrossPriceAllowanceCharges[InvoiceSuitePointerUtils::getValue('documentpositiongrosspriceallowancecharge')];

        $newGrossPriceAllowanceChargeAmount = $positionGrossPriceAllowanceCharge->getActualAmount()?->getValue();
        $newIsCharge = $positionGrossPriceAllowanceCharge->getChargeIndicator()?->getIndicator();
        $newGrossPriceAllowanceChargePercent = $this->supportsAtLeastExtended() ? ($positionGrossPriceAllowanceCharge->getCalculationPercent()?->getValue()) : null;
        $newGrossPriceAllowanceChargeBasisAmount = $this->supportsAtLeastExtended() ? ($positionGrossPriceAllowanceCharge->getBasisAmount()?->getValue()) : null;
        $newGrossPriceAllowanceChargeReason = $this->supportsAtLeastExtended() ? ($positionGrossPriceAllowanceCharge->getReason()?->getValue()) : null;
        $newGrossPriceAllowanceChargeReasonCode = $this->supportsAtLeastExtended() ? ($positionGrossPriceAllowanceCharge->getReasonCode()?->getValue()) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Returns true if a net price was specified
     *
     * @return bool
     */
    public function firstDocumentPositionNetPrice(): bool
    {
        if ($this->supportsNotAtLeastBasic()) {
            return false;
        }

        return !is_null($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getNetPriceProductTradePrice());
    }

    /**
     * Get the position's net price from latest position
     *
     * @param  null|float  $newNetPrice                  __BT-146, From BASIC__ Unit price excluding sales tax after deduction of the discount on the item price
     * @param  null|float  $newNetPriceBasisQuantity     __BT-149, From BASIC__ Number of item units for which the price applies
     * @param  null|string $newNetPriceBasisQuantityUnit __BT-150, From BASIC__ Unit code of the number of item units for which the price applies
     * @return static
     *
     * @param-out null|float  $newNetPrice
     * @param-out null|float  $newNetPriceBasisQuantity
     * @param-out null|string $newNetPriceBasisQuantityUnit
     */
    public function getDocumentPositionNetPrice(
        ?float &$newNetPrice,
        ?float &$newNetPriceBasisQuantity,
        ?string &$newNetPriceBasisQuantityUnit
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newNetPrice = null;
        $newNetPriceBasisQuantity = null;
        $newNetPriceBasisQuantityUnit = null;

        if ($this->supportsNotAtLeastBasicWithTrace(__METHOD__)) {
            return $this;
        }

        $documentPosition = $this->resolveCurrentDocumentPosition();

        $newNetPrice = $documentPosition->getSpecifiedLineTradeAgreement()?->getNetPriceProductTradePrice()?->getChargeAmount()?->getValue();
        $newNetPriceBasisQuantity = $documentPosition->getSpecifiedLineTradeAgreement()?->getNetPriceProductTradePrice()?->getBasisQuantity()?->getValue();
        $newNetPriceBasisQuantityUnit = $documentPosition->getSpecifiedLineTradeAgreement()?->getNetPriceProductTradePrice()?->getBasisQuantity()?->getUnitCode();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first position's net price included tax from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionNetPriceTax(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getNetPriceProductTradePrice()?->getIncludedTradeTax() ?? []),
            'documentpositionnetpricetax'
        );
    }

    /**
     * Go to the next position's net price included tax from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionNetPriceTax(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getNetPriceProductTradePrice()?->getIncludedTradeTax() ?? []),
            'documentpositionnetpricetax'
        );
    }

    /**
     * Get the position's net price included tax from latest position
     *
     * @param  null|string $newTaxCategory         __BT-X-40, From EXTENDED__ Coded description of the tax category
     * @param  null|string $newTaxType             __BT-X-38, From EXTENDED__ Coded description of the tax type
     * @param  null|float  $newTaxAmount           __BT-X-37, From EXTENDED__ Tax total amount
     * @param  null|float  $newTaxPercent          __BT-X-42, From EXTENDED__ Tax Rate (Percentage)
     * @param  null|string $newExemptionReason     __BT-X-39, From EXTENDED__ Reason for tax exemption (free text)
     * @param  null|string $newExemptionReasonCode __BT-X-41, From EXTENDED__ Reason for tax exemption (Code)
     * @return static
     *
     * @param-out null|string $newTaxCategory
     * @param-out null|string $newTaxType
     * @param-out null|float  $newTaxAmount
     * @param-out null|float  $newTaxPercent
     * @param-out null|string $newExemptionReason
     * @param-out null|string $newExemptionReasonCode
     */
    public function getDocumentPositionNetPriceTax(
        ?string &$newTaxCategory,
        ?string &$newTaxType,
        ?float &$newTaxAmount,
        ?float &$newTaxPercent,
        ?string &$newExemptionReason,
        ?string &$newExemptionReasonCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxCategory = null;
        $newTaxType = null;
        $newTaxAmount = null;
        $newTaxPercent = null;
        $newExemptionReason = null;
        $newExemptionReasonCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeTaxType>
         */
        $documentPositionNetPriceTaxes = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeAgreement()?->getNetPriceProductTradePrice()?->getIncludedTradeTax() ?? []);

        /**
         * @var null|TradeTaxType
         */
        $documentPositionNetPriceTax = $documentPositionNetPriceTaxes[InvoiceSuitePointerUtils::getValue('documentpositionnetpricetax')] ?? null;

        $newTaxCategory = $documentPositionNetPriceTax?->getCategoryCode()?->getValue();
        $newTaxType = $documentPositionNetPriceTax?->getTypeCode()?->getValue();
        $newTaxAmount = $documentPositionNetPriceTax?->getCalculatedAmount()?->getValue();
        $newTaxPercent = $documentPositionNetPriceTax?->getRateApplicablePercent()?->getValue();
        $newExemptionReason = $documentPositionNetPriceTax?->getExemptionReason()?->getValue();
        $newExemptionReasonCode = $documentPositionNetPriceTax?->getExemptionReasonCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the position's quantities from latest position
     *
     * @param  null|float  $newQuantity                   __BT-129, From BASIC__ Invoiced quantity
     * @param  null|string $newQuantityUnit               __BT-130, From BASIC__ Invoiced quantity unit
     * @param  null|float  $newChargeFreeQuantity         __BT-X-46, From EXTENDED__ Charge Free quantity
     * @param  null|string $newChargeFreeQuantityUnit     __BT-X-46-0, From EXTENDED__ Charge Free quantity unit
     * @param  null|float  $newPackageQuantity            __BT-X-47, From EXTENDED__ Package quantity
     * @param  null|string $newPackageQuantityUnit        __BT-X-47-0, From EXTENDED__ Package quantity unit
     * @param  null|float  $newPerPackageUnitQuantity     __BT-X-561, From EXTENDED__ Per Package unit quantity
     * @param  null|string $newPerPackageUnitQuantityUnit __BT-X-561-0, From EXTENDED__ Per Package unit quantity unit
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
    public function getDocumentPositionQuantities(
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
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newQuantity = null;
        $newQuantityUnit = null;
        $newChargeFreeQuantity = null;
        $newChargeFreeQuantityUnit = null;
        $newPackageQuantity = null;
        $newPackageQuantityUnit = null;
        $newPerPackageUnitQuantity = null;
        $newPerPackageUnitQuantityUnit = null;
        $newRequestedQuantity = null;
        $newRequestedQuantityUnit = null;
        $newAgreedQuantity = null;
        $newAgreedQuantityUnit = null;

        if ($this->supportsNotAtLeastBasicWithTrace(__METHOD__)) {
            return $this;
        }

        $documentPosition = $this->resolveCurrentDocumentPosition();

        $newQuantity = $documentPosition->getSpecifiedLineTradeDelivery()?->getBilledQuantity()?->getValue();
        $newQuantityUnit = $documentPosition->getSpecifiedLineTradeDelivery()?->getBilledQuantity()?->getUnitCode();
        $newChargeFreeQuantity = $this->supportsAtLeastExtended() ? ($documentPosition->getSpecifiedLineTradeDelivery()?->getChargeFreeQuantity()?->getValue()) : null;
        $newChargeFreeQuantityUnit = $this->supportsAtLeastExtended() ? ($documentPosition->getSpecifiedLineTradeDelivery()?->getChargeFreeQuantity()?->getUnitCode()) : null;
        $newPackageQuantity = $this->supportsAtLeastExtended() ? ($documentPosition->getSpecifiedLineTradeDelivery()?->getPackageQuantity()?->getValue()) : null;
        $newPackageQuantityUnit = $this->supportsAtLeastExtended() ? ($documentPosition->getSpecifiedLineTradeDelivery()?->getPackageQuantity()?->getUnitCode()) : null;
        $newPerPackageUnitQuantity = $this->supportsAtLeastExtended() ? ($documentPosition->getSpecifiedLineTradeDelivery()?->getPerPackageUnitQuantity()?->getValue()) : null;
        $newPerPackageUnitQuantityUnit = $this->supportsAtLeastExtended() ? ($documentPosition->getSpecifiedLineTradeDelivery()?->getPerPackageUnitQuantity()?->getUnitCode()) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the name of the position-level buyer requisitioner party
     *
     * @param  null|string $newName the full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    public function getDocumentPositionBuyerRequisitionerName(
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newName = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the description of the position-level buyer requisitioner party
     *
     * @param  null|string $newDescription Additional information about the position-level buyer requisitioner party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    public function getDocumentPositionBuyerRequisitionerDescription(
        ?string &$newDescription
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDescription = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the role code of the PositionBuyerRequisitioner trade party.
     *
     * @param  null|string $newRoleCode The role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    public function getDocumentPositionBuyerRequisitionerRoleCode(
        ?string &$newRoleCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newRoleCode = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the position-level buyer requisitioner party
     *
     * @return bool
     */
    public function firstDocumentPositionBuyerRequisitionerId(): bool
    {
        return false;
    }

    /**
     * Go to the next ID of the position-level buyer requisitioner party
     *
     * @return bool
     */
    public function nextDocumentPositionBuyerRequisitionerId(): bool
    {
        return false;
    }

    /**
     * Get the ID of the position-level buyer requisitioner party
     *
     * @param  null|string $newId An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentPositionBuyerRequisitionerId(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first global ID of the position-level buyer requisitioner party
     *
     * @return bool
     */
    public function firstDocumentPositionBuyerRequisitionerGlobalId(): bool
    {
        return false;
    }

    /**
     * Go to the next global ID of the position-level buyer requisitioner party
     *
     * @return bool
     */
    public function nextDocumentPositionBuyerRequisitionerGlobalId(): bool
    {
        return false;
    }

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
    public function getDocumentPositionBuyerRequisitionerGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGlobalId = null;
        $newGlobalIdType = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Tax Registration of the position-level buyer requisitioner party
     *
     * @return bool
     */
    public function firstDocumentPositionBuyerRequisitionerTaxRegistration(): bool
    {
        return false;
    }

    /**
     * Go to the next Tax Registration of the position-level buyer requisitioner party
     *
     * @return bool
     */
    public function nextDocumentPositionBuyerRequisitionerTaxRegistration(): bool
    {
        return false;
    }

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
    public function getDocumentPositionBuyerRequisitionerTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxRegistrationType = null;
        $newTaxRegistrationId = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first address of the position-level buyer requisitioner party
     *
     * @return bool
     */
    public function firstDocumentPositionBuyerRequisitionerAddress(): bool
    {
        return false;
    }

    /**
     * Go to the next address of the position-level buyer requisitioner party
     *
     * @return bool
     */
    public function nextDocumentPositionBuyerRequisitionerAddress(): bool
    {
        return false;
    }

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
    public function getDocumentPositionBuyerRequisitionerAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newAddressLine1 = null;
        $newAddressLine2 = null;
        $newAddressLine3 = null;
        $newPostcode = null;
        $newCity = null;
        $newCountryId = null;
        $newSubDivision = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first the legal information of the position-level buyer requisitioner party
     *
     * @return bool
     */
    public function firstDocumentPositionBuyerRequisitionerLegalOrganisation(): bool
    {
        return false;
    }

    /**
     * Go to the next the legal information of the position-level buyer requisitioner party
     *
     * @return bool
     */
    public function nextDocumentPositionBuyerRequisitionerLegalOrganisation(): bool
    {
        return false;
    }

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
    public function getDocumentPositionBuyerRequisitionerLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newId = null;
        $newName = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first contact information of the position-level buyer requisitioner party
     *
     * @return bool
     */
    public function firstDocumentPositionBuyerRequisitionerContact(): bool
    {
        return false;
    }

    /**
     * Go to the next contact information of the position-level buyer requisitioner party
     *
     * @return bool
     */
    public function nextDocumentPositionBuyerRequisitionerContact(): bool
    {
        return false;
    }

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
    public function getDocumentPositionBuyerRequisitionerContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newPersonName = null;
        $newDepartmentName = null;
        $newPhoneNumber = null;
        $newFaxNumber = null;
        $newEmailAddress = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first communication information of the position-level buyer requisitioner party
     *
     * @return bool
     */
    public function firstDocumentPositionBuyerRequisitionerCommunication(): bool
    {
        return false;
    }

    /**
     * Go to the next communication information of the position-level buyer requisitioner party
     *
     * @return bool
     */
    public function nextDocumentPositionBuyerRequisitionerCommunication(): bool
    {
        return false;
    }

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
    public function getDocumentPositionBuyerRequisitionerCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newUri = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the name of the Ship-To party from latest position
     *
     * @param  string $newName __BT-X-50, From EXTENDED__ The full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    public function getDocumentPositionShipToName(
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $documentPosition = $this->resolveCurrentDocumentPosition();

        $newName = $documentPosition->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the description of the position-level ship-to party
     *
     * @param  null|string $newDescription Additional information about the position-level ship-to party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    public function getDocumentPositionShipToDescription(
        ?string &$newDescription
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDescription = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the role code of the PositionShipTo trade party.
     *
     * @param  null|string $newRoleCode __BT-X-541, From EXTENDED__ Party role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    public function getDocumentPositionShipToRoleCode(
        ?string &$newRoleCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newRoleCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newRoleCode = $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getRoleCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the Ship-To party
     *
     * @return bool
     */
    public function firstDocumentPositionShipToId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getID() ?? []
            ),
            'documentpositionshiptoid'
        );
    }

    /**
     * Go to the next ID of the Ship-To party
     *
     * @return bool
     */
    public function nextDocumentPositionShipToId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getID() ?? []
            ),
            'documentpositionshiptoid'
        );
    }

    /**
     * Get the ID of the Ship-To party
     *
     * @param  null|string $newId __BT-X-48, From EXTENDED__ An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentPositionShipToId(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $positionShipToIds = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getID() ?? []);

        /**
         * @var IDType
         */
        $positionShipToId = $positionShipToIds[InvoiceSuitePointerUtils::getValue('documentpositionshiptoid')];

        $newId = $positionShipToId->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the Ship-To party from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionShipToGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getGlobalID() ?? []
            ),
            'documentpositionshiptoglobalid'
        );
    }

    /**
     * Go to the next ID of the Ship-To party from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionShipToGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getGlobalID() ?? []
            ),
            'documentpositionshiptoglobalid'
        );
    }

    /**
     * Get the Global ID of the Ship-To party from latest position
     *
     * @param  null|string $newGlobalId     __BT-X-49, From EXTENDED__ A global identifier of the party
     * @param  null|string $newGlobalIdType __BT-X-49-0, From EXTENDED__ Type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    public function getDocumentPositionShipToGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGlobalId = null;
        $newGlobalIdType = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $positionShipToIds = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getGlobalID() ?? []);

        /**
         * @var IDType
         */
        $positionShipToId = $positionShipToIds[InvoiceSuitePointerUtils::getValue('documentpositionshiptoglobalid')];

        $newGlobalId = $positionShipToId->getValue();
        $newGlobalIdType = $positionShipToId->getSchemeID();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Tax Registration of the Ship-To party from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionShipToTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentpositionshiptotaxregistration'
        );
    }

    /**
     * Go to the next Tax Registration of the Ship-To party from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionShipToTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentpositionshiptotaxregistration'
        );
    }

    /**
     * Get the Tax Registration of the Ship-To party from latest position
     *
     * @param  null|string $newTaxRegistrationType __BT-X-66-0, From EXTENDED__ Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   __BT-X-66, From EXTENDED__ Tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    public function getDocumentPositionShipToTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxRegistrationType = null;
        $newTaxRegistrationId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TaxRegistrationType>
         */
        $positionShipToTaxRegistrations = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getSpecifiedTaxRegistration() ?? []);

        /**
         * @var TaxRegistrationType
         */
        $positionShipToTaxRegistration = $positionShipToTaxRegistrations[InvoiceSuitePointerUtils::getValue('documentpositionshiptotaxregistration')];

        $newTaxRegistrationType = $positionShipToTaxRegistration->getID()?->getSchemeID();
        $newTaxRegistrationId = $positionShipToTaxRegistration->getID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first address of the Ship-To party from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionShipToAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentpositionshiptoaddress'
        );
    }

    /**
     * Go to the first address of the Ship-To party from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionShipToAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentpositionshiptoaddress'
        );
    }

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
    public function getDocumentPositionShipToAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newAddressLine1 = null;
        $newAddressLine2 = null;
        $newAddressLine3 = null;
        $newPostcode = null;
        $newCity = null;
        $newCountryId = null;
        $newSubDivision = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAddressType>
         */
        $positionShipToAddresses = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getPostalTradeAddress() ?? []);

        /**
         * @var TradeAddressType
         */
        $positionShipToAddress = $positionShipToAddresses[InvoiceSuitePointerUtils::getValue('documentpositionshiptoaddress')];

        $newAddressLine1 = $positionShipToAddress->getLineOne()?->getValue();
        $newAddressLine2 = $positionShipToAddress->getLineTwo()?->getValue();
        $newAddressLine3 = $positionShipToAddress->getLineThree()?->getValue();
        $newPostcode = $positionShipToAddress->getPostcodeCode()?->getValue();
        $newCity = $positionShipToAddress->getCityName()?->getValue();
        $newCountryId = $positionShipToAddress->getCountryID()?->getValue();
        $newSubDivision = $positionShipToAddress->getCountrySubDivisionName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first the legal information of the Ship-To party from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionShipToLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentpositionshiptolegalorganisation'
        );
    }

    /**
     * Go to the next the legal information of the Ship-To party from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionShipToLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentpositionshiptolegalorganisation'
        );
    }

    /**
     * Get the legal information of the Ship-To party from latest position
     *
     * @param  null|string $newType __BT-X-51-0, From EXTENDED__ Type of the identification number of the legal registration of the party
     * @param  null|string $newId   __BT-X-51, From EXTENDED__ Identification number of the legal registration of the party
     * @param  null|string $newName __BT-X-52, From EXTENDED__ Name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    public function getDocumentPositionShipToLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newId = null;
        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<LegalOrganizationType>
         */
        $positionShipToLegalOrganisations = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getSpecifiedLegalOrganization() ?? []);

        /**
         * @var LegalOrganizationType
         */
        $positionShipToLegalOrganisation = $positionShipToLegalOrganisations[InvoiceSuitePointerUtils::getValue('documentpositionshiptolegalorganisation')];

        $newType = $positionShipToLegalOrganisation->getID()?->getSchemeID();
        $newId = $positionShipToLegalOrganisation->getID()?->getValue();
        $newName = $positionShipToLegalOrganisation->getTradingBusinessName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first contact information of the Ship-To party from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionShipToContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentpositionshiptocontact'
        );
    }

    /**
     * Go to the next contact information of the Ship-To party from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionShipToContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentpositionshiptocontact'
        );
    }

    /**
     * Get the contact information of the Ship-To party from latest position
     *
     * @param  null|string $newPersonName     __BT-X-54, From EXTENDED__ Name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName __BT-X-54-1, From EXTENDED__ Name of the department for the contact point
     * @param  null|string $newPhoneNumber    __BT-X-55, From EXTENDED__ Telephone number for the contact point
     * @param  null|string $newFaxNumber      __BT-X-56, From EXTENDED__ Fax number of the contact point
     * @param  null|string $newEmailAddress   __BT-X-57, From EXTENDED__ E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    public function getDocumentPositionShipToContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newPersonName = null;
        $newDepartmentName = null;
        $newPhoneNumber = null;
        $newFaxNumber = null;
        $newEmailAddress = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeContactType>
         */
        $positionShipToContacts = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getDefinedTradeContact() ?? []);

        /**
         * @var TradeContactType
         */
        $positionShipToContact = $positionShipToContacts[InvoiceSuitePointerUtils::getValue('documentpositionshiptocontact')];

        $newPersonName = $positionShipToContact->getPersonName()?->getValue();
        $newDepartmentName = $positionShipToContact->getDepartmentName()?->getValue();
        $newPhoneNumber = $positionShipToContact->getTelephoneUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newFaxNumber = $positionShipToContact->getFaxUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newEmailAddress = $positionShipToContact->getEmailURIUniversalCommunication()?->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first communication information of the Ship-To party from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionShipToCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentpositionshiptoecommunication'
        );
    }

    /**
     * Go to the next communication information of the Ship-To party from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionShipToCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentpositionshiptoecommunication'
        );
    }

    /**
     * Get the communication information of the Ship-To party from latest position
     *
     * @param  null|string $newType __BT-X-65-0, From EXTENDED__ The type for the party's electronic address
     * @param  null|string $newUri  __BT-X-65, From EXTENDED__ The party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    public function getDocumentPositionShipToCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newUri = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<UniversalCommunicationType>
         */
        $positionShipToElectronicCommunications = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getShipToTradeParty()?->getURIUniversalCommunication() ?? []);

        /**
         * @var UniversalCommunicationType
         */
        $positionShipToElectronicCommunication = $positionShipToElectronicCommunications[InvoiceSuitePointerUtils::getValue('documentpositionshiptoecommunication')];

        $newType = $positionShipToElectronicCommunication->getURIID()?->getSchemeID();
        $newUri = $positionShipToElectronicCommunication->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the name of the ultimate Ship-To party from latest position
     *
     * @param  null|string $newName __BT-X-69, From EXTENDED__ The full formal name under which the party is registered
     * @return static
     *
     * @param-out null|string $newName
     */
    public function getDocumentPositionUltimateShipToName(
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $documentPosition = $this->resolveCurrentDocumentPosition();

        $newName = $documentPosition->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the description of the position-level ultimate ship-to party
     *
     * @param  null|string $newDescription Additional information about the position-level ultimate ship-to party
     * @return static
     *
     * @param-out null|string $newDescription
     */
    public function getDocumentPositionUltimateShipToDescription(
        ?string &$newDescription
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDescription = null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the role code of the PositionUltimateShipTo trade party.
     *
     * @param  null|string $newRoleCode __BT-X-542, From EXTENDED__ Party role code (UNTDID 3035)
     * @return static
     *
     * @param-out null|string $newRoleCode
     */
    public function getDocumentPositionUltimateShipToRoleCode(
        ?string &$newRoleCode
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newRoleCode = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newRoleCode = $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getRoleCode()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the ultimate Ship-To party
     *
     * @return bool
     */
    public function firstDocumentPositionUltimateShipToId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getID() ?? []
            ),
            'documentpositionultimateshiptoid'
        );
    }

    /**
     * Go to the next ID of the ultimate Ship-To party
     *
     * @return bool
     */
    public function nextDocumentPositionUltimateShipToId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getID() ?? []
            ),
            'documentpositionultimateshiptoid'
        );
    }

    /**
     * Get the ID of the ultimate Ship-To party
     *
     * @param  null|string $newId __BT-X-67, From EXTENDED__ An identifier of the party. In many systems, identification is key information.
     * @return static
     *
     * @param-out null|string $newId
     */
    public function getDocumentPositionUltimateShipToId(
        ?string &$newId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $positionShipToIds = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getID() ?? []);

        /**
         * @var IDType
         */
        $positionShipToId = $positionShipToIds[InvoiceSuitePointerUtils::getValue('documentpositionultimateshiptoid')];

        $newId = $positionShipToId->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first ID of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionUltimateShipToGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getGlobalID() ?? []
            ),
            'documentpositionultimateshiptoglobalid'
        );
    }

    /**
     * Go to the next ID of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionUltimateShipToGlobalId(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getGlobalID() ?? []
            ),
            'documentpositionultimateshiptoglobalid'
        );
    }

    /**
     * Get the Global ID of the ultimate Ship-To party from latest position
     *
     * @param  null|string $newGlobalId     __BT-X-68, From EXTENDED__ A global identifier of the party
     * @param  null|string $newGlobalIdType __BT-X-68-0, From EXTENDED__ Type of the global identifier of the party
     * @return static
     *
     * @param-out null|string $newGlobalId
     * @param-out null|string $newGlobalIdType
     */
    public function getDocumentPositionUltimateShipToGlobalId(
        ?string &$newGlobalId,
        ?string &$newGlobalIdType
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newGlobalId = null;
        $newGlobalIdType = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<IDType>
         */
        $positionShipToIds = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getGlobalID() ?? []);

        /**
         * @var IDType
         */
        $positionShipToId = $positionShipToIds[InvoiceSuitePointerUtils::getValue('documentpositionultimateshiptoglobalid')];

        $newGlobalId = $positionShipToId->getValue();
        $newGlobalIdType = $positionShipToId->getSchemeID();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Tax Registration of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionUltimateShipToTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentpositionultimateshiptotaxregistration'
        );
    }

    /**
     * Go to the next Tax Registration of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionUltimateShipToTaxRegistration(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getSpecifiedTaxRegistration() ?? []
            ),
            'documentpositionultimateshiptotaxregistration'
        );
    }

    /**
     * Get the Tax Registration of the ultimate Ship-To party from latest position
     *
     * @param  null|string $newTaxRegistrationType __BT-X-84-0, From EXTENDED__ Type of tax identification number of the party (e.g. FC = Tax number or VA = Sales tax identification number).
     * @param  null|string $newTaxRegistrationId   __BT-X-84, From EXTENDED__ Tax identification number
     * @return static
     *
     * @param-out null|string $newTaxRegistrationType
     * @param-out null|string $newTaxRegistrationId
     */
    public function getDocumentPositionUltimateShipToTaxRegistration(
        ?string &$newTaxRegistrationType,
        ?string &$newTaxRegistrationId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxRegistrationType = null;
        $newTaxRegistrationId = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TaxRegistrationType>
         */
        $positionShipToTaxRegistrations = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getSpecifiedTaxRegistration() ?? []);

        /**
         * @var TaxRegistrationType
         */
        $positionShipToTaxRegistration = $positionShipToTaxRegistrations[InvoiceSuitePointerUtils::getValue('documentpositionultimateshiptotaxregistration')];

        $newTaxRegistrationType = $positionShipToTaxRegistration->getID()?->getSchemeID();
        $newTaxRegistrationId = $positionShipToTaxRegistration->getID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first address of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionUltimateShipToAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentpositionultimateshiptoaddress'
        );
    }

    /**
     * Go to the first address of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionUltimateShipToAddress(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getPostalTradeAddress() ?? []
            ),
            'documentpositionultimateshiptoaddress'
        );
    }

    /**
     * Get the address of the ultimate Ship-To party from latest position
     *
     * @param  null|string $newAddressLine1 __BT-X-77, From EXTENDED__ The main line in the address. This is usually the street name and house number or the post office box.
     * @param  null|string $newAddressLine2 __BT-X-78, From EXTENDED__ Line 2 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newAddressLine3 __BT-X-79, From EXTENDED__ Line 3 of the address. This is an additional address line in an address that can be used to provide additional details in addition to the main line.
     * @param  null|string $newPostcode     __BT-X-76, From EXTENDED__ Zip code of the city or municipality in which the party's address is located
     * @param  null|string $newCity         __BT-X-80, From EXTENDED__ Name of the city or municipality in which the party's address is located
     * @param  null|string $newCountryId    __BT-X-81, From EXTENDED__ Country in which the party's address is located
     * @param  null|string $newSubDivision  __BT-X-82, From EXTENDED__ Region or federal state in which the party's address is located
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
    public function getDocumentPositionUltimateShipToAddress(
        ?string &$newAddressLine1,
        ?string &$newAddressLine2,
        ?string &$newAddressLine3,
        ?string &$newPostcode,
        ?string &$newCity,
        ?string &$newCountryId,
        ?string &$newSubDivision
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newAddressLine1 = null;
        $newAddressLine2 = null;
        $newAddressLine3 = null;
        $newPostcode = null;
        $newCity = null;
        $newCountryId = null;
        $newSubDivision = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAddressType>
         */
        $positionShipToAddresses = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getPostalTradeAddress() ?? []);

        /**
         * @var TradeAddressType
         */
        $positionShipToAddress = $positionShipToAddresses[InvoiceSuitePointerUtils::getValue('documentpositionultimateshiptoaddress')];

        $newAddressLine1 = $positionShipToAddress->getLineOne()?->getValue();
        $newAddressLine2 = $positionShipToAddress->getLineTwo()?->getValue();
        $newAddressLine3 = $positionShipToAddress->getLineThree()?->getValue();
        $newPostcode = $positionShipToAddress->getPostcodeCode()?->getValue();
        $newCity = $positionShipToAddress->getCityName()?->getValue();
        $newCountryId = $positionShipToAddress->getCountryID()?->getValue();
        $newSubDivision = $positionShipToAddress->getCountrySubDivisionName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first the legal information of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionUltimateShipToLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentpositionultimateshiptolegalorganisation'
        );
    }

    /**
     * Go to the next the legal information of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionUltimateShipToLegalOrganisation(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getSpecifiedLegalOrganization() ?? []
            ),
            'documentpositionultimateshiptolegalorganisation'
        );
    }

    /**
     * Get the legal information of the ultimate Ship-To party from latest position
     *
     * @param  null|string $newType __BT-X-70-0, From EXTENDED__ Type of the identification number of the legal registration of the party
     * @param  null|string $newId   __BT-X-70, From EXTENDED__ Identification number of the legal registration of the party
     * @param  null|string $newName __BT-X-71, From EXTENDED__ Name by which the party is known, if different from the party's name
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newId
     * @param-out null|string $newName
     */
    public function getDocumentPositionUltimateShipToLegalOrganisation(
        ?string &$newType,
        ?string &$newId,
        ?string &$newName
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newId = null;
        $newName = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<LegalOrganizationType>
         */
        $positionShipToLegalOrganisations = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getSpecifiedLegalOrganization() ?? []);

        /**
         * @var LegalOrganizationType
         */
        $positionShipToLegalOrganisation = $positionShipToLegalOrganisations[InvoiceSuitePointerUtils::getValue('documentpositionultimateshiptolegalorganisation')];

        $newType = $positionShipToLegalOrganisation->getID()?->getSchemeID();
        $newId = $positionShipToLegalOrganisation->getID()?->getValue();
        $newName = $positionShipToLegalOrganisation->getTradingBusinessName()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first contact information of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionUltimateShipToContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentpositionultimateshiptocontact'
        );
    }

    /**
     * Go to the next contact information of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionUltimateShipToContact(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getDefinedTradeContact() ?? []
            ),
            'documentpositionultimateshiptocontact'
        );
    }

    /**
     * Get the contact information of the ultimate Ship-To party from latest position
     *
     * @param  null|string $newPersonName     __BT-X-72, From EXTENDED__ Name of contact person or department or office for the contact point
     * @param  null|string $newDepartmentName __BT-X-72-1, From EXTENDED__ Name of the department for the contact point
     * @param  null|string $newPhoneNumber    __BT-X-73, From EXTENDED__ Telephone number for the contact point
     * @param  null|string $newFaxNumber      __BT-X-74, From EXTENDED__ Fax number of the contact point
     * @param  null|string $newEmailAddress   __BT-X-75, From EXTENDED__ E-Mail address of the contact point
     * @return static
     *
     * @param-out null|string $newPersonName
     * @param-out null|string $newDepartmentName
     * @param-out null|string $newPhoneNumber
     * @param-out null|string $newFaxNumber
     * @param-out null|string $newEmailAddress
     */
    public function getDocumentPositionUltimateShipToContact(
        ?string &$newPersonName,
        ?string &$newDepartmentName,
        ?string &$newPhoneNumber,
        ?string &$newFaxNumber,
        ?string &$newEmailAddress
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newPersonName = null;
        $newDepartmentName = null;
        $newPhoneNumber = null;
        $newFaxNumber = null;
        $newEmailAddress = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeContactType>
         */
        $positionShipToContacts = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getDefinedTradeContact() ?? []);

        /**
         * @var TradeContactType
         */
        $positionShipToContact = $positionShipToContacts[InvoiceSuitePointerUtils::getValue('documentpositionultimateshiptocontact')];

        $newPersonName = $positionShipToContact->getPersonName()?->getValue();
        $newDepartmentName = $positionShipToContact->getDepartmentName()?->getValue();
        $newPhoneNumber = $positionShipToContact->getTelephoneUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newFaxNumber = $positionShipToContact->getFaxUniversalCommunication()?->getCompleteNumber()?->getValue();
        $newEmailAddress = $positionShipToContact->getEmailURIUniversalCommunication()?->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first communication information of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionUltimateShipToCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentpositionultimateshiptoecommunication'
        );
    }

    /**
     * Go to the next communication information of the ultimate Ship-To party from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionUltimateShipToCommunication(): bool
    {
        if ($this->supportsNotAtLeastExtended()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getURIUniversalCommunication() ?? []
            ),
            'documentpositionultimateshiptoecommunication'
        );
    }

    /**
     * Get the communication information of the ultimate Ship-To party from latest position
     *
     * @param  null|string $newType __BT-X-75-0, From EXTENDED__ The type for the party's electronic address
     * @param  null|string $newUri  __BT-X-75, From EXTENDED__ The party's electronic address
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newUri
     */
    public function getDocumentPositionUltimateShipToCommunication(
        ?string &$newType,
        ?string &$newUri
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newUri = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<UniversalCommunicationType>
         */
        $positionShipToElectronicCommunications = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getUltimateShipToTradeParty()?->getURIUniversalCommunication() ?? []);

        /**
         * @var UniversalCommunicationType
         */
        $positionShipToElectronicCommunication = $positionShipToElectronicCommunications[InvoiceSuitePointerUtils::getValue('documentpositionultimateshiptoecommunication')];

        $newType = $positionShipToElectronicCommunication->getURIID()?->getSchemeID();
        $newUri = $positionShipToElectronicCommunication->getURIID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Get the date of the delivery from latest position
     *
     * @param  null|DateTimeInterface $newDate __BT-X-85, From EXTENDED__
     * @return static
     *
     * @param-out null|DateTimeInterface $newDate
     *
     * @throws ValueError
     */
    public function getDocumentPositionSupplyChainEvent(
        ?DateTimeInterface &$newDate
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newDate = null;

        if ($this->supportsNotAtLeastExtendedWithTrace(__METHOD__)) {
            return $this;
        }

        $newDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getActualDeliverySupplyChainEvent()?->getOccurrenceDateTime()?->getDateTimeString()?->getValue(),
            $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeDelivery()?->getActualDeliverySupplyChainEvent()?->getOccurrenceDateTime()?->getDateTimeString()?->getFormat()
        );

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first billing period
     *
     * @return bool
     */
    public function firstDocumentPositionBillingPeriod(): bool
    {
        if ($this->supportsNotAtLeastBasic()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getBillingSpecifiedPeriod() ?? []
            ),
            'documentpositionbillingperiod'
        );
    }

    /**
     * Go to the next billing period
     *
     * @return bool
     */
    public function nextDocumentPositionBillingPeriod(): bool
    {
        if ($this->supportsNotAtLeastBasic()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getBillingSpecifiedPeriod() ?? []
            ),
            'documentpositionbillingperiod'
        );
    }

    /**
     * Get the start and/or end date of the billing period from latest position
     *
     * @param  null|DateTimeInterface $newStartDate   __BT-134, From BASIC__ Start of the billing period
     * @param  null|DateTimeInterface $newEndDate     __BT-135, From BASIC__ End of the billing period
     * @param  null|string            $newDescription __BT-X-264, From EXTENDED__ Further information of the billing period (Obsolete)
     * @return static
     *
     * @param-out null|DateTimeInterface $newStartDate
     * @param-out null|DateTimeInterface $newEndDate
     * @param-out null|string            $newDescription
     *
     * @throws ValueError
     */
    public function getDocumentPositionBillingPeriod(
        ?DateTimeInterface &$newStartDate,
        ?DateTimeInterface &$newEndDate,
        ?string &$newDescription,
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newStartDate = null;
        $newEndDate = null;
        $newDescription = null;

        if ($this->supportsNotAtLeastBasicWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<SpecifiedPeriodType>
         */
        $positionBillingPeriods = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getBillingSpecifiedPeriod() ?? []);

        /**
         * @var SpecifiedPeriodType
         */
        $positionBillingPeriod = $positionBillingPeriods[InvoiceSuitePointerUtils::getValue('documentpositionbillingperiod')];

        $newStartDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $positionBillingPeriod->getStartDateTime()?->getDateTimeString()?->getValue(),
            $positionBillingPeriod->getStartDateTime()?->getDateTimeString()?->getFormat()
        );
        $newEndDate = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime(
            $positionBillingPeriod->getEndDateTime()?->getDateTimeString()?->getValue(),
            $positionBillingPeriod->getEndDateTime()?->getDateTimeString()?->getFormat()
        );
        $newDescription = $this->supportsAtLeastExtended() ? ($positionBillingPeriod->getDescription()?->getValue()) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first position's tax information from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionTax(): bool
    {
        if ($this->supportsNotAtLeastBasic()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::limitToOneWhen(
                $this->supportsNotAtLeastExtended(),
                InvoiceSuiteArrayUtils::ensure(
                    $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getApplicableTradeTax() ?? []
                ),
            ),
            'documentpositiontax'
        );
    }

    /**
     * Go to the next position's tax information from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionTax(): bool
    {
        if ($this->supportsNotAtLeastBasic()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::limitToOneWhen(
                $this->supportsNotAtLeastExtended(),
                InvoiceSuiteArrayUtils::ensure(
                    $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getApplicableTradeTax() ?? []
                ),
            ),
            'documentpositiontax'
        );
    }

    /**
     * Get the position's tax information from latest position
     *
     * @param  null|string $newTaxCategory         __BT-151, From BASIC__ Coded description of the tax category
     * @param  null|string $newTaxType             __BT-151-0, From BASIC__ Coded description of the tax type
     * @param  null|float  $newTaxAmount           __BT-X-95, From EXTENDED__ Tax total amount
     * @param  null|float  $newTaxPercent          __BT-152, From BASIC__ Tax Rate (Percentage)
     * @param  null|string $newExemptionReason     __BT-X-96, From EXTENDED__ Reason for tax exemption (free text)
     * @param  null|string $newExemptionReasonCode __BT-X-97, From EXTENDED__ Reason for tax exemption (Code)
     * @return static
     *
     * @param-out null|string $newTaxCategory
     * @param-out null|string $newTaxType
     * @param-out null|float  $newTaxAmount
     * @param-out null|float  $newTaxPercent
     * @param-out null|string $newExemptionReason
     * @param-out null|string $newExemptionReasonCode
     */
    public function getDocumentPositionTax(
        ?string &$newTaxCategory,
        ?string &$newTaxType,
        ?float &$newTaxAmount,
        ?float &$newTaxPercent,
        ?string &$newExemptionReason,
        ?string &$newExemptionReasonCode,
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newTaxCategory = null;
        $newTaxType = null;
        $newTaxAmount = null;
        $newTaxPercent = null;
        $newExemptionReason = null;
        $newExemptionReasonCode = null;

        if ($this->supportsNotAtLeastBasicWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeTaxType>
         */
        $positionTaxes = InvoiceSuiteArrayUtils::limitToOneWhen(
            $this->supportsNotAtLeastExtended(),
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getApplicableTradeTax() ?? []
            )
        );

        /**
         * @var TradeTaxType
         */
        $positionTax = $positionTaxes[InvoiceSuitePointerUtils::getValue('documentpositiontax')];

        $newTaxCategory = $positionTax->getCategoryCode()?->getValue();
        $newTaxType = $positionTax->getTypeCode()?->getValue();
        $newTaxAmount = $this->supportsAtLeastExtended() ? ($positionTax->getCalculatedAmount()?->getValue()) : null;
        $newTaxPercent = $positionTax->getRateApplicablePercent()?->getValue();
        $newExemptionReason = $this->supportsAtLeastExtended() ? ($positionTax->getExemptionReason()?->getValue()) : null;
        $newExemptionReasonCode = $this->supportsAtLeastExtended() ? ($positionTax->getExemptionReasonCode()?->getValue()) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first Document position Allowance/Charge from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionAllowanceCharge(): bool
    {
        if ($this->supportsNotAtLeastBasic()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getSpecifiedTradeAllowanceCharge() ?? []
            ),
            'documentpositionallowancecharge'
        );
    }

    /**
     * Go to the next Document position Allowance/Charge from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionAllowanceCharge(): bool
    {
        if ($this->supportsNotAtLeastBasic()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getSpecifiedTradeAllowanceCharge() ?? []
            ),
            'documentpositionallowancecharge'
        );
    }

    /**
     * Get Document position Allowance/Charge from latest position
     *
     * @param  null|bool   $newChargeIndicator           __BG-27-0/BG-28-0, From BASIC__ Switch that indicates whether the following data refer to an surcharge or a discount, true means that this an charge
     * @param  null|float  $newAllowanceChargeAmount     __BT-136/BT-141, From BASIC__ Amount of the surcharge or discount
     * @param  null|float  $newAllowanceChargeBaseAmount __BT-137, From EN 16931__ The base amount that may be used in conjunction with the percentage of the surcharge or discount
     * @param  null|string $newAllowanceChargeReason     __BT-139/BT-144, From BASIC__ Reason given in text form for the surcharge or discount
     * @param  null|string $newAllowanceChargeReasonCode __BT-140/BT-145, From BASIC__ Reason given as a code for the surcharge or discount
     * @param  null|float  $newAllowanceChargePercent    __BT-138, From EN 16931__ Percentage that may be used, in conjunction with the document level allowance base amount, to calculate the document level allowance or charge amount. To state 20%, use value 20
     * @return static
     *
     * @param-out null|bool   $newChargeIndicator
     * @param-out null|float  $newAllowanceChargeAmount
     * @param-out null|float  $newAllowanceChargeBaseAmount
     * @param-out null|string $newAllowanceChargeReason
     * @param-out null|string $newAllowanceChargeReasonCode
     * @param-out null|float  $newAllowanceChargePercent
     */
    public function getDocumentPositionAllowanceCharge(
        ?bool &$newChargeIndicator,
        ?float &$newAllowanceChargeAmount,
        ?float &$newAllowanceChargeBaseAmount,
        ?string &$newAllowanceChargeReason,
        ?string &$newAllowanceChargeReasonCode,
        ?float &$newAllowanceChargePercent
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newChargeIndicator = null;
        $newAllowanceChargeAmount = null;
        $newAllowanceChargeBaseAmount = null;
        $newAllowanceChargeReason = null;
        $newAllowanceChargeReasonCode = null;
        $newAllowanceChargePercent = null;

        if ($this->supportsNotAtLeastBasicWithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAllowanceChargeType>
         */
        $positionAllowanceCharges = InvoiceSuiteArrayUtils::ensure($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getSpecifiedTradeAllowanceCharge() ?? []);

        /**
         * @var TradeAllowanceChargeType
         */
        $positionAllowanceCharge = $positionAllowanceCharges[InvoiceSuitePointerUtils::getValue('documentpositionallowancecharge')];

        $newChargeIndicator = $positionAllowanceCharge->getChargeIndicator()?->getIndicator();
        $newAllowanceChargeAmount = $positionAllowanceCharge->getActualAmount()?->getValue();
        $newAllowanceChargeBaseAmount = $this->supportsAtLeastEn16931() ? ($positionAllowanceCharge->getBasisAmount()?->getValue()) : null;
        $newAllowanceChargeReason = $positionAllowanceCharge->getReason()?->getValue();
        $newAllowanceChargeReasonCode = $positionAllowanceCharge->getReasonCode()?->getValue();
        $newAllowanceChargePercent = $this->supportsAtLeastEn16931() ? ($positionAllowanceCharge->getCalculationPercent()?->getValue()) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Returns true if a position summation exists
     *
     * @return bool
     */
    public function firstDocumentPositionSummation(): bool
    {
        if ($this->supportsNotAtLeastBasic()) {
            return false;
        }

        return !is_null($this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getSpecifiedTradeSettlementLineMonetarySummation());
    }

    /**
     * Get the document position summation from latest position
     *
     * @param  null|float $newNetAmount           __BT-131, From BASIC__ Net amount
     * @param  null|float $newChargeTotalAmount   __BT-X-327, From EXTENDED__ Sum of the charges
     * @param  null|float $newDiscountTotalAmount __BT-X-328, From EXTENDED__ Sum of the discounts
     * @param  null|float $newTaxTotalAmount      __BT-X-329, From EXTENDED__ Total amount of the line (in the invoice currency)
     * @param  null|float $newGrossAmount         __BT-X-330, From EXTENDED__ Total invoice line amount including sales tax
     * @return static
     *
     * @param-out null|float $newNetAmount
     * @param-out null|float $newChargeTotalAmount
     * @param-out null|float $newDiscountTotalAmount
     * @param-out null|float $newTaxTotalAmount
     * @param-out null|float $newGrossAmount
     */
    public function getDocumentPositionSummation(
        ?float &$newNetAmount,
        ?float &$newChargeTotalAmount,
        ?float &$newDiscountTotalAmount,
        ?float &$newTaxTotalAmount,
        ?float &$newGrossAmount
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newNetAmount = null;
        $newChargeTotalAmount = null;
        $newDiscountTotalAmount = null;
        $newTaxTotalAmount = null;
        $newGrossAmount = null;

        if ($this->supportsNotAtLeastBasicWithTrace(__METHOD__)) {
            return $this;
        }

        $positionSummation = $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getSpecifiedTradeSettlementLineMonetarySummation();
        $taxTotalAmounts = $positionSummation?->getTaxTotalAmount() ?? [];
        $taxTotalAmount = InvoiceSuiteArrayUtils::first($taxTotalAmounts);

        $newNetAmount = $positionSummation?->getLineTotalAmount()?->getValue();
        $newChargeTotalAmount = $this->supportsAtLeastExtended() ? ($positionSummation?->getChargeTotalAmount()?->getValue()) : null;
        $newDiscountTotalAmount = $this->supportsAtLeastExtended() ? ($positionSummation?->getAllowanceTotalAmount()?->getValue()) : null;
        $newTaxTotalAmount = $this->supportsAtLeastExtended() && false !== $taxTotalAmount ? ($taxTotalAmount->getValue()) : null;
        $newGrossAmount = $this->supportsAtLeastExtended() ? ($positionSummation?->getGrandTotalAmount()?->getValue()) : null;

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Go to the first posting reference from latest position
     *
     * @return bool
     */
    public function firstDocumentPositionPostingReference(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasFirst(
            InvoiceSuiteArrayUtils::limitToOneWhen(
                $this->supportsNotAtLeastExtended(),
                InvoiceSuiteArrayUtils::ensure(
                    $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getReceivableSpecifiedTradeAccountingAccount() ?? []
                )
            ),
            'documentpositionpostingreference'
        );
    }

    /**
     * Go to the next posting reference from latest position
     *
     * @return bool
     */
    public function nextDocumentPositionPostingReference(): bool
    {
        if ($this->supportsNotAtLeastEn16931()) {
            return false;
        }

        return InvoiceSuitePointerUtils::hasNext(
            InvoiceSuiteArrayUtils::limitToOneWhen(
                $this->supportsNotAtLeastExtended(),
                InvoiceSuiteArrayUtils::ensure(
                    $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getReceivableSpecifiedTradeAccountingAccount() ?? []
                )
            ),
            'documentpositionpostingreference'
        );
    }

    /**
     * Get a position's posting reference from latest position
     *
     * @param  null|string $newType      __BT-X-99, From EXTENDED__ Type of the posting reference
     * @param  null|string $newAccountId __BT-133, From EN 16931__ Posting reference of the byuer
     * @return static
     *
     * @param-out null|string $newType
     * @param-out null|string $newAccountId
     */
    public function getDocumentPositionPostingReference(
        ?string &$newType,
        ?string &$newAccountId
    ): static {
        $this->traceMethodEnter(__METHOD__);

        $newType = null;
        $newAccountId = null;

        if ($this->supportsNotAtLeastEn16931WithTrace(__METHOD__)) {
            return $this;
        }

        /**
         * @var array<TradeAccountingAccountType>
         */
        $positionPostingReferences = InvoiceSuiteArrayUtils::limitToOneWhen(
            $this->supportsNotAtLeastExtended(),
            InvoiceSuiteArrayUtils::ensure(
                $this->resolveCurrentDocumentPosition()->getSpecifiedLineTradeSettlement()?->getReceivableSpecifiedTradeAccountingAccount() ?? []
            )
        );

        /**
         * @var TradeAccountingAccountType
         */
        $positionPostingReference = $positionPostingReferences[InvoiceSuitePointerUtils::getValue('documentpositionpostingreference')];

        $newType = $this->supportsAtLeastExtended() ? ($positionPostingReference->getTypeCode()?->getValue()) : null;
        $newAccountId = $positionPostingReference->getID()?->getValue();

        $this->traceMethodExit(__METHOD__);

        return $this;
    }

    /**
     * Returns the root object as a CrossIndustryInvoiceType
     *
     * @return CrossIndustryInvoiceType
     */
    protected function getCrossIndustryRootObject(): CrossIndustryInvoiceType
    {
        return $this->getDocumentRootObject();
    }

    /**
     * Get the currently seeked document position
     *
     * @return SupplyChainTradeLineItemType
     */
    protected function resolveCurrentDocumentPosition(): SupplyChainTradeLineItemType
    {
        /**
         * @var array<SupplyChainTradeLineItemType>
         */
        $documentPositions = InvoiceSuiteArrayUtils::ensure(
            $this->getCrossIndustryRootObject()->getSupplyChainTradeTransaction()?->getIncludedSupplyChainTradeLineItem() ?? []
        );

        return $documentPositions[InvoiceSuitePointerUtils::getValue('documentposition')];
    }
}
