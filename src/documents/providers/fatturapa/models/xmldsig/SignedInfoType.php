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
 * XML digital signature signed info type.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class SignedInfoType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|CanonicalizationMethodType
     */
    #[JMS\Accessor(getter: 'getCanonicalizationMethod', setter: 'setCanonicalizationMethod')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('CanonicalizationMethod')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\fatturapa\models\xmldsig\CanonicalizationMethodType')]
    #[JMS\XmlElement(cdata: false)]
    private ?CanonicalizationMethodType $canonicalizationMethod = null;

    /**
     * @var null|SignatureMethodType
     */
    #[JMS\Accessor(getter: 'getSignatureMethod', setter: 'setSignatureMethod')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('SignatureMethod')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\fatturapa\models\xmldsig\SignatureMethodType')]
    #[JMS\XmlElement(cdata: false)]
    private ?SignatureMethodType $signatureMethod = null;

    /**
     * @var null|array<ReferenceType>
     */
    #[JMS\Accessor(getter: 'getReference', setter: 'setReference')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Reference')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\fatturapa\models\xmldsig\ReferenceType>')]
    #[JMS\XmlElement(cdata: false)]
    #[JMS\XmlList(entry: 'Reference', inline: true)]
    private ?array $reference = null;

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
     * @return null|CanonicalizationMethodType
     */
    public function getCanonicalizationMethod(): ?CanonicalizationMethodType
    {
        return $this->canonicalizationMethod;
    }

    /**
     * @return CanonicalizationMethodType
     */
    public function getCanonicalizationMethodWithCreate(): CanonicalizationMethodType
    {
        $this->canonicalizationMethod ??= new CanonicalizationMethodType();

        return $this->canonicalizationMethod;
    }

    /**
     * @param  CanonicalizationMethodType $canonicalizationMethod
     * @return static
     */
    public function setCanonicalizationMethod(
        ?CanonicalizationMethodType $canonicalizationMethod = null
    ): static {
        $this->canonicalizationMethod = $canonicalizationMethod;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCanonicalizationMethod(): static
    {
        $this->canonicalizationMethod = null;

        return $this;
    }

    /**
     * @return null|SignatureMethodType
     */
    public function getSignatureMethod(): ?SignatureMethodType
    {
        return $this->signatureMethod;
    }

    /**
     * @return SignatureMethodType
     */
    public function getSignatureMethodWithCreate(): SignatureMethodType
    {
        $this->signatureMethod ??= new SignatureMethodType();

        return $this->signatureMethod;
    }

    /**
     * @param  SignatureMethodType $signatureMethod
     * @return static
     */
    public function setSignatureMethod(
        ?SignatureMethodType $signatureMethod = null
    ): static {
        $this->signatureMethod = $signatureMethod;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSignatureMethod(): static
    {
        $this->signatureMethod = null;

        return $this;
    }

    /**
     * @return null|array<ReferenceType>
     */
    public function getReference(): ?array
    {
        return $this->reference;
    }

    /**
     * @param  array<ReferenceType> $reference
     * @return static
     */
    public function setReference(
        ?array $reference = null
    ): static {
        $this->reference = $reference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetReference(): static
    {
        $this->reference = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearReference(): static
    {
        $this->reference = [];

        return $this;
    }

    /**
     * @param  ReferenceType $reference
     * @return static
     */
    public function addToReference(
        ReferenceType $reference
    ): static {
        $this->reference[] = $reference;

        return $this;
    }

    /**
     * @return ReferenceType
     */
    public function addToReferenceWithCreate(): ReferenceType
    {
        $this->addToReference($reference = new ReferenceType());

        return $reference;
    }

    /**
     * @param  ReferenceType $reference
     * @return static
     */
    public function addOnceToReference(
        ReferenceType $reference
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->reference)) {
            $this->reference = [];
        }

        $this->reference[0] = $reference;

        return $this;
    }

    /**
     * @return ReferenceType
     */
    public function addOnceToReferenceWithCreate(): ReferenceType
    {
        if (!InvoiceSuiteArrayUtils::is($this->reference)) {
            $this->reference = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->reference)) {
            $this->addOnceToReference(new ReferenceType());
        }

        return $this->reference[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ReferenceType): mixed $callback
     * @return static
     */
    public function forEachReference(
        callable $callback
    ): static {
        foreach ($this->reference ?? [] as $reference) {
            $callback($reference);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ReferenceType): mixed  $callback
     * @return array<array-key, ReferenceType>
     */
    public function filterReferences(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->reference ?? [], $callback);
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
