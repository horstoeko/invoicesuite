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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ChangeConditions;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TransportServiceProviderSpecialTerms;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TransportUserSpecialTerms;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL transport execution terms aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class TransportExecutionTermsType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|array<TransportUserSpecialTerms>
     */
    #[JMS\Accessor(getter: 'getTransportUserSpecialTerms', setter: 'setTransportUserSpecialTerms')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TransportUserSpecialTerms')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TransportUserSpecialTerms>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'TransportUserSpecialTerms', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $transportUserSpecialTerms;

    /**
     * @var null|array<TransportServiceProviderSpecialTerms>
     */
    #[JMS\Accessor(getter: 'getTransportServiceProviderSpecialTerms', setter: 'setTransportServiceProviderSpecialTerms')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TransportServiceProviderSpecialTerms')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TransportServiceProviderSpecialTerms>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'TransportServiceProviderSpecialTerms', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $transportServiceProviderSpecialTerms;

    /**
     * @var null|array<ChangeConditions>
     */
    #[JMS\Accessor(getter: 'getChangeConditions', setter: 'setChangeConditions')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ChangeConditions')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ChangeConditions>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'ChangeConditions', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $changeConditions;

    /**
     * @var null|array<PaymentTerms>
     */
    #[JMS\Accessor(getter: 'getPaymentTerms', setter: 'setPaymentTerms')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PaymentTerms')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\PaymentTerms>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'PaymentTerms', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $paymentTerms;

    /**
     * @var null|array<DeliveryTerms>
     */
    #[JMS\Accessor(getter: 'getDeliveryTerms', setter: 'setDeliveryTerms')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('DeliveryTerms')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\DeliveryTerms>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'DeliveryTerms', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $deliveryTerms;

    /**
     * @var null|BonusPaymentTerms
     */
    #[JMS\Accessor(getter: 'getBonusPaymentTerms', setter: 'setBonusPaymentTerms')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('BonusPaymentTerms')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\BonusPaymentTerms')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $bonusPaymentTerms;

    /**
     * @var null|CommissionPaymentTerms
     */
    #[JMS\Accessor(getter: 'getCommissionPaymentTerms', setter: 'setCommissionPaymentTerms')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('CommissionPaymentTerms')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\CommissionPaymentTerms')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $commissionPaymentTerms;

    /**
     * @var null|PenaltyPaymentTerms
     */
    #[JMS\Accessor(getter: 'getPenaltyPaymentTerms', setter: 'setPenaltyPaymentTerms')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PenaltyPaymentTerms')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\PenaltyPaymentTerms')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $penaltyPaymentTerms;

    /**
     * @var null|array<EnvironmentalEmission>
     */
    #[JMS\Accessor(getter: 'getEnvironmentalEmission', setter: 'setEnvironmentalEmission')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('EnvironmentalEmission')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\EnvironmentalEmission>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'EnvironmentalEmission', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $environmentalEmission;

    /**
     * @var null|array<NotificationRequirement>
     */
    #[JMS\Accessor(getter: 'getNotificationRequirement', setter: 'setNotificationRequirement')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('NotificationRequirement')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\NotificationRequirement>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'NotificationRequirement', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $notificationRequirement;

    /**
     * @var null|ServiceChargePaymentTerms
     */
    #[JMS\Accessor(getter: 'getServiceChargePaymentTerms', setter: 'setServiceChargePaymentTerms')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ServiceChargePaymentTerms')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\ServiceChargePaymentTerms')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $serviceChargePaymentTerms;

    /**
     * @return null|array<TransportUserSpecialTerms>
     */
    public function getTransportUserSpecialTerms(): ?array
    {
        return $this->transportUserSpecialTerms;
    }

    /**
     * @param  null|array<TransportUserSpecialTerms> $transportUserSpecialTerms
     * @return static
     */
    public function setTransportUserSpecialTerms(
        ?array $transportUserSpecialTerms = null
    ): static {
        $this->transportUserSpecialTerms = $transportUserSpecialTerms;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTransportUserSpecialTerms(): static
    {
        $this->transportUserSpecialTerms = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearTransportUserSpecialTerms(): static
    {
        $this->transportUserSpecialTerms = [];

        return $this;
    }

    /**
     * @return null|TransportUserSpecialTerms
     */
    public function firstTransportUserSpecialTerms(): ?TransportUserSpecialTerms
    {
        $transportUserSpecialTerms = $this->transportUserSpecialTerms ?? [];
        $transportUserSpecialTerms = InvoiceSuiteArrayUtils::first($transportUserSpecialTerms);

        if (false === $transportUserSpecialTerms) {
            return null;
        }

        return $transportUserSpecialTerms;
    }

    /**
     * @return null|TransportUserSpecialTerms
     */
    public function lastTransportUserSpecialTerms(): ?TransportUserSpecialTerms
    {
        $transportUserSpecialTerms = $this->transportUserSpecialTerms ?? [];
        $transportUserSpecialTerms = InvoiceSuiteArrayUtils::last($transportUserSpecialTerms);

        if (false === $transportUserSpecialTerms) {
            return null;
        }

        return $transportUserSpecialTerms;
    }

    /**
     * @param  TransportUserSpecialTerms $transportUserSpecialTerms
     * @return static
     */
    public function addToTransportUserSpecialTerms(
        TransportUserSpecialTerms $transportUserSpecialTerms
    ): static {
        $this->transportUserSpecialTerms[] = $transportUserSpecialTerms;

        return $this;
    }

    /**
     * @return TransportUserSpecialTerms
     */
    public function addToTransportUserSpecialTermsWithCreate(): TransportUserSpecialTerms
    {
        $this->addToTransportUserSpecialTerms($transportUserSpecialTerms = new TransportUserSpecialTerms());

        return $transportUserSpecialTerms;
    }

    /**
     * @param  TransportUserSpecialTerms $transportUserSpecialTerms
     * @return static
     */
    public function addOnceToTransportUserSpecialTerms(
        TransportUserSpecialTerms $transportUserSpecialTerms
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->transportUserSpecialTerms)) {
            $this->transportUserSpecialTerms = [];
        }

        $this->transportUserSpecialTerms[0] = $transportUserSpecialTerms;

        return $this;
    }

    /**
     * @return TransportUserSpecialTerms
     */
    public function addOnceToTransportUserSpecialTermsWithCreate(): TransportUserSpecialTerms
    {
        if (!InvoiceSuiteArrayUtils::is($this->transportUserSpecialTerms)) {
            $this->transportUserSpecialTerms = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->transportUserSpecialTerms)) {
            $this->addOnceToTransportUserSpecialTerms(new TransportUserSpecialTerms());
        }

        return $this->transportUserSpecialTerms[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TransportUserSpecialTerms): mixed $callback
     * @return static
     */
    public function forEachTransportUserSpecialTerms(
        callable $callback
    ): static {
        foreach ($this->transportUserSpecialTerms ?? [] as $transportUserSpecialTerm) {
            $callback($transportUserSpecialTerm);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TransportUserSpecialTerms): mixed  $callback
     * @return array<array-key, TransportUserSpecialTerms>
     */
    public function filterTransportUserSpecialTerms(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->transportUserSpecialTerms ?? [], $callback);
    }

    /**
     * @return null|array<TransportServiceProviderSpecialTerms>
     */
    public function getTransportServiceProviderSpecialTerms(): ?array
    {
        return $this->transportServiceProviderSpecialTerms;
    }

    /**
     * @param  null|array<TransportServiceProviderSpecialTerms> $transportServiceProviderSpecialTerms
     * @return static
     */
    public function setTransportServiceProviderSpecialTerms(
        ?array $transportServiceProviderSpecialTerms = null
    ): static {
        $this->transportServiceProviderSpecialTerms = $transportServiceProviderSpecialTerms;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTransportServiceProviderSpecialTerms(): static
    {
        $this->transportServiceProviderSpecialTerms = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearTransportServiceProviderSpecialTerms(): static
    {
        $this->transportServiceProviderSpecialTerms = [];

        return $this;
    }

    /**
     * @return null|TransportServiceProviderSpecialTerms
     */
    public function firstTransportServiceProviderSpecialTerms(): ?TransportServiceProviderSpecialTerms
    {
        $transportServiceProviderSpecialTerms = $this->transportServiceProviderSpecialTerms ?? [];
        $transportServiceProviderSpecialTerms = InvoiceSuiteArrayUtils::first($transportServiceProviderSpecialTerms);

        if (false === $transportServiceProviderSpecialTerms) {
            return null;
        }

        return $transportServiceProviderSpecialTerms;
    }

    /**
     * @return null|TransportServiceProviderSpecialTerms
     */
    public function lastTransportServiceProviderSpecialTerms(): ?TransportServiceProviderSpecialTerms
    {
        $transportServiceProviderSpecialTerms = $this->transportServiceProviderSpecialTerms ?? [];
        $transportServiceProviderSpecialTerms = InvoiceSuiteArrayUtils::last($transportServiceProviderSpecialTerms);

        if (false === $transportServiceProviderSpecialTerms) {
            return null;
        }

        return $transportServiceProviderSpecialTerms;
    }

    /**
     * @param  TransportServiceProviderSpecialTerms $transportServiceProviderSpecialTerms
     * @return static
     */
    public function addToTransportServiceProviderSpecialTerms(
        TransportServiceProviderSpecialTerms $transportServiceProviderSpecialTerms,
    ): static {
        $this->transportServiceProviderSpecialTerms[] = $transportServiceProviderSpecialTerms;

        return $this;
    }

    /**
     * @return TransportServiceProviderSpecialTerms
     */
    public function addToTransportServiceProviderSpecialTermsWithCreate(): TransportServiceProviderSpecialTerms
    {
        $this->addToTransportServiceProviderSpecialTerms($transportServiceProviderSpecialTerms = new TransportServiceProviderSpecialTerms());

        return $transportServiceProviderSpecialTerms;
    }

    /**
     * @param  TransportServiceProviderSpecialTerms $transportServiceProviderSpecialTerms
     * @return static
     */
    public function addOnceToTransportServiceProviderSpecialTerms(
        TransportServiceProviderSpecialTerms $transportServiceProviderSpecialTerms,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->transportServiceProviderSpecialTerms)) {
            $this->transportServiceProviderSpecialTerms = [];
        }

        $this->transportServiceProviderSpecialTerms[0] = $transportServiceProviderSpecialTerms;

        return $this;
    }

    /**
     * @return TransportServiceProviderSpecialTerms
     */
    public function addOnceToTransportServiceProviderSpecialTermsWithCreate(): TransportServiceProviderSpecialTerms
    {
        if (!InvoiceSuiteArrayUtils::is($this->transportServiceProviderSpecialTerms)) {
            $this->transportServiceProviderSpecialTerms = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->transportServiceProviderSpecialTerms)) {
            $this->addOnceToTransportServiceProviderSpecialTerms(new TransportServiceProviderSpecialTerms());
        }

        return $this->transportServiceProviderSpecialTerms[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TransportServiceProviderSpecialTerms): mixed $callback
     * @return static
     */
    public function forEachTransportServiceProviderSpecialTerms(
        callable $callback
    ): static {
        foreach ($this->transportServiceProviderSpecialTerms ?? [] as $transportServiceProviderSpecialTerm) {
            $callback($transportServiceProviderSpecialTerm);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TransportServiceProviderSpecialTerms): mixed  $callback
     * @return array<array-key, TransportServiceProviderSpecialTerms>
     */
    public function filterTransportServiceProviderSpecialTerms(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->transportServiceProviderSpecialTerms ?? [], $callback);
    }

    /**
     * @return null|array<ChangeConditions>
     */
    public function getChangeConditions(): ?array
    {
        return $this->changeConditions;
    }

    /**
     * @param  null|array<ChangeConditions> $changeConditions
     * @return static
     */
    public function setChangeConditions(
        ?array $changeConditions = null
    ): static {
        $this->changeConditions = $changeConditions;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetChangeConditions(): static
    {
        $this->changeConditions = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearChangeConditions(): static
    {
        $this->changeConditions = [];

        return $this;
    }

    /**
     * @return null|ChangeConditions
     */
    public function firstChangeConditions(): ?ChangeConditions
    {
        $changeConditions = $this->changeConditions ?? [];
        $changeConditions = InvoiceSuiteArrayUtils::first($changeConditions);

        if (false === $changeConditions) {
            return null;
        }

        return $changeConditions;
    }

    /**
     * @return null|ChangeConditions
     */
    public function lastChangeConditions(): ?ChangeConditions
    {
        $changeConditions = $this->changeConditions ?? [];
        $changeConditions = InvoiceSuiteArrayUtils::last($changeConditions);

        if (false === $changeConditions) {
            return null;
        }

        return $changeConditions;
    }

    /**
     * @param  ChangeConditions $changeConditions
     * @return static
     */
    public function addToChangeConditions(
        ChangeConditions $changeConditions
    ): static {
        $this->changeConditions[] = $changeConditions;

        return $this;
    }

    /**
     * @return ChangeConditions
     */
    public function addToChangeConditionsWithCreate(): ChangeConditions
    {
        $this->addToChangeConditions($changeConditions = new ChangeConditions());

        return $changeConditions;
    }

    /**
     * @param  ChangeConditions $changeConditions
     * @return static
     */
    public function addOnceToChangeConditions(
        ChangeConditions $changeConditions
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->changeConditions)) {
            $this->changeConditions = [];
        }

        $this->changeConditions[0] = $changeConditions;

        return $this;
    }

    /**
     * @return ChangeConditions
     */
    public function addOnceToChangeConditionsWithCreate(): ChangeConditions
    {
        if (!InvoiceSuiteArrayUtils::is($this->changeConditions)) {
            $this->changeConditions = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->changeConditions)) {
            $this->addOnceToChangeConditions(new ChangeConditions());
        }

        return $this->changeConditions[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ChangeConditions): mixed $callback
     * @return static
     */
    public function forEachChangeConditions(
        callable $callback
    ): static {
        foreach ($this->changeConditions ?? [] as $changeCondition) {
            $callback($changeCondition);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ChangeConditions): mixed  $callback
     * @return array<array-key, ChangeConditions>
     */
    public function filterChangeConditions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->changeConditions ?? [], $callback);
    }

    /**
     * @return null|array<PaymentTerms>
     */
    public function getPaymentTerms(): ?array
    {
        return $this->paymentTerms;
    }

    /**
     * @param  null|array<PaymentTerms> $paymentTerms
     * @return static
     */
    public function setPaymentTerms(
        ?array $paymentTerms = null
    ): static {
        $this->paymentTerms = $paymentTerms;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPaymentTerms(): static
    {
        $this->paymentTerms = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearPaymentTerms(): static
    {
        $this->paymentTerms = [];

        return $this;
    }

    /**
     * @return null|PaymentTerms
     */
    public function firstPaymentTerms(): ?PaymentTerms
    {
        $paymentTerms = $this->paymentTerms ?? [];
        $paymentTerms = InvoiceSuiteArrayUtils::first($paymentTerms);

        if (false === $paymentTerms) {
            return null;
        }

        return $paymentTerms;
    }

    /**
     * @return null|PaymentTerms
     */
    public function lastPaymentTerms(): ?PaymentTerms
    {
        $paymentTerms = $this->paymentTerms ?? [];
        $paymentTerms = InvoiceSuiteArrayUtils::last($paymentTerms);

        if (false === $paymentTerms) {
            return null;
        }

        return $paymentTerms;
    }

    /**
     * @param  PaymentTerms $paymentTerms
     * @return static
     */
    public function addToPaymentTerms(
        PaymentTerms $paymentTerms
    ): static {
        $this->paymentTerms[] = $paymentTerms;

        return $this;
    }

    /**
     * @return PaymentTerms
     */
    public function addToPaymentTermsWithCreate(): PaymentTerms
    {
        $this->addToPaymentTerms($paymentTerms = new PaymentTerms());

        return $paymentTerms;
    }

    /**
     * @param  PaymentTerms $paymentTerms
     * @return static
     */
    public function addOnceToPaymentTerms(
        PaymentTerms $paymentTerms
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->paymentTerms)) {
            $this->paymentTerms = [];
        }

        $this->paymentTerms[0] = $paymentTerms;

        return $this;
    }

    /**
     * @return PaymentTerms
     */
    public function addOnceToPaymentTermsWithCreate(): PaymentTerms
    {
        if (!InvoiceSuiteArrayUtils::is($this->paymentTerms)) {
            $this->paymentTerms = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->paymentTerms)) {
            $this->addOnceToPaymentTerms(new PaymentTerms());
        }

        return $this->paymentTerms[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(PaymentTerms): mixed $callback
     * @return static
     */
    public function forEachPaymentTerms(
        callable $callback
    ): static {
        foreach ($this->paymentTerms ?? [] as $paymentTerm) {
            $callback($paymentTerm);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(PaymentTerms): mixed  $callback
     * @return array<array-key, PaymentTerms>
     */
    public function filterPaymentTerms(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->paymentTerms ?? [], $callback);
    }

    /**
     * @return null|array<DeliveryTerms>
     */
    public function getDeliveryTerms(): ?array
    {
        return $this->deliveryTerms;
    }

    /**
     * @param  null|array<DeliveryTerms> $deliveryTerms
     * @return static
     */
    public function setDeliveryTerms(
        ?array $deliveryTerms = null
    ): static {
        $this->deliveryTerms = $deliveryTerms;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDeliveryTerms(): static
    {
        $this->deliveryTerms = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearDeliveryTerms(): static
    {
        $this->deliveryTerms = [];

        return $this;
    }

    /**
     * @return null|DeliveryTerms
     */
    public function firstDeliveryTerms(): ?DeliveryTerms
    {
        $deliveryTerms = $this->deliveryTerms ?? [];
        $deliveryTerms = InvoiceSuiteArrayUtils::first($deliveryTerms);

        if (false === $deliveryTerms) {
            return null;
        }

        return $deliveryTerms;
    }

    /**
     * @return null|DeliveryTerms
     */
    public function lastDeliveryTerms(): ?DeliveryTerms
    {
        $deliveryTerms = $this->deliveryTerms ?? [];
        $deliveryTerms = InvoiceSuiteArrayUtils::last($deliveryTerms);

        if (false === $deliveryTerms) {
            return null;
        }

        return $deliveryTerms;
    }

    /**
     * @param  DeliveryTerms $deliveryTerms
     * @return static
     */
    public function addToDeliveryTerms(
        DeliveryTerms $deliveryTerms
    ): static {
        $this->deliveryTerms[] = $deliveryTerms;

        return $this;
    }

    /**
     * @return DeliveryTerms
     */
    public function addToDeliveryTermsWithCreate(): DeliveryTerms
    {
        $this->addToDeliveryTerms($deliveryTerms = new DeliveryTerms());

        return $deliveryTerms;
    }

    /**
     * @param  DeliveryTerms $deliveryTerms
     * @return static
     */
    public function addOnceToDeliveryTerms(
        DeliveryTerms $deliveryTerms
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->deliveryTerms)) {
            $this->deliveryTerms = [];
        }

        $this->deliveryTerms[0] = $deliveryTerms;

        return $this;
    }

    /**
     * @return DeliveryTerms
     */
    public function addOnceToDeliveryTermsWithCreate(): DeliveryTerms
    {
        if (!InvoiceSuiteArrayUtils::is($this->deliveryTerms)) {
            $this->deliveryTerms = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->deliveryTerms)) {
            $this->addOnceToDeliveryTerms(new DeliveryTerms());
        }

        return $this->deliveryTerms[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(DeliveryTerms): mixed $callback
     * @return static
     */
    public function forEachDeliveryTerms(
        callable $callback
    ): static {
        foreach ($this->deliveryTerms ?? [] as $deliveryTerm) {
            $callback($deliveryTerm);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(DeliveryTerms): mixed  $callback
     * @return array<array-key, DeliveryTerms>
     */
    public function filterDeliveryTerms(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->deliveryTerms ?? [], $callback);
    }

    /**
     * @return null|BonusPaymentTerms
     */
    public function getBonusPaymentTerms(): ?BonusPaymentTerms
    {
        return $this->bonusPaymentTerms;
    }

    /**
     * @return BonusPaymentTerms
     */
    public function getBonusPaymentTermsWithCreate(): BonusPaymentTerms
    {
        $this->bonusPaymentTerms ??= new BonusPaymentTerms();

        return $this->bonusPaymentTerms;
    }

    /**
     * @param  null|BonusPaymentTerms $bonusPaymentTerms
     * @return static
     */
    public function setBonusPaymentTerms(
        ?BonusPaymentTerms $bonusPaymentTerms = null
    ): static {
        $this->bonusPaymentTerms = $bonusPaymentTerms;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetBonusPaymentTerms(): static
    {
        $this->bonusPaymentTerms = null;

        return $this;
    }

    /**
     * @return null|CommissionPaymentTerms
     */
    public function getCommissionPaymentTerms(): ?CommissionPaymentTerms
    {
        return $this->commissionPaymentTerms;
    }

    /**
     * @return CommissionPaymentTerms
     */
    public function getCommissionPaymentTermsWithCreate(): CommissionPaymentTerms
    {
        $this->commissionPaymentTerms ??= new CommissionPaymentTerms();

        return $this->commissionPaymentTerms;
    }

    /**
     * @param  null|CommissionPaymentTerms $commissionPaymentTerms
     * @return static
     */
    public function setCommissionPaymentTerms(
        ?CommissionPaymentTerms $commissionPaymentTerms = null
    ): static {
        $this->commissionPaymentTerms = $commissionPaymentTerms;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCommissionPaymentTerms(): static
    {
        $this->commissionPaymentTerms = null;

        return $this;
    }

    /**
     * @return null|PenaltyPaymentTerms
     */
    public function getPenaltyPaymentTerms(): ?PenaltyPaymentTerms
    {
        return $this->penaltyPaymentTerms;
    }

    /**
     * @return PenaltyPaymentTerms
     */
    public function getPenaltyPaymentTermsWithCreate(): PenaltyPaymentTerms
    {
        $this->penaltyPaymentTerms ??= new PenaltyPaymentTerms();

        return $this->penaltyPaymentTerms;
    }

    /**
     * @param  null|PenaltyPaymentTerms $penaltyPaymentTerms
     * @return static
     */
    public function setPenaltyPaymentTerms(
        ?PenaltyPaymentTerms $penaltyPaymentTerms = null
    ): static {
        $this->penaltyPaymentTerms = $penaltyPaymentTerms;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPenaltyPaymentTerms(): static
    {
        $this->penaltyPaymentTerms = null;

        return $this;
    }

    /**
     * @return null|array<EnvironmentalEmission>
     */
    public function getEnvironmentalEmission(): ?array
    {
        return $this->environmentalEmission;
    }

    /**
     * @param  null|array<EnvironmentalEmission> $environmentalEmission
     * @return static
     */
    public function setEnvironmentalEmission(
        ?array $environmentalEmission = null
    ): static {
        $this->environmentalEmission = $environmentalEmission;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetEnvironmentalEmission(): static
    {
        $this->environmentalEmission = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearEnvironmentalEmission(): static
    {
        $this->environmentalEmission = [];

        return $this;
    }

    /**
     * @return null|EnvironmentalEmission
     */
    public function firstEnvironmentalEmission(): ?EnvironmentalEmission
    {
        $environmentalEmission = $this->environmentalEmission ?? [];
        $environmentalEmission = InvoiceSuiteArrayUtils::first($environmentalEmission);

        if (false === $environmentalEmission) {
            return null;
        }

        return $environmentalEmission;
    }

    /**
     * @return null|EnvironmentalEmission
     */
    public function lastEnvironmentalEmission(): ?EnvironmentalEmission
    {
        $environmentalEmission = $this->environmentalEmission ?? [];
        $environmentalEmission = InvoiceSuiteArrayUtils::last($environmentalEmission);

        if (false === $environmentalEmission) {
            return null;
        }

        return $environmentalEmission;
    }

    /**
     * @param  EnvironmentalEmission $environmentalEmission
     * @return static
     */
    public function addToEnvironmentalEmission(
        EnvironmentalEmission $environmentalEmission
    ): static {
        $this->environmentalEmission[] = $environmentalEmission;

        return $this;
    }

    /**
     * @return EnvironmentalEmission
     */
    public function addToEnvironmentalEmissionWithCreate(): EnvironmentalEmission
    {
        $this->addToEnvironmentalEmission($environmentalEmission = new EnvironmentalEmission());

        return $environmentalEmission;
    }

    /**
     * @param  EnvironmentalEmission $environmentalEmission
     * @return static
     */
    public function addOnceToEnvironmentalEmission(
        EnvironmentalEmission $environmentalEmission
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->environmentalEmission)) {
            $this->environmentalEmission = [];
        }

        $this->environmentalEmission[0] = $environmentalEmission;

        return $this;
    }

    /**
     * @return EnvironmentalEmission
     */
    public function addOnceToEnvironmentalEmissionWithCreate(): EnvironmentalEmission
    {
        if (!InvoiceSuiteArrayUtils::is($this->environmentalEmission)) {
            $this->environmentalEmission = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->environmentalEmission)) {
            $this->addOnceToEnvironmentalEmission(new EnvironmentalEmission());
        }

        return $this->environmentalEmission[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(EnvironmentalEmission): mixed $callback
     * @return static
     */
    public function forEachEnvironmentalEmission(
        callable $callback
    ): static {
        foreach ($this->environmentalEmission ?? [] as $environmentalEmission) {
            $callback($environmentalEmission);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(EnvironmentalEmission): mixed  $callback
     * @return array<array-key, EnvironmentalEmission>
     */
    public function filterEnvironmentalEmissions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->environmentalEmission ?? [], $callback);
    }

    /**
     * @return null|array<NotificationRequirement>
     */
    public function getNotificationRequirement(): ?array
    {
        return $this->notificationRequirement;
    }

    /**
     * @param  null|array<NotificationRequirement> $notificationRequirement
     * @return static
     */
    public function setNotificationRequirement(
        ?array $notificationRequirement = null
    ): static {
        $this->notificationRequirement = $notificationRequirement;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetNotificationRequirement(): static
    {
        $this->notificationRequirement = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearNotificationRequirement(): static
    {
        $this->notificationRequirement = [];

        return $this;
    }

    /**
     * @return null|NotificationRequirement
     */
    public function firstNotificationRequirement(): ?NotificationRequirement
    {
        $notificationRequirement = $this->notificationRequirement ?? [];
        $notificationRequirement = InvoiceSuiteArrayUtils::first($notificationRequirement);

        if (false === $notificationRequirement) {
            return null;
        }

        return $notificationRequirement;
    }

    /**
     * @return null|NotificationRequirement
     */
    public function lastNotificationRequirement(): ?NotificationRequirement
    {
        $notificationRequirement = $this->notificationRequirement ?? [];
        $notificationRequirement = InvoiceSuiteArrayUtils::last($notificationRequirement);

        if (false === $notificationRequirement) {
            return null;
        }

        return $notificationRequirement;
    }

    /**
     * @param  NotificationRequirement $notificationRequirement
     * @return static
     */
    public function addToNotificationRequirement(
        NotificationRequirement $notificationRequirement
    ): static {
        $this->notificationRequirement[] = $notificationRequirement;

        return $this;
    }

    /**
     * @return NotificationRequirement
     */
    public function addToNotificationRequirementWithCreate(): NotificationRequirement
    {
        $this->addToNotificationRequirement($notificationRequirement = new NotificationRequirement());

        return $notificationRequirement;
    }

    /**
     * @param  NotificationRequirement $notificationRequirement
     * @return static
     */
    public function addOnceToNotificationRequirement(
        NotificationRequirement $notificationRequirement
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->notificationRequirement)) {
            $this->notificationRequirement = [];
        }

        $this->notificationRequirement[0] = $notificationRequirement;

        return $this;
    }

    /**
     * @return NotificationRequirement
     */
    public function addOnceToNotificationRequirementWithCreate(): NotificationRequirement
    {
        if (!InvoiceSuiteArrayUtils::is($this->notificationRequirement)) {
            $this->notificationRequirement = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->notificationRequirement)) {
            $this->addOnceToNotificationRequirement(new NotificationRequirement());
        }

        return $this->notificationRequirement[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(NotificationRequirement): mixed $callback
     * @return static
     */
    public function forEachNotificationRequirement(
        callable $callback
    ): static {
        foreach ($this->notificationRequirement ?? [] as $notificationRequirement) {
            $callback($notificationRequirement);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(NotificationRequirement): mixed  $callback
     * @return array<array-key, NotificationRequirement>
     */
    public function filterNotificationRequirements(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->notificationRequirement ?? [], $callback);
    }

    /**
     * @return null|ServiceChargePaymentTerms
     */
    public function getServiceChargePaymentTerms(): ?ServiceChargePaymentTerms
    {
        return $this->serviceChargePaymentTerms;
    }

    /**
     * @return ServiceChargePaymentTerms
     */
    public function getServiceChargePaymentTermsWithCreate(): ServiceChargePaymentTerms
    {
        $this->serviceChargePaymentTerms ??= new ServiceChargePaymentTerms();

        return $this->serviceChargePaymentTerms;
    }

    /**
     * @param  null|ServiceChargePaymentTerms $serviceChargePaymentTerms
     * @return static
     */
    public function setServiceChargePaymentTerms(
        ?ServiceChargePaymentTerms $serviceChargePaymentTerms = null
    ): static {
        $this->serviceChargePaymentTerms = $serviceChargePaymentTerms;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetServiceChargePaymentTerms(): static
    {
        $this->serviceChargePaymentTerms = null;

        return $this;
    }
}
