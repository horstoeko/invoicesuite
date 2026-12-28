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
 * Goods and services data for FatturaPA.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
final class DatiBeniServizi
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @translation-german Detail Positionen
     *
     * @var null|array<DettaglioLinee>
     */
    #[JMS\Accessor(getter: 'getDettaglioLinee', setter: 'setDettaglioLinee')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('DettaglioLinee')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\fatturapa\models\DettaglioLinee>')]
    #[JMS\XmlElement(cdata: false)]
    #[JMS\XmlList(entry: 'DettaglioLinee', inline: true)]
    private ?array $dettaglioLinee = null;

    /**
     * @translation-german Angaben Zusammenfassung
     *
     * @var null|array<DatiRiepilogo>
     */
    #[JMS\Accessor(getter: 'getDatiRiepilogo', setter: 'setDatiRiepilogo')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('DatiRiepilogo')]
    #[JMS\Type('array<horstoeko\invoicesuite\documents\providers\fatturapa\models\DatiRiepilogo>')]
    #[JMS\XmlElement(cdata: false)]
    #[JMS\XmlList(entry: 'DatiRiepilogo', inline: true)]
    private ?array $datiRiepilogo = null;

    /**
     * @translation-german Detail Positionen
     *
     * @return null|array<DettaglioLinee>
     */
    public function getDettaglioLinee(): ?array
    {
        return $this->dettaglioLinee;
    }

    /**
     * @translation-german Detail Positionen
     *
     * @param  null|array<DettaglioLinee> $dettaglioLinee
     * @return static
     */
    public function setDettaglioLinee(
        ?array $dettaglioLinee = null
    ): static {
        $this->dettaglioLinee = $dettaglioLinee;

        return $this;
    }

    /**
     * @translation-german Detail Positionen
     *
     * @return static
     */
    public function unsetDettaglioLinee(): static
    {
        $this->dettaglioLinee = null;

        return $this;
    }

    /**
     * @translation-german Detail Positionen
     *
     * @return static
     */
    public function clearDettaglioLinee(): static
    {
        $this->dettaglioLinee = [];

        return $this;
    }

    /**
     * @translation-german Detail Positionen
     *
     * @param  DettaglioLinee $dettaglioLinee
     * @return static
     */
    public function addToDettaglioLinee(
        DettaglioLinee $dettaglioLinee
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->dettaglioLinee)) {
            $this->dettaglioLinee = [];
        }

        $this->dettaglioLinee[] = $dettaglioLinee;

        return $this;
    }

    /**
     * @translation-german Detail Positionen
     *
     * @return DettaglioLinee
     */
    public function addToDettaglioLineeWithCreate(): DettaglioLinee
    {
        $this->addToDettaglioLinee($dettaglioLinee = new DettaglioLinee());

        return $dettaglioLinee;
    }

    /**
     * @translation-german Detail Positionen
     *
     * @param  DettaglioLinee $dettaglioLinee
     * @return static
     */
    public function addOnceToDettaglioLinee(
        DettaglioLinee $dettaglioLinee
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->dettaglioLinee)) {
            $this->dettaglioLinee = [];
        }

        $this->dettaglioLinee[0] = $dettaglioLinee;

        return $this;
    }

    /**
     * @translation-german Detail Positionen
     *
     * @return DettaglioLinee
     */
    public function addOnceToDettaglioLineeWithCreate(): DettaglioLinee
    {
        if (!InvoiceSuiteArrayUtils::is($this->dettaglioLinee)) {
            $this->dettaglioLinee = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->dettaglioLinee)) {
            $this->addOnceToDettaglioLinee(new DettaglioLinee());
        }

        return $this->dettaglioLinee[0];
    }

    /**
     * @return null|DettaglioLinee
     */
    public function getLatestDettaglioLinee(): ?DettaglioLinee
    {
        $dettaglioLinees = $this->getDettaglioLinee() ?? [];
        $dettaglioLinee = InvoiceSuiteArrayUtils::last($dettaglioLinees);

        if (false === $dettaglioLinee) {
            return null;
        }

        return $dettaglioLinee;
    }

    /**
     * @return DettaglioLinee
     */
    public function getLatestDettaglioLineeWithCreate(): DettaglioLinee
    {
        if (is_null($dettaglioLinee = $this->getLatestDettaglioLinee())) {
            return $this->addToDettaglioLineeWithCreate();
        }

        return $dettaglioLinee;
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(DettaglioLinee): mixed $callback
     * @return static
     */
    public function forEachDettaglioLinee(
        callable $callback
    ): static {
        foreach ($this->dettaglioLinee ?? [] as $dettaglioLinea) {
            $callback($dettaglioLinea);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(DettaglioLinee): mixed  $callback
     * @return array<array-key, DettaglioLinee>
     */
    public function filterDettagliLinee(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->dettaglioLinee ?? [], $callback);
    }

    /**
     * @translation-german Angaben Zusammenfassung
     *
     * @return null|array<DatiRiepilogo>
     */
    public function getDatiRiepilogo(): ?array
    {
        return $this->datiRiepilogo;
    }

    /**
     * @translation-german Angaben Zusammenfassung
     *
     * @param  null|array<DatiRiepilogo> $datiRiepilogo
     * @return static
     */
    public function setDatiRiepilogo(
        ?array $datiRiepilogo = null
    ): static {
        $this->datiRiepilogo = $datiRiepilogo;

        return $this;
    }

    /**
     * @translation-german Angaben Zusammenfassung
     *
     * @return static
     */
    public function unsetDatiRiepilogo(): static
    {
        $this->datiRiepilogo = null;

        return $this;
    }

    /**
     * @translation-german Angaben Zusammenfassung
     *
     * @return static
     */
    public function clearDatiRiepilogo(): static
    {
        $this->datiRiepilogo = [];

        return $this;
    }

    /**
     * @translation-german Angaben Zusammenfassung
     *
     * @param  DatiRiepilogo $datiRiepilogo
     * @return static
     */
    public function addToDatiRiepilogo(
        DatiRiepilogo $datiRiepilogo
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->datiRiepilogo)) {
            $this->datiRiepilogo = [];
        }

        $this->datiRiepilogo[] = $datiRiepilogo;

        return $this;
    }

    /**
     * @translation-german Angaben Zusammenfassung
     *
     * @return DatiRiepilogo
     */
    public function addToDatiRiepilogoWithCreate(): DatiRiepilogo
    {
        $this->addToDatiRiepilogo($datiRiepilogo = new DatiRiepilogo());

        return $datiRiepilogo;
    }

    /**
     * @translation-german Angaben Zusammenfassung
     *
     * @param  DatiRiepilogo $datiRiepilogo
     * @return static
     */
    public function addOnceToDatiRiepilogo(
        DatiRiepilogo $datiRiepilogo
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->datiRiepilogo)) {
            $this->datiRiepilogo = [];
        }

        $this->datiRiepilogo[0] = $datiRiepilogo;

        return $this;
    }

    /**
     * @translation-german Angaben Zusammenfassung
     *
     * @return DatiRiepilogo
     */
    public function addOnceToDatiRiepilogoWithCreate(): DatiRiepilogo
    {
        if (!InvoiceSuiteArrayUtils::is($this->datiRiepilogo)) {
            $this->datiRiepilogo = [];
        }

        if (InvoiceSuiteArrayUtils::empty($this->datiRiepilogo)) {
            $this->addOnceToDatiRiepilogo(new DatiRiepilogo());
        }

        return $this->datiRiepilogo[0];
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(DatiRiepilogo): mixed $callback
     * @return static
     */
    public function forEachDatiRiepilogo(
        callable $callback
    ): static {
        foreach ($this->datiRiepilogo ?? [] as $datoRiepilogo) {
            $callback($datoRiepilogo);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(DatiRiepilogo): mixed  $callback
     * @return array<array-key, DatiRiepilogo>
     */
    public function filterDatiRiepilogo(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->datiRiepilogo ?? [], $callback);
    }
}
