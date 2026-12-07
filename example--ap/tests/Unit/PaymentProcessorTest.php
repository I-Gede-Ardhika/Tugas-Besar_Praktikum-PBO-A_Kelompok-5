<?php

namespace Tests\Unit;

use App\Contracts\PaymentProcessorInterface;
use App\Enums\PaymentMethod;
use App\Exceptions\PaymentFailedException;
use App\Payments\EWalletProcessor;
use App\Payments\PaymentProcessorFactory;
use Tests\TestCase;

class PaymentProcessorTest extends TestCase
{
    public function test_factory_returns_processor_matching_method(): void
    {
        $factory = $this->app->make(PaymentProcessorFactory::class);

        $processor = $factory->make(PaymentMethod::EWallet);

        $this->assertInstanceOf(PaymentProcessorInterface::class, $processor);
        $this->assertInstanceOf(EWalletProcessor::class, $processor);
    }

    public function test_ewallet_rejects_amount_over_limit(): void
    {
        $this->expectException(PaymentFailedException::class);

        (new EWalletProcessor())->charge(EWalletProcessor::LIMIT + 1);
    }
}
