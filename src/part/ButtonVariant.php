<?php

declare(strict_types=1);

namespace uiawesome\theme\bootstrap\part;

/**
 * Names the variants of a button, or of a link that looks like one. Combine a color with a size.
 */
enum ButtonVariant: string
{
    /**
     * Action that a person cannot undo.
     */
    case DANGER = 'danger';

    /**
     * Action that shows more information.
     */
    case INFO = 'info';

    /**
     * Large size.
     */
    case LARGE = 'lg';

    /**
     * Button that looks like a link.
     */
    case LINK = 'link';

    /**
     * {@see ButtonVariant::DANGER} with a border and no background.
     */
    case OUTLINE_DANGER = 'outline-danger';

    /**
     * {@see ButtonVariant::INFO} with a border and no background.
     */
    case OUTLINE_INFO = 'outline-info';

    /**
     * {@see ButtonVariant::PRIMARY} with a border and no background.
     */
    case OUTLINE_PRIMARY = 'outline-primary';

    /**
     * {@see ButtonVariant::SECONDARY} with a border and no background.
     */
    case OUTLINE_SECONDARY = 'outline-secondary';

    /**
     * {@see ButtonVariant::SUCCESS} with a border and no background.
     */
    case OUTLINE_SUCCESS = 'outline-success';

    /**
     * {@see ButtonVariant::WARNING} with a border and no background.
     */
    case OUTLINE_WARNING = 'outline-warning';

    /**
     * Main action of a page or form.
     */
    case PRIMARY = 'primary';

    /**
     * Any other action.
     */
    case SECONDARY = 'secondary';

    /**
     * Small size.
     */
    case SMALL = 'sm';

    /**
     * Action that completes or accepts something.
     */
    case SUCCESS = 'success';

    /**
     * Action that needs attention.
     */
    case WARNING = 'warning';
}
