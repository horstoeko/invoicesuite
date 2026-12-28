<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\documents\providers\peppol\models\cbc;

use JMS\Serializer\Annotation as JMS;

#[JMS\XmlRoot(name: 'MaximumPaymentInstructionsNumeric', namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
class MaximumPaymentInstructionsNumeric extends MaximumPaymentInstructionsNumericType {}
