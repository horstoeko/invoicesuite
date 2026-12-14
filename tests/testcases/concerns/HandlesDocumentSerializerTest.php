<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\tests\testcases\concerns;

use DateTime;
use DateTimeImmutable;
use horstoeko\invoicesuite\concerns\HandlesCurrentDocumentFormatProvider;
use horstoeko\invoicesuite\concerns\HandlesDocumentSerializer;
use horstoeko\invoicesuite\documents\providers\peppol\InvoiceSuitePeppol30InvoiceProvider;
use horstoeko\invoicesuite\documents\providers\peppol\models\main\Invoice as PeppolInvoice;
use horstoeko\invoicesuite\documents\providers\zffx\InvoiceSuiteZfFxExtendedProvider;
use horstoeko\invoicesuite\documents\serializers\InvoiceSuiteDateTimeSerializerHandler;
use horstoeko\invoicesuite\tests\TestCase;
use JMS\Serializer\JsonDeserializationVisitor;
use JMS\Serializer\JsonSerializationVisitor;
use JMS\Serializer\SerializationContext;
use JMS\Serializer\SerializerBuilder;
use JMS\Serializer\SerializerInterface;

final class HandlesDocumentSerializerTest extends TestCase
{
    use HandlesCurrentDocumentFormatProvider;
    use HandlesDocumentSerializer;

    public function testInitialState(): void
    {
        $this->assertNull($this->documentSerializerBuilder);
        $this->assertNull($this->documentSerializer);
    }

    public function testCreateAndInitSerializerByFormatProvider(): void
    {
        $this->setCurrentDocumentFormatProvider(new InvoiceSuiteZfFxExtendedProvider());
        $this->createAndInitDocumentSerializerByFormatProvider();
        $this->assertInstanceOf(SerializerBuilder::class, $this->documentSerializerBuilder);
        $this->assertInstanceOf(SerializerInterface::class, $this->documentSerializer);
    }

    public function testSerializeXmlDates(): void
    {
        $this->setCurrentDocumentFormatProvider(new InvoiceSuitePeppol30InvoiceProvider());
        $this->createAndInitDocumentSerializerByFormatProvider();

        $invoice = new PeppolInvoice();
        $invoice->setIssueDate(new DateTime('2026-12-14T12:34:56+01:00'));
        $invoice->setIssueTime(new DateTime('2026-12-14T12:34:56+01:00'));

        $mutableXml = $this->documentSerializer->serialize($invoice, 'xml', SerializationContext::create()->setGroups(['ubl']));

        $invoice->setIssueDate(new DateTimeImmutable('2026-12-14T12:34:56+01:00'));
        $invoice->setIssueTime(new DateTimeImmutable('2026-12-14T12:34:56+01:00'));

        $immutableXml = $this->documentSerializer->serialize($invoice, 'xml', SerializationContext::create()->setGroups(['ubl']));

        $this->assertStringContainsString('<cbc:IssueDate>2026-12-14</cbc:IssueDate>', $mutableXml);
        $this->assertStringContainsString('<cbc:IssueTime>12:34:56+01:00</cbc:IssueTime>', $mutableXml);
        $this->assertSame($mutableXml, $immutableXml);
    }

    public function testSerializeJsonDates(): void
    {
        $this->setCurrentDocumentFormatProvider(new InvoiceSuitePeppol30InvoiceProvider());
        $this->createAndInitDocumentSerializerByFormatProvider();

        $invoice = new PeppolInvoice();
        $invoice->setIssueDate(new DateTime('2026-12-14T12:34:56+01:00'));
        $invoice->setIssueTime(new DateTime('2026-12-14T12:34:56+01:00'));

        $mutableJson = $this->documentSerializer->serialize($invoice, 'json', SerializationContext::create()->setGroups(['ubl']));

        $invoice->setIssueDate(new DateTimeImmutable('2026-12-14T12:34:56+01:00'));
        $invoice->setIssueTime(new DateTimeImmutable('2026-12-14T12:34:56+01:00'));

        $immutableJson = $this->documentSerializer->serialize($invoice, 'json', SerializationContext::create()->setGroups(['ubl']));

        $this->assertStringContainsString('"IssueDate":"2026-12-14"', $mutableJson);
        $this->assertStringContainsString('"IssueTime":"12:34:56+01:00"', $mutableJson);
        $this->assertSame($mutableJson, $immutableJson);

        $restoredInvoice = $this->documentSerializer->deserialize($mutableJson, PeppolInvoice::class, 'json');

        $this->assertInstanceOf(DateTime::class, $restoredInvoice->getIssueDate());
        $this->assertInstanceOf(DateTime::class, $restoredInvoice->getIssueTime());
    }

    public function testSerializeAndDeserializeJsonDateTime(): void
    {
        $handler = new InvoiceSuiteDateTimeSerializerHandler();
        $serializationVisitor = new JsonSerializationVisitor();
        $deserializationVisitor = new JsonDeserializationVisitor();
        $type = ['name' => 'GoetasWebservices\Xsd\XsdToPhp\XMLSchema\DateTime', 'params' => []];

        $this->assertSame(
            '2026-12-14T12:34:56+01:00',
            $handler->serializeJsonDateTime($serializationVisitor, new DateTime('2026-12-14T12:34:56+01:00'), $type)
        );
        $this->assertSame(
            '2026-12-14T12:34:56+01:00',
            $handler->serializeJsonDateTime($serializationVisitor, new DateTimeImmutable('2026-12-14T12:34:56+01:00'), $type)
        );
        $this->assertInstanceOf(DateTime::class, $handler->deserializeJsonDateTime($deserializationVisitor, '2026-12-14T12:34:56+01:00'));
        $this->assertNull($handler->deserializeJsonDateTime($deserializationVisitor, null));
    }
}
