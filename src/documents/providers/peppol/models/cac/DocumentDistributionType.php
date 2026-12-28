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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MaximumCopiesNumeric;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PrintQualifier;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL document distribution aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class DocumentDistributionType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|PrintQualifier
     */
    #[JMS\Accessor(getter: 'getPrintQualifier', setter: 'setPrintQualifier')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('PrintQualifier')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\PrintQualifier')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $printQualifier;

    /**
     * @var null|MaximumCopiesNumeric
     */
    #[JMS\Accessor(getter: 'getMaximumCopiesNumeric', setter: 'setMaximumCopiesNumeric')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('MaximumCopiesNumeric')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\MaximumCopiesNumeric')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $maximumCopiesNumeric;

    /**
     * @var null|Party
     */
    #[JMS\Accessor(getter: 'getParty', setter: 'setParty')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Party')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\Party')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $party;

    /**
     * @return null|PrintQualifier
     */
    public function getPrintQualifier(): ?PrintQualifier
    {
        return $this->printQualifier;
    }

    /**
     * @return PrintQualifier
     */
    public function getPrintQualifierWithCreate(): PrintQualifier
    {
        $this->printQualifier ??= new PrintQualifier();

        return $this->printQualifier;
    }

    /**
     * @param  null|PrintQualifier $printQualifier
     * @return static
     */
    public function setPrintQualifier(
        ?PrintQualifier $printQualifier = null
    ): static {
        $this->printQualifier = $printQualifier;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPrintQualifier(): static
    {
        $this->printQualifier = null;

        return $this;
    }

    /**
     * @return null|MaximumCopiesNumeric
     */
    public function getMaximumCopiesNumeric(): ?MaximumCopiesNumeric
    {
        return $this->maximumCopiesNumeric;
    }

    /**
     * @return MaximumCopiesNumeric
     */
    public function getMaximumCopiesNumericWithCreate(): MaximumCopiesNumeric
    {
        $this->maximumCopiesNumeric ??= new MaximumCopiesNumeric();

        return $this->maximumCopiesNumeric;
    }

    /**
     * @param  null|MaximumCopiesNumeric $maximumCopiesNumeric
     * @return static
     */
    public function setMaximumCopiesNumeric(
        ?MaximumCopiesNumeric $maximumCopiesNumeric = null
    ): static {
        $this->maximumCopiesNumeric = $maximumCopiesNumeric;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetMaximumCopiesNumeric(): static
    {
        $this->maximumCopiesNumeric = null;

        return $this;
    }

    /**
     * @return null|Party
     */
    public function getParty(): ?Party
    {
        return $this->party;
    }

    /**
     * @return Party
     */
    public function getPartyWithCreate(): Party
    {
        $this->party ??= new Party();

        return $this->party;
    }

    /**
     * @param  null|Party $party
     * @return static
     */
    public function setParty(
        ?Party $party = null
    ): static {
        $this->party = $party;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetParty(): static
    {
        $this->party = null;

        return $this;
    }
}
