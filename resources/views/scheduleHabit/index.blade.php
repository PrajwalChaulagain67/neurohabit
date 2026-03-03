<x-layouts::app :title="__('Schedule Habits')">

    <div x-data="habitManager()" class="flex flex-col gap-6">

        <!-- HEADER -->
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-100">
                My Schedule Habits
            </h1>

            <button @click="createHabit()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Create Schedule Habit
            </button>
        </div>

        <!-- TABLE -->
        <div class="rounded-xl border border-neutral-300 dark:border-neutral-700 bg-white dark:bg-neutral-900">
            <table class="w-full text-sm">
                <thead class="bg-neutral-100 dark:bg-neutral-800">
                    <tr>
                        <th class="px-4 py-3 text-left">Habit</th>
                        <th class="px-4 py-3 text-left">Days</th>
                        <th class="px-4 py-3 text-left">Time</th>
                        <th class="px-4 py-3 text-left">Months</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($scheduleHabits as $habit)
                        <tr class="border-t border-neutral-200 dark:border-neutral-700">
                            <td class="px-4 py-3">{{ $habit->habit->title }}</td>
                            @if ($habit->days == null && $habit->months == null)
                                <td class="px-4 py-3">{{ 'Daily' }}</td>
                            @else
                                <td class="px-4 py-3">{{ $habit->days ?? '-' }}</td>
                            @endif
                            <td class="px-4 py-3">{{ $habit->time }}</td>
                            <td class="px-4 py-3">{{ $habit->months ?? '-' }}</td>


                            <td class="px-4 py-3 text-center space-x-2">

                                <!-- EDIT -->
                                <button
                                    @click="editHabit({
                                    id: {{ $habit->id }},
                                    habit_id: {{ $habit->habit_id }},
                                    frequency: '{{ $habit->frequency }}',
                                    days: '{{ $habit->days ?? '' }}',
                                    months: '{{ $habit->months ?? '' }}',
                                    time: '{{ $habit->time }}'
                                })"
                                    class="rounded bg-yellow-500 px-3 py-1 text-xs text-white hover:bg-yellow-600">
                                    Edit
                                </button>

                                <!-- DELETE -->
                                <form method="POST" action="{{ route('habits.schedule.destroy', $habit) }}"
                                    class="inline" @submit.prevent="confirmDelete($event)">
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
                                No habits scheduled yet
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
                    x-text="isEdit ? 'Edit Schedule Habit' : 'Create Schedule Habit'">
                </h2>

                <form :action="isEdit ? `/schedule-habits/${form.id}` : '{{ route('habits.schedule.store') }}'"
                    method="POST">
                    @csrf
                    <template x-if="isEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="space-y-4">

                        <!-- HABIT SELECT -->
                        <select name="habit_id" x-model="form.habit_id" x-ref="habitSelect" @change="setFrequency()"
                            class="w-full rounded-lg border border-neutral-300 dark:border-neutral-600
                               bg-white dark:bg-neutral-800
                               text-neutral-900 dark:text-neutral-100 px-3 py-2"
                            required>
                            <option value="">Select Habit</option>
                            @foreach ($habits as $habit)
                                <option value="{{ $habit->id }}" data-frequency="{{ $habit->frequency }}">
                                    {{ $habit->title }}
                                </option>
                            @endforeach
                        </select>

                        <!-- FREQUENCY (READONLY) -->
                        <input type="text" name="frequency" x-model="form.frequency" placeholder="Frequency" readonly
                            class="w-full rounded-lg border border-neutral-300 dark:border-neutral-600
                               bg-neutral-100 dark:bg-neutral-800
                               text-neutral-900 dark:text-neutral-100 px-3 py-2 cursor-not-allowed">

                        <!-- TIME INPUT -->
                        <input type="time" name="time" x-model="form.time"
                            class="w-full rounded-lg border border-neutral-300 dark:border-neutral-600
                               bg-white dark:bg-neutral-800
                               text-neutral-900 dark:text-neutral-100 px-3 py-2"
                            required>

                        <!-- WEEKLY CHECKBOXES -->
                        <div x-show="form.frequency === 'weekly'" class="grid grid-cols-3 gap-2">
                            <template x-for="day in weekDays" :key="day">
                                <label class="flex items-center space-x-2">
                                    <input type="checkbox" :value="day" x-model="form.days" name="days[]">
                                    <span x-text="day"></span>
                                </label>
                            </template>
                        </div>

                        <!-- MONTHLY CHECKBOXES -->
                        <div x-show="form.frequency === 'monthly'" class="grid grid-cols-3 gap-2">
                            <template x-for="month in monthsList" :key="month">
                                <label class="flex items-center space-x-2">
                                    <input type="checkbox" :value="month" x-model="form.months" name="months[]">
                                    <span x-text="month"></span>
                                </label>
                            </template>
                        </div>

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

    <script>
        function habitManager() {
            return {
                open: false,
                isEdit: false,

                weekDays: ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                monthsList: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September',
                    'October', 'November', 'December'
                ],

                form: {
                    id: null,
                    habit_id: '',
                    frequency: '',
                    days: [],
                    months: [],
                    time: ''
                },

                createHabit() {
                    this.isEdit = false;
                    this.form = {
                        id: null,
                        habit_id: '',
                        frequency: '',
                        days: [],
                        months: [],
                        time: ''
                    };
                    this.open = true;
                },

                editHabit(habit) {
                    this.isEdit = true;

                    this.form.id = habit.id;
                    this.form.habit_id = habit.habit_id;
                    this.form.time = habit.time;

                    // Use $nextTick to ensure DOM updates before setting frequency
                    this.$nextTick(() => {
                        let select = this.$refs.habitSelect;
                        let option = select.querySelector(`option[value="${habit.habit_id}"]`);
                        if (option) {
                            this.form.frequency = option.dataset.frequency || habit.frequency;
                        }

                        // Set days if available
                        this.form.days = habit.days && habit.days.trim().length ? habit.days.split(',').map(d => d
                            .trim()) : [];

                        // Set months if available
                        this.form.months = habit.months && habit.months.trim().length ? habit.months.split(',').map(
                            m => m.trim()) : [];
                    });

                    this.open = true;
                },

                setFrequency() {
                    let select = this.$refs.habitSelect;
                    let selected = select.options[select.selectedIndex];
                    if (!selected) return;

                    this.form.frequency = selected.dataset.frequency || '';

                    if (!this.isEdit) {
                        this.form.days = [];
                        this.form.months = [];
                    }
                },

                confirmDelete(event) {
                    if (confirm('Are you sure you want to delete this schedule habit?')) {
                        event.target.submit();
                    }
                }
            }
        }
    </script>

</x-layouts::app>
