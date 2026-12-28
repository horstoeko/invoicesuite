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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\RoleCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\RoleDescription;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL economic operator role aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class EconomicOperatorRoleType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|RoleCode
     */
    #[JMS\Accessor(getter: 'getRoleCode', setter: 'setRoleCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('RoleCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\RoleCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $roleCode;

    /**
     * @var null|array<RoleDescription>
     */
    #[JMS\Accessor(getter: 'getRoleDescription', setter: 'setRoleDescription')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('RoleDescription')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\RoleDescription>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'RoleDescription', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $roleDescription;

    /**
     * @return null|RoleCode
     */
    public function getRoleCode(): ?RoleCode
    {
        return $this->roleCode;
    }

    /**
     * @return RoleCode
     */
    public function getRoleCodeWithCreate(): RoleCode
    {
        $this->roleCode ??= new RoleCode();

        return $this->roleCode;
    }

    /**
     * @param  null|RoleCode $roleCode
     * @return static
     */
    public function setRoleCode(
        ?RoleCode $roleCode = null
    ): static {
        $this->roleCode = $roleCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRoleCode(): static
    {
        $this->roleCode = null;

        return $this;
    }

    /**
     * @return null|array<RoleDescription>
     */
    public function getRoleDescription(): ?array
    {
        return $this->roleDescription;
    }

    /**
     * @param  null|array<RoleDescription> $roleDescription
     * @return static
     */
    public function setRoleDescription(
        ?array $roleDescription = null
    ): static {
        $this->roleDescription = $roleDescription;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRoleDescription(): static
    {
        $this->roleDescription = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearRoleDescription(): static
    {
        $this->roleDescription = [];

        return $this;
    }

    /**
     * @return null|RoleDescription
     */
    public function firstRoleDescription(): ?RoleDescription
    {
        $roleDescription = $this->roleDescription ?? [];
        $roleDescription = InvoiceSuiteArrayUtils::first($roleDescription);

        if (false === $roleDescription) {
            return null;
        }

        return $roleDescription;
    }

    /**
     * @return null|RoleDescription
     */
    public function lastRoleDescription(): ?RoleDescription
    {
        $roleDescription = $this->roleDescription ?? [];
        $roleDescription = InvoiceSuiteArrayUtils::last($roleDescription);

        if (false === $roleDescription) {
            return null;
        }

        return $roleDescription;
    }

    /**
     * @param  RoleDescription $roleDescription
     * @return static
     */
    public function addToRoleDescription(
        RoleDescription $roleDescription
    ): static {
        $this->roleDescription[] = $roleDescription;

        return $this;
    }

    /**
     * @return RoleDescription
     */
    public function addToRoleDescriptionWithCreate(): RoleDescription
    {
        $this->addToRoleDescription($roleDescription = new RoleDescription());

        return $roleDescription;
    }

    /**
     * @param  RoleDescription $roleDescription
     * @return static
     */
    public function addOnceToRoleDescription(
        RoleDescription $roleDescription
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->roleDescription)) {
            $this->roleDescription = [];
        }

        $this->roleDescription[0] = $roleDescription;

        return $this;
    }

    /**
     * @return RoleDescription
     */
    public function addOnceToRoleDescriptionWithCreate(): RoleDescription
    {
        if (!InvoiceSuiteArrayUtils::is($this->roleDescription)) {
            $this->roleDescription = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->roleDescription)) {
            $this->addOnceToRoleDescription(new RoleDescription());
        }

        return $this->roleDescription[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(RoleDescription): mixed $callback
     * @return static
     */
    public function forEachRoleDescription(
        callable $callback
    ): static {
        foreach ($this->roleDescription ?? [] as $roleDescription) {
            $callback($roleDescription);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(RoleDescription): mixed  $callback
     * @return array<array-key, RoleDescription>
     */
    public function filterRoleDescriptions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->roleDescription ?? [], $callback);
    }
}
