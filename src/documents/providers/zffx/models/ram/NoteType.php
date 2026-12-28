<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\zffx\models\ram;

use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use horstoeko\invoicesuite\documents\providers\zffx\models\udt\CodeType;
use horstoeko\invoicesuite\documents\providers\zffx\models\udt\TextType;
use JMS\Serializer\Annotation as JMS;

/**
 * CII aggregate type for note data.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class NoteType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|CodeType
     */
    #[JMS\Accessor(getter: 'getContentCode', setter: 'setContentCode')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('ContentCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\udt\CodeType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $contentCode;

    /**
     * @var null|TextType
     */
    #[JMS\Accessor(getter: 'getContent', setter: 'setContent')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('Content')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\udt\TextType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $content;

    /**
     * @var null|CodeType
     */
    #[JMS\Accessor(getter: 'getSubjectCode', setter: 'setSubjectCode')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('SubjectCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\udt\CodeType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $subjectCode;

    /**
     * @return null|CodeType
     */
    public function getContentCode(): ?CodeType
    {
        return $this->contentCode;
    }

    /**
     * @return CodeType
     */
    public function getContentCodeWithCreate(): CodeType
    {
        $this->contentCode ??= new CodeType();

        return $this->contentCode;
    }

    /**
     * @param  null|CodeType $contentCode
     * @return static
     */
    public function setContentCode(
        ?CodeType $contentCode = null
    ): static {
        $this->contentCode = $contentCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetContentCode(): static
    {
        $this->contentCode = null;

        return $this;
    }

    /**
     * @return null|TextType
     */
    public function getContent(): ?TextType
    {
        return $this->content;
    }

    /**
     * @return TextType
     */
    public function getContentWithCreate(): TextType
    {
        $this->content ??= new TextType();

        return $this->content;
    }

    /**
     * @param  null|TextType $content
     * @return static
     */
    public function setContent(
        ?TextType $content = null
    ): static {
        $this->content = $content;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetContent(): static
    {
        $this->content = null;

        return $this;
    }

    /**
     * @return null|CodeType
     */
    public function getSubjectCode(): ?CodeType
    {
        return $this->subjectCode;
    }

    /**
     * @return CodeType
     */
    public function getSubjectCodeWithCreate(): CodeType
    {
        $this->subjectCode ??= new CodeType();

        return $this->subjectCode;
    }

    /**
     * @param  null|CodeType $subjectCode
     * @return static
     */
    public function setSubjectCode(
        ?CodeType $subjectCode = null
    ): static {
        $this->subjectCode = $subjectCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSubjectCode(): static
    {
        $this->subjectCode = null;

        return $this;
    }
}
