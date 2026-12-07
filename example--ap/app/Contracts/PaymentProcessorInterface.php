<?php

namespace App\Contracts;

use App\Enums\PaymentMethod;

/**
 * Interface kontrak: diimplementasikan oleh 3 class
 * (BankTransferProcessor, EWalletProcessor, CashOnDeliveryProcessor).
 */
interface PaymentProcessorInterface
{
    public function method(): PaymentMethod;

    /**
     * @return string referensi pembayaran
     * @throws \App\Exceptions\PaymentFailedException
     */
    public function charge(float $amount): string;
}
