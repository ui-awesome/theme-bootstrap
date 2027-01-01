<?php

declare(strict_types=1);

namespace uiawesome\theme\bootstrap\part;

/**
 * Names the colors of an alert that say nothing about its meaning.
 *
 * For a meaning, use {@see \uiawesome\html\core\component\part\AlertVariant}.
 */
enum AlertColor: string
{
    /**
     * Color with the most contrast. In Bootstrap 6 it is the inverse color.
     */
    case DARK = 'dark';

    /**
     * Color with the least contrast. In Bootstrap 6 it is the neutral color of an alert.
     */
    case LIGHT = 'light';

    /**
     * Main color of the site.
     */
    case PRIMARY = 'primary';

    /**
     * Second color of the site.
     */
    case SECONDARY = 'secondary';
}
