<x-app-layout>

    <div class="max-w-6xl mx-auto mt-10 px-6">

        <h2 class="app-title text-2xl mb-6">
            Hi! {{ auth()->user()->name ?? 'Guest' }}
        </h2>

        {{-- Top row --}}
        <div class="grid grid-cols-1 md:grid--cols-2 gap-6 mb-10">
            <div class="space-y-4">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

                    {{-- Totat Tasks --}}
                    <div class="glass-card p-4">
                        <p class="text-sm text-muted">Total Task Assigned</p>
                        <p class="text-2xl font-semibold text-[color:var(--pear)]">
                            {{ $totalTasks }}
                        </p>
                    </div>


                    {{-- Total Interns --}}
                    <div class="glass-card p-4">
                        <p class="text-sm text-muted">Total Interns</p>
                        <p class="text-2xl font-semibold text-[color:var(--pear)]">
                            {{ $totalInterns }}
                        </p>
                    </div>

                    {{-- Total Pending Logbooks to be Reviewed --}}
                    <div class="glass-card p-4">
                        <p class="text-sm text-muted">Pending Logbook Review</p>
                        <p class="text-2xl font-semibold text-[color:var(--pear)]">
                            {{ $pendingLogbooks }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Intern Table --}}
            <div class="glass-card p-6 mt-6 overflow-x-auto">

                <h3 class="text-lg font-semibold mb-4">
                    Intern Management Table
                </h3>

                <table class="w-full text-left text-sm text-muted">
                    <thead class="bg-white/40 backdrop-blur-md">
                        <tr class="text-gray-700 uppercase tracking-wide">
                            <th class="p-4">Intern Name</th>
                            <th class="p-4">Course</th>
                            <th class="p-4">Latest Completed Task</th>
                            <th class="p-4">Latest Pending Task</th>
                            <th class="p-4">Latest Logbook Submission</th>
                            <th class="p-4">Allowance per Month</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($interns as $intern)
                            <tr class="border-t border-black/10 hover:bg-white/30 transition">
                                <td class="p-4">{{ $intern->name }}</td>
                                <td class="p-4">{{ $intern->profile?->course ?? 'N/A' }}</td>
                                <td class="p-4">{{ $intern->latestCompletedTask?->title ?? 'None' }}</td>
                                <td class="p-4">{{ $intern->latestPendingTask?->title ?? 'None' }}</td>
                                <td class="p-4">
                                    {{ $intern->latestLogbook ? \Carbon\Carbon::parse($intern->latestLogbook->created_at)->format('d M Y') : 'None' }}
                                </td>
                                <td class="p-4 font-semibold">
                                    RM {{ number_format($intern->allowance ?? 0, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-500 italic">
                                    No interns found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Pagination --}}
                <div class="mt-4 flex justify-center space-x-4">
                    {{-- Previous Page --}}
                    @if ($interns->onFirstPage() === false)
                        <a href="{{ $interns->previousPageUrl() }}"
                            class="w-10 h-10 flex items-center justify-center rounded-full bg-white/30 backdrop-blur-md border border-[color:var(--pear)] text-[color:var(--pear)] hover:bg-[color:var(--pear)] hover:text-white transition">
                            &laquo;
                        </a>
                    @endif

                    {{-- Next Page --}}
                    @if ($interns->hasMorePages())
                        <a href="{{ $interns->nextPageUrl() }}"
                            class="w-10 h-10 flex items-center justify-center rounded-full bg-white/30 backdrop-blur-md border border-[color:var(--indigo)] text-[color:var(--indigo)] hover:bg-[color:var(--indigo)] hover:text-white transition">
                            &raquo;
                        </a>
                    @endif
                </div>

            </div>


        </div>
    </div>
    </div>
</x-app-layout>
