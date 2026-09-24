<?php

namespace App\Domains\Inventory\Models;

use App\Core\Traits\HasAuditLog;
use App\Core\Traits\HasTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'name', 'location', 'is_default', 'is_active'])]
class Warehouse extends Model
{
    use HasTenant, HasAuditLog;

    protected $casts = [
        'is_default' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get the product stocks inside this warehouse.
     */
    public function stocks(): HasMany
    {
        return $this->hasMany(ProductStock::class);
    }
}
