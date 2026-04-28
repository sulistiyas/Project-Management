<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimeLog extends Model
{
    use HasFactory;

    protected $table = 'time_logs';

    protected $fillable = [
        'task_id',
        'user_id',
        'started_at',
        'stopped_at',
        'duration_minutes',
        'log_date',
        'description',
        'log_type',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'stopped_at' => 'datetime',
            'log_date' => 'date',
            'duration_minutes' => 'integer',
        ];
    }

    // ========== Relations ==========

    /**
     * The task this time log belongs to
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * The user who logged this time
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
