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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\LineID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\LineStatusCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\SalesOrderLineID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\UUID;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL order line reference aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class OrderLineReferenceType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|LineID
     */
    #[JMS\Accessor(getter: 'getLineID', setter: 'setLineID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('LineID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\LineID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $lineID;

    /**
     * @var null|SalesOrderLineID
     */
    #[JMS\Accessor(getter: 'getSalesOrderLineID', setter: 'setSalesOrderLineID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SalesOrderLineID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\SalesOrderLineID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $salesOrderLineID;

    /**
     * @var null|UUID
     */
    #[JMS\Accessor(getter: 'getUUID', setter: 'setUUID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('UUID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\UUID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $uUID;

    /**
     * @var null|LineStatusCode
     */
    #[JMS\Accessor(getter: 'getLineStatusCode', setter: 'setLineStatusCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('LineStatusCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\LineStatusCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $lineStatusCode;

    /**
     * @var null|OrderReference
     */
    #[JMS\Accessor(getter: 'getOrderReference', setter: 'setOrderReference')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('OrderReference')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\OrderReference')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $orderReference;

    /**
     * @return null|LineID
     */
    public function getLineID(): ?LineID
    {
        return $this->lineID;
    }

    /**
     * @return LineID
     */
    public function getLineIDWithCreate(): LineID
    {
        $this->lineID ??= new LineID();

        return $this->lineID;
    }

    /**
     * @param  null|LineID $lineID
     * @return static
     */
    public function setLineID(
        ?LineID $lineID = null
    ): static {
        $this->lineID = $lineID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLineID(): static
    {
        $this->lineID = null;

        return $this;
    }

    /**
     * @return null|SalesOrderLineID
     */
    public function getSalesOrderLineID(): ?SalesOrderLineID
    {
        return $this->salesOrderLineID;
    }

    /**
     * @return SalesOrderLineID
     */
    public function getSalesOrderLineIDWithCreate(): SalesOrderLineID
    {
        $this->salesOrderLineID ??= new SalesOrderLineID();

        return $this->salesOrderLineID;
    }

    /**
     * @param  null|SalesOrderLineID $salesOrderLineID
     * @return static
     */
    public function setSalesOrderLineID(
        ?SalesOrderLineID $salesOrderLineID = null
    ): static {
        $this->salesOrderLineID = $salesOrderLineID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSalesOrderLineID(): static
    {
        $this->salesOrderLineID = null;

        return $this;
    }

    /**
     * @return null|UUID
     */
    public function getUUID(): ?UUID
    {
        return $this->uUID;
    }

    /**
     * @return UUID
     */
    public function getUUIDWithCreate(): UUID
    {
        $this->uUID ??= new UUID();

        return $this->uUID;
    }

    /**
     * @param  null|UUID $uUID
     * @return static
     */
    public function setUUID(
        ?UUID $uUID = null
    ): static {
        $this->uUID = $uUID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetUUID(): static
    {
        $this->uUID = null;

        return $this;
    }

    /**
     * @return null|LineStatusCode
     */
    public function getLineStatusCode(): ?LineStatusCode
    {
        return $this->lineStatusCode;
    }

    /**
     * @return LineStatusCode
     */
    public function getLineStatusCodeWithCreate(): LineStatusCode
    {
        $this->lineStatusCode ??= new LineStatusCode();

        return $this->lineStatusCode;
    }

    /**
     * @param  null|LineStatusCode $lineStatusCode
     * @return static
     */
    public function setLineStatusCode(
        ?LineStatusCode $lineStatusCode = null
    ): static {
        $this->lineStatusCode = $lineStatusCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLineStatusCode(): static
    {
        $this->lineStatusCode = null;

        return $this;
    }

    /**
     * @return null|OrderReference
     */
    public function getOrderReference(): ?OrderReference
    {
        return $this->orderReference;
    }

    /**
     * @return OrderReference
     */
    public function getOrderReferenceWithCreate(): OrderReference
    {
        $this->orderReference ??= new OrderReference();

        return $this->orderReference;
    }

    /**
     * @param  null|OrderReference $orderReference
     * @return static
     */
    public function setOrderReference(
        ?OrderReference $orderReference = null
    ): static {
        $this->orderReference = $orderReference;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetOrderReference(): static
    {
        $this->orderReference = null;

        return $this;
    }
}
