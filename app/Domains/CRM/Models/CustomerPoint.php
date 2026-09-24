<?php

namespace App\Domains\CRM\Models;

use App\Core\Traits\HasTenant;
use App\Domains\Sales\Models\Customer;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable(['tenant_id', 'customer_id', 'points', 'type', 'reference_type', 'reference_id', 'expired_at'])]
class CustomerPoint extends Model
{
    use HasTenant;

    protected $casts = [
        'points' => 'integer',
        'expired_at' => 'datetime',
    ];

    /**
     * Get the customer associated with the loyalty points.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the polymorphic reference (e.g. SaleOrder).
     */
    public function reference(): MorphTo
    {
        return $this->morphTo();
    }
}
