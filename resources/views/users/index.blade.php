<x-layouts::app :title="__('Users')">

    <div x-data="habitManager()" class="flex flex-col gap-6">

        <!-- HEADER -->
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-semibold text-neutral-900 dark:text-neutral-100">
                Users List
            </h1>

            <button @click="createHabit()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Create User
            </button>
        </div>

        <!-- TABLE -->
        <div class="rounded-xl border border-neutral-300 dark:border-neutral-700 bg-white dark:bg-neutral-900">
            <table class="w-full text-sm">

                <thead class="bg-neutral-100 dark:bg-neutral-800">
                    <tr class="text-neutral-800 dark:text-neutral-200">
                        <th class="px-4 py-3 text-left">Name</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">Role</th>
                        <th class="px-4 py-3 text-left">Created At</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="text-neutral-900 dark:text-neutral-100">
                    @forelse ($users as $user)
                        <tr class="border-t border-neutral-200 dark:border-neutral-700">
                            <td class="px-4 py-3">{{ $user->name }}</td>
                            <td class="px-4 py-3">{{ $user->email }}</td>
                            <td class="px-4 py-3">{{ $user->role }}</td>
                            <td class="px-4 py-3">{{ $user->created_at->diffForHumans() }}</td>

                            <td class="px-4 py-3 text-center space-x-2">

                                @if (auth()->id() != $user->id)
                                    <!-- EDIT -->
                                    <button
                                        @click="editHabit({
                                        id: {{ $user->id }},
                                        name: '{{ $user->name }}',
                                        email: '{{ $user->email }}',
                                        role: '{{ $user->role }}',
                                    })"
                                        class="rounded bg-yellow-500 px-3 py-1 text-xs text-white hover:bg-yellow-600">
                                        Edit
                                    </button>

                                    <!-- DELETE -->
                                    <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline"
                                        @submit.prevent="confirmDelete($event)">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="rounded bg-red-500 px-3 py-1 text-xs text-white hover:bg-red-600">
                                            Delete
                                        </button>
                                    </form>
                                @endif


                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-neutral-500 dark:text-neutral-400">
                                No Users created yet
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
                    x-text="isEdit ? 'Edit User' : 'Create User'">
                </h2>

                <form :action="isEdit ? `/users/${form.id}` : '{{ route('users.store') }}'" method="POST">
                    @csrf
                    <template x-if="isEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="space-y-4">

                        <input type="text" name="name" x-model="form.name" placeholder="Name"
                            class="w-full rounded-lg border border-neutral-300 dark:border-neutral-600
                                   bg-white dark:bg-neutral-800
                                   text-neutral-900 dark:text-neutral-100
                                   px-3 py-2"
                            required>

                        <input type="email" name="email" x-model="form.email" placeholder="Email"
                            class="w-full rounded-lg border border-neutral-300 dark:border-neutral-600
                                   bg-white dark:bg-neutral-800
                                   text-neutral-900 dark:text-neutral-100
                                   px-3 py-2"
                            required>


                        <template x-if="!isEdit">
                            <input type="password" name="password" x-model="form.password" placeholder="Enter password"
                                class="w-full rounded-lg border border-neutral-300 dark:border-neutral-600
                                   bg-white dark:bg-neutral-800
                                   text-neutral-900 dark:text-neutral-100
                                   px-3 py-2"
                                required>
                        </template>

                        <template x-if="!isEdit">
                            <input type="password" name="password_confirmation" x-model="form.password_confirmation"
                                placeholder="Re-enter password"
                                class="w-full rounded-lg border border-neutral-300 dark:border-neutral-600
                                   bg-white dark:bg-neutral-800
                                   text-neutral-900 dark:text-neutral-100
                                   px-3 py-2"
                                required>
                        </template>


                        <select name="role" x-model="form.role"
                            class="w-full rounded-lg border border-neutral-300 dark:border-neutral-600
                                   bg-white dark:bg-neutral-800
                                   text-neutral-900 dark:text-neutral-100 px-3 py-2"
                            required>
                            <option value="">Select Role</option>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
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
                            x-text="isEdit ? 'Update User' : 'Save User'">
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
                    name: '',
                    email: '',
                    password: '',
                    password_confirmation: '',
                    role: ''
                },

                createHabit() {
                    this.isEdit = false;
                    this.form = {
                        id: null,
                        name: '',
                        email: '',
                        role: '',
                        password: '',
                        password_confirmation: '',

                    };
                    this.open = true;
                },

                editHabit(habit) {
                    this.isEdit = true;
                    this.form = habit;
                    this.open = true;
                },

                confirmDelete(event) {
                    if (confirm('Are you sure you want to delete this user?')) {
                        event.target.submit();
                    }
                }
            }
        }
    </script>

</x-layouts::app>
