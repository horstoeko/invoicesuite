<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\utils;

use Closure;
use Composer\Autoload\ClassLoader;
use horstoeko\invoicesuite\InvoiceSuiteSettings;
use Throwable;

/**
 * class representing tools for classes finding
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class InvoiceSuiteClassFinder
{
    /**
     * Singleton instance (one per concrete subclass, see {@see self::factory()}).
     *
     * @var null|static
     */
    protected static ?self $invoiceSuiteClassFinder = null;

    /**
     * All class names known to the registered Composer class loader(s).
     *
     * @var array<int,string>
     */
    private array $classNames = [];

    /**
     * In-memory cache for subclass lookups, keyed by {@see self::buildCacheKey()}.
     *
     * @var array<string,array<int,string>>
     */
    private array $subClassNames = [];

    /**
     * Constructor (hidden, use {@see self::factory()})
     */
    final protected function __construct()
    {
        $this->init();
    }

    /**
     * Create a new instance of InvoiceSuiteClassFinder if needed
     *
     * @return static
     */
    public static function factory(): static
    {
        static::$invoiceSuiteClassFinder ??= new static();

        return static::$invoiceSuiteClassFinder;
    }

    /**
     * Clear
     *
     * @return static
     */
    public function clear(): static
    {
        $this->classNames = [];
        $this->subClassNames = [];

        return $this;
    }

    /**
     * Load classes
     *
     * @return static
     */
    public function init(): static
    {
        $this->clear();

        foreach (ClassLoader::getRegisteredLoaders() as $loader) {
            $this->classNames = InvoiceSuiteArrayUtils::merge($this->classNames, InvoiceSuiteArrayUtils::keys($loader->getClassMap()));
        }

        return $this;
    }

    /**
     * Returns an array of all classes which are a subclass of $subClassOf. When $discoveryNamespaces
     * is not empty, only classes belonging to one of these namespaces are considered, which avoids
     * autoloading (and thus loading into memory) every other class known to the composer classloader
     *
     * @param  string             $isSubClassOf
     * @param  bool               $disableCache
     * @return array<int, string>
     */
    public function getClassesWhenItsSubClassOf(
        string $isSubClassOf,
        bool $disableCache = false
    ): array {
        $discoveryNamespaces = $this->getDiscoveryNamespaces();
        $cacheKey = $this->buildCacheKey($isSubClassOf, $discoveryNamespaces);

        if (!$disableCache && InvoiceSuiteArrayUtils::keyExists($this->subClassNames, $cacheKey)) {
            return $this->subClassNames[$cacheKey];
        }

        $cacheFilename = InvoiceSuiteStringUtils::md5(InvoiceSuiteStringUtils::sprintf('invoicesuite-cf-%s', $cacheKey)) . '.cache';
        $cacheFilepath = InvoiceSuitePaths::resolveClassFinderCacheDirectory();
        $cacheFilenameFq = InvoiceSuitePathUtils::combinePathWithFile($cacheFilepath, $cacheFilename);

        if (!$disableCache) {
            $cached = $this->readCacheFile($cacheFilenameFq);

            if (InvoiceSuiteArrayUtils::is($cached)) {
                $this->subClassNames[$cacheKey] = $cached;

                return $cached;
            }
        }

        $classNamesToScan = InvoiceSuiteArrayUtils::empty($discoveryNamespaces)
            ? $this->classNames
            : InvoiceSuiteArrayUtils::filter(
                $this->classNames,
                static function (string $className) use ($discoveryNamespaces): bool {
                    foreach ($discoveryNamespaces as $discoveryNamespace) {
                        if (InvoiceSuiteStringUtils::startsWith($className, $discoveryNamespace . '\\')) {
                            return true;
                        }
                    }

                    return false;
                }
            );

        $classes = [];

        $previousErrorReportingState = error_reporting();
        error_reporting(E_ALL & ~E_DEPRECATED);

        try {
            foreach ($classNamesToScan as $className) {
                try {
                    if ($this->isExceptionClass($className)) {
                        continue;
                    }

                    if (is_subclass_of($className, $isSubClassOf)) {
                        $classes[] = $className;
                    }

                    // @phpstan-ignore catch.neverThrown
                } catch (Throwable) {
                }
            }
        } finally {
            error_reporting($previousErrorReportingState);
        }

        if (!$disableCache) {
            $this->writeCacheFile($cacheFilenameFq, $classes);
        }

        $this->subClassNames[$cacheKey] = $classes;

        return $classes;
    }

    /**
     * Composer helper for clearing cache
     *
     * @return void
     */
    public static function clearCache(): void
    {
        $cacheDirectory = InvoiceSuitePaths::resolveClassFinderCacheDirectory();

        self::withCacheLock($cacheDirectory, LOCK_EX, static function () use ($cacheDirectory): void {
            $cacheFiles = glob(InvoiceSuitePathUtils::combinePathWithFile($cacheDirectory, '*.cache'));
            $cacheFiles = false === $cacheFiles ? [] : $cacheFiles;

            foreach ($cacheFiles as $cacheFile) {
                if (InvoiceSuiteFileUtils::isReadableFile($cacheFile)) {
                    unlink($cacheFile);
                }
            }
        });
    }

    /**
     * Normalize and return the list of discovery namespaces so that equivalent but differently
     * ordered/formatted lists resolve to the exact same cache key:
     *
     *  - trim trailing separators
     *  - drop empties
     *  - deduplicate
     *  - sort
     *
     * @return array<int, string>
     */
    private function getDiscoveryNamespaces(): array
    {
        $discoveryNamespaces = InvoiceSuiteSettings::getDiscoveryNamespaces();

        $normalized = InvoiceSuiteArrayUtils::map(
            static fn (string $discoveryNamespace): string => InvoiceSuiteStringUtils::trim($discoveryNamespace, '\\'),
            $discoveryNamespaces
        );

        $normalized = InvoiceSuiteArrayUtils::filter(
            $normalized,
            static fn (string $discoveryNamespace): bool => !InvoiceSuiteStringUtils::stringIsNullOrEmpty($discoveryNamespace)
        );

        return InvoiceSuiteArrayUtils::sort(
            InvoiceSuiteArrayUtils::values(
                InvoiceSuiteArrayUtils::unique($normalized)
            )
        );
    }

    /**
     * Build a cache key to include $discoveryNamespaces if specified. Empty list should keep the same value.
     * The list of namespaces should be normalized to ensure same key is generated.
     *
     * @param  string             $isSubClassOf
     * @param  array<int, string> $discoveryNamespaces
     * @return string
     */
    private function buildCacheKey(string $isSubClassOf, array $discoveryNamespaces): string
    {
        return InvoiceSuitePackageVersion::getInstalledVersion() . '|' . $isSubClassOf . '|' . implode(',', $discoveryNamespaces);
    }

    /**
     * Check for classes which should not be checked
     *
     * @param  string $className
     * @return bool
     */
    private function isExceptionClass(string $className): bool
    {
        return InvoiceSuiteStringUtils::startsWith($className, 'Symfony\\');
    }

    /**
     * Read a cache file while holding a shared directory lock.
     *
     * @param  string $cacheFilename
     * @return mixed
     */
    private function readCacheFile(string $cacheFilename): mixed
    {
        return self::withCacheLock(dirname($cacheFilename), LOCK_SH, static function () use ($cacheFilename): mixed {
            clearstatcache(true, $cacheFilename);

            if (!InvoiceSuiteFileUtils::isReadableFile($cacheFilename)) {
                return null;
            }

            return require $cacheFilename;
        });
    }

    /**
     * Write a cache file while holding an exclusive directory lock.
     *
     * @param  string             $cacheFilename
     * @param  array<int, string> $classes
     * @return void
     */
    private function writeCacheFile(string $cacheFilename, array $classes): void
    {
        $cacheDirectory = dirname($cacheFilename);

        if (!InvoiceSuitePathUtils::isDirectory($cacheDirectory)) {
            @InvoiceSuitePathUtils::createDirectory(directory: $cacheDirectory, recursive: true);
        }

        self::withCacheLock($cacheDirectory, LOCK_EX, static function () use ($cacheFilename, $classes): void {
            $cacheFilePhpCode = "<?php\ndeclare(strict_types=1);\nreturn " . var_export(InvoiceSuiteArrayUtils::values($classes), true) . ";\n";

            InvoiceSuiteFileUtils::putContentToFile($cacheFilename, $cacheFilePhpCode);
        });
    }

    /**
     * Execute a cache operation under a shared or exclusive directory lock.
     * The lock file must remain in place so that all processes use the same lock.
     * If locking is unavailable, skip the file cache operation.
     *
     * @template T
     *
     * @param  string       $cacheDirectory
     * @param  int          $lockOperation
     * @param  Closure(): T $cacheOperation
     * @return null|T
     */
    private static function withCacheLock(string $cacheDirectory, int $lockOperation, Closure $cacheOperation): mixed
    {
        if (!InvoiceSuitePathUtils::isDirectory($cacheDirectory)) {
            return null;
        }

        $lockFilename = InvoiceSuitePathUtils::combinePathWithFile($cacheDirectory, 'classfinder.lock');
        $lockFileHandle = @fopen($lockFilename, 'c+b');

        if (false === $lockFileHandle) {
            return null;
        }

        try {
            if (!@flock($lockFileHandle, $lockOperation)) {
                return null;
            }

            return $cacheOperation();
        } finally {
            flock($lockFileHandle, LOCK_UN);
            fclose($lockFileHandle);
        }
    }
}
