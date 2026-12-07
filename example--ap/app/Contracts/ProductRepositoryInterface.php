<?php

namespace App\Contracts;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface extends RepositoryInterface
{
    /** @throws \App\Exceptions\ProductNotFoundException */
    public function findOrFail(int $id): Product;

    public function paginateWithCategory(int $perPage = 10): LengthAwarePaginator;

    /** @throws \App\Exceptions\InsufficientStockException */
    public function decreaseStock(Product $product, int $quantity): void;

    public function increaseStock(Product $product, int $quantity): void;
}
