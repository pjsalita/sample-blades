<x-jet-form-section submit="submit">
    <x-slot name="title">
        @if(!!$announcement)
            Update Announcement
        @else
            Announcement Details
        @endif
    </x-slot>

    <x-slot name="description">
        @if(!!$announcement)
            Update the announcement details by filling out the form.
        @else
            Fill out the form to create a new announcement.
        @endif
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6 sm:col-span-6">
            <x-jet-label for="title" value="Title" />
            <x-jet-input id="title" maxlength="255" type="text" class="block w-full mt-1" wire:model.defer="title" />
            <x-jet-input-error for="title" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-6">
            <x-jet-label for="description" value="Description" />
            <x-jet-input id="description" maxlength="255" type="textarea" class="block w-full mt-1" wire:model.defer="description" />
            <x-jet-input-error for="description" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-6" wire:ignore>
            <x-jet-label for="content" value="Content" />
            <div id="content" class="hidden">{!! $content !!}</div>
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-jet-button href="{{ route('announcements.index') }}" class="mx-2">
            Cancel
        </x-jet-button>
        <x-jet-button>
            {{ !!$announcement ? "Update" : "Create"}}
        </x-jet-button>
    </x-slot>
</x-jet-form-section>


@push('scripts')
<script>
    window.addEventListener("load", function() {
        ClassicEditor
            .create( document.querySelector( '#content' ), {
                autosave: {
                    waitingTime: 1000,
                    save( editor ) {
                        const data = editor.getData()
                        @this.content = data;
                    }
                }
            } )
            .then( newEditor => {})
            .catch( error => console.error( error ));
    });
</script>
@endpush
