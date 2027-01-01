<?php

declare(strict_types=1);

namespace uiawesome\theme\bootstrap\tests\support;

/**
 * Names the plans of an account, the choices of a select, of radio buttons and of checkboxes.
 */
enum Plan: string
{
    /**
     * Plan for one person.
     */
    case FREE = 'free';

    /**
     * Plan for several people.
     */
    case TEAM = 'team';
}
