<?php

namespace App\Domains\Purchase\Models;

use App\Core\Traits\HasAuditLog;
use App\Core\Traits\HasTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['tenant_id', 'name', 'email', 'phone', 'address', 'payment_terms', 'credit_limit'])]
class Supplier extends Model
{
    use HasTenant, HasAuditLog, SoftDeletes;

    protected $casts = [
        'payment_terms' => 'integer',
        'credit_limit' => 'decimal:2',
    ];

    /**
     * Get the purchase orders of this supplier.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class);
    }
}
