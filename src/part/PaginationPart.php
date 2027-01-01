<?php

declare(strict_types=1);

namespace uiawesome\theme\bootstrap\part;

/**
 * Names the parts of a pagination, for a widget that renders one.
 */
enum PaginationPart
{
    /**
     * `<li>` of every page.
     */
    case ITEM;

    /**
     * State of the `<li>` of the current page, added to {@see PaginationPart::ITEM}.
     */
    case ITEM_ACTIVE;

    /**
     * State of the `<li>` of a page that is not available, added to {@see PaginationPart::ITEM}.
     */
    case ITEM_DISABLED;

    /**
     * `<a>` of a page, or `<span>` when it has no link.
     */
    case LINK;

    /**
     * `<ul>` with the pages.
     */
    case ROOT;

    /**
     * Small size, added to {@see PaginationPart::ROOT}.
     */
    case SMALL;
}
