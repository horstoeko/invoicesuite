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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\LicensePlateID;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL road transport aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class RoadTransportType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|LicensePlateID
     */
    #[JMS\Accessor(getter: 'getLicensePlateID', setter: 'setLicensePlateID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('LicensePlateID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\LicensePlateID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $licensePlateID;

    /**
     * @return null|LicensePlateID
     */
    public function getLicensePlateID(): ?LicensePlateID
    {
        return $this->licensePlateID;
    }

    /**
     * @return LicensePlateID
     */
    public function getLicensePlateIDWithCreate(): LicensePlateID
    {
        $this->licensePlateID ??= new LicensePlateID();

        return $this->licensePlateID;
    }

    /**
     * @param  null|LicensePlateID $licensePlateID
     * @return static
     */
    public function setLicensePlateID(
        ?LicensePlateID $licensePlateID = null
    ): static {
        $this->licensePlateID = $licensePlateID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLicensePlateID(): static
    {
        $this->licensePlateID = null;

        return $this;
    }
}
