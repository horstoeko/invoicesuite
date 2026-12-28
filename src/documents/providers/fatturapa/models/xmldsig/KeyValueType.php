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
 * XML digital signature key value type.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class KeyValueType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|DSAKeyValueType
     */
    #[JMS\Accessor(getter: 'getDSAKeyValue', setter: 'setDSAKeyValue')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('DSAKeyValue')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\fatturapa\models\xmldsig\DSAKeyValueType')]
    #[JMS\XmlElement(cdata: false)]
    private ?DSAKeyValueType $dSAKeyValue = null;

    /**
     * @var null|RSAKeyValueType
     */
    #[JMS\Accessor(getter: 'getRSAKeyValue', setter: 'setRSAKeyValue')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('RSAKeyValue')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\fatturapa\models\xmldsig\RSAKeyValueType')]
    #[JMS\XmlElement(cdata: false)]
    private ?RSAKeyValueType $rSAKeyValue = null;

    /**
     * @return null|DSAKeyValueType
     */
    public function getDSAKeyValue(): ?DSAKeyValueType
    {
        return $this->dSAKeyValue;
    }

    /**
     * @return DSAKeyValueType
     */
    public function getDSAKeyValueWithCreate(): DSAKeyValueType
    {
        $this->dSAKeyValue ??= new DSAKeyValueType();

        return $this->dSAKeyValue;
    }

    /**
     * @param  DSAKeyValueType $dSAKeyValue
     * @return static
     */
    public function setDSAKeyValue(
        ?DSAKeyValueType $dSAKeyValue = null
    ): static {
        $this->dSAKeyValue = $dSAKeyValue;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDSAKeyValue(): static
    {
        $this->dSAKeyValue = null;

        return $this;
    }

    /**
     * @return null|RSAKeyValueType
     */
    public function getRSAKeyValue(): ?RSAKeyValueType
    {
        return $this->rSAKeyValue;
    }

    /**
     * @return RSAKeyValueType
     */
    public function getRSAKeyValueWithCreate(): RSAKeyValueType
    {
        $this->rSAKeyValue ??= new RSAKeyValueType();

        return $this->rSAKeyValue;
    }

    /**
     * @param  RSAKeyValueType $rSAKeyValue
     * @return static
     */
    public function setRSAKeyValue(
        ?RSAKeyValueType $rSAKeyValue = null
    ): static {
        $this->rSAKeyValue = $rSAKeyValue;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRSAKeyValue(): static
    {
        $this->rSAKeyValue = null;

        return $this;
    }
}
