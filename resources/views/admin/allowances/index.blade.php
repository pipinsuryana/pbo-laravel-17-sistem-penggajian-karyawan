<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-slate-900">Data Tunjangan</h1>
            <p class="text-xs text-slate-500 hidden sm:block">Kelola komponen tunjangan tetap maupun persentase</p>
        </div>
    </x-slot>

    @include('admin.partials.salary-component-index', [
        'items' => $allowances,
        'filters' => $filters,
        'title' => 'Tunjangan',
        'singularTitle' => 'Tunjangan',
        'routePrefix' => 'admin.allowances',
    ])
</x-app-layout>
