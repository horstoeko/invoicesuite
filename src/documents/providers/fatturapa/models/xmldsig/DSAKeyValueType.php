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
 * XML digital signature DSA key value type.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class DSAKeyValueType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getP', setter: 'setP')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('P')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $p = null;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getQ', setter: 'setQ')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Q')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $q = null;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getG', setter: 'setG')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('G')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $g = null;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getY', setter: 'setY')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Y')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $y = null;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getJ', setter: 'setJ')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('J')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $j = null;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getSeed', setter: 'setSeed')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Seed')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $seed = null;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getPgenCounter', setter: 'setPgenCounter')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('PgenCounter')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $pgenCounter = null;

    /**
     * @return null|string
     */
    public function getP(): ?string
    {
        return $this->p;
    }

    /**
     * @param  string $p
     * @return static
     */
    public function setP(
        ?string $p = null
    ): static {
        $this->p = $p;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetP(): static
    {
        $this->p = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getQ(): ?string
    {
        return $this->q;
    }

    /**
     * @param  string $q
     * @return static
     */
    public function setQ(
        ?string $q = null
    ): static {
        $this->q = $q;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetQ(): static
    {
        $this->q = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getG(): ?string
    {
        return $this->g;
    }

    /**
     * @param  string $g
     * @return static
     */
    public function setG(
        ?string $g = null
    ): static {
        $this->g = $g;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetG(): static
    {
        $this->g = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getY(): ?string
    {
        return $this->y;
    }

    /**
     * @param  string $y
     * @return static
     */
    public function setY(
        ?string $y = null
    ): static {
        $this->y = $y;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetY(): static
    {
        $this->y = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getJ(): ?string
    {
        return $this->j;
    }

    /**
     * @param  string $j
     * @return static
     */
    public function setJ(
        ?string $j = null
    ): static {
        $this->j = $j;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetJ(): static
    {
        $this->j = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getSeed(): ?string
    {
        return $this->seed;
    }

    /**
     * @param  string $seed
     * @return static
     */
    public function setSeed(
        ?string $seed = null
    ): static {
        $this->seed = $seed;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSeed(): static
    {
        $this->seed = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getPgenCounter(): ?string
    {
        return $this->pgenCounter;
    }

    /**
     * @param  string $pgenCounter
     * @return static
     */
    public function setPgenCounter(
        ?string $pgenCounter = null
    ): static {
        $this->pgenCounter = $pgenCounter;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPgenCounter(): static
    {
        $this->pgenCounter = null;

        return $this;
    }
}
