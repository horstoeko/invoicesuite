<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\documents\providers\peppol\models\ext;

use JMS\Serializer\Annotation as JMS;

#[JMS\XmlRoot(name: 'ExtensionAgencyID', namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonExtensionComponents-2')]
class ExtensionAgencyID extends ExtensionAgencyIDType {}
