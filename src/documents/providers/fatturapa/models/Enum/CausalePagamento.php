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
 * Payment reason codes for withholding tax for FatturaPA.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
enum CausalePagamento: string
{
    case A = 'A';
    case B = 'B';
    case C = 'C';
    case D = 'D';
    case E = 'E';
    case G = 'G';
    case H = 'H';
    case I = 'I';
    case L = 'L';
    case M = 'M';
    case N = 'N';
    case O = 'O';
    case P = 'P';
    case Q = 'Q';
    case R = 'R';
    case S = 'S';
    case T = 'T';
    case U = 'U';
    case V = 'V';
    case W = 'W';
    case X = 'X';
    case Y = 'Y';
    case Z = 'Z';
    case L1 = 'L1';
    case M1 = 'M1';
    case M2 = 'M2';
    case O1 = 'O1';
    case V1 = 'V1';
    case ZO = 'ZO';
}
