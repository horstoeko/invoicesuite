<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\documents\providers\peppol\models\cbc;

use JMS\Serializer\Annotation as JMS;

#[JMS\XmlRoot(name: 'CategoryName', namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
class CategoryName extends CategoryNameType {}
