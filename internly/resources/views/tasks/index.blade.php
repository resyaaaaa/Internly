<x-app-layout>
    <div class="max-w-6xl mx-auto mt-10 px-6">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <h2 class="app-title text-3xl">
                Tasks
            </h2>

            <a href="{{ route('tasks.create') }}"
               class="btn-secondary px-5 py-2 font-semibold">
                + New Task
            </a>
        </div>

        {{-- Success message --}}
        @if(session('success'))
            <div class="glass-soft mb-4 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tasks Table --}}
        <div class="glass-card overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-white/40 backdrop-blur-md">
                    <tr class="text-gray-700 uppercase tracking-wide">
                        <th class="p-4">Intern Name</th>
                        <th class="p-4">Title</th>
                        <th class="p-4">Description</th>
                        <th class="p-4">Priority</th>
                        <th class="p-4">Start Date</th>
                        <th class="p-4">Deadline</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($tasks as $task)
                        <tr class="border-t border-black/10 hover:bg-white/30 transition">
                            <td class="p-4 font-medium">
                                {{ $task->intern->name ?? 'Unknown' }}
                            </td>

                            <td class="p-4 font-semibold text-[color:var(--pear)]">
                                {{ $task->title}}
                            </td>

                            <td class="p-4">
                                {{ $task->description }}
                            </td>
                            <td class="p-4 font-semibold text-[color:var(--pear)]">
                                {{ ($task->priority) }}
                            </td>
                            <td class="p-4">
                                {{ $task->start_date }}
                            </td>
                            <td class="p-4">
                                {{ $task->deadline }}
                            </td>
                            <td class="p-4 font-semibold text-[color:var(--pear)]">
                                {{ ($task->status) }}
                            </td>


                            <td class="p-4 text-center space-x-4">
                                <a href="{{ route('tasks.edit', $task) }}"
                                   class="text-[color:var(--indigo)] font-medium hover:underline">
                                    Edit
                                </a>

                                <form action="{{ route('tasks.destroy', $task) }}"
                                      method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('Delete this task?')"
                                            class="text-red-600 font-medium hover:underline">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4"
                                class="p-6 text-center text-gray-500 italic">
                                No tasks added yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{-- Pagination --}}
            <div class="mt-4 flex justify-center space-x-4">
                {{-- Previous Page --}}
                @if ($tasks->onFirstPage() === false)
                    <a href="{{ $tasks->previousPageUrl() }}"
                        class="w-10 h-10 flex items-center justify-center rounded-full bg-white/30 backdrop-blur-md border border-[color:var(--pear)] text-[color:var(--pear)] hover:bg-[color:var(--pear)] hover:text-white transition">
                        &laquo;
                    </a>
                @endif

                {{-- Next Page --}}
                @if ($tasks->hasMorePages())
                    <a href="{{ $tasks->nextPageUrl() }}"
                        class="w-10 h-10 flex items-center justify-center rounded-full bg-white/30 backdrop-blur-md border border-[color:var(--indigo)] text-[color:var(--indigo)] hover:bg-[color:var(--indigo)] hover:text-white transition">
                        &raquo;
                    </a>
                @endif
            </div>

    </div>
</x-app-layout>
