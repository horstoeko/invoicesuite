<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\serializers;

use DateTime;
use DateTimeInterface;
use DOMText;
use Exception;
use GoetasWebservices\Xsd\XsdToPhpRuntime\Jms\Handler\XmlSchemaDateHandler;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;
use JMS\Serializer\Context;
use JMS\Serializer\GraphNavigator;
use JMS\Serializer\JsonDeserializationVisitor;
use JMS\Serializer\JsonSerializationVisitor;
use JMS\Serializer\XmlSerializationVisitor;

/**
 * Serializer handler for date and time values.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class InvoiceSuiteDateTimeSerializerHandler extends XmlSchemaDateHandler
{
    /**
     * Get subscribing methods
     *
     * @return array<int, array{direction: 1|2, format: string, type: string, method: string}>
     */
    public static function getSubscribingMethods(): array
    {
        return [
            ...parent::getSubscribingMethods(),
            [
                'direction' => GraphNavigator::DIRECTION_DESERIALIZATION,
                'format' => 'json',
                'type' => 'GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date',
                'method' => 'deserializeJsonDate',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'json',
                'type' => 'GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date',
                'method' => 'serializeJsonDate',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_DESERIALIZATION,
                'format' => 'json',
                'type' => 'GoetasWebservices\Xsd\XsdToPhp\XMLSchema\DateTime',
                'method' => 'deserializeJsonDateTime',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'json',
                'type' => 'GoetasWebservices\Xsd\XsdToPhp\XMLSchema\DateTime',
                'method' => 'serializeJsonDateTime',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_DESERIALIZATION,
                'format' => 'json',
                'type' => 'GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Time',
                'method' => 'deserializeJsonTime',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'json',
                'type' => 'GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Time',
                'method' => 'serializeJsonTime',
            ],
        ];
    }

    /**
     * @param  XmlSerializationVisitor $visitor
     * @param  DateTimeInterface       $date
     * @param  array<mixed>            $type
     * @param  Context                 $context
     * @return DOMText
     */
    public function serializeDate(
        XmlSerializationVisitor $visitor,
        DateTimeInterface $date,
        array $type,
        Context $context
    ): DOMText {
        return parent::serializeDate($visitor, $date instanceof DateTime ? $date : DateTime::createFromInterface($date), $type, $context);
    }

    /**
     * @param  XmlSerializationVisitor $visitor
     * @param  DateTimeInterface       $date
     * @param  array<mixed>            $type
     * @param  Context                 $context
     * @return DOMText
     */
    public function serializeDateTime(
        XmlSerializationVisitor $visitor,
        DateTimeInterface $date,
        array $type,
        Context $context
    ): DOMText {
        return parent::serializeDateTime($visitor, $date instanceof DateTime ? $date : DateTime::createFromInterface($date), $type, $context);
    }

    /**
     * @param  XmlSerializationVisitor $visitor
     * @param  DateTimeInterface       $date
     * @param  array<mixed>            $type
     * @param  Context                 $context
     * @return DOMText
     */
    public function serializeTime(
        XmlSerializationVisitor $visitor,
        DateTimeInterface $date,
        array $type,
        Context $context
    ): DOMText {
        return parent::serializeTime($visitor, $date instanceof DateTime ? $date : DateTime::createFromInterface($date), $type, $context);
    }

    /**
     * @param  JsonDeserializationVisitor $visitor
     * @param  null|string                $data
     * @return null|DateTime
     *
     * @throws Exception
     */
    public function deserializeJsonDate(
        JsonDeserializationVisitor $visitor,
        $data
    ): ?DateTime {
        return InvoiceSuiteStringUtils::stringIsNullOrEmpty($data) ? null : new DateTime((string) $data, $this->defaultTimezone);
    }

    /**
     * @param  JsonSerializationVisitor                       $visitor
     * @param  DateTimeInterface                              $date
     * @param  array{name: string, params: array<int, mixed>} $type
     * @return string
     */
    public function serializeJsonDate(
        JsonSerializationVisitor $visitor,
        DateTimeInterface $date,
        array $type
    ): string {
        return $visitor->visitString($date->format('Y-m-d'), $type);
    }

    /**
     * @param  JsonDeserializationVisitor $visitor
     * @param  null|string                $data
     * @return null|DateTime
     *
     * @throws Exception
     */
    public function deserializeJsonDateTime(
        JsonDeserializationVisitor $visitor,
        $data
    ): ?DateTime {
        return InvoiceSuiteStringUtils::stringIsNullOrEmpty($data) ? null : new DateTime((string) $data, $this->defaultTimezone);
    }

    /**
     * @param  JsonSerializationVisitor                       $visitor
     * @param  DateTimeInterface                              $date
     * @param  array{name: string, params: array<int, mixed>} $type
     * @return string
     */
    public function serializeJsonDateTime(
        JsonSerializationVisitor $visitor,
        DateTimeInterface $date,
        array $type
    ): string {
        return $visitor->visitString($date->format(DateTime::ATOM), $type);
    }

    /**
     * @param  JsonDeserializationVisitor $visitor
     * @param  null|string                $data
     * @return null|DateTime
     *
     * @throws Exception
     */
    public function deserializeJsonTime(
        JsonDeserializationVisitor $visitor,
        $data
    ): ?DateTime {
        return InvoiceSuiteStringUtils::stringIsNullOrEmpty($data) ? null : new DateTime($data, $this->defaultTimezone);
    }

    /**
     * @param  JsonSerializationVisitor                       $visitor
     * @param  DateTimeInterface                              $date
     * @param  array{name: string, params: array<int, mixed>} $type
     * @return string
     */
    public function serializeJsonTime(
        JsonSerializationVisitor $visitor,
        DateTimeInterface $date,
        array $type
    ): string {
        $formattedDate = $date->format('H:i:s');

        if ($date->getTimezone()->getOffset($date) !== $this->defaultTimezone->getOffset($date)) {
            $formattedDate .= $date->format('P');
        }

        return $visitor->visitString($formattedDate, $type);
    }
}
