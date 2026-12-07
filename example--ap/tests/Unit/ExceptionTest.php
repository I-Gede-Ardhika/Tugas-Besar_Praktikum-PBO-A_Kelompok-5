<?php

namespace Tests\Unit;

use App\Enums\OrderStatus;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\InvalidOrderTransitionException;
use App\Exceptions\StoreException;
use PHPUnit\Framework\TestCase;

class ExceptionTest extends TestCase
{
    public function test_insufficient_stock_exception_carries_specific_data(): void
    {
        $e = new InsufficientStockException(1, 'Laptop X', 5, 2);

        $this->assertInstanceOf(StoreException::class, $e);
        $this->assertSame(422, $e->statusCode());
        $this->assertSame(2, $e->available);
        $this->assertSame(['product_id' => 1, 'product_name' => 'Laptop X', 'requested' => 5, 'available' => 2], $e->context());
    }

    public function test_invalid_transition_exception_carries_status_data(): void
    {
        $e = new InvalidOrderTransitionException('ORD-1', OrderStatus::Completed, OrderStatus::Paid);

        $this->assertSame(409, $e->statusCode());
        $this->assertStringContainsString('ORD-1', $e->getMessage());
        $this->assertSame('completed', $e->context()['from']);
        $this->assertSame([], $e->context()['allowed']);
    }
}
