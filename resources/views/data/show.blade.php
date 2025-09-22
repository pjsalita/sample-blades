@section('title', "Consumer Data: {$user->account_number}")

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Consumer Data: {{$user->account_number}}
        </h2>
    </x-slot>

    <!-- Account Details -->
    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @include('data.account-details')
        </div>
    </div>

    <x-jet-section-border />

    <!-- Generate Sample Billing -->
    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <livewire:generate-billing-form :user="$user" />
        </div>
    </div>

    <x-jet-section-border />

    <!-- Billing Records Table -->
    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg">
                <div class="p-4">
                    <h2 class="text-xl font-semibold leading-tight text-center text-gray-800">
                        Billing Records
                    </h2>
                    <livewire:data-billings-table :data-consumer-id="$user->id"/>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
