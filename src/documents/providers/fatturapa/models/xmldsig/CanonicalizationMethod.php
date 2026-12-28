<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\documents\providers\fatturapa\models\xmldsig;

use JMS\Serializer\Annotation as JMS;

/**
 * @translation-german-untranslated
 */
#[JMS\XmlNamespace(uri: 'http://www.w3.org/2000/09/xmldsig#', prefix: 'ds')]
#[JMS\XmlRoot('CanonicalizationMethod')]
class CanonicalizationMethod extends CanonicalizationMethodType {}
