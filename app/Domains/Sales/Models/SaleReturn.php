<?php

namespace App\Domains\Sales\Models;

use App\Core\Traits\HasTenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'tenant_id', 'sale_order_id', 'customer_id', 'return_number', 'return_date',
    'status', 'refund_method', 'total_refund', 'reason', 'created_by'
])]
class SaleReturn extends Model
{
    use HasTenant, SoftDeletes;

    protected $casts = [
        'return_date' => 'date',
        'total_refund' => 'decimal:2',
    ];

    public function saleOrder(): BelongsTo
    {
        return $this->belongsTo(SaleOrder::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleReturnItem::class);
    }
}
