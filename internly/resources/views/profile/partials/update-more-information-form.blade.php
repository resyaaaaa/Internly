<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('More Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update your account's profile information and avatar.") }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <!-- PROFILE PHOTO CARD & PREVIEW -->
        <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-700">
            <x-input-label for="profile_photo" :value="__('Profile Photo')" class="mb-3 font-semibold" />

            <div class="flex items-center gap-6">
                <div class="relative shrink-0">
                    @if ($user->profile?->profile_photo)
                        <img src="{{ asset('storage/' . $user->profile->profile_photo) }}"
                             alt="Profile Photo"
                             class="h-40 w-40 rounded-full object-cover border-2 border-indigo-500 shadow-sm" />
                    @else
                        <!-- Fallback Avatar using User's Initial -->
                        <div class="h-40 w-40 rounded-full bg-indigo-600 text-white flex items-center justify-center text-2xl font-bold shadow-sm">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                </div>

                <!-- Upload Input -->
                <div class="grow">
                    <input id="profile_photo"
                           name="profile_photo"
                           type="file"
                           accept="image/*"
                           class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-white dark:text-gray-400 focus:outline-none dark:bg-gray-800 dark:border-gray-600 dark:placeholder-gray-400" />
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        PNG, JPG or WEBP (Max: 2MB).
                    </p>
                    <x-input-error class="mt-2" :messages="$errors->get('profile_photo')" />
                </div>
            </div>
        </div>

        <!-- PHONE -->
        <div>
            <x-input-label for="phone" :value="__('Phone Number')" />
            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full"
                :value="old('phone', $user->profile?->phone)" required autofocus autocomplete="phone" />
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        <!-- ADDRESS -->
        <div>
            <x-input-label for="address" :value="__('Address')" />
            <x-text-input id="address" name="address" type="text" class="mt-1 block w-full"
                :value="old('address', $user->profile?->address)" required autocomplete="address" />
            <x-input-error class="mt-2" :messages="$errors->get('address')" />
        </div>

        <!-- COURSE -->
        <div>
            <x-input-label for="course" :value="__('Course')" />
            <x-text-input id="course" name="course" type="text" class="mt-1 block w-full"
                :value="old('course', $user->profile?->course)" required autocomplete="course" />
            <x-input-error class="mt-2" :messages="$errors->get('course')" />
        </div>

        <!-- JOB SCOPE -->
        <div>
            <x-input-label for="job_scope" :value="__('Job Scope')" />
            <x-text-input id="job_scope" name="job_scope" type="text" class="mt-1 block w-full"
                :value="old('job_scope', $user->profile?->job_scope)" required autocomplete="job_scope" />
            <x-input-error class="mt-2" :messages="$errors->get('job_scope')" />
        </div>

        <!-- SUBMIT BUTTON -->
        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-gray-400">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
