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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AccountID;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL credit account aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class CreditAccountType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|AccountID
     */
    #[JMS\Accessor(getter: 'getAccountID', setter: 'setAccountID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('AccountID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\AccountID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $accountID;

    /**
     * @return null|AccountID
     */
    public function getAccountID(): ?AccountID
    {
        return $this->accountID;
    }

    /**
     * @return AccountID
     */
    public function getAccountIDWithCreate(): AccountID
    {
        $this->accountID ??= new AccountID();

        return $this->accountID;
    }

    /**
     * @param  null|AccountID $accountID
     * @return static
     */
    public function setAccountID(
        ?AccountID $accountID = null
    ): static {
        $this->accountID = $accountID;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAccountID(): static
    {
        $this->accountID = null;

        return $this;
    }
}
