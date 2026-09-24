<?php

namespace App\Domains\Inventory\Models;

use App\Core\Traits\HasAuditLog;
use App\Core\Traits\HasTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'tenant_id', 'category_id', 'brand_id', 'unit_id', 'name', 'slug', 'sku', 'barcode',
    'description', 'cost_price', 'selling_price', 'discount_type', 'discount_value',
    'tax_rate', 'min_stock', 'is_active', 'photo'
])]
class Product extends Model
{
    use HasTenant, HasAuditLog, SoftDeletes;

    protected $appends = ['total_stock'];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'is_active' => 'boolean',
        'min_stock' => 'integer',
    ];

    /**
     * Get the category that this product belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    /**
     * Get the brand of this product.
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(ProductBrand::class, 'brand_id');
    }

    /**
     * Get the unit of measurement of this product.
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(ProductUnit::class, 'unit_id');
    }

    /**
     * Get the stock levels across all warehouses.
     */
    public function stocks(): HasMany
    {
        return $this->hasMany(ProductStock::class);
    }

    /**
     * Get the total stock quantity across all warehouses.
     */
    public function getTotalStockAttribute(): float
    {
        return (float) $this->stocks()->sum('quantity');
    }

    /**
     * Get the stock movements of this product.
     */
    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
}
