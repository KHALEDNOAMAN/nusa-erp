<?php

namespace App\Domains\CRM\Models;

use App\Core\Traits\HasAuditLog;
use App\Core\Traits\HasTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['tenant_id', 'name', 'point_per_amount', 'min_redeem_points'])]
class LoyaltyProgram extends Model
{
    use HasTenant, HasAuditLog;

    protected $casts = [
        'point_per_amount' => 'decimal:2',
        'min_redeem_points' => 'integer',
    ];
}
