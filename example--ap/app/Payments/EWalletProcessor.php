<?php

namespace App\Payments;

use App\Contracts\PaymentProcessorInterface;
use App\Enums\PaymentMethod;
use App\Exceptions\PaymentFailedException;
use Illuminate\Support\Str;

class EWalletProcessor implements PaymentProcessorInterface
{
    public const LIMIT = 10_000_000;

    public function method(): PaymentMethod
    {
        return PaymentMethod::EWallet;
    }

    public function charge(float $amount): string
    {
        if ($amount > self::LIMIT) {
            throw new PaymentFailedException($this->method(), $amount, 'melebihi limit e-wallet');
        }

        return 'EWL-' . strtoupper(Str::random(10));
    }
}
