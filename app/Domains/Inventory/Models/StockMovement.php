<?php

namespace App\Domains\Inventory\Models;

use App\Core\Traits\HasTenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable([
    'tenant_id', 'product_id', 'warehouse_id', 'type', 'quantity',
    'reference_type', 'reference_id', 'notes', 'created_by'
])]
class StockMovement extends Model
{
    use HasTenant;

    protected $casts = [
        'quantity' => 'decimal:2',
    ];

    /**
     * Get the product.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the warehouse.
     */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    /**
     * Get the user who recorded the movement.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the polymorphic reference (e.g. SaleOrder, PurchaseOrder, etc.).
     */
    public function reference(): MorphTo
    {
        return $this->morphTo();
    }
}
