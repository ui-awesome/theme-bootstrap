<!-- markdownlint-disable MD041 -->
<p align="center">
    <a href="https://github.com/ui-awesome/theme-bootstrap" target="_blank">
        <img src="https://raw.githubusercontent.com/ui-awesome/.github/refs/heads/main/logo/ui_awesome.png" alt="UI Awesome" width="25%">
    </a>
    <h1 align="center">Theme Bootstrap</h1>
    <br>
</p>
<!-- markdownlint-enable MD041 -->

<p align="center">
    <a href="https://github.com/ui-awesome/theme-bootstrap/actions/workflows/build.yml" target="_blank">
        <img src="https://img.shields.io/github/actions/workflow/status/ui-awesome/theme-bootstrap/build.yml?style=for-the-badge&label=PHPUnit&logo=github" alt="PHPUnit">
    </a>
    <a href="https://codecov.io/github/ui-awesome/theme-bootstrap" target="_blank">
        <img src="https://img.shields.io/codecov/c/github/ui-awesome/theme-bootstrap.svg?style=for-the-badge&logo=codecov&logoColor=white&label=Coverage" alt="Coverage">
    </a>
    <a href="https://dashboard.stryker-mutator.io/reports/github.com/ui-awesome/theme-bootstrap/main" target="_blank">
        <img src="https://img.shields.io/endpoint?style=for-the-badge&url=https%3A%2F%2Fbadge-api.stryker-mutator.io%2Fgithub.com%2Fui-awesome%2Ftheme-bootstrap%2Fmain" alt="Mutation Testing">
    </a>
    <a href="https://github.com/ui-awesome/theme-bootstrap/actions/workflows/static.yml" target="_blank">
        <img src="https://img.shields.io/github/actions/workflow/status/ui-awesome/theme-bootstrap/static.yml?style=for-the-badge&label=PHPStan&logo=github" alt="PHPStan">
    </a>
</p>

<p align="center">
    <strong>Bootstrap 5 and Bootstrap 6 for UI Awesome components, form fields and your own widgets</strong><br>
    <em>One immutable theme with the classes and script hooks of every part, in light and dark mode.</em>
</p>

## Features

<picture>
    <source media="(max-width: 767px)" srcset="https://raw.githubusercontent.com/ui-awesome/theme-bootstrap/main/docs/svgs/features-mobile.svg">
    <img src="https://raw.githubusercontent.com/ui-awesome/theme-bootstrap/main/docs/svgs/features.svg" alt="Feature Overview" style="width: 100%;">
</picture>

## Quick start

### Installation

```bash
composer require ui-awesome/theme-bootstrap:^0.1
```

