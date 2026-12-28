<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\peppol\models\cac;

use DateTimeInterface;
use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PromotionalEventTypeCode;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL promotional event aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class PromotionalEventType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|PromotionalEventTypeCode
     */
    #[JMS\Accessor(getter: 'getPromotionalEventTypeCode', setter: 'setPromotionalEventTypeCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PromotionalEventTypeCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PromotionalEventTypeCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $promotionalEventTypeCode;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getSubmissionDate', setter: 'setSubmissionDate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SubmissionDate')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $submissionDate;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getFirstShipmentAvailibilityDate', setter: 'setFirstShipmentAvailibilityDate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('FirstShipmentAvailibilityDate')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $firstShipmentAvailibilityDate;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getLatestProposalAcceptanceDate', setter: 'setLatestProposalAcceptanceDate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('LatestProposalAcceptanceDate')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $latestProposalAcceptanceDate;

    /**
     * @var null|array<PromotionalSpecification>
     */
    #[JMS\Accessor(getter: 'getPromotionalSpecification', setter: 'setPromotionalSpecification')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PromotionalSpecification')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\PromotionalSpecification>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'PromotionalSpecification', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $promotionalSpecification;

    /**
     * @return null|PromotionalEventTypeCode
     */
    public function getPromotionalEventTypeCode(): ?PromotionalEventTypeCode
    {
        return $this->promotionalEventTypeCode;
    }

    /**
     * @return PromotionalEventTypeCode
     */
    public function getPromotionalEventTypeCodeWithCreate(): PromotionalEventTypeCode
    {
        $this->promotionalEventTypeCode ??= new PromotionalEventTypeCode();

        return $this->promotionalEventTypeCode;
    }

    /**
     * @param  null|PromotionalEventTypeCode $promotionalEventTypeCode
     * @return static
     */
    public function setPromotionalEventTypeCode(
        ?PromotionalEventTypeCode $promotionalEventTypeCode = null
    ): static {
        $this->promotionalEventTypeCode = $promotionalEventTypeCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPromotionalEventTypeCode(): static
    {
        $this->promotionalEventTypeCode = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getSubmissionDate(): ?DateTimeInterface
    {
        return $this->submissionDate;
    }

    /**
     * @param  null|DateTimeInterface $submissionDate
     * @return static
     */
    public function setSubmissionDate(
        ?DateTimeInterface $submissionDate = null
    ): static {
        $this->submissionDate = $submissionDate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSubmissionDate(): static
    {
        $this->submissionDate = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getFirstShipmentAvailibilityDate(): ?DateTimeInterface
    {
        return $this->firstShipmentAvailibilityDate;
    }

    /**
     * @param  null|DateTimeInterface $firstShipmentAvailibilityDate
     * @return static
     */
    public function setFirstShipmentAvailibilityDate(
        ?DateTimeInterface $firstShipmentAvailibilityDate = null
    ): static {
        $this->firstShipmentAvailibilityDate = $firstShipmentAvailibilityDate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetFirstShipmentAvailibilityDate(): static
    {
        $this->firstShipmentAvailibilityDate = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getLatestProposalAcceptanceDate(): ?DateTimeInterface
    {
        return $this->latestProposalAcceptanceDate;
    }

    /**
     * @param  null|DateTimeInterface $latestProposalAcceptanceDate
     * @return static
     */
    public function setLatestProposalAcceptanceDate(
        ?DateTimeInterface $latestProposalAcceptanceDate = null
    ): static {
        $this->latestProposalAcceptanceDate = $latestProposalAcceptanceDate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLatestProposalAcceptanceDate(): static
    {
        $this->latestProposalAcceptanceDate = null;

        return $this;
    }

    /**
     * @return null|array<PromotionalSpecification>
     */
    public function getPromotionalSpecification(): ?array
    {
        return $this->promotionalSpecification;
    }

    /**
     * @param  null|array<PromotionalSpecification> $promotionalSpecification
     * @return static
     */
    public function setPromotionalSpecification(
        ?array $promotionalSpecification = null
    ): static {
        $this->promotionalSpecification = $promotionalSpecification;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPromotionalSpecification(): static
    {
        $this->promotionalSpecification = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearPromotionalSpecification(): static
    {
        $this->promotionalSpecification = [];

        return $this;
    }

    /**
     * @return null|PromotionalSpecification
     */
    public function firstPromotionalSpecification(): ?PromotionalSpecification
    {
        $promotionalSpecification = $this->promotionalSpecification ?? [];
        $promotionalSpecification = InvoiceSuiteArrayUtils::first($promotionalSpecification);

        if (false === $promotionalSpecification) {
            return null;
        }

        return $promotionalSpecification;
    }

    /**
     * @return null|PromotionalSpecification
     */
    public function lastPromotionalSpecification(): ?PromotionalSpecification
    {
        $promotionalSpecification = $this->promotionalSpecification ?? [];
        $promotionalSpecification = InvoiceSuiteArrayUtils::last($promotionalSpecification);

        if (false === $promotionalSpecification) {
            return null;
        }

        return $promotionalSpecification;
    }

    /**
     * @param  PromotionalSpecification $promotionalSpecification
     * @return static
     */
    public function addToPromotionalSpecification(
        PromotionalSpecification $promotionalSpecification
    ): static {
        $this->promotionalSpecification[] = $promotionalSpecification;

        return $this;
    }

    /**
     * @return PromotionalSpecification
     */
    public function addToPromotionalSpecificationWithCreate(): PromotionalSpecification
    {
        $this->addToPromotionalSpecification($promotionalSpecification = new PromotionalSpecification());

        return $promotionalSpecification;
    }

    /**
     * @param  PromotionalSpecification $promotionalSpecification
     * @return static
     */
    public function addOnceToPromotionalSpecification(
        PromotionalSpecification $promotionalSpecification
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->promotionalSpecification)) {
            $this->promotionalSpecification = [];
        }

        $this->promotionalSpecification[0] = $promotionalSpecification;

        return $this;
    }

    /**
     * @return PromotionalSpecification
     */
    public function addOnceToPromotionalSpecificationWithCreate(): PromotionalSpecification
    {
        if (!InvoiceSuiteArrayUtils::is($this->promotionalSpecification)) {
            $this->promotionalSpecification = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->promotionalSpecification)) {
            $this->addOnceToPromotionalSpecification(new PromotionalSpecification());
        }

        return $this->promotionalSpecification[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(PromotionalSpecification): mixed $callback
     * @return static
     */
    public function forEachPromotionalSpecification(
        callable $callback
    ): static {
        foreach ($this->promotionalSpecification ?? [] as $promotionalSpecification) {
            $callback($promotionalSpecification);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(PromotionalSpecification): mixed  $callback
     * @return array<array-key, PromotionalSpecification>
     */
    public function filterPromotionalSpecifications(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->promotionalSpecification ?? [], $callback);
    }
}
