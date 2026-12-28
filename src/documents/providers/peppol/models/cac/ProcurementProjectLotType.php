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
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ID;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL procurement project lot aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class ProcurementProjectLotType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|ID
     */
    #[JMS\Accessor(getter: 'getID', setter: 'setID')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ID')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\ID')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $iD;

    /**
     * @var null|TenderingTerms
     */
    #[JMS\Accessor(getter: 'getTenderingTerms', setter: 'setTenderingTerms')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('TenderingTerms')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\TenderingTerms')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $tenderingTerms;

    /**
     * @var null|ProcurementProject
     */
    #[JMS\Accessor(getter: 'getProcurementProject', setter: 'setProcurementProject')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('ProcurementProject')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cac\ProcurementProject')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2')]
    private $procurementProject;

    /**
     * @return null|ID
     */
    public function getID(): ?ID
    {
        return $this->iD;
    }

    /**
     * @return ID
     */
    public function getIDWithCreate(): ID
    {
        $this->iD ??= new ID();

        return $this->iD;
    }

    /**
     * @param  null|ID $iD
     * @return static
     */
    public function setID(
        ?ID $iD = null
    ): static {
        $this->iD = $iD;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetID(): static
    {
        $this->iD = null;

        return $this;
    }

    /**
     * @return null|TenderingTerms
     */
    public function getTenderingTerms(): ?TenderingTerms
    {
        return $this->tenderingTerms;
    }

    /**
     * @return TenderingTerms
     */
    public function getTenderingTermsWithCreate(): TenderingTerms
    {
        $this->tenderingTerms ??= new TenderingTerms();

        return $this->tenderingTerms;
    }

    /**
     * @param  null|TenderingTerms $tenderingTerms
     * @return static
     */
    public function setTenderingTerms(
        ?TenderingTerms $tenderingTerms = null
    ): static {
        $this->tenderingTerms = $tenderingTerms;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTenderingTerms(): static
    {
        $this->tenderingTerms = null;

        return $this;
    }

    /**
     * @return null|ProcurementProject
     */
    public function getProcurementProject(): ?ProcurementProject
    {
        return $this->procurementProject;
    }

    /**
     * @return ProcurementProject
     */
    public function getProcurementProjectWithCreate(): ProcurementProject
    {
        $this->procurementProject ??= new ProcurementProject();

        return $this->procurementProject;
    }

    /**
     * @param  null|ProcurementProject $procurementProject
     * @return static
     */
    public function setProcurementProject(
        ?ProcurementProject $procurementProject = null
    ): static {
        $this->procurementProject = $procurementProject;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetProcurementProject(): static
    {
        $this->procurementProject = null;

        return $this;
    }
}
