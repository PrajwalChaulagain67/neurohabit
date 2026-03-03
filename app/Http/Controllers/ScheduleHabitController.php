<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\ScheduleHabit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleHabitController extends Controller
{
    public function index()
    {
        $scheduleHabits = ScheduleHabit::where('user_id', Auth::id())->get();
        $habits = Habit::where('user_id', Auth::id())->latest()->get();
        return view('scheduleHabit.index', compact('scheduleHabits', 'habits'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'habit_id' => 'required',
            'time' => 'required',
        ]);
        if ($request->has('months')) {
            $data['months'] = implode(', ', $request->months);
        }
        if ($request->has('days')) {
            $data['days'] = implode(', ', $request->days);
        }
        $data['user_id'] = Auth::id();
        $schedule_habit_id = ScheduleHabit::create($data);

        $habit_log['user_id'] = $data['user_id'];
        $habit_log['habit_id'] = $data['habit_id'];
        $habit_log['schedule_habit_id'] = $schedule_habit_id->id;
        HabitLog::create($habit_log);

        return back()->with('success', 'Schedule for the habit hs been successfully created.');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'habit_id' => 'required',
            'time' => 'required',
        ]);
        if ($request->has('months')) {
            $data['months'] = implode(', ', $request->months);
        }
        if ($request->has('days')) {
            $data['days'] = implode(', ', $request->days);
        }

        $oldSchedule = ScheduleHabit::findOrFail($id);
        $oldSchedule->update($data);
        return back()->with('success', 'Schedule for the habit hs been successfully updated.');
    }

    public function destroy(ScheduleHabit $habit)
    {
        if ($habit->user_id !== Auth::id()) {
            abort(403);
        }

        $habit->delete();
        return redirect()->back()->with('success', 'Schedulr Habit deleted successfully');
    }
}
