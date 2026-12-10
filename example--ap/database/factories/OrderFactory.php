<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Order> */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $subtotal = fake()->numberBetween(500, 15000) * 1000;
        $method = fake()->randomElement(PaymentMethod::cases());
        $fee = $method->fee((float) $subtotal);

        return [
            'code'             => 'ORD-' . strtoupper(Str::random(8)),
            'customer_id'      => Customer::factory(),
            'status'           => $method->requiresImmediatePayment()
                ? OrderStatus::Paid
                : OrderStatus::Pending,
            'payment_method'   => $method,
            'subtotal'         => $subtotal,
            'fee'              => $fee,
            'total'            => $subtotal + $fee,
            'payment_reference'=> 'PAY-' . strtoupper(Str::random(10)),
            'paid_at'          => $method->requiresImmediatePayment() ? now() : null,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::Pending,
            'payment_method' => PaymentMethod::Cod,
            'fee' => 10000,
            'total' => (float) $attributes['subtotal'] + 10000,
            'paid_at' => null,
        ]);
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::Paid,
            'payment_method' => PaymentMethod::BankTransfer,
            'fee' => 4000,
            'total' => (float) $attributes['subtotal'] + 4000,
            'paid_at' => now(),
        ]);
    }
}
