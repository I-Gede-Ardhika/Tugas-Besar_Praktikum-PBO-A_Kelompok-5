<?php

namespace App\Payments;

use App\Contracts\PaymentProcessorInterface;
use App\Enums\PaymentMethod;
use Illuminate\Support\Str;

class BankTransferProcessor implements PaymentProcessorInterface
{
    public function method(): PaymentMethod
    {
        return PaymentMethod::BankTransfer;
    }

    public function charge(float $amount): string
    {
        return 'TRF-' . strtoupper(Str::random(10));
    }
}
