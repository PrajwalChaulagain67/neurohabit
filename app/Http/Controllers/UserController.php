<?php

namespace App\Http\Controllers;

use App\Models\HabitLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\StatusLog;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users,email',
            'role' => 'required',
            'password' => 'required|confirmed',
        ]);
        User::create($data);

        return redirect()->back()->with('success', 'User added successfully');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users,email,' . $id,
            'role' => 'required',
        ]);

        $habit = User::findOrFail($id);
        $habit->update($data);
        return back()->with('success', 'User updated successfully');;
    }

    public function destroy(User $user, $id)
    {
        $user->findOrFail($id)->delete();
        return redirect()->back()->with('success', 'User deleted successfully');
    }


    public function calculateStreak($userId)
    {
        $habitLogIds = HabitLog::where('user_id', $userId)
            ->pluck('id');

        $dates = StatusLog::whereIn('habit_log_id', $habitLogIds)
            ->whereNotNull('completed_date')
            ->whereNull('missed')
            ->orderByDesc('completed_date')
            ->pluck('completed_date')
            ->map(fn($date) => Carbon::parse($date)->startOfDay())
            ->unique()
            ->values();

        if ($dates->isEmpty()) {
            return 0;
        }

        $streak = 0;
        $today = Carbon::today(config('app.timezone'));

        foreach ($dates as $index => $date) {

            if ($index === 0) {

                // First must be today or yesterday
                if (
                    $date->isSameDay($today) ||
                    $date->isSameDay($today->copy()->subDay())
                ) {
                    $streak = 1;
                } else {
                    break;
                }
            } else {

                $previousDate = $dates[$index - 1];

                if ($date->isSameDay($previousDate->copy()->subDay())) {
                    $streak++;
                } else {
                    break;
                }
            }
        }

        return $streak;
    }

    public function dashboard()
    {
        $streak = $this->calculateStreak(Auth::id());
        $mood = '';
        if ($streak >= 15) {
            $mood = '🔥 On Fire';
        } elseif ($streak >= 7) {
            $mood = '😊 Happy';
        } elseif ($streak >= 3) {
            $mood = '🙂 Consistent';
        } elseif ($streak >= 1) {
            $mood = '😐 Starting';
        } else {
            $mood = '😔 Sad';
        }
        $notifications =  auth()->user()->notifications()->latest()->take(5)->get();

        $completed = DB::table('status_logs')
            ->join('habit_logs', 'status_logs.habit_log_id', '=', 'habit_logs.id')
            ->where('habit_logs.user_id', auth()->id())
            ->whereNotNull('status_logs.completed_date')
            ->whereNull('status_logs.missed')
            ->count();

        $missed = DB::table('status_logs')
            ->join('habit_logs', 'status_logs.habit_log_id', '=', 'habit_logs.id')
            ->where('habit_logs.user_id', auth()->id())
            ->where('status_logs.missed', 1)
            ->count();

        $pending = DB::table('status_logs')
            ->join('habit_logs', 'status_logs.habit_log_id', '=', 'habit_logs.id')
            ->where('habit_logs.user_id', auth()->id())
            ->whereNull('status_logs.completed_date')
            ->whereNull('status_logs.missed')
            ->count();

        $weeklyRaw = DB::table('status_logs')
            ->join('habit_logs', 'status_logs.habit_log_id', '=', 'habit_logs.id')
            ->where('habit_logs.user_id', auth()->id())
            ->whereNotNull('status_logs.completed_date')
            ->whereNull('status_logs.missed')
            ->whereDate('status_logs.completed_date', '>=', now()->subDays(6))
            ->selectRaw('DAYNAME(status_logs.completed_date) as day, COUNT(*) as total')
            ->groupBy('day')
            ->get();
        $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        $weeklyData = collect($days)->map(function ($day) use ($weeklyRaw) {
            return optional($weeklyRaw->firstWhere('day', $day))->total ?? 0;
        })->values();
        return view('dashboard', compact(
            'streak',
            'mood',
            'notifications',
            'missed',
            'completed',
            'pending',
            'weeklyData'
        ));
    }
}
