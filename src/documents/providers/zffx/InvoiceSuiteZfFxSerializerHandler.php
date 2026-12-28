<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\zffx;

use DOMElement;
use DOMException;
use DOMText;
use horstoeko\invoicesuite\InvoiceSuiteSettings;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;
use JMS\Serializer\GraphNavigator;
use JMS\Serializer\Handler\SubscribingHandlerInterface;
use JMS\Serializer\XmlSerializationVisitor;
use TypeError;

/**
 * Serializer handler for ZUGFeRD and Factur-X documents.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class InvoiceSuiteZfFxSerializerHandler implements SubscribingHandlerInterface
{
    /**
     * Get subscribing methods
     *
     * @return array<int, array{direction: 1|2, format: string, type: string, method: string}>
     */
    public static function getSubscribingMethods()
    {
        return [
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\zffx\models\udt\AmountType',
                'method' => 'serializeAmountType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\zffx\models\udt\QuantityType',
                'method' => 'serializeQuantityType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\zffx\models\udt\PercentType',
                'method' => 'serializePercentType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\zffx\models\udt\IndicatorType',
                'method' => 'serializeIndicatorType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\zffx\models\udt\MeasureType',
                'method' => 'serializeMeasureType',
            ],
        ];
    }

    /**
     * Serialize Anount type
     * The amounts will be serialized (by default) with a precission of 2 digits
     *
     * @param  XmlSerializationVisitor $visitor
     * @param  mixed                   $data
     * @return DOMText
     *
     * @throws DOMException
     * @throws TypeError
     */
    public function serializeAmountType(
        XmlSerializationVisitor $visitor,
        $data
    ): DOMText {
        $node = $visitor->getDocument()->createTextNode(
            InvoiceSuiteStringUtils::numberFormat(
                $data->getValue(),
                InvoiceSuiteSettings::getSpecialDecimalPlacesMap($visitor->getCurrentNode()->getNodePath(), InvoiceSuiteSettings::getAmountDecimals()),
                InvoiceSuiteSettings::getDecimalSeparator(),
                InvoiceSuiteSettings::getThousandsSeparator()
            )
        );

        if (null !== $data->getCurrencyID()) {
            $attr = $visitor->getDocument()->createAttribute('currencyID');
            $attr->value = $data->getCurrencyID();
            $visitor->getCurrentNode()->appendChild($attr);
        }

        return $node;
    }

    /**
     * Serialize quantity type
     * The quantity will be serialized (by default) with a precission of 2 digits
     *
     * @param  XmlSerializationVisitor $visitor
     * @param  mixed                   $data
     * @return DOMText
     *
     * @throws DOMException
     * @throws TypeError
     */
    public function serializeQuantityType(
        XmlSerializationVisitor $visitor,
        $data
    ): DOMText {
        $node = $visitor->getDocument()->createTextNode(
            InvoiceSuiteStringUtils::numberFormat(
                $data->getValue(),
                InvoiceSuiteSettings::getSpecialDecimalPlacesMap($visitor->getCurrentNode()->getNodePath(), InvoiceSuiteSettings::getQuantityDecimals()),
                InvoiceSuiteSettings::getDecimalSeparator(),
                InvoiceSuiteSettings::getThousandsSeparator()
            )
        );

        if (null !== $data->getUnitCode()) {
            $attr = $visitor->getDocument()->createAttribute('unitCode');
            $attr->value = $data->getUnitCode();
            $visitor->getCurrentNode()->appendChild($attr);
        }

        return $node;
    }

    /**
     * Serialize a percantage value
     * The value will be serialized (by default) with a precission of 2 digits
     *
     * @param  XmlSerializationVisitor $visitor
     * @param  mixed                   $data
     * @return DOMText
     */
    public function serializePercentType(
        XmlSerializationVisitor $visitor,
        $data
    ): DOMText {
        return $visitor->getDocument()->createTextNode(
            InvoiceSuiteStringUtils::numberFormat(
                $data->getValue(),
                InvoiceSuiteSettings::getSpecialDecimalPlacesMap($visitor->getCurrentNode()->getNodePath(), InvoiceSuiteSettings::getPercentDecimals()),
                InvoiceSuiteSettings::getDecimalSeparator(),
                InvoiceSuiteSettings::getThousandsSeparator()
            )
        );
    }

    /**
     * Serialize a meassure value
     * The value will be serialized (by default) with a precission of 2 digits
     *
     * @param  XmlSerializationVisitor $visitor
     * @param  mixed                   $data
     * @return DOMText
     *
     * @throws DOMException
     * @throws TypeError
     */
    public function serializeMeasureType(
        XmlSerializationVisitor $visitor,
        $data
    ): DOMText {
        $node = $visitor->getDocument()->createTextNode(
            InvoiceSuiteStringUtils::numberFormat(
                $data->getValue(),
                InvoiceSuiteSettings::getSpecialDecimalPlacesMap($visitor->getCurrentNode()->getNodePath(), InvoiceSuiteSettings::getMeasureDecimals()),
                InvoiceSuiteSettings::getDecimalSeparator(),
                InvoiceSuiteSettings::getThousandsSeparator()
            )
        );

        if (null !== $data->getUnitCode()) {
            $attr = $visitor->getDocument()->createAttribute('unitCode');
            $attr->value = $data->getUnitCode();
            $visitor->getCurrentNode()->appendChild($attr);
        }

        return $node;
    }

    /**
     * Serialize a inditcator
     * False and true values will be serialized correctly (false won't be serialized
     * in the default implementation)
     *
     * @param  XmlSerializationVisitor $visitor
     * @param  mixed                   $data
     * @return DOMElement
     *
     * @throws DOMException
     */
    public function serializeIndicatorType(
        XmlSerializationVisitor $visitor,
        $data
    ): DOMElement {
        return $visitor->getDocument()->createElement('udt:Indicator', false === $data->getIndicator() ? 'false' : 'true');
    }
}
