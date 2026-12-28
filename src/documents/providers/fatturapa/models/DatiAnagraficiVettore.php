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
 * Carrier identification data for FatturaPA.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
final class DatiAnagraficiVettore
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
     * @translation-german Code Fiscale
     */
    #[JMS\Accessor(getter: 'getCodiceFiscale', setter: 'setCodiceFiscale')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('CodiceFiscale')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $codiceFiscale = null;

    #[JMS\Accessor(getter: 'getAnagrafica', setter: 'setAnagrafica')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Anagrafica')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\fatturapa\models\Anagrafica')]
    #[JMS\XmlElement(cdata: false)]
    private ?Anagrafica $anagrafica = null;

    /**
     * @translation-german Nummer Licenza Guida
     */
    #[JMS\Accessor(getter: 'getNumeroLicenzaGuida', setter: 'setNumeroLicenzaGuida')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('NumeroLicenzaGuida')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $numeroLicenzaGuida = null;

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
     * @translation-german Code Fiscale
     *
     * @return null|string
     */
    public function getCodiceFiscale(): ?string
    {
        return $this->codiceFiscale;
    }

    /**
     * @translation-german Code Fiscale
     *
     * @param  null|string $codiceFiscale
     * @return static
     */
    public function setCodiceFiscale(
        ?string $codiceFiscale = null
    ): static {
        $this->codiceFiscale = InvoiceSuiteStringUtils::asNullWhenEmpty($codiceFiscale);

        return $this;
    }

    /**
     * @translation-german Code Fiscale
     *
     * @return static
     */
    public function unsetCodiceFiscale(): static
    {
        $this->codiceFiscale = null;

        return $this;
    }

    /**
     * @return null|Anagrafica
     */
    public function getAnagrafica(): ?Anagrafica
    {
        return $this->anagrafica;
    }

    /**
     * @return Anagrafica
     */
    public function getAnagraficaWithCreate(): Anagrafica
    {
        $this->anagrafica ??= new Anagrafica();

        return $this->anagrafica;
    }

    /**
     * @param  null|Anagrafica $anagrafica
     * @return static
     */
    public function setAnagrafica(
        ?Anagrafica $anagrafica = null
    ): static {
        $this->anagrafica = $anagrafica;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetAnagrafica(): static
    {
        $this->anagrafica = null;

        return $this;
    }

    /**
     * @translation-german Nummer Licenza Guida
     *
     * @return null|string
     */
    public function getNumeroLicenzaGuida(): ?string
    {
        return $this->numeroLicenzaGuida;
    }

    /**
     * @translation-german Nummer Licenza Guida
     *
     * @param  null|string $numeroLicenzaGuida
     * @return static
     */
    public function setNumeroLicenzaGuida(
        ?string $numeroLicenzaGuida = null
    ): static {
        $this->numeroLicenzaGuida = InvoiceSuiteStringUtils::asNullWhenEmpty($numeroLicenzaGuida);

        return $this;
    }

    /**
     * @translation-german Nummer Licenza Guida
     *
     * @return static
     */
    public function unsetNumeroLicenzaGuida(): static
    {
        $this->numeroLicenzaGuida = null;

        return $this;
    }
}
