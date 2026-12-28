<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\dto;

use DateTimeInterface;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;
use JMS\Serializer\Annotation as JMS;
use JsonSerializable;

/**
 * DTO for payment terms, due date, discounts and penalties.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class InvoiceSuitePaymentTermDTO implements JsonSerializable
{
    /**
     * The text description of the payment terms
     *
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getDescription', setter: 'setDescription')]
    #[JMS\SerializedName('description')]
    #[JMS\Type('string')]
    protected ?string $description = null;

    /**
     * The date by which payment is due
     *
     * @var null|DateTimeInterface
     */
    #[JMS\Accessor(getter: 'getDueDate', setter: 'setDueDate')]
    #[JMS\SerializedName('dueDate')]
    #[JMS\Type('DateTimeInterface<\'Y-m-d\TH:i:s.uP\'>')]
    protected ?DateTimeInterface $dueDate = null;

    /**
     * The payment discounts
     *
     * @var array<InvoiceSuitePaymentTermDiscountDTO>
     */
    #[JMS\Accessor(getter: 'getDiscountTerms', setter: 'setDiscountTerms')]
    #[JMS\SerializedName('discountTerms')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\dto\InvoiceSuitePaymentTermDiscountDTO>')]
    protected array $discountTerms = [];

    /**
     * The payment penalties
     *
     * @var array<InvoiceSuitePaymentTermPenaltyDTO>
     */
    #[JMS\Accessor(getter: 'getPenaltyTerms', setter: 'setPenaltyTerms')]
    #[JMS\SerializedName('penaltyTerms')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\dto\InvoiceSuitePaymentTermPenaltyDTO>')]
    protected array $penaltyTerms = [];

    /**
     * The mandate reference
     *
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getMandate', setter: 'setMandate')]
    #[JMS\SerializedName('mandate')]
    #[JMS\Type('string')]
    protected ?string $mandate = null;

    /**
     * Constructor
     *
     * @param null|string                               $description   The text description of the payment terms
     * @param null|DateTimeInterface                    $dueDate       The date by which payment is due
     * @param array<InvoiceSuitePaymentTermDiscountDTO> $discountTerms The payment discounts
     * @param array<InvoiceSuitePaymentTermPenaltyDTO>  $penaltyTerms  The payment penalties
     * @param null|string                               $mandate       The mandate reference
     */
    public function __construct(
        ?string $description = null,
        ?DateTimeInterface $dueDate = null,
        array $discountTerms = [],
        array $penaltyTerms = [],
        ?string $mandate = null
    ) {
        $this->setDescription($description);
        $this->setDueDate($dueDate);
        $this->setDiscountTerms($discountTerms);
        $this->setPenaltyTerms($penaltyTerms);
        $this->setMandate($mandate);
    }

    /**
     * Specify data which should be serialized to JSON
     *
     * @return mixed
     */
    public function jsonSerialize(): mixed
    {
        return get_object_vars($this);
    }

    /**
     * Returns the text description of the payment terms
     *
     * @return null|string
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * Sets the text description of the payment terms
     *
     * @param  null|string $description The text description of the payment terms
     * @return static
     */
    public function setDescription(
        ?string $description
    ): static {
        $this->description = InvoiceSuiteStringUtils::asNullWhenEmpty($description);

        return $this;
    }

    /**
     * Returns the date by which payment is due
     *
     * @return null|DateTimeInterface
     */
    public function getDueDate(): ?DateTimeInterface
    {
        return $this->dueDate;
    }

    /**
     * Sets the date by which payment is due
     *
     * @param  null|DateTimeInterface $dueDate The date by which payment is due
     * @return static
     */
    public function setDueDate(
        ?DateTimeInterface $dueDate
    ): static {
        $this->dueDate = $dueDate;

        return $this;
    }

    /**
     * Returns the payment discounts
     *
     * @return array<InvoiceSuitePaymentTermDiscountDTO>
     */
    public function getDiscountTerms(): array
    {
        return $this->discountTerms;
    }

    /**
     * Sets the payment discounts
     *
     * @param  array<InvoiceSuitePaymentTermDiscountDTO> $discountTerms The payment discounts
     * @return static
     */
    public function setDiscountTerms(
        array $discountTerms
    ): static {
        foreach ($discountTerms as $discountTermsItem) {
            $this->addDiscountTerm($discountTermsItem);
        }

        return $this;
    }

    /**
     * Add single The payment discounts
     *
     * @param  InvoiceSuitePaymentTermDiscountDTO $discountTerm The payment discounts
     * @return static
     */
    public function addDiscountTerm(
        ?InvoiceSuitePaymentTermDiscountDTO $discountTerm
    ): static {
        if (is_null($discountTerm)) {
            return $this;
        }

        $this->discountTerms[] = $discountTerm;

        return $this;
    }

    /**
     * Get first The payment discounts
     *
     * @param  callable      $callback     Callback to execute if an item was found
     * @param  null|callable $callbackElse Callback to execute if no item was found
     * @return static
     */
    public function firstDiscountTerm(
        callable $callback,
        ?callable $callbackElse = null
    ): static {
        if (($discountTerm = InvoiceSuiteArrayUtils::first($this->discountTerms)) !== false) {
            $callback($discountTerm);
        } elseif (!is_null($callbackElse)) {
            $callbackElse();
        }

        return $this;
    }

    /**
     * Get next The payment discounts
     *
     * @param  callable      $callback     Callback to execute if an item was found
     * @param  null|callable $callbackElse Callback to execute if no item was found
     * @return static
     */
    public function nextDiscountTerm(
        callable $callback,
        ?callable $callbackElse = null
    ): static {
        if (($discountTerm = InvoiceSuiteArrayUtils::next($this->discountTerms)) !== false) {
            $callback($discountTerm);
        } elseif (!is_null($callbackElse)) {
            $callbackElse();
        }

        return $this;
    }

    /**
     * Get previous The payment discounts
     *
     * @param  callable      $callback     Callback to execute if an item was found
     * @param  null|callable $callbackElse Callback to execute if no item was found
     * @return static
     */
    public function previousDiscountTerm(
        callable $callback,
        ?callable $callbackElse = null
    ): static {
        if (($discountTerm = InvoiceSuiteArrayUtils::previous($this->discountTerms)) !== false) {
            $callback($discountTerm);
        } elseif (!is_null($callbackElse)) {
            $callbackElse();
        }

        return $this;
    }

    /**
     * Get last The payment discounts
     *
     * @param  callable      $callback     Callback to execute if an item was found
     * @param  null|callable $callbackElse Callback to execute if no item was found
     * @return static
     */
    public function lastDiscountTerm(
        callable $callback,
        ?callable $callbackElse = null
    ): static {
        if (($discountTerm = InvoiceSuiteArrayUtils::last($this->discountTerms)) !== false) {
            $callback($discountTerm);
        } elseif (!is_null($callbackElse)) {
            $callbackElse();
        }

        return $this;
    }

    /**
     * Loop over The payment discounts and execute callback
     *
     * @param  callable      $callback     Callback to execute for each item
     * @param  null|callable $callbackElse Callback to execute if no item was found
     * @param  null|int      $limit        Maximum number of loops
     * @return static
     */
    public function forEachDiscountTerm(
        callable $callback,
        ?callable $callbackElse = null,
        ?int $limit = null
    ): static {
        $count = 0;

        foreach ($this->discountTerms as $discountTerm) {
            if (null !== $limit && $count >= $limit) {
                break;
            }

            ++$count;

            $callback($discountTerm);
        }

        if (0 === $count && !is_null($callbackElse)) {
            $callbackElse();
        }

        return $this;
    }

    /**
     * Loop over The payment discounts and execute callback
     *
     * @param  bool          $foreachCondition If this is true all items will be retrieved, otherwise the first item is retrieved
     * @param  callable      $callback         Callback to execute for each item
     * @param  null|callable $callbackElse     Callback to execute if no item was found
     * @param  null|int      $limit            Maximum number of loops
     * @return static
     */
    public function forEachOrFirstDiscountTerm(
        bool $foreachCondition,
        callable $callback,
        ?callable $callbackElse = null,
        ?int $limit = null
    ): static {
        if (!$foreachCondition) {
            return $this->firstDiscountTerm($callback, $callbackElse);
        }

        $count = 0;

        foreach ($this->discountTerms as $discountTerm) {
            if (null !== $limit && $count >= $limit) {
                break;
            }

            ++$count;

            $callback($discountTerm);
        }

        if (0 === $count && !is_null($callbackElse)) {
            $callbackElse();
        }

        return $this;
    }

    /**
     * Filter The payment discounts
     *
     * @param  callable                                  $callback Callback to execute filtering for each item
     * @return array<InvoiceSuitePaymentTermDiscountDTO>
     */
    public function filterDiscountTerm(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->discountTerms, $callback);
    }

    /**
     * Get first The payment discounts from filtered result
     *
     * @param  callable      $filterCallback Callback for filtering
     * @param  callable      $callback       Callback to execute if an item was found
     * @param  null|callable $callbackElse   Callback to execute if no item was found
     * @return static
     */
    public function filterFirstDiscountTerm(
        callable $filterCallback,
        callable $callback,
        ?callable $callbackElse = null
    ): static {
        $filteredDiscountTerm = $this->filterDiscountTerm($filterCallback);

        if (!InvoiceSuiteArrayUtils::empty($filteredDiscountTerm)) {
            $discountTerm = InvoiceSuiteArrayUtils::first($filteredDiscountTerm);
            $callback($discountTerm);
        } elseif (!is_null($callbackElse)) {
            $callbackElse();
        }

        return $this;
    }

    /**
     * Get last The payment discounts from filtered result
     *
     * @param  callable      $filterCallback Callback for filtering
     * @param  callable      $callback       Callback to execute if an item was found
     * @param  null|callable $callbackElse   Callback to execute if no item was found
     * @return static
     */
    public function filterLastDiscountTerm(
        callable $filterCallback,
        callable $callback,
        ?callable $callbackElse = null
    ): static {
        $filteredDiscountTerm = $this->filterDiscountTerm($filterCallback);

        if (!InvoiceSuiteArrayUtils::empty($filteredDiscountTerm)) {
            $discountTerm = InvoiceSuiteArrayUtils::last($filteredDiscountTerm);
            $callback($discountTerm);
        } elseif (!is_null($callbackElse)) {
            $callbackElse();
        }

        return $this;
    }

    /**
     * Returns the payment penalties
     *
     * @return array<InvoiceSuitePaymentTermPenaltyDTO>
     */
    public function getPenaltyTerms(): array
    {
        return $this->penaltyTerms;
    }

    /**
     * Sets the payment penalties
     *
     * @param  array<InvoiceSuitePaymentTermPenaltyDTO> $penaltyTerms The payment penalties
     * @return static
     */
    public function setPenaltyTerms(
        array $penaltyTerms
    ): static {
        foreach ($penaltyTerms as $penaltyTermsItem) {
            $this->addPenaltyTerm($penaltyTermsItem);
        }

        return $this;
    }

    /**
     * Add single The payment penalties
     *
     * @param  InvoiceSuitePaymentTermPenaltyDTO $penaltyTerm The payment penalties
     * @return static
     */
    public function addPenaltyTerm(
        ?InvoiceSuitePaymentTermPenaltyDTO $penaltyTerm
    ): static {
        if (is_null($penaltyTerm)) {
            return $this;
        }

        $this->penaltyTerms[] = $penaltyTerm;

        return $this;
    }

    /**
     * Get first The payment penalties
     *
     * @param  callable      $callback     Callback to execute if an item was found
     * @param  null|callable $callbackElse Callback to execute if no item was found
     * @return static
     */
    public function firstPenaltyTerm(
        callable $callback,
        ?callable $callbackElse = null
    ): static {
        if (($penaltyTerm = InvoiceSuiteArrayUtils::first($this->penaltyTerms)) !== false) {
            $callback($penaltyTerm);
        } elseif (!is_null($callbackElse)) {
            $callbackElse();
        }

        return $this;
    }

    /**
     * Get next The payment penalties
     *
     * @param  callable      $callback     Callback to execute if an item was found
     * @param  null|callable $callbackElse Callback to execute if no item was found
     * @return static
     */
    public function nextPenaltyTerm(
        callable $callback,
        ?callable $callbackElse = null
    ): static {
        if (($penaltyTerm = InvoiceSuiteArrayUtils::next($this->penaltyTerms)) !== false) {
            $callback($penaltyTerm);
        } elseif (!is_null($callbackElse)) {
            $callbackElse();
        }

        return $this;
    }

    /**
     * Get previous The payment penalties
     *
     * @param  callable      $callback     Callback to execute if an item was found
     * @param  null|callable $callbackElse Callback to execute if no item was found
     * @return static
     */
    public function previousPenaltyTerm(
        callable $callback,
        ?callable $callbackElse = null
    ): static {
        if (($penaltyTerm = InvoiceSuiteArrayUtils::previous($this->penaltyTerms)) !== false) {
            $callback($penaltyTerm);
        } elseif (!is_null($callbackElse)) {
            $callbackElse();
        }

        return $this;
    }

    /**
     * Get last The payment penalties
     *
     * @param  callable      $callback     Callback to execute if an item was found
     * @param  null|callable $callbackElse Callback to execute if no item was found
     * @return static
     */
    public function lastPenaltyTerm(
        callable $callback,
        ?callable $callbackElse = null
    ): static {
        if (($penaltyTerm = InvoiceSuiteArrayUtils::last($this->penaltyTerms)) !== false) {
            $callback($penaltyTerm);
        } elseif (!is_null($callbackElse)) {
            $callbackElse();
        }

        return $this;
    }

    /**
     * Loop over The payment penalties and execute callback
     *
     * @param  callable      $callback     Callback to execute for each item
     * @param  null|callable $callbackElse Callback to execute if no item was found
     * @param  null|int      $limit        Maximum number of loops
     * @return static
     */
    public function forEachPenaltyTerm(
        callable $callback,
        ?callable $callbackElse = null,
        ?int $limit = null
    ): static {
        $count = 0;

        foreach ($this->penaltyTerms as $penaltyTerm) {
            if (null !== $limit && $count >= $limit) {
                break;
            }

            ++$count;

            $callback($penaltyTerm);
        }

        if (0 === $count && !is_null($callbackElse)) {
            $callbackElse();
        }

        return $this;
    }

    /**
     * Loop over The payment penalties and execute callback
     *
     * @param  bool          $foreachCondition If this is true all items will be retrieved, otherwise the first item is retrieved
     * @param  callable      $callback         Callback to execute for each item
     * @param  null|callable $callbackElse     Callback to execute if no item was found
     * @param  null|int      $limit            Maximum number of loops
     * @return static
     */
    public function forEachOrFirstPenaltyTerm(
        bool $foreachCondition,
        callable $callback,
        ?callable $callbackElse = null,
        ?int $limit = null
    ): static {
        if (!$foreachCondition) {
            return $this->firstPenaltyTerm($callback, $callbackElse);
        }

        $count = 0;

        foreach ($this->penaltyTerms as $penaltyTerm) {
            if (null !== $limit && $count >= $limit) {
                break;
            }

            ++$count;

            $callback($penaltyTerm);
        }

        if (0 === $count && !is_null($callbackElse)) {
            $callbackElse();
        }

        return $this;
    }

    /**
     * Filter The payment penalties
     *
     * @param  callable                                 $callback Callback to execute filtering for each item
     * @return array<InvoiceSuitePaymentTermPenaltyDTO>
     */
    public function filterPenaltyTerm(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->penaltyTerms, $callback);
    }

    /**
     * Get first The payment penalties from filtered result
     *
     * @param  callable      $filterCallback Callback for filtering
     * @param  callable      $callback       Callback to execute if an item was found
     * @param  null|callable $callbackElse   Callback to execute if no item was found
     * @return static
     */
    public function filterFirstPenaltyTerm(
        callable $filterCallback,
        callable $callback,
        ?callable $callbackElse = null
    ): static {
        $filteredPenaltyTerm = $this->filterPenaltyTerm($filterCallback);

        if (!InvoiceSuiteArrayUtils::empty($filteredPenaltyTerm)) {
            $penaltyTerm = InvoiceSuiteArrayUtils::first($filteredPenaltyTerm);
            $callback($penaltyTerm);
        } elseif (!is_null($callbackElse)) {
            $callbackElse();
        }

        return $this;
    }

    /**
     * Get last The payment penalties from filtered result
     *
     * @param  callable      $filterCallback Callback for filtering
     * @param  callable      $callback       Callback to execute if an item was found
     * @param  null|callable $callbackElse   Callback to execute if no item was found
     * @return static
     */
    public function filterLastPenaltyTerm(
        callable $filterCallback,
        callable $callback,
        ?callable $callbackElse = null
    ): static {
        $filteredPenaltyTerm = $this->filterPenaltyTerm($filterCallback);

        if (!InvoiceSuiteArrayUtils::empty($filteredPenaltyTerm)) {
            $penaltyTerm = InvoiceSuiteArrayUtils::last($filteredPenaltyTerm);
            $callback($penaltyTerm);
        } elseif (!is_null($callbackElse)) {
            $callbackElse();
        }

        return $this;
    }

    /**
     * Returns the mandate reference
     *
     * @return null|string
     */
    public function getMandate(): ?string
    {
        return $this->mandate;
    }

    /**
     * Sets the mandate reference
     *
     * @param  null|string $mandate The mandate reference
     * @return static
     */
    public function setMandate(
        ?string $mandate
    ): static {
        $this->mandate = InvoiceSuiteStringUtils::asNullWhenEmpty($mandate);

        return $this;
    }
}
