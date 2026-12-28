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
 * Data type for the UBL line response aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class LineResponseType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|LineReference
     */
    #[JMS\Accessor(getter: 'getLineReference', setter: 'setLineReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('LineReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\LineReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $lineReference;

    /**
     * @var null|array<Response>
     */
    #[JMS\Accessor(getter: 'getResponse', setter: 'setResponse')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Response')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\Response>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'Response', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $response;

    /**
     * @return null|LineReference
     */
    public function getLineReference(): ?LineReference
    {
        return $this->lineReference;
    }

    /**
     * @return LineReference
     */
    public function getLineReferenceWithCreate(): LineReference
    {
        $this->lineReference ??= new LineReference();

        return $this->lineReference;
    }

    /**
     * @param  null|LineReference $lineReference
     * @return static
     */
    public function setLineReference(
        ?LineReference $lineReference = null
    ): static {
        $this->lineReference = $lineReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLineReference(): static
    {
        $this->lineReference = null;

        return $this;
    }

    /**
     * @return null|array<Response>
     */
    public function getResponse(): ?array
    {
        return $this->response;
    }

    /**
     * @param  null|array<Response> $response
     * @return static
     */
    public function setResponse(
        ?array $response = null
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
     * @return static
     */
    public function clearResponse(): static
    {
        $this->response = [];

        return $this;
    }

    /**
     * @return null|Response
     */
    public function firstResponse(): ?Response
    {
        $response = $this->response ?? [];
        $response = InvoiceSuiteArrayUtils::first($response);

        if (false === $response) {
            return null;
        }

        return $response;
    }

    /**
     * @return null|Response
     */
    public function lastResponse(): ?Response
    {
        $response = $this->response ?? [];
        $response = InvoiceSuiteArrayUtils::last($response);

        if (false === $response) {
            return null;
        }

        return $response;
    }

    /**
     * @param  Response $response
     * @return static
     */
    public function addToResponse(
        Response $response
    ): static {
        $this->response[] = $response;

        return $this;
    }

    /**
     * @return Response
     */
    public function addToResponseWithCreate(): Response
    {
        $this->addToResponse($response = new Response());

        return $response;
    }

    /**
     * @param  Response $response
     * @return static
     */
    public function addOnceToResponse(
        Response $response
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->response)) {
            $this->response = [];
        }

        $this->response[0] = $response;

        return $this;
    }

    /**
     * @return Response
     */
    public function addOnceToResponseWithCreate(): Response
    {
        if (!InvoiceSuiteArrayUtils::is($this->response)) {
            $this->response = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->response)) {
            $this->addOnceToResponse(new Response());
        }

        return $this->response[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Response): mixed $callback
     * @return static
     */
    public function forEachResponse(
        callable $callback
    ): static {
        foreach ($this->response ?? [] as $response) {
            $callback($response);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Response): mixed  $callback
     * @return array<array-key, Response>
     */
    public function filterResponses(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->response ?? [], $callback);
    }
}
