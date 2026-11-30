<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUSES = [
        'Pending', 'Preparing', 'Ready', 'Completed', 'Cancelled',
    ];
    public const METHODS = ['Cash', 'UPI', 'Card'];
    public const PAYMENT_STATUSES = ['Unpaid', 'Paid'];

    protected $fillable = [
        'order_no', 'customer_id', 'order_date', 'status',
        'payment_method', 'payment_status', 'total_amount', 'remarks',
    ];

    protected $casts = [
        'order_date'   => 'datetime',
        'total_amount' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Generates numbers such as ORD-20261101-0001
    public static function nextOrderNo(): string
    {
        $prefix = 'ORD-' . now()->format('Ymd') . '-';
        $last = static::where('order_no', 'like', $prefix . '%')
            ->max('order_no');
        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }
}
