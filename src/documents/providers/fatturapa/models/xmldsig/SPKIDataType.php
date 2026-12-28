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
 * XML digital signature SPKI data type.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class SPKIDataType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getSPKISexp', setter: 'setSPKISexp')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('SPKISexp')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $sPKISexp = null;

    /**
     * @return null|string
     */
    public function getSPKISexp(): ?string
    {
        return $this->sPKISexp;
    }

    /**
     * @param  string $sPKISexp
     * @return static
     */
    public function setSPKISexp(
        ?string $sPKISexp = null
    ): static {
        $this->sPKISexp = $sPKISexp;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSPKISexp(): static
    {
        $this->sPKISexp = null;

        return $this;
    }
}
