@section('title', !empty($announcement) ? "Update Announcement: {$announcement->title}" : "Create Announcement")

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            @if(!empty($announcement))
                Update Announcement: {{ $announcement->title }}
            @else
                Create Announcement
            @endif
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <livewire:announcement-form :announcement="$announcement" />
        </div>
    </div>
</x-app-layout>
