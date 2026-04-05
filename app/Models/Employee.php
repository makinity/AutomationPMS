<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\EmployeeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Employee extends Model
{
    /** @use HasFactory<EmployeeFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'employee_number',
        'official_email',
        'full_name',
        'office_id',
        'position_title',
        'employment_status',
        'hrms_synced_at',
        'assigned_role',
        'role_activation_code',
        'role_activation_code_generated_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'assigned_role' => UserRole::class,
            'hrms_synced_at' => 'datetime',
            'role_activation_code_generated_at' => 'datetime',
        ];
    }

    /**
     * Get the office assigned to the employee.
     */
    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class);
    }

    /**
     * Get the activated PMS account for the employee.
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }
}
