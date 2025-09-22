<x-livewire-tables::table.cell>
    {{ $row->billing_reference }}
</x-livewire-tables::table.cell>

<x-livewire-tables::table.cell>
    {{ date('M Y', strtotime($row->billing_date)) }}
</x-livewire-tables::table.cell>

<x-livewire-tables::table.cell>
    {{ $row->billing_period }}
</x-livewire-tables::table.cell>

<x-livewire-tables::table.cell>
    @peso($row->total_amount_due)
</x-livewire-tables::table.cell>

<x-livewire-tables::table.cell>
    @peso($row->current_charges)
</x-livewire-tables::table.cell>

<x-livewire-tables::table.cell>
    {{ ucfirst($row->status) }}
</x-livewire-tables::table.cell>

<x-livewire-tables::table.cell>
    {{ date('M d, Y', strtotime($row->due_date)) }}
</x-livewire-tables::table.cell>

<x-livewire-tables::table.cell>
    {{ date('M d, Y', strtotime($row->disconnection_date)) }}
</x-livewire-tables::table.cell>

<x-livewire-tables::table.cell>
    <div class="flex">
        @if(!$row->is_paid)
            <button wire:click="paid({{ $row->id }})" title="Paid">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-400 hover:text-green-500" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
            </button>
            <button @if(env('ENABLE_DELETE_CONFIRMATION')) onClick="confirm('Are you sure you want to delete this record?') || event.stopImmediatePropagation()" @endif wire:click="delete({{ $row->id }})" title="Delete">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600 hover:text-red-500" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
            </button>
        @else
            <span>-</span>
        @endif
    </div>
</x-livewire-tables::table.cell>
