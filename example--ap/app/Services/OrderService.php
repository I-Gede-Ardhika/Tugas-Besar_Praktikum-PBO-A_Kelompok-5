<?php

namespace App\Services;

use App\Contracts\CustomerRepositoryInterface;
use App\Contracts\OrderRepositoryInterface;
use App\Contracts\ProductRepositoryInterface;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Exceptions\InvalidOrderTransitionException;
use App\Models\Order;
use App\Payments\PaymentProcessorFactory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * KOMPOSISI + DI: service ini "memiliki" repository & factory
 * yang di-inject lewat constructor (bergantung pada interface, bukan class konkret).
 */
class OrderService
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
        private readonly CustomerRepositoryInterface $customers,
        private readonly OrderRepositoryInterface $orders,
        private readonly PaymentProcessorFactory $paymentFactory,
    ) {
    }

    /**
     * @param array<int, array{product_id:int, quantity:int}> $items
     */
    public function checkout(int $customerId, PaymentMethod $method, array $items): Order
    {
        return DB::transaction(function () use ($customerId, $method, $items) {
            $customer = $this->customers->findOrFail($customerId);

            $lines    = [];
            $subtotal = 0.0;

            foreach ($items as $item) {
                $product  = $this->products->findOrFail((int) $item['product_id']);
                $quantity = (int) $item['quantity'];

                $this->products->decreaseStock($product, $quantity); // lempar InsufficientStockException

                $lineTotal = $product->price * $quantity;
                $subtotal += $lineTotal;
                $lines[]   = [
                    'product_id' => $product->id,
                    'quantity'   => $quantity,
                    'unit_price' => $product->price,
                    'subtotal'   => $lineTotal,
                ];
            }

            $fee   = $method->fee($subtotal);
            $total = $subtotal + $fee;

            $order = $this->orders->createWithItems([
                'code'           => 'ORD-' . strtoupper(Str::random(8)),
                'customer_id'    => $customer->id,
                'status'         => OrderStatus::Pending,
                'payment_method' => $method,
                'subtotal'       => $subtotal,
                'fee'            => $fee,
                'total'          => $total,
            ], $lines);

            $reference = $this->paymentFactory->make($method)->charge($total); // polimorfisme

            $extra = ['payment_reference' => $reference];
            if ($method->requiresImmediatePayment()) {
                return $this->orders->updateStatus($order, OrderStatus::Paid, $extra + ['paid_at' => now()]);
            }

            return $this->orders->updateStatus($order, OrderStatus::Pending, $extra);
        });
    }

    public function changeStatus(int $orderId, OrderStatus $target): Order
    {
        return DB::transaction(function () use ($orderId, $target) {
            $order = $this->orders->findOrFail($orderId);

            if (! $order->status->canTransitionTo($target)) {
                throw new InvalidOrderTransitionException($order->code, $order->status, $target);
            }

            if ($target === OrderStatus::Cancelled) {
                foreach ($order->items as $item) {
                    $this->products->increaseStock($item->product, $item->quantity);
                }
            }

            return $this->orders->updateStatus($order, $target);
        });
    }
}
