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
 * XML digital signature object type.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class ObjectType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getId', setter: 'setId')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Id')]
    #[JMS\Type('string')]
    #[JMS\XmlAttribute]
    private ?string $id = null;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getMimeType', setter: 'setMimeType')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('MimeType')]
    #[JMS\Type('string')]
    #[JMS\XmlAttribute]
    private ?string $mimeType = null;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getEncoding', setter: 'setEncoding')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Encoding')]
    #[JMS\Type('string')]
    #[JMS\XmlAttribute]
    private ?string $encoding = null;

    /**
     * @return null|string
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * @param  string $id
     * @return static
     */
    public function setId(
        ?string $id = null
    ): static {
        $this->id = $id;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetId(): static
    {
        $this->id = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getMimeType(): ?string
    {
        return $this->mimeType;
    }

    /**
     * @param  string $mimeType
     * @return static
     */
    public function setMimeType(
        ?string $mimeType = null
    ): static {
        $this->mimeType = $mimeType;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMimeType(): static
    {
        $this->mimeType = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getEncoding(): ?string
    {
        return $this->encoding;
    }

    /**
     * @param  string $encoding
     * @return static
     */
    public function setEncoding(
        ?string $encoding = null
    ): static {
        $this->encoding = $encoding;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetEncoding(): static
    {
        $this->encoding = null;

        return $this;
    }
}
