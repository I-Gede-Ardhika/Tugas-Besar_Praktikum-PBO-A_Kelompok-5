<?php

namespace App\Enums;

/**
 * Enum berperilaku: punya method label(), allowedTransitions(),
 * canTransitionTo() dan isFinal() -- bukan sekadar nilai statis.
 */
enum OrderStatus: string
{
    case Pending   = 'pending';
    case Paid      = 'paid';
    case Shipped   = 'shipped';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending   => 'Menunggu Pembayaran',
            self::Paid      => 'Sudah Dibayar',
            self::Shipped   => 'Sedang Dikirim',
            self::Completed => 'Selesai',
            self::Cancelled => 'Dibatalkan',
        };
    }

    /** @return array<int, self> */
    public function allowedTransitions(): array
    {
        return match ($this) {
            // Pending -> Shipped dipakai untuk pesanan COD (bayar di tempat)
            self::Pending   => [self::Paid, self::Shipped, self::Cancelled],
            self::Paid      => [self::Shipped, self::Cancelled],
            self::Shipped   => [self::Completed],
            self::Completed, self::Cancelled => [],
        };
    }

    public function canTransitionTo(self $target): bool
    {
        return in_array($target, $this->allowedTransitions(), true);
    }

    public function isFinal(): bool
    {
        return $this->allowedTransitions() === [];
    }
}
