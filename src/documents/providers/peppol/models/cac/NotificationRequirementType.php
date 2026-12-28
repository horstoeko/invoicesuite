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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\NotificationTypeCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PostEventNotificationDurationMeasure;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PreEventNotificationDurationMeasure;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL notification requirement aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class NotificationRequirementType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|NotificationTypeCode
     */
    #[JMS\Accessor(getter: 'getNotificationTypeCode', setter: 'setNotificationTypeCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('NotificationTypeCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\NotificationTypeCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $notificationTypeCode;

    /**
     * @var null|PostEventNotificationDurationMeasure
     */
    #[JMS\Accessor(getter: 'getPostEventNotificationDurationMeasure', setter: 'setPostEventNotificationDurationMeasure')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PostEventNotificationDurationMeasure')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PostEventNotificationDurationMeasure')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $postEventNotificationDurationMeasure;

    /**
     * @var null|PreEventNotificationDurationMeasure
     */
    #[JMS\Accessor(getter: 'getPreEventNotificationDurationMeasure', setter: 'setPreEventNotificationDurationMeasure')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PreEventNotificationDurationMeasure')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PreEventNotificationDurationMeasure')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $preEventNotificationDurationMeasure;

    /**
     * @var null|array<NotifyParty>
     */
    #[JMS\Accessor(getter: 'getNotifyParty', setter: 'setNotifyParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('NotifyParty')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\NotifyParty>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'NotifyParty', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $notifyParty;

    /**
     * @var null|array<NotificationPeriod>
     */
    #[JMS\Accessor(getter: 'getNotificationPeriod', setter: 'setNotificationPeriod')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('NotificationPeriod')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\NotificationPeriod>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'NotificationPeriod', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $notificationPeriod;

    /**
     * @var null|array<NotificationLocation>
     */
    #[JMS\Accessor(getter: 'getNotificationLocation', setter: 'setNotificationLocation')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('NotificationLocation')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\NotificationLocation>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'NotificationLocation', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $notificationLocation;

    /**
     * @return null|NotificationTypeCode
     */
    public function getNotificationTypeCode(): ?NotificationTypeCode
    {
        return $this->notificationTypeCode;
    }

    /**
     * @return NotificationTypeCode
     */
    public function getNotificationTypeCodeWithCreate(): NotificationTypeCode
    {
        $this->notificationTypeCode ??= new NotificationTypeCode();

        return $this->notificationTypeCode;
    }

    /**
     * @param  null|NotificationTypeCode $notificationTypeCode
     * @return static
     */
    public function setNotificationTypeCode(
        ?NotificationTypeCode $notificationTypeCode = null
    ): static {
        $this->notificationTypeCode = $notificationTypeCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetNotificationTypeCode(): static
    {
        $this->notificationTypeCode = null;

        return $this;
    }

    /**
     * @return null|PostEventNotificationDurationMeasure
     */
    public function getPostEventNotificationDurationMeasure(): ?PostEventNotificationDurationMeasure
    {
        return $this->postEventNotificationDurationMeasure;
    }

    /**
     * @return PostEventNotificationDurationMeasure
     */
    public function getPostEventNotificationDurationMeasureWithCreate(): PostEventNotificationDurationMeasure
    {
        $this->postEventNotificationDurationMeasure ??= new PostEventNotificationDurationMeasure();

        return $this->postEventNotificationDurationMeasure;
    }

    /**
     * @param  null|PostEventNotificationDurationMeasure $postEventNotificationDurationMeasure
     * @return static
     */
    public function setPostEventNotificationDurationMeasure(
        ?PostEventNotificationDurationMeasure $postEventNotificationDurationMeasure = null,
    ): static {
        $this->postEventNotificationDurationMeasure = $postEventNotificationDurationMeasure;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPostEventNotificationDurationMeasure(): static
    {
        $this->postEventNotificationDurationMeasure = null;

        return $this;
    }

    /**
     * @return null|PreEventNotificationDurationMeasure
     */
    public function getPreEventNotificationDurationMeasure(): ?PreEventNotificationDurationMeasure
    {
        return $this->preEventNotificationDurationMeasure;
    }

    /**
     * @return PreEventNotificationDurationMeasure
     */
    public function getPreEventNotificationDurationMeasureWithCreate(): PreEventNotificationDurationMeasure
    {
        $this->preEventNotificationDurationMeasure ??= new PreEventNotificationDurationMeasure();

        return $this->preEventNotificationDurationMeasure;
    }

    /**
     * @param  null|PreEventNotificationDurationMeasure $preEventNotificationDurationMeasure
     * @return static
     */
    public function setPreEventNotificationDurationMeasure(
        ?PreEventNotificationDurationMeasure $preEventNotificationDurationMeasure = null,
    ): static {
        $this->preEventNotificationDurationMeasure = $preEventNotificationDurationMeasure;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPreEventNotificationDurationMeasure(): static
    {
        $this->preEventNotificationDurationMeasure = null;

        return $this;
    }

    /**
     * @return null|array<NotifyParty>
     */
    public function getNotifyParty(): ?array
    {
        return $this->notifyParty;
    }

    /**
     * @param  null|array<NotifyParty> $notifyParty
     * @return static
     */
    public function setNotifyParty(
        ?array $notifyParty = null
    ): static {
        $this->notifyParty = $notifyParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetNotifyParty(): static
    {
        $this->notifyParty = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearNotifyParty(): static
    {
        $this->notifyParty = [];

        return $this;
    }

    /**
     * @return null|NotifyParty
     */
    public function firstNotifyParty(): ?NotifyParty
    {
        $notifyParty = $this->notifyParty ?? [];
        $notifyParty = InvoiceSuiteArrayUtils::first($notifyParty);

        if (false === $notifyParty) {
            return null;
        }

        return $notifyParty;
    }

    /**
     * @return null|NotifyParty
     */
    public function lastNotifyParty(): ?NotifyParty
    {
        $notifyParty = $this->notifyParty ?? [];
        $notifyParty = InvoiceSuiteArrayUtils::last($notifyParty);

        if (false === $notifyParty) {
            return null;
        }

        return $notifyParty;
    }

    /**
     * @param  NotifyParty $notifyParty
     * @return static
     */
    public function addToNotifyParty(
        NotifyParty $notifyParty
    ): static {
        $this->notifyParty[] = $notifyParty;

        return $this;
    }

    /**
     * @return NotifyParty
     */
    public function addToNotifyPartyWithCreate(): NotifyParty
    {
        $this->addToNotifyParty($notifyParty = new NotifyParty());

        return $notifyParty;
    }

    /**
     * @param  NotifyParty $notifyParty
     * @return static
     */
    public function addOnceToNotifyParty(
        NotifyParty $notifyParty
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->notifyParty)) {
            $this->notifyParty = [];
        }

        $this->notifyParty[0] = $notifyParty;

        return $this;
    }

    /**
     * @return NotifyParty
     */
    public function addOnceToNotifyPartyWithCreate(): NotifyParty
    {
        if (!InvoiceSuiteArrayUtils::is($this->notifyParty)) {
            $this->notifyParty = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->notifyParty)) {
            $this->addOnceToNotifyParty(new NotifyParty());
        }

        return $this->notifyParty[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(NotifyParty): mixed $callback
     * @return static
     */
    public function forEachNotifyParty(
        callable $callback
    ): static {
        foreach ($this->notifyParty ?? [] as $notifyParty) {
            $callback($notifyParty);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(NotifyParty): mixed  $callback
     * @return array<array-key, NotifyParty>
     */
    public function filterNotifyParties(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->notifyParty ?? [], $callback);
    }

    /**
     * @return null|array<NotificationPeriod>
     */
    public function getNotificationPeriod(): ?array
    {
        return $this->notificationPeriod;
    }

    /**
     * @param  null|array<NotificationPeriod> $notificationPeriod
     * @return static
     */
    public function setNotificationPeriod(
        ?array $notificationPeriod = null
    ): static {
        $this->notificationPeriod = $notificationPeriod;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetNotificationPeriod(): static
    {
        $this->notificationPeriod = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearNotificationPeriod(): static
    {
        $this->notificationPeriod = [];

        return $this;
    }

    /**
     * @return null|NotificationPeriod
     */
    public function firstNotificationPeriod(): ?NotificationPeriod
    {
        $notificationPeriod = $this->notificationPeriod ?? [];
        $notificationPeriod = InvoiceSuiteArrayUtils::first($notificationPeriod);

        if (false === $notificationPeriod) {
            return null;
        }

        return $notificationPeriod;
    }

    /**
     * @return null|NotificationPeriod
     */
    public function lastNotificationPeriod(): ?NotificationPeriod
    {
        $notificationPeriod = $this->notificationPeriod ?? [];
        $notificationPeriod = InvoiceSuiteArrayUtils::last($notificationPeriod);

        if (false === $notificationPeriod) {
            return null;
        }

        return $notificationPeriod;
    }

    /**
     * @param  NotificationPeriod $notificationPeriod
     * @return static
     */
    public function addToNotificationPeriod(
        NotificationPeriod $notificationPeriod
    ): static {
        $this->notificationPeriod[] = $notificationPeriod;

        return $this;
    }

    /**
     * @return NotificationPeriod
     */
    public function addToNotificationPeriodWithCreate(): NotificationPeriod
    {
        $this->addToNotificationPeriod($notificationPeriod = new NotificationPeriod());

        return $notificationPeriod;
    }

    /**
     * @param  NotificationPeriod $notificationPeriod
     * @return static
     */
    public function addOnceToNotificationPeriod(
        NotificationPeriod $notificationPeriod
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->notificationPeriod)) {
            $this->notificationPeriod = [];
        }

        $this->notificationPeriod[0] = $notificationPeriod;

        return $this;
    }

    /**
     * @return NotificationPeriod
     */
    public function addOnceToNotificationPeriodWithCreate(): NotificationPeriod
    {
        if (!InvoiceSuiteArrayUtils::is($this->notificationPeriod)) {
            $this->notificationPeriod = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->notificationPeriod)) {
            $this->addOnceToNotificationPeriod(new NotificationPeriod());
        }

        return $this->notificationPeriod[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(NotificationPeriod): mixed $callback
     * @return static
     */
    public function forEachNotificationPeriod(
        callable $callback
    ): static {
        foreach ($this->notificationPeriod ?? [] as $notificationPeriod) {
            $callback($notificationPeriod);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(NotificationPeriod): mixed  $callback
     * @return array<array-key, NotificationPeriod>
     */
    public function filterNotificationPeriods(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->notificationPeriod ?? [], $callback);
    }

    /**
     * @return null|array<NotificationLocation>
     */
    public function getNotificationLocation(): ?array
    {
        return $this->notificationLocation;
    }

    /**
     * @param  null|array<NotificationLocation> $notificationLocation
     * @return static
     */
    public function setNotificationLocation(
        ?array $notificationLocation = null
    ): static {
        $this->notificationLocation = $notificationLocation;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetNotificationLocation(): static
    {
        $this->notificationLocation = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearNotificationLocation(): static
    {
        $this->notificationLocation = [];

        return $this;
    }

    /**
     * @return null|NotificationLocation
     */
    public function firstNotificationLocation(): ?NotificationLocation
    {
        $notificationLocation = $this->notificationLocation ?? [];
        $notificationLocation = InvoiceSuiteArrayUtils::first($notificationLocation);

        if (false === $notificationLocation) {
            return null;
        }

        return $notificationLocation;
    }

    /**
     * @return null|NotificationLocation
     */
    public function lastNotificationLocation(): ?NotificationLocation
    {
        $notificationLocation = $this->notificationLocation ?? [];
        $notificationLocation = InvoiceSuiteArrayUtils::last($notificationLocation);

        if (false === $notificationLocation) {
            return null;
        }

        return $notificationLocation;
    }

    /**
     * @param  NotificationLocation $notificationLocation
     * @return static
     */
    public function addToNotificationLocation(
        NotificationLocation $notificationLocation
    ): static {
        $this->notificationLocation[] = $notificationLocation;

        return $this;
    }

    /**
     * @return NotificationLocation
     */
    public function addToNotificationLocationWithCreate(): NotificationLocation
    {
        $this->addToNotificationLocation($notificationLocation = new NotificationLocation());

        return $notificationLocation;
    }

    /**
     * @param  NotificationLocation $notificationLocation
     * @return static
     */
    public function addOnceToNotificationLocation(
        NotificationLocation $notificationLocation
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->notificationLocation)) {
            $this->notificationLocation = [];
        }

        $this->notificationLocation[0] = $notificationLocation;

        return $this;
    }

    /**
     * @return NotificationLocation
     */
    public function addOnceToNotificationLocationWithCreate(): NotificationLocation
    {
        if (!InvoiceSuiteArrayUtils::is($this->notificationLocation)) {
            $this->notificationLocation = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->notificationLocation)) {
            $this->addOnceToNotificationLocation(new NotificationLocation());
        }

        return $this->notificationLocation[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(NotificationLocation): mixed $callback
     * @return static
     */
    public function forEachNotificationLocation(
        callable $callback
    ): static {
        foreach ($this->notificationLocation ?? [] as $notificationLocation) {
            $callback($notificationLocation);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(NotificationLocation): mixed  $callback
     * @return array<array-key, NotificationLocation>
     */
    public function filterNotificationLocations(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->notificationLocation ?? [], $callback);
    }
}
