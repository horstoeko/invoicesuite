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
use horstoeko\invoicesuite\documents\providers\fatturapa\models\Enum\TipoScontoMaggiorazione;
use JMS\Serializer\Annotation as JMS;

/**
 * Discount or surcharge for FatturaPA.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
final class ScontoMaggiorazione
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    #[JMS\Accessor(getter: 'getTipo', setter: 'setTipo')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Tipo')]
    #[JMS\Type('enum<\'horstoeko\invoicesuite\documents\providers\fatturapa\models\Enum\TipoScontoMaggiorazione\',\'value\'>')]
    #[JMS\XmlElement(cdata: false)]
    private ?TipoScontoMaggiorazione $tipo = null;

    #[JMS\Accessor(getter: 'getPercentuale', setter: 'setPercentuale')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Percentuale')]
    #[JMS\Type('fatturapa_decimal<2>')]
    #[JMS\XmlElement(cdata: false)]
    private ?float $percentuale = null;

    /**
     * @translation-german Betrag
     */
    #[JMS\Accessor(getter: 'getImporto', setter: 'setImporto')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('Importo')]
    #[JMS\Type('fatturapa_decimal<2,8>')]
    #[JMS\XmlElement(cdata: false)]
    private ?float $importo = null;

    /**
     * @return null|TipoScontoMaggiorazione
     */
    public function getTipo(): ?TipoScontoMaggiorazione
    {
        return $this->tipo;
    }

    /**
     * @param  null|TipoScontoMaggiorazione $tipo
     * @return static
     */
    public function setTipo(
        ?TipoScontoMaggiorazione $tipo = null
    ): static {
        $this->tipo = $tipo;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetTipo(): static
    {
        $this->tipo = null;

        return $this;
    }

    /**
     * @return null|float
     */
    public function getPercentuale(): ?float
    {
        return $this->percentuale;
    }

    /**
     * @param  null|float $percentuale
     * @return static
     */
    public function setPercentuale(
        ?float $percentuale = null
    ): static {
        $this->percentuale = $percentuale;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetPercentuale(): static
    {
        $this->percentuale = null;

        return $this;
    }

    /**
     * @translation-german Betrag
     *
     * @return null|float
     */
    public function getImporto(): ?float
    {
        return $this->importo;
    }

    /**
     * @translation-german Betrag
     *
     * @param  null|float $importo
     * @return static
     */
    public function setImporto(
        ?float $importo = null
    ): static {
        $this->importo = $importo;

        return $this;
    }

    /**
     * @translation-german Betrag
     *
     * @return static
     */
    public function unsetImporto(): static
    {
        $this->importo = null;

        return $this;
    }
}
