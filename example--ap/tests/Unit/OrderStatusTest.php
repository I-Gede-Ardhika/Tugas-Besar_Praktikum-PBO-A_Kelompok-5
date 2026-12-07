<?php

namespace Tests\Unit;

use App\Enums\OrderStatus;
use PHPUnit\Framework\TestCase;

class OrderStatusTest extends TestCase
{
    public function test_pending_can_move_to_paid_but_not_completed(): void
    {
        $this->assertTrue(OrderStatus::Pending->canTransitionTo(OrderStatus::Paid));
        $this->assertFalse(OrderStatus::Pending->canTransitionTo(OrderStatus::Completed));
    }

    public function test_final_statuses_have_no_transition(): void
    {
        foreach ([OrderStatus::Completed, OrderStatus::Cancelled] as $final) {
            $this->assertTrue($final->isFinal());
            $this->assertSame([], $final->allowedTransitions());
        }
        $this->assertFalse(OrderStatus::Paid->isFinal());
    }
}
