<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\tests\testcases\validators;

use horstoeko\invoicesuite\InvoiceSuiteSettings;
use horstoeko\invoicesuite\tests\TestCase;
use horstoeko\invoicesuite\tests\traits\HandlesValidatorServerTests;
use horstoeko\invoicesuite\utils\InvoiceSuiteFileUtils;
use horstoeko\invoicesuite\utils\InvoiceSuitePathUtils;
use horstoeko\invoicesuite\validators\InvoiceSuiteDocuflairDocumentValidator;
use horstoeko\zugferd\ZugferdDocuflairValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;
use Symfony\Component\Process\PhpProcess;

final class InvoiceSuiteDocuflairDocumentValidatorTest extends TestCase
{
    use HandlesValidatorServerTests;

    public function testValidatorSettings(): void
    {
        $baseUrl = InvoiceSuiteSettings::getDocuflairValidatorBaseUrl();
        $apiKey = InvoiceSuiteSettings::getDocuflairValidatorApiKey();

        $validator = InvoiceSuiteDocuflairDocumentValidator::createFromFile($this->getValidatorSampleFile());

        $this->assertSame('https://invoice.docuflair.com', $this->getPrivatePropertyFromObject($validator, 'baseUrl')->getValue($validator));
        $this->assertSame('', $this->getPrivatePropertyFromObject($validator, 'apiKey')->getValue($validator));

        InvoiceSuiteSettings::setDocuflairValidatorBaseUrl('https://example.com/docuflair/');
        InvoiceSuiteSettings::setDocuflairValidatorApiKey('test-key');

        $configuredValidator = InvoiceSuiteDocuflairDocumentValidator::createFromFile($this->getValidatorSampleFile());
        $legacyValidator = ZugferdDocuflairValidator::fromString(InvoiceSuiteFileUtils::getContentFromFile($this->getValidatorSampleFile()));
        $legacyDocuflairValidator = $this->getPrivatePropertyFromObject($legacyValidator, 'docuflairValidator')->getValue($legacyValidator);

        $this->assertInstanceOf(InvoiceSuiteDocuflairDocumentValidator::class, $legacyDocuflairValidator);
        $this->assertSame('https://example.com/docuflair', $this->getPrivatePropertyFromObject($configuredValidator, 'baseUrl')->getValue($configuredValidator));
        $this->assertSame('test-key', $this->getPrivatePropertyFromObject($configuredValidator, 'apiKey')->getValue($configuredValidator));
        $this->assertSame('https://example.com/docuflair', $this->getPrivatePropertyFromObject($legacyDocuflairValidator, 'baseUrl')->getValue($legacyDocuflairValidator));
        $this->assertSame('test-key', $this->getPrivatePropertyFromObject($legacyDocuflairValidator, 'apiKey')->getValue($legacyDocuflairValidator));
        $this->assertSame($baseUrl, $this->getPrivatePropertyFromObject($validator, 'baseUrl')->getValue($validator));
        $this->assertSame($apiKey, $this->getPrivatePropertyFromObject($validator, 'apiKey')->getValue($validator));

        $configuredValidator->setBaseUrl('https://example.com/override/');
        $configuredValidator->setApiKey('override-test-key');
        $legacyValidator->setBaseUrl('https://example.com/legacy/');
        $legacyValidator->setApiKey('legacy-test-key');

        $this->assertSame('https://example.com/override', $this->getPrivatePropertyFromObject($configuredValidator, 'baseUrl')->getValue($configuredValidator));
        $this->assertSame('override-test-key', $this->getPrivatePropertyFromObject($configuredValidator, 'apiKey')->getValue($configuredValidator));
        $this->assertSame('https://example.com/legacy', $this->getPrivatePropertyFromObject($legacyDocuflairValidator, 'baseUrl')->getValue($legacyDocuflairValidator));
        $this->assertSame('legacy-test-key', $this->getPrivatePropertyFromObject($legacyDocuflairValidator, 'apiKey')->getValue($legacyDocuflairValidator));
        $this->assertSame('https://example.com/docuflair', InvoiceSuiteSettings::getDocuflairValidatorBaseUrl());
        $this->assertSame('test-key', InvoiceSuiteSettings::getDocuflairValidatorApiKey());

        $configuredValidator->setBaseUrl('invalid');
        $configuredValidator->setApiKey('');

        $this->assertSame('https://example.com/override', $this->getPrivatePropertyFromObject($configuredValidator, 'baseUrl')->getValue($configuredValidator));
        $this->assertSame('override-test-key', $this->getPrivatePropertyFromObject($configuredValidator, 'apiKey')->getValue($configuredValidator));

        InvoiceSuiteSettings::setDocuflairValidatorApiKey('');

        $newValidator = InvoiceSuiteDocuflairDocumentValidator::createFromFile($this->getValidatorSampleFile());

        $this->assertSame('', $this->getPrivatePropertyFromObject($newValidator, 'apiKey')->getValue($newValidator));
        $this->assertSame('override-test-key', $this->getPrivatePropertyFromObject($configuredValidator, 'apiKey')->getValue($configuredValidator));

        InvoiceSuiteSettings::setDocuflairValidatorBaseUrl($baseUrl);
        InvoiceSuiteSettings::setDocuflairValidatorApiKey($apiKey);
    }

