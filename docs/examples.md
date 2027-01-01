# Usage examples

Each example is complete: copy it to a file that loads the Composer autoloader. The [README](../README.md#usage) has a
page with a navbar, a message and a form, and a [widget of your own](../README.md#your-own-widgets).

## Account menu in a navbar

One call to `theme()` styles the navbar, its menu and the dropdown inside it.

```php
<?php

declare(strict_types=1);

use uiawesome\html\core\component\{Dropdown, Item, Menu, NavBar};
use uiawesome\html\flow\Hr;
use uiawesome\theme\bootstrap\Bootstrap5;

echo NavBar::tag()
    ->id('site')
    ->theme(Bootstrap5::theme())
    ->brand('Acme', '/')
    ->toggle('Menu')
    ->menu(
        Menu::tag()
            ->currentPath('/orders')
            ->items(
                new Item('Orders', '/orders'),
                Dropdown::tag()->id('account')->content('Ada')->items(
                    new Item('Profile', '/profile'),
                    Hr::tag(),
                    new Item('Sign out', '/logout'),
                ),
            ),
    );
```

<!-- prettier-ignore -->
```html
<nav class="navbar navbar-expand-lg bg-body-tertiary" id="site">
<div class="container-fluid">
<a class="navbar-brand" href="/">Acme</a>
<button class="navbar-toggler" type="button" aria-controls="site-menu" aria-expanded="false" data-bs-toggle="collapse" data-bs-target="#site-menu"><span class="navbar-toggler-icon" aria-hidden="true"></span><span class="visually-hidden">Menu</span></button>
<div class="collapse navbar-collapse" id="site-menu">
<ul class="navbar-nav me-auto mb-2 mb-lg-0">
<li class="nav-item">
<a class="nav-link active" href="/orders" aria-current="page">Orders</a>
</li>
<li class="nav-item dropdown" id="account">
<button class="nav-link dropdown-toggle" type="button" aria-controls="account-menu" aria-expanded="false" data-bs-toggle="dropdown">Ada</button>
<ul class="dropdown-menu" id="account-menu">
<li>
<a class="dropdown-item" href="/profile">Profile</a>
</li>
<li>
<hr class="dropdown-divider">
</li>
<li>
<a class="dropdown-item" href="/logout">Sign out</a>
</li>
</ul>
</li>
</ul>
</div>
</div>
</nav>
```

## Filters that open with a button

The toggle announces whether the element is visible, and the script of Bootstrap opens it.

```php
<?php

declare(strict_types=1);

use uiawesome\html\core\component\Toggle;
use uiawesome\html\flow\Div;
use uiawesome\theme\bootstrap\Bootstrap5;
use uiawesome\theme\bootstrap\part\ButtonVariant;

$theme = Bootstrap5::theme();

echo Toggle::tag()
    ->content('Filters')
    ->controls('filters')
    ->theme($theme, ButtonVariant::OUTLINE_SECONDARY), "\n";
echo Div::tag()->class('collapse')->id('filters')->content('Paid orders only');
```

<!-- prettier-ignore -->
```html
<button class="btn btn-outline-secondary" type="button" aria-controls="filters" aria-expanded="false" data-bs-toggle="collapse" data-bs-target="#filters">Filters</button>
<div class="collapse" id="filters">
Paid orders only
</div>
```

## Table with pages

In bulk markup, ask the theme for attributes instead of creating an object for each cell, and ask once for each kind.

```php
<?php

declare(strict_types=1);

use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Inline, Lists, Table};
use uiawesome\theme\bootstrap\Bootstrap5;
use uiawesome\theme\bootstrap\part\{PaginationPart, TablePart};

$theme = Bootstrap5::theme();

echo Html::element(
    Table::TABLE,
    Html::element(Table::TR, Html::inline(Table::TD, '1042') . Html::inline(Table::TD, 'Ada & Co.'), encode: false),
    $theme->attributes([TablePart::ROOT, TablePart::HOVER, TablePart::SMALL], ['id' => 'orders']),
    encode: false,
), "\n";

$link = $theme->attributes(PaginationPart::LINK);
$pages = [];

foreach ([1, 2] as $page) {
    $parts = $page === 1 ? [PaginationPart::ITEM, PaginationPart::ITEM_ACTIVE] : PaginationPart::ITEM;
    $current = $page === 1 ? ['aria-current' => 'page'] : [];

    $pages[] = Html::element(
        Lists::LI,
        Html::inline(Inline::A, (string) $page, [...$link, 'href' => "?page={$page}", ...$current]),
        $theme->attributes($parts),
        encode: false,
    );
}

echo Html::element(Lists::UL, implode("\n", $pages), $theme->attributes(PaginationPart::ROOT), encode: false);
```

<!-- prettier-ignore -->
```html
<table class="table table-hover table-sm" id="orders">
<tr>
<td>1042</td><td>Ada &amp; Co.</td>
</tr>
</table>
<ul class="pagination">
<li class="page-item active">
<a class="page-link" href="?page=1" aria-current="page">1</a>
</li>
<li class="page-item">
<a class="page-link" href="?page=2">2</a>
</li>
</ul>
```

## Button for the color mode

The package has no script of its own. This one starts with the choice that the person made before, or with the one of
the system, and the button switches it.

```php
<?php

declare(strict_types=1);

use uiawesome\html\form\Button;
use uiawesome\theme\bootstrap\Bootstrap5;
use uiawesome\theme\bootstrap\part\ButtonVariant;

echo Button::tag()
    ->id('color-mode')
    ->type('button')
    ->theme(Bootstrap5::theme(), ButtonVariant::OUTLINE_SECONDARY)
    ->content('Light or dark');
```

<!-- prettier-ignore -->
```html
<button class="btn btn-outline-secondary" id="color-mode" type="button">Light or dark</button>
```

```js
const root = document.documentElement;
const dark = matchMedia("(prefers-color-scheme: dark)").matches;

root.dataset.bsTheme = localStorage.getItem("color-mode") ?? (dark ? "dark" : "light");

document.getElementById("color-mode").addEventListener("click", () => {
  root.dataset.bsTheme = root.dataset.bsTheme === "dark" ? "light" : "dark";
  localStorage.setItem("color-mode", root.dataset.bsTheme);
});
```

[Back to documentation](../README.md#documentation)
