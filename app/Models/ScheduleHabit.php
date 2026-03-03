<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleHabit extends Model
{
    protected $fillable = [
        'habit_id',
        'user_id',
        'days',
        'time',
        'months',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function habit()
    {
       return $this->belongsTo(Habit::class,'habit_id');
    }

    // public function tasks(){
    //     return $this->belongsTo()
    // }
}
