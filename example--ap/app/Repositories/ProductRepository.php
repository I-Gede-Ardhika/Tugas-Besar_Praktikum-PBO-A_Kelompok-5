<?php

namespace App\Repositories;

use App\Contracts\ProductRepositoryInterface;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\ProductNotFoundException;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    public function findOrFail(int $id): Product
    {
        /** @var Product|null $product */
        $product = $this->find($id);

        return $product ?? throw new ProductNotFoundException($id);
    }

    public function paginateWithCategory(int $perPage = 10): LengthAwarePaginator
    {
        return $this->model->newQuery()->with('category')->orderBy('name')->paginate($perPage);
    }

    public function decreaseStock(Product $product, int $quantity): void
    {
        // Update atomik: hanya berhasil jika stok masih cukup.
        $affected = $this->model->newQuery()
            ->whereKey($product->id)
            ->where('stock', '>=', $quantity)
            ->decrement('stock', $quantity);

        if ($affected === 0) {
            $product->refresh();
            throw new InsufficientStockException($product->id, $product->name, $quantity, $product->stock);
        }
    }

    public function increaseStock(Product $product, int $quantity): void
    {
        $this->model->newQuery()->whereKey($product->id)->increment('stock', $quantity);
    }
}
