<x-app-layout>
    <div class="max-w-6xl mx-auto mt-10 px-6">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <h2 class="app-title text-3xl">
                Logbook
            </h2>

            <a href="{{ route('logbooks.create') }}" class="btn-secondary px-5 py-2 font-semibold">
                + New Upload
            </a>
        </div>

        {{-- Success message --}}
        @if (session('success'))
            <div class="glass-soft mb-4 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Logbooks Table --}}
        <div class="glass-card overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-white/40 backdrop-blur-md">
                    <tr class="text-gray-700 uppercase tracking-wide">
                        <th class="p-4">Intern Name</th>
                        <th class="p-4">Week</th>
                        <th class="p-4">Title</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Submitted At</th>
                        <th class="p-4">Reviewed At</th>
                        @if (auth()->user()->role === 'intern')
                            <th class="p-4 text-center">Action</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($logbooks as $logbook)
                        <tr class="border-t border-black/10 hover:bg-white/30 transition">
                            <td class="p-4 font-medium">
                                {{ $logbook->intern->name ?? 'Unknown' }}
                            </td>

                            <td class="p-4 font-semibold text-[color:var(--pear)]">
                                {{ $logbook->week_number }}
                            </td>

                            <td class="p-4">
                                {{ $logbook->title }}
                            </td>

                            <td class="p-4 font-semibold text-[color:var(--pear)]">
                                {{ $logbook->status }}
                            </td>
                            <td class="p-4">
                                {{ $logbook->submitted_at }}
                            </td>
                            <td class="p-4">
                                {{ $logbook->reviewed_at }}
                            </td>

                            @if (auth()->user()->role === 'intern')
                                <td class="p-4 text-center space-x-4">
                                    <a href="{{ route('logbooks.edit', $logbook) }}"
                                        class="text-[color:var(--indigo)] font-medium hover:underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('logbooks.destroy', $logbook) }}" method="POST"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" onclick="return confirm('Delete this submission?')"
                                            class="text-red-600 font-medium hover:underline">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'supervisor' ? 7 : 6 }}" class="p-6 text-center text-gray-500 italic">
                                No submission made yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{-- Pagination --}}
        <div class="mt-4 flex justify-center space-x-4">
            {{-- Previous Page --}}
            @if ($logbooks->onFirstPage() === false)
                <a href="{{ $logbooks->previousPageUrl() }}"
                    class="w-10 h-10 flex items-center justify-center rounded-full bg-white/30 backdrop-blur-md border border-[color:var(--pear)] text-[color:var(--pear)] hover:bg-[color:var(--pear)] hover:text-white transition">
                    &laquo;
                </a>
            @endif

            {{-- Next Page --}}
            @if ($logbooks->hasMorePages())
                <a href="{{ $logbooks->nextPageUrl() }}"
                    class="w-10 h-10 flex items-center justify-center rounded-full bg-white/30 backdrop-blur-md border border-[color:var(--indigo)] text-[color:var(--indigo)] hover:bg-[color:var(--indigo)] hover:text-white transition">
                    &raquo;
                </a>
            @endif
        </div>

    </div>
</x-app-layout>
