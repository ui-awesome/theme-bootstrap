---
name: ui-awesome-theme-bootstrap
description: Use when styling UI Awesome components, form fields, tables, buttons or a PHP widget of your own with Bootstrap 5 or Bootstrap 6 through ui-awesome/theme-bootstrap. Not for other CSS frameworks, custom component development, Sass builds, loading CSS or JavaScript files, or unrelated Yii widgets.
license: BSD-3-Clause
---

# Style components, fields and widgets with Bootstrap

## Resolve the actual package

Inspect the installed package path, reference and PHP constraint before choosing an API. This checkout requires PHP
^8.4. Compare Composer installed metadata, the lockfile and actual source; modified or path repositories may differ from
a published revision. A skill installation does not install runtime dependencies.

Start with `src/Bootstrap5.php`, `src/Bootstrap6.php` and the enums in `src/part/`. Guides may be excluded from Composer
archives: use the installed source or the documentation of the matching revision, not an assumed latest API.

## Package-specific workflow

- Create `Bootstrap5::theme()` or `Bootstrap6::theme()` once and share it. Pass it to the outer component and to one
  `Field`: `Alert::tag()->theme($theme, AlertVariant::DANGER)`, `Field::tag()->theme($theme)`.

- Choose variants with enums: `AlertVariant` of the components for a meaning, and `AlertColor`, `BadgeVariant`,
  `ButtonVariant`, `ColorMode`, `PaginationPart` and `TablePart` of `uiawesome\theme\bootstrap\part`. Combine cases as
  arguments, or as a list in `$theme->attributes([...])`.

- For a widget with its own enum of parts, map each part to the cases of this package with `$bootstrap->attributes(...)`
  and join both themes with `Theme::compose()`. Do not subclass and do not copy class names into the widget.

- Change an answer for the application with `with()`, and state the whole answer with its `data-bs-*` attributes. Change
  one instance with `class()` or `part()`. Classes only accumulate, so a color inside a component needs `with()`.

- Give a navbar its button with `toggle('Menu')`; without it, the menu is always visible. Load the files of the same
  Bootstrap version in the page.

## Intended contracts that look like bugs

Do not "fix" these; they are documented behavior.

- `Bootstrap6` starts from `Bootstrap5` and states only its differences. An answer of `null` there keeps the one of
  Bootstrap 5, and an empty string removes it.
- Bootstrap 6 has no `light` and `dark` colors: `AlertColor::DARK` is `theme-inverse`, and `AlertColor::LIGHT` adds
  nothing, because an alert without a color is neutral.
- Buttons, badges and table rows have no case for the fixed colors of Bootstrap 5, which ignore the color mode.
- The navbar of Bootstrap 6 is always expanded, and its button stays hidden. Its dropdowns have no arrow.
- An error of a field has `d-block`, and a legend `float-none`, because the markup is not the one of the Bootstrap
  examples.
- The answers have only `class` and `data-bs-*`. Roles, ARIA states and links belong to the components.

## Verify the result

Execute focused examples against the inspected package. Assert the markup of a normal case, an override and a case that
must fail, such as `Theme::require()` with an enum that no theme answers for; do not rely on disabled PHP assertions. A
class in the output does not prove the look: say when no browser with the files of Bootstrap ran, and in which color
mode. Preserve supported PHP versions and report missing tooling rather than changing constraints. Do not install
dependencies or modify unrelated files without an authorized task.
