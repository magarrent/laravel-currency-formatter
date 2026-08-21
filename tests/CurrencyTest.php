<?php

namespace Magarrent\LaravelCurrencyFormatter\Tests;

use Magarrent\LaravelCurrencyFormatter\Currency;
use PHPUnit\Framework\TestCase;

class CurrencyTest extends TestCase
{
    public function test_negative_amounts_put_the_minus_sign_before_left_hand_symbols(): void
    {
        $currency = (new Currency())->currency('USD');

        $this->assertSame('-$1,234.50', $currency->format(-1234.5));
    }

    public function test_negative_amounts_keep_the_minus_sign_before_right_hand_symbols(): void
    {
        $currency = (new Currency())->currency('EUR');

        $this->assertSame('-1.234,50 €', $currency->format(-1234.5));
    }

    public function test_accounting_format_wraps_negative_amounts_in_parentheses(): void
    {
        $currency = (new Currency())->currency('USD');

        $this->assertSame('($1,234.50)', $currency->formatAccounting(-1234.5));
    }

    public function test_accounting_format_preserves_positive_amounts(): void
    {
        $currency = (new Currency())->currency('EUR');

        $this->assertSame('1.234,50 €', $currency->formatAccounting(1234.5));
    }
}
