<?php

namespace App\Enums;

use App\Payments\BankTransferProcessor;
use App\Payments\CashOnDeliveryProcessor;
use App\Payments\EWalletProcessor;

/**
 * Enum berperilaku: menghitung biaya admin dan menunjuk class processor-nya.
 */
enum PaymentMethod: string
{
    case BankTransfer = 'bank_transfer';
    case EWallet      = 'ewallet';
    case Cod          = 'cod';

    public function label(): string
    {
        return match ($this) {
            self::BankTransfer => 'Transfer Bank',
            self::EWallet      => 'E-Wallet',
            self::Cod          => 'Bayar di Tempat (COD)',
        };
    }

    public function fee(float $subtotal): float
    {
        return match ($this) {
            self::BankTransfer => 4000.0,
            self::EWallet      => round($subtotal * 0.015, 2),
            self::Cod          => 10000.0,
        };
    }

    public function requiresImmediatePayment(): bool
    {
        return $this !== self::Cod;
    }

    /** @return class-string<\App\Contracts\PaymentProcessorInterface> */
    public function processorClass(): string
    {
        return match ($this) {
            self::BankTransfer => BankTransferProcessor::class,
            self::EWallet      => EWalletProcessor::class,
            self::Cod          => CashOnDeliveryProcessor::class,
        };
    }
}
