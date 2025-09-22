@section('title', 'Update Profile')

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Profile
        </h2>
    </x-slot>

    <div>
        <div class="py-10 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <!-- Profile Information -->
            @livewire('profile.update-profile-information-form')

            <x-jet-section-border />

            <!-- Update Password -->
            <div class="mt-10 sm:mt-0">
                @livewire('profile.update-password-form')
            </div>
        </div>
    </div>
</x-app-layout>
