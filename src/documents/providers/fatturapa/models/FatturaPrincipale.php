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
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;
use JMS\Serializer\Annotation as JMS;

/**
 * Main invoice reference for FatturaPA.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
final class FatturaPrincipale
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @translation-german Nummer Fattura Principale
     */
    #[JMS\Accessor(getter: 'getNumeroFatturaPrincipale', setter: 'setNumeroFatturaPrincipale')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('NumeroFatturaPrincipale')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $numeroFatturaPrincipale = null;

    /**
     * @translation-german Datum Fattura Principale
     */
    #[JMS\Accessor(getter: 'getDataFatturaPrincipale', setter: 'setDataFatturaPrincipale')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('DataFatturaPrincipale')]
    #[JMS\Type('GoetasWebservices\Xsd\XsdToPhp\XMLSchema\Date')]
    #[JMS\XmlElement(cdata: false)]
    private ?DateTimeInterface $dataFatturaPrincipale = null;

    /**
     * @translation-german Nummer Fattura Principale
     *
     * @return null|string
     */
    public function getNumeroFatturaPrincipale(): ?string
    {
        return $this->numeroFatturaPrincipale;
    }

    /**
     * @translation-german Nummer Fattura Principale
     *
     * @param  null|string $numeroFatturaPrincipale
     * @return static
     */
    public function setNumeroFatturaPrincipale(
        ?string $numeroFatturaPrincipale = null
    ): static {
        $this->numeroFatturaPrincipale = InvoiceSuiteStringUtils::asNullWhenEmpty($numeroFatturaPrincipale);

        return $this;
    }

    /**
     * @translation-german Nummer Fattura Principale
     *
     * @return static
     */
    public function unsetNumeroFatturaPrincipale(): static
    {
        $this->numeroFatturaPrincipale = null;

        return $this;
    }

    /**
     * @translation-german Datum Fattura Principale
     *
     * @return null|DateTimeInterface
     */
    public function getDataFatturaPrincipale(): ?DateTimeInterface
    {
        return $this->dataFatturaPrincipale;
    }

    /**
     * @translation-german Datum Fattura Principale
     *
     * @param  null|DateTimeInterface $dataFatturaPrincipale
     * @return static
     */
    public function setDataFatturaPrincipale(
        ?DateTimeInterface $dataFatturaPrincipale = null
    ): static {
        $this->dataFatturaPrincipale = $dataFatturaPrincipale;

        return $this;
    }

    /**
     * @translation-german Datum Fattura Principale
     *
     * @return static
     */
    public function unsetDataFatturaPrincipale(): static
    {
        $this->dataFatturaPrincipale = null;

        return $this;
    }
}
