<x-jet-form-section submit="submit">
    <x-slot name="title">
        Generate Sample Billing
    </x-slot>

    <x-slot name="description">
        Generate sample billing for a user for the latest month to send notification to their reminder app if they are logged in. FOR DEMO PURPOSES ONLY.
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="total_amount_due" value="Total Amount Due (₱)" />
            <x-jet-input id="total_amount_due" type="text" class="block w-full mt-1" wire:model.defer="total_amount_due" autocomplete="off" />
            <x-jet-input-error for="total_amount_due" class="mt-2" />
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-jet-button>
            Generate
        </x-jet-button>
    </x-slot>
</x-jet-form-section>
