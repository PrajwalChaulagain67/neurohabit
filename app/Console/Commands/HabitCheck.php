<?php

namespace App\Console\Commands;

use App\Mail\HabitActivityMail;
use App\Models\HabitLog;
use App\Models\ScheduleHabit;
use App\Models\StatusLog;
use App\Models\User;
use App\Notifications\HabitActivityNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class HabitCheck extends Command
{
    protected $signature = 'app:habit-check';
    protected $description = 'Run minute-based habit logic';

    public function handle()
    {
        try {

            $this->info('Cron job started at: ' . now());

            $now = Carbon::now(config('app.timezone'));
            $today = $now->toDateString();
            $currentDay = $now->format('l');
            $currentMonth = $now->format('F');

            /*
            | MISSED DETECTION (GLOBAL CHECK)
            | Check ALL incomplete logs older than 24 hours
            */

            $expiredLogs = StatusLog::whereNull('completed_date')
                ->whereNull('missed')
                ->whereColumn('created_at', '=', 'updated_at')
                ->where('created_at', '<=', $now->copy()->subHours(24))
                ->get();

            foreach ($expiredLogs as $log) {

                $log->update([
                    'missed' => 1
                ]);

                $this->warn("Marked missed for StatusLog ID {$log->id}");
            }

            /*
            | NORMAL SCHEDULE + NOTIFICATION LOGIC
            */

            $users = User::all();

            foreach ($users as $user) {

                $scheduleHabits = ScheduleHabit::where('user_id', $user->id)->get();

                foreach ($scheduleHabits as $scheduleHabit) {

                    try {

                        $habitLog = HabitLog::where('user_id', $user->id)
                            ->where('habit_id', $scheduleHabit->habit_id)
                            ->where('schedule_habit_id', $scheduleHabit->id)
                            ->first();

                        if (!$habitLog) {
                            continue;
                        }

                        $scheduledDateTime = Carbon::parse($today . ' ' . $scheduleHabit->time);

                        if (!$now->greaterThanOrEqualTo($scheduledDateTime)) {
                            continue;
                        }

                        $shouldRun = false;

                        // MONTHLY
                        if (empty($scheduleHabit->days) && !empty($scheduleHabit->months)) {

                            $months = array_map('trim', explode(',', $scheduleHabit->months));

                            if (in_array($currentMonth, $months)) {
                                $shouldRun = true;
                            }
                        }

                        // WEEKLY
                        elseif (empty($scheduleHabit->months) && !empty($scheduleHabit->days)) {

                            $days = array_map('trim', explode(',', $scheduleHabit->days));

                            if (in_array($currentDay, $days)) {
                                $shouldRun = true;
                            }
                        }

                        // DAILY
                        elseif (empty($scheduleHabit->days) && empty($scheduleHabit->months)) {
                            $shouldRun = true;
                        }

                        if (!$shouldRun) {
                            continue;
                        }

                        /*
                         Create today's status log if not exists
                        */

                        $statusLog = StatusLog::where('habit_log_id', $habitLog->id)
                            ->whereDate('created_at', $today)
                            ->first();

                        if (!$statusLog) {

                            $statusLog = StatusLog::create([
                                'habit_log_id' => $habitLog->id,
                                'status' => 0,
                                'has_notify' => 0,
                            ]);
                        }

                        /*
                        | Notification Logic
                        */

                        if (
                            $statusLog->has_notify == 0 &&
                            is_null($statusLog->completed_date) &&
                            is_null($statusLog->missed)
                        ) {

                            $statusLog->update([
                                'status' => 1,
                                'has_notify' => 1,
                            ]);

                            $user->notify(new HabitActivityNotification($statusLog));

                            Mail::to($user->email)
                                ->send(new HabitActivityMail($statusLog));
                        }
                    } catch (\Exception $innerException) {

                        $this->error("Error in ScheduleHabit ID {$scheduleHabit->id}: "
                            . $innerException->getMessage());
                    }
                }
            }

            $this->info('Cron job finished successfully.');
            return Command::SUCCESS;
        } catch (\Exception $e) {

            $this->error("Fatal Error: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
