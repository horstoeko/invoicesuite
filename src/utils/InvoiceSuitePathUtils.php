<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\utils;

use horstoeko\stringmanagement\PathUtils;
use Random\RandomException;
use RuntimeException;

/**
 * Class representing some string utilities for directories/paths
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
class InvoiceSuitePathUtils extends PathUtils
{
    /**
     * Returns true if the given path is a directory.
     *
     * @param  string $directory
     * @return bool
     *
     * @phpstan-impure
     */
    public static function isDirectory(
        string $directory
    ): bool {
        return is_dir($directory);
    }

    /**
     * Create a directory, optionally including missing parent directories.
     *
     * @param  string $directory
     * @param  int    $permissions
     * @param  bool   $recursive
     * @return bool
     */
    public static function createDirectory(
        string $directory,
        int $permissions = 0700,
        bool $recursive = false
    ): bool {
        return mkdir($directory, $permissions, $recursive);
    }

    /**
     * Returns true if the given path is a readable directory.
     *
     * @param  string $directory
     * @return bool
     */
    public static function isReadableDirectory(
        string $directory
    ): bool {
        return static::isDirectory($directory) && is_readable($directory);
    }

    /**
     * Returns true if the given path is a writable directory.
     *
     * @param  string $directory
     * @return bool
     */
    public static function isWritableDirectory(
        string $directory
    ): bool {
        return static::isDirectory($directory) && is_writable($directory);
    }

    /**
     * Get the system temporary directory.
     *
     * @return string
     */
    public static function getTempDirectory(): string
    {
        return sys_get_temp_dir();
    }

    /**
     * Get a private temporary directory for InvoiceSuite.
     *
     * @return string
     *
     * @throws RuntimeException
     */
    public static function getPrivateTempDirectory(): string
    {
        static $privateDirectory = '';

        $tempDirectory = static::getTempDirectory();

        if ('Windows' === PHP_OS_FAMILY && '' === ini_get('sys_temp_dir')) {
            $localAppData = getenv('LOCALAPPDATA');

            if (false === $localAppData || '' === $localAppData) {
                throw new RuntimeException('Cannot resolve the Windows user temporary directory; configure sys_temp_dir');
            }

            $tempDirectory = static::combineAllPaths($localAppData, 'Temp');
        }

        $tempDirectory = realpath($tempDirectory);

        if (false === $tempDirectory) {
            throw new RuntimeException('Cannot resolve the system temporary directory');
        }

        $userId = 'Windows' === PHP_OS_FAMILY ? null : self::getCurrentUserId();

        if (dirname($privateDirectory) === $tempDirectory && self::isPrivateDirectory($privateDirectory, $userId)) {
            return $privateDirectory;
        }

        $directory = static::combineAllPaths($tempDirectory, 'invoicesuite-' . ($userId ?? 'private'));

        if (!self::isPrivateDirectory($directory, $userId)) {
            @static::createDirectory($directory);
        }

        if (!self::isPrivateDirectory($directory, $userId)) {
            for ($attempt = 0; $attempt < 3; ++$attempt) {
                try {
                    $candidateDirectory = $directory . '-' . bin2hex(random_bytes(16));
                } catch (RandomException $exception) {
                    throw new RuntimeException('Cannot generate a private temporary directory name', 0, $exception);
                }

                if (!@static::createDirectory($candidateDirectory)) {
                    continue;
                }

                if (!self::isPrivateDirectory($candidateDirectory, $userId)) {
                    break;
                }

                $privateDirectory = $candidateDirectory;

                return $privateDirectory;
            }

            throw new RuntimeException('Cannot create a private temporary directory for InvoiceSuite');
        }

        $privateDirectory = $directory;

        return $privateDirectory;
    }

    /**
     * Get the directory entries in the requested sorting order.
     *
     * @param  string             $directory
     * @param  0|1|2              $sortingOrder One of the SCANDIR_SORT_* constants
     * @return false|list<string>
     *
     * @phpstan-impure
     */
    public static function scanDirectory(
        string $directory,
        int $sortingOrder = SCANDIR_SORT_ASCENDING
    ): array|false {
        return scandir($directory, $sortingOrder);
    }

    /**
     * Remove an empty directory.
     *
     * @param  string $directory
     * @return bool
     *
     * @phpstan-impure
     */
    public static function removeDirectory(
        string $directory
    ): bool {
        return rmdir($directory);
    }

    /**
     * Get the effective user ID, even without the POSIX extension.
     *
     * @return int
     *
     * @throws RuntimeException
     */
    private static function getCurrentUserId(): int
    {
        if (function_exists('posix_geteuid')) {
            return posix_geteuid();
        }

        $file = tmpfile();

        if (false === $file) {
            throw new RuntimeException('Cannot determine the effective user ID');
        }

        $stat = fstat($file);

        fclose($file);

        if (false === $stat) {
            throw new RuntimeException('Cannot determine the effective user ID');
        }

        return $stat['uid'];
    }

    /**
     * Check whether the directory belongs exclusively to the current user.
     *
     * @param  string   $directory
     * @param  null|int $userId
     * @return bool
     */
    private static function isPrivateDirectory(string $directory, ?int $userId): bool
    {
        clearstatcache(true, $directory);

        if (!static::isWritableDirectory($directory) || is_link($directory)) {
            return false;
        }

        // Windows inherits permissions from the system temporary directory.
        if (null === $userId) {
            return realpath($directory) === $directory;
        }

        $stat = @lstat($directory);

        if (false === $stat || 0040000 !== ($stat['mode'] & 0170000) || $userId !== $stat['uid'] || 0700 !== ($stat['mode'] & 0777)) {
            return false;
        }

        // Other users must not be able to replace the directory through a writable parent.
        for ($parent = dirname($directory);; $parent = dirname($parent)) {
            clearstatcache(true, $parent);

            $stat = @lstat($parent);

            if (
                false === $stat
                || 0040000 !== ($stat['mode'] & 0170000)
                || !in_array($stat['uid'], [0, $userId], true)
                || (0 !== ($stat['mode'] & 0022) && 0 === ($stat['mode'] & 01000))
            ) {
                return false;
            }

            if ($parent === dirname($parent)) {
                return true;
            }
        }
    }
}
