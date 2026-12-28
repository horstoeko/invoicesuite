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
 * XML digital signature RSA key value type.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class RSAKeyValueType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getModulus', setter: 'setModulus')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Modulus')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $modulus = null;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getExponent', setter: 'setExponent')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Exponent')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $exponent = null;

    /**
     * @return null|string
     */
    public function getModulus(): ?string
    {
        return $this->modulus;
    }

    /**
     * @param  string $modulus
     * @return static
     */
    public function setModulus(
        ?string $modulus = null
    ): static {
        $this->modulus = $modulus;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetModulus(): static
    {
        $this->modulus = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getExponent(): ?string
    {
        return $this->exponent;
    }

    /**
     * @param  string $exponent
     * @return static
     */
    public function setExponent(
        ?string $exponent = null
    ): static {
        $this->exponent = $exponent;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetExponent(): static
    {
        $this->exponent = null;

        return $this;
    }
}
