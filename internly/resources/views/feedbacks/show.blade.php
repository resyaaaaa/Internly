<x-app-layout>
    <div class="max-w-3xl mx-auto mt-10 px-6">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <h2 class="app-title text-3xl">
                Feedback Details
            </h2>

            <a href="{{ route('feedbacks.index') }}"
               class="text-[color:var(--indigo)] hover:underline">
                ← Back
            </a>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="glass-soft mb-4 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Feedback Card --}}
        <div class="glass-card p-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-semibold text-gray-500 mb-1">
                        Task Name
                    </label>

                    <p class="text-lg">
                        {{ $feedback->task->title ?? 'Unknown Task' }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-500 mb-1">
                        Rating
                    </label>

                    <p class="text-lg font-semibold text-[color:var(--pear)]">
                        {{ $feedback->rating }}/5
                    </p>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-500 mb-1">
                        Comment
                    </label>

                    <div class="bg-gray-50 rounded-lg p-4 border">
                        {{ $feedback->comment }}
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-500 mb-1">
                        Supervisor
                    </label>

                    <p>
                        {{ $feedback->supervisor->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-500 mb-1">
                        Created At
                    </label>

                    <p>
                        {{ $feedback->created_at->format('d M Y, h:i A') }}
                    </p>
                </div>

            </div>

            @if(auth()->user()->role === 'supervisor')
                <div class="flex justify-end gap-4 mt-8">

                    <a href="{{ route('feedbacks.edit', $feedback) }}"
                       class="btn-secondary px-5 py-2">
                        Edit
                    </a>

                    <form action="{{ route('feedbacks.destroy', $feedback) }}"
                          method="POST">
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            onclick="return confirm('Delete this feedback?')"
                            class="px-5 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700">
                            Delete
                        </button>
                    </form>

                </div>
            @endif

        </div>

    </div>
</x-app-layout>
