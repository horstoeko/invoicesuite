<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\zffx\models\udt;

use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use JMS\Serializer\Annotation as JMS;

/**
 * CII unqualified data type for indicator values.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class IndicatorType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|bool
     */
    #[JMS\Accessor(getter: 'getIndicator', setter: 'setIndicator')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('Indicator')]
    #[JMS\Type('bool')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:UnqualifiedDataType:100')]
    private $indicator;

    /**
     * @return null|bool
     */
    public function getIndicator(): ?bool
    {
        return $this->indicator;
    }

    /**
     * @param  null|bool $indicator
     * @return static
     */
    public function setIndicator(
        ?bool $indicator = null
    ): static {
        $this->indicator = $indicator;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetIndicator(): static
    {
        $this->indicator = null;

        return $this;
    }
}
