<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\concerns;

use horstoeko\invoicesuite\documents\abstracts\InvoiceSuiteAbstractDocumentFormatProvider;
use horstoeko\invoicesuite\exceptions\InvoiceSuiteFormatProviderNotFoundException;
use horstoeko\invoicesuite\utils\InvoiceSuiteArrayUtils;
use horstoeko\invoicesuite\utils\InvoiceSuiteClassFinder;
use horstoeko\invoicesuite\utils\InvoiceSuiteStringUtils;

/**
 * Trait representing methods for handling format providers
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
trait HandlesDocumentFormatProviders
{
    /**
     * List of registered format providers
     *
     * @var array<InvoiceSuiteAbstractDocumentFormatProvider>
     */
    protected $registeredDocumentFormatProviders = [];

    /**
     * Get the list of registered format providers
     *
     * @return array<InvoiceSuiteAbstractDocumentFormatProvider>
     */
    public function getRegisteredDocumentFormatProviders(): array
    {
        return $this->registeredDocumentFormatProviders;
    }

    /**
     * Register another format provider
     *
     * @param  InvoiceSuiteAbstractDocumentFormatProvider $invoiceSuiteAbstractFormatProvider
     * @return static
     */
    public function registerDocumentFormatProvider(
        InvoiceSuiteAbstractDocumentFormatProvider $invoiceSuiteAbstractFormatProvider
    ): static {
        if (InvoiceSuiteArrayUtils::arrayContains($this->registeredDocumentFormatProviders, $invoiceSuiteAbstractFormatProvider)) {
            return $this;
        }

        $this->registeredDocumentFormatProviders[] = $invoiceSuiteAbstractFormatProvider;

        return $this;
    }

    /**
     * Remove an already defined format provider
     *
     * @param  InvoiceSuiteAbstractDocumentFormatProvider $existingProvider
     * @return static
     */
    public function unregisterDocumentFormatProvider(
        InvoiceSuiteAbstractDocumentFormatProvider $existingProvider
    ): static {
        if (($key = InvoiceSuiteArrayUtils::search($this->registeredDocumentFormatProviders, $existingProvider)) === false) {
            return $this;
        }

        unset($this->registeredDocumentFormatProviders[$key]);

        return $this;
    }

    /**
     * Find a format provider by it's id
     *
     * @param  string                                          $formatProviderUniqueId
     * @return null|InvoiceSuiteAbstractDocumentFormatProvider
     */
    public function findDocumentFormatProviderByUniqueId(
        string $formatProviderUniqueId
    ) {
        $formatProvider = InvoiceSuiteArrayUtils::filter(
            $this->registeredDocumentFormatProviders,
            static fn ($formatProvider): bool => InvoiceSuiteStringUtils::equalsNoCase($formatProvider->getUniqueId(), $formatProviderUniqueId)
        );

        if (InvoiceSuiteArrayUtils::empty($formatProvider)) {
            return null;
        }

        return InvoiceSuiteArrayUtils::first($formatProvider);
    }

    /**
     * Find a format provider by it's id. When no provider for the given unique id was found an exception is raised
     *
     * @param  string                                          $formatProviderUniqueId
     * @return null|InvoiceSuiteAbstractDocumentFormatProvider
     *
     * @throws InvoiceSuiteFormatProviderNotFoundException
     */
    public function findDocumentFormatProviderByUniqueIdOrFail(
        string $formatProviderUniqueId
    ) {
        $formatProvider = $this->findDocumentFormatProviderByUniqueId($formatProviderUniqueId);

        if (is_null($formatProvider)) {
            throw new InvoiceSuiteFormatProviderNotFoundException($formatProviderUniqueId);
        }

        return $formatProvider;
    }

    /**
     * Initialize additionall format providers
     *
     * @return static
     */
    public function resolveAvailableDocumentFormatProviders(): static
    {
        $classFinder = InvoiceSuiteClassFinder::factory();
        $classesWhichAreFormatProviders = $classFinder->getClassesWhenItsSubClassOf(InvoiceSuiteAbstractDocumentFormatProvider::class);

        foreach ($classesWhichAreFormatProviders as $classWhichIsFormatProvider) {
            $this->registerDocumentFormatProvider(new $classWhichIsFormatProvider());
        }

        return $this;
    }
}
