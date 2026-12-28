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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AwardingCriterionTypeCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\CalculationExpression;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\CalculationExpressionCode;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Description;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ID;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MaximumAmount;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MaximumQuantity;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MinimumAmount;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MinimumImprovementBid;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MinimumQuantity;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Weight;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\WeightNumeric;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL awarding criterion aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class AwardingCriterionType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|ID
     */
    #[JMS\Accessor(getter: 'getID', setter: 'setID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $iD;

    /**
     * @var null|AwardingCriterionTypeCode
     */
    #[JMS\Accessor(getter: 'getAwardingCriterionTypeCode', setter: 'setAwardingCriterionTypeCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AwardingCriterionTypeCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AwardingCriterionTypeCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $awardingCriterionTypeCode;

    /**
     * @var null|array<Description>
     */
    #[JMS\Accessor(getter: 'getDescription', setter: 'setDescription')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Description')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Description>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'Description', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $description;

    /**
     * @var null|WeightNumeric
     */
    #[JMS\Accessor(getter: 'getWeightNumeric', setter: 'setWeightNumeric')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('WeightNumeric')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\WeightNumeric')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $weightNumeric;

    /**
     * @var null|array<Weight>
     */
    #[JMS\Accessor(getter: 'getWeight', setter: 'setWeight')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Weight')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Weight>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'Weight', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $weight;

    /**
     * @var null|array<CalculationExpression>
     */
    #[JMS\Accessor(getter: 'getCalculationExpression', setter: 'setCalculationExpression')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('CalculationExpression')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\CalculationExpression>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'CalculationExpression', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $calculationExpression;

    /**
     * @var null|CalculationExpressionCode
     */
    #[JMS\Accessor(getter: 'getCalculationExpressionCode', setter: 'setCalculationExpressionCode')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('CalculationExpressionCode')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\CalculationExpressionCode')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $calculationExpressionCode;

    /**
     * @var null|MinimumQuantity
     */
    #[JMS\Accessor(getter: 'getMinimumQuantity', setter: 'setMinimumQuantity')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MinimumQuantity')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MinimumQuantity')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $minimumQuantity;

    /**
     * @var null|MaximumQuantity
     */
    #[JMS\Accessor(getter: 'getMaximumQuantity', setter: 'setMaximumQuantity')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MaximumQuantity')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MaximumQuantity')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $maximumQuantity;

    /**
     * @var null|MinimumAmount
     */
    #[JMS\Accessor(getter: 'getMinimumAmount', setter: 'setMinimumAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MinimumAmount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MinimumAmount')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $minimumAmount;

    /**
     * @var null|MaximumAmount
     */
    #[JMS\Accessor(getter: 'getMaximumAmount', setter: 'setMaximumAmount')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MaximumAmount')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MaximumAmount')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $maximumAmount;

    /**
     * @var null|array<MinimumImprovementBid>
     */
    #[JMS\Accessor(getter: 'getMinimumImprovementBid', setter: 'setMinimumImprovementBid')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MinimumImprovementBid')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MinimumImprovementBid>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    #[JMS\XmlList(entry: 'MinimumImprovementBid', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $minimumImprovementBid;

    /**
     * @var null|array<SubordinateAwardingCriterion>
     */
    #[JMS\Accessor(getter: 'getSubordinateAwardingCriterion', setter: 'setSubordinateAwardingCriterion')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('SubordinateAwardingCriterion')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\peppol\models\cac\SubordinateAwardingCriterion>')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    #[JMS\XmlList(entry: 'SubordinateAwardingCriterion', inline: true, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $subordinateAwardingCriterion;

    /**
     * @return null|ID
     */
    public function getID(): ?ID
    {
        return $this->iD;
    }

    /**
     * @return ID
     */
    public function getIDWithCreate(): ID
    {
        $this->iD ??= new ID();

        return $this->iD;
    }

    /**
     * @param  null|ID $iD
     * @return static
     */
    public function setID(
        ?ID $iD = null
    ): static {
        $this->iD = $iD;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetID(): static
    {
        $this->iD = null;

        return $this;
    }

    /**
     * @return null|AwardingCriterionTypeCode
     */
    public function getAwardingCriterionTypeCode(): ?AwardingCriterionTypeCode
    {
        return $this->awardingCriterionTypeCode;
    }

    /**
     * @return AwardingCriterionTypeCode
     */
    public function getAwardingCriterionTypeCodeWithCreate(): AwardingCriterionTypeCode
    {
        $this->awardingCriterionTypeCode ??= new AwardingCriterionTypeCode();

        return $this->awardingCriterionTypeCode;
    }

    /**
     * @param  null|AwardingCriterionTypeCode $awardingCriterionTypeCode
     * @return static
     */
    public function setAwardingCriterionTypeCode(
        ?AwardingCriterionTypeCode $awardingCriterionTypeCode = null
    ): static {
        $this->awardingCriterionTypeCode = $awardingCriterionTypeCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAwardingCriterionTypeCode(): static
    {
        $this->awardingCriterionTypeCode = null;

        return $this;
    }

    /**
     * @return null|array<Description>
     */
    public function getDescription(): ?array
    {
        return $this->description;
    }

    /**
     * @param  null|array<Description> $description
     * @return static
     */
    public function setDescription(
        ?array $description = null
    ): static {
        $this->description = $description;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetDescription(): static
    {
        $this->description = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearDescription(): static
    {
        $this->description = [];

        return $this;
    }

    /**
     * @return null|Description
     */
    public function firstDescription(): ?Description
    {
        $description = $this->description ?? [];
        $description = InvoiceSuiteArrayUtils::first($description);

        if (false === $description) {
            return null;
        }

        return $description;
    }

    /**
     * @return null|Description
     */
    public function lastDescription(): ?Description
    {
        $description = $this->description ?? [];
        $description = InvoiceSuiteArrayUtils::last($description);

        if (false === $description) {
            return null;
        }

        return $description;
    }

    /**
     * @param  Description $description
     * @return static
     */
    public function addToDescription(
        Description $description
    ): static {
        $this->description[] = $description;

        return $this;
    }

    /**
     * @return Description
     */
    public function addToDescriptionWithCreate(): Description
    {
        $this->addToDescription($description = new Description());

        return $description;
    }

    /**
     * @param  Description $description
     * @return static
     */
    public function addOnceToDescription(
        Description $description
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->description)) {
            $this->description = [];
        }

        $this->description[0] = $description;

        return $this;
    }

    /**
     * @return Description
     */
    public function addOnceToDescriptionWithCreate(): Description
    {
        if (!InvoiceSuiteArrayUtils::is($this->description)) {
            $this->description = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->description)) {
            $this->addOnceToDescription(new Description());
        }

        return $this->description[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Description): mixed $callback
     * @return static
     */
    public function forEachDescription(
        callable $callback
    ): static {
        foreach ($this->description ?? [] as $description) {
            $callback($description);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Description): mixed  $callback
     * @return array<array-key, Description>
     */
    public function filterDescriptions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->description ?? [], $callback);
    }

    /**
     * @return null|WeightNumeric
     */
    public function getWeightNumeric(): ?WeightNumeric
    {
        return $this->weightNumeric;
    }

    /**
     * @return WeightNumeric
     */
    public function getWeightNumericWithCreate(): WeightNumeric
    {
        $this->weightNumeric ??= new WeightNumeric();

        return $this->weightNumeric;
    }

    /**
     * @param  null|WeightNumeric $weightNumeric
     * @return static
     */
    public function setWeightNumeric(
        ?WeightNumeric $weightNumeric = null
    ): static {
        $this->weightNumeric = $weightNumeric;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetWeightNumeric(): static
    {
        $this->weightNumeric = null;

        return $this;
    }

    /**
     * @return null|array<Weight>
     */
    public function getWeight(): ?array
    {
        return $this->weight;
    }

    /**
     * @param  null|array<Weight> $weight
     * @return static
     */
    public function setWeight(
        ?array $weight = null
    ): static {
        $this->weight = $weight;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetWeight(): static
    {
        $this->weight = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearWeight(): static
    {
        $this->weight = [];

        return $this;
    }

    /**
     * @return null|Weight
     */
    public function firstWeight(): ?Weight
    {
        $weight = $this->weight ?? [];
        $weight = InvoiceSuiteArrayUtils::first($weight);

        if (false === $weight) {
            return null;
        }

        return $weight;
    }

    /**
     * @return null|Weight
     */
    public function lastWeight(): ?Weight
    {
        $weight = $this->weight ?? [];
        $weight = InvoiceSuiteArrayUtils::last($weight);

        if (false === $weight) {
            return null;
        }

        return $weight;
    }

    /**
     * @param  Weight $weight
     * @return static
     */
    public function addToWeight(
        Weight $weight
    ): static {
        $this->weight[] = $weight;

        return $this;
    }

    /**
     * @return Weight
     */
    public function addToWeightWithCreate(): Weight
    {
        $this->addToWeight($weight = new Weight());

        return $weight;
    }

    /**
     * @param  Weight $weight
     * @return static
     */
    public function addOnceToWeight(
        Weight $weight
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->weight)) {
            $this->weight = [];
        }

        $this->weight[0] = $weight;

        return $this;
    }

    /**
     * @return Weight
     */
    public function addOnceToWeightWithCreate(): Weight
    {
        if (!InvoiceSuiteArrayUtils::is($this->weight)) {
            $this->weight = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->weight)) {
            $this->addOnceToWeight(new Weight());
        }

        return $this->weight[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Weight): mixed $callback
     * @return static
     */
    public function forEachWeight(
        callable $callback
    ): static {
        foreach ($this->weight ?? [] as $weight) {
            $callback($weight);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Weight): mixed  $callback
     * @return array<array-key, Weight>
     */
    public function filterWeights(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->weight ?? [], $callback);
    }

    /**
     * @return null|array<CalculationExpression>
     */
    public function getCalculationExpression(): ?array
    {
        return $this->calculationExpression;
    }

    /**
     * @param  null|array<CalculationExpression> $calculationExpression
     * @return static
     */
    public function setCalculationExpression(
        ?array $calculationExpression = null
    ): static {
        $this->calculationExpression = $calculationExpression;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCalculationExpression(): static
    {
        $this->calculationExpression = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearCalculationExpression(): static
    {
        $this->calculationExpression = [];

        return $this;
    }

    /**
     * @return null|CalculationExpression
     */
    public function firstCalculationExpression(): ?CalculationExpression
    {
        $calculationExpression = $this->calculationExpression ?? [];
        $calculationExpression = InvoiceSuiteArrayUtils::first($calculationExpression);

        if (false === $calculationExpression) {
            return null;
        }

        return $calculationExpression;
    }

    /**
     * @return null|CalculationExpression
     */
    public function lastCalculationExpression(): ?CalculationExpression
    {
        $calculationExpression = $this->calculationExpression ?? [];
        $calculationExpression = InvoiceSuiteArrayUtils::last($calculationExpression);

        if (false === $calculationExpression) {
            return null;
        }

        return $calculationExpression;
    }

    /**
     * @param  CalculationExpression $calculationExpression
     * @return static
     */
    public function addToCalculationExpression(
        CalculationExpression $calculationExpression
    ): static {
        $this->calculationExpression[] = $calculationExpression;

        return $this;
    }

    /**
     * @return CalculationExpression
     */
    public function addToCalculationExpressionWithCreate(): CalculationExpression
    {
        $this->addToCalculationExpression($calculationExpression = new CalculationExpression());

        return $calculationExpression;
    }

    /**
     * @param  CalculationExpression $calculationExpression
     * @return static
     */
    public function addOnceToCalculationExpression(
        CalculationExpression $calculationExpression
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->calculationExpression)) {
            $this->calculationExpression = [];
        }

        $this->calculationExpression[0] = $calculationExpression;

        return $this;
    }

    /**
     * @return CalculationExpression
     */
    public function addOnceToCalculationExpressionWithCreate(): CalculationExpression
    {
        if (!InvoiceSuiteArrayUtils::is($this->calculationExpression)) {
            $this->calculationExpression = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->calculationExpression)) {
            $this->addOnceToCalculationExpression(new CalculationExpression());
        }

        return $this->calculationExpression[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(CalculationExpression): mixed $callback
     * @return static
     */
    public function forEachCalculationExpression(
        callable $callback
    ): static {
        foreach ($this->calculationExpression ?? [] as $calculationExpression) {
            $callback($calculationExpression);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(CalculationExpression): mixed  $callback
     * @return array<array-key, CalculationExpression>
     */
    public function filterCalculationExpressions(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->calculationExpression ?? [], $callback);
    }

    /**
     * @return null|CalculationExpressionCode
     */
    public function getCalculationExpressionCode(): ?CalculationExpressionCode
    {
        return $this->calculationExpressionCode;
    }

    /**
     * @return CalculationExpressionCode
     */
    public function getCalculationExpressionCodeWithCreate(): CalculationExpressionCode
    {
        $this->calculationExpressionCode ??= new CalculationExpressionCode();

        return $this->calculationExpressionCode;
    }

    /**
     * @param  null|CalculationExpressionCode $calculationExpressionCode
     * @return static
     */
    public function setCalculationExpressionCode(
        ?CalculationExpressionCode $calculationExpressionCode = null
    ): static {
        $this->calculationExpressionCode = $calculationExpressionCode;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCalculationExpressionCode(): static
    {
        $this->calculationExpressionCode = null;

        return $this;
    }

    /**
     * @return null|MinimumQuantity
     */
    public function getMinimumQuantity(): ?MinimumQuantity
    {
        return $this->minimumQuantity;
    }

    /**
     * @return MinimumQuantity
     */
    public function getMinimumQuantityWithCreate(): MinimumQuantity
    {
        $this->minimumQuantity ??= new MinimumQuantity();

        return $this->minimumQuantity;
    }

    /**
     * @param  null|MinimumQuantity $minimumQuantity
     * @return static
     */
    public function setMinimumQuantity(
        ?MinimumQuantity $minimumQuantity = null
    ): static {
        $this->minimumQuantity = $minimumQuantity;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMinimumQuantity(): static
    {
        $this->minimumQuantity = null;

        return $this;
    }

    /**
     * @return null|MaximumQuantity
     */
    public function getMaximumQuantity(): ?MaximumQuantity
    {
        return $this->maximumQuantity;
    }

    /**
     * @return MaximumQuantity
     */
    public function getMaximumQuantityWithCreate(): MaximumQuantity
    {
        $this->maximumQuantity ??= new MaximumQuantity();

        return $this->maximumQuantity;
    }

    /**
     * @param  null|MaximumQuantity $maximumQuantity
     * @return static
     */
    public function setMaximumQuantity(
        ?MaximumQuantity $maximumQuantity = null
    ): static {
        $this->maximumQuantity = $maximumQuantity;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMaximumQuantity(): static
    {
        $this->maximumQuantity = null;

        return $this;
    }

    /**
     * @return null|MinimumAmount
     */
    public function getMinimumAmount(): ?MinimumAmount
    {
        return $this->minimumAmount;
    }

    /**
     * @return MinimumAmount
     */
    public function getMinimumAmountWithCreate(): MinimumAmount
    {
        $this->minimumAmount ??= new MinimumAmount();

        return $this->minimumAmount;
    }

    /**
     * @param  null|MinimumAmount $minimumAmount
     * @return static
     */
    public function setMinimumAmount(
        ?MinimumAmount $minimumAmount = null
    ): static {
        $this->minimumAmount = $minimumAmount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMinimumAmount(): static
    {
        $this->minimumAmount = null;

        return $this;
    }

    /**
     * @return null|MaximumAmount
     */
    public function getMaximumAmount(): ?MaximumAmount
    {
        return $this->maximumAmount;
    }

    /**
     * @return MaximumAmount
     */
    public function getMaximumAmountWithCreate(): MaximumAmount
    {
        $this->maximumAmount ??= new MaximumAmount();

        return $this->maximumAmount;
    }

    /**
     * @param  null|MaximumAmount $maximumAmount
     * @return static
     */
    public function setMaximumAmount(
        ?MaximumAmount $maximumAmount = null
    ): static {
        $this->maximumAmount = $maximumAmount;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMaximumAmount(): static
    {
        $this->maximumAmount = null;

        return $this;
    }

    /**
     * @return null|array<MinimumImprovementBid>
     */
    public function getMinimumImprovementBid(): ?array
    {
        return $this->minimumImprovementBid;
    }

    /**
     * @param  null|array<MinimumImprovementBid> $minimumImprovementBid
     * @return static
     */
    public function setMinimumImprovementBid(
        ?array $minimumImprovementBid = null
    ): static {
        $this->minimumImprovementBid = $minimumImprovementBid;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMinimumImprovementBid(): static
    {
        $this->minimumImprovementBid = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearMinimumImprovementBid(): static
    {
        $this->minimumImprovementBid = [];

        return $this;
    }

    /**
     * @return null|MinimumImprovementBid
     */
    public function firstMinimumImprovementBid(): ?MinimumImprovementBid
    {
        $minimumImprovementBid = $this->minimumImprovementBid ?? [];
        $minimumImprovementBid = InvoiceSuiteArrayUtils::first($minimumImprovementBid);

        if (false === $minimumImprovementBid) {
            return null;
        }

        return $minimumImprovementBid;
    }

    /**
     * @return null|MinimumImprovementBid
     */
    public function lastMinimumImprovementBid(): ?MinimumImprovementBid
    {
        $minimumImprovementBid = $this->minimumImprovementBid ?? [];
        $minimumImprovementBid = InvoiceSuiteArrayUtils::last($minimumImprovementBid);

        if (false === $minimumImprovementBid) {
            return null;
        }

        return $minimumImprovementBid;
    }

    /**
     * @param  MinimumImprovementBid $minimumImprovementBid
     * @return static
     */
    public function addToMinimumImprovementBid(
        MinimumImprovementBid $minimumImprovementBid
    ): static {
        $this->minimumImprovementBid[] = $minimumImprovementBid;

        return $this;
    }

    /**
     * @return MinimumImprovementBid
     */
    public function addToMinimumImprovementBidWithCreate(): MinimumImprovementBid
    {
        $this->addToMinimumImprovementBid($minimumImprovementBid = new MinimumImprovementBid());

        return $minimumImprovementBid;
    }

    /**
     * @param  MinimumImprovementBid $minimumImprovementBid
     * @return static
     */
    public function addOnceToMinimumImprovementBid(
        MinimumImprovementBid $minimumImprovementBid
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->minimumImprovementBid)) {
            $this->minimumImprovementBid = [];
        }

        $this->minimumImprovementBid[0] = $minimumImprovementBid;

        return $this;
    }

    /**
     * @return MinimumImprovementBid
     */
    public function addOnceToMinimumImprovementBidWithCreate(): MinimumImprovementBid
    {
        if (!InvoiceSuiteArrayUtils::is($this->minimumImprovementBid)) {
            $this->minimumImprovementBid = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->minimumImprovementBid)) {
            $this->addOnceToMinimumImprovementBid(new MinimumImprovementBid());
        }

        return $this->minimumImprovementBid[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(MinimumImprovementBid): mixed $callback
     * @return static
     */
    public function forEachMinimumImprovementBid(
        callable $callback
    ): static {
        foreach ($this->minimumImprovementBid ?? [] as $minimumImprovementBid) {
            $callback($minimumImprovementBid);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(MinimumImprovementBid): mixed  $callback
     * @return array<array-key, MinimumImprovementBid>
     */
    public function filterMinimumImprovementBids(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->minimumImprovementBid ?? [], $callback);
    }

    /**
     * @return null|array<SubordinateAwardingCriterion>
     */
    public function getSubordinateAwardingCriterion(): ?array
    {
        return $this->subordinateAwardingCriterion;
    }

    /**
     * @param  null|array<SubordinateAwardingCriterion> $subordinateAwardingCriterion
     * @return static
     */
    public function setSubordinateAwardingCriterion(
        ?array $subordinateAwardingCriterion = null
    ): static {
        $this->subordinateAwardingCriterion = $subordinateAwardingCriterion;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetSubordinateAwardingCriterion(): static
    {
        $this->subordinateAwardingCriterion = null;

        return $this;
    }

    /**
     * @return static
     */
    public function clearSubordinateAwardingCriterion(): static
    {
        $this->subordinateAwardingCriterion = [];

        return $this;
    }

    /**
     * @return null|SubordinateAwardingCriterion
     */
    public function firstSubordinateAwardingCriterion(): ?SubordinateAwardingCriterion
    {
        $subordinateAwardingCriterion = $this->subordinateAwardingCriterion ?? [];
        $subordinateAwardingCriterion = InvoiceSuiteArrayUtils::first($subordinateAwardingCriterion);

        if (false === $subordinateAwardingCriterion) {
            return null;
        }

        return $subordinateAwardingCriterion;
    }

    /**
     * @return null|SubordinateAwardingCriterion
     */
    public function lastSubordinateAwardingCriterion(): ?SubordinateAwardingCriterion
    {
        $subordinateAwardingCriterion = $this->subordinateAwardingCriterion ?? [];
        $subordinateAwardingCriterion = InvoiceSuiteArrayUtils::last($subordinateAwardingCriterion);

        if (false === $subordinateAwardingCriterion) {
            return null;
        }

        return $subordinateAwardingCriterion;
    }

    /**
     * @param  SubordinateAwardingCriterion $subordinateAwardingCriterion
     * @return static
     */
    public function addToSubordinateAwardingCriterion(
        SubordinateAwardingCriterion $subordinateAwardingCriterion,
    ): static {
        $this->subordinateAwardingCriterion[] = $subordinateAwardingCriterion;

        return $this;
    }

    /**
     * @return SubordinateAwardingCriterion
     */
    public function addToSubordinateAwardingCriterionWithCreate(): SubordinateAwardingCriterion
    {
        $this->addToSubordinateAwardingCriterion($subordinateAwardingCriterion = new SubordinateAwardingCriterion());

        return $subordinateAwardingCriterion;
    }

    /**
     * @param  SubordinateAwardingCriterion $subordinateAwardingCriterion
     * @return static
     */
    public function addOnceToSubordinateAwardingCriterion(
        SubordinateAwardingCriterion $subordinateAwardingCriterion,
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->subordinateAwardingCriterion)) {
            $this->subordinateAwardingCriterion = [];
        }

        $this->subordinateAwardingCriterion[0] = $subordinateAwardingCriterion;

        return $this;
    }

    /**
     * @return SubordinateAwardingCriterion
     */
    public function addOnceToSubordinateAwardingCriterionWithCreate(): SubordinateAwardingCriterion
    {
        if (!InvoiceSuiteArrayUtils::is($this->subordinateAwardingCriterion)) {
            $this->subordinateAwardingCriterion = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->subordinateAwardingCriterion)) {
            $this->addOnceToSubordinateAwardingCriterion(new SubordinateAwardingCriterion());
        }

        return $this->subordinateAwardingCriterion[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(SubordinateAwardingCriterion): mixed $callback
     * @return static
     */
    public function forEachSubordinateAwardingCriterion(
        callable $callback
    ): static {
        foreach ($this->subordinateAwardingCriterion ?? [] as $subordinateAwardingCriterion) {
            $callback($subordinateAwardingCriterion);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(SubordinateAwardingCriterion): mixed  $callback
     * @return array<array-key, SubordinateAwardingCriterion>
     */
    public function filterSubordinateAwardingCriteria(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->subordinateAwardingCriterion ?? [], $callback);
    }
}
