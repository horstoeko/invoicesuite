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
 * XML digital signature transforms type.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class TransformsType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|array<TransformType>
     */
    #[JMS\Accessor(getter: 'getTransform', setter: 'setTransform')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Transform')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\fatturapa\models\xmldsig\TransformType>')]
    #[JMS\XmlElement(cdata: false)]
    #[JMS\XmlList(entry: 'Transform', inline: true)]
    private ?array $transform = null;

    /**
     * @return null|array<TransformType>
     */
    public function getTransform(): ?array
    {
        return $this->transform;
    }

    /**
     * @param  array<TransformType> $transform
     * @return static
     */
    public function setTransform(
        ?array $transform = null
    ): static {
        $this->transform = $transform;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTransform(): static
    {
        $this->transform = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearTransform(): static
    {
        $this->transform = [];

        return $this;
    }

    /**
     * @param  TransformType $transform
     * @return static
     */
    public function addToTransform(
        TransformType $transform
    ): static {
        $this->transform[] = $transform;

        return $this;
    }

    /**
     * @return TransformType
     */
    public function addToTransformWithCreate(): TransformType
    {
        $this->addToTransform($transform = new TransformType());

        return $transform;
    }

    /**
     * @param  TransformType $transform
     * @return static
     */
    public function addOnceToTransform(
        TransformType $transform
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->transform)) {
            $this->transform = [];
        }

        $this->transform[0] = $transform;

        return $this;
    }

    /**
     * @return TransformType
     */
    public function addOnceToTransformWithCreate(): TransformType
    {
        if (!InvoiceSuiteArrayUtils::is($this->transform)) {
            $this->transform = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->transform)) {
            $this->addOnceToTransform(new TransformType());
        }

        return $this->transform[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(TransformType): mixed $callback
     * @return static
     */
    public function forEachTransform(
        callable $callback
    ): static {
        foreach ($this->transform ?? [] as $transform) {
            $callback($transform);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(TransformType): mixed  $callback
     * @return array<array-key, TransformType>
     */
    public function filterTransforms(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->transform ?? [], $callback);
    }
}
