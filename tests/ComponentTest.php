<?php

declare(strict_types=1);

namespace uiawesome\theme\bootstrap\tests;

use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\component\{Alert, Breadcrumb, Dropdown, Item, Menu, NavBar, Toggle};
use uiawesome\html\core\component\part\AlertVariant;
use uiawesome\html\core\Markup;
use uiawesome\html\flow\Hr;
use uiawesome\theme\bootstrap\{Bootstrap5, Bootstrap6};
use uiawesome\theme\bootstrap\part\{ButtonVariant, ColorMode};
use uiawesome\theme\bootstrap\tests\provider\TextProvider;

/**
 * Unit tests for {@see Bootstrap5} and {@see Bootstrap6} on the components.
 *
 * {@see TextProvider} for test case data providers.
 */
final class ComponentTest extends TestCase
{
    public function testAlert(): void
    {
        $alert = Alert::tag()
            ->id('saved')
            ->icon(self::icon())
            ->content('Saved.')
            ->dismissible('Close');

        self::assertSame(
            <<<HTML
            <div class="alert alert-success alert-dismissible fade show" id="saved" role="alert">
            <span class="me-2" aria-hidden="true"><svg></svg></span>
            Saved.
            <button class="btn-close" type="button" aria-controls="saved" data-bs-dismiss="alert"><span class="visually-hidden">Close</span></button>
            </div>
            HTML,
            $alert
                ->theme(Bootstrap5::theme(), AlertVariant::SUCCESS)
                ->render(),
            'Bootstrap 5 markup must match.',
        );

        self::assertSame(
            <<<HTML
            <div class="alert theme-success" id="saved" role="alert">
            <span class="flex-shrink-0" aria-hidden="true"><svg></svg></span>
            <div class="flex-grow-1">
            Saved.
            </div>
            <button class="btn-close" type="button" aria-controls="saved" data-bs-dismiss="alert"><span class="visually-hidden">Close</span></button>
            </div>
            HTML,
            $alert
                ->theme(Bootstrap6::theme(), AlertVariant::SUCCESS)
                ->render(),
            'Bootstrap 6 markup must match.',
        );
    }

    public function testBreadcrumb(): void
    {
        $breadcrumb = Breadcrumb::tag()
            ->currentPath('/orders')
            ->items(
                new Item('Home', '/', icon: self::icon()),
                new Item('Archive', '/archive', disabled: true),
                new Item('Orders', '/orders'),
            );

        self::assertSame(
            <<<HTML
            <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
            <li class="breadcrumb-item">
            <a href="/"><span class="me-2" aria-hidden="true"><svg></svg></span>Home</a>
            </li>
            <li class="breadcrumb-item">
            <a class="text-body-secondary text-decoration-none" role="link" aria-disabled="true">Archive</a>
            </li>
            <li class="breadcrumb-item active">
            <a href="/orders" aria-current="page">Orders</a>
            </li>
            </ol>
            </nav>
            HTML,
            $breadcrumb
                ->theme(Bootstrap5::theme())
                ->render(),
            'Bootstrap 5 markup must match.',
        );

        self::assertSame(
            <<<HTML
            <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
            <li class="breadcrumb-item">
            <a class="breadcrumb-link" href="/"><span class="me-2" aria-hidden="true"><svg></svg></span>Home</a>
            </li>
            <li class="breadcrumb-item">
            <span class="breadcrumb-divider d-flex align-items-center" aria-hidden="true"></span>
            <a class="breadcrumb-link opacity-50 pe-none" role="link" aria-disabled="true">Archive</a>
            </li>
            <li class="breadcrumb-item">
            <span class="breadcrumb-divider d-flex align-items-center" aria-hidden="true"></span>
            <a class="breadcrumb-link active" href="/orders" aria-current="page">Orders</a>
            </li>
            </ol>
            </nav>
            HTML,
            $breadcrumb
                ->theme(Bootstrap6::theme())
                ->render(),
            'Bootstrap 6 markup must match.',
        );
    }

