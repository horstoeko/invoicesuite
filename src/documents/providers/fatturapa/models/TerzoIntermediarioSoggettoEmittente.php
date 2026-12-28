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
use JMS\Serializer\Annotation as JMS;

/**
 * Third-party intermediary or issuer details for FatturaPA.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
final class TerzoIntermediarioSoggettoEmittente
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @translation-german Stammdaten
     */
    #[JMS\Accessor(getter: 'getDatiAnagrafici', setter: 'setDatiAnagrafici')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('DatiAnagrafici')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\fatturapa\models\DatiAnagraficiTerzoIntermediario')]
    #[JMS\XmlElement(cdata: false)]
    private ?DatiAnagraficiTerzoIntermediario $datiAnagrafici = null;

    /**
     * @translation-german Stammdaten
     *
     * @return null|DatiAnagraficiTerzoIntermediario
     */
    public function getDatiAnagrafici(): ?DatiAnagraficiTerzoIntermediario
    {
        return $this->datiAnagrafici;
    }

    /**
     * @translation-german Stammdaten
     *
     * @return DatiAnagraficiTerzoIntermediario
     */
    public function getDatiAnagraficiWithCreate(): DatiAnagraficiTerzoIntermediario
    {
        $this->datiAnagrafici ??= new DatiAnagraficiTerzoIntermediario();

        return $this->datiAnagrafici;
    }

    /**
     * @translation-german Stammdaten
     *
     * @param  null|DatiAnagraficiTerzoIntermediario $datiAnagrafici
     * @return static
     */
    public function setDatiAnagrafici(
        ?DatiAnagraficiTerzoIntermediario $datiAnagrafici = null
    ): static {
        $this->datiAnagrafici = $datiAnagrafici;

        return $this;
    }

    /**
     * @translation-german Stammdaten
     *
     * @return static
     */
    public function unsetDatiAnagrafici(): static
    {
        $this->datiAnagrafici = null;

        return $this;
    }
}
