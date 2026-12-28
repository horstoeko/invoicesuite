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
 * XML digital signature retrieval method type.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class RetrievalMethodType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|TransformsType
     */
    #[JMS\Accessor(getter: 'getTransforms', setter: 'setTransforms')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Transforms')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\fatturapa\models\xmldsig\TransformsType')]
    #[JMS\XmlElement(cdata: false)]
    private ?TransformsType $transforms = null;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getURI', setter: 'setURI')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('URI')]
    #[JMS\Type('string')]
    #[JMS\XmlAttribute]
    private ?string $uRI = null;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getType', setter: 'setType')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Type')]
    #[JMS\Type('string')]
    #[JMS\XmlAttribute]
    private ?string $type = null;

    /**
     * @return null|TransformsType
     */
    public function getTransforms(): ?TransformsType
    {
        return $this->transforms;
    }

    /**
     * @return TransformsType
     */
    public function getTransformsWithCreate(): TransformsType
    {
        $this->transforms ??= new TransformsType();

        return $this->transforms;
    }

    /**
     * @param  TransformsType $transforms
     * @return static
     */
    public function setTransforms(
        ?TransformsType $transforms = null
    ): static {
        $this->transforms = $transforms;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTransforms(): static
    {
        $this->transforms = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getURI(): ?string
    {
        return $this->uRI;
    }

    /**
     * @param  string $uRI
     * @return static
     */
    public function setURI(
        ?string $uRI = null
    ): static {
        $this->uRI = $uRI;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetURI(): static
    {
        $this->uRI = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @param  string $type
     * @return static
     */
    public function setType(
        ?string $type = null
    ): static {
        $this->type = $type;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetType(): static
    {
        $this->type = null;

        return $this;
    }
}
