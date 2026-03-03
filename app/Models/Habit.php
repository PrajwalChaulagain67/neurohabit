<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Habit extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'category',
        'frequency',
        'priority',
        'difficulty',
        'is_active',
    ];

    public function logs()
    {
        return $this->hasMany(HabitLog::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scheduleHabits(){
        return $this->hasMany(ScheduleHabit::class,'habit_id');
    }


}
