<?php

declare(strict_types=1);

namespace uiawesome\theme\bootstrap;

use uiawesome\html\core\component\part\{
    AlertPart,
    AlertVariant,
    BreadcrumbPart,
    DropdownPart,
    MenuPart,
    NavBarPart,
    TogglePart,
};
use uiawesome\html\core\component\Toggle;
use uiawesome\html\field\FieldPart;
use uiawesome\theme\bootstrap\part\{
    AlertColor,
    BadgeVariant,
    ButtonVariant,
    ColorMode,
    PaginationPart,
    TablePart,
};
use uiawesome\theme\{Recipe, Theme};

/**
 * Provides the Bootstrap 5 theme for the components and form fields of UI Awesome, and for the widgets of others.
 *
 * It follows Bootstrap 5.3. The page loads the stylesheet, and the script that opens dropdowns and navbars, switches
 * toggles and dismisses alerts.
 *
 * @see https://getbootstrap.com/docs/5.3/
 */
final class Bootstrap5
{
    /**
     * Creates the theme.
     *
     * Create it once and share it: it does not change, also between the requests of a long-running worker.
     *
     * @return Theme Theme that answers for every part of the components, the fields and this package.
     */
    public static function theme(): Theme
    {
        return Theme::compose(
            Theme::of(
                AlertColor::class,
                static fn(AlertColor $color): string => "alert-{$color->value}",
            ),
            Theme::of(
                AlertPart::class,
                static fn(AlertPart $part): array|string => match ($part) {
                    AlertPart::BODY => '',
                    AlertPart::CLOSE => [
                        'class' => 'btn-close',
                        'data-bs-dismiss' => 'alert',
                    ],
                    AlertPart::CLOSE_LABEL => 'visually-hidden',
                    AlertPart::DISMISSIBLE => 'alert-dismissible fade show',
                    AlertPart::ICON => 'me-2',
                    AlertPart::ROOT => 'alert',
                },
            ),
            Theme::of(
                AlertVariant::class,
                static fn(AlertVariant $variant): string => "alert-{$variant->value}",
            ),
            Theme::of(
                BadgeVariant::class,
                static fn(BadgeVariant $variant): string => "badge text-bg-{$variant->value}",
            ),
            Theme::of(
                BreadcrumbPart::class,
                static fn(BreadcrumbPart $part): string => match ($part) {
                    BreadcrumbPart::ICON => 'me-2',
                    BreadcrumbPart::ITEM => 'breadcrumb-item',
                    BreadcrumbPart::ITEM_ACTIVE => 'active',
                    BreadcrumbPart::LINK_DISABLED => 'text-body-secondary text-decoration-none',
                    BreadcrumbPart::LIST => 'breadcrumb',
                    BreadcrumbPart::ITEM_DISABLED,
                    BreadcrumbPart::LABEL,
                    BreadcrumbPart::LINK,
                    BreadcrumbPart::LINK_ACTIVE,
                    BreadcrumbPart::ROOT,
                    BreadcrumbPart::SEPARATOR,
                    BreadcrumbPart::TEXT => '',
                },
            ),
            Theme::of(
                ButtonVariant::class,
                static fn(ButtonVariant $variant): string => "btn btn-{$variant->value}",
            ),
            Theme::of(
                ColorMode::class,
                static fn(ColorMode $mode): array => ['data-bs-theme' => $mode->value],
            ),
            Theme::of(
                DropdownPart::class,
                static fn(DropdownPart $part): array|string => match ($part) {
                    DropdownPart::DIVIDER => 'dropdown-divider',
                    DropdownPart::ICON => 'me-2',
                    DropdownPart::LINK => 'dropdown-item',
                    DropdownPart::LINK_ACTIVE => 'active',
                    DropdownPart::LINK_DISABLED => 'disabled',
                    DropdownPart::LIST => 'dropdown-menu',
                    DropdownPart::ROOT => 'dropdown',
                    DropdownPart::SUBLIST => 'list-unstyled ps-3',
                    DropdownPart::TEXT => 'dropdown-item-text',
                    DropdownPart::TOGGLE => [
                        'class' => 'btn btn-secondary dropdown-toggle',
                        'data-bs-toggle' => 'dropdown',
                    ],
                    DropdownPart::ITEM,
                    DropdownPart::ITEM_ACTIVE,
                    DropdownPart::ITEM_DISABLED,
                    DropdownPart::LABEL => '',
                },
            ),
            Theme::of(
                FieldPart::class,
                static fn(FieldPart $part): string => match ($part) {
                    FieldPart::CHOICE => 'form-check',
                    FieldPart::CHOICE_LABEL => 'form-check-label',
                    FieldPart::CONTROL, FieldPart::CONTROL_FILE => 'form-control',
                    FieldPart::CONTROL_CHECKBOX, FieldPart::CONTROL_RADIO => 'form-check-input',
                    FieldPart::CONTROL_COLOR => 'form-control form-control-color',
                    FieldPart::CONTROL_RANGE => 'form-range',
                    FieldPart::CONTROL_SELECT => 'form-select',
                    FieldPart::ERROR => 'invalid-feedback d-block',
                    FieldPart::HINT => 'form-text',
                    FieldPart::INPUT_GROUP => 'input-group',
                    FieldPart::INVALID => 'is-invalid',
                    FieldPart::LABEL => 'form-label',
                    FieldPart::LEGEND => 'form-label float-none fs-6',
                    FieldPart::PREFIX, FieldPart::SUFFIX => 'input-group-text',
                    FieldPart::RANGE => '',
                    FieldPart::VALID => 'is-valid',
                    FieldPart::WRAPPER => 'mb-3',
                },
            ),
            Theme::of(
                MenuPart::class,
                static fn(MenuPart $part): array|string => match ($part) {
                    MenuPart::ICON => 'me-2',
                    MenuPart::ITEM => 'nav-item',
                    MenuPart::ITEM_DROPDOWN => 'dropdown',
                    MenuPart::LINK => 'nav-link',
                    MenuPart::LINK_ACTIVE => 'active',
                    MenuPart::LINK_DISABLED => 'disabled',
                    MenuPart::ROOT => 'nav',
                    MenuPart::SUBLIST => 'nav flex-column ps-3',
                    MenuPart::TEXT => 'nav-link navbar-text pe-none',
                    MenuPart::TOGGLE => [
                        'class' => 'nav-link dropdown-toggle',
                        'data-bs-toggle' => 'dropdown',
                    ],
                    MenuPart::DIVIDER,
                    MenuPart::ITEM_ACTIVE,
                    MenuPart::ITEM_DISABLED,
                    MenuPart::LABEL,
                    MenuPart::NAV => '',
                },
            ),
            Theme::of(
                NavBarPart::class,
                static fn(NavBarPart $part): Recipe|string => match ($part) {
                    NavBarPart::BRAND => 'navbar-brand',
                    NavBarPart::COLLAPSE => 'collapse navbar-collapse',
                    NavBarPart::CONTAINER => 'container-fluid',
                    NavBarPart::MENU => 'navbar-nav me-auto mb-2 mb-lg-0',
                    NavBarPart::ROOT => 'navbar navbar-expand-lg bg-body-tertiary',
                    NavBarPart::TOGGLE => new Recipe(
                        Toggle::class,
                        'navbar-toggler',
                        self::connectToggle(...),
                    ),
                    NavBarPart::TOGGLE_ICON => 'navbar-toggler-icon',
                    NavBarPart::TOGGLE_LABEL => 'visually-hidden',
                },
            ),
            Theme::of(
                PaginationPart::class,
                static fn(PaginationPart $part): string => match ($part) {
                    PaginationPart::ITEM => 'page-item',
                    PaginationPart::ITEM_ACTIVE => 'active',
                    PaginationPart::ITEM_DISABLED => 'disabled',
                    PaginationPart::LINK => 'page-link',
                    PaginationPart::ROOT => 'pagination',
                    PaginationPart::SMALL => 'pagination-sm',
                },
            ),
            Theme::of(TablePart::class, static fn(TablePart $part): string => match ($part) {
                TablePart::ACTIVE => 'table-active',
                TablePart::BORDERED => 'table-bordered',
                TablePart::HOVER => 'table-hover',
                TablePart::RESPONSIVE => 'table-responsive',
                TablePart::ROOT => 'table',
                TablePart::SMALL => 'table-sm',
                TablePart::STRIPED => 'table-striped',
            }),
            Theme::of(
                TogglePart::class,
                static fn(TogglePart $part): Recipe|string => match ($part) {
                    TogglePart::ACTIVE => 'active',
                    TogglePart::ICON => 'me-2',
                    TogglePart::ROOT => new Recipe(
                        Toggle::class,
                        'btn',
                        self::connectToggle(...),
                    ),
                },
            ),
        );
    }

    /**
     * Sets the attributes that the Bootstrap script needs to switch a button.
     *
     * @param Toggle $toggle Button to connect.
     *
     * @return Toggle Button that shows and hides the element that it controls or, without one, only changes its state.
     */
    private static function connectToggle(Toggle $toggle): Toggle
    {
        return $toggle->dataAttributes(
            $toggle->controls === null
                ? ['bs-toggle' => 'button']
                : [
                    'bs-toggle' => 'collapse',
                    'bs-target' => "#{$toggle->controls}",
                ],
        );
    }
}
