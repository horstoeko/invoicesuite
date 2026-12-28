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
 * Data type for the UBL document response aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class DocumentResponseType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|Response
     */
    #[JMS\Accessor(getter: 'getResponse', setter: 'setResponse')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Response')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\Response')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $response;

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
     * @var null|IssuerParty
     */
    #[JMS\Accessor(getter: 'getIssuerParty', setter: 'setIssuerParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('IssuerParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\IssuerParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $issuerParty;

    /**
     * @var null|RecipientParty
     */
    #[JMS\Accessor(getter: 'getRecipientParty', setter: 'setRecipientParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('RecipientParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\RecipientParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $recipientParty;

    /**
     * @var null|array<LineResponse>
     */
    #[JMS\Accessor(getter: 'getLineResponse', setter: 'setLineResponse')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('LineResponse')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\LineResponse>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'LineResponse', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $lineResponse;

    /**
     * @return null|Response
     */
    public function getResponse(): ?Response
    {
        return $this->response;
    }

    /**
     * @return Response
     */
    public function getResponseWithCreate(): Response
    {
        $this->response ??= new Response();

        return $this->response;
    }

    /**
     * @param  null|Response $response
     * @return static
     */
    public function setResponse(
        ?Response $response = null
    ): static {
        $this->response = $response;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetResponse(): static
    {
        $this->response = null;

        return $this;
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

    /**
     * @return null|IssuerParty
     */
    public function getIssuerParty(): ?IssuerParty
    {
        return $this->issuerParty;
    }

    /**
     * @return IssuerParty
     */
    public function getIssuerPartyWithCreate(): IssuerParty
    {
        $this->issuerParty ??= new IssuerParty();

        return $this->issuerParty;
    }

    /**
     * @param  null|IssuerParty $issuerParty
     * @return static
     */
    public function setIssuerParty(
        ?IssuerParty $issuerParty = null
    ): static {
        $this->issuerParty = $issuerParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetIssuerParty(): static
    {
        $this->issuerParty = null;

        return $this;
    }

    /**
     * @return null|RecipientParty
     */
    public function getRecipientParty(): ?RecipientParty
    {
        return $this->recipientParty;
    }

    /**
     * @return RecipientParty
     */
    public function getRecipientPartyWithCreate(): RecipientParty
    {
        $this->recipientParty ??= new RecipientParty();

        return $this->recipientParty;
    }

    /**
     * @param  null|RecipientParty $recipientParty
     * @return static
     */
    public function setRecipientParty(
        ?RecipientParty $recipientParty = null
    ): static {
        $this->recipientParty = $recipientParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRecipientParty(): static
    {
        $this->recipientParty = null;

        return $this;
    }

    /**
     * @return null|array<LineResponse>
     */
    public function getLineResponse(): ?array
    {
        return $this->lineResponse;
    }

    /**
     * @param  null|array<LineResponse> $lineResponse
     * @return static
     */
    public function setLineResponse(
        ?array $lineResponse = null
    ): static {
        $this->lineResponse = $lineResponse;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLineResponse(): static
    {
        $this->lineResponse = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearLineResponse(): static
    {
        $this->lineResponse = [];

        return $this;
    }

    /**
     * @return null|LineResponse
     */
    public function firstLineResponse(): ?LineResponse
    {
        $lineResponse = $this->lineResponse ?? [];
        $lineResponse = InvoiceSuiteArrayUtils::first($lineResponse);

        if (false === $lineResponse) {
            return null;
        }

        return $lineResponse;
    }

    /**
     * @return null|LineResponse
     */
    public function lastLineResponse(): ?LineResponse
    {
        $lineResponse = $this->lineResponse ?? [];
        $lineResponse = InvoiceSuiteArrayUtils::last($lineResponse);

        if (false === $lineResponse) {
            return null;
        }

        return $lineResponse;
    }

    /**
     * @param  LineResponse $lineResponse
     * @return static
     */
    public function addToLineResponse(
        LineResponse $lineResponse
    ): static {
        $this->lineResponse[] = $lineResponse;

        return $this;
    }

    /**
     * @return LineResponse
     */
    public function addToLineResponseWithCreate(): LineResponse
    {
        $this->addToLineResponse($lineResponse = new LineResponse());

        return $lineResponse;
    }

    /**
     * @param  LineResponse $lineResponse
     * @return static
     */
    public function addOnceToLineResponse(
        LineResponse $lineResponse
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->lineResponse)) {
            $this->lineResponse = [];
        }

        $this->lineResponse[0] = $lineResponse;

        return $this;
    }

    /**
     * @return LineResponse
     */
    public function addOnceToLineResponseWithCreate(): LineResponse
    {
        if (!InvoiceSuiteArrayUtils::is($this->lineResponse)) {
            $this->lineResponse = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->lineResponse)) {
            $this->addOnceToLineResponse(new LineResponse());
        }

        return $this->lineResponse[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(LineResponse): mixed $callback
     * @return static
     */
    public function forEachLineResponse(
        callable $callback
    ): static {
        foreach ($this->lineResponse ?? [] as $lineResponse) {
            $callback($lineResponse);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(LineResponse): mixed  $callback
     * @return array<array-key, LineResponse>
     */
    public function filterLineResponses(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->lineResponse ?? [], $callback);
    }
}
