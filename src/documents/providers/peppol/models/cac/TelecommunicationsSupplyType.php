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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PrivacyCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TelecommunicationsSupplyType as TelecommunicationsSupplyType1;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TelecommunicationsSupplyTypeCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TotalAmount;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL telecommunications supply aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class TelecommunicationsSupplyType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|TelecommunicationsSupplyType1
     */
    #[JMS\Accessor(getter: 'getTelecommunicationsSupplyType', setter: 'setTelecommunicationsSupplyType')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TelecommunicationsSupplyType')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TelecommunicationsSupplyType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $telecommunicationsSupplyType;

    /**
     * @var null|TelecommunicationsSupplyTypeCode
     */
    #[JMS\Accessor(getter: 'getTelecommunicationsSupplyTypeCode', setter: 'setTelecommunicationsSupplyTypeCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TelecommunicationsSupplyTypeCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TelecommunicationsSupplyTypeCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $telecommunicationsSupplyTypeCode;

    /**
     * @var null|PrivacyCode
     */
    #[JMS\Accessor(getter: 'getPrivacyCode', setter: 'setPrivacyCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PrivacyCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PrivacyCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $privacyCode;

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
     * @var null|TotalAmount
     */
    #[JMS\Accessor(getter: 'getTotalAmount', setter: 'setTotalAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TotalAmount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TotalAmount')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $totalAmount;

    /**
     * @var null|array<TelecommunicationsSupplyLine>
     */
    #[JMS\Accessor(getter: 'getTelecommunicationsSupplyLine', setter: 'setTelecommunicationsSupplyLine')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TelecommunicationsSupplyLine')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\TelecommunicationsSupplyLine>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'TelecommunicationsSupplyLine', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $telecommunicationsSupplyLine;

    /**
     * @return null|TelecommunicationsSupplyType1
     */
    public function getTelecommunicationsSupplyType(): ?TelecommunicationsSupplyType1
    {
        return $this->telecommunicationsSupplyType;
    }

    /**
     * @return TelecommunicationsSupplyType1
     */
    public function getTelecommunicationsSupplyTypeWithCreate(): TelecommunicationsSupplyType1
    {
        $this->telecommunicationsSupplyType ??= new TelecommunicationsSupplyType1();

        return $this->telecommunicationsSupplyType;
    }

    /**
     * @param  null|TelecommunicationsSupplyType1 $telecommunicationsSupplyType
     * @return static
     */
    public function setTelecommunicationsSupplyType(
        ?TelecommunicationsSupplyType1 $telecommunicationsSupplyType = null,
    ): static {
        $this->telecommunicationsSupplyType = $telecommunicationsSupplyType;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTelecommunicationsSupplyType(): static
    {
        $this->telecommunicationsSupplyType = null;

        return $this;
    }

    /**
     * @return null|TelecommunicationsSupplyTypeCode
     */
    public function getTelecommunicationsSupplyTypeCode(): ?TelecommunicationsSupplyTypeCode
    {
        return $this->telecommunicationsSupplyTypeCode;
    }

    /**
     * @return TelecommunicationsSupplyTypeCode
     */
    public function getTelecommunicationsSupplyTypeCodeWithCreate(): TelecommunicationsSupplyTypeCode
    {
        $this->telecommunicationsSupplyTypeCode ??= new TelecommunicationsSupplyTypeCode();

        return $this->telecommunicationsSupplyTypeCode;
    }

    /**
     * @param  null|TelecommunicationsSupplyTypeCode $telecommunicationsSupplyTypeCode
     * @return static
     */
    public function setTelecommunicationsSupplyTypeCode(
        ?TelecommunicationsSupplyTypeCode $telecommunicationsSupplyTypeCode = null,
    ): static {
        $this->telecommunicationsSupplyTypeCode = $telecommunicationsSupplyTypeCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTelecommunicationsSupplyTypeCode(): static
    {
        $this->telecommunicationsSupplyTypeCode = null;

        return $this;
    }

    /**
     * @return null|PrivacyCode
     */
    public function getPrivacyCode(): ?PrivacyCode
    {
        return $this->privacyCode;
    }

    /**
     * @return PrivacyCode
     */
    public function getPrivacyCodeWithCreate(): PrivacyCode
    {
        $this->privacyCode ??= new PrivacyCode();

        return $this->privacyCode;
    }

    /**
     * @param  null|PrivacyCode $privacyCode
     * @return static
     */
    public function setPrivacyCode(
        ?PrivacyCode $privacyCode = null
    ): static {
        $this->privacyCode = $privacyCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPrivacyCode(): static
    {
        $this->privacyCode = null;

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
     * @return null|TotalAmount
     */
    public function getTotalAmount(): ?TotalAmount
    {
        return $this->totalAmount;
    }

    /**
     * @return TotalAmount
     */
    public function getTotalAmountWithCreate(): TotalAmount
    {
        $this->totalAmount ??= new TotalAmount();

        return $this->totalAmount;
    }

    /**
     * @param  null|TotalAmount $totalAmount
     * @return static
     */
    public function setTotalAmount(
        ?TotalAmount $totalAmount = null
    ): static {
        $this->totalAmount = $totalAmount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTotalAmount(): static
    {
        $this->totalAmount = null;

        return $this;
    }

    /**
     * @return null|array<TelecommunicationsSupplyLine>
     */
    public function getTelecommunicationsSupplyLine(): ?array
    {
        return $this->telecommunicationsSupplyLine;
    }

    /**
     * @param  null|array<TelecommunicationsSupplyLine> $telecommunicationsSupplyLine
     * @return static
     */
    public function setTelecommunicationsSupplyLine(
        ?array $telecommunicationsSupplyLine = null
    ): static {
        $this->telecommunicationsSupplyLine = $telecommunicationsSupplyLine;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTelecommunicationsSupplyLine(): static
    {
        $this->telecommunicationsSupplyLine = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearTelecommunicationsSupplyLine(): static
    {
        $this->telecommunicationsSupplyLine = [];

        return $this;
    }

    /**
     * @return null|TelecommunicationsSupplyLine
     */
    public function firstTelecommunicationsSupplyLine(): ?TelecommunicationsSupplyLine
    {
        $telecommunicationsSupplyLine = $this->telecommunicationsSupplyLine ?? [];
        $telecommunicationsSupplyLine = InvoiceSuiteArrayUtils::first($telecommunicationsSupplyLine);

        if (false === $telecommunicationsSupplyLine) {
            return null;
        }

        return $telecommunicationsSupplyLine;
    }

    /**
     * @return null|TelecommunicationsSupplyLine
     */
    public function lastTelecommunicationsSupplyLine(): ?TelecommunicationsSupplyLine
    {
        $telecommunicationsSupplyLine = $this->telecommunicationsSupplyLine ?? [];
        $telecommunicationsSupplyLine = InvoiceSuiteArrayUtils::last($telecommunicationsSupplyLine);

        if (false === $telecommunicationsSupplyLine) {
            return null;
        }

        return $telecommunicationsSupplyLine;
    }

    /**
     * @param  TelecommunicationsSupplyLine $telecommunicationsSupplyLine
     * @return static
     */
    public function addToTelecommunicationsSupplyLine(
        TelecommunicationsSupplyLine $telecommunicationsSupplyLine,
    ): static {
        $this->telecommunicationsSupplyLine[] = $telecommunicationsSupplyLine;

        return $this;
    }

    /**
     * @return TelecommunicationsSupplyLine
     */
    public function addToTelecommunicationsSupplyLineWithCreate(): TelecommunicationsSupplyLine
    {
        $this->addToTelecommunicationsSupplyLine($telecommunicationsSupplyLine = new TelecommunicationsSupplyLine());

        return $telecommunicationsSupplyLine;
    }

    /**
     * @param  TelecommunicationsSupplyLine $telecommunicationsSupplyLine
     * @return static
     */
    public function addOnceToTelecommunicationsSupplyLine(
        TelecommunicationsSupplyLine $telecommunicationsSupplyLine,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->telecommunicationsSupplyLine)) {
            $this->telecommunicationsSupplyLine = [];
        }

        $this->telecommunicationsSupplyLine[0] = $telecommunicationsSupplyLine;

        return $this;
    }

    /**
     * @return TelecommunicationsSupplyLine
     */
    public function addOnceToTelecommunicationsSupplyLineWithCreate(): TelecommunicationsSupplyLine
    {
        if (!InvoiceSuiteArrayUtils::is($this->telecommunicationsSupplyLine)) {
            $this->telecommunicationsSupplyLine = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->telecommunicationsSupplyLine)) {
            $this->addOnceToTelecommunicationsSupplyLine(new TelecommunicationsSupplyLine());
        }

        return $this->telecommunicationsSupplyLine[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TelecommunicationsSupplyLine): mixed $callback
     * @return static
     */
    public function forEachTelecommunicationsSupplyLine(
        callable $callback
    ): static {
        foreach ($this->telecommunicationsSupplyLine ?? [] as $telecommunicationsSupplyLine) {
            $callback($telecommunicationsSupplyLine);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TelecommunicationsSupplyLine): mixed  $callback
     * @return array<array-key, TelecommunicationsSupplyLine>
     */
    public function filterTelecommunicationsSupplyLines(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->telecommunicationsSupplyLine ?? [], $callback);
    }
}
