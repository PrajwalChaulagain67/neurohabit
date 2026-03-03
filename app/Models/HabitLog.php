<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HabitLog extends Model
{
    protected $fillable = [
        'habit_id',
        'user_id',
        'schedule_habit_id',
    ];

    public function habit()
    {
        return $this->belongsTo(Habit::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function status_log()
    {
        return $this->hasMany(StatusLog::class, 'habit_log_id');
    }
}
