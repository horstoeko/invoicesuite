<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\zffx\models\ram;

use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use horstoeko\invoicesuite\documents\providers\zffx\models\udt\IDType;
use JMS\Serializer\Annotation as JMS;

/**
 * CII aggregate type for trade product instance data.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class TradeProductInstanceType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|IDType
     */
    #[JMS\Accessor(getter: 'getBatchID', setter: 'setBatchID')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('BatchID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\udt\IDType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $batchID;

    /**
     * @var null|IDType
     */
    #[JMS\Accessor(getter: 'getSupplierAssignedSerialID', setter: 'setSupplierAssignedSerialID')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('SupplierAssignedSerialID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\udt\IDType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $supplierAssignedSerialID;

    /**
     * @return null|IDType
     */
    public function getBatchID(): ?IDType
    {
        return $this->batchID;
    }

    /**
     * @return IDType
     */
    public function getBatchIDWithCreate(): IDType
    {
        $this->batchID ??= new IDType();

        return $this->batchID;
    }

    /**
     * @param  null|IDType $batchID
     * @return static
     */
    public function setBatchID(
        ?IDType $batchID = null
    ): static {
        $this->batchID = $batchID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetBatchID(): static
    {
        $this->batchID = null;

        return $this;
    }

    /**
     * @return null|IDType
     */
    public function getSupplierAssignedSerialID(): ?IDType
    {
        return $this->supplierAssignedSerialID;
    }

    /**
     * @return IDType
     */
    public function getSupplierAssignedSerialIDWithCreate(): IDType
    {
        $this->supplierAssignedSerialID ??= new IDType();

        return $this->supplierAssignedSerialID;
    }

    /**
     * @param  null|IDType $supplierAssignedSerialID
     * @return static
     */
    public function setSupplierAssignedSerialID(
        ?IDType $supplierAssignedSerialID = null
    ): static {
        $this->supplierAssignedSerialID = $supplierAssignedSerialID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSupplierAssignedSerialID(): static
    {
        $this->supplierAssignedSerialID = null;

        return $this;
    }
}
