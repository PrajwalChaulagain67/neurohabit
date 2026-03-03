<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\StatusLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HabitCompletionController extends Controller
{

    public function index()
    {
        $scheduleHabits = HabitLog::where('user_id', Auth::id())->get();
        $habitLogIds = $scheduleHabits->pluck('id');

        $habits = StatusLog::whereNotNull('completed_date')
            ->whereIn('habit_log_id', $habitLogIds)
            ->get();
        return view('completeHabit.index', compact('habits'));
    }

    public function store(Habit $habit)
    {
        $user = Auth::user();

        // Authorization check
        if ($habit->user_id !== $user->id) {
            abort(403);
        }

        $today = Carbon::today();

        DB::transaction(function () use ($habit, $user, $today) {

            $alreadyCompleted = StatusLog::where('habit_log_id', $habit->id)
                ->whereDate('completed_date', $today)
                ->exists();

            if ($alreadyCompleted) {
                return;
            }

            // $habitlog = HabitLog::where('habit_id',$habit->id)
            // ->where('user_id',$user->id)
        });

        return back()->with('success', 'Habit marked as completed.');
    }
}
