<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\peppol\models\cac;

use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Line;
use JMS\Serializer\Annotation as JMS;

/**
 * Data type for the UBL address line aggregate component.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class AddressLineType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|Line
     */
    #[JMS\Accessor(getter: 'getLine', setter: 'setLine')]
    #[JMS\Expose]
    #[JMS\Groups(['ubl'])]
    #[JMS\SerializedName('Line')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\peppol\models\cbc\Line')]
    #[JMS\XmlElement(cdata: false, namespace: 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2')]
    private $line;

    /**
     * @return null|Line
     */
    public function getLine(): ?Line
    {
        return $this->line;
    }

    /**
     * @return Line
     */
    public function getLineWithCreate(): Line
    {
        $this->line ??= new Line();

        return $this->line;
    }

    /**
     * @param  null|Line $line
     * @return static
     */
    public function setLine(
        ?Line $line = null
    ): static {
        $this->line = $line;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetLine(): static
    {
        $this->line = null;

        return $this;
    }
}
