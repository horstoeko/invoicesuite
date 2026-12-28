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
use horstoeko\invoicesuite\documents\providers\zffx\models\udt\DateTimeType;
use JMS\Serializer\Annotation as JMS;

/**
 * CII aggregate type for supply chain event data.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class SupplyChainEventType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|DateTimeType
     */
    #[JMS\Accessor(getter: 'getOccurrenceDateTime', setter: 'setOccurrenceDateTime')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('OccurrenceDateTime')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\udt\DateTimeType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $occurrenceDateTime;

    /**
     * @return null|DateTimeType
     */
    public function getOccurrenceDateTime(): ?DateTimeType
    {
        return $this->occurrenceDateTime;
    }

    /**
     * @return DateTimeType
     */
    public function getOccurrenceDateTimeWithCreate(): DateTimeType
    {
        $this->occurrenceDateTime ??= new DateTimeType();

        return $this->occurrenceDateTime;
    }

    /**
     * @param  null|DateTimeType $occurrenceDateTime
     * @return static
     */
    public function setOccurrenceDateTime(
        ?DateTimeType $occurrenceDateTime = null
    ): static {
        $this->occurrenceDateTime = $occurrenceDateTime;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetOccurrenceDateTime(): static
    {
        $this->occurrenceDateTime = null;

        return $this;
    }
}
