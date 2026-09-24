<?php

namespace App\Domains\Employee\Models;

use App\Core\Traits\HasTenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'tenant_id', 'period', 'pay_date', 'status',
    'total_gross', 'total_deductions', 'total_net', 'created_by'
])]
class PayrollRun extends Model
{
    use HasTenant;

    protected $casts = [
        'pay_date' => 'date',
        'total_gross' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'total_net' => 'decimal:2',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function slips(): HasMany
    {
        return $this->hasMany(PayrollSlip::class);
    }
}
