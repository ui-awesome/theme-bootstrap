<?php

declare(strict_types=1);

namespace uiawesome\theme\bootstrap\part;

/**
 * Names the parts of a table and its variants, which follow the color mode.
 */
enum TablePart
{
    /**
     * State of a `<tr>` or of a cell that is selected.
     */
    case ACTIVE;

    /**
     * Borders on every side of each cell, added to {@see TablePart::ROOT}.
     */
    case BORDERED;

    /**
     * Mark on the row under the pointer, added to {@see TablePart::ROOT}.
     */
    case HOVER;

    /**
     * `<div>` around a table that scrolls when it is too wide.
     */
    case RESPONSIVE;

    /**
     * `<table>`.
     */
    case ROOT;

    /**
     * Less space in the cells, added to {@see TablePart::ROOT}.
     */
    case SMALL;

    /**
     * Another background in every second row, added to {@see TablePart::ROOT}.
     */
    case STRIPED;
}
