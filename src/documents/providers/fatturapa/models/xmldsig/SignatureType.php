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
 * XML digital signature signature type.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class SignatureType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|SignedInfoType
     */
    #[JMS\Accessor(getter: 'getSignedInfo', setter: 'setSignedInfo')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('SignedInfo')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\fatturapa\models\xmldsig\SignedInfoType')]
    #[JMS\XmlElement(cdata: false)]
    private ?SignedInfoType $signedInfo = null;

    /**
     * @var null|SignatureValueType
     */
    #[JMS\Accessor(getter: 'getSignatureValue', setter: 'setSignatureValue')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('SignatureValue')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\fatturapa\models\xmldsig\SignatureValueType')]
    #[JMS\XmlElement(cdata: false)]
    private ?SignatureValueType $signatureValue = null;

    /**
     * @var null|KeyInfoType
     */
    #[JMS\Accessor(getter: 'getKeyInfo', setter: 'setKeyInfo')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('KeyInfo')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\fatturapa\models\xmldsig\KeyInfoType')]
    #[JMS\XmlElement(cdata: false)]
    private ?KeyInfoType $keyInfo = null;

    /**
     * @var null|array<ObjectType>
     */
    #[JMS\Accessor(getter: 'getObject', setter: 'setObject')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Object')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\fatturapa\models\xmldsig\ObjectType>')]
    #[JMS\XmlElement(cdata: false)]
    #[JMS\XmlList(entry: 'Object', inline: true)]
    private ?array $object = null;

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
     * @return null|SignedInfoType
     */
    public function getSignedInfo(): ?SignedInfoType
    {
        return $this->signedInfo;
    }

    /**
     * @return SignedInfoType
     */
    public function getSignedInfoWithCreate(): SignedInfoType
    {
        $this->signedInfo ??= new SignedInfoType();

        return $this->signedInfo;
    }

    /**
     * @param  SignedInfoType $signedInfo
     * @return static
     */
    public function setSignedInfo(
        ?SignedInfoType $signedInfo = null
    ): static {
        $this->signedInfo = $signedInfo;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSignedInfo(): static
    {
        $this->signedInfo = null;

        return $this;
    }

    /**
     * @return null|SignatureValueType
     */
    public function getSignatureValue(): ?SignatureValueType
    {
        return $this->signatureValue;
    }

    /**
     * @return SignatureValueType
     */
    public function getSignatureValueWithCreate(): SignatureValueType
    {
        $this->signatureValue ??= new SignatureValueType();

        return $this->signatureValue;
    }

    /**
     * @param  SignatureValueType $signatureValue
     * @return static
     */
    public function setSignatureValue(
        ?SignatureValueType $signatureValue = null
    ): static {
        $this->signatureValue = $signatureValue;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSignatureValue(): static
    {
        $this->signatureValue = null;

        return $this;
    }

    /**
     * @return null|KeyInfoType
     */
    public function getKeyInfo(): ?KeyInfoType
    {
        return $this->keyInfo;
    }

    /**
     * @return KeyInfoType
     */
    public function getKeyInfoWithCreate(): KeyInfoType
    {
        $this->keyInfo ??= new KeyInfoType();

        return $this->keyInfo;
    }

    /**
     * @param  KeyInfoType $keyInfo
     * @return static
     */
    public function setKeyInfo(
        ?KeyInfoType $keyInfo = null
    ): static {
        $this->keyInfo = $keyInfo;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetKeyInfo(): static
    {
        $this->keyInfo = null;

        return $this;
    }

    /**
     * @return null|array<ObjectType>
     */
    public function getObject(): ?array
    {
        return $this->object;
    }

    /**
     * @param  array<ObjectType> $object
     * @return static
     */
    public function setObject(
        ?array $object = null
    ): static {
        $this->object = $object;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetObject(): static
    {
        $this->object = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearObject(): static
    {
        $this->object = [];

        return $this;
    }

    /**
     * @param  ObjectType $object
     * @return static
     */
    public function addToObject(
        ObjectType $object
    ): static {
        $this->object[] = $object;

        return $this;
    }

    /**
     * @return ObjectType
     */
    public function addToObjectWithCreate(): ObjectType
    {
        $this->addToObject($object = new ObjectType());

        return $object;
    }

    /**
     * @param  ObjectType $object
     * @return static
     */
    public function addOnceToObject(
        ObjectType $object
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->object)) {
            $this->object = [];
        }

        $this->object[0] = $object;

        return $this;
    }

    /**
     * @return ObjectType
     */
    public function addOnceToObjectWithCreate(): ObjectType
    {
        if (!InvoiceSuiteArrayUtils::is($this->object)) {
            $this->object = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->object)) {
            $this->addOnceToObject(new ObjectType());
        }

        return $this->object[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(ObjectType): mixed $callback
     * @return static
     */
    public function forEachObject(
        callable $callback
    ): static {
        foreach ($this->object ?? [] as $object) {
            $callback($object);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(ObjectType): mixed  $callback
     * @return array<array-key, ObjectType>
     */
    public function filterObjects(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->object ?? [], $callback);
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
