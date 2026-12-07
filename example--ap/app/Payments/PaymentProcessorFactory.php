<?php

namespace App\Payments;

use App\Contracts\PaymentProcessorInterface;
use App\Enums\PaymentMethod;
use Illuminate\Contracts\Container\Container;

class PaymentProcessorFactory
{
    public function __construct(private readonly Container $container)
    {
    }

    public function make(PaymentMethod $method): PaymentProcessorInterface
    {
        return $this->container->make($method->processorClass());
    }
}
