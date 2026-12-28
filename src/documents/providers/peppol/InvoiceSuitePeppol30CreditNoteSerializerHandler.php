<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\peppol;

use DOMElement;
use DOMException;
use DOMText;
use horstoeko\invoicesuite\documents\serializers\InvoiceSuiteDateTimeSerializerHandler;
use horstoeko\invoicesuite\InvoiceSuiteSettings;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;
use JMS\Serializer\GraphNavigator;
use JMS\Serializer\JsonDeserializationVisitor;
use JMS\Serializer\JsonSerializationVisitor;
use JMS\Serializer\XmlSerializationVisitor;
use TypeError;

/**
 * Serializer handler for Peppol BIS Billing 3.0 credit notes.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class InvoiceSuitePeppol30CreditNoteSerializerHandler extends InvoiceSuiteDateTimeSerializerHandler
{
    /**
     * Get subscribing methods
     *
     * @return array<int, array{direction: 1|2, format: string, type: string, method: string}>
     */
    public static function getSubscribingMethods(): array
    {
        return [
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Amount',
                'method' => 'serializeAmountType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\peppol\models\cbc\BaseAmount',
                'method' => 'serializeAmountType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PriceAmount',
                'method' => 'serializeAmountType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\peppol\models\cbc\LineExtensionAmount',
                'method' => 'serializeAmountType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TaxExclusiveAmount',
                'method' => 'serializeAmountType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TaxInclusiveAmount',
                'method' => 'serializeAmountType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AllowanceTotalAmount',
                'method' => 'serializeAmountType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ChargeTotalAmount',
                'method' => 'serializeAmountType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PrepaidAmount',
                'method' => 'serializeAmountType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PayableRoundingAmount',
                'method' => 'serializeAmountType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PayableAmount',
                'method' => 'serializeAmountType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TaxAmount',
                'method' => 'serializeAmountType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TaxableAmount',
                'method' => 'serializeAmountType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\peppol\models\cbc\CreditedQuantity',
                'method' => 'serializeQuantityType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ValueQuantity',
                'method' => 'serializeQuantityType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\peppol\models\cbc\BaseQuantity',
                'method' => 'serializeQuantityType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MultiplierFactorNumeric',
                'method' => 'serializePercentType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'xml',
                'type' => 'horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Percent',
                'method' => 'serializePercentType',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_DESERIALIZATION,
                'format' => 'json',
                'type' => 'GoetasWebservices\Xsd\XsdToPhp\Jms\Base64Encoded',
                'method' => 'deserializeBase64EncodedFromJson',
            ],
            [
                'direction' => GraphNavigator::DIRECTION_SERIALIZATION,
                'format' => 'json',
                'type' => 'GoetasWebservices\Xsd\XsdToPhp\Jms\Base64Encoded',
                'method' => 'serializeBase64EncodedToJson',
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

    /**
     * Deserialize JSON BASE64
     *
     * @param  JsonDeserializationVisitor $visitor
     * @param  null|string                $data
     * @return null|string
     */
    public function deserializeBase64EncodedFromJson(
        JsonDeserializationVisitor $visitor,
        $data
    ): ?string {
        if (InvoiceSuiteStringUtils::stringIsNullOrEmpty($data)) {
            return null;
        }

        $decodedBase64 = base64_decode((string) $data, true);

        if (false === $decodedBase64) {
            return null;
        }

        return $decodedBase64;
    }

    /**
     * Serialize JSON BASE64
     *
     * @param  JsonSerializationVisitor                       $visitor
     * @param  mixed                                          $data
     * @param  array{name: string, params: array<int, mixed>} $type
     * @return string
     */
    public function serializeBase64EncodedToJson(
        JsonSerializationVisitor $visitor,
        $data,
        array $type
    ): string {
        return $visitor->visitString(base64_encode((string) $data), $type);
    }
}
