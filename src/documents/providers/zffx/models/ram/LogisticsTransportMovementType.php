<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\zffx\models\ram;

use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use horstoeko\invoicesuite\documents\providers\zffx\models\qdt\TransportModeCodeType;
use JMS\Serializer\Annotation as JMS;

/**
 * CII aggregate type for logistics transport movement data.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class LogisticsTransportMovementType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|TransportModeCodeType
     */
    #[JMS\Accessor(getter: 'getModeCode', setter: 'setModeCode')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('ModeCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\qdt\TransportModeCodeType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $modeCode;

    /**
     * @return null|TransportModeCodeType
     */
    public function getModeCode(): ?TransportModeCodeType
    {
        return $this->modeCode;
    }

    /**
     * @return TransportModeCodeType
     */
    public function getModeCodeWithCreate(): TransportModeCodeType
    {
        $this->modeCode ??= new TransportModeCodeType();

        return $this->modeCode;
    }

    /**
     * @param  null|TransportModeCodeType $modeCode
     * @return static
     */
    public function setModeCode(
        ?TransportModeCodeType $modeCode = null
    ): static {
        $this->modeCode = $modeCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetModeCode(): static
    {
        $this->modeCode = null;

        return $this;
    }
}
