<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\peppolciusat;

use horstoeko\invoicesuite\documents\providers\peppol\InvoiceSuitePeppol30CreditNoteProvider;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteXmlUtils;

/**
 * Document format provider for CIUS-AT-GOV UBL credit notes.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class InvoiceSuitePeppol30CiusAtCreditNoteProvider extends InvoiceSuitePeppol30CreditNoteProvider
{
    /**
     * {@inheritDoc}
     */
    public function getUniqueId(): string
    {
        return 'peppol30ciusatcreditnote';
    }

    /**
     * {@inheritDoc}
     */
    public function getDescription(): string
    {
        return 'CIUS-AT-GOV 1.1.0 (UBL 2.1) - Credit Note';
    }

    /**
     * {@inheritDoc}
     */
    public function getParameters(): array
    {
        return [
            'CustomizationId' => 'urn:cen.eu:en16931:2017#compliant#urn:erechnung.gv.at:CIUS-AT-NAT:1.0.0#compliant#urn:erechnung.gv.at:CIUS-AT-GOV:1.1.0',
            'ProfileId' => '',
            'AllowInvoiceDocumentReferenceDocumentType' => false,
            'AllowBuyerOrderReferenceIssueDate' => false,
            'UseDefaultPaymentMeansCodeName' => false,
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function getSerializerHandlers(): array
    {
        return [InvoiceSuitePeppol30CiusAtCreditNoteSerializerHandler::class];
    }

    /**
     * Match the specification identifier independently of the optional business process.
     *
     * {@inheritDoc}
     */
    public function getSerializedContentMatchesScheme(
        string $serializedContent
    ): bool {
        $prevUseInternalErrors = libxml_use_internal_errors(true);
        libxml_clear_errors();

        try {
            $contentDomDocument = InvoiceSuiteXmlUtils::loadXml($serializedContent);

            if (false === $contentDomDocument) {
                return false;
            }

            $contentDomXPath = InvoiceSuiteXmlUtils::createDomXPath($contentDomDocument);
            $contentDomXPath->registerNamespace('cn', 'urn:oasis:names:specification:ubl:schema:xsd:CreditNote-2');
            $contentDomXPath->registerNamespace('cbc', 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2');

            $contentQuery = InvoiceSuiteStringUtils::sprintf("/cn:CreditNote/cbc:CustomizationID[normalize-space(.)='%s']", $this->getFormatProviderParameterValue('CustomizationId', ''));
            $contentEntries = $contentDomXPath->query($contentQuery);

            return false !== $contentEntries && 1 === $contentEntries->length;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($prevUseInternalErrors);
        }
    }

    /**
     * {@inheritDoc}
     */
    public function getReaderClassName(): string
    {
        return InvoiceSuitePeppol30CiusAtCreditNoteProviderReader::class;
    }

    /**
     * {@inheritDoc}
     */
    public function getBuilderClassName(): string
    {
        return InvoiceSuitePeppol30CiusAtCreditNoteProviderBuilder::class;
    }
}
