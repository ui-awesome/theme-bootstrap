<?php

declare(strict_types=1);

namespace uiawesome\theme\bootstrap\tests\support;

use Stringable;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\{Inline, Lists, Table, Voids};
use uiawesome\theme\Theme;

use function implode;

/**
 * Renders a report of orders, as the widget of another package does: it names its parts and asks a theme for them.
 */
final readonly class Report implements Stringable
{
    /**
     * Creates the report.
     */
    public function __construct(
        /**
         * Theme that answers for {@see ReportPart}.
         */
        private Theme $theme,
    ) {}

    /**
     * Renders the report.
     */
    public function __toString(): string
    {
        $theme = $this->theme;

        $paid = Html::inline(
            Inline::SPAN,
            'Paid',
            $theme->attributes(ReportPart::PAID),
        );
        $row = Html::inline(
            Table::TD,
            '1042',
        )
        . Html::inline(
            Table::TD,
            $paid,
            encode:
            false,
        );
        $page = Html::inline(
            Inline::A,
            '1',
            $theme->attributes(
                ReportPart::PAGE_LINK,
                ['href' => '?page=1'],
            ),
        );

        return implode(
            "\n",
            [
                Html::void(
                    Voids::INPUT,
                    $theme->attributes(
                        ReportPart::SEARCH,
                        [
                            'aria-label' => 'Order',
                            'name' => 'order',
                        ],
                    ),
                ),
                Html::inline(
                    Inline::A,
                    'Download',
                    $theme->attributes(
                        ReportPart::DOWNLOAD,
                        ['href' => '/orders.csv'],
                    ),
                ),
                Html::element(
                    Table::TABLE,
                    Html::element(
                        Table::TR,
                        $row,
                        encode: false,
                    ),
                    $theme->attributes(
                        ReportPart::TABLE,
                        ['id' => 'orders'],
                    ),
                    encode: false,
                ),
                Html::element(
                    Lists::UL,
                    Html::element(
                        Lists::LI,
                        $page,
                        $theme->attributes(
                            [
                                ReportPart::PAGE,
                                ReportPart::PAGE_CURRENT,
                            ],
                        ),
                        encode: false,
                    ),
                    $theme->attributes(ReportPart::PAGES),
                    encode: false,
                ),
            ],
        );
    }
}
