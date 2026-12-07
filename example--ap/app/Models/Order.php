<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'code', 'customer_id', 'status', 'payment_method',
        'subtotal', 'fee', 'total', 'payment_reference', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'status'         => OrderStatus::class,
            'payment_method' => PaymentMethod::class,
            'subtotal'       => 'float',
            'fee'            => 'float',
            'total'          => 'float',
            'paid_at'        => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /** KOMPOSISI: OrderItem tidak bisa hidup tanpa Order (cascade delete). */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
