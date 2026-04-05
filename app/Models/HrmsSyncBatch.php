<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HrmsSyncBatch extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'operation',
        'sync_year',
        'sync_semester',
        'initiated_by_user_id',
        'source_name',
        'status',
        'total_rows',
        'processed_rows',
        'successful_rows',
        'failed_rows',
        'started_at',
        'completed_at',
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Get the admin user who initiated the sync.
     */
    public function initiatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'initiated_by_user_id');
    }

    /**
     * Get the row-level results for the sync batch.
     */
    public function rows(): HasMany
    {
        return $this->hasMany(HrmsSyncBatchRow::class);
    }
}
