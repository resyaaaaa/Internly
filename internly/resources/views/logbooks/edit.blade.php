<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Edit Logbook Submission</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto bg-white p-6 rounded shadow">
        <form method="POST" action="{{ route('logbooks.update', $logbook->id) }}">
            @csrf
            @method('PUT')

            <label class="block">Week No.</label>
            <input type="text" name="week number" value="{{ old( $logbook->week_number ) }}" class="w-full border p-2 rounded">

            <label class="block mt-3">Title</label>
            <input type="text" name="title" value="{{ old( $logbook->title ) }}" class="w-full border p-2 rounded">

            <label class="block mt-3">File Path</label>
            <input type="file" name="file path" value="{{ $logbook->file_path}}" class="w-full border p-2 rounded">

            <label class="block mt-3">Remarks</label>
            <textarea name="remarks" class="w-full border p-2 rounded">
                {{ old($logbook->remarks)}}
            </textarea>

            <button class="mt-4 btn-primary px-4 py-2 rounded">Submit Logbook</button>
        </form>
    </div>
</x-app-layout>
