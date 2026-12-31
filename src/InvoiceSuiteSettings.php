<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite;

use horstoeko\invoicesuite\utils\InvoiceSuitePaths;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;

/**
 * Class representing the general InvoiceSuite settings
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class InvoiceSuiteSettings
{
    /**
     * Default Discovery namespaces
     *
     * @var array<int, string>
     */
    private const DISCOVERY_DEFAULT_NAMESPACES = [
        'horstoeko\invoicesuite',
    ];

    /**
     * Default KoSIT validation scenario download URLs by document format provider unique ID
     *
     * @var array<string, string>
     */
    private const KOSIT_VALIDATOR_DEFAULT_SCENARIO_DOWNLOAD_URLS = [
        InvoiceSuiteBuiltInProviders::PEPPOL_30_INVOICE => 'https://github.com/itplr-kosit/validator-configuration-bis/releases/download/release-3.0.21/validation-configuration-bis-3.0.21.zip',
        InvoiceSuiteBuiltInProviders::PEPPOL_30_CREDIT_NOTE => 'https://github.com/itplr-kosit/validator-configuration-bis/releases/download/release-3.0.21/validation-configuration-bis-3.0.21.zip',
    ];

    /**
     * The number of decimals for amount values
     *
     * @var int
     */
    protected static $amountDecimals = 2;

    /**
     * The number of decimals for quantity values
     *
     * @var int
     */
    protected static $quantityDecimals = 2;

    /**
     * The number of decimals for percent values
     *
     * @var int
     */
    protected static $percentDecimals = 2;

    /**
     * The number of decimals for measure values
     *
     * @var int
     */
    protected static $measureDecimals = 2;

    /**
     * The decimal separator
     *
     * @var string
     */
    protected static $decimalSeparator = '.';

    /**
     * The thousands seperator
     *
     * @var string
     */
    protected static $thousandsSeparator = '';

    /**
     * Node paths which present an amount. Used for special amount formatting
     *
     * @var array<string,int>
     */
    protected static $specialDecimalPlacesMaps = [];

    /**
     * Namespaces to restrict class discovery to. Defaults to the InvoiceSuite namespace.
     * Empty means no namespace restriction (scan every class in the Composer class maps).
     *
     * @var array<int,string>
     */
    protected static $discoveryNamespaces = self::DISCOVERY_DEFAULT_NAMESPACES;

    /**
     * An optional config for a PDF parser (actually only used by smalot\pdfparser)
     *
     * @var ?object
     */
    protected static $pdfParserConfig;

    /**
     * KoSIT validator application download URL
     *
     * @var string
     */
    protected static $kositValidatorDownloadUrl = 'https://github.com/itplr-kosit/validator/releases/download/v1.6.2/validator-1.6.2-standalone.jar';

    /**
     * Default KoSIT validation scenario download URL
     *
     * @var string
     */
    protected static $kositValidatorDefaultScenarioDownloadUrl = 'https://github.com/itplr-kosit/validator-configuration-xrechnung/releases/download/v2026-01-31/xrechnung-3.0.2-validator-configuration-2026-01-31.zip';

    /**
     * KoSIT validation scenario download URLs by document format provider unique ID
     *
     * @var array<string, string>
     */
    protected static $kositValidatorScenarioDownloadUrls = self::KOSIT_VALIDATOR_DEFAULT_SCENARIO_DOWNLOAD_URLS;

    /**
     * Docuflair validator base URL
     *
     * @var string
     */
    protected static $docuflairValidatorBaseUrl = 'https://invoice.docuflair.com';

    /**
     * Docuflair validator API key
     *
     * @var string
     */
    protected static $docuflairValidatorApiKey = '';

    /**
     * Get the number of decimals to use for amount values
     *
     * @return int
     */
    public static function getAmountDecimals(): int
    {
        return static::$amountDecimals;
    }

    /**
     * Set the number of decimals to use for amount values
     *
     * @param  int  $amountDecimals
     * @return void
     */
    public static function setAmountDecimals(
        int $amountDecimals
    ): void {
        static::$amountDecimals = $amountDecimals;
    }

    /**
     * Get the number of decimals to use for amount values
     *
     * @return int
     */
    public static function getQuantityDecimals(): int
    {
        return static::$quantityDecimals;
    }

    /**
     * Set the number of decimals to use for quantity values
     *
     * @param  int  $quantityDecimals
     * @return void
     */
    public static function setQuantityDecimals(
        int $quantityDecimals
    ): void {
        static::$quantityDecimals = $quantityDecimals;
    }

    /**
     * Get the number of decimals to use for percent values
     *
     * @return int
     */
    public static function getPercentDecimals(): int
    {
        return static::$percentDecimals;
    }

    /**
     * Set the number of decimals to use for percent values
     *
     * @param  int  $percentDecimals
     * @return void
     */
    public static function setPercentDecimals(
        int $percentDecimals
    ): void {
        static::$percentDecimals = $percentDecimals;
    }

    /**
     * Get the number of decimals to use for measure values
     *
     * @return int
     */
    public static function getMeasureDecimals(): int
    {
        return static::$measureDecimals;
    }

    /**
     * Set the number of decimals to use for measure values
     *
     * @param  int  $measureDecimals
     * @return void
     */
    public static function setMeasureDecimals(
        int $measureDecimals
    ): void {
        static::$measureDecimals = $measureDecimals;
    }

    /**
     * Get the decimal separator
     *
     * @return string
     */
    public static function getDecimalSeparator(): string
    {
        return static::$decimalSeparator;
    }

    /**
     * Set the decimal separator
     *
     * @param  string $decimalSeparator
     * @return void
     */
    public static function setDecimalSeparator(
        string $decimalSeparator
    ): void {
        static::$decimalSeparator = $decimalSeparator;
    }

    /**
     * Get the thousands separator
     *
     * @return string
     */
    public static function getThousandsSeparator(): string
    {
        return static::$thousandsSeparator;
    }

    /**
     * Set the thousands separator
     *
     * @param  string $thousandsSeparator
     * @return void
     */
    public static function setThousandsSeparator(
        string $thousandsSeparator
    ): void {
        static::$thousandsSeparator = $thousandsSeparator;
    }

    /**
     * Returns a list of node paths which have a special number of decimal places
     *
     * @return array<string, int>
     */
    public static function getSpecialDecimalPlacesMaps(): array
    {
        return static::$specialDecimalPlacesMaps;
    }

    /**
     * Get a specific map for node paths with a special number of decimal places. If not map
     * is found then the default value is returns
     *
     * @param  string $nodePath
     * @param  int    $defaultDecimalPlaces
     * @return int
     */
    public static function getSpecialDecimalPlacesMap(
        string $nodePath,
        int $defaultDecimalPlaces
    ): int {
        $nodePath = preg_replace('@\[\d+\]@', '', $nodePath);

        return static::$specialDecimalPlacesMaps[$nodePath] ?? $defaultDecimalPlaces;
    }

    /**
     * Update the map of node paths which have a special number of decimal places
     *
     * @param  array<string, int> $specialDecimalPlacesMaps
     * @return void
     */
    public static function setSpecialDecimalPlacesMaps(
        array $specialDecimalPlacesMaps
    ): void {
        static::$specialDecimalPlacesMaps = $specialDecimalPlacesMaps;
    }

    /**
     * Add a new map for a node path with a special number of decimal places
     *
     * @param  string $nodePath
     * @param  int    $defaultDecimalPlaces
     * @return void
     */
    public static function addSpecialDecimalPlacesMap(
        string $nodePath,
        int $defaultDecimalPlaces
    ): void {
        $nodePath = preg_replace('@\[\d+\]@', '', $nodePath);

        static::$specialDecimalPlacesMaps[$nodePath] = $defaultDecimalPlaces;
    }

    /**
     * Set the number of decimals to use for unit single amount (unit prices) values
     *
     * @param  int  $defaultDecimalPlaces
     * @return void
     */
    public static function setUnitAmountDecimals(
        int $defaultDecimalPlaces
    ): void {
        static::addSpecialDecimalPlacesMap('/rsm:CrossIndustryInvoice/rsm:SupplyChainTradeTransaction/ram:IncludedSupplyChainTradeLineItem/ram:SpecifiedLineTradeAgreement/ram:GrossPriceProductTradePrice/ram:ChargeAmount', $defaultDecimalPlaces);
        static::addSpecialDecimalPlacesMap('/rsm:CrossIndustryInvoice/rsm:SupplyChainTradeTransaction/ram:IncludedSupplyChainTradeLineItem/ram:SpecifiedLineTradeAgreement/ram:NetPriceProductTradePrice/ram:ChargeAmount', $defaultDecimalPlaces);
        static::addSpecialDecimalPlacesMap('/Invoice/cac:InvoiceLine/cac:Price/cbc:PriceAmount', $defaultDecimalPlaces);
        static::addSpecialDecimalPlacesMap('/*/cac:InvoiceLine/cac:Price/cbc:PriceAmount', $defaultDecimalPlaces);
    }

    /**
     * Set the cache root directory for all caches
     *
     * @param  string $cacheRootDirectory
     * @return void
     */
    public static function setCacheRootDirectory(
        string $cacheRootDirectory
    ): void {
        InvoiceSuitePaths::setCacheRootDirectory($cacheRootDirectory);
    }

    /**
     * Get the cache root directory for all caches. This might be empty
     *
     * @return string
     */
    public static function getCacheRootDirectory(): string
    {
        return InvoiceSuitePaths::getCacheRootDirectory();
    }

    /**
     * Returns true if a cache root directory is configured, otherwise false
     *
     * @return bool
     */
    public static function hasCacheRootDirectory(): bool
    {
        return InvoiceSuitePaths::hasCacheRootDirectory();
    }

    /**
     * Set the cache directory for the internal serializer
     *
     * @param  string $serializerCacheDirectory
     * @return void
     */
    public static function setSerializerCacheDirectory(
        string $serializerCacheDirectory
    ): void {
        InvoiceSuitePaths::setSerializerCacheDirectory($serializerCacheDirectory);
    }

    /**
     * Returns the cache directory for the internal serializer. This might be empty
     *
     * @return string
     */
    public static function getSerializerCacheDirectory(): string
    {
        return InvoiceSuitePaths::getSerializerCacheDirectory();
    }

    /**
     * Returns true if a cache directory for the internal serializer is configured, otherwise false
     *
     * @return bool
     */
    public static function hasSerializerCacheDirectory(): bool
    {
        return InvoiceSuitePaths::hasSerializerCacheDirectory();
    }

    /**
     * Set the cache directory for the InvoiceSuiteClassFinder
     *
     * @param  string $classFinderCacheDirectory
     * @return void
     */
    public static function setClassFinderCacheDirectory(
        string $classFinderCacheDirectory
    ): void {
        InvoiceSuitePaths::setClassFinderCacheDirectory($classFinderCacheDirectory);
    }

    /**
     * Returns the cache directory for the InvoiceSuiteClassFinder. This might be empty
     *
     * @return string
     */
    public static function getClassFinderCacheDirectory(): string
    {
        return InvoiceSuitePaths::getClassFinderCacheDirectory();
    }

    /**
     * Returns true if a cache directory for the InvoiceSuiteClassFinder is configured, otherwise false
     *
     * @return bool
     */
    public static function hasClassFinderCacheDirectory(): bool
    {
        return InvoiceSuitePaths::hasClassFinderCacheDirectory();
    }

    /**
     * Set the cache directory for the visualizer
     *
     * @param  string $visualizerCacheDirectory
     * @return void
     */
    public static function setVisualizerCacheDirectory(
        string $visualizerCacheDirectory
    ): void {
        InvoiceSuitePaths::setVisualizerCacheDirectory($visualizerCacheDirectory);
    }

    /**
     * Returns the cache directory for the visualizer. This might be empty
     *
     * @return string
     */
    public static function getVisualizerCacheDirectory(): string
    {
        return InvoiceSuitePaths::getVisualizerCacheDirectory();
    }

    /**
     * Returns true if a cache directory for the visualizer is configured, otherwise false
     *
     * @return bool
     */
    public static function hasVisualizerCacheDirectory(): bool
    {
        return InvoiceSuitePaths::hasVisualizerCacheDirectory();
    }

    /**
     * Replace the namespaces used for class discovery. Include the InvoiceSuite namespace
     * when adding external providers or validators to keep the built-in classes available.
     * Pass an empty array to disable namespace filtering.
     *
     * @param  array<int, string> $discoveryNamespaces
     * @return void
     */
    public static function setDiscoveryNamespaces(
        array $discoveryNamespaces
    ): void {
        static::$discoveryNamespaces = $discoveryNamespaces;
    }

    /**
     * Append a non-empty namespace prefix to the configured discovery namespaces
     *
     * Null values and empty strings are ignored.
     *
     * @param  null|string $discoveryNamespace
     * @return void
     */
    public static function addDiscoveryNamespace(
        ?string $discoveryNamespace
    ): void {
        if (InvoiceSuiteStringUtils::stringIsNullOrEmpty($discoveryNamespace)) {
            return;
        }

        static::$discoveryNamespaces[] = $discoveryNamespace;
    }

    /**
     * Append namespace prefixes to the configured discovery namespaces
     *
     * Null values and empty strings are ignored.
     * Adding prefixes to an empty list enables namespace filtering for those prefixes.
     *
     * @param  array<int, null|string> $discoveryNamespaces
     * @return void
     */
    public static function addDiscoveryNamespaces(
        array $discoveryNamespaces
    ): void {
        foreach ($discoveryNamespaces as $discoveryNamespace) {
            static::addDiscoveryNamespace($discoveryNamespace);
        }
    }

    /**
     * Get the namespaces used for class discovery. Defaults to the InvoiceSuite namespace.
     * Empty means no namespace restriction.
     *
     * @return array<int, string>
     */
    public static function getDiscoveryNamespaces(): array
    {
        return static::$discoveryNamespaces;
    }

    /**
     * Set default namespaces used for class discovery
     *
     * @return void
     */
    public static function setDefaultDiscoveryNamespaces(): void
    {
        static::setDiscoveryNamespaces(self::DISCOVERY_DEFAULT_NAMESPACES);
    }

    /**
     * Get root directory
     *
     * @return string
     */
    public static function getRootDirectory(): string
    {
        return InvoiceSuitePaths::getRootDirectory();
    }

    /**
     * Get the directory where all the sources are stored
     *
     * @return string
     */
    public static function getSourceDirectory(): string
    {
        return InvoiceSuitePaths::getSourceDirectory();
    }

    /**
     * Get a PdfParser config
     *
     * @param  null|object $config
     * @return void
     */
    public static function setPdfParserConfig(?object $config): void
    {
        self::$pdfParserConfig = $config;
    }

    /**
     * Get a PdfParser config
     *
     * @return null|object
     */
    public static function getPdfParserConfig(): ?object
    {
        return self::$pdfParserConfig;
    }

    /**
     * Get the KoSIT validator application download URL
     *
     * @return string
     */
    public static function getKositValidatorDownloadUrl(): string
    {
        return static::$kositValidatorDownloadUrl;
    }

    /**
     * Set the KoSIT validator application download URL
     *
     * @param  string $kositValidatorDownloadUrl
     * @return void
     */
    public static function setKositValidatorDownloadUrl(
        string $kositValidatorDownloadUrl
    ): void {
        if (false !== filter_var($kositValidatorDownloadUrl, FILTER_VALIDATE_URL)) {
            static::$kositValidatorDownloadUrl = $kositValidatorDownloadUrl;
        }
    }

    /**
     * Get the default KoSIT validation scenario download URL
     *
     * @return string
     */
    public static function getKositValidatorDefaultScenarioDownloadUrl(): string
    {
        return static::$kositValidatorDefaultScenarioDownloadUrl;
    }

    /**
     * Set the default KoSIT validation scenario download URL
     *
     * @param  string $kositValidatorDefaultScenarioDownloadUrl
     * @return void
     */
    public static function setKositValidatorDefaultScenarioDownloadUrl(
        string $kositValidatorDefaultScenarioDownloadUrl
    ): void {
        if (false !== filter_var($kositValidatorDefaultScenarioDownloadUrl, FILTER_VALIDATE_URL)) {
            static::$kositValidatorDefaultScenarioDownloadUrl = $kositValidatorDefaultScenarioDownloadUrl;
        }
    }

    /**
     * Get the KoSIT validation scenario download URLs by document format provider unique ID
     *
     * @return array<string, string>
     */
    public static function getKositValidatorScenarioDownloadUrls(): array
    {
        return static::$kositValidatorScenarioDownloadUrls;
    }

    /**
     * Replace the KoSIT validation scenario download URLs by document format provider unique ID.
     * Invalid URLs are ignored.
     *
     * @param  array<string, string> $kositValidatorScenarioDownloadUrls
     * @return void
     */
    public static function setKositValidatorScenarioDownloadUrls(
        array $kositValidatorScenarioDownloadUrls
    ): void {
        static::$kositValidatorScenarioDownloadUrls = [];

        static::addKositValidatorScenarioDownloadUrls($kositValidatorScenarioDownloadUrls);
    }

    /**
     * Add or replace the KoSIT validation scenario download URL for a document format provider.
     * Invalid URLs are ignored.
     *
     * @param  string $providerUniqueId
     * @param  string $kositValidatorScenarioDownloadUrl
     * @return void
     */
    public static function addKositValidatorScenarioDownloadUrl(
        string $providerUniqueId,
        string $kositValidatorScenarioDownloadUrl
    ): void {
        if (false === filter_var($kositValidatorScenarioDownloadUrl, FILTER_VALIDATE_URL)) {
            return;
        }

        static::$kositValidatorScenarioDownloadUrls[$providerUniqueId] = $kositValidatorScenarioDownloadUrl;
    }

    /**
     * Add or replace KoSIT validation scenario download URLs by document format provider unique ID.
     * Invalid URLs are ignored.
     *
     * @param  array<string, string> $kositValidatorScenarioDownloadUrls
     * @return void
     */
    public static function addKositValidatorScenarioDownloadUrls(
        array $kositValidatorScenarioDownloadUrls
    ): void {
        foreach ($kositValidatorScenarioDownloadUrls as $providerUniqueId => $kositValidatorScenarioDownloadUrl) {
            static::addKositValidatorScenarioDownloadUrl($providerUniqueId, $kositValidatorScenarioDownloadUrl);
        }
    }

    /**
     * Set default KoSIT validation scenario download URLs by document format provider unique ID
     *
     * @return void
     */
    public static function setDefaultKositValidatorScenarioDownloadUrls(): void
    {
        static::setKositValidatorScenarioDownloadUrls(self::KOSIT_VALIDATOR_DEFAULT_SCENARIO_DOWNLOAD_URLS);
    }

    /**
     * Get the Docuflair validator base URL
     *
     * @return string
     */
    public static function getDocuflairValidatorBaseUrl(): string
    {
        return static::$docuflairValidatorBaseUrl;
    }

    /**
     * Set the Docuflair validator base URL
     *
     * @param  string $docuflairValidatorBaseUrl
     * @return void
     */
    public static function setDocuflairValidatorBaseUrl(
        string $docuflairValidatorBaseUrl
    ): void {
        if (false !== filter_var($docuflairValidatorBaseUrl, FILTER_VALIDATE_URL)) {
            static::$docuflairValidatorBaseUrl = InvoiceSuiteStringUtils::trimEnd($docuflairValidatorBaseUrl, '/');
        }
    }

    /**
     * Get the Docuflair validator API key
     *
     * @return string
     */
    public static function getDocuflairValidatorApiKey(): string
    {
        return static::$docuflairValidatorApiKey;
    }

    /**
     * Set the Docuflair validator API key. An empty string clears the configured key.
     *
     * @param  string $docuflairValidatorApiKey
     * @return void
     */
    public static function setDocuflairValidatorApiKey(
        string $docuflairValidatorApiKey
    ): void {
        static::$docuflairValidatorApiKey = $docuflairValidatorApiKey;
    }
}
