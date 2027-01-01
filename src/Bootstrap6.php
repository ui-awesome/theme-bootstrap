<?php

declare(strict_types=1);

namespace uiawesome\theme\bootstrap;

use uiawesome\html\core\component\Breadcrumb;
use uiawesome\html\core\component\part\{
    AlertPart,
    AlertVariant,
    BreadcrumbPart,
    DropdownPart,
    MenuPart,
    NavBarPart,
    TogglePart,
};
use uiawesome\html\field\FieldPart;
use uiawesome\theme\bootstrap\part\{AlertColor, BadgeVariant, ButtonVariant};
use uiawesome\theme\{Recipe, Theme};

use function substr;

/**
 * Provides the Bootstrap 6 theme for the components and form fields of UI Awesome, and for the widgets of others.
 *
 * Bootstrap 6 is an alpha, and this theme follows `6.0.0-alpha.2`. It states only what differs from {@see Bootstrap5}.
 *
 * The navbar shows its menu on every screen and wraps where it does not fit, so {@see NavBarPart::TOGGLE} stays hidden:
 * the drawer of Bootstrap 6 needs a `<dialog>` that the navbar does not render.
 *
 * @see https://getbootstrap.com/docs/6.0/guides/migration/
 */
final class Bootstrap6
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
            Bootstrap5::theme(),
            Theme::of(
                AlertColor::class,
                static fn(AlertColor $color): string => match ($color) {
                    AlertColor::DARK => 'theme-inverse',
                    AlertColor::LIGHT => '',
                    AlertColor::PRIMARY, AlertColor::SECONDARY => "theme-{$color->value}",
                },
            ),
            Theme::of(
                AlertPart::class,
                static fn(AlertPart $part): string|null => match ($part) {
                    AlertPart::BODY => 'flex-grow-1',
                    AlertPart::DISMISSIBLE => '',
                    AlertPart::ICON => 'flex-shrink-0',
                    default => null,
                },
            ),
            Theme::of(
                AlertVariant::class,
                static fn(AlertVariant $variant): string => "theme-{$variant->value}",
            ),
            Theme::of(
                BadgeVariant::class,
                static fn(BadgeVariant $variant): string => "badge theme-{$variant->value}",
            ),
            Theme::of(
                BreadcrumbPart::class,
                static fn(BreadcrumbPart $part): Recipe|string|null => match ($part) {
                    BreadcrumbPart::ITEM_ACTIVE => '',
                    BreadcrumbPart::LINK => 'breadcrumb-link',
                    BreadcrumbPart::LINK_ACTIVE => 'active',
                    BreadcrumbPart::LINK_DISABLED => 'opacity-50 pe-none',
                    BreadcrumbPart::ROOT => new Recipe(
                        Breadcrumb::class,
                        '',
                        static fn(Breadcrumb $breadcrumb): Breadcrumb => $breadcrumb->separator(''),
                    ),
                    BreadcrumbPart::SEPARATOR => 'breadcrumb-divider d-flex align-items-center',
                    BreadcrumbPart::TEXT => 'breadcrumb-link active pe-none',
                    default => null,
                },
            ),
            Theme::of(
                ButtonVariant::class,
                static fn(ButtonVariant $variant): string|null => match ($variant) {
                    ButtonVariant::DANGER,
                    ButtonVariant::INFO,
                    ButtonVariant::PRIMARY,
                    ButtonVariant::SECONDARY,
                    ButtonVariant::SUCCESS,
                    ButtonVariant::WARNING => "btn-solid theme-{$variant->value}",
                    ButtonVariant::OUTLINE_DANGER,
                    ButtonVariant::OUTLINE_INFO,
                    ButtonVariant::OUTLINE_PRIMARY,
                    ButtonVariant::OUTLINE_SECONDARY,
                    ButtonVariant::OUTLINE_SUCCESS,
                    ButtonVariant::OUTLINE_WARNING => 'btn-outline theme-' . substr($variant->value, 8),
                    ButtonVariant::LARGE,
                    ButtonVariant::LINK,
                    ButtonVariant::SMALL => null,
                },
            ),
            Theme::of(
                DropdownPart::class,
                static fn(DropdownPart $part): array|string|null => match ($part) {
                    DropdownPart::DIVIDER => 'menu-divider',
                    DropdownPart::LINK => 'menu-item',
                    DropdownPart::LIST => 'menu',
                    DropdownPart::ICON, DropdownPart::ROOT => '',
                    DropdownPart::TEXT => 'menu-text d-flex align-items-center gap-2',
                    DropdownPart::TOGGLE => [
                        'class' => 'btn-solid theme-secondary',
                        'data-bs-toggle' => 'menu',
                    ],
                    default => null,
                },
            ),
            Theme::of(
                FieldPart::class,
                static fn(FieldPart $part): string|null => match ($part) {
                    FieldPart::CHOICE => 'form-field',
                    FieldPart::CHOICE_LABEL => '',
                    FieldPart::CONTROL_CHECKBOX => 'check',
                    FieldPart::CONTROL_RADIO => 'radio',
                    FieldPart::CONTROL_RANGE => 'form-range-input',
                    FieldPart::CONTROL_SELECT => 'form-control',
                    FieldPart::LEGEND => 'form-label',
                    FieldPart::RANGE => 'form-range',
                    FieldPart::WRAPPER => 'form-field mb-5',
                    default => null,
                },
            ),
            Theme::of(
                MenuPart::class,
                static fn(MenuPart $part): array|string|null => match ($part) {
                    MenuPart::DIVIDER => 'w-100',
                    MenuPart::ITEM => 'nav-item flex-wrap',
                    MenuPart::SUBLIST => 'nav flex-column ps-3 w-100',
                    MenuPart::ICON, MenuPart::ITEM_DROPDOWN => '',
                    MenuPart::TEXT => 'nav-link pe-none',
                    MenuPart::TOGGLE => [
                        'class' => 'nav-link',
                        'data-bs-toggle' => 'menu',
                    ],
                    default => null,
                },
            ),
            Theme::of(
                NavBarPart::class,
                static fn(NavBarPart $part): string|null => match ($part) {
                    NavBarPart::COLLAPSE => 'd-flex flex-wrap flex-grow-1 align-items-center',
                    NavBarPart::CONTAINER => 'container-fluid flex-wrap',
                    NavBarPart::MENU => 'nav navbar-nav flex-wrap me-auto',
                    NavBarPart::ROOT => 'navbar navbar-expand bg-1',
                    default => null,
                },
            ),
            Theme::of(
                TogglePart::class,
                static fn(TogglePart $part): string|null => $part === TogglePart::ICON ? '' : null,
            ),
        );
    }
}
