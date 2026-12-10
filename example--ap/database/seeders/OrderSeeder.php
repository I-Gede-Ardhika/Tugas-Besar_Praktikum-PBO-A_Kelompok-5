<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::query()->orderBy('id')->get();
        $products = Product::query()->orderBy('id')->get();

        if ($customers->isEmpty() || $products->count() < 2) {
            $this->command?->warn('OrderSeeder dilewati: pastikan customer dan minimal 2 produk tersedia.');
            return;
        }

        // Hapus data order demo sebelumnya agar seeder aman dijalankan ulang.
        Order::query()->whereIn('code', [
            'ORD-DEMO0001', 'ORD-DEMO0002', 'ORD-DEMO0003',
        ])->delete();

        $scenarios = [
            [
                'code' => 'ORD-DEMO0001',
                'customer' => $customers[0],
                'method' => PaymentMethod::BankTransfer,
                'status' => OrderStatus::Paid,
                'products' => [[$products[0], 1], [$products[1], 1]],
            ],
            [
                'code' => 'ORD-DEMO0002',
                'customer' => $customers->count() > 1 ? $customers[1] : $customers[0],
                'method' => PaymentMethod::EWallet,
                'status' => OrderStatus::Paid,
                'products' => [[$products[2] ?? $products[0], 2]],
            ],
            [
                'code' => 'ORD-DEMO0003',
                'customer' => $customers[0],
                'method' => PaymentMethod::Cod,
                'status' => OrderStatus::Pending,
                'products' => [[$products[3] ?? $products[1], 1], [$products[0], 1]],
            ],
        ];

        foreach ($scenarios as $scenario) {
            $subtotal = 0;
            $lines = [];

            foreach ($scenario['products'] as [$product, $quantity]) {
                $lineSubtotal = (float) $product->price * $quantity;
                $subtotal += $lineSubtotal;

                $lines[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $fee = $scenario['method']->fee((float) $subtotal);

            $order = Order::create([
                'code' => $scenario['code'],
                'customer_id' => $scenario['customer']->id,
                'status' => $scenario['status'],
                'payment_method' => $scenario['method'],
                'subtotal' => $subtotal,
                'fee' => $fee,
                'total' => $subtotal + $fee,
                'payment_reference' => 'PAY-' . $scenario['code'],
                'paid_at' => $scenario['status'] === OrderStatus::Paid ? now() : null,
            ]);

            $order->items()->createMany($lines);
        }
    }
}
