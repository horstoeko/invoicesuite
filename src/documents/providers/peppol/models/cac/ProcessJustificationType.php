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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Description;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PreviousCancellationReasonCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ProcessReason;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ProcessReasonCode;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL process justification aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class ProcessJustificationType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|PreviousCancellationReasonCode
     */
    #[JMS\Accessor(getter: 'getPreviousCancellationReasonCode', setter: 'setPreviousCancellationReasonCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PreviousCancellationReasonCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PreviousCancellationReasonCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $previousCancellationReasonCode;

    /**
     * @var null|ProcessReasonCode
     */
    #[JMS\Accessor(getter: 'getProcessReasonCode', setter: 'setProcessReasonCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ProcessReasonCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ProcessReasonCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $processReasonCode;

    /**
     * @var null|array<ProcessReason>
     */
    #[JMS\Accessor(getter: 'getProcessReason', setter: 'setProcessReason')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ProcessReason')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ProcessReason>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'ProcessReason', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $processReason;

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
     * @return null|PreviousCancellationReasonCode
     */
    public function getPreviousCancellationReasonCode(): ?PreviousCancellationReasonCode
    {
        return $this->previousCancellationReasonCode;
    }

    /**
     * @return PreviousCancellationReasonCode
     */
    public function getPreviousCancellationReasonCodeWithCreate(): PreviousCancellationReasonCode
    {
        $this->previousCancellationReasonCode ??= new PreviousCancellationReasonCode();

        return $this->previousCancellationReasonCode;
    }

    /**
     * @param  null|PreviousCancellationReasonCode $previousCancellationReasonCode
     * @return static
     */
    public function setPreviousCancellationReasonCode(
        ?PreviousCancellationReasonCode $previousCancellationReasonCode = null,
    ): static {
        $this->previousCancellationReasonCode = $previousCancellationReasonCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPreviousCancellationReasonCode(): static
    {
        $this->previousCancellationReasonCode = null;

        return $this;
    }

    /**
     * @return null|ProcessReasonCode
     */
    public function getProcessReasonCode(): ?ProcessReasonCode
    {
        return $this->processReasonCode;
    }

    /**
     * @return ProcessReasonCode
     */
    public function getProcessReasonCodeWithCreate(): ProcessReasonCode
    {
        $this->processReasonCode ??= new ProcessReasonCode();

        return $this->processReasonCode;
    }

    /**
     * @param  null|ProcessReasonCode $processReasonCode
     * @return static
     */
    public function setProcessReasonCode(
        ?ProcessReasonCode $processReasonCode = null
    ): static {
        $this->processReasonCode = $processReasonCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetProcessReasonCode(): static
    {
        $this->processReasonCode = null;

        return $this;
    }

    /**
     * @return null|array<ProcessReason>
     */
    public function getProcessReason(): ?array
    {
        return $this->processReason;
    }

    /**
     * @param  null|array<ProcessReason> $processReason
     * @return static
     */
    public function setProcessReason(
        ?array $processReason = null
    ): static {
        $this->processReason = $processReason;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetProcessReason(): static
    {
        $this->processReason = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearProcessReason(): static
    {
        $this->processReason = [];

        return $this;
    }

    /**
     * @return null|ProcessReason
     */
    public function firstProcessReason(): ?ProcessReason
    {
        $processReason = $this->processReason ?? [];
        $processReason = InvoiceSuiteArrayUtils::first($processReason);

        if (false === $processReason) {
            return null;
        }

        return $processReason;
    }

    /**
     * @return null|ProcessReason
     */
    public function lastProcessReason(): ?ProcessReason
    {
        $processReason = $this->processReason ?? [];
        $processReason = InvoiceSuiteArrayUtils::last($processReason);

        if (false === $processReason) {
            return null;
        }

        return $processReason;
    }

    /**
     * @param  ProcessReason $processReason
     * @return static
     */
    public function addToProcessReason(
        ProcessReason $processReason
    ): static {
        $this->processReason[] = $processReason;

        return $this;
    }

    /**
     * @return ProcessReason
     */
    public function addToProcessReasonWithCreate(): ProcessReason
    {
        $this->addToProcessReason($processReason = new ProcessReason());

        return $processReason;
    }

    /**
     * @param  ProcessReason $processReason
     * @return static
     */
    public function addOnceToProcessReason(
        ProcessReason $processReason
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->processReason)) {
            $this->processReason = [];
        }

        $this->processReason[0] = $processReason;

        return $this;
    }

    /**
     * @return ProcessReason
     */
    public function addOnceToProcessReasonWithCreate(): ProcessReason
    {
        if (!InvoiceSuiteArrayUtils::is($this->processReason)) {
            $this->processReason = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->processReason)) {
            $this->addOnceToProcessReason(new ProcessReason());
        }

        return $this->processReason[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ProcessReason): mixed $callback
     * @return static
     */
    public function forEachProcessReason(
        callable $callback
    ): static {
        foreach ($this->processReason ?? [] as $processReason) {
            $callback($processReason);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ProcessReason): mixed  $callback
     * @return array<array-key, ProcessReason>
     */
    public function filterProcessReasons(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->processReason ?? [], $callback);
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
}
