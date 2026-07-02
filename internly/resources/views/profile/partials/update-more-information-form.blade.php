<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('More Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update your account's profile information") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="phone" :value="__('Phone Number')" />
            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $profile->phone)"
                required autofocus autocomplete="phone" />
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>
        <div>
            <x-input-label for="address" :value="__('Address')" />
            <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" :value="old('address', $profile->address)"
                required autofocus autocomplete="address" />
            <x-input-error class="mt-2" :messages="$errors->get('address')" />
        </div>
        <div>
            <x-input-label for="course" :value="__('course')" />
            <x-text-input id="course" name="course" type="text" class="mt-1 block w-full" :value="old('course', $profile->course)"
                required autofocus autocomplete="course" />
            <x-input-error class="mt-2" :messages="$errors->get('course')" />
        </div>
        <div>
            <x-input-label for="job_scope" :value="__('job_scope')" />
            <x-text-input id="job_scope" name="job_scope" type="text" class="mt-1 block w-full" :value="old('job_scope', $profile->job_scope)"
                required autofocus autocomplete="job_scope" />
            <x-input-error class="mt-2" :messages="$errors->get('job_scope')" />
        </div>
        <div>
            <x-input-label for="profile_photo" :value="__('profile_photo')" />
            <x-text-input id="profile_photo" name="profile_photo" type="text" class="mt-1 block w-full"
                :value="old('profile_photo', $profile->profile_photo)" required autofocus autocomplete="profile_photo" />
            <x-input-error class="mt-2" :messages="$errors->get('profile_photo')" />
        </div>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-gray-400">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
