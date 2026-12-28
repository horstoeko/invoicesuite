<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\documents\providers\peppol\models\cac;

use JMS\Serializer\Annotation as JMS;

#[JMS\XmlRoot(name: 'FinancialAccount', namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
class FinancialAccount extends FinancialAccountType {}
