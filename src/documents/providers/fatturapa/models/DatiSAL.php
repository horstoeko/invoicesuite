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
 * Work progress report references for FatturaPA.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
final class DatiSAL
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @translation-german Referenz Fase
     */
    #[JMS\Accessor(getter: 'getRiferimentoFase', setter: 'setRiferimentoFase')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('RiferimentoFase')]
    #[JMS\Type('int')]
    #[JMS\XmlElement(cdata: false)]
    private ?int $riferimentoFase = null;

    /**
     * @translation-german Referenz Fase
     *
     * @return null|int
     */
    public function getRiferimentoFase(): ?int
    {
        return $this->riferimentoFase;
    }

    /**
     * @translation-german Referenz Fase
     *
     * @param  null|int $riferimentoFase
     * @return static
     */
    public function setRiferimentoFase(
        ?int $riferimentoFase = null
    ): static {
        $this->riferimentoFase = $riferimentoFase;

        return $this;
    }

    /**
     * @translation-german Referenz Fase
     *
     * @return static
     */
    public function unsetRiferimentoFase(): static
    {
        $this->riferimentoFase = null;

        return $this;
    }
}
