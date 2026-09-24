<?php

namespace App\Domains\Sales\Models;

use App\Core\Traits\HasTenant;
use App\Domains\Finance\Models\Account;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'tenant_id', 'sale_order_id', 'account_id', 'amount', 'payment_method',
    'payment_date', 'notes', 'created_by'
])]
class SalePayment extends Model
{
    use HasTenant;

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
    ];

    public function saleOrder(): BelongsTo
    {
        return $this->belongsTo(SaleOrder::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
