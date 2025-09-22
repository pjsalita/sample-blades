@section('title', "{$userType} Users")

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ $userType }} Users
        </h2>
        @if (Str::lower($userType) === 'admin')
            <a href="{{ route('users.admins.create') }}" class="inline-flex items-center px-2 py-1 text-xs font-semibold tracking-widest text-white uppercase transition bg-gray-800 border border-transparent rounded-md hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z" />
                </svg>
                Create admin
            </a>
        @endif
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg">
                <nav class="flex flex-col tabs sm:flex-row">
                    @foreach ($tabs as $tab)
                        <a href="{{ $tab->link }}" class="block px-6 py-4 tab hover:text-blue-500 focus:outline-none  {{ $tab->active ? 'text-blue-500 border-b-2 border-blue-500 active' : 'ext-gray-600' }}">
                            {{ $tab->name }}
                        </a>
                    @endforeach
                </nav>

                <div class="p-4">
                    @if (Str::lower($userType) === 'admin')
                        <livewire:admin-users-table />
                    @else
                        <livewire:consumer-users-table />
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
