<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\fatturapa\models;

use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Tax identification data for FatturaPA.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
final class IdFiscale
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    #[JMS\Accessor(getter: 'getIdPaese', setter: 'setIdPaese')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('IdPaese')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $idPaese = null;

    /**
     * @translation-german Id Code
     */
    #[JMS\Accessor(getter: 'getIdCodice', setter: 'setIdCodice')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('IdCodice')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $idCodice = null;

    /**
     * @return null|string
     */
    public function getIdPaese(): ?string
    {
        return $this->idPaese;
    }

    /**
     * @param  null|string $idPaese
     * @return static
     */
    public function setIdPaese(
        ?string $idPaese = null
    ): static {
        $this->idPaese = InvoiceSuiteStringUtils::asNullWhenEmpty($idPaese);

        return $this;
    }

    /**
     * @return static
     */
    public function unsetIdPaese(): static
    {
        $this->idPaese = null;

        return $this;
    }

    /**
     * @translation-german Id Code
     *
     * @return null|string
     */
    public function getIdCodice(): ?string
    {
        return $this->idCodice;
    }

    /**
     * @translation-german Id Code
     *
     * @param  null|string $idCodice
     * @return static
     */
    public function setIdCodice(
        ?string $idCodice = null
    ): static {
        $this->idCodice = InvoiceSuiteStringUtils::asNullWhenEmpty($idCodice);

        return $this;
    }

    /**
     * @translation-german Id Code
     *
     * @return static
     */
    public function unsetIdCodice(): static
    {
        $this->idCodice = null;

        return $this;
    }
}
