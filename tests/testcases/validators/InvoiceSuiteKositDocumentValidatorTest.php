<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\tests\testcases\validators;

use horstoeko\invoicesuite\tests\TestCase;
use horstoeko\invoicesuite\tests\traits\HandlesValidatorServerTests;
use horstoeko\invoicesuite\validators\InvoiceSuiteKositDocumentValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;

final class InvoiceSuiteKositDocumentValidatorTest extends TestCase
{
    use HandlesValidatorServerTests;

    public function testValidateTreatsTechnicalRequirementFailureAsInternalError(): void
    {
        $validator = InvoiceSuiteKositDocumentValidator::createFromFile($this->getValidatorSampleFile());

        $validator->enableRemoteMode();

        $validationResult = $validator->validate();

        $this->assertSame($validator, $validationResult);
        $this->assertFalse($validator->hasErrorMessagesInMessageBag());
        $this->assertSame(1, $validator->countInternalErrorMessagesInMessageBag());
    }

    #[DataProvider('remoteResponseProvider')]
    #[RequiresPhpExtension('curl')]
    public function testValidateRemoteResponse(
        array $response,
        int $expectedErrors,
        int $expectedInternalErrors,
        ?string $expectedError
    ): void {
        $port = $this->startValidatorServer([
            ['status' => 200],
            $response,
            ['status' => 200],
        ]);

        $validator = InvoiceSuiteKositDocumentValidator::createFromFile($this->getValidatorSampleFile());
        $validator->activateRemoteValidation('127.0.0.1', $port);

        $validator->validate();

        $this->assertSame($expectedErrors, $validator->countErrorMessagesInMessageBag());
        $this->assertSame($expectedInternalErrors, $validator->countInternalErrorMessagesInMessageBag());
        $this->assertSame($expectedErrors + $expectedInternalErrors > 0, $validator->hasErrorOrInternalErrorMessagesInMessageBag());

        if (null !== $expectedError) {
            $this->assertSame($expectedError, $validator->getErrorMessagesInMessageBag()[0]->getMessageContent());
        }
    }

    public static function remoteResponseProvider(): array
    {
        $report = <<<'XML'
        <rep:report xmlns:rep="http://www.xoev.de/de/validator/varl/1" xmlns:s="http://www.xoev.de/de/validator/framework/1/scenarios">
            <rep:scenarioMatched>
                <rep:validationStepResult id="val-sch.1">
                    <rep:message level="error" code="BR-01">Missing invoice number</rep:message>
                </rep:validationStepResult>
            </rep:scenarioMatched>
        </rep:report>
        XML;

        return [
            'accepted' => [['status' => 200], 0, 0, null],
            'rejected without report' => [['status' => 406], 1, 0, 'The document was rejected by the validator'],
            'rejected without matching scenario' => [['status' => 406, 'body' => '<rep:report xmlns:rep="http://www.xoev.de/de/validator/varl/1"><rep:noScenarioMatched/></rep:report>'], 1, 0, 'The document was rejected by the validator'],
            'rejected with non-XML body' => [['status' => 406, 'body' => 'Not acceptable'], 1, 0, 'The document was rejected by the validator'],
            'rejected with unexpected XML body' => [['status' => 406, 'body' => '<?xml version="1.0"?><response><error>Rejected</error></response>'], 1, 0, 'The document was rejected by the validator'],
            'rejected with detailed report' => [['status' => 406, 'body' => '<?xml version="1.0"?>' . $report], 1, 0, 'Missing invoice number'],
            'rejected with report without XML declaration' => [['status' => 406, 'body' => $report], 1, 0, 'Missing invoice number'],
            'rejected with malformed XML body' => [['status' => 406, 'body' => '<?xml version="1.0"?><response>'], 1, 0, 'The document was rejected by the validator'],
            'processing failure with report' => [['status' => 422, 'body' => $report], 0, 1, null],
            'server error' => [['status' => 500], 0, 1, null],
            'redirect' => [['status' => 302, 'headers' => "Location: /accepted\r\n"], 0, 1, null],
            'unexpected success status' => [['status' => 202], 0, 1, null],
        ];
    }

    #[DataProvider('localProcessProvider')]
    public function testValidateLocalProcess(
        int $exitCode,
        bool $expectedResult,
        int $expectedErrors,
        int $expectedInternalErrors
    ): void {
        $validator = InvoiceSuiteKositDocumentValidator::createFromFile($this->getValidatorSampleFile());

        $validationResult = $this->getPrivateMethodFromObject($validator, 'runValidationApplication')->invoke(
            $validator,
            [PHP_BINARY, '-r', 'exit(' . $exitCode . ');'],
            __DIR__
        );

        $this->assertSame($expectedResult, $validationResult);
        $this->assertSame($expectedErrors, $validator->countErrorMessagesInMessageBag());
        $this->assertSame($expectedInternalErrors, $validator->countInternalErrorMessagesInMessageBag());
    }

    public static function localProcessProvider(): array
    {
        return [
            'accepted' => [0, true, 0, 0],
            'rejected' => [1, false, 1, 0],
            'configuration error' => [254, false, 0, 1],
            'argument parsing error' => [255, false, 0, 1],
            'unexpected exit code' => [2, false, 0, 1],
        ];
    }
}
