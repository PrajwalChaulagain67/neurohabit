<x-layouts::app :title="__('Notifications')">

    <div class="flex flex-col gap-6">

        <!-- HEADER -->
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-100">
                My Notifications
            </h1>
        </div>

        <!-- NOTIFICATION LIST -->
        <div class="bg-white dark:bg-neutral-900 shadow rounded-xl overflow-hidden">

            @forelse($notification_data as $notification)
                <div class="border-b border-neutral-200 dark:border-neutral-700">

                    <div
                        class="p-4 flex justify-between items-start
                        {{ is_null($notifications[$loop->index]->read_at) ? 'bg-blue-500 dark:bg-blue-900/30' : 'bg-white dark:bg-neutral-900' }}">

                        <div class="flex flex-col gap-1">
                            {{-- // dd($status_log, $status_log->habit_log, $status_log->habit_log->habit->scheduleHabits); --}}

                            <!-- Notification Title -->
                            <a href="{{ route('habits.show', $notification->habit_log->habit->id) }}" class="underline">
                                <p class="font-medium text-neutral-800 dark:text-neutral-100">
                                    {{ $notification->habit_log->habit->title ?? 'Habit Notification' }}
                                </p>
                            </a>
                            <!-- Notification Message -->
                            <p class="text-sm text-neutral-600 dark:text-neutral-400">
                                @foreach ($notification->habit_log->habit->scheduleHabits as $schedule_habit)
                                    @if ($notification->habit_log->schedule_habit_id == $schedule_habit->id)
                                        @if ($notification->missed == 1)
                                            {{ 'Your habit for time ' . $schedule_habit->time . ' has been missed.' }}
                                        @else
                                            {{ 'Your habit for time ' . $schedule_habit->time . ' has been started.' }}
                                        @endif
                                        @break
                                    @endif
                                @endforeach
                            </p>

                            <!-- Date -->
                            <p class="text-xs text-neutral-400 mt-1">
                                {{ $notification->created_at->format('Y-m-d H:i') }}
                            </p>
                        </div>
                        <!-- Mark as Read Button -->
                        @if (is_null($notifications[$loop->index]->read_at))
                            <form method="POST" action="{{ route('notifications.read') }}">
                                @csrf

                                <input type="hidden" name="id" value="{{ $notifications[$loop->index]->id }}">
                                <button type="submit"
                                    class="text-xs px-3 py-1 rounded-md bg-blue-600 text-white hover:bg-blue-700 transition">
                                    Mark as Read
                                </button>
                            </form>
                        @else
                            <span class="text-xs text-green-600 dark:text-green-400 font-medium">
                                Read
                            </span>
                        @endif

                    </div>
                </div>

            @empty

                <div class="p-6 text-center text-neutral-500 dark:text-neutral-400">
                    No notifications available.
                </div>

            @endforelse

        </div>
    </div>

</x-layouts::app>
