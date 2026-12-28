<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\peppol\models\udt;

use horstoeko\invoicesuite\documents\providers\peppol\models\cct\AmountType as AmountTypeBase;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * UBL unqualified data type for amount values.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class AmountType extends AmountTypeBase
{
    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getCurrencyID', setter: 'setCurrencyID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('currencyID')]
    #[JMS\Type('string')]
    #[JMS\XmlAttribute]
    private $currencyID;

    /**
     * @return null|string
     */
    public function getCurrencyID(): ?string
    {
        return $this->currencyID;
    }

    /**
     * @param  null|string $currencyID
     * @return static
     */
    public function setCurrencyID(
        ?string $currencyID = null
    ): static {
        $this->currencyID = InvoiceSuiteStringUtils::asNullWhenEmpty($currencyID);

        return $this;
    }

    /**
     * @return static
     */
    public function unsetCurrencyID(): static
    {
        $this->currencyID = null;

        return $this;
    }
}
