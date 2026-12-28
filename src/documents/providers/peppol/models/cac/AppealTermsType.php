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
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL appeal terms aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class AppealTermsType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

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
     * @var null|PresentationPeriod
     */
    #[JMS\Accessor(getter: 'getPresentationPeriod', setter: 'setPresentationPeriod')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PresentationPeriod')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\PresentationPeriod')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $presentationPeriod;

    /**
     * @var null|AppealInformationParty
     */
    #[JMS\Accessor(getter: 'getAppealInformationParty', setter: 'setAppealInformationParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AppealInformationParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\AppealInformationParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $appealInformationParty;

    /**
     * @var null|AppealReceiverParty
     */
    #[JMS\Accessor(getter: 'getAppealReceiverParty', setter: 'setAppealReceiverParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AppealReceiverParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\AppealReceiverParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $appealReceiverParty;

    /**
     * @var null|MediationParty
     */
    #[JMS\Accessor(getter: 'getMediationParty', setter: 'setMediationParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MediationParty')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\MediationParty')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $mediationParty;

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
     * @return null|PresentationPeriod
     */
    public function getPresentationPeriod(): ?PresentationPeriod
    {
        return $this->presentationPeriod;
    }

    /**
     * @return PresentationPeriod
     */
    public function getPresentationPeriodWithCreate(): PresentationPeriod
    {
        $this->presentationPeriod ??= new PresentationPeriod();

        return $this->presentationPeriod;
    }

    /**
     * @param  null|PresentationPeriod $presentationPeriod
     * @return static
     */
    public function setPresentationPeriod(
        ?PresentationPeriod $presentationPeriod = null
    ): static {
        $this->presentationPeriod = $presentationPeriod;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPresentationPeriod(): static
    {
        $this->presentationPeriod = null;

        return $this;
    }

    /**
     * @return null|AppealInformationParty
     */
    public function getAppealInformationParty(): ?AppealInformationParty
    {
        return $this->appealInformationParty;
    }

    /**
     * @return AppealInformationParty
     */
    public function getAppealInformationPartyWithCreate(): AppealInformationParty
    {
        $this->appealInformationParty ??= new AppealInformationParty();

        return $this->appealInformationParty;
    }

    /**
     * @param  null|AppealInformationParty $appealInformationParty
     * @return static
     */
    public function setAppealInformationParty(
        ?AppealInformationParty $appealInformationParty = null
    ): static {
        $this->appealInformationParty = $appealInformationParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAppealInformationParty(): static
    {
        $this->appealInformationParty = null;

        return $this;
    }

    /**
     * @return null|AppealReceiverParty
     */
    public function getAppealReceiverParty(): ?AppealReceiverParty
    {
        return $this->appealReceiverParty;
    }

    /**
     * @return AppealReceiverParty
     */
    public function getAppealReceiverPartyWithCreate(): AppealReceiverParty
    {
        $this->appealReceiverParty ??= new AppealReceiverParty();

        return $this->appealReceiverParty;
    }

    /**
     * @param  null|AppealReceiverParty $appealReceiverParty
     * @return static
     */
    public function setAppealReceiverParty(
        ?AppealReceiverParty $appealReceiverParty = null
    ): static {
        $this->appealReceiverParty = $appealReceiverParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAppealReceiverParty(): static
    {
        $this->appealReceiverParty = null;

        return $this;
    }

    /**
     * @return null|MediationParty
     */
    public function getMediationParty(): ?MediationParty
    {
        return $this->mediationParty;
    }

    /**
     * @return MediationParty
     */
    public function getMediationPartyWithCreate(): MediationParty
    {
        $this->mediationParty ??= new MediationParty();

        return $this->mediationParty;
    }

    /**
     * @param  null|MediationParty $mediationParty
     * @return static
     */
    public function setMediationParty(
        ?MediationParty $mediationParty = null
    ): static {
        $this->mediationParty = $mediationParty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMediationParty(): static
    {
        $this->mediationParty = null;

        return $this;
    }
}
