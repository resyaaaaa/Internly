<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Create Task</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto bg-white p-6 rounded shadow">

        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf

            <label class="block">Title</label>
            <input type="text" name="title" class="w-full border p-2 rounded">

            <label class="block mt-3">Description</label>
            <textarea name="description" class="w-full border p-2 rounded"></textarea>

            <label class="block mt-3">Priority</label>
            <select name="priority" class="w-full border p-2 rounded">
                <option>low</option>
                <option>medium</option>
                <option>high</option>
            </select>

            <label class="block mt-3">Deadline</label>
            <input type="date" name="deadline" class="w-full border p-2 rounded">

            <button class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">
                Save Task
            </button>

        </form>

    </div>
</x-app-layout>