    public function testDropdown(): void
    {
        $dropdown = Dropdown::tag()
            ->id('account')
            ->content('Account')
            ->currentPath('/orders')
            ->items(
                new Item('Orders', '/orders', icon: self::icon(), items: [new Item('Open', '/open')]),
                Hr::tag(),
                new Item('Invoices', '/invoices', disabled: true),
            );

        self::assertSame(
            <<<HTML
            <div class="dropdown" id="account">
            <button class="btn btn-secondary dropdown-toggle" type="button" aria-controls="account-menu" aria-expanded="false" data-bs-toggle="dropdown">Account</button>
            <ul class="dropdown-menu" id="account-menu">
            <li>
            <a class="dropdown-item active" href="/orders" aria-current="page"><span class="me-2" aria-hidden="true"><svg></svg></span>Orders</a>
            <ul class="list-unstyled ps-3">
            <li>
            <a class="dropdown-item" href="/open">Open</a>
            </li>
            </ul>
            </li>
            <li>
            <hr class="dropdown-divider">
            </li>
            <li>
            <a class="dropdown-item disabled" role="link" aria-disabled="true">Invoices</a>
            </li>
            </ul>
            </div>
            HTML,
            $dropdown
                ->theme(Bootstrap5::theme())
                ->render(),
            'Bootstrap 5 markup must match.',
        );

        self::assertSame(
            <<<HTML
            <div id="account">
            <button class="btn-solid theme-secondary" type="button" aria-controls="account-menu" aria-expanded="false" data-bs-toggle="menu">Account</button>
            <ul class="menu" id="account-menu">
            <li>
            <a class="menu-item active" href="/orders" aria-current="page"><span aria-hidden="true"><svg></svg></span>Orders</a>
            <ul class="list-unstyled ps-3">
            <li>
            <a class="menu-item" href="/open">Open</a>
            </li>
            </ul>
            </li>
            <li>
            <hr class="menu-divider">
            </li>
            <li>
            <a class="menu-item disabled" role="link" aria-disabled="true">Invoices</a>
            </li>
            </ul>
            </div>
            HTML,
            $dropdown
                ->theme(Bootstrap6::theme())
                ->render(),
            'Bootstrap 6 markup must match.',
        );
    }

    public function testMenu(): void
    {
        $menu = Menu::tag()
            ->currentPath('/orders')
            ->items(
                new Item('Orders', '/orders', icon: self::icon(), items: [new Item('Open', '/open')]),
                Hr::tag(),
                new Item('Reports', '/reports', disabled: true),
                Dropdown::tag()->id('account')->content('Account')->items(new Item('Profile', '/profile')),
            );

        self::assertSame(
            <<<HTML
            <ul class="nav">
            <li class="nav-item">
            <a class="nav-link active" href="/orders" aria-current="page"><span class="me-2" aria-hidden="true"><svg></svg></span>Orders</a>
            <ul class="nav flex-column ps-3">
            <li class="nav-item">
            <a class="nav-link" href="/open">Open</a>
            </li>
            </ul>
            </li>
            <li class="nav-item">
            <hr>
            </li>
            <li class="nav-item">
            <a class="nav-link disabled" role="link" aria-disabled="true">Reports</a>
            </li>
            <li class="nav-item dropdown" id="account">
            <button class="nav-link dropdown-toggle" type="button" aria-controls="account-menu" aria-expanded="false" data-bs-toggle="dropdown">Account</button>
            <ul class="dropdown-menu" id="account-menu">
            <li>
            <a class="dropdown-item" href="/profile">Profile</a>
            </li>
            </ul>
            </li>
            </ul>
            HTML,
            $menu
                ->theme(Bootstrap5::theme())
                ->render(),
            'Bootstrap 5 markup must match.',
        );

        self::assertSame(
            <<<HTML
            <ul class="nav">
            <li class="nav-item flex-wrap">
            <a class="nav-link active" href="/orders" aria-current="page"><span aria-hidden="true"><svg></svg></span>Orders</a>
            <ul class="nav flex-column ps-3 w-100">
            <li class="nav-item flex-wrap">
            <a class="nav-link" href="/open">Open</a>
            </li>
            </ul>
            </li>
            <li class="nav-item flex-wrap">
            <hr class="w-100">
            </li>
            <li class="nav-item flex-wrap">
            <a class="nav-link disabled" role="link" aria-disabled="true">Reports</a>
            </li>
            <li class="nav-item flex-wrap" id="account">
            <button class="nav-link" type="button" aria-controls="account-menu" aria-expanded="false" data-bs-toggle="menu">Account</button>
            <ul class="menu" id="account-menu">
            <li>
            <a class="menu-item" href="/profile">Profile</a>
            </li>
            </ul>
            </li>
            </ul>
            HTML,
            $menu
                ->theme(Bootstrap6::theme())
                ->render(),
            'Bootstrap 6 markup must match.',
        );
    }

