<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\peppol\models\cac;

use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\EmbeddedDocumentBinaryObject;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL attachment aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class AttachmentType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|EmbeddedDocumentBinaryObject
     */
    #[JMS\Accessor(getter: 'getEmbeddedDocumentBinaryObject', setter: 'setEmbeddedDocumentBinaryObject')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('EmbeddedDocumentBinaryObject')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\EmbeddedDocumentBinaryObject')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $embeddedDocumentBinaryObject;

    /**
     * @var null|ExternalReference
     */
    #[JMS\Accessor(getter: 'getExternalReference', setter: 'setExternalReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ExternalReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\ExternalReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $externalReference;

    /**
     * @return null|EmbeddedDocumentBinaryObject
     */
    public function getEmbeddedDocumentBinaryObject(): ?EmbeddedDocumentBinaryObject
    {
        return $this->embeddedDocumentBinaryObject;
    }

    /**
     * @return EmbeddedDocumentBinaryObject
     */
    public function getEmbeddedDocumentBinaryObjectWithCreate(): EmbeddedDocumentBinaryObject
    {
        $this->embeddedDocumentBinaryObject ??= new EmbeddedDocumentBinaryObject();

        return $this->embeddedDocumentBinaryObject;
    }

    /**
     * @param  null|EmbeddedDocumentBinaryObject $embeddedDocumentBinaryObject
     * @return static
     */
    public function setEmbeddedDocumentBinaryObject(
        ?EmbeddedDocumentBinaryObject $embeddedDocumentBinaryObject = null,
    ): static {
        $this->embeddedDocumentBinaryObject = $embeddedDocumentBinaryObject;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetEmbeddedDocumentBinaryObject(): static
    {
        $this->embeddedDocumentBinaryObject = null;

        return $this;
    }

    /**
     * @return null|ExternalReference
     */
    public function getExternalReference(): ?ExternalReference
    {
        return $this->externalReference;
    }

    /**
     * @return ExternalReference
     */
    public function getExternalReferenceWithCreate(): ExternalReference
    {
        $this->externalReference ??= new ExternalReference();

        return $this->externalReference;
    }

    /**
     * @param  null|ExternalReference $externalReference
     * @return static
     */
    public function setExternalReference(
        ?ExternalReference $externalReference = null
    ): static {
        $this->externalReference = $externalReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetExternalReference(): static
    {
        $this->externalReference = null;

        return $this;
    }
}
