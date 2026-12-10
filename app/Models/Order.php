<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'order_number',
    'status',
    'subtotal',
    'shipping_cost',
    'total',
    'payment_method',
    'recipient_name',
    'phone',
    'address',
    'notes',
])]
class Order extends Model
{
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function getRouteKeyName(): string
    {
        return 'order_number';
    }

    public function getStatusLabelAttribute(): string
    {
        return config('shop.statuses')[$this->status] ?? $this->status;
    }

    public function getStatusClassAttribute(): string
    {
        return 'status-' . str_replace('_', '-', $this->status);
    }

    public function getCanBeCancelledAttribute(): bool
    {
        return in_array($this->status, ['menunggu_pembayaran', 'menunggu_verifikasi'], true);
    }

    public function getCanConfirmPaymentAttribute(): bool
    {
        return $this->status === 'menunggu_pembayaran';
    }

    public function getStepIndexAttribute(): int
    {
        $flow = ['menunggu_pembayaran', 'menunggu_verifikasi', 'diproses', 'dikirim', 'selesai'];

        $index = array_search($this->status, $flow, true);

        return $index === false ? -1 : $index;
    }

    protected function casts(): array
    {
        return [
            'subtotal' => 'integer',
            'shipping_cost' => 'integer',
            'total' => 'integer',
        ];
    }
}
