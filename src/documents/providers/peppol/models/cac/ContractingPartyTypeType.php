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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PartyType;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PartyTypeCode;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL contracting party type aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class ContractingPartyTypeType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|PartyTypeCode
     */
    #[JMS\Accessor(getter: 'getPartyTypeCode', setter: 'setPartyTypeCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PartyTypeCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PartyTypeCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $partyTypeCode;

    /**
     * @var null|PartyType
     */
    #[JMS\Accessor(getter: 'getPartyType', setter: 'setPartyType')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PartyType')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PartyType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $partyType;

    /**
     * @return null|PartyTypeCode
     */
    public function getPartyTypeCode(): ?PartyTypeCode
    {
        return $this->partyTypeCode;
    }

    /**
     * @return PartyTypeCode
     */
    public function getPartyTypeCodeWithCreate(): PartyTypeCode
    {
        $this->partyTypeCode ??= new PartyTypeCode();

        return $this->partyTypeCode;
    }

    /**
     * @param  null|PartyTypeCode $partyTypeCode
     * @return static
     */
    public function setPartyTypeCode(
        ?PartyTypeCode $partyTypeCode = null
    ): static {
        $this->partyTypeCode = $partyTypeCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPartyTypeCode(): static
    {
        $this->partyTypeCode = null;

        return $this;
    }

    /**
     * @return null|PartyType
     */
    public function getPartyType(): ?PartyType
    {
        return $this->partyType;
    }

    /**
     * @return PartyType
     */
    public function getPartyTypeWithCreate(): PartyType
    {
        $this->partyType ??= new PartyType();

        return $this->partyType;
    }

    /**
     * @param  null|PartyType $partyType
     * @return static
     */
    public function setPartyType(
        ?PartyType $partyType = null
    ): static {
        $this->partyType = $partyType;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPartyType(): static
    {
        $this->partyType = null;

        return $this;
    }
}
