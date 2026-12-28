<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\fatturapa\models;

use DateTimeInterface;
use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Delivery note data for FatturaPA.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
final class DatiDDT
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @translation-german Nummer DDT
     */
    #[JMS\Accessor(getter: 'getNumeroDDT', setter: 'setNumeroDDT')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('NumeroDDT')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $numeroDDT = null;

    /**
     * @translation-german Datum DDT
     */
    #[JMS\Accessor(getter: 'getDataDDT', setter: 'setDataDDT')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('DataDDT')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false)]
    private ?DateTimeInterface $dataDDT = null;

    /**
     * @translation-german Referenz Nummer Position
     *
     * @var null|array<int>
     */
    #[JMS\Accessor(getter: 'getRiferimentoNumeroLinea', setter: 'setRiferimentoNumeroLinea')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('RiferimentoNumeroLinea')]
    #[JMS\Type('array<int>')]
    #[JMS\XmlElement(cdata: false)]
    #[JMS\XmlList(entry: 'RiferimentoNumeroLinea', inline: true)]
    private ?array $riferimentoNumeroLinea = null;

    /**
     * @translation-german Nummer DDT
     *
     * @return null|string
     */
    public function getNumeroDDT(): ?string
    {
        return $this->numeroDDT;
    }

    /**
     * @translation-german Nummer DDT
     *
     * @param  null|string $numeroDDT
     * @return static
     */
    public function setNumeroDDT(
        ?string $numeroDDT = null
    ): static {
        $this->numeroDDT = InvoiceSuiteStringUtils::asNullWhenEmpty($numeroDDT);

        return $this;
    }

    /**
     * @translation-german Nummer DDT
     *
     * @return static
     */
    public function unsetNumeroDDT(): static
    {
        $this->numeroDDT = null;

        return $this;
    }

    /**
     * @translation-german Datum DDT
     *
     * @return null|DateTimeInterface
     */
    public function getDataDDT(): ?DateTimeInterface
    {
        return $this->dataDDT;
    }

    /**
     * @translation-german Datum DDT
     *
     * @param  null|DateTimeInterface $dataDDT
     * @return static
     */
    public function setDataDDT(
        ?DateTimeInterface $dataDDT = null
    ): static {
        $this->dataDDT = $dataDDT;

        return $this;
    }

    /**
     * @translation-german Datum DDT
     *
     * @return static
     */
    public function unsetDataDDT(): static
    {
        $this->dataDDT = null;

        return $this;
    }

    /**
     * @translation-german Referenz Nummer Position
     *
     * @return null|array<int>
     */
    public function getRiferimentoNumeroLinea(): ?array
    {
        return $this->riferimentoNumeroLinea;
    }

    /**
     * @translation-german Referenz Nummer Position
     *
     * @param  null|array<int> $riferimentoNumeroLinea
     * @return static
     */
    public function setRiferimentoNumeroLinea(
        ?array $riferimentoNumeroLinea = null
    ): static {
        $this->riferimentoNumeroLinea = $riferimentoNumeroLinea;

        return $this;
    }

    /**
     * @translation-german Referenz Nummer Position
     *
     * @return static
     */
    public function unsetRiferimentoNumeroLinea(): static
    {
        $this->riferimentoNumeroLinea = null;

        return $this;
    }

    /**
     * @translation-german Referenz Nummer Position
     *
     * @return static
     */
    public function clearRiferimentoNumeroLinea(): static
    {
        $this->riferimentoNumeroLinea = [];

        return $this;
    }

    /**
     * @translation-german Referenz Nummer Position
     *
     * @param  int    $riferimentoNumeroLinea
     * @return static
     */
    public function addToRiferimentoNumeroLinea(
        int $riferimentoNumeroLinea
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->riferimentoNumeroLinea)) {
            $this->riferimentoNumeroLinea = [];
        }

        $this->riferimentoNumeroLinea[] = $riferimentoNumeroLinea;

        return $this;
    }

    /**
     * @translation-german Referenz Nummer Position
     *
     * @param  int    $riferimentoNumeroLinea
     * @return static
     */
    public function addOnceToRiferimentoNumeroLinea(
        int $riferimentoNumeroLinea
    ): static {
        if (!InvoiceSuiteArrayUtils::is($this->riferimentoNumeroLinea)) {
            $this->riferimentoNumeroLinea = [];
        }

        $this->riferimentoNumeroLinea[0] = $riferimentoNumeroLinea;

        return $this;
    }

    /**
     * Execute a callback for each item
     *
     * @param  callable(int): mixed $callback
     * @return static
     */
    public function forEachRiferimentoNumeroLinea(
        callable $callback
    ): static {
        foreach ($this->riferimentoNumeroLinea ?? [] as $riferimentoNumeroLinea) {
            $callback($riferimentoNumeroLinea);
        }

        return $this;
    }

    /**
     * Filter items using a callback
     *
     * @param  callable(int): mixed  $callback
     * @return array<array-key, int>
     */
    public function filterRiferimentiNumeroLinea(
        callable $callback
    ): array {
        return InvoiceSuiteArrayUtils::filter($this->riferimentoNumeroLinea ?? [], $callback);
    }
}
