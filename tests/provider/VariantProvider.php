<?php

declare(strict_types=1);

namespace uiawesome\theme\bootstrap\tests\provider;

use uiawesome\html\core\component\part\AlertVariant;
use uiawesome\theme\bootstrap\part\{AlertColor, BadgeVariant, ButtonVariant, PaginationPart, TablePart};
use UnitEnum;

/**
 * Data provider for {@see \uiawesome\theme\bootstrap\tests\ThemeTest} test cases.
 */
final class VariantProvider
{
    /**
     * @return iterable<string, array{list<UnitEnum>|UnitEnum, string, string|null}> Parts, classes of Bootstrap 5 and
     * classes of Bootstrap 6, `null` where there are none.
     */
    public static function classes(): iterable
    {
        yield 'alert danger' => [
            AlertVariant::DANGER,
            'alert-danger',
            'theme-danger',
        ];
        yield 'alert dark' => [
            AlertColor::DARK,
            'alert-dark',
            'theme-inverse',
        ];
        yield 'alert light' => [
            AlertColor::LIGHT,
            'alert-light',
            null,
        ];
        yield 'alert primary' => [
            AlertColor::PRIMARY,
            'alert-primary',
            'theme-primary',
        ];
        yield 'alert secondary' => [
            AlertColor::SECONDARY,
            'alert-secondary',
            'theme-secondary',
        ];
        yield 'badge' => [
            BadgeVariant::WARNING,
            'badge text-bg-warning',
            'badge theme-warning',
        ];
        yield 'button' => [
            ButtonVariant::PRIMARY,
            'btn btn-primary',
            'btn-solid theme-primary',
        ];
        yield 'button large' => [
            [
                ButtonVariant::PRIMARY,
                ButtonVariant::LARGE,
            ],
            'btn btn-primary btn-lg',
            'btn-solid theme-primary btn btn-lg',
        ];
        yield 'button link' => [
            ButtonVariant::LINK,
            'btn btn-link',
            'btn btn-link',
        ];
        yield 'button outline' => [
            ButtonVariant::OUTLINE_DANGER,
            'btn btn-outline-danger',
            'btn-outline theme-danger',
        ];
        yield 'button small' => [
            [
                ButtonVariant::OUTLINE_SECONDARY,
                ButtonVariant::SMALL,
            ],
            'btn btn-outline-secondary btn-sm',
            'btn-outline theme-secondary btn btn-sm',
        ];
        yield 'pagination' => [
            [
                PaginationPart::ROOT,
                PaginationPart::SMALL,
            ],
            'pagination pagination-sm',
            'pagination pagination-sm',
        ];
        yield 'pagination page' => [
            [
                PaginationPart::ITEM,
                PaginationPart::ITEM_DISABLED,
            ],
            'page-item disabled',
            'page-item disabled',
        ];
        yield 'table' => [
            [
                TablePart::ROOT,
                TablePart::BORDERED,
                TablePart::HOVER,
                TablePart::SMALL,
                TablePart::STRIPED,
            ],
            'table table-bordered table-hover table-sm table-striped',
            'table table-bordered table-hover table-sm table-striped',
        ];
        yield 'table container' => [
            TablePart::RESPONSIVE,
            'table-responsive',
            'table-responsive',
        ];
        yield 'table row' => [
            TablePart::ACTIVE,
            'table-active',
            'table-active',
        ];
    }
}
