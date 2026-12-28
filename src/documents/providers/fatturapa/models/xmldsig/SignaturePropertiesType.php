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
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * XML digital signature signature properties type.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class SignaturePropertiesType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|array<SignaturePropertyType>
     */
    #[JMS\Accessor(getter: 'getSignatureProperty', setter: 'setSignatureProperty')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('SignatureProperty')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\fatturapa\models\xmldsig\SignaturePropertyType>')]
    #[JMS\XmlElement(cdata: false)]
    #[JMS\XmlList(entry: 'SignatureProperty', inline: true)]
    private ?array $signatureProperty = null;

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
     * @return null|array<SignaturePropertyType>
     */
    public function getSignatureProperty(): ?array
    {
        return $this->signatureProperty;
    }

    /**
     * @param  array<SignaturePropertyType> $signatureProperty
     * @return static
     */
    public function setSignatureProperty(
        ?array $signatureProperty = null
    ): static {
        $this->signatureProperty = $signatureProperty;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSignatureProperty(): static
    {
        $this->signatureProperty = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearSignatureProperty(): static
    {
        $this->signatureProperty = [];

        return $this;
    }

    /**
     * @param  SignaturePropertyType $signatureProperty
     * @return static
     */
    public function addToSignatureProperty(
        SignaturePropertyType $signatureProperty
    ): static {
        $this->signatureProperty[] = $signatureProperty;

        return $this;
    }

    /**
     * @return SignaturePropertyType
     */
    public function addToSignaturePropertyWithCreate(): SignaturePropertyType
    {
        $this->addToSignatureProperty($signatureProperty = new SignaturePropertyType());

        return $signatureProperty;
    }

    /**
     * @param  SignaturePropertyType $signatureProperty
     * @return static
     */
    public function addOnceToSignatureProperty(
        SignaturePropertyType $signatureProperty
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->signatureProperty)) {
            $this->signatureProperty = [];
        }

        $this->signatureProperty[0] = $signatureProperty;

        return $this;
    }

    /**
     * @return SignaturePropertyType
     */
    public function addOnceToSignaturePropertyWithCreate(): SignaturePropertyType
    {
        if (!InvoiceSuiteArrayUtils::is($this->signatureProperty)) {
            $this->signatureProperty = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->signatureProperty)) {
            $this->addOnceToSignatureProperty(new SignaturePropertyType());
        }

        return $this->signatureProperty[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(SignaturePropertyType): mixed $callback
     * @return static
     */
    public function forEachSignatureProperty(
        callable $callback
    ): static {
        foreach ($this->signatureProperty ?? [] as $signatureProperty) {
            $callback($signatureProperty);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(SignaturePropertyType): mixed  $callback
     * @return array<array-key, SignaturePropertyType>
     */
    public function filterSignatureProperties(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->signatureProperty ?? [], $callback);
    }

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
}
