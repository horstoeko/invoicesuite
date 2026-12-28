<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\utils;

use DateTime;
use DateTimeInterface;
use ValueError;

/**
 * class representing date/time utilities
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class InvoiceSuiteDateTimeUtils
{
    /**
     * Returns true if the given value is null otherwise false
     *
     * @param  null|DateTimeInterface $value
     * @return bool
     */
    public static function dateTimeIsNullOrEmpty(
        ?DateTimeInterface $value = null
    ): bool {
        return is_null($value);
    }

    /**
     * Check if all elements are null or empty
     * Tests if any datetime in $values is not null and has a value != ""
     *
     * @param  array<null|DateTimeInterface> $values
     * @return bool
     */
    public static function allIsNullOrEmpty(
        array $values
    ): bool {
        foreach ($values as $value) {
            if (!static::dateTimeIsNullOrEmpty($value)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Returns true if at least on element in values is null or empty
     *
     * @param  array<null|DateTimeInterface> $values
     * @return bool
     */
    public static function oneIsNullOrEmpty(
        array $values
    ): bool {
        foreach ($values as $value) {
            if (static::dateTimeIsNullOrEmpty($value)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Returns null if the given date/time is empty
     *
     * @param  null|DateTimeInterface $str
     * @return null|DateTimeInterface
     */
    public static function asNullWhenEmpty(
        ?DateTimeInterface $str
    ): ?DateTimeInterface {
        return static::dateTimeIsNullOrEmpty($str) ? null : $str;
    }

    /**
     * Converts a ZF/FX date string to a DateTime instance
     *
     * @param  null|string            $dateTimeString
     * @param  null|string            $format
     * @return null|DateTimeInterface
     *
     * @throws ValueError
     */
    public static function convertZfFxDateStringToDateTime(
        ?string $dateTimeString,
        ?string $format
    ): ?DateTimeInterface {
        if (InvoiceSuiteStringUtils::oneIsNullOrEmpty([$dateTimeString, $format])) {
            return null;
        }

        $dateTimeString = InvoiceSuiteStringUtils::trim((string) $dateTimeString);

        if ('102' === $format) {
            return DateTime::createFromFormat('Ymd', $dateTimeString);
        }

        if ('101' === $format) {
            return DateTime::createFromFormat('ymd', $dateTimeString);
        }

        if ('201' === $format) {
            return DateTime::createFromFormat('ymdHi', $dateTimeString);
        }

        if ('202' === $format) {
            return DateTime::createFromFormat('ymdHis', $dateTimeString);
        }

        if ('203' === $format) {
            return DateTime::createFromFormat('YmdHi', $dateTimeString);
        }

        if ('204' === $format) {
            return DateTime::createFromFormat('YmdHis', $dateTimeString);
        }

        if ('610' === $format) {
            return DateTime::createFromFormat('!Ym', $dateTimeString)->modify('first day of')->modify('midnight');
        }

        return null;
    }
}
