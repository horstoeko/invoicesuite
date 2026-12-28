<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\documents\providers\peppol\models\cac;

use JMS\Serializer\Annotation as JMS;

#[JMS\XmlRoot(name: 'MaximumDeliveryUnit', namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
class MaximumDeliveryUnit extends DeliveryUnitType {}
