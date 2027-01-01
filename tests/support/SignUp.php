<?php

declare(strict_types=1);

namespace uiawesome\theme\bootstrap\tests\support;

use uiawesome\model\attribute\{Label, ListOf};

/**
 * Represents the input of a sign-up form, with a property for every kind of control.
 */
final readonly class SignUp
{
    /**
     * Creates the input.
     *
     * @param list<Plan> $compare
     */
    public function __construct(
        /**
         * Address of the account, a value object.
         */
        #[Label('Email address', hint: 'We send the receipt here.')]
        public Email $email,
        /**
         * Plan of the account, an enum.
         */
        #[Label('Plan', placeholder: 'Choose one')]
        public Plan $plan,
        /**
         * Budget of the account.
         */
        public string $budget = '',
        /**
         * Color of the account.
         */
        public string $color = '#336699',
        /**
         * Plans to compare, a list.
         */
        #[ListOf(Plan::class)]
        public array $compare = [],
        /**
         * Photo of the account.
         */
        public string|null $photo = null,
        /**
         * Number of people in the account.
         */
        public int $seats = 1,
        /**
         * Whether the person accepts the terms.
         */
        #[Label('I accept the terms')]
        public bool $terms = false,
    ) {}
}
