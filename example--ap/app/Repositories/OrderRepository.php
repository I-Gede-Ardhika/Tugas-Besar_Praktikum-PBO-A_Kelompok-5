<?php

namespace App\Repositories;

use App\Contracts\OrderRepositoryInterface;
use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;

class OrderRepository extends BaseRepository implements OrderRepositoryInterface
{
    public function __construct(Order $model)
    {
        parent::__construct($model);
    }

    public function findOrFail(int $id): Order
    {
        return $this->model->newQuery()->with(['items.product', 'customer'])->findOrFail($id);
    }

    public function latestWithCustomer(): Collection
    {
        return $this->model->newQuery()->with('customer')->latest()->get();
    }

    public function createWithItems(array $orderData, array $items): Order
    {
        /** @var Order $order */
        $order = $this->model->newQuery()->create($orderData);
        $order->items()->createMany($items);

        return $order->load('items.product');
    }

    public function updateStatus(Order $order, OrderStatus $status, array $extra = []): Order
    {
        $order->update(['status' => $status] + $extra);

        return $order;
    }
}
