<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\tests\testcases\validators;

use horstoeko\invoicesuite\InvoiceSuiteBuiltInProviders;
use horstoeko\invoicesuite\InvoiceSuiteSettings;
use horstoeko\invoicesuite\tests\TestCase;
use horstoeko\invoicesuite\tests\traits\HandlesValidatorServerTests;
use horstoeko\invoicesuite\utils\InvoiceSuitePathUtils;
use horstoeko\invoicesuite\validators\InvoiceSuiteKositDocumentValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;

final class InvoiceSuiteKositDocumentValidatorTest extends TestCase
{
    use HandlesValidatorServerTests;

    #[DataProvider('scenarioDownloadUrlProvider')]
    public function testResolveValidatorScenarioDownloadUrl(
        string $filename,
        string $expectedProvider,
        string $expectedDownloadUrl
    ): void {
        $validator = InvoiceSuiteKositDocumentValidator::createFromFile(InvoiceSuitePathUtils::combineAllPaths(__DIR__, '..', '..', 'assets', $filename));

        $this->assertSame($expectedProvider, $validator->getCurrentDocumentFormatProvider()->getUniqueId());
        $this->assertSame($expectedDownloadUrl, $this->getPrivateMethodFromObject($validator, 'resolveValidatorScenarioDownloadUrl')->invoke($validator));

        $validatorDownloadUrl = InvoiceSuiteSettings::getKositValidatorDownloadUrl();
        $defaultScenarioDownloadUrl = InvoiceSuiteSettings::getKositValidatorDefaultScenarioDownloadUrl();
        $scenarioDownloadUrls = InvoiceSuiteSettings::getKositValidatorScenarioDownloadUrls();

        $this->assertSame($validatorDownloadUrl, $this->getPrivatePropertyFromObject($validator, 'validatorDownloadUrl')->getValue($validator));

        InvoiceSuiteSettings::setKositValidatorDownloadUrl('https://example.com/validator.jar');
        InvoiceSuiteSettings::setKositValidatorDefaultScenarioDownloadUrl('https://example.com/default.zip');
        InvoiceSuiteSettings::setKositValidatorScenarioDownloadUrls([]);

        $configuredValidator = InvoiceSuiteKositDocumentValidator::createFromFile(InvoiceSuitePathUtils::combineAllPaths(__DIR__, '..', '..', 'assets', $filename));

        $this->assertSame('https://example.com/validator.jar', $this->getPrivatePropertyFromObject($configuredValidator, 'validatorDownloadUrl')->getValue($configuredValidator));
        $this->assertSame('https://example.com/default.zip', $this->getPrivateMethodFromObject($configuredValidator, 'resolveValidatorScenarioDownloadUrl')->invoke($configuredValidator));

        InvoiceSuiteSettings::addKositValidatorScenarioDownloadUrl($expectedProvider, 'https://example.com/provider.zip');

        $configuredValidator = InvoiceSuiteKositDocumentValidator::createFromFile(InvoiceSuitePathUtils::combineAllPaths(__DIR__, '..', '..', 'assets', $filename));

        $this->assertSame('https://example.com/provider.zip', $this->getPrivateMethodFromObject($configuredValidator, 'resolveValidatorScenarioDownloadUrl')->invoke($configuredValidator));
        $this->assertSame($expectedDownloadUrl, $this->getPrivateMethodFromObject($validator, 'resolveValidatorScenarioDownloadUrl')->invoke($validator));
        $this->assertSame($validatorDownloadUrl, $this->getPrivatePropertyFromObject($validator, 'validatorDownloadUrl')->getValue($validator));

        $configuredValidator->setValidatorDownloadUrl('https://example.com/override.jar');
        $configuredValidator->setValidatorScenarioDownloadUrl('https://example.com/validator-configuration.zip');

        $this->assertSame('https://example.com/override.jar', $this->getPrivatePropertyFromObject($configuredValidator, 'validatorDownloadUrl')->getValue($configuredValidator));
        $this->assertSame('https://example.com/validator-configuration.zip', $this->getPrivateMethodFromObject($configuredValidator, 'resolveValidatorScenarioDownloadUrl')->invoke($configuredValidator));
        $this->assertSame('https://example.com/validator.jar', InvoiceSuiteSettings::getKositValidatorDownloadUrl());
        $this->assertSame([$expectedProvider => 'https://example.com/provider.zip'], InvoiceSuiteSettings::getKositValidatorScenarioDownloadUrls());

        InvoiceSuiteSettings::setKositValidatorDownloadUrl($validatorDownloadUrl);
        InvoiceSuiteSettings::setKositValidatorDefaultScenarioDownloadUrl($defaultScenarioDownloadUrl);
        InvoiceSuiteSettings::setKositValidatorScenarioDownloadUrls($scenarioDownloadUrls);
    }

    public static function scenarioDownloadUrlProvider(): array
    {
        $xrechnungDownloadUrl = 'https://github.com/itplr-kosit/validator-configuration-xrechnung/releases/download/v2026-01-31/xrechnung-3.0.2-validator-configuration-2026-01-31.zip';
        $peppolDownloadUrl = 'https://github.com/itplr-kosit/validator-configuration-bis/releases/download/release-3.0.21/validation-configuration-bis-3.0.21.zip';

        return [
            'XRechnung CII' => ['00_case_xrechnung_cii_simple.xml', InvoiceSuiteBuiltInProviders::XRECHNUNG_CII, $xrechnungDownloadUrl],
            'XRechnung UBL Invoice' => ['00_case_xrechnung_ublinvoice_simple.xml', InvoiceSuiteBuiltInProviders::XRECHNUNG_UBL_INVOICE, $xrechnungDownloadUrl],
            'XRechnung UBL CreditNote' => ['00_case_xrechnung_ublcreditnote_simple.xml', InvoiceSuiteBuiltInProviders::XRECHNUNG_UBL_CREDIT_NOTE, $xrechnungDownloadUrl],
            'Peppol BIS Billing Invoice' => ['02_technical_xml_peppol30_ubl_invoice.xml', InvoiceSuiteBuiltInProviders::PEPPOL_30_INVOICE, $peppolDownloadUrl],
            'Peppol BIS Billing CreditNote' => ['02_technical_xml_peppol30_ubl_creditnote.xml', InvoiceSuiteBuiltInProviders::PEPPOL_30_CREDIT_NOTE, $peppolDownloadUrl],
            'ZUGFeRD Comfort' => ['00_case_comfort_simple.xml', InvoiceSuiteBuiltInProviders::ZFFX_COMFORT, $xrechnungDownloadUrl],
        ];
    }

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
