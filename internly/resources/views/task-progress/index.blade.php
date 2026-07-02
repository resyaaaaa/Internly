<x-app-layout>
    <div class="max-w-6xl mx-auto mt-10 px-6">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <h2 class="app-title text-3xl">
                Task progress
            </h2>

            @if (auth()->user()->role === 'intern')
                <a href="{{ route('task-progress.create') }}" class="btn-secondary px-5 py-2 font-semibold">
                    + New Progress
                </a>
            @endif
        </div>

        {{-- Success message --}}
        @if (session('success'))
            <div class="glass-soft mb-4 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Task Progress Table --}}
        <div class="glass-card overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-white/40 backdrop-blur-md">
                    <tr class="text-gray-700 uppercase tracking-wide">
                        <th class="p-4">Task Name</th>
                        <th class="p-4">Progress</th>
                        <th class="p-4">Remarks</th>
                        <th class="p-4">Attachment</th>
                        <th class="p-4">Progress Date</th>
                        @if (auth()->user()->role === 'intern')
                            <th class="p-4 text-center">Action</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($taskprogresses as $taskprogress)
                        <tr class="border-t border-black/10 hover:bg-white/30 transition">
                            <td class="p-4 font-medium">
                                {{ $taskprogress->task->title ?? 'Unknown' }}
                            </td>

                            <td class="p-4 font-semibold text-[color:var(--pear)]">
                                {{ $taskprogress->progress_percentage }}%
                            </td>

                            <td class="p-4">
                                {{ $taskprogress->remarks }}
                            </td>
                            <td class="p-4">
                                @if ($taskProgress->attachment)
                                    <a href="{{ Storage::url($taskProgress->attachment) }}"
                                        class="text-blue-600 hover:underline" target="_blank">
                                        View File
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="p-4">
                                {{ $taskprogress->date->format('d M Y') }}
                            </td>


                            @if (auth()->user()->role === 'intern')
                                <td class="p-4 text-center space-x-4">
                                    <a href="{{ route('feedback.show', $taskprogress->task) }}"
                                        class="text-[color:var(--indigo)] font-medium hover:underline">
                                        View Feedback
                                    </a>
                                    <a href="{{ route('task-progress.edit', $taskprogress) }}"
                                        class="text-[color:var(--indigo)] font-medium hover:underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('task-progress.destroy', $taskprogress) }}" method="POST"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" onclick="return confirm('Delete this progress?')"
                                            class="text-red-600 font-medium hover:underline">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'intern' ? 6 : 5 }}"
                                class="p-6 text-center text-gray-500 italic">
                                No progress made yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{-- Pagination --}}
        <div class="mt-4 flex justify-center space-x-4">
            {{-- Previous Page --}}
            @if ($taskprogresses->onFirstPage() === false)
                <a href="{{ $taskprogresses->previousPageUrl() }}"
                    class="w-10 h-10 flex items-center justify-center rounded-full bg-white/30 backdrop-blur-md border border-[color:var(--pear)] text-[color:var(--pear)] hover:bg-[color:var(--pear)] hover:text-white transition">
                    &laquo;
                </a>
            @endif

            {{-- Next Page --}}
            @if ($taskprogresses->hasMorePages())
                <a href="{{ $taskprogresses->nextPageUrl() }}"
                    class="w-10 h-10 flex items-center justify-center rounded-full bg-white/30 backdrop-blur-md border border-[color:var(--indigo)] text-[color:var(--indigo)] hover:bg-[color:var(--indigo)] hover:text-white transition">
                    &raquo;
                </a>
            @endif
        </div>

    </div>
</x-app-layout>
