<x-layouts::app :title="__('Dashboard')">

    <div class="flex flex-col gap-6">

        <!-- TOP STATS -->
        <div class="grid md:grid-cols-3 gap-6">

            <!-- STREAK CARD -->
            <div class="rounded-2xl bg-white dark:bg-neutral-900 shadow p-6 flex flex-col justify-between">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Current Streak</h3>
                    <p class="text-4xl font-bold mt-2">{{ $streak }} days</p>
                </div>
                <div class="mt-4 text-lg font-semibold">
                    Mood: <span>{{ $mood }}</span>
                </div>
            </div>

            <!-- PIE CHART -->
            <div class="rounded-2xl bg-white dark:bg-neutral-900 shadow p-6">
                <h3 class="text-sm font-medium mb-4 text-gray-500 dark:text-gray-400">
                    Task Overview
                </h3>
                <canvas id="pieChart"></canvas>
            </div>

            <!-- NOTIFICATIONS -->
            <div class="rounded-2xl bg-white dark:bg-neutral-900 shadow p-6">
                <h3 class="text-sm font-medium mb-4 text-gray-500 dark:text-gray-400">
                    Recent Notifications
                </h3>

                <div class="space-y-3 max-h-64 overflow-y-auto">
                    @forelse($notifications as $notification)
                        <div class="p-3 rounded-xl bg-gray-50 dark:bg-neutral-800 text-sm">
                            {{ $notification->data['message'] ?? 'Habit Reminder' }}
                            <div class="text-xs text-gray-400 mt-1">
                                {{ $notification->created_at->diffForHumans() }}
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-400">No notifications</p>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- BAR CHART -->
        <div class="rounded-2xl bg-white dark:bg-neutral-900 shadow p-6">
            <h3 class="text-sm font-medium mb-4 text-gray-500 dark:text-gray-400">
                Weekly Performance
            </h3>
            <canvas id="barChart"></canvas>
        </div>

    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // PIE CHART
        new Chart(document.getElementById('pieChart'), {
            type: 'pie',
            data: {
                labels: ['Completed', 'Pending', 'Missed'],
                datasets: [{
                    data: [{{ $completed }}, {{ $pending }}, {{ $missed }}],
                    backgroundColor: [
                        '#22c55e', // green
                        '#facc15', // yellow
                        '#ef4444' // red
                    ],
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // BAR CHART
        new Chart(document.getElementById('barChart'), {
            type: 'bar',
            data: {
                labels: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                datasets: [{
                    label: 'Completed Habits',
                    data: @json($weeklyData),
                    backgroundColor: '#3b82f6'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

</x-layouts::app>
