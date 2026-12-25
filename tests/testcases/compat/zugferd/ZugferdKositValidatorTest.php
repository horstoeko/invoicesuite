<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\tests\testcases\compat\zugferd;

use horstoeko\invoicesuite\tests\TestCase;
use horstoeko\invoicesuite\tests\traits\HandlesValidatorServerTests;
use horstoeko\invoicesuite\utils\InvoiceSuiteFileUtils;
use horstoeko\zugferd\ZugferdKositValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;

final class ZugferdKositValidatorTest extends TestCase
{
    use HandlesValidatorServerTests;

    public function testValidateWithoutRemoteHost(): void
    {
        $validator = ZugferdKositValidator::fromString(InvoiceSuiteFileUtils::getContentFromFile($this->getValidatorSampleFile()));
        $validator->enableRemoteMode();

        $this->assertTrue($validator->hasNoValidationErrors());
        $this->assertFalse($validator->hasValidationErrors());

        $validator->validate();

        $this->assertTrue($validator->hasNoValidationErrors());
        $this->assertFalse($validator->hasValidationErrors());
        $this->assertSame([], $validator->getValidationErrors());
        $this->assertFalse($validator->hasNoProcessErrors());
        $this->assertTrue($validator->hasProcessErrors());
        $this->assertCount(1, $validator->getProcessErrors());
    }

    #[DataProvider('remoteResponseProvider')]
    #[RequiresPhpExtension('curl')]
    public function testValidateRemoteResponse(
        int $status,
        int $validationErrors,
        int $processErrors
    ): void {
        $port = $this->startValidatorServer([
            ['status' => 200],
            ['status' => $status],
        ]);

        $documentContent = InvoiceSuiteFileUtils::getContentFromFile($this->getValidatorSampleFile());
        $validator = ZugferdKositValidator::fromString($documentContent);
        $validator->enableRemoteMode();
        $validator->setRemoteModeHost('127.0.0.1');
        $validator->setRemoteModePort($port);

        $validator->validate();

        $this->assertSame(0 === $validationErrors, $validator->hasNoValidationErrors());
        $this->assertSame(0 !== $validationErrors, $validator->hasValidationErrors());
        $this->assertCount($validationErrors, $validator->getValidationErrors());
        $this->assertCount($processErrors, $validator->getProcessErrors());
        $this->assertSame(0 === $processErrors, $validator->hasNoProcessErrors());
        $this->assertSame(0 !== $processErrors, $validator->hasProcessErrors());

        $validator->setDocument($documentContent);

        $this->assertTrue($validator->hasNoValidationErrors());
        $this->assertFalse($validator->hasValidationErrors());
    }

    public static function remoteResponseProvider(): array
    {
        return [
            'accepted' => [200, 0, 0],
            'rejected' => [406, 1, 0],
            'processing failure' => [422, 0, 1],
            'technical error' => [500, 0, 1],
        ];
    }
}
