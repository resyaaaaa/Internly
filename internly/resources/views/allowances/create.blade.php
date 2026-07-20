<x-app-layout>
    <div class="max-w-xl mx-auto mt-12 p-6">

        <h2 class="app-title text-2xl mb-6">
            Create Allowance
        </h2>

        <div class="glass-card p-6">

            <form action="{{ route('allowances.store') }}" method="POST">
                @csrf

                {{-- Intern Selection --}}
                <div class="mb-4">
                    <label for="intern_id" class="block mb-1 text-sm font-medium text-muted">
                        Intern Name
                    </label>
                    <select id="intern_id" name="intern_id" class="w-full" required>
                        @foreach ($interns as $intern)
                            <option value="{{ $intern->id }}" {{ old('intern_id') == $intern->id ? 'selected' : '' }}>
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
                    <input type="number" id="amount" name="amount" step="0.01" value="{{ old('amount') }}"
                        class="w-full" required>
                    @error('amount')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Month --}}
                <div class="mb-4">
                    <label for="month" class="block mb-1 text-sm font-medium text-muted">
                        Month
                    </label>
                    <input type="text" id="month" name="month" value="{{ old('month') }}" class="w-full"
                        required>
                    @error('month')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Type --}}
                <div class="mb-4">
                    <label for="type" class="block mb-1 text-sm font-medium text-muted">
                        Type
                    </label>
                    <select name="type" class="w-full" required>
                        <option value="" disabled selected>Select Type</option>
                        <option>Transportation</option>
                        <option>Performance</option>
                        <option>Miscellaneous</option>
                    </select>
                    @error('month')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>


                {{-- Status --}}
                <div class="mb-4">
                    <label for="status" class="block mb-1 text-sm font-medium text-muted">
                        Status
                    </label>
                    <select id="status" name="status" class="w-full" required>
                        <option value="" disabled selected>Select Status</option>
                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>
                        <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>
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
                    <textarea id="remarks" name="remarks" rows="4" class="w-full">{{ old('remarks') }}</textarea>
                    @error('remarks')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="flex justify-between items-center">
                    <a href="{{ route('allowances.index') }}" class="text-sm text-muted hover:underline">
                        Cancel
                    </a>
                    <button type="submit" class="btn-secondary px-6 py-2 font-medium">
                        Save
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
