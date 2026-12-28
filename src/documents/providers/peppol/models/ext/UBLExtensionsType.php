<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\peppol\models\ext;

use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL extensions element.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class UBLExtensionsType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|array<UBLExtension>
     */
    #[JMS\Accessor(getter: 'getUBLExtension', setter: 'setUBLExtension')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('UBLExtension')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\ext\UBLExtension>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonExtensionComponents-2')]
    #[JMS\XmlList(entry: 'UBLExtension', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonExtensionComponents-2')]
    private $uBLExtension;

    /**
     * @return null|array<UBLExtension>
     */
    public function getUBLExtension(): ?array
    {
        return $this->uBLExtension;
    }

    /**
     * @param  null|array<UBLExtension> $uBLExtension
     * @return static
     */
    public function setUBLExtension(
        ?array $uBLExtension = null
    ): static {
        $this->uBLExtension = $uBLExtension;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetUBLExtension(): static
    {
        $this->uBLExtension = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearUBLExtension(): static
    {
        $this->uBLExtension = [];

        return $this;
    }

    /**
     * @return null|UBLExtension
     */
    public function firstUBLExtension(): ?UBLExtension
    {
        $uBLExtension = $this->uBLExtension ?? [];
        $uBLExtension = InvoiceSuiteArrayUtils::first($uBLExtension);

        if (false === $uBLExtension) {
            return null;
        }

        return $uBLExtension;
    }

    /**
     * @return null|UBLExtension
     */
    public function lastUBLExtension(): ?UBLExtension
    {
        $uBLExtension = $this->uBLExtension ?? [];
        $uBLExtension = InvoiceSuiteArrayUtils::last($uBLExtension);

        if (false === $uBLExtension) {
            return null;
        }

        return $uBLExtension;
    }

    /**
     * @param  UBLExtension $uBLExtension
     * @return static
     */
    public function addToUBLExtension(
        UBLExtension $uBLExtension
    ): static {
        $this->uBLExtension[] = $uBLExtension;

        return $this;
    }

    /**
     * @return UBLExtension
     */
    public function addToUBLExtensionWithCreate(): UBLExtension
    {
        $this->addToUBLExtension($uBLExtension = new UBLExtension());

        return $uBLExtension;
    }

    /**
     * @param  UBLExtension $uBLExtension
     * @return static
     */
    public function addOnceToUBLExtension(
        UBLExtension $uBLExtension
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->uBLExtension)) {
            $this->uBLExtension = [];
        }

        $this->uBLExtension[0] = $uBLExtension;

        return $this;
    }

    /**
     * @return UBLExtension
     */
    public function addOnceToUBLExtensionWithCreate(): UBLExtension
    {
        if (!InvoiceSuiteArrayUtils::is($this->uBLExtension)) {
            $this->uBLExtension = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->uBLExtension)) {
            $this->addOnceToUBLExtension(new UBLExtension());
        }

        return $this->uBLExtension[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(UBLExtension): mixed $callback
     * @return static
     */
    public function forEachUBLExtension(
        callable $callback
    ): static {
        foreach ($this->uBLExtension ?? [] as $uBLExtension) {
            $callback($uBLExtension);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(UBLExtension): mixed  $callback
     * @return array<array-key, UBLExtension>
     */
    public function filterUBLExtensions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->uBLExtension ?? [], $callback);
    }
}
