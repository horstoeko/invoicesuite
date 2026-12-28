<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\fatturapa\models\xmldsig;

use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use JMS\Serializer\Annotation as JMS;

/**
 * XML digital signature PGP data type.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class PGPDataType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getPGPKeyID', setter: 'setPGPKeyID')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('PGPKeyID')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $pGPKeyID = null;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getPGPKeyPacket', setter: 'setPGPKeyPacket')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('PGPKeyPacket')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $pGPKeyPacket = null;

    /**
     * @return null|string
     */
    public function getPGPKeyID(): ?string
    {
        return $this->pGPKeyID;
    }

    /**
     * @param  string $pGPKeyID
     * @return static
     */
    public function setPGPKeyID(
        ?string $pGPKeyID = null
    ): static {
        $this->pGPKeyID = $pGPKeyID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPGPKeyID(): static
    {
        $this->pGPKeyID = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getPGPKeyPacket(): ?string
    {
        return $this->pGPKeyPacket;
    }

    /**
     * @param  string $pGPKeyPacket
     * @return static
     */
    public function setPGPKeyPacket(
        ?string $pGPKeyPacket = null
    ): static {
        $this->pGPKeyPacket = $pGPKeyPacket;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPGPKeyPacket(): static
    {
        $this->pGPKeyPacket = null;

        return $this;
    }
}
