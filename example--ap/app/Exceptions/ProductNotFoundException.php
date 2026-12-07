<?php

namespace App\Exceptions;

class ProductNotFoundException extends StoreException
{
    public function __construct(public readonly int $productId)
    {
        parent::__construct("Produk dengan ID {$productId} tidak ditemukan.");
    }

    public function statusCode(): int
    {
        return 404;
    }

    public function context(): array
    {
        return ['product_id' => $this->productId];
    }
}
