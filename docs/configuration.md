# Configuration

`Bootstrap5::theme()` and `Bootstrap6::theme()` take no options. Each returns a `uiawesome\theme\Theme` with an answer
for every part of the
[components](https://github.com/ui-awesome/html-core-component/blob/main/docs/components.md#parts), of the
[fields](https://github.com/ui-awesome/html-field/blob/main/docs/configuration.md#parts) and of the enums below. The
[methods of the theme](https://github.com/ui-awesome/theme/blob/main/docs/configuration.md) change it.

## Change an answer

`with()` replaces the answer for one part and returns a new theme. State the whole answer, also the attributes for the
script. To add to it instead, ask for it first.

```php
<?php

declare(strict_types=1);

use uiawesome\html\core\component\{Dropdown, Item};
use uiawesome\html\core\component\part\{DropdownPart, NavBarPart};
use uiawesome\html\field\FieldPart;
use uiawesome\theme\bootstrap\Bootstrap5;

$bootstrap = Bootstrap5::theme();

$theme = $bootstrap
    ->with(DropdownPart::TOGGLE, ['class' => 'btn btn-primary dropdown-toggle', 'data-bs-toggle' => 'dropdown'])
    ->with(FieldPart::WRAPPER, $bootstrap->attributes(FieldPart::WRAPPER, ['class' => 'col-md-6']))
    ->with(NavBarPart::ROOT, 'navbar navbar-expand-xl bg-body-tertiary sticky-top');

echo Dropdown::tag()->id('account')->theme($theme)->content('Account')->items(new Item('Profile', '/profile'));
```

<!-- prettier-ignore -->
```html
<div class="dropdown" id="account">
<button class="btn btn-primary dropdown-toggle" type="button" aria-controls="account-menu" aria-expanded="false" data-bs-toggle="dropdown">Account</button>
<ul class="dropdown-menu" id="account-menu">
<li>
<a class="dropdown-item" href="/profile">Profile</a>
</li>
</ul>
</div>
```

For one component, use its own setters: `class()` and `part(AlertPart::CLOSE, 'ms-1')` add classes, and they win over
the theme. Classes only accumulate, so to replace a color of a button inside a component, such as the `btn-secondary` of
a dropdown, use `with()`.

## Parts of this package

The enums are in `uiawesome\theme\bootstrap\part`. Use them as variants, `theme($theme, ButtonVariant::PRIMARY)`, or ask
for their attributes in a template, `$theme->attributes([TablePart::ROOT, TablePart::HOVER])`.

| Case                                          | Bootstrap 5                    | Bootstrap 6                 |
| --------------------------------------------- | ------------------------------ | --------------------------- |
| `AlertColor::DARK`                            | `alert-dark`                   | `theme-inverse`             |
| `AlertColor::LIGHT`                           | `alert-light`                  | None: the neutral color     |
| `AlertColor::PRIMARY`, `SECONDARY`            | `alert-primary`                | `theme-primary`             |
| `BadgeVariant::SUCCESS` and the other colors  | `badge text-bg-success`        | `badge theme-success`       |
| `ButtonVariant::PRIMARY` and the other colors | `btn btn-primary`              | `btn-solid theme-primary`   |
| `ButtonVariant::OUTLINE_PRIMARY` and others   | `btn btn-outline-primary`      | `btn-outline theme-primary` |
| `ButtonVariant::LINK`, `LARGE`, `SMALL`       | `btn btn-link`, `-lg`, `-sm`   | The same                    |
| `ColorMode::DARK`, `LIGHT`                    | `data-bs-theme="dark"`         | The same                    |
| `PaginationPart`                              | `pagination`, `page-item`, ... | The same                    |
| `TablePart`                                   | `table`, `table-striped`, ...  | The same                    |

There is no case for the `light` and `dark` colors of buttons and badges, nor for the colors of table rows. In Bootstrap
5 they are fixed colors that do not follow the color mode, and Bootstrap 6 removed them. A class works where you want
one: `->class('table-warning')`.

Styles that are a class of their own in both versions need no case either: `Menu::tag()->class('nav-tabs')`.

## Color modes

The answers are the same in both modes. They use classes that Bootstrap defines with its variables, such as
`bg-body-tertiary`, so a page changes its mode with one attribute:

<!-- prettier-ignore -->
```html
<html lang="en" data-bs-theme="dark"></html>
```

Bootstrap 5 is light without the attribute. Bootstrap 6 follows the system of the person. The
[examples](examples.md#button-for-the-color-mode) have a button that switches the mode.

## Script

The answers have the attributes with which the script of Bootstrap finds an element, so no code of yours starts it.

| Element                    | Attributes                                       | Effect                                  |
| -------------------------- | ------------------------------------------------ | --------------------------------------- |
| Button of an alert         | `data-bs-dismiss="alert"`                        | Removes the alert                       |
| Button of a dropdown       | `data-bs-toggle="dropdown"`, or `menu` in 6      | Opens the list, sets `aria-expanded`    |
| Button of a navbar         | `data-bs-toggle="collapse"` and `data-bs-target` | Opens the menu, sets `aria-expanded`    |
| `Toggle` with `controls()` | `data-bs-toggle="collapse"` and `data-bs-target` | Opens the element, sets `aria-expanded` |
| `Toggle` without it        | `data-bs-toggle="button"`                        | Changes its state, sets `aria-pressed`  |

- The element that a `Toggle` controls needs the class `collapse`.
- Give a navbar its button with `toggle('Menu')`. Without it, the menu is visible on every screen.

## Look of single parts

- Bootstrap 5 draws the divider of a breadcrumb with its stylesheet. Change it there, with `--bs-breadcrumb-divider`,
  and leave `Breadcrumb::separator()` out, or both appear.
- An error is always visible, because it can be outside the element where Bootstrap looks for it.
- In Bootstrap 5, an icon has a margin after it. For a button that shows only an icon, pass the icon to `content()` with
  an `aria-label`.

## Bootstrap 6

The theme follows `6.0.0-alpha.2`. An alpha changes, so check the page after an update of Bootstrap.

- The navbar shows its menu on every screen and wraps where it does not fit, and the button of `toggle()` stays hidden.
  The drawer of Bootstrap 6 needs a `<dialog>`, which `NavBar` does not render.
- `Breadcrumb` has the default divider of Bootstrap. For another one, call `separator('/')`.
- Dropdowns have no arrow, as in Bootstrap 6 itself. Add an icon to the content of the button.
- The arrow keys do not move through the links of a dropdown, because the script expects them outside a list. Tab,
  Escape and a click outside work.
- Alerts have no margin. Put them in an element with a gap, or add a class.

[Back to documentation](../README.md#documentation)
