<?php

declare(strict_types=1);

namespace uiawesome\theme\bootstrap\tests;

use PHPUnit\Framework\Attributes\{DataProviderExternal, TestWith};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\component\{Alert, Breadcrumb, Dropdown, Item, Toggle};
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
use uiawesome\theme\bootstrap\{Bootstrap5, Bootstrap6};
use uiawesome\theme\bootstrap\part\{
    AlertColor,
    BadgeVariant,
    ButtonVariant,
    ColorMode,
    PaginationPart,
    TablePart,
};
use uiawesome\theme\bootstrap\tests\provider\VariantProvider;
use uiawesome\theme\bootstrap\tests\support\{Report, ReportPart};
use uiawesome\theme\Theme;
use UnitEnum;

use function array_keys;

/**
 * Unit tests for {@see Bootstrap5} and {@see Bootstrap6} as themes: their answers, variants and overrides.
 *
 * {@see VariantProvider} for test case data providers.
 */
final class ThemeTest extends TestCase
{
    private const array PARTS = [
        AlertColor::class,
        AlertPart::class,
        AlertVariant::class,
        BadgeVariant::class,
        BreadcrumbPart::class,
        ButtonVariant::class,
        ColorMode::class,
        DropdownPart::class,
        FieldPart::class,
        MenuPart::class,
        NavBarPart::class,
        PaginationPart::class,
        TablePart::class,
        TogglePart::class,
    ];

    public function testAnotherWidgetUsesTheAnswers(): void
    {
        self::assertSame(
            <<<HTML
            <input class="form-control" name="order" aria-label="Order">
            <a class="btn btn-outline-secondary btn-sm" href="/orders.csv">Download</a>
            <table class="table table-striped" id="orders">
            <tr>
            <td>1042</td><td><span class="badge text-bg-success">Paid</span></td>
            </tr>
            </table>
            <ul class="pagination">
            <li class="page-item active">
            <a class="page-link" href="?page=1">1</a>
            </li>
            </ul>
            HTML,
            (string) new Report(self::reportTheme(Bootstrap5::theme())),
            'Bootstrap 5 markup must match.',
        );
        self::assertSame(
            <<<HTML
            <input class="form-control" name="order" aria-label="Order">
            <a class="btn-outline theme-secondary btn btn-sm" href="/orders.csv">Download</a>
            <table class="table table-striped" id="orders">
            <tr>
            <td>1042</td><td><span class="badge theme-success">Paid</span></td>
            </tr>
            </table>
            <ul class="pagination">
            <li class="page-item active">
            <a class="page-link" href="?page=1">1</a>
            </li>
            </ul>
            HTML,
            (string) new Report(self::reportTheme(Bootstrap6::theme())),
            'Bootstrap 6 markup must match.',
        );
    }

    /**
     * An application replaces one answer, and the component keeps what belongs to it.
     */
    public function testApplicationReplacesAnAnswer(): void
    {
        $theme = Bootstrap5::theme()->with(
            DropdownPart::TOGGLE,
            [
                'class' => 'btn btn-primary dropdown-toggle',
                'data-bs-toggle' => 'dropdown',
            ],
        );

        self::assertStringContainsString(
            '<button class="btn btn-primary dropdown-toggle" type="button" aria-controls="account-menu" '
            . 'aria-expanded="false" data-bs-toggle="dropdown">Account</button>',
            Dropdown::tag()
                ->id('account')
                ->theme($theme)
                ->content('Account')
                ->items(new Item('A', '/a'))
                ->render(),
            'Only the color must change.',
        );
    }

