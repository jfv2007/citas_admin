<x-admin-layout :breadcrumbs="[
    [
        'name' => 'Dashboard',
        'href' => route('admin.dashboard'),
    ],
    [
        'name' => 'Plantilla de trabajadores',
    ]
]">

     @livewire('admin.datatables.plantilla-table') 

</x-admin-layout>