    #[RequiresPhpExtension('curl')]
    public function testValidateRequiresHttps(): void
    {
        $port = $this->startValidatorServer([['status' => 200]]);

        $validator = InvoiceSuiteDocuflairDocumentValidator::createFromFile($this->getValidatorSampleFile());
        $validator->setBaseUrl('http://127.0.0.1:' . $port);
        $validator->setApiKey('test-key');

        $validator->validate();

        $this->assertFalse($validator->hasErrorMessagesInMessageBag());
        $this->assertSame(2, $validator->countInternalErrorMessagesInMessageBag());
        $this->assertSame('Failed to connect to the host', $validator->getInternalErrorMessagesInMessageBag()[0]->getMessageContent());
        $this->assertSame(0, preg_match_all('/^(GET|POST) /m', $this->validatorServer->getOutput()));
    }

    #[DataProvider('tlsResponseProvider')]
    #[RequiresPhpExtension('curl')]
    #[RequiresPhpExtension('openssl')]
    public function testValidateTls(
        string $getCertificate,
        string $postCertificate,
        array $response,
        int $expectedErrors,
        int $expectedInternalErrors,
        int $expectedRequests
    ): void {
        $certificates = [
            'trusted' => $this->createCertificate('IP:127.0.0.1', 'trusted'),
            'wrong host' => $this->createCertificate('DNS:example.invalid', 'wrong host'),
            'untrusted' => $this->createCertificate('IP:127.0.0.1', 'untrusted'),
        ];

        $trustFile = tempnam(InvoiceSuitePathUtils::getTempDirectory(), 'validator-ca-');

        $this->assertNotFalse($trustFile);
        $this->registerFileForTestMethodTeardown($trustFile);
        $this->assertTrue(InvoiceSuiteFileUtils::putContentToFile($trustFile, $certificates['trusted']['certificate'] . $certificates['wrong host']['certificate']));

        $response['certificate'] = $certificates[$postCertificate]['filename'];

        $port = $this->startValidatorServer([
            ['status' => 200, 'certificate' => $certificates[$getCertificate]['filename']],
            $response,
            ['status' => 200, 'body' => '{"detected":true,"isValid":true}', 'certificate' => $certificates['trusted']['filename']],
        ]);

        $autoload = var_export(InvoiceSuitePathUtils::combineAllPaths(__DIR__, '..', '..', '..', 'vendor', 'autoload.php'), true);
        $sampleFile = var_export($this->getValidatorSampleFile(), true);

        // curl.cainfo is a system-level PHP setting, so use a separate PHP process.
        $client = new PhpProcess(
            <<<PHP
            <?php
            require {$autoload};

            \$validator = \\horstoeko\\invoicesuite\\validators\\InvoiceSuiteDocuflairDocumentValidator::createFromFile({$sampleFile});
            \$validator->setBaseUrl('https://127.0.0.1:{$port}');
            \$validator->setApiKey('test-key');
            \$validator->validate();

            echo json_encode([
                \$validator->countErrorMessagesInMessageBag(),
                \$validator->countInternalErrorMessagesInMessageBag(),
            ], JSON_THROW_ON_ERROR);
            PHP,
            timeout: 15,
            php: [PHP_BINARY, '-d', 'curl.cainfo=' . $trustFile],
        );

        $client->mustRun();

        $responseResult = json_decode($client->getOutput(), true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame([$expectedErrors, $expectedInternalErrors], $responseResult);
        $this->assertSame($expectedRequests, preg_match_all('/^(GET|POST) /m', $this->validatorServer->getOutput()));
    }

    public static function tlsResponseProvider(): array
    {
        $accepted = ['status' => 200, 'body' => '{"detected":true,"isValid":true}'];

        return [
            'trusted certificate' => ['trusted', 'trusted', $accepted, 0, 0, 2],
            'untrusted preflight' => ['untrusted', 'trusted', $accepted, 0, 2, 0],
            'wrong preflight hostname' => ['wrong host', 'trusted', $accepted, 0, 2, 0],
            'untrusted upload' => ['trusted', 'untrusted', $accepted, 0, 2, 1],
            'wrong upload hostname' => ['trusted', 'wrong host', $accepted, 0, 2, 1],
            'upload redirect' => ['trusted', 'trusted', ['status' => 307, 'headers' => "Location: /redirected\r\n", 'body' => $accepted['body']], 0, 1, 2],
            'rejected with findings' => [
                'trusted',
                'trusted',
                [
                    'status' => 200,
                    'body' => '{"detected":true,"isValid":false,"findings":[{"message":"Missing invoice number","ruleId":"BR-01","level":2}]}',
                ],
                1,
                0,
                2,
            ],
            'undetected document' => ['trusted', 'trusted', ['status' => 200, 'body' => '{"detected":false,"isValid":false}'], 1, 0, 2],
            'authentication error' => ['trusted', 'trusted', ['status' => 401, 'body' => '{"error":"Invalid API key"}'], 0, 1, 2],
            'server error' => ['trusted', 'trusted', ['status' => 500, 'body' => '{"detected":true,"isValid":false}'], 0, 1, 2],
        ];
    }

    /**
     * @return array{filename: string, certificate: string}
     */
    private function createCertificate(
        string $subjectAltName,
        string $commonName
    ): array {
        $configFile = tempnam(InvoiceSuitePathUtils::getTempDirectory(), 'validator-cnf-');

        $this->assertNotFalse($configFile);
        $this->registerFileForTestMethodTeardown($configFile);

        $certificateFile = tempnam(InvoiceSuitePathUtils::getTempDirectory(), 'validator-pem-');

        $this->assertNotFalse($certificateFile);
        $this->registerFileForTestMethodTeardown($certificateFile);

        $config = <<<CONF
        [req]
        distinguished_name = dn
        [dn]
        [v3_ca]
        basicConstraints = critical,CA:TRUE
        subjectAltName = {$subjectAltName}
        CONF;

        $this->assertTrue(InvoiceSuiteFileUtils::putContentToFile($configFile, $config));

        $options = [
            'config' => $configFile,
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
            'digest_alg' => 'sha256',
            'x509_extensions' => 'v3_ca',
        ];

        $key = openssl_pkey_new($options);

        $this->assertNotFalse($key);

        $request = openssl_csr_new(['commonName' => $commonName], $key, $options);

        $this->assertNotFalse($request);

        $certificate = openssl_csr_sign($request, null, $key, 1, $options);

        $this->assertNotFalse($certificate);
        $this->assertTrue(openssl_x509_export($certificate, $certificatePem));
        $this->assertTrue(openssl_pkey_export($key, $keyPem, null, $options));

        $this->assertTrue(InvoiceSuiteFileUtils::putContentToFile($certificateFile, $certificatePem . $keyPem));

        return [
            'filename' => $certificateFile,
            'certificate' => $certificatePem,
        ];
    }
}
