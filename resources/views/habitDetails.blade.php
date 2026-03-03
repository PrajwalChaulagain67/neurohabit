<x-layouts::app :title="__('Habits Details')">

    <div class="flex flex-col gap-6">

        <!-- HEADER -->
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-100">
                Habit Details
            </h1>
        </div>

        <!-- NOTIFICATION LIST -->
        <div class="bg-white dark:bg-neutral-900 shadow rounded-xl overflow-hidden">


            <div class="border-b border-neutral-200 dark:border-neutral-700">

                <div class="p-4 flex justify-between items-start bg-white dark:bg-neutral-900">

                    <div class="flex flex-col gap-1">
                        {{-- // dd($status_log, $status_log->habit_log, $status_log->habit_log->habit->scheduleHabits); --}}

                        <!-- Notification Title -->
                        <p class="font-medium text-neutral-800 dark:text-neutral-100">
                            Title :- {{ $habit->title }}
                            <br>
                            Category :- {{ $habit->category }}
                            <br>
                            Frequency :- {{ $habit->frequency }}
                            <br>
                            Priority :- {{ $habit->priority }}
                            <br>
                            Difficulty :- {{ $habit->difficulty }}
                        </p>

                        <!-- Notification Message -->
                        <br>
                        <p class="font-medium text-neutral-800 dark:text-neutral-100">
                            List Of The Habit That Has Been Scheduled
                        </p>
                        <br>

                        @foreach ($habit->scheduleHabits as $schedule_habit)
                            <div class="border-b border-black-500">
                                <p class="text-sm text-neutral-600 dark:text-neutral-400">
                                    @if ($schedule_habit->days == null && $schedule_habit->months == null)
                                        Frequency :- Daily
                                    @endif
                                </p>
                                <!-- Date -->
                                <p class="text-xs text-neutral-400 mt-1">
                                    Time :- {{ $schedule_habit->time }}
                                </p>
                                <br>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-layouts::app>
