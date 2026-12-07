<?php

namespace App\Exceptions;

use App\Enums\PaymentMethod;

class PaymentFailedException extends StoreException
{
    public function __construct(
        public readonly PaymentMethod $method,
        public readonly float $amount,
        public readonly string $reason,
    ) {
        parent::__construct("Pembayaran via {$method->label()} gagal: {$reason}");
    }

    public function statusCode(): int
    {
        return 402;
    }

    public function context(): array
    {
        return [
            'method' => $this->method->value,
            'amount' => $this->amount,
            'reason' => $this->reason,
        ];
    }
}
