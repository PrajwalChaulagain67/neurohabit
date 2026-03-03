<x-layouts::app :title="__('Habits')">

    <div x-data="habitManager()" class="flex flex-col gap-6">

        <!-- HEADER -->
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-100">
                My Habits
            </h1>

            <button @click="createHabit()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Create Habit
            </button>
        </div>

        <!-- TABLE -->
        <div class="rounded-xl border border-neutral-300 dark:border-neutral-700 bg-white dark:bg-neutral-900">
            <table class="w-full text-sm">

                <thead class="bg-neutral-100 dark:bg-neutral-800">
                    <tr class="text-neutral-800 dark:text-neutral-200">
                        <th class="px-4 py-3 text-left">Title</th>
                        <th class="px-4 py-3 text-left">Category</th>
                        <th class="px-4 py-3 text-left">Frequency</th>
                        <th class="px-4 py-3 text-left">Priority</th>
                        <th class="px-4 py-3 text-left">Difficulty</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="text-neutral-900 dark:text-neutral-100">
                    @forelse ($habits as $habit)
                        <tr class="border-t border-neutral-200 dark:border-neutral-700">
                            <td class="px-4 py-3">{{ $habit->title }}</td>
                            <td class="px-4 py-3">{{ $habit->category }}</td>
                            <td class="px-4 py-3">{{ $habit->frequency }}</td>
                            <td class="px-4 py-3">{{ $habit->priority }}</td>
                            <td class="px-4 py-3">{{ $habit->difficulty }}</td>

                            <td class="px-4 py-3 text-center space-x-2">

                                <!-- EDIT -->
                                <button
                                    @click="editHabit({
                                        id: {{ $habit->id }},
                                        title: '{{ $habit->title }}',
                                        category: '{{ $habit->category }}',
                                        frequency: '{{ $habit->frequency }}',
                                        priority: '{{ $habit->priority }}',
                                        difficulty: '{{ $habit->difficulty }}'
                                    })"
                                    class="rounded bg-yellow-500 px-3 py-1 text-xs text-white hover:bg-yellow-600">
                                    Edit
                                </button>

                                <!-- DELETE -->
                                <form method="POST" action="{{ route('habits.destroy', $habit) }}" class="inline"
                                    @submit.prevent="confirmDelete($event)">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="rounded bg-red-500 px-3 py-1 text-xs text-white hover:bg-red-600">
                                        Delete
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-neutral-500 dark:text-neutral-400">
                                No habits created yet
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <!-- MODAL -->
        <div x-show="open" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div @click.outside="open = false" class="w-full max-w-lg rounded-xl bg-white dark:bg-neutral-900 p-6">

                <h2 class="mb-4 text-lg font-semibold text-neutral-900 dark:text-neutral-100"
                    x-text="isEdit ? 'Edit Habit' : 'Create Habit'">
                </h2>

                <form :action="isEdit ? `/habits/${form.id}` : '{{ route('habits.store') }}'" method="POST">
                    @csrf
                    <template x-if="isEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="space-y-4">

                        <input type="text" name="title" x-model="form.title" placeholder="Habit title"
                            class="w-full rounded-lg border border-neutral-300 dark:border-neutral-600
                                   bg-white dark:bg-neutral-800
                                   text-neutral-900 dark:text-neutral-100
                                   px-3 py-2"
                            required>

                        <select name="category" x-model="form.category"
                            class="w-full rounded-lg border border-neutral-300 dark:border-neutral-600
                                   bg-white dark:bg-neutral-800
                                   text-neutral-900 dark:text-neutral-100 px-3 py-2"
                            required>
                            <option value="">Select category</option>
                            <option value="health">Health</option>
                            <option value="study">Study</option>
                            <option value="fitness">Fitness</option>
                        </select>

                        <select name="frequency" x-model="form.frequency"
                            class="w-full rounded-lg border border-neutral-300 dark:border-neutral-600
                                   bg-white dark:bg-neutral-800
                                   text-neutral-900 dark:text-neutral-100 px-3 py-2"
                            required>
                            <option value="">Select frequency</option>
                            <option value="daily">Daily</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                        </select>

                        <select name="priority" x-model="form.priority"
                            class="w-full rounded-lg border border-neutral-300 dark:border-neutral-600
                                   bg-white dark:bg-neutral-800
                                   text-neutral-900 dark:text-neutral-100 px-3 py-2"
                            required>
                            <option value="">Select priority</option>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>

                        <select name="difficulty" x-model="form.difficulty"
                            class="w-full rounded-lg border border-neutral-300 dark:border-neutral-600
                                   bg-white dark:bg-neutral-800
                                   text-neutral-900 dark:text-neutral-100 px-3 py-2"
                            required>
                            <option value="">Select difficulty</option>
                            <option value="easy">Easy</option>
                            <option value="medium">Medium</option>
                            <option value="hard">Hard</option>
                        </select>

                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" @click="open = false"
                            class="rounded-lg border border-neutral-300 dark:border-neutral-600
                                   px-4 py-2 text-neutral-700 dark:text-neutral-300">
                            Cancel
                        </button>

                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg"
                            x-text="isEdit ? 'Update Habit' : 'Save Habit'">
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>

    <!-- ALPINE LOGIC -->
    <script>
        function habitManager() {
            return {
                open: false,
                isEdit: false,
                form: {
                    id: null,
                    title: '',
                    category: '',
                    frequency: '',
                    priority: '',
                    difficulty: ''
                },

                createHabit() {
                    this.isEdit = false;
                    this.form = {
                        id: null,
                        title: '',
                        category: '',
                        frequency: '',
                        priority: '',
                        difficulty: ''
                    };
                    this.open = true;
                },

                editHabit(habit) {
                    this.isEdit = true;
                    this.form = habit;
                    this.open = true;
                },

                confirmDelete(event) {
                    if (confirm('Are you sure you want to delete this habit?')) {
                        event.target.submit();
                    }
                }
            }
        }
    </script>

</x-layouts::app>