The package requires PHP `8.4` or later and installs the components, the form fields and the form model that it styles.
It ships no CSS or JavaScript: load the files of Bootstrap in your page, as the
[installation guide](https://github.com/ui-awesome/theme-bootstrap/blob/main/docs/installation.md) shows.

### Usage

A sign-up page has a navbar, a message and a form. A person sent an address that is not complete, so the page shows the
form again. The classes say what the form needs, and one theme gives every part its Bootstrap classes.

```php
<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;
use uiawesome\html\core\component\{Alert, Item, Menu, NavBar};
use uiawesome\html\core\component\part\AlertVariant;
use uiawesome\html\field\Field;
use uiawesome\html\form\{Button, Form, InputEmail};
use uiawesome\model\attribute\Label;
use uiawesome\model\form\FormFactory;
use uiawesome\theme\bootstrap\Bootstrap5;
use uiawesome\theme\bootstrap\part\ButtonVariant;

final readonly class Email
{
    public function __construct(public string $value)
    {
        if (filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException(
                'Enter a complete address, such as ada@example.com.',
            );
        }
    }
}

enum Plan: string
{
    case FREE = 'free';
    case TEAM = 'team';
}

final readonly class SignUp
{
    public function __construct(
        #[Label('Email address', hint: 'We send the receipt here.')]
        public Email $email,
        #[Label('Plan', placeholder: 'Choose one')]
        public Plan $plan,
    ) {}
}

$form = new FormFactory()
    ->create(SignUp::class)
    ->submit(
        [
            'SignUp' => [
                'email' => 'ada@example', 
                'plan' => 'team',
            ],
        ],
    );

$theme = Bootstrap5::theme();
$field = Field::tag()->theme($theme);

echo NavBar::tag()
    ->id('site')
    ->theme($theme)
    ->brand('Acme', '/')
    ->toggle('Menu')
    ->menu(
        Menu::tag()
            ->currentPath('/sign-up')
            ->items(
                new Item('Prices', '/prices'), 
                new Item('Sign up', '/sign-up'),
            ),
    ), "\n";

echo Alert::tag()
    ->theme($theme, AlertVariant::DANGER)
    ->content('Check your address and try again.'), "\n";

echo Form::tag()
    ->action('/sign-up')
    ->method('post')
    ->content(
        $field->field($form->field('email'))->control(InputEmail::class),
        "\n",
        $field->field($form->field('plan')),
        "\n",
        Button::tag()
            ->type('submit')
            ->theme($theme, ButtonVariant::PRIMARY)
            ->content('Create account'),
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
<a class="nav-link" href="/prices">Prices</a>
</li>
<li class="nav-item">
<a class="nav-link active" href="/sign-up" aria-current="page">Sign up</a>
</li>
</ul>
</div>
</div>
</nav>
<div class="alert alert-danger" role="alert">
Check your address and try again.
</div>
<form action="/sign-up" method="post">
<div class="mb-3">
<label class="form-label" for="signup-email">Email address</label>
<input class="form-control is-invalid" id="signup-email" name="SignUp[email]" type="email" value="ada@example" aria-describedby="signup-email-help signup-email-error" aria-invalid="true" required>
<div class="form-text" id="signup-email-help">
We send the receipt here.
</div>
<div class="invalid-feedback d-block" id="signup-email-error">
Enter a complete address, such as ada@example.com.
</div>
</div>
<div class="mb-3">
<label class="form-label" for="signup-plan">Plan</label>
<select class="form-select is-valid" id="signup-plan" name="SignUp[plan]" required>
<option value="">
Choose one
</option>
<option value="free">
Free
</option>
<option value="team" selected>
Team
</option>
</select>
</div>
<button class="btn btn-primary" type="submit">Create account</button>
</form>
```

With the files of Bootstrap in the page, the button of the navbar opens the menu on a small screen and keeps
`aria-expanded` right, and the field shows its error in red. The roles, the states and the links between the elements
come from the components, so no theme can break them.

### Variants

Pass a variant after the theme. The components name what an alert means, and this package names the rest.

| Enum             | Cases                                                                                                  | Use it on                    |
| ---------------- | ------------------------------------------------------------------------------------------------------ | ---------------------------- |
| `AlertVariant`   | `DANGER`, `INFO`, `SUCCESS`, `WARNING`                                                                 | `Alert`                      |
| `AlertColor`     | `DARK`, `LIGHT`, `PRIMARY`, `SECONDARY`                                                                | `Alert`                      |
| `ButtonVariant`  | `PRIMARY` and five more colors, `OUTLINE_PRIMARY` and five more, `LINK`; the sizes `LARGE` and `SMALL` | `Button`, `Toggle`, links    |
| `BadgeVariant`   | `DANGER`, `INFO`, `PRIMARY`, `SECONDARY`, `SUCCESS`, `WARNING`                                         | `Span` and any other element |
| `TablePart`      | `ROOT`, `BORDERED`, `HOVER`, `SMALL`, `STRIPED`, `ACTIVE`, `RESPONSIVE`                                | `Table`, its rows, its `Div` |
| `PaginationPart` | `ROOT`, `SMALL`, `ITEM`, `ITEM_ACTIVE`, `ITEM_DISABLED`, `LINK`                                        | The elements of a pagination |
| `ColorMode`      | `DARK`, `LIGHT`                                                                                        | Any component or element     |

```php
use uiawesome\html\phrasing\Span;
use uiawesome\theme\bootstrap\part\BadgeVariant;

echo Button::tag()
    ->type('button')
    ->theme($theme, ButtonVariant::OUTLINE_DANGER, ButtonVariant::SMALL)
    ->content('Delete'), "\n";
echo Span::tag()
    ->theme($theme, BadgeVariant::SUCCESS)
    ->content('Paid');
```

<!-- prettier-ignore -->
```html
<button class="btn btn-outline-danger btn-sm" type="button">Delete</button>
<span class="badge text-bg-success">Paid</span>
```

### Your own widgets

A widget names its parts in an enum and asks a theme how each one looks. It never mentions a class of Bootstrap, so it
also works with other themes. Map its parts to the ones of this package and join both themes with one call. The same map
serves Bootstrap 5 and Bootstrap 6.

```php
<?php

declare(strict_types=1);

namespace App;

use Stringable;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Inline, Table, Voids};
use uiawesome\html\field\FieldPart;
use uiawesome\theme\bootstrap\Bootstrap5;
use uiawesome\theme\bootstrap\part\{BadgeVariant, ButtonVariant, TablePart};
use uiawesome\theme\Theme;

// The widget and its parts. It needs ui-awesome/theme, and not this package.
enum ReportPart
{
    case DOWNLOAD;
    case PAID;
    case SEARCH;
    case TABLE;
}

final readonly class Report implements Stringable
{
    /**
     * @param list<int> $orders
     */
    public function __construct(private Theme $theme, private array $orders) {}

    public function __toString(): string
    {
        // Ask once, and not once for each row.
        $paid = Html::inline(Inline::SPAN, 'Paid', $this->theme->attributes(ReportPart::PAID));
        $rows = [];

        foreach ($this->orders as $order) {
            $rows[] = Html::element(
                Table::TR,
                Html::inline(Table::TD, (string) $order) . Html::inline(Table::TD, $paid, encode: false),
                encode: false,
            );
        }

        return implode(
            "\n", 
            [
                Html::void(
                    Voids::INPUT, 
                    $this->theme->attributes(
                        ReportPart::SEARCH, 
                        [
                            'aria-label' => 'Order', 
                            'name' => 'q',
                        ],
                    ),
                ),
                Html::inline(
                    Inline::A, 
                    'Download', 
                    $this->theme->attributes(
                        ReportPart::DOWNLOAD, 
                        ['href' => '/orders.csv'],
                    ),
                ),
                Html::element(
                    Table::TABLE, 
                    implode("\n", $rows), 
                    $this->theme->attributes(ReportPart::TABLE), 
                    encode: false,
                ),
            ],
        );
    }
}

// The application joins the widget with Bootstrap.
$bootstrap = Bootstrap5::theme();

$theme = Theme::compose(
    $bootstrap,
    Theme::of(
        ReportPart::class,
        static fn(ReportPart $part): array => $bootstrap->attributes(
            match ($part) {
                ReportPart::DOWNLOAD => [
                    ButtonVariant::OUTLINE_SECONDARY, 
                    ButtonVariant::SMALL,
                ],
                ReportPart::PAID => BadgeVariant::SUCCESS,
                ReportPart::SEARCH => FieldPart::CONTROL,
                ReportPart::TABLE => [
                    TablePart::ROOT, 
                    TablePart::STRIPED,
                ],
            },
        ),
    ),
);

echo new Report($theme, [1042, 1043]);
```

<!-- prettier-ignore -->
```html
<input class="form-control" name="q" aria-label="Order">
<a class="btn btn-outline-secondary btn-sm" href="/orders.csv">Download</a>
<table class="table table-striped">
<tr>
<td>1042</td><td><span class="badge text-bg-success">Paid</span></td>
</tr>
<tr>
<td>1043</td><td><span class="badge text-bg-success">Paid</span></td>
</tr>
</table>
```

### Dark mode

Nothing changes in PHP. The answers follow the `data-bs-theme` attribute of the page, because they use the variables of
Bootstrap and no color that belongs to one mode. To give one component its own mode, pass `ColorMode`:

```php
use uiawesome\html\core\component\NavBar;
use uiawesome\theme\bootstrap\part\ColorMode;

echo NavBar::tag()
    ->theme($theme, ColorMode::DARK)
    ->brand('Acme', '/');
```

<!-- prettier-ignore -->
```html
<nav class="navbar navbar-expand-lg bg-body-tertiary" data-bs-theme="dark">
<div class="container-fluid">
<a class="navbar-brand" href="/">Acme</a>
</div>
</nav>
```

### Bootstrap 6

`Bootstrap6::theme()` has the same parts and variants, so the change is one line. It follows `6.0.0-alpha.2`, an alpha
whose classes can still change. The
[configuration guide](https://github.com/ui-awesome/theme-bootstrap/blob/main/docs/configuration.md#bootstrap-6) lists
what looks different.

## Documentation

Practical guides for using the themes and for the development checks of the package.

- 📚 [Installation guide](https://github.com/ui-awesome/theme-bootstrap/blob/main/docs/installation.md)
- ⚙️ [Configuration guide](https://github.com/ui-awesome/theme-bootstrap/blob/main/docs/configuration.md)
- 💡 [Usage examples](https://github.com/ui-awesome/theme-bootstrap/blob/main/docs/examples.md)
- 🧪 [Testing guide](https://github.com/ui-awesome/theme-bootstrap/blob/main/docs/testing.md)
- ⬆️ [Upgrade guide](UPGRADE.md)

## AI assistance

AI agents: read the [documentation index](https://yii2-framework.github.io/docs/llms.txt) and fetch the Markdown version
of a page by appending `index.md` to its URL. The
[AI agents guide](https://github.com/yii2-framework/docs/blob/main/src/content/docs/project/ai-agents.md) covers skill
installation, client setup and verification.

- 🤖 [`ui-awesome-theme-bootstrap` skill](https://github.com/ui-awesome/theme-bootstrap/blob/main/docs/agents.md): the
  Bootstrap themes, their variants, overrides and the parts of your own widgets.

See the [repository guides](#documentation), the [skill source](skills/ui-awesome-theme-bootstrap/SKILL.md), the source
PHPDoc and the [changelog](CHANGELOG.md).

## Package information

[![PHP](https://img.shields.io/badge/%3E%3D8.4-777BB4.svg?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/releases/8.4/en.php)
[![Latest Stable Version](https://img.shields.io/packagist/v/ui-awesome/theme-bootstrap.svg?style=for-the-badge&logo=packagist&logoColor=white&label=Stable)](https://packagist.org/packages/ui-awesome/theme-bootstrap)
[![Total Downloads](https://img.shields.io/packagist/dt/ui-awesome/theme-bootstrap.svg?style=for-the-badge&logo=composer&logoColor=white&label=Downloads)](https://packagist.org/packages/ui-awesome/theme-bootstrap)

## Project status

[![PHPStan Level Max](https://img.shields.io/badge/PHPStan-Level%20Max-4F5D95.svg?style=for-the-badge&logo=github&logoColor=white)](https://github.com/ui-awesome/theme-bootstrap/actions/workflows/static.yml)
[![Quality](https://img.shields.io/github/actions/workflow/status/ui-awesome/theme-bootstrap/quality.yml?style=for-the-badge&label=Quality&logo=github)](https://github.com/ui-awesome/theme-bootstrap/actions/workflows/quality.yml)
[![StyleCI](https://img.shields.io/badge/dynamic/xml?url=https%3A%2F%2Fgithub.styleci.io%2Frepos%2F777837641%2Fshield%3Fbranch%3Dmain&query=%2F%2F*%5Blocal-name%28%29%3D%27text%27%5D%5B2%5D&label=StyleCI&style=for-the-badge&logo=github&logoColor=white&color=4F5D95)](https://github.styleci.io/repos/777837641?branch=main)

## Security

[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/ui-awesome/theme-bootstrap/badge?style=for-the-badge)](https://scorecard.dev/viewer/?uri=github.com/ui-awesome/theme-bootstrap)
[![Zizmor](https://img.shields.io/github/actions/workflow/status/ui-awesome/theme-bootstrap/security.yml?style=for-the-badge&label=Zizmor&logo=github)](https://github.com/ui-awesome/theme-bootstrap/actions/workflows/security.yml)

## Built with AI

[![Built with Claude Code](https://img.shields.io/badge/Built%20with-Claude%20Code-D97757.svg?style=for-the-badge&logo=claude&logoColor=white)](https://claude.com/claude-code)
[![Built with Codex](https://img.shields.io/badge/Built%20with-Codex-10A37F.svg?style=for-the-badge&logo=openaigym&logoColor=white)](https://openai.com/codex)
[![Reviewed by CodeRabbit](https://img.shields.io/badge/Reviewed%20by-CodeRabbit-FF570A.svg?style=for-the-badge&logo=coderabbit&logoColor=white)](https://www.coderabbit.ai)

## Our social networks

[![Follow on X](https://img.shields.io/badge/-Follow%20on%20X-1DA1F2.svg?style=for-the-badge&logo=x&logoColor=white&labelColor=000000)](https://x.com/Terabytesoftw)
[![Follow on Facebook](https://img.shields.io/badge/-Follow%20on%20Facebook-1877F2.svg?style=for-the-badge&logo=facebook&logoColor=white&labelColor=000000)](https://www.facebook.com/wilmer.arambula.9)

## License

[![License](https://img.shields.io/badge/License-BSD--3--Clause-brightgreen.svg?style=for-the-badge&logo=opensourceinitiative&logoColor=white&labelColor=555555)](LICENSE)
