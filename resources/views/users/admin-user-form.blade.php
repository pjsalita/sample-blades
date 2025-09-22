<x-jet-form-section submit="submit">
    <x-slot name="title">
        @if(!!$user)
            Update Admin Details
        @else
            Admin Details
        @endif
    </x-slot>

    <x-slot name="description">
        @if(!!$user)
            Update the admin user details by filling out the form.
        @else
            Fill out the form to create a new admin.
        @endif
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="email" value="Email" />
            <x-jet-input id="email" type="text" class="block w-full mt-1" wire:model.defer="email" />
            <x-jet-input-error for="email" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="name" value="Name" />
            <x-jet-input id="name" type="text" class="block w-full mt-1" wire:model.defer="name" />
            <x-jet-input-error for="name" class="mt-2" />
        </div>

        @if(!$user)
            <div class="col-span-6 sm:col-span-4">
                <x-jet-label for="password" value="Password" />
                <x-jet-input id="password" type="password" class="block w-full mt-1" wire:model.defer="password" />
                <x-jet-input-error for="password" class="mt-2" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-jet-label for="password_confirmation" value="Confirm Password" />
                <x-jet-input id="password_confirmation" type="password" class="block w-full mt-1" wire:model.defer="password_confirmation" />
                <x-jet-input-error for="password_confirmation" class="mt-2" />
            </div>
        @endif

        <div class="col-span-6 sm:col-span-4">
            <label class="flex items-center">
                <x-jet-checkbox wire:model.defer="active" />
                <span class="ml-2 text-sm text-gray-600">Active</span>
            </label>
        </div>

    </x-slot>

    <x-slot name="actions">
        <x-jet-button href="{{ route('users.admins') }}" class="mx-2">
            Cancel
        </x-jet-button>
        <x-jet-button>
            {{ !!$user ? "Update" : "Create"}}
        </x-jet-button>
    </x-slot>
</x-jet-form-section>
