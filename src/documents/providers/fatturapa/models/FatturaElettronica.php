<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\fatturapa\models;

use JMS\Serializer\Annotation as JMS;

/**
 * Electronic invoice XML document for FatturaPA.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
#[JMS\XmlNamespace(uri: 'http://ivaservizi.agenziaentrate.gov.it/docs/xsd/fatture/v1.2', prefix: 'p')]
#[JMS\XmlNamespace(uri: 'http://www.w3.org/2000/09/xmldsig#', prefix: 'ds')]
#[JMS\XmlNamespace(uri: 'http://www.w3.org/2001/XMLSchema-instance', prefix: 'xsi')]
#[JMS\XmlRoot('p:FatturaElettronica', namespace: 'http://ivaservizi.agenziaentrate.gov.it/docs/xsd/fatture/v1.2')]
final class FatturaElettronica extends FatturaElettronicaType {}
