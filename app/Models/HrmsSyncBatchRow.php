<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HrmsSyncBatchRow extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'hrms_sync_batch_id',
        'employee_id',
        'employee_number',
        'official_email',
        'full_name',
        'office_code',
        'office_name',
        'position_title',
        'action',
        'message',
        'payload',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
        ];
    }

    /**
     * Get the batch that owns the row result.
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(HrmsSyncBatch::class, 'hrms_sync_batch_id');
    }

    /**
     * Get the employee matched to the HRMS row.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
