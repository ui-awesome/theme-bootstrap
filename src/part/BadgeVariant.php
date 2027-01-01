<?php

declare(strict_types=1);

namespace uiawesome\theme\bootstrap\part;

/**
 * Names the variants of a badge, a label with a short text or a count. Each case is a complete badge.
 */
enum BadgeVariant: string
{
    /**
     * An error, or something that a person cannot undo.
     */
    case DANGER = 'danger';

    /**
     * Neutral information.
     */
    case INFO = 'info';

    /**
     * Main color of the site.
     */
    case PRIMARY = 'primary';

    /**
     * Second color of the site.
     */
    case SECONDARY = 'secondary';

    /**
     * Something that finished as expected.
     */
    case SUCCESS = 'success';

    /**
     * Something that needs attention.
     */
    case WARNING = 'warning';
}
