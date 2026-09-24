<?php

namespace App\Domains\Employee\Models;

use App\Core\Traits\HasAuditLog;
use App\Core\Traits\HasTenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'tenant_id', 'user_id', 'department_id', 'position_id', 'name',
    'nik', 'employee_id', 'join_date', 'salary', 'status', 'photo'
])]
class Employee extends Model
{
    use HasTenant, HasAuditLog, SoftDeletes;

    protected $casts = [
        'join_date' => 'date',
        'salary' => 'decimal:2',
    ];

    /**
     * Get the user account associated with the employee.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the department.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the position.
     */
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    /**
     * Get the attendances for this employee.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}
