<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\validators;

use DOMDocument;
use DOMElement;
use horstoeko\invoicesuite\exceptions\InvoiceSuiteInvalidArgumentException;
use horstoeko\invoicesuite\InvoiceSuiteBuiltInProviders;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteContentType;
use horstoeko\invoicesuite\utils\InvoiceSuiteContentTypeResolver;
use horstoeko\invoicesuite\utils\InvoiceSuiteFileUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteMessageSeverity;
use horstoeko\invoicesuite\utils\InvoiceSuitePathUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteXmlUtils;
use horstoeko\invoicesuite\validators\abstracts\InvoiceSuiteAbstractDocumentValidator;
use RuntimeException;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;
use Throwable;
use TypeError;
use ValueError;
use ZipArchive;

/**
 * Class representing the implementation for a KosIT Validator
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class InvoiceSuiteKositDocumentValidator extends InvoiceSuiteAbstractDocumentValidator
{
    /**
     * Kosit Validator scenarios download url for XRechnung
     *
     * @var string
     */
    private const SCENARIO_DOWNLOAD_URL_XRECHNUNG = 'https://github.com/itplr-kosit/validator-configuration-xrechnung/releases/download/v2026-01-31/xrechnung-3.0.2-validator-configuration-2026-01-31.zip';

    /**
     * Kosit Validator scenarios download url for Peppol BIS Billing
     *
     * @var string
     */
    private const SCENARIO_DOWNLOAD_URL_PEPPOL = 'https://github.com/itplr-kosit/validator-configuration-bis/releases/download/release-3.0.21/validation-configuration-bis-3.0.21.zip';

    /**
     * Base directory (download)
     *
     * @var string
     */
    private $baseDirectory;

    /**
     * Kosit Validator download url
     *
     * @var string
     */
    private $validatorDownloadUrl = 'https://github.com/itplr-kosit/validator/releases/download/v1.6.2/validator-1.6.2-standalone.jar';

    /**
     * Kosit Validator scenarios download url (null for automatic selection)
     *
     * @var null|string
     */
    private $validatorScenarioDownloadUrl;

    /**
     * The filename of the validation application zip archive
     *
     * @var string
     */
    private $validatorAppZipFilename = 'validator.zip';

    /**
     * The filename of the validation scenario zip archive
     *
     * @var string
     */
    private $validatorScenarioZipFilename = 'validator-configuration.zip';

    /**
     * The java application filename
     *
     * @var string
     */
    private $validatorAppJarFilename = 'validator-1.6.1-standalone.jar';

    /**
     * The java application scenario filename
     *
     * @var string
     */
    private $validatorAppScenarioFilename = 'scenarios.xml';

    /**
     * The temporary filename which contains the xml data to validate
     *
     * @var string
     */
    private $fileToValidateFilename = '';

    /**
     * Internal flag which indicates that the cleanup of the base directory is disables
     *
     * @var bool
     */
    private $cleanupBaseDirectoryIsDisabled = false;

    /**
     * Use remote validation (JAVA application is running in daemon mode on a remote host)
     *
     * @var bool
     */
    private $remoteModeEnabled = false;

    /**
     * The remote hostname or -ip
     *
     * @var string
     */
    private $remoteModeHost = '';

    /**
     * The remote host port
     *
     * @var int
     */
    private $remoteModePort = 80;

    /**
     * Setup the base directory. In the base directory all files will be downloaded
     * and created
     *
     * @param  string $newBaseDirectory
     * @return static
     */
    public function setBaseDirectory(
        string $newBaseDirectory
    ): static {
        if (InvoiceSuitePathUtils::isDirectory($newBaseDirectory)) {
            $this->baseDirectory = $newBaseDirectory;
        }

        return $this;
    }

    /**
     * Setup the KOSIT validator application download url
     *
     * @param  string $newValidatorDownloadUrl
     * @return static
     */
    public function setValidatorDownloadUrl(
        string $newValidatorDownloadUrl
    ): static {
        if (false !== filter_var($newValidatorDownloadUrl, FILTER_VALIDATE_URL)) {
            $this->validatorDownloadUrl = $newValidatorDownloadUrl;
        }

        return $this;
    }

    /**
     * Setup the KOSIT validator scenario download url
     *
     * @param  string $newValidatorScenarioDownloadUrl
     * @return static
     */
    public function setValidatorScenarioDownloadUrl(
        string $newValidatorScenarioDownloadUrl
    ): static {
        if (false !== filter_var($newValidatorScenarioDownloadUrl, FILTER_VALIDATE_URL)) {
            $this->validatorScenarioDownloadUrl = $newValidatorScenarioDownloadUrl;
        }

        return $this;
    }

    /**
     * Set the filename of the ZIP file which contains the validation application
     *
     * @param  string $newValidatorAppZipFilename
     * @return static
     */
    public function setValidatorAppZipFilename(
        string $newValidatorAppZipFilename
    ): static {
        $this->validatorAppZipFilename = $newValidatorAppZipFilename;

        return $this;
    }

    /**
     * Set the filename of the ZIP file which contains the validation scenarios
     *
     * @param  string $newValidatorScenarioZipFilename
     * @return static
     */
    public function setValidatorScenarioZipFilename(
        string $newValidatorScenarioZipFilename
    ): static {
        $this->validatorScenarioZipFilename = $newValidatorScenarioZipFilename;

        return $this;
    }

    /**
     * Set the filename of the applications JAR
     *
     * @param  string $newValidatorAppJarFilename
     * @return static
     */
    public function setValidatorAppJarFilename(
        string $newValidatorAppJarFilename
    ): static {
        $this->validatorAppJarFilename = $newValidatorAppJarFilename;

        return $this;
    }

    /**
     * Set the filename of the application scenario file
     *
     * @param  string $newValidatorAppScenarioFilename
     * @return static
     */
    public function setValidatorAppScenarioFilename(
        string $newValidatorAppScenarioFilename
    ): static {
        $this->validatorAppScenarioFilename = $newValidatorAppScenarioFilename;

        return $this;
    }

    /**
     * Disable cleanup base directory
     *
     * @return static
     */
    public function disableCleanup(): static
    {
        $this->cleanupBaseDirectoryIsDisabled = true;

        return $this;
    }

    /**
     * Enable cleanup base directory
     *
     * @return static
     */
    public function enableCleanup(): static
    {
        $this->cleanupBaseDirectoryIsDisabled = false;

        return $this;
    }

    /**
     * Disable the usage of a remote host validation
     *
     * @return static
     */
    public function disableRemoteMode(): static
    {
        $this->remoteModeEnabled = false;

        return $this;
    }

    /**
     * Enable the usage of a remote host validation
     *
     * @return static
     */
    public function enableRemoteMode(): static
    {
        $this->remoteModeEnabled = true;

        return $this;
    }

    /**
     * Set the hostname or the ip of the remote host where the validation application
     * is running in daemon mode
     *
     * @param  string $remoteModeHost
     * @return static
     */
    public function setRemoteModeHost(
        string $remoteModeHost
    ): static {
        if (InvoiceSuiteStringUtils::stringIsNullOrEmpty($remoteModeHost)) {
            return $this;
        }

        $this->remoteModeHost = $remoteModeHost;

        return $this;
    }

    /**
     * Set the port of the remote host where the validation application
     * is running in daemon mode
     *
     * @param  int    $remoteModePort
     * @return static
     */
    public function setRemoteModePort(
        int $remoteModePort
    ): static {
        if ($remoteModePort < 1 || $remoteModePort > 65535) {
            return $this;
        }

        $this->remoteModePort = $remoteModePort;

        return $this;
    }

    /**
     * Returns the full remote mode URL
     *
     * @return string
     */
    public function getRemoteModeUrl(): string
    {
        return InvoiceSuiteStringUtils::sprintf('http://%s:%s', $this->remoteModeHost, $this->remoteModePort);
    }

    /**
     * Completely activate remote validation
     *
     * @param  string $remoteModeHost
     * @param  int    $remoteModePort
     * @return static
     */
    public function activateRemoteValidation(
        string $remoteModeHost,
        int $remoteModePort
    ): static {
        return $this->enableRemoteMode()->setRemoteModeHost($remoteModeHost)->setRemoteModePort($remoteModePort);
    }

    /**
     * Completely deactivate remote validation
     *
     * @return static
     */
    public function deactivateRemoteValidation(): static
    {
        return $this->disableRemoteMode()->setRemoteModeHost('0.0.0.0')->setRemoteModePort(80);
    }

    /**
     * The validation entry point
     *
     * @return static
     *
     * @throws InvoiceSuiteInvalidArgumentException
     * @throws TypeError
     * @throws ValueError
     */
    protected function doValidate(): static
    {
        $this->clearMessageBag();

        if (false === $this->checkRequirements()) {
            return $this;
        }

        if (false === $this->downloadRequiredFiles()) {
            $this->cleanupBaseDirectory();

            return $this;
        }

        if (false === $this->unpackRequiredFiles()) {
            $this->cleanupBaseDirectory();

            return $this;
        }

        $this->performValidation();

        $this->cleanupBaseDirectory();

        return $this;
    }

    /**
     * Some initialization after constructing an instance
     *
     * @return static
     *
     * @throws RuntimeException
     */
    protected function intializeAfterConstruct(): static
    {
        $this->baseDirectory = InvoiceSuitePathUtils::getPrivateTempDirectory();

        return parent::intializeAfterConstruct();
    }

    /**
     * Resolve the scenarios download url for the current document format provider
     *
     * @return string
     */
    private function resolveValidatorScenarioDownloadUrl(): string
    {
        return $this->validatorScenarioDownloadUrl ?? match ($this->getCurrentDocumentFormatProvider()?->getUniqueId()) {
            InvoiceSuiteBuiltInProviders::PEPPOL_30_INVOICE,
            InvoiceSuiteBuiltInProviders::PEPPOL_30_CREDIT_NOTE => self::SCENARIO_DOWNLOAD_URL_PEPPOL,
            default => self::SCENARIO_DOWNLOAD_URL_XRECHNUNG,
        };
    }

    /**
     * Internal get (and create) the directory for downloads and file creation
     *
     * @return string
     */
    private function resolveBaseDirectory(): string
    {
        $baseDirectorySuffix = InvoiceSuiteStringUtils::md5($this->validatorDownloadUrl . $this->resolveValidatorScenarioDownloadUrl());

        $baseDirectory = InvoiceSuitePathUtils::combinePathWithPath($this->baseDirectory, InvoiceSuiteStringUtils::sprintf('kositvalidator-%s', $baseDirectorySuffix));

        if (!InvoiceSuitePathUtils::isDirectory($baseDirectory)) {
            @InvoiceSuitePathUtils::createDirectory($baseDirectory);
        }

        return $baseDirectory;
    }

    /**
     * Get the full filename of the archive to download which contains the Java validation application
     *
     * @return string
     */
    private function resolveAppZipFilename(): string
    {
        return InvoiceSuitePathUtils::combinePathWithFile($this->resolveBaseDirectory(), $this->validatorAppZipFilename);
    }

    /**
     * Get the full filename of the archive to download which contains the Java validation application scenarios
     *
     * @return string
     */
    private function resolveScenatioZipFilename(): string
    {
        return InvoiceSuitePathUtils::combinePathWithFile($this->resolveBaseDirectory(), $this->validatorScenarioZipFilename);
    }

    /**
     * Get the full filename of the validator application jar file
     *
     * @return string
     */
    private function resolveAppJarFilename(): string
    {
        return InvoiceSuitePathUtils::combineAllPaths($this->resolveBaseDirectory(), $this->validatorAppJarFilename);
    }

    /**
     * Get the full filename of the validator application scenario file
     *
     * @return string
     */
    private function resolveAppScenarioFilename(): string
    {
        return InvoiceSuitePathUtils::combinePathWithFile($this->resolveBaseDirectory(), $this->validatorAppScenarioFilename);
    }

    /**
     * Reset the internal filename where data of the PDF to validate are stored
     *
     * @return void
     */
    private function resetFileToValidateFilename(): void
    {
        $this->fileToValidateFilename = '';
    }

    /**
     * Get the full filename which contains the PDF to validate
     *
     * @return string
     */
    private function resolveFileToValidateFilename(): string
    {
        if (InvoiceSuiteStringUtils::stringIsNullOrEmpty($this->fileToValidateFilename)) {
            $this->fileToValidateFilename = InvoiceSuitePathUtils::combinePathWithFile($this->resolveBaseDirectory(), InvoiceSuiteStringUtils::sprintf('filetovalidate-%s-%s.xml', uniqid(), uniqid()));
        }

        return $this->fileToValidateFilename;
    }

    /**
     * Check Requirements
     *
     * @return bool
     *
     * @throws InvoiceSuiteInvalidArgumentException
     */
    private function checkRequirements(): bool
    {
        if (false === $this->checkRequirementsGeneral()) {
            return false;
        }

        if (true === $this->remoteModeEnabled) {
            return $this->checkRequirementsRemote();
        }

        return $this->checkRequirementsLocal();
    }

    /**
     * Check general requirements (common for local and remote validation)
     *
     * @return bool
     *
     * @throws InvoiceSuiteInvalidArgumentException
     */
    private function checkRequirementsGeneral(): bool
    {
        if (InvoiceSuiteContentType::XML !== InvoiceSuiteContentTypeResolver::resolveContentType($this->getRawDocumentContent())) {
            $this->addInternalErrorMessageToMessageBag('Only XML content can be validated with this Validator');

            return false;
        }

        return true;
    }

    /**
     * Check requirements for usage on a local installation
     *
     * @return bool
     *
     * @throws InvoiceSuiteInvalidArgumentException
     */
    private function checkRequirementsLocal(): bool
    {
        if (true === $this->remoteModeEnabled) {
            return true;
        }

        if (!extension_loaded('zip')) {
            $this->addInternalErrorMessageToMessageBag('ZIP extension not installed');

            return false;
        }

        $executableFinder = new ExecutableFinder();

        if (is_null($executableFinder->find('java'))) {
            $this->addInternalErrorMessageToMessageBag('JAVA not installed on this machine');

            return false;
        }

        return true;
    }

    /**
     * Check requirements for usage on a remote host which is running the application
     * in daemon mode
     *
     * @return bool
     *
     * @throws InvoiceSuiteInvalidArgumentException
     */
    private function checkRequirementsRemote(): bool
    {
        if (true !== $this->remoteModeEnabled) {
            return true;
        }

        if (!extension_loaded('curl')) {
            $this->addInternalErrorMessageToMessageBag('PHP-Curl not installed or activated');

            return false;
        }

        if (InvoiceSuiteStringUtils::stringIsNullOrEmpty($this->remoteModeHost)) {
            $this->addInternalErrorMessageToMessageBag("You must specify the hostname or it's IP where the Validator is running in daemon mode");

            return false;
        }

        if ($this->remoteModePort < 1 || $this->remoteModePort > 65535) {
            $this->addInternalErrorMessageToMessageBag('You must specify the port of the host where the Validator is running in daemon mode');

            return false;
        }

        try {
            $httpConnection = curl_init($this->getRemoteModeUrl());

            curl_setopt($httpConnection, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($httpConnection, CURLOPT_HEADER, true);
            curl_setopt($httpConnection, CURLOPT_FOLLOWLOCATION, false);
            curl_setopt($httpConnection, CURLOPT_ENCODING, '');
            curl_setopt($httpConnection, CURLOPT_AUTOREFERER, true);
            curl_setopt($httpConnection, CURLOPT_CONNECTTIMEOUT, 10);
            curl_setopt($httpConnection, CURLOPT_TIMEOUT, 120);
            curl_setopt($httpConnection, CURLOPT_PROTOCOLS, CURLPROTO_HTTP | CURLPROTO_HTTPS);

            $response = curl_exec($httpConnection);

            if (false === $response) {
                $this->addInternalErrorMessageToMessageBag('Failed to connect to the host where the Validator is running in daemon mode');
                $this->addInternalErrorMessageToMessageBag(curl_error($httpConnection));

                return false;
            }

            $responseStatusCode = curl_getinfo($httpConnection, CURLINFO_HTTP_CODE);

            if (($responseStatusCode < 200) || ($responseStatusCode >= 300)) {
                $this->addInternalErrorMessageToMessageBag('Failed to connect to the host where the Validator is running in daemon mode');
                $this->addInternalErrorMessageToMessageBag(curl_error($httpConnection));

                return false;
            }
        } catch (Throwable $throwable) {
            $this->addInternalErrorMessageToMessageBag($throwable->getMessage());

            return false;
        }

        return true;
    }

    /**
     * Download required files
     *
     * @return bool
     *
     * @throws InvoiceSuiteInvalidArgumentException
     */
    private function downloadRequiredFiles(): bool
    {
        if (true === $this->remoteModeEnabled) {
            return true;
        }

        $validatorApplicationFilename = $this->validatorApplicationDownloadIsArchive()
            ? $this->resolveAppZipFilename()
            : $this->resolveAppJarFilename();

        if (!$this->runFileDownload($this->validatorDownloadUrl, $validatorApplicationFilename)) {
            $this->addInternalErrorMessageToMessageBag(InvoiceSuiteStringUtils::sprintf('Unable to download from %s containing the JAVA-Application', $this->validatorDownloadUrl));

            return false;
        }

        $validatorScenarioDownloadUrl = $this->resolveValidatorScenarioDownloadUrl();

        if (!$this->runFileDownload($validatorScenarioDownloadUrl, $this->resolveScenatioZipFilename())) {
            $this->addInternalErrorMessageToMessageBag(InvoiceSuiteStringUtils::sprintf('Unable to download from %s containing the validation scenarios', $validatorScenarioDownloadUrl));

            return false;
        }

        return true;
    }

    /**
     * Unpack required files
     *
     * @return bool
     *
     * @throws InvoiceSuiteInvalidArgumentException
     */
    private function unpackRequiredFiles(): bool
    {
        if (true === $this->remoteModeEnabled) {
            return true;
        }

        $validatorAppFile = $this->resolveAppZipFilename();
        $validatorScenarioFile = $this->resolveScenatioZipFilename();

        if ($this->validatorApplicationDownloadIsArchive()) {
            if (!$this->unpackRequiredFile($validatorAppFile)) {
                $this->addInternalErrorMessageToMessageBag(InvoiceSuiteStringUtils::sprintf('Unable to unpack archive %s containing the JAVA-Application', $validatorAppFile));

                return false;
            }
        }

        if (!$this->unpackRequiredFile($validatorScenarioFile)) {
            $this->addInternalErrorMessageToMessageBag(InvoiceSuiteStringUtils::sprintf('Unable to unpack archive %s containing the validation scenarios', $validatorScenarioFile));

            return false;
        }

        return true;
    }

    /**
     * Returns whether the configured validator application is provided as a ZIP archive
     *
     * @return bool
     */
    private function validatorApplicationDownloadIsArchive(): bool
    {
        $validatorDownloadPath = parse_url($this->validatorDownloadUrl, PHP_URL_PATH);

        return InvoiceSuiteStringUtils::is($validatorDownloadPath) && 'zip' === InvoiceSuiteStringUtils::lower(InvoiceSuiteFileUtils::getFileExtension($validatorDownloadPath));
    }

    /**
     * Unpack single required file
     *
     * @param  string $filename
     * @return bool
     *
     * @throws InvoiceSuiteInvalidArgumentException
     */
    private function unpackRequiredFile(
        string $filename
    ): bool {
        if (true === $this->remoteModeEnabled) {
            return true;
        }

        $zipArchive = new ZipArchive();

        if (true !== $zipArchive->open($filename)) {
            $this->addInternalErrorMessageToMessageBag(InvoiceSuiteStringUtils::sprintf('Failed to open ZIP archive %s', $filename));

            return false;
        }

        $numFilesExists = 0;

        for ($i = 0; $i < $zipArchive->numFiles; ++$i) {
            $zipStat = $zipArchive->statIndex($i);
            $realfilename = InvoiceSuitePathUtils::combinePathWithFile($this->resolveBaseDirectory(), $zipStat['name']);

            if (InvoiceSuiteFileUtils::isReadableFile($realfilename)) {
                ++$numFilesExists;
            }
        }

        if ($numFilesExists === $zipArchive->numFiles) {
            return true;
        }

        if (!$zipArchive->extractTo($this->resolveBaseDirectory())) {
            $zipArchive->close();
            $this->addInternalErrorMessageToMessageBag(InvoiceSuiteStringUtils::sprintf('Failed to extract ZIP archive %s', $filename));

            return false;
        }

        $zipArchive->close();

        return true;
    }

    /**
     * Runs the validator java application
     *
     * @return void
     *
     * @throws InvoiceSuiteInvalidArgumentException
     * @throws TypeError
     * @throws ValueError
     */
    private function performValidation(): void
    {
        if (true === $this->remoteModeEnabled) {
            $this->performValidationRemote();

            return;
        }

        $this->performValidationLocal();
    }

    /**
     * Runs the validator java application locally
     *
     * @return void
     *
     * @throws InvoiceSuiteInvalidArgumentException
     * @throws TypeError
     * @throws ValueError
     */
    private function performValidationLocal(): void
    {
        if (true === $this->remoteModeEnabled) {
            return;
        }

        $this->resetFileToValidateFilename();

        if (false === InvoiceSuiteFileUtils::putContentToFile($this->resolveFileToValidateFilename(), $this->getRawDocumentContent())) {
            $this->addInternalErrorMessageToMessageBag('Cannot create temporary file which contains the XML to validate');

            return;
        }

        $applicationOptions = [
            'java',
            '-jar',
            $this->resolveAppJarFilename(),
            '-r',
            $this->resolveBaseDirectory(),
            '-s',
            $this->resolveAppScenarioFilename(),
            $this->resolveFileToValidateFilename(),
        ];

        if (!$this->runValidationApplication($applicationOptions, $this->resolveBaseDirectory()) && !$this->hasInternalErrorMessagesInMessageBag()) {
            $this->parseValidatorXmlReportByFile();
        }
    }

    /**
     * Runs the validator java application on the remote host
     *
     * @return void
     *
     * @throws InvoiceSuiteInvalidArgumentException
     */
    private function performValidationRemote(): void
    {
        if (true !== $this->remoteModeEnabled) {
            return;
        }

        try {
            $httpConnection = curl_init($this->getRemoteModeUrl());

            curl_setopt($httpConnection, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($httpConnection, CURLOPT_HEADER, false);
            curl_setopt($httpConnection, CURLOPT_FOLLOWLOCATION, false);
            curl_setopt($httpConnection, CURLOPT_ENCODING, '');
            curl_setopt($httpConnection, CURLOPT_AUTOREFERER, true);
            curl_setopt($httpConnection, CURLOPT_CONNECTTIMEOUT, 10);
            curl_setopt($httpConnection, CURLOPT_TIMEOUT, 120);
            curl_setopt($httpConnection, CURLOPT_POST, true);
            curl_setopt($httpConnection, CURLOPT_POSTFIELDS, $this->getRawDocumentContent());
            curl_setopt($httpConnection, CURLOPT_HTTPHEADER, ['Content-Type: application/xml']);
            curl_setopt($httpConnection, CURLOPT_PROTOCOLS, CURLPROTO_HTTP | CURLPROTO_HTTPS);

            $response = curl_exec($httpConnection);

            if (false === $response) {
                $this->addInternalErrorMessageToMessageBag('Failed to connect to the host where the Validator is running in daemon mode');
                $this->addInternalErrorMessageToMessageBag(curl_error($httpConnection));

                return;
            }

            $responseStatusCode = curl_getinfo($httpConnection, CURLINFO_HTTP_CODE);

            if ($this->handleHttpError($responseStatusCode, $response)) {
                return;
            }

            if ($this->handleUnknownHttpError($responseStatusCode)) {
                return;
            }

            $this->handleHttpSuccess($response);
        } catch (Throwable $throwable) {
            $this->addInternalErrorMessageToMessageBag($throwable->getMessage());
        }
    }

    /**
     * Handle a document rejected by the remote validator (406)
     *
     * @param  int    $responseStatusCode
     * @param  string $response
     * @return bool
     *
     * @throws InvoiceSuiteInvalidArgumentException
     */
    private function handleHttpError(int $responseStatusCode, string $response): bool
    {
        if (!InvoiceSuiteArrayUtils::arrayContains([406], $responseStatusCode)) {
            return false;
        }

        $this->parseValidatorXmlReportByContent($response);

        if (!$this->hasErrorMessagesInMessageBag()) {
            $this->addErrorMessageToMessageBag('The document was rejected by the validator');
        }

        return true;
    }

    /**
     * Handle unknown HTTP error (not 200)
     *
     * @param  int  $responseStatusCode
     * @return bool
     *
     * @throws InvoiceSuiteInvalidArgumentException
     */
    private function handleUnknownHttpError(int $responseStatusCode): bool
    {
        if (200 === $responseStatusCode) {
            return false;
        }

        $this->addInternalErrorMessageToMessageBag(
            InvoiceSuiteStringUtils::sprintf('Unexpected HTTP status code: %s', $responseStatusCode)
        );

        return true;
    }

    /**
     * Check must handle general success response (200).
     *
     * @param  string $response
     * @return void
     */
    private function handleHttpSuccess(string $response): void
    {
        // Nothing here
    }

    /**
     * Parses the XML report from the validation app (JAVA application) and put errors
     * to messagebag
     *
     * @return void
     *
     * @throws InvoiceSuiteInvalidArgumentException
     * @throws TypeError
     * @throws ValueError
     */
    private function parseValidatorXmlReportByFile(): void
    {
        $reportFilename
            = InvoiceSuitePathUtils::combinePathWithFile(
                $this->resolveBaseDirectory(),
                InvoiceSuiteFileUtils::getFilenameWithoutExtension($this->resolveFileToValidateFilename()) . '-report.xml'
            );

        if (!InvoiceSuiteFileUtils::isReadableFile($reportFilename)) {
            return;
        }

        $domDocument = InvoiceSuiteXmlUtils::loadFile($reportFilename);

        if (false === $domDocument) {
            return;
        }

        $this->parseValidatorXmlReportByDomDocument($domDocument);
    }

    /**
     * Parses the XML content string containing the response from the validation app (JAVA application) and put errors
     * to messagebag
     *
     * @param  string $xmlContent
     * @return void
     *
     * @throws InvoiceSuiteInvalidArgumentException
     * @throws TypeError
     * @throws ValueError
     */
    private function parseValidatorXmlReportByContent(
        string $xmlContent
    ): void {
        if (InvoiceSuiteStringUtils::stringIsNullOrEmpty($xmlContent)) {
            return;
        }

        $domDocument = InvoiceSuiteXmlUtils::loadXml($xmlContent);

        if (false === $domDocument) {
            return;
        }

        $this->parseValidatorXmlReportByDomDocument($domDocument);
    }

    /**
     * Parses the XML DOMDocument containing the response from the validation app (JAVA application) and put errors
     * to messagebag
     *
     * @param  DOMDocument $domDocument
     * @return void
     *
     * @throws InvoiceSuiteInvalidArgumentException
     * @throws TypeError
     * @throws ValueError
     */
    private function parseValidatorXmlReportByDomDocument(
        DOMDocument $domDocument
    ): void {
        $domXPath = InvoiceSuiteXmlUtils::createDomXPath($domDocument);
        $domXPath->registerNamespace('rep', 'http://www.xoev.de/de/validator/varl/1');
        $domXPath->registerNamespace('s', 'http://www.xoev.de/de/validator/framework/1/scenarios');

        $messageTypeMaps = [
            InvoiceSuiteMessageSeverity::ERROR->value => 'error',
            InvoiceSuiteMessageSeverity::WARNING->value => 'warning',
            InvoiceSuiteMessageSeverity::INFO->value => 'information',
        ];

        $resultAreas = [
            'val-xsd',
            'val-sch.1',
            'val-sch.2',
            'val-xml',
        ];

        foreach ($resultAreas as $resultArea) {
            $queryResult = $domXPath->query(InvoiceSuiteStringUtils::sprintf("//rep:report/rep:scenarioMatched/rep:validationStepResult[@id='%s']/s:resource/s:name", $resultArea), registerNodeNS: false);
            $resourceName = InvoiceSuiteStringUtils::asNullWhenEmpty($queryResult->item(0)?->nodeValue);
            foreach ($messageTypeMaps as $messageType => $reportMessageType) {
                $queryResult = $domXPath->query(InvoiceSuiteStringUtils::sprintf("//rep:report/rep:scenarioMatched/rep:validationStepResult[@id='%s']/rep:message[@level='%s']", $resultArea, $reportMessageType), registerNodeNS: false);
                foreach ($queryResult as $reportMessage) {
                    /** @var DOMElement $reportMessage */
                    $messageCode = $reportMessage->getAttribute('code');
                    $messageLine = filter_var($reportMessage->getAttribute('lineNumber'), FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE);
                    $messageColumn = filter_var($reportMessage->getAttribute('columnNumber'), FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE);

                    $this->addMessageToMessageBag(
                        newMessageContent: null === $resourceName
                            ? $reportMessage->textContent
                            : InvoiceSuiteStringUtils::sprintf('%s: %s', $resourceName, $reportMessage->textContent),
                        newMessageSeverity: InvoiceSuiteMessageSeverity::from($messageType),
                        newMessageAdditionalData: [
                            'source' => 'kosit',
                            'ruleId' => InvoiceSuiteStringUtils::startsWith($resultArea, 'val-sch.') && 'UNSPECIFIC' !== $messageCode ? $messageCode : '',
                            'location' => $reportMessage->getAttribute('xpathLocation'),
                            'line' => $messageLine > 0 ? $messageLine : 0,
                            'column' => $messageColumn > 0 ? $messageColumn : 0,
                            'code' => $messageCode,
                        ]
                    );
                }
            }
        }
    }

    /**
     * Cleanup downloads and created files
     *
     * @return void
     */
    private function cleanupBaseDirectory(): void
    {
        if (true === $this->remoteModeEnabled) {
            return;
        }

        if (true === $this->cleanupBaseDirectoryIsDisabled) {
            return;
        }

        if (!InvoiceSuitePathUtils::isDirectory($this->resolveBaseDirectory())) {
            return;
        }

        $this->cleanupBaseDirectoryInternal($this->resolveBaseDirectory());
    }

    /**
     * Helper method for removeBaseDirectory
     *
     * @param  string $directoryToRemove
     * @return void
     */
    private function cleanupBaseDirectoryInternal(
        string $directoryToRemove
    ): void {
        if (true === $this->remoteModeEnabled) {
            return;
        }

        if (!InvoiceSuitePathUtils::isDirectory($directoryToRemove)) {
            return;
        }

        InvoiceSuitePathUtils::recursiveRemoveDirectory($directoryToRemove);
    }

    /**
     * Runs a process. If the process runned successfully this method
     * returns true, otherwise false
     *
     * @param  array<int, string> $command
     * @param  string             $workingdirectory
     * @return bool
     *
     * @throws InvoiceSuiteInvalidArgumentException
     */
    private function runValidationApplication(
        array $command,
        string $workingdirectory
    ): bool {
        try {
            $process = new Process($command);
            $process->setTimeout(0.0);
            $process->setWorkingDirectory($workingdirectory);
            $process->run();

            foreach (preg_split("/\r\n|\n|\r/", $process->getOutput()) as $outputLine) {
                $this->addInfoMessageToMessageBag($outputLine);
            }

            if (!$process->isSuccessful()) {
                if (InvoiceSuiteArrayUtils::arrayContains([-1, 255], $process->getExitCode())) {
                    $this->addInternalErrorMessageToMessageBag('Parsing error. The commandline arguments specified are incorrect');
                } elseif (InvoiceSuiteArrayUtils::arrayContains([-2, 254], $process->getExitCode())) {
                    $this->addInternalErrorMessageToMessageBag('Configuration error. There is an error loading the configuration and/or validation targets');
                } elseif (1 === $process->getExitCode()) {
                    $this->addErrorMessageToMessageBag('Validation error. One or more files were rejected');
                } else {
                    $this->addInternalErrorMessageToMessageBag(InvoiceSuiteStringUtils::sprintf('Validation process failed (exit code: %s)', $process->getExitCode()));
                }

                return false;
            }
        } catch (Throwable $throwable) {
            $this->addInternalErrorMessageToMessageBag($throwable->getMessage());

            return false;
        }

        return true;
    }

    /**
     * Run a file download.
     *
     * @param  string $url
     * @param  string $toFilePath
     * @param  bool   $forceOverwrite
     * @return bool
     *
     * @throws InvoiceSuiteInvalidArgumentException
     */
    private function runFileDownload(
        string $url,
        string $toFilePath,
        bool $forceOverwrite = false
    ): bool {
        if (InvoiceSuiteFileUtils::isReadableFile($toFilePath) && !$forceOverwrite) {
            return true;
        }

        $downloadedContent = file_get_contents($url);

        if (false === $downloadedContent) {
            $this->addInternalErrorMessageToMessageBag(InvoiceSuiteStringUtils::sprintf('Failed to download contents from %s', $url));

            return false;
        }

        if (false === InvoiceSuiteFileUtils::putContentToFile($toFilePath, $downloadedContent)) {
            $this->addInternalErrorMessageToMessageBag('Failed to save downloaded content');

            return false;
        }

        return true;
    }
}
