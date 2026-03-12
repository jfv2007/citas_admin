<div class="flex items-center space-x-2">

    {{-- @can('update_plantilla') --}}
        <x-wire-button href="{{ route('admin.plantillas.edit', $plantilla) }}" blue xs>
            <i class="fa-solid fa-pen-to-square"></i>
        </x-wire-button>
    {{-- @endcan --}}


    
</div>
