# Installation

The package requires PHP 8.4 or later.

```bash
composer require ui-awesome/theme-bootstrap:^0.2
```

Composer also installs `ui-awesome/html-core-component` and `ui-awesome/html-field`, whose parts the themes answer for,
and `ui-awesome/theme`, which holds the answers.

## Bootstrap in the page

The package renders classes and `data-bs-*` attributes. The stylesheet and the script are those of Bootstrap, and your
application loads them. Use the files of the version that the theme is for.

| Theme                 | Checked with    | Script needed by                                  |
| --------------------- | --------------- | ------------------------------------------------- |
| `Bootstrap5::theme()` | `5.3.9`         | Alerts with a button, dropdowns, navbars, toggles |
| `Bootstrap6::theme()` | `6.0.0-alpha.2` | Alerts with a button, dropdowns, toggles          |

For Bootstrap 5, with its [official links](https://getbootstrap.com/docs/5.3/getting-started/introduction/):

<!-- prettier-ignore -->
```html
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous" defer></script>
```

For Bootstrap 6, whose script is a [module](https://getbootstrap.com/docs/6.0/getting-started/install/):

<!-- prettier-ignore -->
```html
<link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
```

## First theme

```php
<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use uiawesome\html\core\component\Alert;
use uiawesome\html\core\component\part\AlertVariant;
use uiawesome\theme\bootstrap\Bootstrap5;

$theme = Bootstrap5::theme();

echo Alert::tag()->theme($theme, AlertVariant::SUCCESS)->content('Your order is on its way.');
```

<!-- prettier-ignore -->
```html
<div class="alert alert-success" role="alert">
Your order is on its way.
</div>
```

Create the theme once, for example as a singleton of a container, and share it. It never changes, so the requests of a
long-running worker can use the same one.

Continue with the [configuration](configuration.md) and the [usage examples](examples.md).

[Back to documentation](../README.md#documentation)
