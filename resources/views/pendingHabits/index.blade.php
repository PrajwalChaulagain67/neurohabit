<x-layouts::app :title="__('Pending Habits')">

    <div x-data="habitManager()" class="flex flex-col gap-6">

        <!-- HEADER -->
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-100">
                My Pending Habits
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
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="text-neutral-900 dark:text-neutral-100">
                    @forelse ($pendingHabits as $habit)
                        <tr class="border-t border-neutral-200 dark:border-neutral-700">

                            <td class="px-4 py-3">
                                <a href="{{ route('habits.show', $habit->habit_log->habit->id) }}">{{ $habit->habit_log->habit->title }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $habit->habit_log->habit->category }}</td>
                            <td class="px-4 py-3">{{ $habit->habit_log->habit->frequency }}</td>
                            <td class="px-4 py-3">{{ $habit->habit_log->habit->priority }}</td>

                            <td class="px-4 py-3 text-center space-x-2">

                                <form method="POST" action="{{ route('habits.pending.complete') }}" class="inline"
                                    @submit.prevent="confirmDelete($event)">
                                    @csrf
                                    <input type="hidden" name="id" value="{{$habit->id}}">
                                    <button type="submit"
                                        class="rounded bg-red-500 px-3 py-1 text-xs text-white">
                                        Completed Task
                                    </button>
                                </form>

                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-neutral-500 dark:text-neutral-400">
                                No habits is pending yet
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    <!-- ALPINE LOGIC -->
    <script>
        function habitManager() {
            return {
                confirmDelete(event) {
                    if (confirm('Are you sure you have completed this habit?')) {
                        event.target.submit();
                    }
                }
            }
        }
    </script>

</x-layouts::app>
