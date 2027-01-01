<?php

declare(strict_types=1);

namespace uiawesome\theme\bootstrap\part;

/**
 * Names a color mode for one component and everything in it. Without a case, a component follows the page.
 */
enum ColorMode: string
{
    /**
     * Light text on a dark background.
     */
    case DARK = 'dark';

    /**
     * Dark text on a light background.
     */
    case LIGHT = 'light';
}
