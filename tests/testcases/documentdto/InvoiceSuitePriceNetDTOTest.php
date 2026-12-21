<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\tests\testcases\documentdto;

use horstoeko\invoicesuite\documents\dto\InvoiceSuitePriceNetDTO;
use horstoeko\invoicesuite\documents\dto\InvoiceSuiteTaxDTO;
use horstoeko\invoicesuite\tests\TestCase;

final class InvoiceSuitePriceNetDTOTest extends TestCase
{
    public function testConstructorAndDefaults(): void
    {
        $invoiceSuitePriceNetDTO = new InvoiceSuitePriceNetDTO();

        $this->assertSame([], $invoiceSuitePriceNetDTO->getTaxes());
    }

    public function testTaxesGetterAndSetter(): void
    {
        $invoiceSuitePriceNetDTO = new InvoiceSuitePriceNetDTO();
        $taxesValue = [new InvoiceSuiteTaxDTO('S', 'VAT', null, 0.19, 19.0), new InvoiceSuiteTaxDTO('E', 'VAT', null, 0.0, 0.0, 'Tax exempt', 'VATEX-EU-132')];
        $invoiceSuitePriceNetDTO->setTaxes($taxesValue);

        $this->assertSame($taxesValue, $invoiceSuitePriceNetDTO->getTaxes());

        $this->assertCount(2, $invoiceSuitePriceNetDTO->getTaxes());

        $invoiceSuitePriceNetDTO->firstTax(function (InvoiceSuiteTaxDTO $tax): void {
            $this->assertSame('S', $tax->getCategory());
            $this->assertEqualsWithDelta(19.0, $tax->getPercent(), PHP_FLOAT_EPSILON);
        });

        $invoiceSuitePriceNetDTO->nextTax(function (InvoiceSuiteTaxDTO $tax): void {
            $this->assertSame('E', $tax->getCategory());
            $this->assertEqualsWithDelta(0.0, $tax->getPercent(), PHP_FLOAT_EPSILON);
        });
    }

    public function testCollectionTaxIteratorsWithCallbacks(): void
    {
        $invoiceSuitePriceNetDTO = new InvoiceSuitePriceNetDTO();
        $invoiceSuitePriceNetDTO->addTax(new InvoiceSuiteTaxDTO());
        $invoiceSuitePriceNetDTO->addTax(new InvoiceSuiteTaxDTO());

        $hitCount = 0;
        $elseCount = 0;

        $cb = static function ($item) use (&$hitCount): void {
            ++$hitCount;
        };

        $cbElse = static function () use (&$elseCount): void {
            ++$elseCount;
        };

        $invoiceSuitePriceNetDTO->firstTax($cb, $cbElse);
        $invoiceSuitePriceNetDTO->nextTax($cb, $cbElse);
        $invoiceSuitePriceNetDTO->nextTax($cb, $cbElse);

        $invoiceSuitePriceNetDTO->firstTax($cb, $cbElse);
        $invoiceSuitePriceNetDTO->nextTax($cb, $cbElse);
        $invoiceSuitePriceNetDTO->previousTax($cb, $cbElse);
        $invoiceSuitePriceNetDTO->previousTax($cb, $cbElse);

        $invoiceSuitePriceNetDTO->lastTax($cb, $cbElse);

        $invoiceSuitePriceNetDTO->forEachTax($cb, $cbElse);
        $invoiceSuitePriceNetDTO->forEachTax($cb, $cbElse, 1);

        $this->assertSame(9, $hitCount);
        $this->assertSame(2, $elseCount);

        $invoiceSuitePriceNetDTO = new InvoiceSuitePriceNetDTO();

        $hitCount = 0;
        $elseCount = 0;

        $cb = static function ($item) use (&$hitCount): void {
            ++$hitCount;
        };

        $cbElse = static function () use (&$elseCount): void {
            ++$elseCount;
        };

        $invoiceSuitePriceNetDTO->firstTax($cb, $cbElse);
        $invoiceSuitePriceNetDTO->nextTax($cb, $cbElse);
        $invoiceSuitePriceNetDTO->nextTax($cb, $cbElse);
        $invoiceSuitePriceNetDTO->previousTax($cb, $cbElse);
        $invoiceSuitePriceNetDTO->previousTax($cb, $cbElse);
        $invoiceSuitePriceNetDTO->lastTax($cb, $cbElse);
        $invoiceSuitePriceNetDTO->forEachTax($cb, $cbElse);

        $this->assertSame(0, $hitCount);
        $this->assertSame(7, $elseCount);
    }
}
