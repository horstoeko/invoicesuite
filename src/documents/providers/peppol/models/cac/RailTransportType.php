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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\RailCarID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TrainID;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL rail transport aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class RailTransportType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|TrainID
     */
    #[JMS\Accessor(getter: 'getTrainID', setter: 'setTrainID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TrainID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\TrainID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $trainID;

    /**
     * @var null|RailCarID
     */
    #[JMS\Accessor(getter: 'getRailCarID', setter: 'setRailCarID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('RailCarID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\RailCarID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $railCarID;

    /**
     * @return null|TrainID
     */
    public function getTrainID(): ?TrainID
    {
        return $this->trainID;
    }

    /**
     * @return TrainID
     */
    public function getTrainIDWithCreate(): TrainID
    {
        $this->trainID ??= new TrainID();

        return $this->trainID;
    }

    /**
     * @param  null|TrainID $trainID
     * @return static
     */
    public function setTrainID(
        ?TrainID $trainID = null
    ): static {
        $this->trainID = $trainID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTrainID(): static
    {
        $this->trainID = null;

        return $this;
    }

    /**
     * @return null|RailCarID
     */
    public function getRailCarID(): ?RailCarID
    {
        return $this->railCarID;
    }

    /**
     * @return RailCarID
     */
    public function getRailCarIDWithCreate(): RailCarID
    {
        $this->railCarID ??= new RailCarID();

        return $this->railCarID;
    }

    /**
     * @param  null|RailCarID $railCarID
     * @return static
     */
    public function setRailCarID(
        ?RailCarID $railCarID = null
    ): static {
        $this->railCarID = $railCarID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetRailCarID(): static
    {
        $this->railCarID = null;

        return $this;
    }
}
