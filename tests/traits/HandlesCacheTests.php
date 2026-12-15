<?php

declare(strict_types=1);

namespace horstoeko\invoicesuite\tests\traits;

use horstoeko\invoicesuite\utils\InvoiceSuiteCacheUtils;
use horstoeko\invoicesuite\utils\InvoiceSuitePackageVersion;
use horstoeko\invoicesuite\utils\InvoiceSuitePathUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;

trait HandlesCacheTests
{
    /**
     * Returns the cache-filename to test
     *
     * @param  string $isSubClassOf
     * @param  array  $discoveryNamespaces
     * @return string
     */
    protected function getClassFinderCacheFilename(
        string $isSubClassOf,
        array $discoveryNamespaces
    ): string {
        $cacheKey = InvoiceSuiteStringUtils::sprintf(
            'invoicesuite-cf-%s|%s|%s',
            InvoiceSuitePackageVersion::getInstalledVersion(),
            $isSubClassOf,
            implode(',', $discoveryNamespaces)
        );

        return InvoiceSuitePathUtils::combinePathWithFile(
            InvoiceSuiteCacheUtils::getClassFinderCacheDirectory(),
            InvoiceSuiteStringUtils::md5($cacheKey) . '.cache'
        );
    }
}
