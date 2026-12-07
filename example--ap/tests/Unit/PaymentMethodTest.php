<?php

namespace Tests\Unit;

use App\Enums\PaymentMethod;
use PHPUnit\Framework\TestCase;

class PaymentMethodTest extends TestCase
{
    public function test_fee_is_calculated_per_method(): void
    {
        $this->assertEquals(4000.0, PaymentMethod::BankTransfer->fee(1_000_000));
        $this->assertEquals(15000.0, PaymentMethod::EWallet->fee(1_000_000));
        $this->assertEquals(10000.0, PaymentMethod::Cod->fee(1_000_000));
        $this->assertFalse(PaymentMethod::Cod->requiresImmediatePayment());
    }
}
