<?php

declare(strict_types=1);

/**
 * This file is a part of horstoeko/invoicesuite
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace horstoeko\invoicesuite\concerns;

/**
 * Trait representing conditional fluent calls
 *
 * @category InvoiceSuite
 * @author   horstoeko <horstoeko@erling.com.de>
 * @license  https://opensource.org/licenses/MIT MIT
 * @see      https://github.com/horstoeko/invoicesuite
 */
trait HandlesConditionalFluentCalls
{
    /**
     * Execute a callback if the condition is satisfied
     *
     * @param  bool                    $condition
     * @param  callable(static): mixed $callback
     * @return static
     */
    public function when(
        bool $condition,
        callable $callback
    ): static {
        if ($condition) {
            $callback($this);
        }

        return $this;
    }
}
