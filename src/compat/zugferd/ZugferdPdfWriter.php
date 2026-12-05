<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\zugferd;

use horstoeko\invoicesuite\pdfs\zffx\InvoiceSuiteZffxPdfWriter;

/**
 * Legacy-class representing some tools for PDF generation
 *
 * @category Zugferd
 * @author   D. Erling <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class ZugferdPdfWriter extends InvoiceSuiteZffxPdfWriter
{
    /**
     * Set the status of the deterministic mode. This mode should only be used
     * for testing purposes
     *
     * @param  bool $deterministicModeEnabled
     * @return void
     */
    public function setDeterministicModeEnabled(bool $deterministicModeEnabled): void
    {
        $this->setDeterministicMode($deterministicModeEnabled);
    }
}
