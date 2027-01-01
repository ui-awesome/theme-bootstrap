<?php

declare(strict_types=1);

namespace uiawesome\theme\bootstrap\tests\support;

/**
 * Names the parts of {@see Report}, a widget that does not know Bootstrap.
 */
enum ReportPart
{
    /**
     * Link that downloads the report.
     */
    case DOWNLOAD;

    /**
     * Item of a page.
     */
    case PAGE;

    /**
     * Item of the current page.
     */
    case PAGE_CURRENT;

    /**
     * Link of a page.
     */
    case PAGE_LINK;

    /**
     * List of the pages.
     */
    case PAGES;

    /**
     * Label of a paid order.
     */
    case PAID;

    /**
     * Input that filters the orders.
     */
    case SEARCH;

    /**
     * Table of the orders.
     */
    case TABLE;
}
