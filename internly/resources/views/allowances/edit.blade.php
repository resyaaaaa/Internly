<x-app-layout>
    <div class="max-w-xl mx-auto mt-12 p-6">

        <h2 class="app-title text-2xl mb-6">
            Edit Allowance
        </h2>

        <div class="glass-card p-6">

            <form action="{{ route('allowances.update', $allowance) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Intern --}}
                <div class="mb-4">
                    <label for="intern_id" class="block mb-1 text-sm font-medium text-muted">
                        Intern
                    </label>

                    <select
                        id="intern_id"
                        name="intern_id"
                        class="w-full rounded-lg border-gray-300"
                        required
                    >
                        <option value="">Select Intern</option>

                        @foreach ($interns as $intern)
                            <option
                                value="{{ $intern->id }}"
                                {{ old('intern_id', $allowance->intern_id) == $intern->id ? 'selected' : '' }}
                            >
                                {{ $intern->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('intern_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Amount --}}
                <div class="mb-4">
                    <label for="amount" class="block mb-1 text-sm font-medium text-muted">
                        Amount (RM)
                    </label>

                    <input
                        type="number"
                        id="amount"
                        name="amount"
                        step="0.01"
                        value="{{ old('amount', $allowance->amount) }}"
                        class="w-full rounded-lg border-gray-300"
                        required
                    >

                    @error('amount')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{--  Month --}}
                <div class="mb-4">
                    <label for="month" class="block mb-1 text-sm font-medium text-muted">
                        Month
                    </label>

                    <input
                        type="month"
                        id="month"
                        name="month"
                        value="{{ old('month', $allowance->month) }}"
                        class="w-full rounded-lg border-gray-300"
                        required
                    >

                    @error('month')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="mb-4">
                    <label for="status" class="block mb-1 text-sm font-medium text-muted">
                        Status
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="w-full rounded-lg border-gray-300"
                        required
                    >
                        <option
                            value="pending"
                            {{ old('status', $allowance->status) == 'pending' ? 'selected' : '' }}
                        >
                            Pending
                        </option>

                        <option
                            value="paid"
                            {{ old('status', $allowance->status) == 'paid' ? 'selected' : '' }}
                        >
                            Paid
                        </option>
                    </select>

                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remarks --}}
                <div class="mb-6">
                    <label for="remarks" class="block mb-1 text-sm font-medium text-muted">
                        Remarks
                    </label>

                    <textarea
                        id="remarks"
                        name="remarks"
                        rows="4"
                        class="w-full rounded-lg border-gray-300"
                    >{{ old('remarks', $allowance->remarks) }}</textarea>

                    @error('remarks')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-between items-center">

                    <a
                        href="{{ route('allowances.index') }}"
                        class="text-sm text-gray-600 hover:underline"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="btn-secondary px-6 py-2 font-medium"
                    >
                        Update Allowance
                    </button>

                </div>

            </form>

        </div>

    </div>
</x-app-layout>
