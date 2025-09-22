@section('title', !empty($schedule) ? "Update Schedule: {$schedule->title}" : "Create Schedule")

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            @if(!empty($schedule))
                Update Schedule: {{ $schedule->title }}
            @else
                Create Schedule
            @endif
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <livewire:schedule-form :schedule="$schedule" />
        </div>
    </div>
</x-app-layout>
