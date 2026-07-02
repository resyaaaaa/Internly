<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Supervisor Dashboard</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto grid grid-cols-3 gap-4">

        <div class="bg-white p-4 shadow rounded">
            Total Tasks: {{ $tasksCount ?? 0 }}
        </div>

        <div class="bg-white p-4 shadow rounded">
            Interns: {{ $internCount ?? 0 }}
        </div>

        <div class="bg-white p-4 shadow rounded">
            Pending Logbooks: {{ $pendingLogbooks ?? 0 }}
        </div>

    </div>
</x-app-layout>
