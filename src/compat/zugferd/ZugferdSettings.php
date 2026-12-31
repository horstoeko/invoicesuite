<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\zugferd;

use horstoeko\invoicesuite\InvoiceSuiteSettings;
use horstoeko\invoicesuite\utils\InvoiceSuitePathUtils;

/**
 * Class representing the general settings
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class ZugferdSettings
{
    /**
     * The filename of a ICC profile
     *
     * @var string
     */
    protected static $iccProfileFilename = 'sRGB2014.icc';

    /**
     * The filename of the XMP meta data
     *
     * @var string
     */
    protected static $xmpMetaDataFilename = 'facturx_extension_schema.xmp';

    /**
     * Get the number of decimals to use for amount values
     *
     * @return int
     */
    public static function getAmountDecimals(): int
    {
        return InvoiceSuiteSettings::getAmountDecimals();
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
        InvoiceSuiteSettings::setAmountDecimals($amountDecimals);
    }

    /**
     * Get the number of decimals to use for amount values
     *
     * @return int
     */
    public static function getQuantityDecimals(): int
    {
        return InvoiceSuiteSettings::getQuantityDecimals();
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
        InvoiceSuiteSettings::setQuantityDecimals($quantityDecimals);
    }

    /**
     * Get the number of decimals to use for percent values
     *
     * @return int
     */
    public static function getPercentDecimals(): int
    {
        return InvoiceSuiteSettings::getPercentDecimals();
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
        InvoiceSuiteSettings::setPercentDecimals($percentDecimals);
    }

    /**
     * Get the number of decimals to use for measure values
     *
     * @return int
     */
    public static function getMeasureDecimals(): int
    {
        return InvoiceSuiteSettings::getMeasureDecimals();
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
        InvoiceSuiteSettings::setMeasureDecimals($measureDecimals);
    }

    /**
     * Get the decimal separator
     *
     * @return string
     */
    public static function getDecimalSeparator(): string
    {
        return InvoiceSuiteSettings::getDecimalSeparator();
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
        InvoiceSuiteSettings::setDecimalSeparator($decimalSeparator);
    }

    /**
     * Get the thousands separator
     *
     * @return string
     */
    public static function getThousandsSeparator(): string
    {
        return InvoiceSuiteSettings::getThousandsSeparator();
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
        InvoiceSuiteSettings::setThousandsSeparator($thousandsSeparator);
    }

    /**
     * Get the filename of the ICC Profile
     *
     * @return string
     */
    public static function getIccProfileFilename(): string
    {
        return static::$iccProfileFilename;
    }

    /**
     * Set the filename of the ICC Profile
     *
     * @param  string $iccProfileFilename
     * @return void
     */
    public static function setIccProfileFilename(
        string $iccProfileFilename
    ): void {
        static::$iccProfileFilename = $iccProfileFilename;
    }

    /**
     * Get the filename for the XMP meta data
     *
     * @return string
     */
    public static function getXmpMetaDataFilename(): string
    {
        return static::$xmpMetaDataFilename;
    }

    /**
     * Set the filename for the XMP meta data
     *
     * @param  string $xmpMetaDataFilename
     * @return void
     */
    public static function setXmpMetaDataFilename(
        string $xmpMetaDataFilename
    ): void {
        static::$xmpMetaDataFilename = $xmpMetaDataFilename;
    }

    /**
     * Returns a list of node paths which have a special number of decimal places
     *
     * @return array<string, int>
     */
    public static function getSpecialDecimalPlacesMaps(): array
    {
        return InvoiceSuiteSettings::getSpecialDecimalPlacesMaps();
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
        return InvoiceSuiteSettings::getSpecialDecimalPlacesMap($nodePath, $defaultDecimalPlaces);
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
        InvoiceSuiteSettings::setSpecialDecimalPlacesMaps($specialDecimalPlacesMaps);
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
        InvoiceSuiteSettings::addSpecialDecimalPlacesMap($nodePath, $defaultDecimalPlaces);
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
        InvoiceSuiteSettings::setUnitAmountDecimals($defaultDecimalPlaces);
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
        InvoiceSuiteSettings::setCacheRootDirectory($cacheRootDirectory);
    }

    /**
     * Get the cache root directory for all caches. This might be empty
     *
     * @return string
     */
    public static function getCacheRootDirectory(): string
    {
        return InvoiceSuiteSettings::getCacheRootDirectory();
    }

    /**
     * Returns true if a cache root directory is configured, otherwise false
     *
     * @return bool
     */
    public static function hasCacheRootDirectory(): bool
    {
        return InvoiceSuiteSettings::hasCacheRootDirectory();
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
        InvoiceSuiteSettings::setSerializerCacheDirectory($serializerCacheDirectory);
    }

    /**
     * Returns the cache directory for the internal serializer. This might be empty
     *
     * @return string
     */
    public static function getSerializerCacheDirectory(): string
    {
        return InvoiceSuiteSettings::getSerializerCacheDirectory();
    }

    /**
     * Returns true if a cache directory for the internal serializer is configured, otherwise false
     *
     * @return bool
     */
    public static function hasSerializerCacheDirectory(): bool
    {
        return InvoiceSuiteSettings::hasSerializerCacheDirectory();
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
        InvoiceSuiteSettings::setClassFinderCacheDirectory($classFinderCacheDirectory);
    }

    /**
     * Returns the cache directory for the InvoiceSuiteClassFinder. This might be empty
     *
     * @return string
     */
    public static function getClassFinderCacheDirectory(): string
    {
        return InvoiceSuiteSettings::getClassFinderCacheDirectory();
    }

    /**
     * Returns true if a cache directory for the InvoiceSuiteClassFinder is configured, otherwise false
     *
     * @return bool
     */
    public static function hasClassFinderCacheDirectory(): bool
    {
        return InvoiceSuiteSettings::hasClassFinderCacheDirectory();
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
        InvoiceSuiteSettings::setVisualizerCacheDirectory($visualizerCacheDirectory);
    }

    /**
     * Returns the cache directory for the visualizer. This might be empty
     *
     * @return string
     */
    public static function getVisualizerCacheDirectory(): string
    {
        return InvoiceSuiteSettings::getVisualizerCacheDirectory();
    }

    /**
     * Returns true if a cache directory for the visualizer is configured, otherwise false
     *
     * @return bool
     */
    public static function hasVisualizerCacheDirectory(): bool
    {
        return InvoiceSuiteSettings::hasVisualizerCacheDirectory();
    }

    /**
     * Get root directory
     *
     * @return string
     */
    public static function getRootDirectory(): string
    {
        return InvoiceSuiteSettings::getRootDirectory();
    }

    /**
     * Get the directory where all the sources are stored
     *
     * @return string
     */
    public static function getSourceDirectory(): string
    {
        return InvoiceSuitePathUtils::combineAllPaths(static::getRootDirectory(), 'src', 'compat', 'zugferd');
    }

    /**
     * Get the directory where all the assets are stored
     *
     * @return string
     */
    public static function getAssetDirectory(): string
    {
        return InvoiceSuitePathUtils::combineAllPaths(static::getSourceDirectory(), 'assets');
    }

    /**
     * Get the directory where all the assets are stored
     *
     * @return string
     */
    public static function getYamlDirectory(): string
    {
        return InvoiceSuitePathUtils::combineAllPaths(static::getSourceDirectory(), 'yaml');
    }

    /**
     * Get the directory where all the validation files are located
     *
     * @return string
     */
    public static function getValidationDirectory(): string
    {
        return InvoiceSuitePathUtils::combineAllPaths(static::getSourceDirectory(), 'validation');
    }

    /**
     * Get the directory where all the schema (XSD) files are located
     *
     * @return string
     */
    public static function getSchemaDirectory(): string
    {
        return InvoiceSuitePathUtils::combineAllPaths(static::getSourceDirectory(), 'schema');
    }

    /**
     * Get the directory where all the stylesheets (XSLT) files are located
     *
     * @return string
     */
    public static function getSchematronDirectory(): string
    {
        return InvoiceSuitePathUtils::combineAllPaths(static::getSchemaDirectory(), 'schematron');
    }

    /**
     * Get the directory where all the stylesheets (XSLT) files are located
     *
     * @return string
     */
    public static function getXsltDirectory(): string
    {
        return InvoiceSuitePathUtils::combineAllPaths(static::getSchemaDirectory(), 'xslt');
    }

    /**
     * Get the full filename of the ICC profile to use
     *
     * @return string
     */
    public static function getFullIccProfileFilename(): string
    {
        return InvoiceSuitePathUtils::combinePathWithFile(static::getAssetDirectory(), static::$iccProfileFilename);
    }

    /**
     * Get the full filename containg the XNP information to user
     *
     * @return string
     */
    public static function getFullXmpMetaDataFilename(): string
    {
        return InvoiceSuitePathUtils::combinePathWithFile(static::getAssetDirectory(), static::$xmpMetaDataFilename);
    }

    /**
     * Set a PdfParser config
     *
     * This is optional, to allow for customization of PdfParser used by
     * PdfReader.
     *
     * Example:
     *
     * ```
     * $config = new Config();
     * $config->setDecodeMemoryLimit(16 * 1024 * 1024);
     * $config->setRetainImageContent(false);
     * ZugferdSettings::setPdfParserConfig($config);
     * ```
     *
     * @param  null|object $config
     * @return void
     */
    public static function setPdfParserConfig(?object $config): void
    {
        InvoiceSuiteSettings::setPdfParserConfig($config);
    }

    /**
     * Get the PdfParser config
     *
     * @return null|object
     */
    public static function getPdfParserConfig(): ?object
    {
        return InvoiceSuiteSettings::getPdfParserConfig();
    }

    /**
     * Get the KoSIT validator application download URL
     *
     * @return string
     */
    public static function getKositValidatorDownloadUrl(): string
    {
        return InvoiceSuiteSettings::getKositValidatorDownloadUrl();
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
        InvoiceSuiteSettings::setKositValidatorDownloadUrl($kositValidatorDownloadUrl);
    }

    /**
     * Get the default KoSIT validation scenario download URL
     *
     * @return string
     */
    public static function getKositValidatorDefaultScenarioDownloadUrl(): string
    {
        return InvoiceSuiteSettings::getKositValidatorDefaultScenarioDownloadUrl();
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
        InvoiceSuiteSettings::setKositValidatorDefaultScenarioDownloadUrl($kositValidatorDefaultScenarioDownloadUrl);
    }

    /**
     * Get the KoSIT validation scenario download URLs by document format provider unique ID
     *
     * @return array<string, string>
     */
    public static function getKositValidatorScenarioDownloadUrls(): array
    {
        return InvoiceSuiteSettings::getKositValidatorScenarioDownloadUrls();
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
        InvoiceSuiteSettings::setKositValidatorScenarioDownloadUrls($kositValidatorScenarioDownloadUrls);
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
        InvoiceSuiteSettings::addKositValidatorScenarioDownloadUrl($providerUniqueId, $kositValidatorScenarioDownloadUrl);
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
        InvoiceSuiteSettings::addKositValidatorScenarioDownloadUrls($kositValidatorScenarioDownloadUrls);
    }

    /**
     * Set default KoSIT validation scenario download URLs by document format provider unique ID
     *
     * @return void
     */
    public static function setDefaultKositValidatorScenarioDownloadUrls(): void
    {
        InvoiceSuiteSettings::setDefaultKositValidatorScenarioDownloadUrls();
    }

    /**
     * Get the Docuflair validator base URL
     *
     * @return string
     */
    public static function getDocuflairValidatorBaseUrl(): string
    {
        return InvoiceSuiteSettings::getDocuflairValidatorBaseUrl();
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
        InvoiceSuiteSettings::setDocuflairValidatorBaseUrl($docuflairValidatorBaseUrl);
    }

    /**
     * Get the Docuflair validator API key
     *
     * @return string
     */
    public static function getDocuflairValidatorApiKey(): string
    {
        return InvoiceSuiteSettings::getDocuflairValidatorApiKey();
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
        InvoiceSuiteSettings::setDocuflairValidatorApiKey($docuflairValidatorApiKey);
    }
}
