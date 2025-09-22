<x-livewire-tables::table.cell>
    {{ $row->id }}
</x-livewire-tables::table.cell>

<x-livewire-tables::table.cell>
    {{ Str::limit($row->title, 30) }}
</x-livewire-tables::table.cell>

<x-livewire-tables::table.cell>
    {{ Str::limit($row->description, 30) }}
</x-livewire-tables::table.cell>

<x-livewire-tables::table.cell>
    {{ date('M d, Y h:iA', strtotime($row->start_date)) }}
</x-livewire-tables::table.cell>

<x-livewire-tables::table.cell>
    {{ date('M d, Y h:iA', strtotime($row->end_date)) }}
</x-livewire-tables::table.cell>

<x-livewire-tables::table.cell>
    <div class="flex">
        <a href="{{ route("schedules.edit", $row->id) }}" title="Edit">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600 hover:text-blue-500" viewBox="0 0 20 20" fill="currentColor">
                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
            </svg>
        </a>
        <button @if(env('ENABLE_DELETE_CONFIRMATION')) onClick="confirm('Are you sure you want to delete this record?') || event.stopImmediatePropagation()" @endif wire:click="delete({{ $row->id }})" title="Delete">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600 hover:text-red-500" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
        </button>
    </div>
</x-livewire-tables::table.cell>

@push('scripts')
@once
<script>
    document.addEventListener('livewire:load', function () {
        Livewire.on('bulkDeleteConfirmation', () => {
            const confirmDelete = confirm('Are you sure you want to delete the selected records?');

            if (confirmDelete) {
                const [component] = Livewire.components.getComponentsByName('schedules-table');
                component.$wire.bulkDelete(true);
            }
        })
    })
</script>
@endonce
@endpush
