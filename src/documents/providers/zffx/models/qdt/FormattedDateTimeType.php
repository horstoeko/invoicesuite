<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\zffx\models\qdt;

use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use horstoeko\invoicesuite\documents\providers\zffx\models\qdt\FormattedDateTimeType\DateTimeStringAType;
use JMS\Serializer\Annotation as JMS;

/**
 * CII qualified data type for formatted date and time values.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class FormattedDateTimeType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|DateTimeStringAType
     */
    #[JMS\Accessor(getter: 'getDateTimeString', setter: 'setDateTimeString')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('DateTimeString')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\qdt\FormattedDateTimeType\DateTimeStringAType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:QualifiedDataType:100')]
    private $dateTimeString;

    /**
     * @return null|DateTimeStringAType
     */
    public function getDateTimeString(): ?DateTimeStringAType
    {
        return $this->dateTimeString;
    }

    /**
     * @return DateTimeStringAType
     */
    public function getDateTimeStringWithCreate(): DateTimeStringAType
    {
        $this->dateTimeString ??= new DateTimeStringAType();

        return $this->dateTimeString;
    }

    /**
     * @param  null|DateTimeStringAType $dateTimeString
     * @return static
     */
    public function setDateTimeString(
        ?DateTimeStringAType $dateTimeString = null
    ): static {
        $this->dateTimeString = $dateTimeString;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDateTimeString(): static
    {
        $this->dateTimeString = null;

        return $this;
    }
}
