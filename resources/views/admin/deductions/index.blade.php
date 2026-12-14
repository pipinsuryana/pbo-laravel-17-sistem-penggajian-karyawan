<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-slate-900">Data Potongan</h1>
            <p class="text-xs text-slate-500 hidden sm:block">Kelola komponen potongan tetap maupun persentase</p>
        </div>
    </x-slot>

    @include('admin.partials.salary-component-index', [
        'items' => $deductions,
        'filters' => $filters,
        'title' => 'Potongan',
        'singularTitle' => 'Potongan',
        'routePrefix' => 'admin.deductions',
    ])
</x-app-layout>
