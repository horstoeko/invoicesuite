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
 * Customer tax representative details for FatturaPA.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
final class RappresentanteFiscaleCessionario
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    #[JMS\Accessor(getter: 'getIdFiscaleIVA', setter: 'setIdFiscaleIVA')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('IdFiscaleIVA')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\fatturapa\models\IdFiscale')]
    #[JMS\XmlElement(cdata: false)]
    private ?IdFiscale $idFiscaleIVA = null;

    /**
     * @translation-german Bezeichnung
     */
    #[JMS\Accessor(getter: 'getDenominazione', setter: 'setDenominazione')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Denominazione')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $denominazione = null;

    /**
     * @translation-german Name
     */
    #[JMS\Accessor(getter: 'getNome', setter: 'setNome')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Nome')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $nome = null;

    /**
     * @translation-german Nachname
     */
    #[JMS\Accessor(getter: 'getCognome', setter: 'setCognome')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Cognome')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $cognome = null;

    /**
     * @return null|IdFiscale
     */
    public function getIdFiscaleIVA(): ?IdFiscale
    {
        return $this->idFiscaleIVA;
    }

    /**
     * @return IdFiscale
     */
    public function getIdFiscaleIVAWithCreate(): IdFiscale
    {
        $this->idFiscaleIVA ??= new IdFiscale();

        return $this->idFiscaleIVA;
    }

    /**
     * @param  null|IdFiscale $idFiscaleIVA
     * @return static
     */
    public function setIdFiscaleIVA(
        ?IdFiscale $idFiscaleIVA = null
    ): static {
        $this->idFiscaleIVA = $idFiscaleIVA;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetIdFiscaleIVA(): static
    {
        $this->idFiscaleIVA = null;

        return $this;
    }

    /**
     * @translation-german Bezeichnung
     *
     * @return null|string
     */
    public function getDenominazione(): ?string
    {
        return $this->denominazione;
    }

    /**
     * @translation-german Bezeichnung
     *
     * @param  null|string $denominazione
     * @return static
     */
    public function setDenominazione(
        ?string $denominazione = null
    ): static {
        $this->denominazione = InvoiceSuiteStringUtils::asNullWhenEmpty($denominazione);

        return $this;
    }

    /**
     * @translation-german Bezeichnung
     *
     * @return static
     */
    public function unsetDenominazione(): static
    {
        $this->denominazione = null;

        return $this;
    }

    /**
     * @translation-german Name
     *
     * @return null|string
     */
    public function getNome(): ?string
    {
        return $this->nome;
    }

    /**
     * @translation-german Name
     *
     * @param  null|string $nome
     * @return static
     */
    public function setNome(
        ?string $nome = null
    ): static {
        $this->nome = InvoiceSuiteStringUtils::asNullWhenEmpty($nome);

        return $this;
    }

    /**
     * @translation-german Name
     *
     * @return static
     */
    public function unsetNome(): static
    {
        $this->nome = null;

        return $this;
    }

    /**
     * @translation-german Nachname
     *
     * @return null|string
     */
    public function getCognome(): ?string
    {
        return $this->cognome;
    }

    /**
     * @translation-german Nachname
     *
     * @param  null|string $cognome
     * @return static
     */
    public function setCognome(
        ?string $cognome = null
    ): static {
        $this->cognome = InvoiceSuiteStringUtils::asNullWhenEmpty($cognome);

        return $this;
    }

    /**
     * @translation-german Nachname
     *
     * @return static
     */
    public function unsetCognome(): static
    {
        $this->cognome = null;

        return $this;
    }
}
