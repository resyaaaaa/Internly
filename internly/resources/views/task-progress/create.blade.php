<x-app-layout>
    <div class="max-w-xl mx-auto mt-12 px-6">
        <h2 class="app-title text-2xl mb-6">
            Add Task Progress
        </h2>
        <div class="glass-card p-6">
            <form action="{{ route('task-progress.store') }}" method="POST">
                @csrf

                <!--Choose Task Name from task_id-->
                <div class="mb-4">
                    <label for="task_id" class="block mb-1 text-sm font-medium text-muted">
                        Task
                    </label>
                    <select name="task_id" id="task_id" class="w-full border p-2 rounded-lg dark:glass-bg dark:glass-border" required>
                        <option value="" disabled selected> Select a task</option>
                        @foreach($tasks as $task)
                            <option value="{{ $task->id }}" {{ old('task_id') == $task->id ? 'selected' : '' }}>
                                {{  $task->title }} (Deadline: {{ \Carbon\Carbon::parse($task->deadline)->format(' d M Y') }})
                            </option>
                        @endforeach
                    </select>

                    @error('task_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!--Progress Percentage-->
                <div class="mb-4">
                    <label class="block mb-1 text-sm font-medium text-muted">
                        Progress Percentage (%)
                    </label>
                    <input type="number" name="progress_percentage" class="w-full" placeholder="e.g. 70" required>
                </div>

                <!--Remarks-->
                <div class="mb-4">
                    <label class="block mb-1 text-sm font-medium text-muted">
                        Remarks
                    </label>
                    <input type="text" name="remarks" class="w-full"
                        placeholder="e.g. Debugging code may take longer than expected">
                </div>

                <!--Attachment-->
                <div class="mb-4">
                    <label for="attachment" class="block mb-1 text-sm font-medium text-muted">
                        Attachment (Screenshot)
                    </label>

                    <input type="file" id="attachment" name="attachment" accept="image/*"
                        class="block w-full text-sm text-gray-900 border-gray-300 rounded-lg cursor-pointer dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400"> Upload a screenshot (PNG, JPG, WEBP). Max
                        size: 2MB</p>
                    @error('attachment')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!--Date-->
                <div class="mb-4">
                    <label class="block mb-1 text-sm font-medium text-muted">
                        Date
                    </label>
                    <input type="date" name="date" class="w-full">
                </div>

                <!--Action-->
                <div class="flex justify-between items-center">
                    <a href="{{ route('task-progress.index') }}" class="text-sm text-muted hover:underline">Cancel</a>
                    <button type="submit" class="btn-secondary px-6 py-2 font-medium">Save Progress</button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