    public function testCallerWins(): void
    {
        $alert = Alert::tag()
            ->id('note')
            ->class('mt-3')
            ->content('Saved.')
            ->dismissible('Close')
            ->part(
                AlertPart::CLOSE,
                [
                    'class' => 'ms-1',
                    'data-bs-dismiss' => null,
                    'data-close' => 'note',
                ],
            );

        self::assertSame(
            <<<HTML
            <div class="alert alert-info mt-3 alert-dismissible fade show" id="note" role="alert">
            Saved.
            <button class="btn-close ms-1" type="button" aria-controls="note" data-close="note"><span class="visually-hidden">Close</span></button>
            </div>
            HTML,
            $alert
                ->theme(Bootstrap5::theme(), AlertVariant::INFO)
                ->render(),
            'Attributes of the caller must come last.',
        );
        self::assertStringContainsString(
            '<button class="btn" type="button" aria-pressed="false" data-bs-toggle="my-script">',
            Toggle::tag()
                ->theme(Bootstrap5::theme())
                ->addDataAttribute('bs-toggle', 'my-script')
                ->content('Mute')
                ->render(),
            'Setter after the recipe must replace its value.',
        );
        self::assertStringContainsString(
            '<span class="breadcrumb-divider d-flex align-items-center" aria-hidden="true">/</span>',
            Breadcrumb::tag()
                ->theme(Bootstrap6::theme())
                ->separator('/')
                ->items(new Item('Home', '/'), new Item('Orders'))
                ->render(),
            'Separator of the caller must replace the default one.',
        );
    }

    public function testColorModeSetsTheAttributeOfBootstrap(): void
    {
        foreach ([Bootstrap5::theme(), Bootstrap6::theme()] as $theme) {
            self::assertSame(
                ['data-bs-theme' => 'dark'],
                $theme->attributes(ColorMode::DARK),
                'Dark mode must have its attribute.',
            );
            self::assertSame(
                ['data-bs-theme' => 'light'],
                $theme->attributes(ColorMode::LIGHT),
                'Light mode must have its attribute.',
            );
        }
    }

    #[TestWith([Bootstrap5::class])]
    #[TestWith([Bootstrap6::class])]
    public function testThemeAnswersForEveryPartWithClassesAndHooksOnly(string $pack): void
    {
        $theme = $pack === Bootstrap5::class ? Bootstrap5::theme() : Bootstrap6::theme();

        self::assertSame(
            $theme,
            $theme->require(...self::PARTS),
            'No part can be without an answer.',
        );

        foreach (self::PARTS as $enum) {
            foreach ($enum::cases() as $part) {
                foreach (array_keys($theme->attributes($part)) as $name) {
                    self::assertMatchesRegularExpression(
                        '/^(class|data-bs-[a-z]+)$/',
                        (string) $name,
                        "Attribute of '{$enum}::{$part->name}' must be presentational.",
                    );
                }
            }
        }
    }

    /**
     * @param list<UnitEnum>|UnitEnum $parts
     */
    #[DataProviderExternal(VariantProvider::class, 'classes')]
    public function testVariantHasTheClassesOfItsVersion(
        array|UnitEnum $parts,
        string $bootstrap5,
        string|null $bootstrap6,
    ): void {
        self::assertSame(
            $bootstrap5,
            Bootstrap5::theme()->attributes($parts)['class'] ?? null,
            'Bootstrap 5 classes must match.',
        );
        self::assertSame(
            $bootstrap6,
            Bootstrap6::theme()->attributes($parts)['class'] ?? null,
            'Bootstrap 6 classes must match.',
        );
    }

    /**
     * Adds the answers for the parts of a widget to a theme of this package.
     */
    private static function reportTheme(Theme $bootstrap): Theme
    {
        return Theme::compose(
            $bootstrap,
            Theme::of(
                ReportPart::class,
                static fn(ReportPart $part): array => $bootstrap->attributes(
                    match ($part) {
                        ReportPart::DOWNLOAD => [
                            ButtonVariant::OUTLINE_SECONDARY,
                            ButtonVariant::SMALL,
                        ],
                        ReportPart::PAGE => PaginationPart::ITEM,
                        ReportPart::PAGE_CURRENT => PaginationPart::ITEM_ACTIVE,
                        ReportPart::PAGE_LINK => PaginationPart::LINK,
                        ReportPart::PAGES => PaginationPart::ROOT,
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
    }
}
