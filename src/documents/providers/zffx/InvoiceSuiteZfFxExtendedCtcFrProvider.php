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
 * Document format provider for the ZUGFeRD and Factur-X EXTENDED-CTC-FR profile.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class InvoiceSuiteZfFxExtendedCtcFrProvider extends InvoiceSuiteZfFxExtendedProvider
{
    /**
     * {@inheritDoc}
     */
    public function getUniqueId(): string
    {
        return 'zffxextendedctcfr';
    }

    /**
     * {@inheritDoc}
     */
    public function getDescription(): string
    {
        return 'The EXTENDED-CTC-FR profile is the French extension of EN 16931. In CII and Factur-X it is implemented '
            . 'as a subset of the Factur-X EXTENDED profile with additional French business rules.';
    }

    /**
     * {@inheritDoc}
     */
    public function getParameters(): array
    {
        $parameters = parent::getParameters();

        $parameters['ContextParameter'] = 'urn:cen.eu:en16931:2017#conformant#urn.cpro.gouv.fr:1p0:extended-ctc-fr';
        $parameters['AlternativeContextParameters'] = [];
        $parameters['BusinessProcess'] = '';

        return $parameters;
    }
}
