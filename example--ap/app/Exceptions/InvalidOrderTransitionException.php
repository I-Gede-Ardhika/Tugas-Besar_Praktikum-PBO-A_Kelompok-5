<?php

namespace App\Exceptions;

use App\Enums\OrderStatus;

class InvalidOrderTransitionException extends StoreException
{
    public function __construct(
        public readonly string $orderCode,
        public readonly OrderStatus $from,
        public readonly OrderStatus $to,
    ) {
        parent::__construct(
            "Pesanan {$orderCode} tidak dapat berubah dari '{$from->value}' ke '{$to->value}'."
        );
    }

    public function statusCode(): int
    {
        return 409;
    }

    public function context(): array
    {
        return [
            'order_code' => $this->orderCode,
            'from'       => $this->from->value,
            'to'         => $this->to->value,
            'allowed'    => array_map(fn (OrderStatus $s) => $s->value, $this->from->allowedTransitions()),
        ];
    }
}
