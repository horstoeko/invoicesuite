<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\concerns;

use DateTimeInterface;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteDateTimeUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteFloatUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;

/**
 * Trait representing conditional fluent calls
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
trait HandlesConditionalFluentCalls
{
    /**
     * Execute a callback if the condition is satisfied
     *
     * @param  bool                    $condition
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function when(
        bool $condition,
        callable $callback
    ): static {
        if ($condition) {
            $callback($this);
        }

        return $this;
    }

    /**
     * Execute a callback if the string is null or empty
     *
     * @param  null|string             $str
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function whenStringIsNullOrEmpty(
        ?string $str,
        callable $callback
    ): static {
        return $this->when(InvoiceSuiteStringUtils::stringIsNullOrEmpty($str), $callback);
    }

    /**
     * Execute a callback if the string is not null or empty
     *
     * @param  null|string             $str
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function whenNotStringIsNullOrEmpty(
        ?string $str,
        callable $callback
    ): static {
        return $this->when(!InvoiceSuiteStringUtils::stringIsNullOrEmpty($str), $callback);
    }

    /**
     * Execute a callback if all strings are null or empty
     *
     * @param  array<null|string>      $values
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function whenAllStringsAreNullOrEmpty(
        array $values,
        callable $callback
    ): static {
        return $this->when(InvoiceSuiteStringUtils::allIsNullOrEmpty($values), $callback);
    }

    /**
     * Execute a callback if at least one string is not null or empty
     *
     * @param  array<null|string>      $values
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function whenNotAllStringsAreNullOrEmpty(
        array $values,
        callable $callback
    ): static {
        return $this->when(!InvoiceSuiteStringUtils::allIsNullOrEmpty($values), $callback);
    }

    /**
     * Execute a callback if at least one string is null or empty
     *
     * @param  array<null|string>      $values
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function whenOneStringIsNullOrEmpty(
        array $values,
        callable $callback
    ): static {
        return $this->when(InvoiceSuiteStringUtils::oneIsNullOrEmpty($values), $callback);
    }

    /**
     * Execute a callback if none of the strings are null or empty
     *
     * @param  array<null|string>      $values
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function whenNotOneStringIsNullOrEmpty(
        array $values,
        callable $callback
    ): static {
        return $this->when(!InvoiceSuiteStringUtils::oneIsNullOrEmpty($values), $callback);
    }

    /**
     * Execute a callback if the date/time value is null or empty
     *
     * @param  null|DateTimeInterface  $value
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function whenDateTimeIsNullOrEmpty(
        ?DateTimeInterface $value,
        callable $callback
    ): static {
        return $this->when(InvoiceSuiteDateTimeUtils::dateTimeIsNullOrEmpty($value), $callback);
    }

    /**
     * Execute a callback if the date/time value is not null or empty
     *
     * @param  null|DateTimeInterface  $value
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function whenNotDateTimeIsNullOrEmpty(
        ?DateTimeInterface $value,
        callable $callback
    ): static {
        return $this->when(!InvoiceSuiteDateTimeUtils::dateTimeIsNullOrEmpty($value), $callback);
    }

    /**
     * Execute a callback if all date/time values are null or empty
     *
     * @param  array<null|DateTimeInterface> $values
     * @param  callable(static): mixed       $callback
     * @return static
     */
    public function whenAllDateTimesAreNullOrEmpty(
        array $values,
        callable $callback
    ): static {
        return $this->when(InvoiceSuiteDateTimeUtils::allIsNullOrEmpty($values), $callback);
    }

    /**
     * Execute a callback if at least one date/time value is not null or empty
     *
     * @param  array<null|DateTimeInterface> $values
     * @param  callable(static): mixed       $callback
     * @return static
     */
    public function whenNotAllDateTimesAreNullOrEmpty(
        array $values,
        callable $callback
    ): static {
        return $this->when(!InvoiceSuiteDateTimeUtils::allIsNullOrEmpty($values), $callback);
    }

    /**
     * Execute a callback if at least one date/time value is null or empty
     *
     * @param  array<null|DateTimeInterface> $values
     * @param  callable(static): mixed       $callback
     * @return static
     */
    public function whenOneDateTimeIsNullOrEmpty(
        array $values,
        callable $callback
    ): static {
        return $this->when(InvoiceSuiteDateTimeUtils::oneIsNullOrEmpty($values), $callback);
    }

    /**
     * Execute a callback if none of the date/time values are null or empty
     *
     * @param  array<null|DateTimeInterface> $values
     * @param  callable(static): mixed       $callback
     * @return static
     */
    public function whenNotOneDateTimeIsNullOrEmpty(
        array $values,
        callable $callback
    ): static {
        return $this->when(!InvoiceSuiteDateTimeUtils::oneIsNullOrEmpty($values), $callback);
    }

    /**
     * Execute a callback if the float value is null or empty
     *
     * @param  null|float              $value
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function whenFloatIsNullOrEmpty(
        ?float $value,
        callable $callback
    ): static {
        return $this->when(InvoiceSuiteFloatUtils::floatIsNullOrEmpty($value), $callback);
    }

    /**
     * Execute a callback if the float value is not null or empty
     *
     * @param  null|float              $value
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function whenNotFloatIsNullOrEmpty(
        ?float $value,
        callable $callback
    ): static {
        return $this->when(!InvoiceSuiteFloatUtils::floatIsNullOrEmpty($value), $callback);
    }

    /**
     * Execute a callback if all float values are null or empty
     *
     * @param  array<null|float>       $values
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function whenAllFloatsAreNullOrEmpty(
        array $values,
        callable $callback
    ): static {
        return $this->when(InvoiceSuiteFloatUtils::allIsNullOrEmpty($values), $callback);
    }

    /**
     * Execute a callback if at least one float value is not null or empty
     *
     * @param  array<null|float>       $values
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function whenNotAllFloatsAreNullOrEmpty(
        array $values,
        callable $callback
    ): static {
        return $this->when(!InvoiceSuiteFloatUtils::allIsNullOrEmpty($values), $callback);
    }

    /**
     * Execute a callback if at least one float value is null or empty
     *
     * @param  array<null|float>       $values
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function whenOneFloatIsNullOrEmpty(
        array $values,
        callable $callback
    ): static {
        return $this->when(InvoiceSuiteFloatUtils::oneIsNullOrEmpty($values), $callback);
    }

    /**
     * Execute a callback if none of the float values are null or empty
     *
     * @param  array<null|float>       $values
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function whenNotOneFloatIsNullOrEmpty(
        array $values,
        callable $callback
    ): static {
        return $this->when(!InvoiceSuiteFloatUtils::oneIsNullOrEmpty($values), $callback);
    }

    /**
     * Execute a callback if the array is null or empty
     *
     * @param  null|array<mixed>       $array
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function whenArrayIsNullOrEmpty(
        ?array $array,
        callable $callback
    ): static {
        return $this->when(is_null($array) || InvoiceSuiteArrayUtils::empty($array), $callback);
    }

    /**
     * Execute a callback if the array is neither null nor empty
     *
     * @param  null|array<mixed>       $array
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function whenNotArrayIsNullOrEmpty(
        ?array $array,
        callable $callback
    ): static {
        return $this->when(!is_null($array) && !InvoiceSuiteArrayUtils::empty($array), $callback);
    }

    /**
     * Execute a callback if the value is null
     *
     * @param  mixed                   $value
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function whenNull(
        mixed $value,
        callable $callback
    ): static {
        return $this->when(is_null($value), $callback);
    }

    /**
     * Execute a callback if the value is not null
     *
     * @param  mixed                   $value
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function whenNotNull(
        mixed $value,
        callable $callback
    ): static {
        return $this->when(!is_null($value), $callback);
    }
}
