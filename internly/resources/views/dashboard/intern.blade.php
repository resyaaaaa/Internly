<x-app-layout>
    <div class="max-w-6xl mx-auto mt-10 px-6">

        <h2 class="app-title text-2xl mb-6">
            Hi! {{ auth()->user()->name }}
        </h2>

        {{-- Top row --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">

            {{-- Left --}}
            <div class="space-y-4">

                <div class="glass-card p-5">
                    <p class="text-sm text-muted">Total Task Given</p>
                    <p class="text-2xl font-semibold text-[color:var(--pear)]">
                        {{ $totalTasks }}
                    </p>
                </div>

                <div class="glass-card p-5">
                    <p class="text-sm text-muted">Completed Task</p>
                    <p class="text-2xl font-semibold text-[color:var(--pear)]">
                        {{ $completedTasks }}
                    </p>
                </div>

            </div>

            {{-- Right --}}
            <div class="glass-card p-5 space-y-3">
                <p class="text-sm text-muted">Notice & Reminder</p>

                <p class="text-lg">
                    Allowance: {{ $allowanceNotice ?? 0 }}
                </p>

                <p class="text-lg">
                    Reviewed Logbooks: {{ $reviewedLogbooks ?? 0 }}
                </p>
            </div>

        </div>

        {{-- Task Table --}}
        <div class="glass-card p-6 mt-6 overflow-x-auto">

            <h3 class="text-lg font-semibold mb-4">
                Task Lists
            </h3>

            <table class="w-full text-left text-sm">
                <thead class="bg-white/40 backdrop-blur-md">
                    <tr class="text-gray-700 uppercase tracking-wide">
                        <th class="p-4">Task</th>
                        <th class="p-4">Priority</th>
                        <th class="p-4">Start Date</th>
                        <th class="p-4">Deadline</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($tasks as $task)
                        <tr class="border-t border-black/10 hover:bg-white/30 transition">

                            <td class="p-4">{{ $task->title ?? 'Unknown' }}</td>
                            <td class="p-4">{{ $task->priority }}</td>

                            <td class="p-4">
                                {{ $task->start_date ? \Carbon\Carbon::parse($task->start_date)->format('d M Y') : '-' }}
                            </td>

                            <td class="p-4">
                                {{ $task->deadline ? \Carbon\Carbon::parse($task->deadline)->format('d M Y') : '-' }}
                            </td>

                            <td class="p-4">{{ $task->status }}</td>

                            <td class="p-4">
                                <a href="{{ route('feedbacks.show', $task->id) }}"
                                   class="text-[color:var(--indigo)] font-medium hover:underline">
                                    View Feedback
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-muted italic">
                                No tasks recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            <div class="mt-4 flex justify-center space-x-4">
                @if ($tasks->onFirstPage() === false)
                    <a href="{{ $tasks->previousPageUrl() }}"
                       class="w-10 h-10 flex items-center justify-center rounded-full bg-white/30">
                        &laquo;
                    </a>
                @endif

                @if ($tasks->hasMorePages())
                    <a href="{{ $tasks->nextPageUrl() }}"
                       class="w-10 h-10 flex items-center justify-center rounded-full bg-white/30">
                        &raquo;
                    </a>
                @endif
            </div>

        </div>

        {{-- Chart --}}
        <div class="glass-card p-6 mt-6">
            <canvas id="allowanceChart" height="120"></canvas>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('allowanceChart').getContext('2d');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($monthlyAllowance->keys()) !!},
                datasets: [{
                    label: 'Allowance (RM)',
                    data: {!! json_encode($monthlyAllowance->values()) !!},
                    borderColor: '#A88AED',
                    backgroundColor: 'rgba(168,138,237,0.25)',
                    tension: 0.35,
                    fill: true
                }]
            }
        });
    </script>
</x-app-layout>
