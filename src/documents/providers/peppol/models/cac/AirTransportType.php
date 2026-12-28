<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\peppol\models\cac;

use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AircraftID;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL air transport aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class AirTransportType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|AircraftID
     */
    #[JMS\Accessor(getter: 'getAircraftID', setter: 'setAircraftID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AircraftID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AircraftID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $aircraftID;

    /**
     * @return null|AircraftID
     */
    public function getAircraftID(): ?AircraftID
    {
        return $this->aircraftID;
    }

    /**
     * @return AircraftID
     */
    public function getAircraftIDWithCreate(): AircraftID
    {
        $this->aircraftID ??= new AircraftID();

        return $this->aircraftID;
    }

    /**
     * @param  null|AircraftID $aircraftID
     * @return static
     */
    public function setAircraftID(
        ?AircraftID $aircraftID = null
    ): static {
        $this->aircraftID = $aircraftID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAircraftID(): static
    {
        $this->aircraftID = null;

        return $this;
    }
}
