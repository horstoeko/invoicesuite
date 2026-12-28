<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\fatturapa\models\Enum;

/**
 * Withholding tax type codes for FatturaPA.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
enum TipoRitenuta: string
{
    case RT01 = 'RT01';
    case RT02 = 'RT02';
    case RT03 = 'RT03';
    case RT04 = 'RT04';
    case RT05 = 'RT05';
    case RT06 = 'RT06';
}
