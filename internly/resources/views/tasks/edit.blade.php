<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Edit Task</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto bg-white p-6 rounded shadow">

        <form method="POST" action="{{ route('tasks.update', $task->id) }}">
            @csrf
            @method('PUT')

            <label class="block">Title</label>
            <input type="text" name="title"
                   value="{{ $task->title }}"
                   class="w-full border p-2 rounded">

            <label class="block mt-3">Description</label>
            <textarea name="description"
                      class="w-full border p-2 rounded">{{ $task->description }}</textarea>

            <label class="block mt-3">Priority</label>
            <select name="priority" class="w-full border p-2 rounded">
                <option value="low" {{ $task->priority == 'low' ? 'selected' : '' }}>Low</option>
                <option value="medium" {{ $task->priority == 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="high" {{ $task->priority == 'high' ? 'selected' : '' }}>High</option>
            </select>

            <label class="block mt-3">Deadline</label>
            <input type="date"
                   name="deadline"
                   value="{{ $task->deadline }}"
                   class="w-full border p-2 rounded">

            <button class="mt-4 bg-green-600 text-white px-4 py-2 rounded">
                Update Task
            </button>

        </form>

    </div>
</x-app-layout>
