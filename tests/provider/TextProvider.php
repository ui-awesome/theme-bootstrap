<?php

declare(strict_types=1);

namespace uiawesome\theme\bootstrap\tests\provider;

use uiawesome\html\core\component\{Breadcrumb, Dropdown, Menu};

/**
 * Data provider for {@see \uiawesome\theme\bootstrap\tests\ComponentTest} test cases.
 */
final class TextProvider
{
    /**
     * @return array<string, array{Breadcrumb|Dropdown|Menu, string, string}>
     */
    public static function items(): array
    {
        return [
            'breadcrumb' => [
                Breadcrumb::tag(),
                'Read only',
                '<span class="breadcrumb-link active pe-none">Read only</span>',
            ],
            'dropdown' => [
                Dropdown::tag()->content('Account'),
                '<span class="dropdown-item-text">Read only</span>',
                '<span class="menu-text d-flex align-items-center gap-2">Read only</span>',
            ],
            'menu' => [
                Menu::tag(),
                '<span class="nav-link navbar-text pe-none">Read only</span>',
                '<span class="nav-link pe-none">Read only</span>',
            ],
        ];
    }
}
