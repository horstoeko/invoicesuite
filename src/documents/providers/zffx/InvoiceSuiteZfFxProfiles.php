<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\zffx;

/**
 * Enumeration of supported ZUGFeRD and Factur-X profiles.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
enum InvoiceSuiteZfFxProfiles: int
{
    /**
     * MINIMUM Profile
     */
    case MINIMUM = 0;

    /**
     * BASICWL Profile
     */
    case BASICWL = 1;

    /**
     * BASIC Profile
     */
    case BASIC = 2;

    /**
     * EN16931 (COMFORT) Profile
     */
    case EN16931 = 3;

    /**
     * EXTENDED Profile
     */
    case EXTENDED = 4;

    /**
     * Get caption for the specified profile
     *
     * @return string
     */
    final public function getCaption(): string
    {
        return match ($this) {
            InvoiceSuiteZfFxProfiles::MINIMUM => 'MINIMUM',
            InvoiceSuiteZfFxProfiles::BASICWL => 'BASIC WL',
            InvoiceSuiteZfFxProfiles::BASIC => 'BASIC',
            InvoiceSuiteZfFxProfiles::EN16931 => 'EN16931 (COMFORT)',
            InvoiceSuiteZfFxProfiles::EXTENDED => 'EXTENDED',
        };
    }

    /**
     * Returns the guard name for the specific profile
     *
     * @return string
     */
    final public function getGuard(): string
    {
        return match ($this) {
            InvoiceSuiteZfFxProfiles::MINIMUM => 'supportsAtLeastMinimum',
            InvoiceSuiteZfFxProfiles::BASICWL => 'supportsAtLeastBasicWl',
            InvoiceSuiteZfFxProfiles::BASIC => 'supportsAtLeastBasic',
            InvoiceSuiteZfFxProfiles::EN16931 => 'supportsAtLeastEn16931',
            InvoiceSuiteZfFxProfiles::EXTENDED => 'supportsAtLeastExtended',
        };
    }

    /**
     * Returns the guard name for the specific profile
     *
     * @return string
     */
    final public function getGuardNegative(): string
    {
        return match ($this) {
            InvoiceSuiteZfFxProfiles::MINIMUM => 'supportsNotAtLeastMinimum',
            InvoiceSuiteZfFxProfiles::BASICWL => 'supportsNotAtLeastBasicWl',
            InvoiceSuiteZfFxProfiles::BASIC => 'supportsNotAtLeastBasic',
            InvoiceSuiteZfFxProfiles::EN16931 => 'supportsNotAtLeastEn16931',
            InvoiceSuiteZfFxProfiles::EXTENDED => 'supportsNotAtLeastExtended',
        };
    }
}
