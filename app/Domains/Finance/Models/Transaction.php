<?php

namespace App\Domains\Finance\Models;

use App\Core\Traits\HasAuditLog;
use App\Core\Traits\HasTenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable([
    'tenant_id', 'account_id', 'category_id', 'type', 'amount',
    'description', 'reference_type', 'reference_id', 'transaction_date', 'created_by'
])]
class Transaction extends Model
{
    use HasTenant, HasAuditLog;

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'date',
    ];

    /**
     * Get the financial account.
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    /**
     * Get the transaction category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(TransactionCategory::class, 'category_id');
    }

    /**
     * Get the user who recorded the transaction.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the polymorphic reference of the transaction (e.g. SaleOrder, PurchaseOrder).
     */
    public function reference(): MorphTo
    {
        return $this->morphTo();
    }
}
