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
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Electronic invoice body for FatturaPA.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
final class FatturaElettronicaBody
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @translation-german Allgemeine Angaben
     */
    #[JMS\Accessor(getter: 'getDatiGenerali', setter: 'setDatiGenerali')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('DatiGenerali')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\fatturapa\models\DatiGenerali')]
    #[JMS\XmlElement(cdata: false)]
    private ?DatiGenerali $datiGenerali = null;

    /**
     * @translation-german Waren-/Dienstleistungsangaben
     */
    #[JMS\Accessor(getter: 'getDatiBeniServizi', setter: 'setDatiBeniServizi')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('DatiBeniServizi')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\fatturapa\models\DatiBeniServizi')]
    #[JMS\XmlElement(cdata: false)]
    private ?DatiBeniServizi $datiBeniServizi = null;

    /**
     * @translation-german Fahrzeugdaten
     */
    #[JMS\Accessor(getter: 'getDatiVeicoli', setter: 'setDatiVeicoli')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('DatiVeicoli')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\fatturapa\models\DatiVeicoli')]
    #[JMS\XmlElement(cdata: false)]
    private ?DatiVeicoli $datiVeicoli = null;

    /**
     * @translation-german Zahlungsangaben
     *
     * @var null|array<DatiPagamento>
     */
    #[JMS\Accessor(getter: 'getDatiPagamento', setter: 'setDatiPagamento')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('DatiPagamento')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\fatturapa\models\DatiPagamento>')]
    #[JMS\XmlElement(cdata: false)]
    #[JMS\XmlList(entry: 'DatiPagamento', inline: true)]
    private ?array $datiPagamento = null;

    /**
     * @translation-german Anhänge
     *
     * @var null|array<Allegati>
     */
    #[JMS\Accessor(getter: 'getAllegati', setter: 'setAllegati')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Allegati')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\fatturapa\models\Allegati>')]
    #[JMS\XmlElement(cdata: false)]
    #[JMS\XmlList(entry: 'Allegati', inline: true)]
    private ?array $allegati = null;

    /**
     * @translation-german Allgemeine Angaben
     *
     * @return null|DatiGenerali
     */
    public function getDatiGenerali(): ?DatiGenerali
    {
        return $this->datiGenerali;
    }

    /**
     * @translation-german Allgemeine Angaben
     *
     * @return DatiGenerali
     */
    public function getDatiGeneraliWithCreate(): DatiGenerali
    {
        $this->datiGenerali ??= new DatiGenerali();

        return $this->datiGenerali;
    }

    /**
     * @translation-german Allgemeine Angaben
     *
     * @param  null|DatiGenerali $datiGenerali
     * @return static
     */
    public function setDatiGenerali(
        ?DatiGenerali $datiGenerali = null
    ): static {
        $this->datiGenerali = $datiGenerali;

        return $this;
    }

    /**
     * @translation-german Allgemeine Angaben
     *
     * @return static
     */
    public function unsetDatiGenerali(): static
    {
        $this->datiGenerali = null;

        return $this;
    }

    /**
     * @translation-german Waren-/Dienstleistungsangaben
     *
     * @return null|DatiBeniServizi
     */
    public function getDatiBeniServizi(): ?DatiBeniServizi
    {
        return $this->datiBeniServizi;
    }

    /**
     * @translation-german Waren-/Dienstleistungsangaben
     *
     * @return DatiBeniServizi
     */
    public function getDatiBeniServiziWithCreate(): DatiBeniServizi
    {
        $this->datiBeniServizi ??= new DatiBeniServizi();

        return $this->datiBeniServizi;
    }

    /**
     * @translation-german Waren-/Dienstleistungsangaben
     *
     * @param  null|DatiBeniServizi $datiBeniServizi
     * @return static
     */
    public function setDatiBeniServizi(
        ?DatiBeniServizi $datiBeniServizi = null
    ): static {
        $this->datiBeniServizi = $datiBeniServizi;

        return $this;
    }

    /**
     * @translation-german Waren-/Dienstleistungsangaben
     *
     * @return static
     */
    public function unsetDatiBeniServizi(): static
    {
        $this->datiBeniServizi = null;

        return $this;
    }

    /**
     * @translation-german Fahrzeugdaten
     *
     * @return null|DatiVeicoli
     */
    public function getDatiVeicoli(): ?DatiVeicoli
    {
        return $this->datiVeicoli;
    }

    /**
     * @translation-german Fahrzeugdaten
     *
     * @return DatiVeicoli
     */
    public function getDatiVeicoliWithCreate(): DatiVeicoli
    {
        $this->datiVeicoli ??= new DatiVeicoli();

        return $this->datiVeicoli;
    }

    /**
     * @translation-german Fahrzeugdaten
     *
     * @param  null|DatiVeicoli $datiVeicoli
     * @return static
     */
    public function setDatiVeicoli(
        ?DatiVeicoli $datiVeicoli = null
    ): static {
        $this->datiVeicoli = $datiVeicoli;

        return $this;
    }

    /**
     * @translation-german Fahrzeugdaten
     *
     * @return static
     */
    public function unsetDatiVeicoli(): static
    {
        $this->datiVeicoli = null;

        return $this;
    }

    /**
     * @translation-german Zahlungsangaben
     *
     * @return null|array<DatiPagamento>
     */
    public function getDatiPagamento(): ?array
    {
        return $this->datiPagamento;
    }

    /**
     * @translation-german Zahlungsangaben
     *
     * @param  null|array<DatiPagamento> $datiPagamento
     * @return static
     */
    public function setDatiPagamento(
        ?array $datiPagamento = null
    ): static {
        $this->datiPagamento = $datiPagamento;

        return $this;
    }

    /**
     * @translation-german Zahlungsangaben
     *
     * @return static
     */
    public function unsetDatiPagamento(): static
    {
        $this->datiPagamento = null;

        return $this;
    }

    /**
     * @translation-german Zahlungsangaben
     *
     * @return static
     */
    public function clearDatiPagamento(): static
    {
        $this->datiPagamento = [];

        return $this;
    }

    /**
     * @translation-german Zahlungsangaben
     *
     * @param  DatiPagamento $datiPagamento
     * @return static
     */
    public function addToDatiPagamento(
        DatiPagamento $datiPagamento
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->datiPagamento)) {
            $this->datiPagamento = [];
        }

        $this->datiPagamento[] = $datiPagamento;

        return $this;
    }

    /**
     * @translation-german Zahlungsangaben
     *
     * @return DatiPagamento
     */
    public function addToDatiPagamentoWithCreate(): DatiPagamento
    {
        $this->addToDatiPagamento($datiPagamento = new DatiPagamento());

        return $datiPagamento;
    }

    /**
     * @translation-german Zahlungsangaben
     *
     * @param  DatiPagamento $datiPagamento
     * @return static
     */
    public function addOnceToDatiPagamento(
        DatiPagamento $datiPagamento
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->datiPagamento)) {
            $this->datiPagamento = [];
        }

        $this->datiPagamento[0] = $datiPagamento;

        return $this;
    }

    /**
     * @translation-german Zahlungsangaben
     *
     * @return DatiPagamento
     */
    public function addOnceToDatiPagamentoWithCreate(): DatiPagamento
    {
        if (!InvoiceSuiteArrayUtils::is($this->datiPagamento)) {
            $this->datiPagamento = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->datiPagamento)) {
            $this->addOnceToDatiPagamento(new DatiPagamento());
        }

        return $this->datiPagamento[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(DatiPagamento): mixed $callback
     * @return static
     */
    public function forEachDatiPagamento(
        callable $callback
    ): static {
        foreach ($this->datiPagamento ?? [] as $datoPagamento) {
            $callback($datoPagamento);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(DatiPagamento): mixed  $callback
     * @return array<array-key, DatiPagamento>
     */
    public function filterDatiPagamento(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->datiPagamento ?? [], $callback);
    }

    /**
     * @translation-german Anhänge
     *
     * @return null|array<Allegati>
     */
    public function getAllegati(): ?array
    {
        return $this->allegati;
    }

    /**
     * @translation-german Anhänge
     *
     * @param  null|array<Allegati> $allegati
     * @return static
     */
    public function setAllegati(
        ?array $allegati = null
    ): static {
        $this->allegati = $allegati;

        return $this;
    }

    /**
     * @translation-german Anhänge
     *
     * @return static
     */
    public function unsetAllegati(): static
    {
        $this->allegati = null;

        return $this;
    }

    /**
     * @translation-german Anhänge
     *
     * @return static
     */
    public function clearAllegati(): static
    {
        $this->allegati = [];

        return $this;
    }

    /**
     * @translation-german Anhänge
     *
     * @param  Allegati $allegati
     * @return static
     */
    public function addToAllegati(
        Allegati $allegati
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->allegati)) {
            $this->allegati = [];
        }

        $this->allegati[] = $allegati;

        return $this;
    }

    /**
     * @translation-german Anhänge
     *
     * @return Allegati
     */
    public function addToAllegatiWithCreate(): Allegati
    {
        $this->addToAllegati($allegati = new Allegati());

        return $allegati;
    }

    /**
     * @translation-german Anhänge
     *
     * @param  Allegati $allegati
     * @return static
     */
    public function addOnceToAllegati(
        Allegati $allegati
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->allegati)) {
            $this->allegati = [];
        }

        $this->allegati[0] = $allegati;

        return $this;
    }

    /**
     * @translation-german Anhänge
     *
     * @return Allegati
     */
    public function addOnceToAllegatiWithCreate(): Allegati
    {
        if (!InvoiceSuiteArrayUtils::is($this->allegati)) {
            $this->allegati = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->allegati)) {
            $this->addOnceToAllegati(new Allegati());
        }

        return $this->allegati[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(Allegati): mixed $callback
     * @return static
     */
    public function forEachAllegati(
        callable $callback
    ): static {
        foreach ($this->allegati ?? [] as $allegato) {
            $callback($allegato);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(Allegati): mixed  $callback
     * @return array<array-key, Allegati>
     */
    public function filterAllegati(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->allegati ?? [], $callback);
    }
}
