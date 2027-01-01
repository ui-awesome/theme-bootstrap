<?php

declare(strict_types=1);

namespace uiawesome\theme\bootstrap\tests;

use PHPUnit\Framework\TestCase;
use uiawesome\html\field\Field;
use uiawesome\html\form\{InputColor, InputFile, InputRange, RadioList};
use uiawesome\model\form\{Form, FormFactory};
use uiawesome\theme\bootstrap\{Bootstrap5, Bootstrap6};
use uiawesome\theme\bootstrap\tests\support\SignUp;

/**
 * Unit tests for {@see Bootstrap5} and {@see Bootstrap6} on the fields of a submitted form.
 */
final class FieldTest extends TestCase
{
    public function testCheckbox(): void
    {
        $field = Field::tag()->field(self::form()->field('terms'));

        self::assertSame(
            <<<HTML
            <div class="mb-3">
            <div class="form-check">
            <input name="SignUp[terms]" type="hidden" value="0">
            <input class="form-check-input is-valid" id="signup-terms" name="SignUp[terms]" type="checkbox" value="1">
            <label class="form-check-label" for="signup-terms">I accept the terms</label>
            </div>
            </div>
            HTML,
            $field
                ->theme(Bootstrap5::theme())
                ->render(),
            'Bootstrap 5 markup must match.',
        );

        self::assertSame(
            <<<HTML
            <div class="form-field mb-5">
            <div class="form-field">
            <input name="SignUp[terms]" type="hidden" value="0">
            <input class="check is-valid" id="signup-terms" name="SignUp[terms]" type="checkbox" value="1">
            <label for="signup-terms">I accept the terms</label>
            </div>
            </div>
            HTML,
            $field
                ->theme(Bootstrap6::theme())
                ->render(),
            'Bootstrap 6 markup must match.',
        );
    }

    public function testCheckboxList(): void
    {
        $field = Field::tag()->field(self::form()->field('compare'));

        self::assertSame(
            <<<HTML
            <fieldset class="mb-3">
            <legend class="form-label float-none fs-6">
            Compare
            </legend>
            <input name="SignUp[compare]" type="hidden" value="">
            <div id="signup-compare">
            <div class="form-check">
            <input class="form-check-input is-valid" id="signup-compare-0" name="SignUp[compare][]" type="checkbox" value="free">
            <label class="form-check-label" for="signup-compare-0">Free</label>
            </div>
            <div class="form-check">
            <input class="form-check-input is-valid" id="signup-compare-1" name="SignUp[compare][]" type="checkbox" value="team">
            <label class="form-check-label" for="signup-compare-1">Team</label>
            </div>
            </div>
            </fieldset>
            HTML,
            $field
                ->theme(Bootstrap5::theme())
                ->render(),
            'Bootstrap 5 markup must match.',
        );

        self::assertSame(
            <<<HTML
            <fieldset class="form-field mb-5">
            <legend class="form-label">
            Compare
            </legend>
            <input name="SignUp[compare]" type="hidden" value="">
            <div id="signup-compare">
            <div class="form-field">
            <input class="check is-valid" id="signup-compare-0" name="SignUp[compare][]" type="checkbox" value="free">
            <label for="signup-compare-0">Free</label>
            </div>
            <div class="form-field">
            <input class="check is-valid" id="signup-compare-1" name="SignUp[compare][]" type="checkbox" value="team">
            <label for="signup-compare-1">Team</label>
            </div>
            </div>
            </fieldset>
            HTML,
            $field
                ->theme(Bootstrap6::theme())
                ->render(),
            'Bootstrap 6 markup must match.',
        );
    }

