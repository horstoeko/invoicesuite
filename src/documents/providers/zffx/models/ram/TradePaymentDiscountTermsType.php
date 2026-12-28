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
use horstoeko\invoicesuite\documents\providers\zffx\models\udt\AmountType;
use horstoeko\invoicesuite\documents\providers\zffx\models\udt\DateTimeType;
use horstoeko\invoicesuite\documents\providers\zffx\models\udt\MeasureType;
use horstoeko\invoicesuite\documents\providers\zffx\models\udt\PercentType;
use JMS\Serializer\Annotation as JMS;

/**
 * CII aggregate type for trade payment discount terms data.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class TradePaymentDiscountTermsType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|DateTimeType
     */
    #[JMS\Accessor(getter: 'getBasisDateTime', setter: 'setBasisDateTime')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('BasisDateTime')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\udt\DateTimeType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $basisDateTime;

    /**
     * @var null|MeasureType
     */
    #[JMS\Accessor(getter: 'getBasisPeriodMeasure', setter: 'setBasisPeriodMeasure')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('BasisPeriodMeasure')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\udt\MeasureType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $basisPeriodMeasure;

    /**
     * @var null|AmountType
     */
    #[JMS\Accessor(getter: 'getBasisAmount', setter: 'setBasisAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('BasisAmount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\udt\AmountType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $basisAmount;

    /**
     * @var null|PercentType
     */
    #[JMS\Accessor(getter: 'getCalculationPercent', setter: 'setCalculationPercent')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('CalculationPercent')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\udt\PercentType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $calculationPercent;

    /**
     * @var null|AmountType
     */
    #[JMS\Accessor(getter: 'getActualDiscountAmount', setter: 'setActualDiscountAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['zffx'])]
    #[JMS\SerializedName('ActualDiscountAmount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\zffx\models\udt\AmountType')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:un:unece:uncefact:data:standard:ReusableAggregateBusinessInformationEntity:100')]
    private $actualDiscountAmount;

    /**
     * @return null|DateTimeType
     */
    public function getBasisDateTime(): ?DateTimeType
    {
        return $this->basisDateTime;
    }

    /**
     * @return DateTimeType
     */
    public function getBasisDateTimeWithCreate(): DateTimeType
    {
        $this->basisDateTime ??= new DateTimeType();

        return $this->basisDateTime;
    }

    /**
     * @param  null|DateTimeType $basisDateTime
     * @return static
     */
    public function setBasisDateTime(
        ?DateTimeType $basisDateTime = null
    ): static {
        $this->basisDateTime = $basisDateTime;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetBasisDateTime(): static
    {
        $this->basisDateTime = null;

        return $this;
    }

    /**
     * @return null|MeasureType
     */
    public function getBasisPeriodMeasure(): ?MeasureType
    {
        return $this->basisPeriodMeasure;
    }

    /**
     * @return MeasureType
     */
    public function getBasisPeriodMeasureWithCreate(): MeasureType
    {
        $this->basisPeriodMeasure ??= new MeasureType();

        return $this->basisPeriodMeasure;
    }

    /**
     * @param  null|MeasureType $basisPeriodMeasure
     * @return static
     */
    public function setBasisPeriodMeasure(
        ?MeasureType $basisPeriodMeasure = null
    ): static {
        $this->basisPeriodMeasure = $basisPeriodMeasure;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetBasisPeriodMeasure(): static
    {
        $this->basisPeriodMeasure = null;

        return $this;
    }

    /**
     * @return null|AmountType
     */
    public function getBasisAmount(): ?AmountType
    {
        return $this->basisAmount;
    }

    /**
     * @return AmountType
     */
    public function getBasisAmountWithCreate(): AmountType
    {
        $this->basisAmount ??= new AmountType();

        return $this->basisAmount;
    }

    /**
     * @param  null|AmountType $basisAmount
     * @return static
     */
    public function setBasisAmount(
        ?AmountType $basisAmount = null
    ): static {
        $this->basisAmount = $basisAmount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetBasisAmount(): static
    {
        $this->basisAmount = null;

        return $this;
    }

    /**
     * @return null|PercentType
     */
    public function getCalculationPercent(): ?PercentType
    {
        return $this->calculationPercent;
    }

    /**
     * @return PercentType
     */
    public function getCalculationPercentWithCreate(): PercentType
    {
        $this->calculationPercent ??= new PercentType();

        return $this->calculationPercent;
    }

    /**
     * @param  null|PercentType $calculationPercent
     * @return static
     */
    public function setCalculationPercent(
        ?PercentType $calculationPercent = null
    ): static {
        $this->calculationPercent = $calculationPercent;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCalculationPercent(): static
    {
        $this->calculationPercent = null;

        return $this;
    }

    /**
     * @return null|AmountType
     */
    public function getActualDiscountAmount(): ?AmountType
    {
        return $this->actualDiscountAmount;
    }

    /**
     * @return AmountType
     */
    public function getActualDiscountAmountWithCreate(): AmountType
    {
        $this->actualDiscountAmount ??= new AmountType();

        return $this->actualDiscountAmount;
    }

    /**
     * @param  null|AmountType $actualDiscountAmount
     * @return static
     */
    public function setActualDiscountAmount(
        ?AmountType $actualDiscountAmount = null
    ): static {
        $this->actualDiscountAmount = $actualDiscountAmount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetActualDiscountAmount(): static
    {
        $this->actualDiscountAmount = null;

        return $this;
    }
}
