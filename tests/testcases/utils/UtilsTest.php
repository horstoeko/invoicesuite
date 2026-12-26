<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\tests\testcases\utils;

use DateTime;
use DateTimeInterface;
use Exception;
use horstoeko\invoicesuite\documents\abstracts\InvoiceSuiteAbstractDocumentFormatProvider;
use horstoeko\invoicesuite\documents\providers\peppol\InvoiceSuitePeppol30CreditNoteProvider;
use horstoeko\invoicesuite\documents\providers\peppol\InvoiceSuitePeppol30InvoiceProvider;
use horstoeko\invoicesuite\documents\providers\peppolciusat\InvoiceSuitePeppol30CiusAtCreditNoteProvider;
use horstoeko\invoicesuite\documents\providers\peppolciusat\InvoiceSuitePeppol30CiusAtInvoiceProvider;
use horstoeko\invoicesuite\documents\providers\peppolciusnl\InvoiceSuitePeppol30CiusNlCreditNoteProvider;
use horstoeko\invoicesuite\documents\providers\peppolciusnl\InvoiceSuitePeppol30CiusNlInvoiceProvider;
use horstoeko\invoicesuite\documents\providers\zffx\InvoiceSuiteZfFxComfortProvider;
use horstoeko\invoicesuite\exceptions\InvoiceSuiteFileNotFoundException;
use horstoeko\invoicesuite\exceptions\InvoiceSuiteInvalidArgumentException;
use horstoeko\invoicesuite\InvoiceSuiteSettings;
use horstoeko\invoicesuite\tests\TestCase;
use horstoeko\invoicesuite\tests\traits\HandlesCacheTests;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteAttachment;
use horstoeko\invoicesuite\utils\InvoiceSuiteClassFinder;
use horstoeko\invoicesuite\utils\InvoiceSuiteContentType;
use horstoeko\invoicesuite\utils\InvoiceSuiteContentTypeResolver;
use horstoeko\invoicesuite\utils\InvoiceSuiteDateTimeUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteFileUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteFloatUtils;
use horstoeko\invoicesuite\utils\InvoiceSuitePaths;
use horstoeko\invoicesuite\utils\InvoiceSuitePathUtils;
use horstoeko\invoicesuite\utils\InvoiceSuitePointerUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;
use Symfony\Component\Process\Process;

final class UtilsTest extends TestCase
{
    use HandlesCacheTests;

    public function testInvoiceSuiteArrayUtilsEnsureGivenString(): void
    {
        $variable = 'X';

        // @phpstan-ignore method.alreadyNarrowedType
        $this->assertIsNotArray($variable);

        $variable = InvoiceSuiteArrayUtils::ensure($variable);

        // @phpstan-ignore method.alreadyNarrowedType
        $this->assertIsArray($variable);
        $this->assertCount(1, $variable);
    }

    public function testInvoiceSuiteArrayUtilsEnsureGivenArray(): void
    {
        $variable = ['X', 'y', 'z'];

        // @phpstan-ignore method.alreadyNarrowedType
        $this->assertIsArray($variable);

        $variable = InvoiceSuiteArrayUtils::ensure($variable);

        // @phpstan-ignore method.alreadyNarrowedType
        $this->assertIsArray($variable);
        $this->assertCount(3, $variable);
    }

    public function testInvoiceSuiteArrayUtilsInArrayNoCase(): void
    {
        $variable = ['a', 'b'];

        // @phpstan-ignore method.alreadyNarrowedType
        $this->assertIsArray($variable);

        $this->assertTrue(InvoiceSuiteArrayUtils::inArrayNoCase($variable, 'a'));
        $this->assertTrue(InvoiceSuiteArrayUtils::inArrayNoCase($variable, 'A'));
        $this->assertFalse(InvoiceSuiteArrayUtils::inArrayNoCase($variable, 'c'));
        $this->assertFalse(InvoiceSuiteArrayUtils::inArrayNoCase($variable, 'C'));
    }

    public function testInvoiceSuiteArrayUtilsArrayContains(): void
    {
        $variable = ['a', 'b', 1, 2];

        // @phpstan-ignore method.alreadyNarrowedType
        $this->assertIsArray($variable);

        $this->assertTrue(InvoiceSuiteArrayUtils::arrayContains($variable, 'a'));
        $this->assertFalse(InvoiceSuiteArrayUtils::arrayContains($variable, 'A'));
        $this->assertTrue(InvoiceSuiteArrayUtils::arrayContains($variable, 'b'));
        $this->assertFalse(InvoiceSuiteArrayUtils::arrayContains($variable, 'B'));
        $this->assertTrue(InvoiceSuiteArrayUtils::arrayContains($variable, 1));
        $this->assertTrue(InvoiceSuiteArrayUtils::arrayContains($variable, 2));
        $this->assertFalse(InvoiceSuiteArrayUtils::arrayContains($variable, 3));
    }

    public function testInvoiceSuiteArrayUtilsPushStringToIntIndexedArray(): void
    {
        $variable = [];

        $this->assertCount(0, $variable);

        InvoiceSuiteArrayUtils::pushStringToIntIndexedArray($variable, 'a');
        InvoiceSuiteArrayUtils::pushStringToIntIndexedArray($variable, 'b');
        InvoiceSuiteArrayUtils::pushStringToIntIndexedArray($variable, null);

        $this->assertCount(2, $variable);
        $this->assertArrayHasKey(0, $variable);
        $this->assertArrayHasKey(1, $variable);
        $this->assertArrayNotHasKey(2, $variable);
        $this->assertSame('a', $variable[0]);
        $this->assertSame('b', $variable[1]);
    }

    public function testInvoiceSuiteArrayUtilsPushStringToStringIndexedArray(): void
    {
        $variable = [];

        $this->assertCount(0, $variable);

        InvoiceSuiteArrayUtils::pushStringToStringIndexedArray($variable, 'a', 'aa');
        InvoiceSuiteArrayUtils::pushStringToStringIndexedArray($variable, 'b', 'bb');
        InvoiceSuiteArrayUtils::pushStringToStringIndexedArray($variable, '', '');
        InvoiceSuiteArrayUtils::pushStringToStringIndexedArray($variable, '', 'cc');
        InvoiceSuiteArrayUtils::pushStringToStringIndexedArray($variable, 'dd', '');
        InvoiceSuiteArrayUtils::pushStringToStringIndexedArray($variable, null, null);
        InvoiceSuiteArrayUtils::pushStringToStringIndexedArray($variable, null, 'cc');
        InvoiceSuiteArrayUtils::pushStringToStringIndexedArray($variable, 'dd', null);

        $this->assertCount(2, $variable);
        $this->assertArrayHasKey('a', $variable);
        $this->assertArrayHasKey('b', $variable);
        $this->assertSame('aa', $variable['a']);
        $this->assertSame('bb', $variable['b']);
    }

