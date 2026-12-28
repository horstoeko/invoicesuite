<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\documents\providers\fatturapa\models\xmldsig;

use horstoeko\invoicesuite\concerns\HandlesConditionalFluentCalls;
use horstoeko\invoicesuite\concerns\HandlesObjectFlags;
use JMS\Serializer\Annotation as JMS;

/**
 * XML digital signature X.509 data type.
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class X509DataType
{
    use HandlesConditionalFluentCalls;
    use HandlesObjectFlags;

    /**
     * @var null|X509IssuerSerialType
     */
    #[JMS\Accessor(getter: 'getX509IssuerSerial', setter: 'setX509IssuerSerial')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('X509IssuerSerial')]
    #[JMS\Type('horstoeko\invoicesuite\documents\providers\fatturapa\models\xmldsig\X509IssuerSerialType')]
    #[JMS\XmlElement(cdata: false)]
    private ?X509IssuerSerialType $x509IssuerSerial = null;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getX509SKI', setter: 'setX509SKI')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('X509SKI')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $x509SKI = null;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getX509SubjectName', setter: 'setX509SubjectName')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('X509SubjectName')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $x509SubjectName = null;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getX509Certificate', setter: 'setX509Certificate')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('X509Certificate')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $x509Certificate = null;

    /**
     * @var null|string
     */
    #[JMS\Accessor(getter: 'getX509CRL', setter: 'setX509CRL')]
    #[JMS\Expose]
    #[JMS\Groups(['fatturapa'])]
    #[JMS\SerializedName('X509CRL')]
    #[JMS\Type('string')]
    #[JMS\XmlElement(cdata: false)]
    private ?string $x509CRL = null;

    /**
     * @return null|X509IssuerSerialType
     */
    public function getX509IssuerSerial(): ?X509IssuerSerialType
    {
        return $this->x509IssuerSerial;
    }

    /**
     * @return X509IssuerSerialType
     */
    public function getX509IssuerSerialWithCreate(): X509IssuerSerialType
    {
        $this->x509IssuerSerial ??= new X509IssuerSerialType();

        return $this->x509IssuerSerial;
    }

    /**
     * @param  X509IssuerSerialType $x509IssuerSerial
     * @return static
     */
    public function setX509IssuerSerial(
        ?X509IssuerSerialType $x509IssuerSerial = null
    ): static {
        $this->x509IssuerSerial = $x509IssuerSerial;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetX509IssuerSerial(): static
    {
        $this->x509IssuerSerial = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getX509SKI(): ?string
    {
        return $this->x509SKI;
    }

    /**
     * @param  string $x509SKI
     * @return static
     */
    public function setX509SKI(
        ?string $x509SKI = null
    ): static {
        $this->x509SKI = $x509SKI;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetX509SKI(): static
    {
        $this->x509SKI = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getX509SubjectName(): ?string
    {
        return $this->x509SubjectName;
    }

    /**
     * @param  string $x509SubjectName
     * @return static
     */
    public function setX509SubjectName(
        ?string $x509SubjectName = null
    ): static {
        $this->x509SubjectName = $x509SubjectName;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetX509SubjectName(): static
    {
        $this->x509SubjectName = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getX509Certificate(): ?string
    {
        return $this->x509Certificate;
    }

    /**
     * @param  string $x509Certificate
     * @return static
     */
    public function setX509Certificate(
        ?string $x509Certificate = null
    ): static {
        $this->x509Certificate = $x509Certificate;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetX509Certificate(): static
    {
        $this->x509Certificate = null;

        return $this;
    }

    /**
     * @return null|string
     */
    public function getX509CRL(): ?string
    {
        return $this->x509CRL;
    }

    /**
     * @param  string $x509CRL
     * @return static
     */
    public function setX509CRL(
        ?string $x509CRL = null
    ): static {
        $this->x509CRL = $x509CRL;

        return $this;
    }

    /**
     * @return static
     */
    public function unsetX509CRL(): static
    {
        $this->x509CRL = null;

        return $this;
    }
}
