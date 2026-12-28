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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\WeekDayCode;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL service frequency aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class ServiceFrequencyType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|WeekDayCode
     */
    #[JMS\Accessor(getter: 'getWeekDayCode', setter: 'setWeekDayCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('WeekDayCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\WeekDayCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $weekDayCode;

    /**
     * @return null|WeekDayCode
     */
    public function getWeekDayCode(): ?WeekDayCode
    {
        return $this->weekDayCode;
    }

    /**
     * @return WeekDayCode
     */
    public function getWeekDayCodeWithCreate(): WeekDayCode
    {
        $this->weekDayCode ??= new WeekDayCode();

        return $this->weekDayCode;
    }

    /**
     * @param  null|WeekDayCode $weekDayCode
     * @return static
     */
    public function setWeekDayCode(
        ?WeekDayCode $weekDayCode = null
    ): static {
        $this->weekDayCode = $weekDayCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetWeekDayCode(): static
    {
        $this->weekDayCode = null;

        return $this;
    }
}
