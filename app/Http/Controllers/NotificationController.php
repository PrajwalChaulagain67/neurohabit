<?php

namespace App\Http\Controllers;

use App\Models\ScheduleHabit;
use App\Models\StatusLog;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $notifications = $user->notifications()->latest()->get();

        $notification_data = collect([]);

        foreach ($notifications as $notification) {
            $status_log = StatusLog::findOrFail($notification->data['status_log_id']);
            // dd($status_log, $status_log->habit_log, $status_log->habit_log->habit->scheduleHabits);
            $notification_data->push($status_log);
        }

        return view('notification.index', compact('notifications','notification_data'));
    }

    public function markAsRead(Request $request)
    {
        $user = auth()->user();
        $notification = $user->notifications()->find($request->id);
        $notification->markAsRead();

        return back()->with('success', 'Notification marked as read');
    }
}