    public function testColor(): void
    {
        $field = Field::tag()
            ->field(self::form()->field('color'))
            ->control(InputColor::class);

        self::assertSame(
            <<<HTML
            <div class="mb-3">
            <label class="form-label" for="signup-color">Color</label>
            <input class="form-control form-control-color is-valid" id="signup-color" name="SignUp[color]" type="color">
            </div>
            HTML,
            $field
                ->theme(Bootstrap5::theme())
                ->render(),
            'Bootstrap 5 markup must match.',
        );

        self::assertSame(
            <<<HTML
            <div class="form-field mb-5">
            <label class="form-label" for="signup-color">Color</label>
            <input class="form-control form-control-color is-valid" id="signup-color" name="SignUp[color]" type="color">
            </div>
            HTML,
            $field
                ->theme(Bootstrap6::theme())
                ->render(),
            'Bootstrap 6 markup must match.',
        );
    }

    public function testFile(): void
    {
        $field = Field::tag()
            ->field(self::form()->field('photo'))
            ->control(InputFile::class);

        self::assertSame(
            <<<HTML
            <div class="mb-3">
            <label class="form-label" for="signup-photo">Photo</label>
            <input class="form-control is-valid" id="signup-photo" name="SignUp[photo]" type="file">
            </div>
            HTML,
            $field
                ->theme(Bootstrap5::theme())
                ->render(),
            'Bootstrap 5 markup must match.',
        );

        self::assertSame(
            <<<HTML
            <div class="form-field mb-5">
            <label class="form-label" for="signup-photo">Photo</label>
            <input class="form-control is-valid" id="signup-photo" name="SignUp[photo]" type="file">
            </div>
            HTML,
            $field
                ->theme(Bootstrap6::theme())
                ->render(),
            'Bootstrap 6 markup must match.',
        );
    }

    public function testInputGroup(): void
    {
        $field = Field::tag()
            ->field(self::form()->field('budget'))
            ->prefix('€')
            ->suffix('per month');

        self::assertSame(
            <<<HTML
            <div class="mb-3">
            <label class="form-label" for="signup-budget">Budget</label>
            <div class="input-group">
            <span class="input-group-text">€</span>
            <input class="form-control is-valid" id="signup-budget" name="SignUp[budget]" type="text" value="9">
            <span class="input-group-text">per month</span>
            </div>
            </div>
            HTML,
            $field
                ->theme(Bootstrap5::theme())
                ->render(),
            'Bootstrap 5 markup must match.',
        );

        self::assertSame(
            <<<HTML
            <div class="form-field mb-5">
            <label class="form-label" for="signup-budget">Budget</label>
            <div class="input-group">
            <span class="input-group-text">€</span>
            <input class="form-control is-valid" id="signup-budget" name="SignUp[budget]" type="text" value="9">
            <span class="input-group-text">per month</span>
            </div>
            </div>
            HTML,
            $field
                ->theme(Bootstrap6::theme())
                ->render(),
            'Bootstrap 6 markup must match.',
        );
    }

    public function testInvalidValue(): void
    {
        $field = Field::tag()->field(self::form()->field('email'));

        self::assertSame(
            <<<HTML
            <div class="mb-3">
            <label class="form-label" for="signup-email">Email address</label>
            <input class="form-control is-invalid" id="signup-email" name="SignUp[email]" type="text" value="ada@example" aria-describedby="signup-email-help signup-email-error" aria-invalid="true" required>
            <div class="form-text" id="signup-email-help">
            We send the receipt here.
            </div>
            <div class="invalid-feedback d-block" id="signup-email-error">
            Enter a complete address, such as ada@example.com.
            </div>
            </div>
            HTML,
            $field
                ->theme(Bootstrap5::theme())
                ->render(),
            'Bootstrap 5 markup must match.',
        );

        self::assertSame(
            <<<HTML
            <div class="form-field mb-5">
            <label class="form-label" for="signup-email">Email address</label>
            <input class="form-control is-invalid" id="signup-email" name="SignUp[email]" type="text" value="ada@example" aria-describedby="signup-email-help signup-email-error" aria-invalid="true" required>
            <div class="form-text" id="signup-email-help">
            We send the receipt here.
            </div>
            <div class="invalid-feedback d-block" id="signup-email-error">
            Enter a complete address, such as ada@example.com.
            </div>
            </div>
            HTML,
            $field
                ->theme(Bootstrap6::theme())
                ->render(),
            'Bootstrap 6 markup must match.',
        );
    }

