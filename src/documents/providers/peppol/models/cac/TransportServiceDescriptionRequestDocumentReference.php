<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\peppol\models\cac;

use JMS\Serializer\Annotation as JMS;

/**
 * UBL transport service description request document reference aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
#[JMS\XmlRoot(name: 'TransportServiceDescriptionRequestDocumentReference', namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
class TransportServiceDescriptionRequestDocumentReference extends DocumentReferenceType {}
