# Upgrade Guide

Each release lists first what every project has to do, then the cases that apply only to some projects. When upgrading
across several releases, apply them in order, oldest first.

## 0.2.0

### Every project (0.2.0)

1. Update the package:

   ```bash
   composer require ui-awesome/theme-bootstrap:^0.2 --with-all-dependencies
   ```

   If `composer.json` lists `ui-awesome/html-core-component`, add `ui-awesome/html-core-component:^0.7` to the command.

### Only if the project does one of these (0.2.0)

- **Extends `base\BaseItemList` of `ui-awesome/html-core-component`, or uses its `internal\Control` or
  `internal\ItemParts`.** Apply the
  [HTML Core Component `0.7.0` guide](https://github.com/ui-awesome/html-core-component/blob/main/UPGRADE.md#070).

## 0.1.0

### Only if the project installs `ui-awesome/html-theme` from `dev-main` (0.1.0)

This is the first release, under a new package name. A new installation has nothing to do.

- **Requires the package in `composer.json`.** Upgrade PHP to `8.4` or later, then replace it:

  ```bash
  composer remove --no-update ui-awesome/html-theme
  composer require ui-awesome/theme-bootstrap:^0.1 --with-all-dependencies
  ```

- **Imports `Bootstrap5` or `Bootstrap6`.** Rename the namespace, here in `src` and `tests`:

  ```bash
  find src tests -name '*.php' -exec perl -pi -e 's/UIAwesome\\Html\\Theme\b/uiawesome\\theme\\bootstrap/g' {} +
  ```

  | Before                   | After                         |
  | ------------------------ | ----------------------------- |
  | `UIAwesome\Html\Theme\*` | `uiawesome\theme\bootstrap\*` |

- **Renders components or fields.** Apply the
  [HTML Core Component `0.6.0` guide](https://github.com/ui-awesome/html-core-component/blob/main/UPGRADE.md#060) and
  the [HTML Field `0.3.0` guide](https://github.com/ui-awesome/html-field/blob/main/UPGRADE.md#030).
- **Applies the theme with a `Config`.** Call `theme()`:

  ```php
  // before
  $config = new Config(theme: new Bootstrap5());

  echo Alert::tag()->config($config, new ComponentContext('alert', variant: 'danger'))->content('Watch out!');

  // after
  $theme = Bootstrap5::theme();

  echo Alert::tag()->theme($theme, AlertVariant::DANGER)->content('Watch out!');
  ```

- **Uses one of these variants, states or methods.** Replace them:

  | Before                                              | After                                                                       |
  | --------------------------------------------------- | --------------------------------------------------------------------------- |
  | A variant of an alert                               | A case of `AlertVariant` of the components, or of `part\AlertColor`         |
  | The variants `accent` and `inverse` of an alert     | `->class('theme-accent')`, `AlertColor::DARK`                               |
  | The state `dismissible` of an alert                 | `Alert::dismissible('Close')`                                               |
  | The variants `menu` and `menu-dropdown` of a toggle | Remove it                                                                   |
  | The variant `align-right` of a navbar               | `$theme->with(NavBarPart::MENU, 'navbar-nav ms-auto')`                      |
  | The variant `language` of a dropdown                | `Dropdown::tag()->content($icon)`, with your own icon                       |
  | The variant `selector-theme` of a toggle            | The [button for the color mode](docs/examples.md#button-for-the-color-mode) |
  | `getRecipes()`, `getName()`                         | `$theme->attributes($part)`                                                 |

- **Uses the icons of `ui-awesome/html-svg`.** Add it to your `composer.json`; this package no longer installs it.
