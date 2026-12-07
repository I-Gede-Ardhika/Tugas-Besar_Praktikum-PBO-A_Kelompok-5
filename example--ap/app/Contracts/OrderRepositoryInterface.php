<?php

namespace App\Contracts;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;

interface OrderRepositoryInterface extends RepositoryInterface
{
    public function findOrFail(int $id): Order;

    public function latestWithCustomer(): Collection;

    public function createWithItems(array $orderData, array $items): Order;

    public function updateStatus(Order $order, OrderStatus $status, array $extra = []): Order;
}
