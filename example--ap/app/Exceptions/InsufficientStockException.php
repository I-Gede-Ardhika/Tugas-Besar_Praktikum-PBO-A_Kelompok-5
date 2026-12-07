<?php

namespace App\Exceptions;

class InsufficientStockException extends StoreException
{
    public function __construct(
        public readonly int $productId,
        public readonly string $productName,
        public readonly int $requested,
        public readonly int $available,
    ) {
        parent::__construct(
            "Stok {$productName} tidak cukup (diminta {$requested}, tersedia {$available})."
        );
    }

    public function statusCode(): int
    {
        return 422;
    }

    public function context(): array
    {
        return [
            'product_id'   => $this->productId,
            'product_name' => $this->productName,
            'requested'    => $this->requested,
            'available'    => $this->available,
        ];
    }
}
