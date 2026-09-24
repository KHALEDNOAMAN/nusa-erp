<?php

namespace App\Domains\Sales\Models;

use App\Core\Traits\HasAuditLog;
use App\Core\Traits\HasTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['tenant_id', 'name', 'email', 'phone', 'address', 'customer_type', 'loyalty_points', 'credit_limit'])]
class Customer extends Model
{
    use HasTenant, HasAuditLog, SoftDeletes;

    protected $casts = [
        'loyalty_points' => 'integer',
        'credit_limit' => 'decimal:2',
    ];

    /**
     * Get the sales orders of this customer.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(SaleOrder::class);
    }
}