    public function testInvoiceSuiteArrayUtilsPushFloatToIntIndexedArray(): void
    {
        $variable = [];

        $this->assertCount(0, $variable);

        InvoiceSuiteArrayUtils::pushFloatToIntIndexedArray($variable, 1.0);
        InvoiceSuiteArrayUtils::pushFloatToIntIndexedArray($variable, 2.2);
        InvoiceSuiteArrayUtils::pushFloatToIntIndexedArray($variable, null);

        $this->assertCount(2, $variable);
        $this->assertArrayHasKey(0, $variable);
        $this->assertArrayHasKey(1, $variable);
        $this->assertArrayNotHasKey(2, $variable);
        $this->assertEqualsWithDelta(1.0, $variable[0], PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(2.2, $variable[1], PHP_FLOAT_EPSILON);
    }

    public function testInvoiceSuiteArrayUtilsPushFloatToStringIndexedArray(): void
    {
        $variable = [];

        $this->assertCount(0, $variable);

        InvoiceSuiteArrayUtils::pushFloatToStringIndexedArray($variable, 'a', 1.0);
        InvoiceSuiteArrayUtils::pushFloatToStringIndexedArray($variable, 'b', 2.2);
        InvoiceSuiteArrayUtils::pushFloatToStringIndexedArray($variable, '', null);
        InvoiceSuiteArrayUtils::pushFloatToStringIndexedArray($variable, '', 3.0);
        InvoiceSuiteArrayUtils::pushFloatToStringIndexedArray($variable, 'dd', null);
        InvoiceSuiteArrayUtils::pushFloatToStringIndexedArray($variable, null, null);
        InvoiceSuiteArrayUtils::pushFloatToStringIndexedArray($variable, null, null);
        InvoiceSuiteArrayUtils::pushFloatToStringIndexedArray($variable, 'dd', null);

        $this->assertCount(2, $variable);
        $this->assertArrayHasKey('a', $variable);
        $this->assertArrayHasKey('b', $variable);
        $this->assertEqualsWithDelta(1.0, $variable['a'], PHP_FLOAT_EPSILON);
        $this->assertEqualsWithDelta(2.2, $variable['b'], PHP_FLOAT_EPSILON);
    }

    public function testInvoiceSuiteArrayUtilsPushBooleanToIntIndexedArray(): void
    {
        $variable = [];

        $this->assertCount(0, $variable);

        InvoiceSuiteArrayUtils::pushBooleanToIntIndexedArray($variable, true);
        InvoiceSuiteArrayUtils::pushBooleanToIntIndexedArray($variable, false);
        InvoiceSuiteArrayUtils::pushBooleanToIntIndexedArray($variable, null);

        $this->assertCount(2, $variable);
        $this->assertArrayHasKey(0, $variable);
        $this->assertArrayHasKey(1, $variable);
        $this->assertArrayNotHasKey(2, $variable);
        $this->assertTrue($variable[0]);
        $this->assertFalse($variable[1]);
    }

    public function testInvoiceSuiteArrayUtilsPushBooleanToStringIndexedArray(): void
    {
        $variable = [];

        $this->assertCount(0, $variable);

        InvoiceSuiteArrayUtils::pushBooleanToStringIndexedArray($variable, 'a', true);
        InvoiceSuiteArrayUtils::pushBooleanToStringIndexedArray($variable, 'b', false);
        InvoiceSuiteArrayUtils::pushBooleanToStringIndexedArray($variable, '', null);
        InvoiceSuiteArrayUtils::pushBooleanToStringIndexedArray($variable, '', true);
        InvoiceSuiteArrayUtils::pushBooleanToStringIndexedArray($variable, 'dd', null);
        InvoiceSuiteArrayUtils::pushBooleanToStringIndexedArray($variable, null, null);
        InvoiceSuiteArrayUtils::pushBooleanToStringIndexedArray($variable, null, null);
        InvoiceSuiteArrayUtils::pushBooleanToStringIndexedArray($variable, 'dd', null);

        $this->assertCount(2, $variable);
        $this->assertArrayHasKey('a', $variable);
        $this->assertArrayHasKey('b', $variable);
        $this->assertTrue($variable['a']);
        $this->assertFalse($variable['b']);
    }

    public function testInvoiceSuiteArrayUtilsLimit(): void
    {
        $variable = ['a', 'b', 'c', 1, 2, 3];

        // @phpstan-ignore method.alreadyNarrowedType
        $this->assertIsArray($variable);
        $this->assertArrayHasKey(0, $variable);
        $this->assertArrayHasKey(1, $variable);
        $this->assertArrayHasKey(2, $variable);
        $this->assertArrayHasKey(3, $variable);
        $this->assertArrayHasKey(4, $variable);
        $this->assertArrayHasKey(5, $variable);
        $this->assertArrayNotHasKey(6, $variable);

        $limitedVariable = InvoiceSuiteArrayUtils::limit($variable, 2);

        $this->assertArrayHasKey(0, $limitedVariable);
        $this->assertArrayHasKey(1, $limitedVariable);
        $this->assertArrayNotHasKey(2, $limitedVariable);
        $this->assertSame('a', $limitedVariable[0]);
        $this->assertSame('b', $limitedVariable[1]);

        $limitedVariable = InvoiceSuiteArrayUtils::limit($variable, 4);

        $this->assertArrayHasKey(0, $limitedVariable);
        $this->assertArrayHasKey(1, $limitedVariable);
        $this->assertArrayHasKey(2, $limitedVariable);
        $this->assertArrayHasKey(3, $limitedVariable);
        $this->assertArrayNotHasKey(4, $limitedVariable);
        $this->assertSame('a', $limitedVariable[0]);
        $this->assertSame('b', $limitedVariable[1]);
        $this->assertSame('c', $limitedVariable[2]);
        $this->assertSame(1, $limitedVariable[3]);
    }

    public function testInvoiceSuiteArrayUtilsLimitWhen(): void
    {
        $variable = ['a', 'b', 'c', 1, 2, 3];

        // @phpstan-ignore method.alreadyNarrowedType
        $this->assertIsArray($variable);
        $this->assertArrayHasKey(0, $variable);
        $this->assertArrayHasKey(1, $variable);
        $this->assertArrayHasKey(2, $variable);
        $this->assertArrayHasKey(3, $variable);
        $this->assertArrayHasKey(4, $variable);
        $this->assertArrayHasKey(5, $variable);
        $this->assertArrayNotHasKey(6, $variable);

        $limitedVariable = InvoiceSuiteArrayUtils::limitWhen(true, $variable, 2);

        $this->assertArrayHasKey(0, $limitedVariable);
        $this->assertArrayHasKey(1, $limitedVariable);
        $this->assertArrayNotHasKey(2, $limitedVariable);
        $this->assertSame('a', $limitedVariable[0]);
        $this->assertSame('b', $limitedVariable[1]);

        $limitedVariable = InvoiceSuiteArrayUtils::limitWhen(true, $variable, 4);

        $this->assertArrayHasKey(0, $limitedVariable);
        $this->assertArrayHasKey(1, $limitedVariable);
        $this->assertArrayHasKey(2, $limitedVariable);
        $this->assertArrayHasKey(3, $limitedVariable);
        $this->assertArrayNotHasKey(4, $limitedVariable);
        $this->assertSame('a', $limitedVariable[0]);
        $this->assertSame('b', $limitedVariable[1]);
        $this->assertSame('c', $limitedVariable[2]);
        $this->assertSame(1, $limitedVariable[3]);

        $limitedVariable = InvoiceSuiteArrayUtils::limitWhen(false, $variable, 2);

        $this->assertArrayHasKey(0, $limitedVariable);
        $this->assertArrayHasKey(1, $limitedVariable);
        $this->assertArrayHasKey(2, $limitedVariable);
        $this->assertArrayHasKey(3, $limitedVariable);
        $this->assertArrayHasKey(4, $limitedVariable);
        $this->assertArrayHasKey(5, $limitedVariable);
        $this->assertArrayNotHasKey(6, $limitedVariable);
        $this->assertSame('a', $limitedVariable[0]);
        $this->assertSame('b', $limitedVariable[1]);
        $this->assertSame('c', $limitedVariable[2]);
        $this->assertSame(1, $limitedVariable[3]);
        $this->assertSame(2, $limitedVariable[4]);
        $this->assertSame(3, $limitedVariable[5]);

        $limitedVariable = InvoiceSuiteArrayUtils::limitWhen(false, $variable, 4);

        $this->assertArrayHasKey(0, $limitedVariable);
        $this->assertArrayHasKey(1, $limitedVariable);
        $this->assertArrayHasKey(2, $limitedVariable);
        $this->assertArrayHasKey(3, $limitedVariable);
        $this->assertArrayHasKey(4, $limitedVariable);
        $this->assertArrayHasKey(5, $limitedVariable);
        $this->assertArrayNotHasKey(6, $limitedVariable);
        $this->assertSame('a', $limitedVariable[0]);
        $this->assertSame('b', $limitedVariable[1]);
        $this->assertSame('c', $limitedVariable[2]);
        $this->assertSame(1, $limitedVariable[3]);
        $this->assertSame(2, $limitedVariable[4]);
        $this->assertSame(3, $limitedVariable[5]);
    }

    public function testInvoiceSuiteArrayUtilsLimitToOne(): void
    {
        $variable = ['a', 'b', 'c', 1, 2, 3];

        // @phpstan-ignore method.alreadyNarrowedType
        $this->assertIsArray($variable);
        $this->assertArrayHasKey(0, $variable);
        $this->assertArrayHasKey(1, $variable);
        $this->assertArrayHasKey(2, $variable);
        $this->assertArrayHasKey(3, $variable);
        $this->assertArrayHasKey(4, $variable);
        $this->assertArrayHasKey(5, $variable);
        $this->assertArrayNotHasKey(6, $variable);

        $limitedVariable = InvoiceSuiteArrayUtils::limitToOne($variable);

        $this->assertArrayHasKey(0, $limitedVariable);
        $this->assertArrayNotHasKey(1, $limitedVariable);
        $this->assertSame('a', $limitedVariable[0]);
    }

    public function testInvoiceSuiteArrayUtilsLimitToOneWhen(): void
    {
        $variable = ['a', 'b', 'c', 1, 2, 3];

        // @phpstan-ignore method.alreadyNarrowedType
        $this->assertIsArray($variable);
        $this->assertArrayHasKey(0, $variable);
        $this->assertArrayHasKey(1, $variable);
        $this->assertArrayHasKey(2, $variable);
        $this->assertArrayHasKey(3, $variable);
        $this->assertArrayHasKey(4, $variable);
        $this->assertArrayHasKey(5, $variable);
        $this->assertArrayNotHasKey(6, $variable);

        $limitedVariable = InvoiceSuiteArrayUtils::limitToOneWhen(true, $variable);

        $this->assertArrayHasKey(0, $limitedVariable);
        $this->assertArrayNotHasKey(1, $limitedVariable);
        $this->assertSame('a', $limitedVariable[0]);

        $limitedVariable = InvoiceSuiteArrayUtils::limitToOneWhen(false, $variable);

        $this->assertArrayHasKey(0, $limitedVariable);
        $this->assertArrayHasKey(1, $limitedVariable);
        $this->assertArrayHasKey(2, $limitedVariable);
        $this->assertArrayHasKey(3, $limitedVariable);
        $this->assertArrayHasKey(4, $limitedVariable);
        $this->assertArrayHasKey(5, $limitedVariable);
        $this->assertArrayNotHasKey(6, $limitedVariable);
        $this->assertSame('a', $limitedVariable[0]);
        $this->assertSame('b', $limitedVariable[1]);
        $this->assertSame('c', $limitedVariable[2]);
        $this->assertSame(1, $limitedVariable[3]);
        $this->assertSame(2, $limitedVariable[4]);
        $this->assertSame(3, $limitedVariable[5]);
    }

    public function testInvoiceSuiteArrayUtilsEmpty(): void
    {
        $variable = [];

        $this->assertTrue(InvoiceSuiteArrayUtils::empty($variable));

        $variable = [1, 2, 3];

        $this->assertFalse(InvoiceSuiteArrayUtils::empty($variable));

        $variable = 'abc';

        $this->assertFalse(InvoiceSuiteArrayUtils::empty($variable));
    }

    public function testInvoiceSuiteArrayUtilsFilter(): void
    {
        $variable = [1, 2, 3];

        $filtered = InvoiceSuiteArrayUtils::filter($variable, static fn ($item): bool => 2 == $item);

        $this->assertCount(1, $filtered);
        $this->assertArrayNotHasKey(0, $filtered);
        $this->assertArrayHasKey(1, $filtered);
        $this->assertArrayNotHasKey(2, $filtered);
        $this->assertSame(2, $filtered[1]);
    }

    public function testInvoiceSuiteArrayUtilsKeyExists(): void
    {
        $variable = [1, 2, 3];

        $this->assertTrue(InvoiceSuiteArrayUtils::keyExists($variable, 0));
        $this->assertTrue(InvoiceSuiteArrayUtils::keyExists($variable, 1));
        $this->assertTrue(InvoiceSuiteArrayUtils::keyExists($variable, 2));
        $this->assertFalse(InvoiceSuiteArrayUtils::keyExists($variable, 3));

        $variable = ['a' => 1, 'b' => 2, 'c' => 3];

        $this->assertTrue(InvoiceSuiteArrayUtils::keyExists($variable, 'a'));
        $this->assertTrue(InvoiceSuiteArrayUtils::keyExists($variable, 'b'));
        $this->assertTrue(InvoiceSuiteArrayUtils::keyExists($variable, 'c'));
        $this->assertFalse(InvoiceSuiteArrayUtils::keyExists($variable, 'd'));
    }

    public function testInvoiceSuiteArrayUtilsFirstKey(): void
    {
        $variable = [1, 2, 3];

        $this->assertSame(0, InvoiceSuiteArrayUtils::firstKey($variable));

        $variable = ['a' => 1, 'b' => 2, 'c' => 3];

        $this->assertSame('a', InvoiceSuiteArrayUtils::firstKey($variable));
    }

    public function testInvoiceSuiteArrayUtilsKeys(): void
    {
        $variable = [1, 2, 3];

        $this->assertSame([0, 1, 2], InvoiceSuiteArrayUtils::keys($variable));

        $variable = ['a' => 1, 'b' => 2, 'c' => 3];

        $this->assertSame(['a', 'b', 'c'], InvoiceSuiteArrayUtils::keys($variable));
    }

    public function testInvoiceSuiteArrayUtilsMap(): void
    {
        $variable = ['Jim', 'Jack', 'John'];

        $mapped = InvoiceSuiteArrayUtils::map(static fn ($item): string => sprintf('My name is %s', $item), $variable);

        $this->assertSame(['My name is Jim', 'My name is Jack', 'My name is John'], $mapped);
    }

    public function testInvoiceSuiteArrayUtilsMerge(): void
    {
        $variable1 = ['Jim', 'Jack', 'John'];
        $variable2 = ['Otto', 'Fritz', 'Heinz'];

        $merged = InvoiceSuiteArrayUtils::merge($variable1, $variable2);

        $this->assertSame(['Jim', 'Jack', 'John', 'Otto', 'Fritz', 'Heinz'], $merged);
    }

    public function testInvoiceSuiteArrayUtilsSearch(): void
    {
        $variable = [1, 2, 3];

        $this->assertFalse(InvoiceSuiteArrayUtils::search($variable, 0));
        $this->assertSame(0, InvoiceSuiteArrayUtils::search($variable, 1));
        $this->assertSame(1, InvoiceSuiteArrayUtils::search($variable, 2));
        $this->assertSame(2, InvoiceSuiteArrayUtils::search($variable, 3));

        $variable = ['Jim', 'Jack', 'John'];

        $this->assertFalse(InvoiceSuiteArrayUtils::search($variable, 'unknown'));
        $this->assertSame(0, InvoiceSuiteArrayUtils::search($variable, 'Jim'));
        $this->assertSame(1, InvoiceSuiteArrayUtils::search($variable, 'Jack'));
        $this->assertSame(2, InvoiceSuiteArrayUtils::search($variable, 'John'));
    }

    public function testInvoiceSuiteArrayUtilsValues(): void
    {
        $variable = [1, 2, 3];

        $this->assertSame([1, 2, 3], InvoiceSuiteArrayUtils::values($variable));

        $variable = ['a' => 1, 'b' => 2, 'c' => 3];

        $this->assertSame([1, 2, 3], InvoiceSuiteArrayUtils::values($variable));
    }

    public function testInvoiceSuiteArrayUtilsCount(): void
    {
        $variable = [1, 2, 3];

        $this->assertSame(3, InvoiceSuiteArrayUtils::count($variable));
    }

    public function testInvoiceSuiteArrayUtilsFirstNextPreviousLast(): void
    {
        $variable = [1, 2, 3, 4, 5];

        $this->assertSame(1, InvoiceSuiteArrayUtils::first($variable));
        $this->assertSame(2, InvoiceSuiteArrayUtils::next($variable));
        $this->assertSame(3, InvoiceSuiteArrayUtils::next($variable));
        $this->assertSame(2, InvoiceSuiteArrayUtils::previous($variable));
        $this->assertSame(5, InvoiceSuiteArrayUtils::last($variable));

        $variable = [];

        $this->assertFalse(InvoiceSuiteArrayUtils::first($variable));
        $this->assertFalse(InvoiceSuiteArrayUtils::next($variable));
        $this->assertFalse(InvoiceSuiteArrayUtils::previous($variable));
        $this->assertFalse(InvoiceSuiteArrayUtils::last($variable));
    }

    public function testInvoiceSuiteArrayUtilsSortWithCallback(): void
    {
        $variable = ['John', 'Jack', 'Jim'];

        InvoiceSuiteArrayUtils::sortWithCallback($variable, static fn ($a, $b): int => strcmp((string) $a, (string) $b));

        $this->assertSame(['Jack', 'Jim', 'John'], $variable);
    }

    public function testInvoiceSuiteArrayUtilsUnique(): void
    {
        $variable = ['John', 'Jack', 'Jim', 'John'];

        $uniqueVariable = InvoiceSuiteArrayUtils::unique($variable);

        $this->assertSame(['John', 'Jack', 'Jim'], $uniqueVariable);
    }

    public function testInvoiceSuiteArrayUtilsSort(): void
    {
        $variable = ['John', 'Jack', 'Jim'];

        $sortedVariable = InvoiceSuiteArrayUtils::sort($variable);

        $this->assertSame(['Jack', 'Jim', 'John'], $sortedVariable);
    }

    public function testInvoiceSuiteDateTimeUtilsIsNullOrEmpty(): void
    {
        $dateTimeValue = null;

        $this->assertTrue(InvoiceSuiteDateTimeUtils::dateTimeIsNullOrEmpty($dateTimeValue));

        $dateTimeValue = DateTime::createFromFormat('dmY', '01011970');

        $this->assertInstanceOf(DateTimeInterface::class, $dateTimeValue);
        $this->assertFalse(InvoiceSuiteDateTimeUtils::dateTimeIsNullOrEmpty($dateTimeValue));
    }

    public function testInvoiceSuiteDateTimeUtilsAllIsNullOrEmpty(): void
    {
        $dateTimeValues = [null, null];

        $this->assertTrue(InvoiceSuiteDateTimeUtils::allIsNullOrEmpty($dateTimeValues));

        $dateTimeValues = [null, DateTime::createFromFormat('dmY', '01011970')];

        $this->assertFalse(InvoiceSuiteDateTimeUtils::allIsNullOrEmpty($dateTimeValues));
    }

    public function testInvoiceSuiteDateTimeUtilsOneIsNullOrEmpty(): void
    {
        $dateTimeValues = [null, null];

        $this->assertTrue(InvoiceSuiteDateTimeUtils::oneIsNullOrEmpty($dateTimeValues));

        $dateTimeValues = [null, DateTime::createFromFormat('dmY', '01011970')];

        $this->assertTrue(InvoiceSuiteDateTimeUtils::oneIsNullOrEmpty($dateTimeValues));

        $dateTimeValues = [DateTime::createFromFormat('dmY', '01011970'), DateTime::createFromFormat('dmY', '01011970')];

        $this->assertFalse(InvoiceSuiteDateTimeUtils::oneIsNullOrEmpty($dateTimeValues));
    }

    public function testInvoiceSuiteDateTimeUtilsAsNullWhenEmpty(): void
    {
        $dateTimeValue = null;

        $this->assertNotInstanceOf(DateTimeInterface::class, InvoiceSuiteDateTimeUtils::asNullWhenEmpty($dateTimeValue));

        $dateTimeValue = DateTime::createFromFormat('dmY', '01011970');

        $this->assertInstanceOf(DateTimeInterface::class, InvoiceSuiteDateTimeUtils::asNullWhenEmpty($dateTimeValue));
        $this->assertNotNull(InvoiceSuiteDateTimeUtils::asNullWhenEmpty($dateTimeValue));
    }

    public function testInvoiceSuiteDateTimeUtilsConvertZfFxDateStringToDateTime(): void
    {
        $dateTimeString = '';
        $dateTimeFormat = '';
        $dateTimeValue = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime($dateTimeString, $dateTimeFormat);

        $this->assertNotInstanceOf(DateTimeInterface::class, $dateTimeValue);

        $dateTimeString = '';
        $dateTimeFormat = '';
        $dateTimeValue = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime($dateTimeString, $dateTimeFormat);

        $this->assertNotInstanceOf(DateTimeInterface::class, $dateTimeValue);

        $dateTimeString = '200202';
        $dateTimeFormat = '101';
        $dateTimeValue = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime($dateTimeString, $dateTimeFormat);

        $this->assertInstanceOf(DateTimeInterface::class, $dateTimeValue);
        $this->assertInstanceOf(DateTimeInterface::class, $dateTimeValue);
        $this->assertSame('02', $dateTimeValue->format('d'));
        $this->assertSame('02', $dateTimeValue->format('m'));
        $this->assertSame('2020', $dateTimeValue->format('Y'));

        $dateTimeString = '19700101';
        $dateTimeFormat = '102';
        $dateTimeValue = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime($dateTimeString, $dateTimeFormat);

        $this->assertInstanceOf(DateTimeInterface::class, $dateTimeValue);
        $this->assertInstanceOf(DateTimeInterface::class, $dateTimeValue);
        $this->assertSame('01', $dateTimeValue->format('d'));
        $this->assertSame('01', $dateTimeValue->format('m'));
        $this->assertSame('1970', $dateTimeValue->format('Y'));

        $dateTimeString = '2002021031';
        $dateTimeFormat = '201';
        $dateTimeValue = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime($dateTimeString, $dateTimeFormat);

        $this->assertInstanceOf(DateTimeInterface::class, $dateTimeValue);
        $this->assertInstanceOf(DateTimeInterface::class, $dateTimeValue);
        $this->assertSame('02', $dateTimeValue->format('d'));
        $this->assertSame('02', $dateTimeValue->format('m'));
        $this->assertSame('2020', $dateTimeValue->format('Y'));

        $dateTimeString = '200202103145';
        $dateTimeFormat = '202';
        $dateTimeValue = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime($dateTimeString, $dateTimeFormat);

        $this->assertInstanceOf(DateTimeInterface::class, $dateTimeValue);
        $this->assertInstanceOf(DateTimeInterface::class, $dateTimeValue);
        $this->assertSame('02', $dateTimeValue->format('d'));
        $this->assertSame('02', $dateTimeValue->format('m'));
        $this->assertSame('2020', $dateTimeValue->format('Y'));
        $this->assertSame('10', $dateTimeValue->format('h'));
        $this->assertSame('31', $dateTimeValue->format('i'));
        $this->assertSame('45', $dateTimeValue->format('s'));

        $dateTimeString = '202002021031';
        $dateTimeFormat = '203';
        $dateTimeValue = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime($dateTimeString, $dateTimeFormat);

        $this->assertInstanceOf(DateTimeInterface::class, $dateTimeValue);
        $this->assertInstanceOf(DateTimeInterface::class, $dateTimeValue);
        $this->assertSame('02', $dateTimeValue->format('d'));
        $this->assertSame('02', $dateTimeValue->format('m'));
        $this->assertSame('2020', $dateTimeValue->format('Y'));
        $this->assertSame('10', $dateTimeValue->format('h'));
        $this->assertSame('31', $dateTimeValue->format('i'));
        $this->assertSame('00', $dateTimeValue->format('s'));

        $dateTimeString = '20200202103145';
        $dateTimeFormat = '204';
        $dateTimeValue = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime($dateTimeString, $dateTimeFormat);

        $this->assertInstanceOf(DateTimeInterface::class, $dateTimeValue);
        $this->assertInstanceOf(DateTimeInterface::class, $dateTimeValue);
        $this->assertSame('02', $dateTimeValue->format('d'));
        $this->assertSame('02', $dateTimeValue->format('m'));
        $this->assertSame('2020', $dateTimeValue->format('Y'));
        $this->assertSame('10', $dateTimeValue->format('h'));
        $this->assertSame('31', $dateTimeValue->format('i'));
        $this->assertSame('45', $dateTimeValue->format('s'));

        $dateTimeString = '202002';
        $dateTimeFormat = '610';
        $dateTimeValue = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime($dateTimeString, $dateTimeFormat);

        $this->assertInstanceOf(DateTimeInterface::class, $dateTimeValue);
        $this->assertInstanceOf(DateTimeInterface::class, $dateTimeValue);
        $this->assertSame('01', $dateTimeValue->format('d'));
        $this->assertSame('02', $dateTimeValue->format('m'));
        $this->assertSame('2020', $dateTimeValue->format('Y'));
        $this->assertSame('12', $dateTimeValue->format('h'));
        $this->assertSame('00', $dateTimeValue->format('i'));
        $this->assertSame('00', $dateTimeValue->format('s'));

        $dateTimeString = '19700101';
        $dateTimeFormat = '999';
        $dateTimeValue = InvoiceSuiteDateTimeUtils::convertZfFxDateStringToDateTime($dateTimeString, $dateTimeFormat);

        $this->assertNotInstanceOf(DateTimeInterface::class, $dateTimeValue);
    }

    public function testInvoiceSuiteFloatUtilsIsNullOrEmpty(): void
    {
        $floatValue = null;

        $this->assertTrue(InvoiceSuiteFloatUtils::floatIsNullOrEmpty($floatValue));

        $floatValue = 1.0;

        $this->assertFalse(InvoiceSuiteFloatUtils::floatIsNullOrEmpty($floatValue));
    }

    public function testInvoiceSuiteFloatUtilsAllIsNullOrEmpty(): void
    {
        $floatValues = [null, null];

        $this->assertTrue(InvoiceSuiteFloatUtils::allIsNullOrEmpty($floatValues));

        $floatValues = [null, 1.0];

        $this->assertFalse(InvoiceSuiteFloatUtils::allIsNullOrEmpty($floatValues));
    }

    public function testInvoiceSuiteFloatUtilsOneIsNullOrEmpty(): void
    {
        $floatValues = [null, null];

        $this->assertTrue(InvoiceSuiteFloatUtils::oneIsNullOrEmpty($floatValues));

        $floatValues = [null, 1.0];

        $this->assertTrue(InvoiceSuiteFloatUtils::oneIsNullOrEmpty($floatValues));

        $floatValues = [1.0, 2.0];

        $this->assertFalse(InvoiceSuiteFloatUtils::oneIsNullOrEmpty($floatValues));
    }

    public function testInvoiceSuiteFloatUtilsAsNullWhenEmpty(): void
    {
        $floatValue = null;

        $this->assertNull(InvoiceSuiteFloatUtils::asNullWhenEmpty($floatValue));

        $floatValue = 1.0;

        $this->assertNotNull(InvoiceSuiteFloatUtils::asNullWhenEmpty($floatValue));
    }

    public function testInvoiceSuiteStringUtilsIsNullOrEmpty(): void
    {
        $stringValue = null;

        $this->assertTrue(InvoiceSuiteStringUtils::stringIsNullOrEmpty($stringValue));

        $stringValue = 'A';

        $this->assertFalse(InvoiceSuiteStringUtils::stringIsNullOrEmpty($stringValue));
    }

    public function testInvoiceSuiteStringUtilsAllIsNullOrEmpty(): void
    {
        $stringValues = [null, null];

        $this->assertTrue(InvoiceSuiteStringUtils::allIsNullOrEmpty($stringValues));

        $stringValues = [null, 'A'];

        $this->assertFalse(InvoiceSuiteStringUtils::allIsNullOrEmpty($stringValues));
    }

    public function testInvoiceSuiteStringUtilsOneIsNullOrEmpty(): void
    {
        $stringValues = [null, null];

        $this->assertTrue(InvoiceSuiteStringUtils::oneIsNullOrEmpty($stringValues));

        $stringValues = [null, 'A'];

        $this->assertTrue(InvoiceSuiteStringUtils::oneIsNullOrEmpty($stringValues));

        $stringValues = ['A', 'B'];

        $this->assertFalse(InvoiceSuiteStringUtils::oneIsNullOrEmpty($stringValues));
    }

    public function testInvoiceSuiteStringUtilsAsNullWhenEmpty(): void
    {
        $stringValue = null;

        $this->assertNull(InvoiceSuiteStringUtils::asNullWhenEmpty($stringValue));

        $stringValue = 'A';

        $this->assertNotNull(InvoiceSuiteStringUtils::asNullWhenEmpty($stringValue));
    }

    public function testInvoiceSuiteStringUtilsCreateGuid(): void
    {
        $guid_regex = '/^(?:\{{0,1}(?:[0-9a-fA-F]){8}-(?:[0-9a-fA-F]){4}-(?:[0-9a-fA-F]){4}-(?:[0-9a-fA-F]){4}-(?:[0-9a-fA-F]){12}\}{0,1})$/';

        $this->assertMatchesRegularExpression($guid_regex, InvoiceSuiteStringUtils::createGuid());
        $this->assertMatchesRegularExpression($guid_regex, InvoiceSuiteStringUtils::createGuid(false));
    }

    public function testInvoiceSuiteStringUtilsLcFirst(): void
    {
        $stringValue = 'abc';

        $this->assertSame('abc', InvoiceSuiteStringUtils::lcFirst($stringValue));

        $stringValue = 'Abc';

        $this->assertSame('abc', InvoiceSuiteStringUtils::lcFirst($stringValue));

        $stringValue = '';

        $this->assertSame('', InvoiceSuiteStringUtils::lcFirst($stringValue));
    }

    public function testInvoiceSuiteStringUtilsUcFirst(): void
    {
        $stringValue = 'abc';

        $this->assertSame('Abc', InvoiceSuiteStringUtils::ucFirst($stringValue));

        $stringValue = 'Abc';

        $this->assertSame('Abc', InvoiceSuiteStringUtils::ucFirst($stringValue));

        $stringValue = '';

        $this->assertSame('', InvoiceSuiteStringUtils::ucFirst($stringValue));
    }

    public function testInvoiceSuiteStringUtilsEquals(): void
    {
        $this->assertTrue(InvoiceSuiteStringUtils::equals('abc', 'abc'));
        $this->assertTrue(InvoiceSuiteStringUtils::equals('def', 'def'));
        $this->assertTrue(InvoiceSuiteStringUtils::equals('XYZ', 'XYZ'));
        $this->assertFalse(InvoiceSuiteStringUtils::equals('xyz', 'XYZ'));
        $this->assertTrue(InvoiceSuiteStringUtils::equals('', ''));
    }

    public function testInvoiceSuiteStringUtilsEqualsNoCase(): void
    {
        $this->assertTrue(InvoiceSuiteStringUtils::equalsNoCase('abc', 'abc'));
        $this->assertTrue(InvoiceSuiteStringUtils::equalsNoCase('def', 'def'));
        $this->assertTrue(InvoiceSuiteStringUtils::equalsNoCase('XYZ', 'XYZ'));
        $this->assertTrue(InvoiceSuiteStringUtils::equalsNoCase('xyz', 'XYZ'));
        $this->assertTrue(InvoiceSuiteStringUtils::equalsNoCase('', ''));
    }

    public function testInvoiceSuiteStringUtilsContains(): void
    {
        $this->assertTrue(InvoiceSuiteStringUtils::contains('xxabcxx', 'abc'));
        $this->assertFalse(InvoiceSuiteStringUtils::contains('xxabcxx', 'def'));
        $this->assertFalse(InvoiceSuiteStringUtils::contains('xxabcxx', 'ABC'));
    }

    public function testInvoiceSuiteStringUtilsContainsNoCase(): void
    {
        $this->assertTrue(InvoiceSuiteStringUtils::containsNoCase('xxabcxx', 'abc'));
        $this->assertFalse(InvoiceSuiteStringUtils::containsNoCase('xxabcxx', 'def'));
        $this->assertTrue(InvoiceSuiteStringUtils::containsNoCase('xxabcxx', 'ABC'));
    }

    public function testInvoiceSuiteStringUtilsReplace(): void
    {
        $this->assertSame('xxabcxx', InvoiceSuiteStringUtils::replace('yyy', 'abc', 'xxyyyxx'));
        $this->assertSame('xxyyyxx', InvoiceSuiteStringUtils::replace('def', 'abc', 'xxyyyxx'));
    }

    public function testInvoiceSuiteStringUtilsEndsWith(): void
    {
        $this->assertTrue(InvoiceSuiteStringUtils::endsWith('teststring', 'string'));
        $this->assertFalse(InvoiceSuiteStringUtils::endsWith('teststring', 'dummmy'));
        $this->assertFalse(InvoiceSuiteStringUtils::endsWith('teststring', 'String'));
    }

    public function testInvoiceSuiteStringUtilsStartsWith(): void
    {
        $this->assertTrue(InvoiceSuiteStringUtils::startsWith('teststring', 'test'));
        $this->assertFalse(InvoiceSuiteStringUtils::startsWith('secondstring', 'test'));
        $this->assertFalse(InvoiceSuiteStringUtils::startsWith('teststring', 'Test'));
    }

    public function testInvoiceSuiteStringUtilsTrim(): void
    {
        $this->assertSame('abc', InvoiceSuiteStringUtils::trim(' abc '));
        $this->assertSame('abc', InvoiceSuiteStringUtils::trim('abc'));
    }

    public function testInvoiceSuiteStringUtilsTrimEnd(): void
    {
        $this->assertSame(' abc', InvoiceSuiteStringUtils::trimEnd(' abc '));
        $this->assertSame('abc', InvoiceSuiteStringUtils::trimEnd('abc'));
    }

    public function testInvoiceSuiteStringUtilsTrimStart(): void
    {
        $this->assertSame('abc ', InvoiceSuiteStringUtils::trimStart(' abc '));
        $this->assertSame('abc', InvoiceSuiteStringUtils::trimStart('abc'));
    }

    public function testInvoiceSuiteStringUtilsIs(): void
    {
        $this->assertTrue(InvoiceSuiteStringUtils::is('abc'));
        $this->assertFalse(InvoiceSuiteStringUtils::is(1.0));
        $this->assertFalse(InvoiceSuiteStringUtils::is(null));
        $this->assertFalse(InvoiceSuiteStringUtils::is([]));

        $testVar = 'test';
        $this->assertTrue(InvoiceSuiteStringUtils::is($testVar));

        $testVar = 1.0;
        $this->assertFalse(InvoiceSuiteStringUtils::is($testVar));
    }

    public function testInvoiceSuiteStringUtilsTranslate(): void
    {
        $this->assertSame('1d2e3f', InvoiceSuiteStringUtils::translate('1a2b3c', 'abc', 'def'));
        $this->assertSame('1dd2ee3ff', InvoiceSuiteStringUtils::translate('1aa2bb3cc', 'abc', 'def'));
        $this->assertSame('1x2y3z', InvoiceSuiteStringUtils::translate('1x2y3z', 'abc', 'def'));
    }

    public function testInvoiceSuiteStringUtilsTranslateArray(): void
    {
        $this->assertSame('My name is John', InvoiceSuiteStringUtils::translateArray('My name is Robert', ['Robert' => 'John']));
        $this->assertSame('My name is Martin', InvoiceSuiteStringUtils::translateArray('My name is Martin', ['Robert' => 'John']));
        $this->assertSame('My name is John', InvoiceSuiteStringUtils::translateArray('My name is {{name}}', ['{{name}}' => 'John']));
    }

    public function testInvoiceSuiteStringUtilsMime(): void
    {
        $jsonContent = '{"invoice":123}';
        $jsonContent2 = '[{"invoice":123}]';
        $jsonConentInvalid = '123';
        $jsonConentInvalid2 = '{"invoice":';
        $xmlContent = '<?xml version="1.0"?><invoice/>';
        $xmlContent2 = '<invoice/>';
        $xmlContentInvalid = '<?xml version="1.0"?><invoice>';
        $pdfContent = InvoiceSuiteFileUtils::getContentFromFile(__DIR__ . '/../../assets/pdf_plain.pdf');

        $this->assertSame('text/xml', InvoiceSuiteStringUtils::getMimeTypeFromString($xmlContent));

        $this->assertTrue(InvoiceSuiteStringUtils::isJsonString($jsonContent));
        $this->assertTrue(InvoiceSuiteStringUtils::isXmlString($xmlContent));
        $this->assertTrue(InvoiceSuiteStringUtils::isPdfString($pdfContent));
        $this->assertFalse(InvoiceSuiteStringUtils::isJsonString($xmlContent));
        $this->assertFalse(InvoiceSuiteStringUtils::isXmlString($jsonContent));
        $this->assertFalse(InvoiceSuiteStringUtils::isPdfString($xmlContent));

        $this->assertTrue(InvoiceSuiteStringUtils::isJsonString($jsonContent2));
        $this->assertFalse(InvoiceSuiteStringUtils::isJsonString($jsonConentInvalid));
        $this->assertFalse(InvoiceSuiteStringUtils::isJsonString($jsonConentInvalid2));
        $this->assertTrue(InvoiceSuiteStringUtils::isXmlString($xmlContent2));
        $this->assertFalse(InvoiceSuiteStringUtils::isXmlString($xmlContentInvalid));
    }

    public function testInvoiceSuitePointerUtilsFirst(): void
    {
        InvoiceSuitePointerUtils::first('ptr1');
        InvoiceSuitePointerUtils::first('ptr2');

        $this->assertSame(0, InvoiceSuitePointerUtils::getValue('ptr1'));
        $this->assertSame(0, InvoiceSuitePointerUtils::getValue('ptr2'));
        $this->assertSame(0, InvoiceSuitePointerUtils::getValue('ptr3'));
    }

    public function testInvoiceSuitePointerUtilsNext(): void
    {
        InvoiceSuitePointerUtils::next('ptr1');
        InvoiceSuitePointerUtils::next('ptr2');
        InvoiceSuitePointerUtils::next('ptr3');

        $this->assertSame(1, InvoiceSuitePointerUtils::getValue('ptr1'));
        $this->assertSame(1, InvoiceSuitePointerUtils::getValue('ptr2'));
        $this->assertSame(1, InvoiceSuitePointerUtils::getValue('ptr3'));

        InvoiceSuitePointerUtils::next('ptr1');
        InvoiceSuitePointerUtils::next('ptr2');
        InvoiceSuitePointerUtils::next('ptr3');

        $this->assertSame(2, InvoiceSuitePointerUtils::getValue('ptr1'));
        $this->assertSame(2, InvoiceSuitePointerUtils::getValue('ptr2'));
        $this->assertSame(2, InvoiceSuitePointerUtils::getValue('ptr3'));
    }

    public function testInvoiceSuitePointerUtilsPrev(): void
    {
        InvoiceSuitePointerUtils::prev('ptr1');
        InvoiceSuitePointerUtils::prev('ptr2');
        InvoiceSuitePointerUtils::prev('ptr3');

        $this->assertSame(1, InvoiceSuitePointerUtils::getValue('ptr1'));
        $this->assertSame(1, InvoiceSuitePointerUtils::getValue('ptr2'));
        $this->assertSame(1, InvoiceSuitePointerUtils::getValue('ptr3'));
    }

    public function testInvoiceSuitePointerUtilsReset(): void
    {
        InvoiceSuitePointerUtils::reset();

        $this->assertSame(0, InvoiceSuitePointerUtils::getValue('ptr1'));
        $this->assertSame(0, InvoiceSuitePointerUtils::getValue('ptr2'));
        $this->assertSame(0, InvoiceSuitePointerUtils::getValue('ptr3'));
    }

    public function testInvoiceSuitePointerUtilsResetSingle(): void
    {
        $this->assertSame(0, InvoiceSuitePointerUtils::getValue('ptr1'));
        $this->assertSame(0, InvoiceSuitePointerUtils::getValue('ptr2'));
        $this->assertSame(0, InvoiceSuitePointerUtils::getValue('ptr3'));

        InvoiceSuitePointerUtils::next('ptr1');
        InvoiceSuitePointerUtils::next('ptr2');
        InvoiceSuitePointerUtils::next('ptr3');

        $this->assertSame(1, InvoiceSuitePointerUtils::getValue('ptr1'));
        $this->assertSame(1, InvoiceSuitePointerUtils::getValue('ptr2'));
        $this->assertSame(1, InvoiceSuitePointerUtils::getValue('ptr3'));

        InvoiceSuitePointerUtils::resetSingle('ptr1');

        $this->assertSame(0, InvoiceSuitePointerUtils::getValue('ptr1'));
        $this->assertSame(1, InvoiceSuitePointerUtils::getValue('ptr2'));
        $this->assertSame(1, InvoiceSuitePointerUtils::getValue('ptr3'));
    }

    public function testInvoiceSuitePointerUtilsHas(): void
    {
        InvoiceSuitePointerUtils::reset();

        $this->assertTrue(InvoiceSuitePointerUtils::has([1, 2, 3], 'ptr1'));

        InvoiceSuitePointerUtils::next('ptr1');

        $this->assertTrue(InvoiceSuitePointerUtils::has([1, 2, 3], 'ptr1'));

        InvoiceSuitePointerUtils::next('ptr1');

        $this->assertTrue(InvoiceSuitePointerUtils::has([1, 2, 3], 'ptr1'));

        InvoiceSuitePointerUtils::next('ptr1');

        $this->assertFalse(InvoiceSuitePointerUtils::has([1, 2, 3], 'ptr1'));
    }

    public function testInvoiceSuitePointerUtilsHasFirst(): void
    {
        InvoiceSuitePointerUtils::reset();

        $this->assertTrue(InvoiceSuitePointerUtils::hasFirst([1, 2, 3], 'ptr1'));
        $this->assertFalse(InvoiceSuitePointerUtils::hasFirst([], 'ptr1'));
    }

    public function testInvoiceSuitePointerUtilsHasNext(): void
    {
        InvoiceSuitePointerUtils::reset();

        $this->assertTrue(InvoiceSuitePointerUtils::hasNext([1, 2, 3], 'ptr1'));
        $this->assertFalse(InvoiceSuitePointerUtils::hasNext([], 'ptr1'));

        $this->assertTrue(InvoiceSuitePointerUtils::hasNext([1, 2, 3], 'ptr1'));
        $this->assertFalse(InvoiceSuitePointerUtils::hasNext([], 'ptr1'));

        $this->assertFalse(InvoiceSuitePointerUtils::hasNext([1, 2, 3], 'ptr1'));
        $this->assertFalse(InvoiceSuitePointerUtils::hasNext([], 'ptr1'));
    }

    public function testInvoiceSuiteContentTypeResolverResolveContentType(): void
    {
        $this->assertNotInstanceOf(InvoiceSuiteContentType::class, InvoiceSuiteContentTypeResolver::resolveContentType(''));

        $this->assertInstanceOf(InvoiceSuiteContentType::class, InvoiceSuiteContentTypeResolver::resolveContentType('{"a":1,"b":"x"}'));
        $this->assertSame(InvoiceSuiteContentType::JSON, InvoiceSuiteContentTypeResolver::resolveContentType('{"a":1,"b":"x"}'));

        $this->assertInstanceOf(InvoiceSuiteContentType::class, InvoiceSuiteContentTypeResolver::resolveContentType('<xml><dummy></dummy></xml>'));
        $this->assertSame(InvoiceSuiteContentType::XML, InvoiceSuiteContentTypeResolver::resolveContentType('<xml><dummy></dummy></xml>'));

        $this->assertNotInstanceOf(InvoiceSuiteContentType::class, InvoiceSuiteContentTypeResolver::resolveContentType('{"a":1,"b":"x"'));

        $this->assertNotInstanceOf(InvoiceSuiteContentType::class, InvoiceSuiteContentTypeResolver::resolveContentType('<xml><dummy></dummy>'));
    }

    public function testInvoiceSuiteAttachmentFromFile(): void
    {
        $attachment = InvoiceSuiteAttachment::fromFile(__DIR__ . '/../../assets/01_InvoiceSuiteAttachment_1.txt');

        $this->assertInstanceOf(InvoiceSuiteAttachment::class, $attachment);
        $this->assertTrue($attachment->isFileAttachment());
        $this->assertTrue($attachment->isBinaryAttachment());
        $this->assertSame('This is a test', $attachment->getRawContent());
        $this->assertSame('VGhpcyBpcyBhIHRlc3Q=', $attachment->getContent());
        $this->assertSame('text/plain', $attachment->getContentMimeType());
        $this->assertSame('01_InvoiceSuiteAttachment_1.txt', $attachment->getFilename());

        $attachment = InvoiceSuiteAttachment::fromFile(__DIR__ . '/../../assets/01_InvoiceSuiteAttachment_2.txt');

        $this->assertInstanceOf(InvoiceSuiteAttachment::class, $attachment);
        $this->assertTrue($attachment->isFileAttachment());
        $this->assertTrue($attachment->isBinaryAttachment());
        $this->assertSame('{"a":"b","c":2}', $attachment->getRawContent());
        $this->assertSame('eyJhIjoiYiIsImMiOjJ9', $attachment->getContent());
        $this->assertSame('application/json', $attachment->getContentMimeType());
        $this->assertSame('01_InvoiceSuiteAttachment_2.json', $attachment->getFilename());

        $this->expectException(InvoiceSuiteFileNotFoundException::class);

        InvoiceSuiteAttachment::fromFile(__DIR__ . '/../../assets/01_InvoiceSuiteAttachment_3.txt');
    }

    public function testInvoiceSuiteAttachmentFromBinaryString(): void
    {
        $attachment = InvoiceSuiteAttachment::fromBinaryString('This is a test', 'test.txt');

        $this->assertInstanceOf(InvoiceSuiteAttachment::class, $attachment);
        $this->assertTrue($attachment->isBinaryStringAttachment());
        $this->assertTrue($attachment->isBinaryAttachment());
        $this->assertSame('This is a test', $attachment->getRawContent());
        $this->assertSame('VGhpcyBpcyBhIHRlc3Q=', $attachment->getContent());
        $this->assertSame('text/plain', $attachment->getContentMimeType());
        $this->assertSame('test.txt', $attachment->getFilename());

        $attachment = InvoiceSuiteAttachment::fromBinaryString('{"a":"b","c":2}', 'test.txt');

        $this->assertInstanceOf(InvoiceSuiteAttachment::class, $attachment);
        $this->assertTrue($attachment->isBinaryStringAttachment());
        $this->assertTrue($attachment->isBinaryAttachment());
        $this->assertSame('{"a":"b","c":2}', $attachment->getRawContent());
        $this->assertSame('eyJhIjoiYiIsImMiOjJ9', $attachment->getContent());
        $this->assertSame('application/json', $attachment->getContentMimeType());
        $this->assertSame('test.json', $attachment->getFilename());
    }

    public function testInvoiceSuiteAttachmentFromBase64String(): void
    {
        $attachment = InvoiceSuiteAttachment::fromBase64String('VGhpcyBpcyBhIHRlc3Q=', 'test.txt');

        $this->assertInstanceOf(InvoiceSuiteAttachment::class, $attachment);
        $this->assertTrue($attachment->isBase64StringAttachment());
        $this->assertTrue($attachment->isBinaryAttachment());
        $this->assertSame('This is a test', $attachment->getRawContent());
        $this->assertSame('VGhpcyBpcyBhIHRlc3Q=', $attachment->getContent());
        $this->assertSame('text/plain', $attachment->getContentMimeType());
        $this->assertSame('test.txt', $attachment->getFilename());

        $attachment = InvoiceSuiteAttachment::fromBase64String('eyJhIjoiYiIsImMiOjJ9', 'test.txt');

        $this->assertTrue($attachment->isBase64StringAttachment());
        $this->assertTrue($attachment->isBinaryAttachment());
        $this->assertSame('{"a":"b","c":2}', $attachment->getRawContent());
        $this->assertSame('eyJhIjoiYiIsImMiOjJ9', $attachment->getContent());
        $this->assertSame('application/json', $attachment->getContentMimeType());
        $this->assertSame('test.json', $attachment->getFilename());

        $this->expectException(InvoiceSuiteInvalidArgumentException::class);
        $this->expectExceptionMessage('Not a BASE64 string');

        InvoiceSuiteAttachment::fromBase64String('{"a":"b","c":2}', 'test.txt');
    }

    public function testInvoiceSuiteAttachmentFromUrl(): void
    {
        $attachment = InvoiceSuiteAttachment::fromUrl('http://some.url');

        $this->assertInstanceOf(InvoiceSuiteAttachment::class, $attachment);
        $this->assertFalse($attachment->isBase64StringAttachment());
        $this->assertTrue($attachment->isUrlAttachment());
        $this->assertFalse($attachment->isBinaryAttachment());
        $this->assertSame('http://some.url', $attachment->getRawContent());
        $this->assertSame('http://some.url', $attachment->getContent());
        $this->assertFalse($attachment->getContentMimeType());
        $this->assertFalse($attachment->getFilename());

        // $this->expectException(InvoiceSuiteInvalidArgumentException::class);
        // $this->expectExceptionMessage('Not a valid URL: Dummy');

        // InvoiceSuiteAttachment::fromUrl('Dummy');
    }

    public function testInvoiceSuiteAttachmentCsvNativeFormatFromFile(): void
    {
        $attachment = InvoiceSuiteAttachment::fromFile(__DIR__ . '/../../assets/01_InvoiceSuiteAttachment_3.csv');

        $this->assertInstanceOf(InvoiceSuiteAttachment::class, $attachment);
        $this->assertTrue($attachment->isFileAttachment());
        $this->assertTrue($attachment->isBinaryAttachment());
        $this->assertSame('text/csv', $attachment->getContentMimeType());
        $this->assertSame('01_InvoiceSuiteAttachment_3.csv', $attachment->getFilename());
    }

    public function testInvoiceSuiteAttachmentCsvNativeFormatFromBinaryString(): void
    {
        $csvContent = (string) file_get_contents(__DIR__ . '/../../assets/01_InvoiceSuiteAttachment_3.csv');
        $attachment = InvoiceSuiteAttachment::fromBinaryString($csvContent, '01_InvoiceSuiteAttachment_3.csv');

        $this->assertInstanceOf(InvoiceSuiteAttachment::class, $attachment);
        $this->assertTrue($attachment->isBinaryStringAttachment());
        $this->assertTrue($attachment->isBinaryAttachment());
        $this->assertSame('text/csv', $attachment->getContentMimeType());
        $this->assertSame('01_InvoiceSuiteAttachment_3.csv', $attachment->getFilename());
    }

    public function testInvoiceSuiteAttachmentCsvNativeFormatFromBase64String(): void
    {
        $csvContent = (string) file_get_contents(__DIR__ . '/../../assets/01_InvoiceSuiteAttachment_3.csv');
        $attachment = InvoiceSuiteAttachment::fromBase64String(base64_encode($csvContent), '01_InvoiceSuiteAttachment_3.csv');

        $this->assertInstanceOf(InvoiceSuiteAttachment::class, $attachment);
        $this->assertTrue($attachment->isBase64StringAttachment());
        $this->assertTrue($attachment->isBinaryAttachment());
        $this->assertSame('text/csv', $attachment->getContentMimeType());
        $this->assertSame('01_InvoiceSuiteAttachment_3.csv', $attachment->getFilename());
    }

    public function testInvoiceSuiteAttachmentCsvCustomFormatFromFile(): void
    {
        $attachment = InvoiceSuiteAttachment::fromFile(__DIR__ . '/../../assets/01_InvoiceSuiteAttachment_4.csv');

        $this->assertInstanceOf(InvoiceSuiteAttachment::class, $attachment);
        $this->assertTrue($attachment->isFileAttachment());
        $this->assertTrue($attachment->isBinaryAttachment());
        $this->assertSame('text/csv', $attachment->getContentMimeType());
        $this->assertSame('01_InvoiceSuiteAttachment_4.csv', $attachment->getFilename());
    }

    public function testInvoiceSuiteAttachmentCsvCustomFormatFromBinaryString(): void
    {
        $csvContent = (string) file_get_contents(__DIR__ . '/../../assets/01_InvoiceSuiteAttachment_4.csv');
        $attachment = InvoiceSuiteAttachment::fromBinaryString($csvContent, '01_InvoiceSuiteAttachment_4.csv');

        $this->assertInstanceOf(InvoiceSuiteAttachment::class, $attachment);
        $this->assertTrue($attachment->isBinaryStringAttachment());
        $this->assertTrue($attachment->isBinaryAttachment());
        $this->assertSame('text/csv', $attachment->getContentMimeType());
        $this->assertSame('01_InvoiceSuiteAttachment_4.csv', $attachment->getFilename());
    }

    public function testInvoiceSuiteAttachmentCsvCustomFormatFromBase64String(): void
    {
        $csvContent = (string) file_get_contents(__DIR__ . '/../../assets/01_InvoiceSuiteAttachment_4.csv');
        $attachment = InvoiceSuiteAttachment::fromBase64String(base64_encode($csvContent), '01_InvoiceSuiteAttachment_4.csv');

        $this->assertInstanceOf(InvoiceSuiteAttachment::class, $attachment);
        $this->assertTrue($attachment->isBase64StringAttachment());
        $this->assertTrue($attachment->isBinaryAttachment());
        $this->assertSame('text/csv', $attachment->getContentMimeType());
        $this->assertSame('01_InvoiceSuiteAttachment_4.csv', $attachment->getFilename());
    }

    public function testInvoiceSuiteClassFinderFactory(): void
    {
        $previousDiscoveryNamespaces = InvoiceSuiteSettings::getDiscoveryNamespaces();
        $cacheFullFilename = $this->getClassFinderCacheFilename(InvoiceSuiteAbstractDocumentFormatProvider::class, ['horstoeko\invoicesuite']);
        $peppolCacheFullFilename = $this->getClassFinderCacheFilename(InvoiceSuiteAbstractDocumentFormatProvider::class, ['horstoeko\invoicesuite\documents\providers\peppol']);
        $classFinder = InvoiceSuiteClassFinder::factory();

        $this->registerFileForTestMethodTeardown($cacheFullFilename);
        $this->registerFileForTestMethodTeardown($peppolCacheFullFilename);

        @unlink($cacheFullFilename);
        @unlink($peppolCacheFullFilename);

        try {
            InvoiceSuiteSettings::setDefaultDiscoveryNamespaces();

            $classFinder->init();

            // Factory calls return the same instance

            $this->assertInstanceOf(InvoiceSuiteClassFinder::class, $classFinder);
            $this->assertSame($classFinder, InvoiceSuiteClassFinder::factory());

            // Discovery without a file cache finds all built-in providers

            $defaultProviderClasses = $classFinder->getClassesWhenItsSubClassOf(InvoiceSuiteAbstractDocumentFormatProvider::class, true);

            $this->assertCount(22, $defaultProviderClasses);
            $this->assertContains(InvoiceSuitePeppol30InvoiceProvider::class, $defaultProviderClasses);
            $this->assertContains(InvoiceSuiteZfFxComfortProvider::class, $defaultProviderClasses);
            $this->assertContains(InvoiceSuitePeppol30CiusNlInvoiceProvider::class, $defaultProviderClasses);
            $this->assertContains(InvoiceSuitePeppol30CiusNlCreditNoteProvider::class, $defaultProviderClasses);
            $this->assertContains(InvoiceSuitePeppol30CiusAtInvoiceProvider::class, $defaultProviderClasses);
            $this->assertContains(InvoiceSuitePeppol30CiusAtCreditNoteProvider::class, $defaultProviderClasses);
            $this->assertFileDoesNotExist($cacheFullFilename);

            // Clearing the finder removes its class list and in-memory results

            $classFinder->clear();

            $this->assertSame([], $classFinder->getClassesWhenItsSubClassOf(InvoiceSuiteAbstractDocumentFormatProvider::class));

            // Remove the empty result cache before reinitializing discovery

            $this->assertTrue(unlink($cacheFullFilename));
            $classFinder->init();

            $this->assertSame($defaultProviderClasses, $classFinder->getClassesWhenItsSubClassOf(InvoiceSuiteAbstractDocumentFormatProvider::class));
            $this->assertFileExists($cacheFullFilename);

            // An empty finder reads the existing file cache

            $classFinder->clear();

            $this->assertSame($defaultProviderClasses, $classFinder->getClassesWhenItsSubClassOf(InvoiceSuiteAbstractDocumentFormatProvider::class));

            // In-memory results remain available after the cache file is removed

            $this->assertTrue(unlink($cacheFullFilename));
            $this->assertSame($defaultProviderClasses, $classFinder->getClassesWhenItsSubClassOf(InvoiceSuiteAbstractDocumentFormatProvider::class));
            $this->assertFileDoesNotExist($cacheFullFilename);

            // Different namespace filters use separate cache files

            $classFinder->init();

            $this->assertSame($defaultProviderClasses, $classFinder->getClassesWhenItsSubClassOf(InvoiceSuiteAbstractDocumentFormatProvider::class));

            InvoiceSuiteSettings::setDiscoveryNamespaces(['horstoeko\invoicesuite\documents\providers\peppol']);

            $providerClasses = $classFinder->getClassesWhenItsSubClassOf(InvoiceSuiteAbstractDocumentFormatProvider::class);

            $this->assertSame([
                InvoiceSuitePeppol30CreditNoteProvider::class,
                InvoiceSuitePeppol30InvoiceProvider::class,
            ], $providerClasses);
            $this->assertFileExists($cacheFullFilename);
            $this->assertFileExists($peppolCacheFullFilename);

            // A namespace without providers returns no matches

            InvoiceSuiteSettings::setDiscoveryNamespaces(['horstoeko\invoicesuite\tests\doesnotexist']);

            $this->assertSame([], $classFinder->getClassesWhenItsSubClassOf(InvoiceSuiteAbstractDocumentFormatProvider::class, true));

            // Multiple namespace filters include two Peppol and six ZUGFeRD/Factur-X providers

            InvoiceSuiteSettings::setDiscoveryNamespaces([
                'horstoeko\invoicesuite\documents\providers\peppol',
                'horstoeko\invoicesuite\documents\providers\zffx',
            ]);

            $providerClasses = $classFinder->getClassesWhenItsSubClassOf(InvoiceSuiteAbstractDocumentFormatProvider::class, true);

            $this->assertCount(8, $providerClasses);
            $this->assertContains(InvoiceSuitePeppol30InvoiceProvider::class, $providerClasses);
            $this->assertContains(InvoiceSuiteZfFxComfortProvider::class, $providerClasses);

            // Clearing the file cache removes both namespace-specific files

            InvoiceSuiteClassFinder::clearCache();

            $this->assertFileDoesNotExist($cacheFullFilename);
            $this->assertFileDoesNotExist($peppolCacheFullFilename);
        } finally {
            InvoiceSuiteSettings::setDiscoveryNamespaces($previousDiscoveryNamespaces);
            $classFinder->init();
        }
    }

    /**
     * Verify the default cache directories and the serializer directory setting.
     *
     * @return void
     */
    public function testInvoiceSuitePaths(): void
    {
        $previousCacheRootDirectory = InvoiceSuiteSettings::getCacheRootDirectory();
        $previousClassFinderCacheDirectory = InvoiceSuiteSettings::getClassFinderCacheDirectory();
        $previousVisualizerCacheDirectory = InvoiceSuiteSettings::getVisualizerCacheDirectory();
        $previousSerializerCacheDirectory = InvoiceSuiteSettings::getSerializerCacheDirectory();

        try {
            InvoiceSuiteSettings::setCacheRootDirectory('');
            InvoiceSuiteSettings::setClassFinderCacheDirectory('');
            InvoiceSuiteSettings::setSerializerCacheDirectory('');
            InvoiceSuiteSettings::setVisualizerCacheDirectory('');

            $this->assertSame(InvoiceSuitePathUtils::combineAllPaths(InvoiceSuitePathUtils::getPrivateTempDirectory(), 'cache', 'classfinder'), InvoiceSuitePaths::resolveClassFinderCacheDirectory());
            $this->assertSame(InvoiceSuitePathUtils::combineAllPaths(InvoiceSuitePathUtils::getPrivateTempDirectory(), 'cache', 'jms'), InvoiceSuitePaths::resolveSerializerCacheDirectory());

            $this->assertSame('', InvoiceSuiteSettings::getVisualizerCacheDirectory());
            $this->assertFalse(InvoiceSuiteSettings::hasVisualizerCacheDirectory());
            $this->assertSame(InvoiceSuitePathUtils::combineAllPaths(InvoiceSuitePathUtils::getPrivateTempDirectory(), 'cache', 'visualizer'), InvoiceSuitePaths::resolveVisualizerCacheDirectory());

            InvoiceSuiteSettings::setSerializerCacheDirectory('custom-serializer-cache');

            $this->assertSame('custom-serializer-cache', InvoiceSuitePaths::resolveSerializerCacheDirectory());
            $this->assertSame(InvoiceSuitePathUtils::combineAllPaths(InvoiceSuitePathUtils::getPrivateTempDirectory(), 'cache', 'classfinder'), InvoiceSuitePaths::resolveClassFinderCacheDirectory());

            InvoiceSuiteSettings::setCacheRootDirectory('custom-cache-root');

            $this->assertSame(InvoiceSuitePathUtils::combineAllPaths('custom-cache-root', 'visualizer'), InvoiceSuitePaths::resolveVisualizerCacheDirectory());
            $this->assertSame(InvoiceSuitePathUtils::combineAllPaths('custom-cache-root', 'classfinder'), InvoiceSuitePaths::resolveClassFinderCacheDirectory());
            $this->assertSame('custom-serializer-cache', InvoiceSuitePaths::resolveSerializerCacheDirectory());

            InvoiceSuiteSettings::setVisualizerCacheDirectory('custom-visualizer-cache');

            $this->assertSame('custom-visualizer-cache', InvoiceSuiteSettings::getVisualizerCacheDirectory());
            $this->assertTrue(InvoiceSuiteSettings::hasVisualizerCacheDirectory());
            $this->assertSame('custom-visualizer-cache', InvoiceSuitePaths::resolveVisualizerCacheDirectory());
            $this->assertSame(InvoiceSuitePathUtils::combineAllPaths('custom-cache-root', 'classfinder'), InvoiceSuitePaths::resolveClassFinderCacheDirectory());
            $this->assertSame('custom-serializer-cache', InvoiceSuitePaths::resolveSerializerCacheDirectory());

            InvoiceSuiteSettings::setVisualizerCacheDirectory('');

            $this->assertFalse(InvoiceSuiteSettings::hasVisualizerCacheDirectory());
            $this->assertSame(InvoiceSuitePathUtils::combineAllPaths('custom-cache-root', 'visualizer'), InvoiceSuitePaths::resolveVisualizerCacheDirectory());
        } finally {
            InvoiceSuiteSettings::setCacheRootDirectory($previousCacheRootDirectory);
            InvoiceSuiteSettings::setClassFinderCacheDirectory($previousClassFinderCacheDirectory);
            InvoiceSuiteSettings::setVisualizerCacheDirectory($previousVisualizerCacheDirectory);
            InvoiceSuiteSettings::setSerializerCacheDirectory($previousSerializerCacheDirectory);
        }
    }

    public function testInvoiceSuiteFileUtils(): void
    {
        $this->assertTrue(InvoiceSuiteFileUtils::fileExists(__FILE__, true));
        $this->assertFalse(InvoiceSuiteFileUtils::fileExists(__FILE__ . '.xxx', true));

        $this->assertSame('SSBhbSBhIHRlc3RmaWxl', substr(InvoiceSuiteFileUtils::fileToBase64(__DIR__ . '/../../assets/99_FileUtilsTest_tobase64.txt'), 0, 20));
        $this->assertEquals(false, InvoiceSuiteFileUtils::fileToBase64(__FILE__ . '.xxx'));

        $sourceFilename = __DIR__ . '/../../assets/99_FileUtilsTest_tobase64.txt';
        $destinationFilename = __DIR__ . '/../../assets/encbase64.txt';
        $this->assertTrue(InvoiceSuiteFileUtils::fileToBase64File($sourceFilename, $destinationFilename));
        $this->assertTrue(InvoiceSuiteFileUtils::fileExists($destinationFilename));
        $destinationFilenameContent = file_get_contents($destinationFilename);
        $this->assertSame('SSBhbSBhIHRlc3RmaWxl', substr($destinationFilenameContent, 0, 20));
        @unlink($destinationFilename);

        $sourceFilename = __DIR__ . '/../../assets/tobase64_2.txt';
        $destinationFilename = __DIR__ . '/../../assets/encbase64_2.txt';
        $this->assertFalse(InvoiceSuiteFileUtils::fileToBase64File($sourceFilename, $destinationFilename));
        $this->assertFalse(InvoiceSuiteFileUtils::fileExists($destinationFilename));

        $sourceData = 'SSBhbSBhIHRlc3RmaWxlLiBEb24ndCBtb2RpZnkgbWUuLi4=';
        $destinationFilename = __DIR__ . '/../../assets/decbase64.txt';
        $this->assertTrue(InvoiceSuiteFileUtils::base64ToFile($sourceData, $destinationFilename));
        $this->assertTrue(InvoiceSuiteFileUtils::fileExists($destinationFilename));
        $destinationFilenameContent = file_get_contents($destinationFilename);
        $this->assertSame('I am a testfile. Don', substr($destinationFilenameContent, 0, 20));
        @unlink($destinationFilename);

        $sourceFilename = __DIR__ . '/../../assets/99_FileUtilsTest_base64.txt';
        $destinationFilename = __DIR__ . '/../../assets/decbase64.txt';
        $this->assertTrue(InvoiceSuiteFileUtils::base64FileToFile($sourceFilename, $destinationFilename));
        $this->assertTrue(InvoiceSuiteFileUtils::fileExists($destinationFilename));
        $destinationFilenameContent = file_get_contents($destinationFilename);
        $this->assertSame('I am a testfile. Don', substr($destinationFilenameContent, 0, 20));
        @unlink($destinationFilename);

        $this->assertSame('file.txt', InvoiceSuiteFileUtils::combineFilenameWithFileextension('file', 'txt'));
        $this->assertSame('file.txt', InvoiceSuiteFileUtils::combineFilenameWithFileextension('file.', 'txt'));
        $this->assertSame('file.txt', InvoiceSuiteFileUtils::combineFilenameWithFileextension('file.', '.txt'));
        $this->assertSame('file.txt', InvoiceSuiteFileUtils::combineFilenameWithFileextension('file..', 'txt'));
        $this->assertSame('file.txt', InvoiceSuiteFileUtils::combineFilenameWithFileextension('file..', '..txt'));
        $this->assertSame('file.x.txt', InvoiceSuiteFileUtils::combineFilenameWithFileextension('file.x', 'txt'));
        $this->assertSame('file.x.txt', InvoiceSuiteFileUtils::combineFilenameWithFileextension('file.x', '.txt'));
        $this->assertSame('/home/john/file.txt', InvoiceSuiteFileUtils::combineFilenameWithFileextension('/home/john/file', 'txt'));

        $this->assertSame('/home/john', InvoiceSuiteFileUtils::getFileDirectory('/home/john/file.txt'));
        $this->assertSame('/home/john', InvoiceSuiteFileUtils::getFileDirectory('/home/john/file.x.txt'));

        $this->assertSame('file.txt', InvoiceSuiteFileUtils::getFilenameWithExtension('/home/john/file.txt'));
        $this->assertSame('file.x.txt', InvoiceSuiteFileUtils::getFilenameWithExtension('/home/john/file.x.txt'));

        $this->assertSame('file', InvoiceSuiteFileUtils::getFilenameWithoutExtension('/home/john/file.txt'));
        $this->assertSame('file.x', InvoiceSuiteFileUtils::getFilenameWithoutExtension('/home/john/file.x.txt'));

        $this->assertSame('.txt', InvoiceSuiteFileUtils::getFileExtension('file.txt', true));
        $this->assertSame('.txt', InvoiceSuiteFileUtils::getFileExtension('file.x.txt', true));
        $this->assertSame('.txt', InvoiceSuiteFileUtils::getFileExtension('/home/john/file.x.txt', true));
        $this->assertSame('txt', InvoiceSuiteFileUtils::getFileExtension('file.txt'));
        $this->assertSame('txt', InvoiceSuiteFileUtils::getFileExtension('file.x.txt'));
        $this->assertSame('txt', InvoiceSuiteFileUtils::getFileExtension('/home/john/file.x.txt'));

        $ds = DIRECTORY_SEPARATOR;

        $this->assertSame(sprintf('.%sfile.new', $ds), InvoiceSuiteFileUtils::changeFileExtension('file.txt', 'new'));
        $this->assertSame(sprintf('.%sfile.new', $ds), InvoiceSuiteFileUtils::changeFileExtension('file.txt', '.new'));
        $this->assertSame(sprintf('%shome%sjohn%sfile.new', $ds, $ds, $ds), InvoiceSuiteFileUtils::changeFileExtension(sprintf('%shome%sjohn%sfile.txt', $ds, $ds, $ds), 'new'));
        $this->assertSame(sprintf('%shome%sjohn%sfile.new', $ds, $ds, $ds), InvoiceSuiteFileUtils::changeFileExtension(sprintf('%shome%sjohn%sfile.txt', $ds, $ds, $ds), '.new'));

        $this->assertSame(35, InvoiceSuiteFileUtils::getFileSize(__DIR__ . '/../../assets/99_FileUtilsTest_tobase64.txt'));
        $this->assertSame(0, InvoiceSuiteFileUtils::getFileSize(__DIR__ . '/../../assets/filenotexists.txt'));

        $this->assertSame(35, InvoiceSuiteFileUtils::getFileSizeFromBase64String('SSBhbSBhIHRlc3RmaWxlLiBEb24ndCBtb2RpZnkgbWUuLi4='));
        $this->assertSame(0, InvoiceSuiteFileUtils::getFileSizeFromBase64String(''));

        $this->assertFalse(InvoiceSuiteFileUtils::isReadableFile(''));
        $this->assertFalse(InvoiceSuiteFileUtils::isReadableFile('http://test.de'));
        $this->assertTrue(InvoiceSuiteFileUtils::isReadableFile(__DIR__ . '/../../assets/99_FileUtilsTest_tobase64.txt'));
        $this->assertFalse(InvoiceSuiteFileUtils::isReadableFile(__DIR__ . '/../../assets/filenotexists.txt'));

        $this->assertSame('text/plain', InvoiceSuiteFileUtils::getMimeTypeFromFile(__DIR__ . '/../../assets/99_FileUtilsTest_tobase64.txt'));
        $this->assertFalse(InvoiceSuiteFileUtils::getMimeTypeFromFile(__DIR__ . '/../../assets/filenotexists.txt'));

        $this->assertSame('', InvoiceSuiteFileUtils::getContentFromFileOrString(''));
        $this->assertSame('http://test.de', InvoiceSuiteFileUtils::getContentFromFileOrString('http://test.de'));
        $this->assertSame("I am a testfile. Don't modify me...", InvoiceSuiteFileUtils::getContentFromFileOrString(__DIR__ . '/../../assets/99_FileUtilsTest_tobase64.txt'));
        $this->assertSame(__DIR__ . '/../../assets/filenotexists.txt', InvoiceSuiteFileUtils::getContentFromFileOrString(__DIR__ . '/../../assets/filenotexists.txt'));

        $this->assertFalse(InvoiceSuiteFileUtils::isRunningFromPhar());
    }

    public function testInvoiceSuitePathUtils(): void
    {
        $ds = DIRECTORY_SEPARATOR;

        $this->assertSame(sprintf('%shome%suser%stest.txt', $ds, $ds, $ds), InvoiceSuitePathUtils::combinePathWithFile(sprintf('%shome%suser', $ds, $ds), 'test.txt'));
        $this->assertSame(sprintf('%shome%suser%stest.txt', $ds, $ds, $ds), InvoiceSuitePathUtils::combinePathWithFile(sprintf('%shome%suser%s', $ds, $ds, $ds), 'test.txt'));
        $this->assertSame(sprintf('%shome%suser%stest.txt', $ds, $ds, $ds), InvoiceSuitePathUtils::combinePathWithFile(sprintf('%shome%suser', $ds, $ds), $ds . 'test.txt'));

        $this->assertSame(sprintf('%shome%suser', $ds, $ds), InvoiceSuitePathUtils::combinePathWithPath($ds . 'home', 'user'));
        $this->assertSame(sprintf('%shome%suser', $ds, $ds), InvoiceSuitePathUtils::combinePathWithPath($ds . 'home', $ds . 'user'));
        $this->assertSame(sprintf('%shome%suser', $ds, $ds), InvoiceSuitePathUtils::combinePathWithPath(sprintf('%shome%s%s', $ds, $ds, $ds), $ds . 'user'));
        $this->assertSame(sprintf('%shome%suser', $ds, $ds), InvoiceSuitePathUtils::combinePathWithPath(sprintf('%shome%s%s', $ds, $ds, $ds), 'user'));

        $this->assertSame(sprintf('home%suser%sjohn', $ds, $ds), InvoiceSuitePathUtils::combineAllPaths('home', 'user', 'john'));
        $this->assertSame(sprintf('%shome%suser%sjohn', $ds, $ds, $ds), InvoiceSuitePathUtils::combineAllPaths($ds . 'home', 'user', 'john'));
        $this->assertSame(sprintf('%shome%suser%sjohn', $ds, $ds, $ds), InvoiceSuitePathUtils::combineAllPaths($ds . 'home', $ds . 'user', 'john'));
        $this->assertSame(sprintf('%shome%suser%sjohn', $ds, $ds, $ds), InvoiceSuitePathUtils::combineAllPaths($ds . 'home', $ds . 'user', $ds . 'john'));
        $this->assertSame(sprintf('%shome%suser%sjohn', $ds, $ds, $ds), InvoiceSuitePathUtils::combineAllPaths(sprintf('%shome%s%s', $ds, $ds, $ds), 'user', 'john'));
        $this->assertSame(sprintf('%shome%suser%sjohn', $ds, $ds, $ds), InvoiceSuitePathUtils::combineAllPaths(sprintf('%shome%s%s', $ds, $ds, $ds), sprintf('%suser%s%s', $ds, $ds, $ds), 'john'));
        $this->assertSame(sprintf('%shome%suser%sjohn', $ds, $ds, $ds), InvoiceSuitePathUtils::combineAllPaths(sprintf('%shome%s%s', $ds, $ds, $ds), sprintf('%suser%s%s', $ds, $ds, $ds), $ds . 'john'));

        $this->assertNotSame('', InvoiceSuitePathUtils::getHashedDirectory(3));
        $this->assertSame(3, substr_count(InvoiceSuitePathUtils::getHashedDirectory(3), DIRECTORY_SEPARATOR));
        $this->assertStringStartsWith(DIRECTORY_SEPARATOR, InvoiceSuitePathUtils::getHashedDirectory(3));
        $this->assertStringEndsNotWith(DIRECTORY_SEPARATOR, InvoiceSuitePathUtils::getHashedDirectory(3));

        $directoryException = null;

        try {
            InvoiceSuitePathUtils::getHashedDirectory(0);
        } catch (Exception $exception) {
            $directoryException = $exception;
        }

        $this->assertInstanceOf(Exception::class, $directoryException);

        $baseDirectory = InvoiceSuitePathUtils::combineAllPaths(__DIR__, 'test');
        $createdDirectory = InvoiceSuitePathUtils::createHashedDirectory($baseDirectory, 3);

        $this->assertIsString($createdDirectory);
        $this->assertNotSame('', InvoiceSuitePathUtils::getHashedDirectory(3));
        $this->assertSame(3, substr_count(InvoiceSuitePathUtils::getHashedDirectory(3), DIRECTORY_SEPARATOR));
        $this->assertStringStartsWith($ds, InvoiceSuitePathUtils::getHashedDirectory(3));
        $this->assertStringEndsNotWith($ds, InvoiceSuitePathUtils::getHashedDirectory(3));
        $this->assertDirectoryExists($createdDirectory);
        $this->assertFileExists($createdDirectory);

        InvoiceSuitePathUtils::recursiveRemoveDirectory($baseDirectory);

        $this->assertDirectoryDoesNotExist($createdDirectory);
        $this->assertFileDoesNotExist($createdDirectory);

        $temporaryDirectory = InvoiceSuitePathUtils::combineAllPaths(InvoiceSuitePathUtils::getTempDirectory(), 'invoicesuite-path-utils-' . InvoiceSuiteStringUtils::createGuid());
        $nestedDirectory = InvoiceSuitePathUtils::combineAllPaths($temporaryDirectory, 'parent', 'child');

        $this->assertSame(sys_get_temp_dir(), InvoiceSuitePathUtils::getTempDirectory());

        $privateDirectory = InvoiceSuitePathUtils::getPrivateTempDirectory();

        $this->assertDirectoryExists($privateDirectory);
        $this->assertTrue(InvoiceSuitePathUtils::isWritableDirectory($privateDirectory));
        $this->assertFalse(is_link($privateDirectory));
        $this->assertSame($privateDirectory, InvoiceSuitePathUtils::getPrivateTempDirectory());

        if ('Windows' !== PHP_OS_FAMILY) {
            $this->assertSame(0700, fileperms($privateDirectory) & 0777);
        }

        $this->assertTrue(InvoiceSuitePathUtils::isDirectory(InvoiceSuitePathUtils::getTempDirectory()));
        $this->assertFalse(InvoiceSuitePathUtils::isDirectory(__FILE__));
        $this->assertFalse(InvoiceSuitePathUtils::isDirectory($temporaryDirectory));

        try {
            $this->assertTrue(InvoiceSuitePathUtils::createDirectory($temporaryDirectory));
            $this->assertTrue(InvoiceSuitePathUtils::isDirectory($temporaryDirectory));

            $this->assertTrue(InvoiceSuitePathUtils::createDirectory(directory: $nestedDirectory, recursive: true));
            $this->assertDirectoryExists($nestedDirectory);
            $this->assertSame(['.', '..', 'parent'], InvoiceSuitePathUtils::scanDirectory($temporaryDirectory));
            $this->assertSame(['parent', '..', '.'], InvoiceSuitePathUtils::scanDirectory($temporaryDirectory, SCANDIR_SORT_DESCENDING));
            $this->assertTrue(InvoiceSuitePathUtils::removeDirectory($nestedDirectory));
            $this->assertDirectoryDoesNotExist($nestedDirectory);

            $process = new Process([PHP_BINARY, '-d', 'sys_temp_dir=' . $temporaryDirectory, '-r', 'require $argv[1]; echo \horstoeko\invoicesuite\utils\InvoiceSuitePathUtils::getPrivateTempDirectory();', __DIR__ . '/../../../vendor/autoload.php']);
            $process->mustRun();

            $privateDirectory = $process->getOutput();

            $this->assertSame(realpath($temporaryDirectory), dirname($privateDirectory));
            $this->assertDirectoryExists($privateDirectory);

            $this->assertTrue(InvoiceSuitePathUtils::removeDirectory($privateDirectory));
            file_put_contents($privateDirectory, 'Existing file');

            $process->mustRun();

            $this->assertNotSame($privateDirectory, $process->getOutput());
            $this->assertSame(realpath($temporaryDirectory), dirname($process->getOutput()));
            $this->assertDirectoryExists($process->getOutput());
            $this->assertSame('Existing file', file_get_contents($privateDirectory));

            if ('Windows' !== PHP_OS_FAMILY) {
                $this->assertSame(0700, fileperms($process->getOutput()) & 0777);
            }
        } finally {
            if (InvoiceSuitePathUtils::isDirectory($temporaryDirectory)) {
                InvoiceSuitePathUtils::recursiveRemoveDirectory($temporaryDirectory);
            }
        }

        $this->assertFalse(InvoiceSuitePathUtils::isDirectory($temporaryDirectory));
    }

    /**
     * Verify that independent PHP processes honor the same cache directory lock.
     *
     * @return void
     */
    public function testInvoiceSuiteClassFinderConcurrentCacheAccess(): void
    {
        $previousCacheDirectory = InvoiceSuiteSettings::getClassFinderCacheDirectory();
        $previousDiscoveryNamespaces = InvoiceSuiteSettings::getDiscoveryNamespaces();
        $cacheDirectory = InvoiceSuitePathUtils::combineAllPaths(sys_get_temp_dir(), 'invoicesuite-classfinder-' . InvoiceSuiteStringUtils::createGuid());
        $discoveryNamespaces = ['horstoeko\invoicesuite\documents\providers\peppol'];
        $expectedProviderClasses = [InvoiceSuitePeppol30CreditNoteProvider::class, InvoiceSuitePeppol30InvoiceProvider::class];

        InvoiceSuiteSettings::setClassFinderCacheDirectory($cacheDirectory);
        InvoiceSuiteSettings::setDiscoveryNamespaces($discoveryNamespaces);

        try {
            InvoiceSuiteClassFinder::clearCache();

            $this->assertDirectoryDoesNotExist($cacheDirectory);

            $classFinder = InvoiceSuiteClassFinder::factory()->init();
            $providerClasses = $classFinder->getClassesWhenItsSubClassOf(InvoiceSuiteAbstractDocumentFormatProvider::class);
            $cacheFilename = $this->getClassFinderCacheFilename(InvoiceSuiteAbstractDocumentFormatProvider::class, $discoveryNamespaces);
            $lockFilename = InvoiceSuitePathUtils::combinePathWithFile($cacheDirectory, 'classfinder.lock');

            $this->assertSame($expectedProviderClasses, $providerClasses);
            $this->assertFileExists($cacheFilename);
            $this->assertFileExists($lockFilename);

            // A reader must wait for an exclusive lock to be released.

            $this->assertClassFinderProcessWaitsForCacheLock('read', LOCK_EX);

            $this->assertFileExists($cacheFilename);

            // A cache clear must wait for an active reader.

            $this->assertClassFinderProcessWaitsForCacheLock('clear', LOCK_SH);

            $this->assertFileDoesNotExist($cacheFilename);
            $this->assertFileExists($lockFilename);

            // A writer must wait for active readers before creating the cache file.

            $this->assertClassFinderProcessWaitsForCacheLock('write', LOCK_SH);

            $this->assertFileExists($cacheFilename);
            $this->assertSame($expectedProviderClasses, require $cacheFilename);

            InvoiceSuiteClassFinder::clearCache();

            $this->assertFileDoesNotExist($cacheFilename);
            $this->assertFileExists($lockFilename);
        } finally {
            InvoiceSuiteSettings::setClassFinderCacheDirectory($previousCacheDirectory);
            InvoiceSuiteSettings::setDiscoveryNamespaces($previousDiscoveryNamespaces);
            InvoiceSuiteClassFinder::factory()->init();

            if (InvoiceSuitePathUtils::isDirectory($cacheDirectory)) {
                InvoiceSuitePathUtils::recursiveRemoveDirectory($cacheDirectory);
            }
        }
    }

    /**
     * Verify that a separate cache operation waits until the held lock is released.
     *
     * @param  string $cacheOperation
     * @param  int    $lockOperation
     * @return void
     */
    private function assertClassFinderProcessWaitsForCacheLock(string $cacheOperation, int $lockOperation): void
    {
        $cacheDirectory = InvoiceSuitePaths::resolveClassFinderCacheDirectory();
        $lockFilename = InvoiceSuitePathUtils::combinePathWithFile($cacheDirectory, 'classfinder.lock');
        $processCode = <<<'PHP'
            require $argv[1];

            use horstoeko\invoicesuite\InvoiceSuiteSettings;
            use horstoeko\invoicesuite\documents\abstracts\InvoiceSuiteAbstractDocumentFormatProvider;
            use horstoeko\invoicesuite\utils\InvoiceSuiteClassFinder;

            InvoiceSuiteSettings::setClassFinderCacheDirectory($argv[2]);
            InvoiceSuiteSettings::setDiscoveryNamespaces(['horstoeko\invoicesuite\documents\providers\peppol']);

            $classFinder = InvoiceSuiteClassFinder::factory();

            if ('read' === $argv[3]) {
                $classFinder->clear();
            }

            echo "ready\n";
            flush();

            if ('clear' === $argv[3]) {
                InvoiceSuiteClassFinder::clearCache();
            } else {
                echo json_encode($classFinder->getClassesWhenItsSubClassOf(InvoiceSuiteAbstractDocumentFormatProvider::class)) . "\n";
            }

            echo "finished\n";
            PHP;

        $process = new Process([PHP_BINARY, '-r', $processCode, __DIR__ . '/../../../vendor/autoload.php', $cacheDirectory, $cacheOperation]);
        $process->setTimeout(15);
        $lockFileHandle = fopen($lockFilename, 'c+b');

        $this->assertIsResource($lockFileHandle);

        try {
            $this->assertTrue(flock($lockFileHandle, $lockOperation));

            $process->start();

            $this->assertTrue($process->waitUntil(static fn (string $type, string $output): bool => str_contains($output, 'ready')));

            usleep(200000);

            $this->assertTrue($process->isRunning());
            $this->assertStringNotContainsString('finished', $process->getOutput());
        } finally {
            flock($lockFileHandle, LOCK_UN);
            fclose($lockFileHandle);

            try {
                if ($process->isStarted()) {
                    $process->wait();
                }
            } finally {
                $process->stop();
            }
        }

        $this->assertTrue($process->isSuccessful(), $process->getErrorOutput());
        $this->assertStringContainsString('finished', $process->getOutput());

        if ('clear' !== $cacheOperation) {
            $this->assertStringContainsString(json_encode([InvoiceSuitePeppol30CreditNoteProvider::class, InvoiceSuitePeppol30InvoiceProvider::class]), $process->getOutput());
        }
    }
}
