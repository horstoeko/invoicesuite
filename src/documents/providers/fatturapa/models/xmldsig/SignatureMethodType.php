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
 * XML digital signature signature method type.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class SignatureMethodType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|int
     */
    #[JMS\Accessor(getter: 'getHMACOutputLength', setter: 'setHMACOutputLength')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('HMACOutputLength')]
    #[JMS\Type('int')]
    #[JMS\XmlElement(cdata: false)]
    private ?int $hMACOutputLength = null;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getAlgorithm', setter: 'setAlgorithm')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Algorithm')]
    #[JMS\Type('string')]
    #[JMS\XmlAttribute]
    private ?string $algorithm = null;

    /**
     * @return null|int
     */
    public function getHMACOutputLength(): ?int
    {
        return $this->hMACOutputLength;
    }

    /**
     * @param  int    $hMACOutputLength
     * @return static
     */
    public function setHMACOutputLength(
        ?int $hMACOutputLength = null
    ): static {
        $this->hMACOutputLength = $hMACOutputLength;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetHMACOutputLength(): static
    {
        $this->hMACOutputLength = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getAlgorithm(): ?string
    {
        return $this->algorithm;
    }

    /**
     * @param  string $algorithm
     * @return static
     */
    public function setAlgorithm(
        ?string $algorithm = null
    ): static {
        $this->algorithm = $algorithm;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAlgorithm(): static
    {
        $this->algorithm = null;

        return $this;
    }
}
