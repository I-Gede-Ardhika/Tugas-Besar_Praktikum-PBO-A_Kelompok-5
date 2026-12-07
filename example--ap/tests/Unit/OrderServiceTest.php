<?php

namespace Tests\Unit;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Exceptions\InsufficientStockException;
use App\Models\Customer;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderServiceTest extends TestCase
{
    use RefreshDatabase;

    private function service(): OrderService
    {
        return $this->app->make(OrderService::class);
    }

    public function test_checkout_bank_transfer_marks_order_paid_and_reduces_stock(): void
    {
        $product  = Product::factory()->create(['price' => 1_000_000, 'stock' => 5]);
        $customer = Customer::factory()->create();

        $order = $this->service()->checkout($customer->id, PaymentMethod::BankTransfer, [
            ['product_id' => $product->id, 'quantity' => 2],
        ]);

        $this->assertSame(OrderStatus::Paid, $order->status);
        $this->assertEquals(2_004_000.0, $order->total);
        $this->assertCount(1, $order->items);
        $this->assertSame(3, $product->fresh()->stock);
    }

    public function test_checkout_fails_when_stock_is_insufficient_and_rolls_back(): void
    {
        $product  = Product::factory()->create(['stock' => 1]);
        $customer = Customer::factory()->create();

        try {
            $this->service()->checkout($customer->id, PaymentMethod::BankTransfer, [
                ['product_id' => $product->id, 'quantity' => 3],
            ]);
            $this->fail('InsufficientStockException tidak dilempar.');
        } catch (InsufficientStockException $e) {
            $this->assertSame(1, $e->available);
            $this->assertSame(3, $e->requested);
        }

        $this->assertSame(1, $product->fresh()->stock);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_cancelling_order_restores_stock(): void
    {
        $product  = Product::factory()->create(['stock' => 5]);
        $customer = Customer::factory()->create();

        $order = $this->service()->checkout($customer->id, PaymentMethod::Cod, [
            ['product_id' => $product->id, 'quantity' => 2],
        ]);
        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame(3, $product->fresh()->stock);

        $cancelled = $this->service()->changeStatus($order->id, OrderStatus::Cancelled);

        $this->assertSame(OrderStatus::Cancelled, $cancelled->status);
        $this->assertSame(5, $product->fresh()->stock);
    }
}
