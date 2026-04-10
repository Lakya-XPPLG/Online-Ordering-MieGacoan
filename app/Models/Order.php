<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'customer_id',
        'table_id',
        'total_harga',
        'metode_pembayaran',
        'status_pembayaran',
        'admin_id',
    ];

    protected $casts = [
        'total_harga' => 'decimal:2',
        'metode_pembayaran' => 'string',
        'status_pembayaran' => 'string',
    ];

    /**
     * Get the customer that owns the order.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the table associated with the order.
     */
    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class);
    }

    /**
     * Get the admin (kasir) that processed the order.
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the order items for the order.
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Scope to get pending orders (not paid).
     */
    public function scopePending($query)
    {
        return $query->where('status_pembayaran', 'belum_bayar');
    }

    /**
     * Scope to get paid orders.
     */
    public function scopePaid($query)
    {
        return $query->where('status_pembayaran', 'sudah_bayar');
    }
}
