<x-jet-form-section submit="">
    <x-slot name="title">
        Account Details
    </x-slot>

    <x-slot name="description">
        PELCO1 and Reminder App Account Details for consumer account number: {{ $user->account_number }}
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6">
            <p><strong>PELCO1 Account Details:</strong></p>
            <div class="mb-6 ml-6">
                <p><strong>Account Number:</strong> {{ $user->account_number }}</p>
                <p><strong>Account Name:</strong> {{ $user->full_name }}</p>
                <p><strong>Account Address:</strong> {{ $user->full_address }}, Pampanga</p>
                <p><strong>Account Type:</strong> {{ ucfirst($user->account_type) }}</p>
            </div>

            @if ($user->consumerAccount)
                <p><strong>Reminder App Account Details:</strong></p>
                <div class="mb-6 ml-6">
                    <p><strong>Registered Account Number:</strong> {{ $user->consumerAccount->account_number }}</p>
                    <p><strong>Registered Mobile Number:</strong> {{ $user->consumerAccount->mobile_number }}</p>
                    <div class="flex">
                        <p><strong>Mobile Verified:</strong></p>
                        @if($user->consumerAccount->mobile_verified)
                            <svg class="w-5 h-5 ml-2 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        @else
                            <svg class="w-5 h-5 ml-2 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                            </svg>
                        @endif
                    </div>
                    <div class="flex">
                        <p><strong>Status:</strong></p>
                        @if($user->consumerAccount->active)
                            <svg class="w-5 h-5 ml-2 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        @else
                            <svg class="w-5 h-5 ml-2 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                            </svg>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-jet-button href="{{ url()->previous() !== url()->current() ? url()->previous() : route('users.consumers') }}">
            Back
        </x-jet-button>
    </x-slot>
</x-jet-form-section>
