<?php

namespace App\Payments;

use App\Contracts\PaymentProcessorInterface;
use App\Enums\PaymentMethod;
use Illuminate\Support\Str;

class CashOnDeliveryProcessor implements PaymentProcessorInterface
{
    public function method(): PaymentMethod
    {
        return PaymentMethod::Cod;
    }

    public function charge(float $amount): string
    {
        return 'COD-' . strtoupper(Str::random(10));
    }
}
