<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\tests\traits;

use horstoeko\invoicesuite\utils\InvoiceSuitePathUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;
use Symfony\Component\Process\Process;

trait HandlesValidatorServerTests
{
    private ?Process $validatorServer = null;

    protected function tearDown(): void
    {
        $this->validatorServer?->stop();

        parent::tearDown();
    }

    /**
     * @param array<int, array{status: int, body?: string, headers?: string, certificate?: string}> $responses
     */
    private function startValidatorServer(
        array $responses
    ): int {
        $this->validatorServer = new Process([
            PHP_BINARY,
            InvoiceSuitePathUtils::combineAllPaths(__DIR__, '..', 'assets', 'validator_http_server.php'),
            json_encode($responses, JSON_THROW_ON_ERROR),
        ]);
        $this->validatorServer->setTimeout(15);
        $this->validatorServer->start();

        $this->assertTrue($this->validatorServer->waitUntil(
            static fn (string $type, string $output): bool => Process::OUT === $type && InvoiceSuiteStringUtils::contains($output, "\n")
        ), $this->validatorServer->getErrorOutput());

        $address = InvoiceSuiteStringUtils::trim($this->validatorServer->getOutput());

        $this->assertMatchesRegularExpression('/^127\.0\.0\.1:\d+$/', $address);

        return (int) InvoiceSuiteStringUtils::explode(':', $address)[1];
    }

    private function getValidatorSampleFile(): string
    {
        return InvoiceSuitePathUtils::combineAllPaths(__DIR__, '..', 'assets', '00_case_comfort_simple.xml');
    }
}
