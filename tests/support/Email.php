<?php

declare(strict_types=1);

namespace uiawesome\theme\bootstrap\tests\support;

use InvalidArgumentException;

use function filter_var;

/**
 * Represents an email address, a value object that rejects a wrong one.
 */
final readonly class Email
{
    /**
     * Creates the address.
     *
     * @throws InvalidArgumentException if the address is not complete.
     */
    public function __construct(
        /**
         * Text of the address.
         */
        public string $value,
    ) {
        if (filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException(
                'Enter a complete address, such as ada@example.com.',
            );
        }
    }
}
