<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite;

use Composer\InstalledVersions as ComposerInstalledVersions;
use horstoeko\invoicesuite\utils\InvoiceSuitePathUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;
use Throwable;

/**
 * Class representing the internal InvoiceSuite path configuration and resolution
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 *
 * @internal
 */
final class InvoiceSuitePaths
{
    /**
     * The configured cache root directory for all caches
     *
     * @var string
     */
    private static string $cacheRootDirectory = '';

    /**
     * The configured cache directory for the serializer
     *
     * @var string
     */
    private static string $serializerCacheDirectory = '';

    /**
     * The configured cache directory for the InvoiceSuiteClassFinder
     *
     * @var string
     */
    private static string $classFinderCacheDirectory = '';

    /**
     * The configured cache directory for the visualizer
     *
     * @var string
     */
    private static string $visualizerCacheDirectory = '';

    /**
     * Get root directory
     *
     * @return string
     */
    public static function getRootDirectory(): string
    {
        return InvoiceSuitePathUtils::combineAllPaths(__DIR__, '..');
    }

    /**
     * Get the directory where all the sources are stored
     *
     * @return string
     */
    public static function getSourceDirectory(): string
    {
        return InvoiceSuitePathUtils::combineAllPaths(self::getRootDirectory(), 'src');
    }

    /**
     * Get my installation path
     *
     * @return string
     */
    public static function getInstallationPath(): string
    {
        return self::getInstallationPathByName('horstoeko/invoicesuite');
    }

    /**
     * Get vendor directory
     *
     * @return string
     */
    public static function getVendorPackagePath(): string
    {
        return dirname(self::getInstallationPath(), 2);
    }

    /**
     * Get the root path of the project which uses this project
     *
     * @return string
     */
    public static function getProjectRootPath(): string
    {
        return dirname(self::getVendorPackagePath());
    }

    /**
     * Get installation path of a package with name $packageName
     *
     * @param  string $packageName
     * @return string
     */
    public static function getInstallationPathByName(
        string $packageName
    ): string {
        try {
            return ComposerInstalledVersions::getInstallPath($packageName) ?? '';
            // @phpstan-ignore catch.neverThrown
        } catch (Throwable) {
            return '';
        }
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
        self::$cacheRootDirectory = $cacheRootDirectory;
    }

    /**
     * Get the cache root directory for all caches. This might be empty
     *
     * @return string
     */
    public static function getCacheRootDirectory(): string
    {
        return self::$cacheRootDirectory;
    }

    /**
     * Returns true if a cache root directory is configured, otherwise false
     *
     * @return bool
     */
    public static function hasCacheRootDirectory(): bool
    {
        return false === InvoiceSuiteStringUtils::stringIsNullOrEmpty(self::$cacheRootDirectory);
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
        self::$serializerCacheDirectory = $serializerCacheDirectory;
    }

    /**
     * Returns the cache directory for the internal serializer. This might be empty
     *
     * @return string
     */
    public static function getSerializerCacheDirectory(): string
    {
        return self::$serializerCacheDirectory;
    }

    /**
     * Returns true if a cache directory for the internal serializer is configured, otherwise false
     *
     * @return bool
     */
    public static function hasSerializerCacheDirectory(): bool
    {
        return false === InvoiceSuiteStringUtils::stringIsNullOrEmpty(self::$serializerCacheDirectory);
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
        self::$classFinderCacheDirectory = $classFinderCacheDirectory;
    }

    /**
     * Returns the cache directory for the InvoiceSuiteClassFinder. This might be empty
     *
     * @return string
     */
    public static function getClassFinderCacheDirectory(): string
    {
        return self::$classFinderCacheDirectory;
    }

    /**
     * Returns true if a cache directory for the InvoiceSuiteClassFinder is configured, otherwise false
     *
     * @return bool
     */
    public static function hasClassFinderCacheDirectory(): bool
    {
        return false === InvoiceSuiteStringUtils::stringIsNullOrEmpty(self::$classFinderCacheDirectory);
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
        self::$visualizerCacheDirectory = $visualizerCacheDirectory;
    }

    /**
     * Returns the cache directory for the visualizer. This might be empty
     *
     * @return string
     */
    public static function getVisualizerCacheDirectory(): string
    {
        return self::$visualizerCacheDirectory;
    }

    /**
     * Returns true if a cache directory for the visualizer is configured, otherwise false
     *
     * @return bool
     */
    public static function hasVisualizerCacheDirectory(): bool
    {
        return false === InvoiceSuiteStringUtils::stringIsNullOrEmpty(self::$visualizerCacheDirectory);
    }

    /**
     * Get the resolved class finder cache directory.
     *
     * @return string
     */
    public static function resolveClassFinderCacheDirectory(): string
    {
        return self::hasClassFinderCacheDirectory()
            ? self::getClassFinderCacheDirectory()
            : InvoiceSuitePathUtils::combineAllPaths(self::resolveCacheRootDirectory(), 'classfinder');
    }

    /**
     * Get the resolved serializer cache directory, respecting explicit settings.
     *
     * @return string
     */
    public static function resolveSerializerCacheDirectory(): string
    {
        return self::hasSerializerCacheDirectory()
            ? self::getSerializerCacheDirectory()
            : InvoiceSuitePathUtils::combineAllPaths(self::resolveCacheRootDirectory(), 'jms');
    }

    /**
     * Get the resolved visualizer cache directory, respecting explicit settings.
     *
     * @return string
     */
    public static function resolveVisualizerCacheDirectory(): string
    {
        return self::hasVisualizerCacheDirectory()
            ? self::getVisualizerCacheDirectory()
            : InvoiceSuitePathUtils::combineAllPaths(self::resolveCacheRootDirectory(), 'visualizer');
    }

    /**
     * Get the resolved cache root directory, respecting the configured root.
     *
     * @return string
     */
    public static function resolveCacheRootDirectory(): string
    {
        return self::hasCacheRootDirectory()
            ? self::getCacheRootDirectory()
            : InvoiceSuitePathUtils::combineAllPaths(InvoiceSuitePathUtils::getTempDirectory(), 'invoicesuite', 'cache');
    }
}
