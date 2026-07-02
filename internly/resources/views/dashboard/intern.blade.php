<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Intern Dashboard</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto grid grid-cols-4 gap-4">

        <div class="bg-white p-4 rounded shadow">
            Tasks: {{ $totalTasks }}
        </div>

        <div class="bg-white p-4 rounded shadow">
            Completed: {{ $completedTasks }}
        </div>

        <div class="bg-white p-4 rounded shadow">
            Logbooks: {{ $submittedLogbooks }}
        </div>

        <div class="bg-white p-4 rounded shadow">
            Allowance: RM {{ $allowance->amount ?? 0 }}
        </div>

    </div>
</x-app-layout>