    public function testRadioList(): void
    {
        $field = Field::tag()
            ->field(self::form()->field('plan'))
            ->control(RadioList::class);

        self::assertSame(
            <<<HTML
            <fieldset class="mb-3" role="radiogroup">
            <legend class="form-label float-none fs-6">
            Plan
            </legend>
            <div id="signup-plan">
            <div class="form-check">
            <input class="form-check-input is-valid" id="signup-plan-0" name="SignUp[plan]" type="radio" value="free" required>
            <label class="form-check-label" for="signup-plan-0">Free</label>
            </div>
            <div class="form-check">
            <input class="form-check-input is-valid" id="signup-plan-1" name="SignUp[plan]" type="radio" value="team" checked required>
            <label class="form-check-label" for="signup-plan-1">Team</label>
            </div>
            </div>
            </fieldset>
            HTML,
            $field
                ->theme(Bootstrap5::theme())
                ->render(),
            'Bootstrap 5 markup must match.',
        );

        self::assertSame(
            <<<HTML
            <fieldset class="form-field mb-5" role="radiogroup">
            <legend class="form-label">
            Plan
            </legend>
            <div id="signup-plan">
            <div class="form-field">
            <input class="radio is-valid" id="signup-plan-0" name="SignUp[plan]" type="radio" value="free" required>
            <label for="signup-plan-0">Free</label>
            </div>
            <div class="form-field">
            <input class="radio is-valid" id="signup-plan-1" name="SignUp[plan]" type="radio" value="team" checked required>
            <label for="signup-plan-1">Team</label>
            </div>
            </div>
            </fieldset>
            HTML,
            $field
                ->theme(Bootstrap6::theme())
                ->render(),
            'Bootstrap 6 markup must match.',
        );
    }

    public function testRange(): void
    {
        $field = Field::tag()
            ->field(self::form()->field('seats'))
            ->control(InputRange::class);

        self::assertSame(
            <<<HTML
            <div class="mb-3">
            <label class="form-label" for="signup-seats">Seats</label>
            <input class="form-range is-valid" id="signup-seats" name="SignUp[seats]" type="range">
            </div>
            HTML,
            $field
                ->theme(Bootstrap5::theme())
                ->render(),
            'Bootstrap 5 markup must match.',
        );

        self::assertSame(
            <<<HTML
            <div class="form-field mb-5">
            <label class="form-label" for="signup-seats">Seats</label>
            <span class="form-range"><input class="form-range-input is-valid" id="signup-seats" name="SignUp[seats]" type="range"></span>
            </div>
            HTML,
            $field
                ->theme(Bootstrap6::theme())
                ->render(),
            'Bootstrap 6 markup must match.',
        );
    }

    public function testSelect(): void
    {
        $field = Field::tag()->field(self::form()->field('plan'));

        self::assertSame(
            <<<HTML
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
            HTML,
            $field
                ->theme(Bootstrap5::theme())
                ->render(),
            'Bootstrap 5 markup must match.',
        );

        self::assertSame(
            <<<HTML
            <div class="form-field mb-5">
            <label class="form-label" for="signup-plan">Plan</label>
            <select class="form-control is-valid" id="signup-plan" name="SignUp[plan]" required>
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
            HTML,
            $field
                ->theme(Bootstrap6::theme())
                ->render(),
            'Bootstrap 6 markup must match.',
        );
    }

    /**
     * Returns a sign-up form that a person submitted with a wrong address.
     *
     * @return Form<SignUp>
     */
    private static function form(): Form
    {
        return new FormFactory()
            ->create(SignUp::class)
            ->submit(
                [
                    'SignUp' => [
                        'email' => 'ada@example',
                        'plan' => 'team',
                        'budget' => '9',
                    ],
                ],
            );
    }
}
