<?php

namespace App\Domains\Sales\Models;

use App\Core\Traits\HasAuditLog;
use App\Core\Traits\HasTenant;
use App\Domains\Inventory\Models\StockMovement;
use App\Domains\Inventory\Models\Warehouse;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'tenant_id', 'customer_id', 'warehouse_id', 'user_id', 'order_number',
    'order_date', 'due_date', 'status', 'payment_status', 'payment_method',
    'subtotal', 'discount_amount', 'tax_amount', 'total', 'paid_amount', 'notes'
])]
class SaleOrder extends Model
{
    use HasTenant, HasAuditLog, SoftDeletes;

    protected $appends = ['outstanding_amount'];

    protected $casts = [
        'order_date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
    ];

    /**
     * Get the customer associated with the sale order.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the warehouse from which products are shipped.
     */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    /**
     * Get the user (cashier/admin) who processed the order.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the sale order items.
     */
    public function items(): HasMany
    {
        return $this->hasMany(SaleOrderItem::class);
    }

    /**
     * Get the stock movements related to this sale order.
     */
    public function stockMovements(): MorphMany
    {
        return $this->morphMany(StockMovement::class, 'reference');
    }

    /**
     * Get the payments recorded against this sale order.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(SalePayment::class);
    }

    /**
     * Calculate the outstanding (unpaid) amount.
     */
    public function getOutstandingAmountAttribute(): float
    {
        return max(0.0, (float)$this->total - (float)$this->paid_amount);
    }
}
