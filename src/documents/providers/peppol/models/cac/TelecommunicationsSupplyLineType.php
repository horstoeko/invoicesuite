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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\LineExtensionAmount;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PhoneNumber;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL telecommunications supply line aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class TelecommunicationsSupplyLineType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|ID
     */
    #[JMS\Accessor(getter: 'getID', setter: 'setID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $iD;

    /**
     * @var null|PhoneNumber
     */
    #[JMS\Accessor(getter: 'getPhoneNumber', setter: 'setPhoneNumber')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PhoneNumber')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PhoneNumber')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $phoneNumber;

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
     * @var null|LineExtensionAmount
     */
    #[JMS\Accessor(getter: 'getLineExtensionAmount', setter: 'setLineExtensionAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('LineExtensionAmount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\LineExtensionAmount')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $lineExtensionAmount;

    /**
     * @var null|array<ExchangeRate>
     */
    #[JMS\Accessor(getter: 'getExchangeRate', setter: 'setExchangeRate')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ExchangeRate')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\ExchangeRate>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'ExchangeRate', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $exchangeRate;

    /**
     * @var null|array<AllowanceCharge>
     */
    #[JMS\Accessor(getter: 'getAllowanceCharge', setter: 'setAllowanceCharge')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AllowanceCharge')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\AllowanceCharge>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'AllowanceCharge', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $allowanceCharge;

    /**
     * @var null|array<TaxTotal>
     */
    #[JMS\Accessor(getter: 'getTaxTotal', setter: 'setTaxTotal')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TaxTotal')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\TaxTotal>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'TaxTotal', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $taxTotal;

    /**
     * @var null|array<TelecommunicationsService>
     */
    #[JMS\Accessor(getter: 'getTelecommunicationsService', setter: 'setTelecommunicationsService')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TelecommunicationsService')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\TelecommunicationsService>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'TelecommunicationsService', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $telecommunicationsService;

    /**
     * @return null|ID
     */
    public function getID(): ?ID
    {
        return $this->iD;
    }

    /**
     * @return ID
     */
    public function getIDWithCreate(): ID
    {
        $this->iD ??= new ID();

        return $this->iD;
    }

    /**
     * @param  null|ID $iD
     * @return static
     */
    public function setID(
        ?ID $iD = null
    ): static {
        $this->iD = $iD;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetID(): static
    {
        $this->iD = null;

        return $this;
    }

    /**
     * @return null|PhoneNumber
     */
    public function getPhoneNumber(): ?PhoneNumber
    {
        return $this->phoneNumber;
    }

    /**
     * @return PhoneNumber
     */
    public function getPhoneNumberWithCreate(): PhoneNumber
    {
        $this->phoneNumber ??= new PhoneNumber();

        return $this->phoneNumber;
    }

    /**
     * @param  null|PhoneNumber $phoneNumber
     * @return static
     */
    public function setPhoneNumber(
        ?PhoneNumber $phoneNumber = null
    ): static {
        $this->phoneNumber = $phoneNumber;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPhoneNumber(): static
    {
        $this->phoneNumber = null;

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
     * @return null|LineExtensionAmount
     */
    public function getLineExtensionAmount(): ?LineExtensionAmount
    {
        return $this->lineExtensionAmount;
    }

    /**
     * @return LineExtensionAmount
     */
    public function getLineExtensionAmountWithCreate(): LineExtensionAmount
    {
        $this->lineExtensionAmount ??= new LineExtensionAmount();

        return $this->lineExtensionAmount;
    }

    /**
     * @param  null|LineExtensionAmount $lineExtensionAmount
     * @return static
     */
    public function setLineExtensionAmount(
        ?LineExtensionAmount $lineExtensionAmount = null
    ): static {
        $this->lineExtensionAmount = $lineExtensionAmount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLineExtensionAmount(): static
    {
        $this->lineExtensionAmount = null;

        return $this;
    }

    /**
     * @return null|array<ExchangeRate>
     */
    public function getExchangeRate(): ?array
    {
        return $this->exchangeRate;
    }

    /**
     * @param  null|array<ExchangeRate> $exchangeRate
     * @return static
     */
    public function setExchangeRate(
        ?array $exchangeRate = null
    ): static {
        $this->exchangeRate = $exchangeRate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetExchangeRate(): static
    {
        $this->exchangeRate = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearExchangeRate(): static
    {
        $this->exchangeRate = [];

        return $this;
    }

    /**
     * @return null|ExchangeRate
     */
    public function firstExchangeRate(): ?ExchangeRate
    {
        $exchangeRate = $this->exchangeRate ?? [];
        $exchangeRate = InvoiceSuiteArrayUtils::first($exchangeRate);

        if (false === $exchangeRate) {
            return null;
        }

        return $exchangeRate;
    }

    /**
     * @return null|ExchangeRate
     */
    public function lastExchangeRate(): ?ExchangeRate
    {
        $exchangeRate = $this->exchangeRate ?? [];
        $exchangeRate = InvoiceSuiteArrayUtils::last($exchangeRate);

        if (false === $exchangeRate) {
            return null;
        }

        return $exchangeRate;
    }

    /**
     * @param  ExchangeRate $exchangeRate
     * @return static
     */
    public function addToExchangeRate(
        ExchangeRate $exchangeRate
    ): static {
        $this->exchangeRate[] = $exchangeRate;

        return $this;
    }

    /**
     * @return ExchangeRate
     */
    public function addToExchangeRateWithCreate(): ExchangeRate
    {
        $this->addToExchangeRate($exchangeRate = new ExchangeRate());

        return $exchangeRate;
    }

    /**
     * @param  ExchangeRate $exchangeRate
     * @return static
     */
    public function addOnceToExchangeRate(
        ExchangeRate $exchangeRate
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->exchangeRate)) {
            $this->exchangeRate = [];
        }

        $this->exchangeRate[0] = $exchangeRate;

        return $this;
    }

    /**
     * @return ExchangeRate
     */
    public function addOnceToExchangeRateWithCreate(): ExchangeRate
    {
        if (!InvoiceSuiteArrayUtils::is($this->exchangeRate)) {
            $this->exchangeRate = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->exchangeRate)) {
            $this->addOnceToExchangeRate(new ExchangeRate());
        }

        return $this->exchangeRate[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ExchangeRate): mixed $callback
     * @return static
     */
    public function forEachExchangeRate(
        callable $callback
    ): static {
        foreach ($this->exchangeRate ?? [] as $exchangeRate) {
            $callback($exchangeRate);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ExchangeRate): mixed  $callback
     * @return array<array-key, ExchangeRate>
     */
    public function filterExchangeRates(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->exchangeRate ?? [], $callback);
    }

    /**
     * @return null|array<AllowanceCharge>
     */
    public function getAllowanceCharge(): ?array
    {
        return $this->allowanceCharge;
    }

    /**
     * @param  null|array<AllowanceCharge> $allowanceCharge
     * @return static
     */
    public function setAllowanceCharge(
        ?array $allowanceCharge = null
    ): static {
        $this->allowanceCharge = $allowanceCharge;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAllowanceCharge(): static
    {
        $this->allowanceCharge = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearAllowanceCharge(): static
    {
        $this->allowanceCharge = [];

        return $this;
    }

    /**
     * @return null|AllowanceCharge
     */
    public function firstAllowanceCharge(): ?AllowanceCharge
    {
        $allowanceCharge = $this->allowanceCharge ?? [];
        $allowanceCharge = InvoiceSuiteArrayUtils::first($allowanceCharge);

        if (false === $allowanceCharge) {
            return null;
        }

        return $allowanceCharge;
    }

    /**
     * @return null|AllowanceCharge
     */
    public function lastAllowanceCharge(): ?AllowanceCharge
    {
        $allowanceCharge = $this->allowanceCharge ?? [];
        $allowanceCharge = InvoiceSuiteArrayUtils::last($allowanceCharge);

        if (false === $allowanceCharge) {
            return null;
        }

        return $allowanceCharge;
    }

    /**
     * @param  AllowanceCharge $allowanceCharge
     * @return static
     */
    public function addToAllowanceCharge(
        AllowanceCharge $allowanceCharge
    ): static {
        $this->allowanceCharge[] = $allowanceCharge;

        return $this;
    }

    /**
     * @return AllowanceCharge
     */
    public function addToAllowanceChargeWithCreate(): AllowanceCharge
    {
        $this->addToAllowanceCharge($allowanceCharge = new AllowanceCharge());

        return $allowanceCharge;
    }

    /**
     * @param  AllowanceCharge $allowanceCharge
     * @return static
     */
    public function addOnceToAllowanceCharge(
        AllowanceCharge $allowanceCharge
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->allowanceCharge)) {
            $this->allowanceCharge = [];
        }

        $this->allowanceCharge[0] = $allowanceCharge;

        return $this;
    }

    /**
     * @return AllowanceCharge
     */
    public function addOnceToAllowanceChargeWithCreate(): AllowanceCharge
    {
        if (!InvoiceSuiteArrayUtils::is($this->allowanceCharge)) {
            $this->allowanceCharge = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->allowanceCharge)) {
            $this->addOnceToAllowanceCharge(new AllowanceCharge());
        }

        return $this->allowanceCharge[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(AllowanceCharge): mixed $callback
     * @return static
     */
    public function forEachAllowanceCharge(
        callable $callback
    ): static {
        foreach ($this->allowanceCharge ?? [] as $allowanceCharge) {
            $callback($allowanceCharge);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(AllowanceCharge): mixed  $callback
     * @return array<array-key, AllowanceCharge>
     */
    public function filterAllowanceCharges(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->allowanceCharge ?? [], $callback);
    }

    /**
     * @return null|array<TaxTotal>
     */
    public function getTaxTotal(): ?array
    {
        return $this->taxTotal;
    }

    /**
     * @param  null|array<TaxTotal> $taxTotal
     * @return static
     */
    public function setTaxTotal(
        ?array $taxTotal = null
    ): static {
        $this->taxTotal = $taxTotal;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTaxTotal(): static
    {
        $this->taxTotal = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearTaxTotal(): static
    {
        $this->taxTotal = [];

        return $this;
    }

    /**
     * @return null|TaxTotal
     */
    public function firstTaxTotal(): ?TaxTotal
    {
        $taxTotal = $this->taxTotal ?? [];
        $taxTotal = InvoiceSuiteArrayUtils::first($taxTotal);

        if (false === $taxTotal) {
            return null;
        }

        return $taxTotal;
    }

    /**
     * @return null|TaxTotal
     */
    public function lastTaxTotal(): ?TaxTotal
    {
        $taxTotal = $this->taxTotal ?? [];
        $taxTotal = InvoiceSuiteArrayUtils::last($taxTotal);

        if (false === $taxTotal) {
            return null;
        }

        return $taxTotal;
    }

    /**
     * @param  TaxTotal $taxTotal
     * @return static
     */
    public function addToTaxTotal(
        TaxTotal $taxTotal
    ): static {
        $this->taxTotal[] = $taxTotal;

        return $this;
    }

    /**
     * @return TaxTotal
     */
    public function addToTaxTotalWithCreate(): TaxTotal
    {
        $this->addToTaxTotal($taxTotal = new TaxTotal());

        return $taxTotal;
    }

    /**
     * @param  TaxTotal $taxTotal
     * @return static
     */
    public function addOnceToTaxTotal(
        TaxTotal $taxTotal
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->taxTotal)) {
            $this->taxTotal = [];
        }

        $this->taxTotal[0] = $taxTotal;

        return $this;
    }

    /**
     * @return TaxTotal
     */
    public function addOnceToTaxTotalWithCreate(): TaxTotal
    {
        if (!InvoiceSuiteArrayUtils::is($this->taxTotal)) {
            $this->taxTotal = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->taxTotal)) {
            $this->addOnceToTaxTotal(new TaxTotal());
        }

        return $this->taxTotal[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TaxTotal): mixed $callback
     * @return static
     */
    public function forEachTaxTotal(
        callable $callback
    ): static {
        foreach ($this->taxTotal ?? [] as $taxTotal) {
            $callback($taxTotal);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TaxTotal): mixed  $callback
     * @return array<array-key, TaxTotal>
     */
    public function filterTaxTotals(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->taxTotal ?? [], $callback);
    }

    /**
     * @return null|array<TelecommunicationsService>
     */
    public function getTelecommunicationsService(): ?array
    {
        return $this->telecommunicationsService;
    }

    /**
     * @param  null|array<TelecommunicationsService> $telecommunicationsService
     * @return static
     */
    public function setTelecommunicationsService(
        ?array $telecommunicationsService = null
    ): static {
        $this->telecommunicationsService = $telecommunicationsService;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTelecommunicationsService(): static
    {
        $this->telecommunicationsService = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearTelecommunicationsService(): static
    {
        $this->telecommunicationsService = [];

        return $this;
    }

    /**
     * @return null|TelecommunicationsService
     */
    public function firstTelecommunicationsService(): ?TelecommunicationsService
    {
        $telecommunicationsService = $this->telecommunicationsService ?? [];
        $telecommunicationsService = InvoiceSuiteArrayUtils::first($telecommunicationsService);

        if (false === $telecommunicationsService) {
            return null;
        }

        return $telecommunicationsService;
    }

    /**
     * @return null|TelecommunicationsService
     */
    public function lastTelecommunicationsService(): ?TelecommunicationsService
    {
        $telecommunicationsService = $this->telecommunicationsService ?? [];
        $telecommunicationsService = InvoiceSuiteArrayUtils::last($telecommunicationsService);

        if (false === $telecommunicationsService) {
            return null;
        }

        return $telecommunicationsService;
    }

    /**
     * @param  TelecommunicationsService $telecommunicationsService
     * @return static
     */
    public function addToTelecommunicationsService(
        TelecommunicationsService $telecommunicationsService
    ): static {
        $this->telecommunicationsService[] = $telecommunicationsService;

        return $this;
    }

    /**
     * @return TelecommunicationsService
     */
    public function addToTelecommunicationsServiceWithCreate(): TelecommunicationsService
    {
        $this->addToTelecommunicationsService($telecommunicationsService = new TelecommunicationsService());

        return $telecommunicationsService;
    }

    /**
     * @param  TelecommunicationsService $telecommunicationsService
     * @return static
     */
    public function addOnceToTelecommunicationsService(
        TelecommunicationsService $telecommunicationsService
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->telecommunicationsService)) {
            $this->telecommunicationsService = [];
        }

        $this->telecommunicationsService[0] = $telecommunicationsService;

        return $this;
    }

    /**
     * @return TelecommunicationsService
     */
    public function addOnceToTelecommunicationsServiceWithCreate(): TelecommunicationsService
    {
        if (!InvoiceSuiteArrayUtils::is($this->telecommunicationsService)) {
            $this->telecommunicationsService = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->telecommunicationsService)) {
            $this->addOnceToTelecommunicationsService(new TelecommunicationsService());
        }

        return $this->telecommunicationsService[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TelecommunicationsService): mixed $callback
     * @return static
     */
    public function forEachTelecommunicationsService(
        callable $callback
    ): static {
        foreach ($this->telecommunicationsService ?? [] as $telecommunicationsService) {
            $callback($telecommunicationsService);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TelecommunicationsService): mixed  $callback
     * @return array<array-key, TelecommunicationsService>
     */
    public function filterTelecommunicationsServices(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->telecommunicationsService ?? [], $callback);
    }
}
