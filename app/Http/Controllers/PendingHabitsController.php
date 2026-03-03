<?php

namespace App\Http\Controllers;

use App\Models\HabitLog;
use App\Models\StatusLog;
use App\Notifications\HabitActivityNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PendingHabitsController extends Controller
{
    public function index()
    {
        $scheduleHabits = HabitLog::where('user_id', Auth::id())->get();
        $habitLogIds = $scheduleHabits->pluck('id');

        $pendingHabits = StatusLog::whereNull('completed_date')
            ->whereIn('habit_log_id', $habitLogIds)
            ->get();
        return view('pendingHabits.index', compact('pendingHabits'));
    }

    public function completeTask(Request $request)
    {
        $status_habit = StatusLog::findOrFail($request->id);
        $status_habit->update([
            'completed_date' => now()->toDateString()
        ]);

        $user = Auth::user();
        $user->notify(new HabitActivityNotification($status_habit));

        return back()->with('success', 'Habit Successfully Completed');
    }

    public function missedTask()
    {
        $scheduleHabits = HabitLog::where('user_id', Auth::id())->get();
        $habitLogIds = $scheduleHabits->pluck('id');

        $missed_habits = StatusLog::where('missed', '1')
            ->whereIn('habit_log_id', $habitLogIds)
            ->get();

        return view('missed.index', compact('missed_habits'));
    }
}
