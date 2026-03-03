<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusLog extends Model
{
    protected $fillable = [
        'habit_log_id',
        'completed_date',
        'status',
        'missed',
        'has_notify'
    ];

    protected $casts = [
        'completed_date' => 'date',
    ];

    public function habit_log()
    {
        return $this->belongsTo(HabitLog::class);
    }
}
