<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Logbook Details
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                <!-- Info -->
                <div class="mb-6">

                    <p class="text-gray-600">
                        <strong>Intern:</strong>
                        {{ $logbook->intern->name ?? 'N/A' }}
                    </p>

                    <p class="text-gray-600 mt-2">
                        <strong>Week:</strong>
                        Week {{ $logbook->week_number }}
                    </p>

                    <p class="text-gray-600 mt-2">
                        <strong>Status:</strong>
                        {{ ucfirst($logbook->status) }}
                    </p>

                    <p class="text-gray-600 mt-2">
                        <strong>Submitted:</strong>
                        {{ $logbook->created_at->format('d M Y') }}
                    </p>

                </div>

                <!-- File -->
                <div class="mb-6">
                    <a href="{{ Storage::url($logbook->file_path) }}"
                       target="_blank"
                       class="text-blue-600 hover:underline">
                        Download Original Logbook
                    </a>
                </div>

                <!-- Supervisor Review Form -->
                <form method="POST"
                      action="{{ route('logbooks.update', $logbook->id) }}"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="mb-4">

                        <label class="block text-sm font-medium text-gray-700">
                            Status
                        </label>

                        <select name="status"
                                class="mt-1 w-full border-gray-300 rounded">

                            <option value="submitted" {{ $logbook->status == 'submitted' ? 'selected' : '' }}>
                                Submitted
                            </option>

                            <option value="reviewed" {{ $logbook->status == 'reviewed' ? 'selected' : '' }}>
                                Reviewed
                            </option>

                            <option value="approved" {{ $logbook->status == 'approved' ? 'selected' : '' }}>
                                Approved
                            </option>

                            <option value="rejected" {{ $logbook->status == 'rejected' ? 'selected' : '' }}>
                                Rejected
                            </option>

                        </select>

                    </div>

                    <div class="mb-4">

                        <label class="block text-sm font-medium text-gray-700">
                            Remarks
                        </label>

                        <textarea name="remarks"
                                  class="mt-1 w-full border-gray-300 rounded"
                                  rows="4">{{ $logbook->remarks }}</textarea>

                    </div>

                    <div class="mb-4">

                        <label class="block text-sm font-medium text-gray-700">
                            Upload Reviewed File (optional)
                        </label>

                        <input type="file"
                               name="supervisor_file"
                               class="mt-1 w-full">

                    </div>

                    <button class="bg-blue-600 text-white px-4 py-2 rounded">
                        Update Logbook
                    </button>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>