    public function testNavBar(): void
    {
        $navBar = NavBar::tag()
            ->id('site')
            ->brand('Acme', '/')
            ->toggle('Menu')
            ->menu(Menu::tag()->items(new Item('Orders', '/orders')));

        self::assertSame(
            <<<HTML
            <nav class="navbar navbar-expand-lg bg-body-tertiary" id="site" data-bs-theme="dark">
            <div class="container-fluid">
            <a class="navbar-brand" href="/">Acme</a>
            <button class="navbar-toggler" type="button" aria-controls="site-menu" aria-expanded="false" data-bs-toggle="collapse" data-bs-target="#site-menu"><span class="navbar-toggler-icon" aria-hidden="true"></span><span class="visually-hidden">Menu</span></button>
            <div class="collapse navbar-collapse" id="site-menu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
            <a class="nav-link" href="/orders">Orders</a>
            </li>
            </ul>
            </div>
            </div>
            </nav>
            HTML,
            $navBar
                ->theme(Bootstrap5::theme(), ColorMode::DARK)
                ->render(),
            'Bootstrap 5 markup must match.',
        );

        self::assertSame(
            <<<HTML
            <nav class="navbar navbar-expand bg-1" id="site" data-bs-theme="dark">
            <div class="container-fluid flex-wrap">
            <a class="navbar-brand" href="/">Acme</a>
            <button class="navbar-toggler" type="button" aria-controls="site-menu" aria-expanded="false" data-bs-toggle="collapse" data-bs-target="#site-menu"><span class="navbar-toggler-icon" aria-hidden="true"></span><span class="visually-hidden">Menu</span></button>
            <div class="d-flex flex-wrap flex-grow-1 align-items-center" id="site-menu">
            <ul class="nav navbar-nav flex-wrap me-auto">
            <li class="nav-item flex-wrap">
            <a class="nav-link" href="/orders">Orders</a>
            </li>
            </ul>
            </div>
            </div>
            </nav>
            HTML,
            $navBar
                ->theme(Bootstrap6::theme(), ColorMode::DARK)
                ->render(),
            'Bootstrap 6 markup must match.',
        );
    }

    /**
     * A navbar without a button, whose menu is always visible.
     */
    public function testNavBarWithoutButton(): void
    {
        $navBar = NavBar::tag()
            ->brand('Acme')
            ->menu(Menu::tag()
            ->items(new Item('Orders', '/orders')));

        self::assertSame(
            <<<HTML
            <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
            <span class="navbar-brand">Acme</span>
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
            <a class="nav-link" href="/orders">Orders</a>
            </li>
            </ul>
            </div>
            </nav>
            HTML,
            $navBar
                ->theme(Bootstrap5::theme())
                ->render(),
            'Bootstrap 5 markup must match.',
        );

        self::assertSame(
            <<<HTML
            <nav class="navbar navbar-expand bg-1">
            <div class="container-fluid flex-wrap">
            <span class="navbar-brand">Acme</span>
            <ul class="nav navbar-nav flex-wrap me-auto">
            <li class="nav-item flex-wrap">
            <a class="nav-link" href="/orders">Orders</a>
            </li>
            </ul>
            </div>
            </nav>
            HTML,
            $navBar
                ->theme(Bootstrap6::theme())
                ->render(),
            'Bootstrap 6 markup must match.',
        );
    }

    #[DataProviderExternal(TextProvider::class, 'items')]
    public function testTextItem(
        Breadcrumb|Dropdown|Menu $component,
        string $bootstrap5,
        string $bootstrap6,
    ): void {
        $component = $component->items(new Item('Read only'));

        self::assertStringContainsString(
            "\n{$bootstrap5}\n</li>",
            $component
                ->theme(Bootstrap5::theme())
                ->render(),
            'Bootstrap 5 markup must match.',
        );
        self::assertStringContainsString(
            "\n{$bootstrap6}\n</li>",
            $component
                ->theme(Bootstrap6::theme())
                ->render(),
            'Bootstrap 6 markup must match.',
        );
    }

    public function testToggleWithState(): void
    {
        $toggle = Toggle::tag()
            ->content('Mute')
            ->icon(self::icon())
            ->active();

        self::assertSame(
            <<<HTML
            <button class="btn btn-outline-primary active" type="button" aria-pressed="true" data-bs-toggle="button"><span class="me-2" aria-hidden="true"><svg></svg></span>Mute</button>
            HTML,
            $toggle
                ->theme(Bootstrap5::theme(), ButtonVariant::OUTLINE_PRIMARY)
                ->render(),
            'Bootstrap 5 markup must match.',
        );

        self::assertSame(
            <<<HTML
            <button class="btn btn-outline theme-primary active" type="button" aria-pressed="true" data-bs-toggle="button"><span aria-hidden="true"><svg></svg></span>Mute</button>
            HTML,
            $toggle
                ->theme(Bootstrap6::theme(), ButtonVariant::OUTLINE_PRIMARY)
                ->render(),
            'Bootstrap 6 markup must match.',
        );
    }

    public function testToggleWithTarget(): void
    {
        $toggle = Toggle::tag()->content('Filters');

        foreach ([Bootstrap5::theme(), Bootstrap6::theme()] as $theme) {
            foreach (
                [
                    $toggle->controls('filters')->theme($theme),
                    $toggle->theme($theme)->controls('filters'),
                ] as $themed
            ) {
                self::assertSame(
                    <<<HTML
                    <button class="btn" type="button" aria-controls="filters" aria-expanded="false" data-bs-toggle="collapse" data-bs-target="#filters">Filters</button>
                    HTML,
                    $themed->render(),
                    'Markup must match in both versions, whatever comes first.',
                );
            }
        }
    }

    /**
     * Returns an icon of the application, because the package has none.
     */
    private static function icon(): Markup
    {
        return new Markup('<svg></svg>');
    }
}
