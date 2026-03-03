<x-layouts::app :title="__('Habits')">

    <div class="flex flex-col gap-6">

        <!-- HEADER -->
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-100">
                My Completed Habits
            </h1>

        </div>

        <!-- TABLE -->
        <div class="rounded-xl border border-neutral-300 dark:border-neutral-700 bg-white dark:bg-neutral-900">
            <table class="w-full text-sm">

                <thead class="bg-neutral-100 dark:bg-neutral-800">
                    <tr class="text-neutral-800 dark:text-neutral-200">
                        <th class="px-4 py-3 text-left">Habit</th>
                        <th class="px-4 py-3 text-left">Category</th>
                        <th class="px-4 py-3 text-left">Frequency</th>
                        <th class="px-4 py-3 text-left">Priority</th>
                        <th class="px-4 py-3 text-left">Completd Date</th>
                        <th class="px-4 py-3 text-left">Completd Time</th>
                    </tr>
                </thead>

                <tbody class="text-neutral-900 dark:text-neutral-100">
                    @forelse ($habits as $habit)
                        <tr class="border-t border-neutral-200 dark:border-neutral-700">
                            <td class="px-4 py-3">
                                <a href="{{ route('habits.show', $habit->habit_log->habit->id) }}">{{ $habit->habit_log->habit->title }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $habit->habit_log->habit->category }}</td>
                            <td class="px-4 py-3">{{ $habit->habit_log->habit->frequency }}</td>
                            <td class="px-4 py-3">{{ $habit->habit_log->habit->priority }}</td>
                            <td class="px-4 py-3">{{ $habit->completed_date->format('Y-m-d') }}</td>
                            <td class="px-4 py-3">{{ $habit->updated_at->format('H:i') }}</td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-neutral-500 dark:text-neutral-400">
                                No habits completed yet
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
</x-layouts::app>
