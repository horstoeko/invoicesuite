<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\peppol\models\cct;

use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Core component type for identifier values used in UBL.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class IdentifierType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getValue', setter: 'setValue')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    #[JMS\XmlValue(cdata: false)]
    private $value;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getSchemeID', setter: 'setSchemeID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('schemeID')]
    #[JMS\Type('string')]
    #[JMS\XmlAttribute]
    private $schemeID;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getSchemeName', setter: 'setSchemeName')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('schemeName')]
    #[JMS\Type('string')]
    #[JMS\XmlAttribute]
    private $schemeName;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getSchemeAgencyID', setter: 'setSchemeAgencyID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('schemeAgencyID')]
    #[JMS\Type('string')]
    #[JMS\XmlAttribute]
    private $schemeAgencyID;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getSchemeAgencyName', setter: 'setSchemeAgencyName')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('schemeAgencyName')]
    #[JMS\Type('string')]
    #[JMS\XmlAttribute]
    private $schemeAgencyName;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getSchemeVersionID', setter: 'setSchemeVersionID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('schemeVersionID')]
    #[JMS\Type('string')]
    #[JMS\XmlAttribute]
    private $schemeVersionID;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getSchemeDataURI', setter: 'setSchemeDataURI')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('schemeDataURI')]
    #[JMS\Type('string')]
    #[JMS\XmlAttribute]
    private $schemeDataURI;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getSchemeURI', setter: 'setSchemeURI')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('schemeURI')]
    #[JMS\Type('string')]
    #[JMS\XmlAttribute]
    private $schemeURI;

    /**
     * @return null|string
     */
    public function getValue(): ?string
    {
        return $this->value;
    }

    /**
     * @param  null|string $value
     * @return static
     */
    public function setValue(
        ?string $value = null
    ): static {
        $this->value = InvoiceSuiteStringUtils::asNullWhenEmpty($value);

        return $this;
    }

    /**
     * @return static
     */
    public function unsetValue(): static
    {
        $this->value = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getSchemeID(): ?string
    {
        return $this->schemeID;
    }

    /**
     * @param  null|string $schemeID
     * @return static
     */
    public function setSchemeID(
        ?string $schemeID = null
    ): static {
        $this->schemeID = InvoiceSuiteStringUtils::asNullWhenEmpty($schemeID);

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSchemeID(): static
    {
        $this->schemeID = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getSchemeName(): ?string
    {
        return $this->schemeName;
    }

    /**
     * @param  null|string $schemeName
     * @return static
     */
    public function setSchemeName(
        ?string $schemeName = null
    ): static {
        $this->schemeName = InvoiceSuiteStringUtils::asNullWhenEmpty($schemeName);

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSchemeName(): static
    {
        $this->schemeName = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getSchemeAgencyID(): ?string
    {
        return $this->schemeAgencyID;
    }

    /**
     * @param  null|string $schemeAgencyID
     * @return static
     */
    public function setSchemeAgencyID(
        ?string $schemeAgencyID = null
    ): static {
        $this->schemeAgencyID = InvoiceSuiteStringUtils::asNullWhenEmpty($schemeAgencyID);

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSchemeAgencyID(): static
    {
        $this->schemeAgencyID = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getSchemeAgencyName(): ?string
    {
        return $this->schemeAgencyName;
    }

    /**
     * @param  null|string $schemeAgencyName
     * @return static
     */
    public function setSchemeAgencyName(
        ?string $schemeAgencyName = null
    ): static {
        $this->schemeAgencyName = InvoiceSuiteStringUtils::asNullWhenEmpty($schemeAgencyName);

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSchemeAgencyName(): static
    {
        $this->schemeAgencyName = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getSchemeVersionID(): ?string
    {
        return $this->schemeVersionID;
    }

    /**
     * @param  null|string $schemeVersionID
     * @return static
     */
    public function setSchemeVersionID(
        ?string $schemeVersionID = null
    ): static {
        $this->schemeVersionID = InvoiceSuiteStringUtils::asNullWhenEmpty($schemeVersionID);

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSchemeVersionID(): static
    {
        $this->schemeVersionID = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getSchemeDataURI(): ?string
    {
        return $this->schemeDataURI;
    }

    /**
     * @param  null|string $schemeDataURI
     * @return static
     */
    public function setSchemeDataURI(
        ?string $schemeDataURI = null
    ): static {
        $this->schemeDataURI = InvoiceSuiteStringUtils::asNullWhenEmpty($schemeDataURI);

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSchemeDataURI(): static
    {
        $this->schemeDataURI = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getSchemeURI(): ?string
    {
        return $this->schemeURI;
    }

    /**
     * @param  null|string $schemeURI
     * @return static
     */
    public function setSchemeURI(
        ?string $schemeURI = null
    ): static {
        $this->schemeURI = InvoiceSuiteStringUtils::asNullWhenEmpty($schemeURI);

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSchemeURI(): static
    {
        $this->schemeURI = null;

        return $this;
    }
}
