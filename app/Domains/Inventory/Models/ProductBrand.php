<?php

namespace App\Domains\Inventory\Models;

use App\Core\Traits\HasAuditLog;
use App\Core\Traits\HasTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'name', 'logo', 'is_active'])]
class ProductBrand extends Model
{
    use HasTenant, HasAuditLog;

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the products associated with this brand.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'brand_id');
    }
}
