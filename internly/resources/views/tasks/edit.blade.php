<x-app-layout>
    <div class="max-w-xl mx-auto mt-12 px-6">
        <h2 class="app-title text-2xl mb-6">
            Edit Task
        </h2>

        <div class="glass-card p-6">
            <form method="POST" action="{{ route('tasks.update', $task) }}">
                @csrf
                @method('PUT')

                <!-- Choose Intern from intern_id -->
                <div class="mb-4">
                    <label for="intern_id" class="block mb-1 text-sm font-medium text-muted">
                        Intern Name (Assign task to)
                    </label>
                    <select name="intern_id" id="intern_id"
                        class="w-full border p-2 rounded-lg dark:glass-bg dark:glass-border" required>
                        <option value="" disabled>Select Intern</option>
                        @foreach ($interns as $intern)
                            <option value="{{ $intern->id }}"
                                {{ old('intern_id', $task->intern_id) == $intern->id ? 'selected' : '' }}>
                                {{ $intern->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('intern_id')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Title -->
                <div class="mb-4">
                    <label class="block mb-1 text-sm font-medium text-muted">Title</label>
                    <input type="text" name="title" value="{{ old('title', $task->title) }}" class="w-full border p-2 rounded-lg" placeholder="e.g. Conduct UAT for project A" required>
                    @error('title')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label class="block mb-1 text-sm font-medium text-muted">Description</label>
                    <textarea name="description" class="w-full border p-2 rounded-lg" rows="3" placeholder="e.g. Conduct testing, Prepare Test report..">{{ old('description', $task->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Priority -->
                <div class="mb-4">
                    <label class="block mb-1 text-sm font-medium text-muted">Priority</label>
                    <select name="priority" class="w-full border p-2 rounded-lg" required>
                        <option value="" disabled>Select Priority/Urgency</option>
                        <option value="low" {{ old('priority', $task->priority) === 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('priority', $task->priority) === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('priority', $task->priority) === 'high' ? 'selected' : '' }}>High</option>
                    </select>
                    @error('priority')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status (Required by TaskController@update) -->
                <div class="mb-4">
                    <label class="block mb-1 text-sm font-medium text-muted">Status</label>
                    <select name="status" class="w-full border p-2 rounded-lg" required>
                        <option value="pending" {{ old('status', $task->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="ongoing" {{ old('status', $task->status) === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                        <option value="completed" {{ old('status', $task->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Start Date -->
                <div class="mb-4">
                    <label class="block mb-1 text-sm font-medium text-muted">Start Date</label>
                    <input type="date" name="start_date"
                        value="{{ old('start_date', $task->start_date ? \Carbon\Carbon::parse($task->start_date)->format('Y-m-d') : '') }}"
                        class="w-full border p-2 rounded-lg">
                    @error('start_date')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deadline -->
                <div class="mb-4">
                    <label class="block mb-1 text-sm font-medium text-muted">Deadline</label>
                    <input type="date" name="deadline"
                        value="{{ old('deadline', $task->deadline ? \Carbon\Carbon::parse($task->deadline)->format('Y-m-d') : '') }}"
                        class="w-full border p-2 rounded-lg">
                    @error('deadline')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Action -->
                <div class="flex justify-between items-center mt-6">
                    <a href="{{ route('tasks.index') }}" class="text-sm text-muted hover:underline">Cancel</a>
                    <button type="submit" class="btn-secondary px-6 py-2 font-medium">Update Task</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
