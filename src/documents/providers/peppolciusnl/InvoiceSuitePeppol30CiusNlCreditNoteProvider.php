<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\peppolciusnl;

use horstoeko\invoicesuite\documents\providers\peppol\InvoiceSuitePeppol30CreditNoteProvider;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteXmlUtils;

/**
 * Document format provider for SI-UBL (NLCIUS) credit notes.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class InvoiceSuitePeppol30CiusNlCreditNoteProvider extends InvoiceSuitePeppol30CreditNoteProvider
{
    /**
     * {@inheritDoc}
     */
    public function getUniqueId(): string
    {
        return 'peppol30ciusnlcreditnote';
    }

    /**
     * {@inheritDoc}
     */
    public function getDescription(): string
    {
        return 'SI-UBL 2.0 (NLCIUS 1.0.3) - Credit Note';
    }

    /**
     * {@inheritDoc}
     */
    public function getParameters(): array
    {
        return [
            'CustomizationId' => 'urn:cen.eu:en16931:2017#compliant#urn:fdc:nen.nl:nlcius:v1.0',
            'ProfileId' => 'urn:fdc:peppol.eu:2017:poacc:billing:01:1.0',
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
        return [InvoiceSuitePeppol30CiusNlCreditNoteSerializerHandler::class];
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
        return InvoiceSuitePeppol30CiusNlCreditNoteProviderReader::class;
    }

    /**
     * {@inheritDoc}
     */
    public function getBuilderClassName(): string
    {
        return InvoiceSuitePeppol30CiusNlCreditNoteProviderBuilder::class;
    }
}
