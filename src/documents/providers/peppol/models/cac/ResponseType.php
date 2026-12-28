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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Description;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ReferenceID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ResponseCode;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL response aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class ResponseType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|ReferenceID
     */
    #[JMS\Accessor(getter: 'getReferenceID', setter: 'setReferenceID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ReferenceID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ReferenceID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $referenceID;

    /**
     * @var null|ResponseCode
     */
    #[JMS\Accessor(getter: 'getResponseCode', setter: 'setResponseCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ResponseCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ResponseCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $responseCode;

    /**
     * @var null|array<Description>
     */
    #[JMS\Accessor(getter: 'getDescription', setter: 'setDescription')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Description')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Description>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'Description', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $description;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getEffectiveDate', setter: 'setEffectiveDate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('EffectiveDate')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $effectiveDate;

    /**
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getEffectiveTime', setter: 'setEffectiveTime')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('EffectiveTime')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Time')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $effectiveTime;

    /**
     * @var null|array<Status>
     */
    #[JMS\Accessor(getter: 'getStatus', setter: 'setStatus')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Status')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\Status>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'Status', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $status;

    /**
     * @return null|ReferenceID
     */
    public function getReferenceID(): ?ReferenceID
    {
        return $this->referenceID;
    }

    /**
     * @return ReferenceID
     */
    public function getReferenceIDWithCreate(): ReferenceID
    {
        $this->referenceID ??= new ReferenceID();

        return $this->referenceID;
    }

    /**
     * @param  null|ReferenceID $referenceID
     * @return static
     */
    public function setReferenceID(
        ?ReferenceID $referenceID = null
    ): static {
        $this->referenceID = $referenceID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetReferenceID(): static
    {
        $this->referenceID = null;

        return $this;
    }

    /**
     * @return null|ResponseCode
     */
    public function getResponseCode(): ?ResponseCode
    {
        return $this->responseCode;
    }

    /**
     * @return ResponseCode
     */
    public function getResponseCodeWithCreate(): ResponseCode
    {
        $this->responseCode ??= new ResponseCode();

        return $this->responseCode;
    }

    /**
     * @param  null|ResponseCode $responseCode
     * @return static
     */
    public function setResponseCode(
        ?ResponseCode $responseCode = null
    ): static {
        $this->responseCode = $responseCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetResponseCode(): static
    {
        $this->responseCode = null;

        return $this;
    }

    /**
     * @return null|array<Description>
     */
    public function getDescription(): ?array
    {
        return $this->description;
    }

    /**
     * @param  null|array<Description> $description
     * @return static
     */
    public function setDescription(
        ?array $description = null
    ): static {
        $this->description = $description;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDescription(): static
    {
        $this->description = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearDescription(): static
    {
        $this->description = [];

        return $this;
    }

    /**
     * @return null|Description
     */
    public function firstDescription(): ?Description
    {
        $description = $this->description ?? [];
        $description = InvoiceSuiteArrayUtils::first($description);

        if (false === $description) {
            return null;
        }

        return $description;
    }

    /**
     * @return null|Description
     */
    public function lastDescription(): ?Description
    {
        $description = $this->description ?? [];
        $description = InvoiceSuiteArrayUtils::last($description);

        if (false === $description) {
            return null;
        }

        return $description;
    }

    /**
     * @param  Description $description
     * @return static
     */
    public function addToDescription(
        Description $description
    ): static {
        $this->description[] = $description;

        return $this;
    }

    /**
     * @return Description
     */
    public function addToDescriptionWithCreate(): Description
    {
        $this->addToDescription($description = new Description());

        return $description;
    }

    /**
     * @param  Description $description
     * @return static
     */
    public function addOnceToDescription(
        Description $description
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->description)) {
            $this->description = [];
        }

        $this->description[0] = $description;

        return $this;
    }

    /**
     * @return Description
     */
    public function addOnceToDescriptionWithCreate(): Description
    {
        if (!InvoiceSuiteArrayUtils::is($this->description)) {
            $this->description = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->description)) {
            $this->addOnceToDescription(new Description());
        }

        return $this->description[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Description): mixed $callback
     * @return static
     */
    public function forEachDescription(
        callable $callback
    ): static {
        foreach ($this->description ?? [] as $description) {
            $callback($description);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Description): mixed  $callback
     * @return array<array-key, Description>
     */
    public function filterDescriptions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->description ?? [], $callback);
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getEffectiveDate(): ?DateTimeInterface
    {
        return $this->effectiveDate;
    }

    /**
     * @param  null|DateTimeInterface $effectiveDate
     * @return static
     */
    public function setEffectiveDate(
        ?DateTimeInterface $effectiveDate = null
    ): static {
        $this->effectiveDate = $effectiveDate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetEffectiveDate(): static
    {
        $this->effectiveDate = null;

        return $this;
    }

    /**
     * @return null|DateTimeInterface
     */
    public function getEffectiveTime(): ?DateTimeInterface
    {
        return $this->effectiveTime;
    }

    /**
     * @param  null|DateTimeInterface $effectiveTime
     * @return static
     */
    public function setEffectiveTime(
        ?DateTimeInterface $effectiveTime = null
    ): static {
        $this->effectiveTime = $effectiveTime;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetEffectiveTime(): static
    {
        $this->effectiveTime = null;

        return $this;
    }

    /**
     * @return null|array<Status>
     */
    public function getStatus(): ?array
    {
        return $this->status;
    }

    /**
     * @param  null|array<Status> $status
     * @return static
     */
    public function setStatus(
        ?array $status = null
    ): static {
        $this->status = $status;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetStatus(): static
    {
        $this->status = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearStatus(): static
    {
        $this->status = [];

        return $this;
    }

    /**
     * @return null|Status
     */
    public function firstStatus(): ?Status
    {
        $status = $this->status ?? [];
        $status = InvoiceSuiteArrayUtils::first($status);

        if (false === $status) {
            return null;
        }

        return $status;
    }

    /**
     * @return null|Status
     */
    public function lastStatus(): ?Status
    {
        $status = $this->status ?? [];
        $status = InvoiceSuiteArrayUtils::last($status);

        if (false === $status) {
            return null;
        }

        return $status;
    }

    /**
     * @param  Status $status
     * @return static
     */
    public function addToStatus(
        Status $status
    ): static {
        $this->status[] = $status;

        return $this;
    }

    /**
     * @return Status
     */
    public function addToStatusWithCreate(): Status
    {
        $this->addToStatus($status = new Status());

        return $status;
    }

    /**
     * @param  Status $status
     * @return static
     */
    public function addOnceToStatus(
        Status $status
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->status)) {
            $this->status = [];
        }

        $this->status[0] = $status;

        return $this;
    }

    /**
     * @return Status
     */
    public function addOnceToStatusWithCreate(): Status
    {
        if (!InvoiceSuiteArrayUtils::is($this->status)) {
            $this->status = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->status)) {
            $this->addOnceToStatus(new Status());
        }

        return $this->status[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Status): mixed $callback
     * @return static
     */
    public function forEachStatus(
        callable $callback
    ): static {
        foreach ($this->status ?? [] as $status) {
            $callback($status);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Status): mixed  $callback
     * @return array<array-key, Status>
     */
    public function filterStatuses(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->status ?? [], $callback);
    }
}
