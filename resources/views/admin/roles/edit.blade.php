
<x-admin-layout :breadcrumbs="[
    [
        'name' => 'Dashboard',
        'href' => route('admin.dashboard'),
    ],
    [
        'name' => 'Roles',
         'href' => route('admin.roles.index')
    ],
    [
        'name' => 'Edit',
         /* 'route' => route('admin.roles.create') */
    ]
]">
    hola desde el Roles
</x-admin-layout>
