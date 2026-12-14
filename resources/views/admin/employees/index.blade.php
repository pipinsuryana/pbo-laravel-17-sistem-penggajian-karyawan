<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-slate-900">Data Karyawan</h1>
            <p class="text-xs text-slate-500 hidden sm:block">Kelola data karyawan, jabatan, dan penautan akun login</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Toolbar: Search, Filters + Add Button -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <h2 class="text-sm font-semibold text-slate-700">Filter & Pencarian Karyawan</h2>
                <a
                    href="{{ route('admin.employees.create') }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 shadow-sm transition shrink-0"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Karyawan</span>
                </a>
            </div>

            <form method="GET" action="{{ route('admin.employees.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <div class="lg:col-span-2">
                    <input
                        type="text"
                        name="search"
                        value="{{ $filters['search'] }}"
                        placeholder="Cari NIP, nama, email, atau telepon..."
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                <div>
                    <select
                        name="position_id"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">Semua Jabatan</option>
                        @foreach ($positions as $position)
                            <option value="{{ $position->id }}" @selected($filters['position_id'] === $position->id)>
                                {{ $position->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <select
                        name="employment_type"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">Semua Tipe</option>
                        <option value="permanent" @selected($filters['employment_type'] === 'permanent')>Tetap</option>
                        <option value="contract" @selected($filters['employment_type'] === 'contract')>Kontrak</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <select
                        name="status"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">Semua Status</option>
                        <option value="active" @selected($filters['status'] === 'active')>Aktif</option>
                        <option value="inactive" @selected($filters['status'] === 'inactive')>Nonaktif</option>
                    </select>

                    <button
                        type="submit"
                        class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium hover:bg-slate-700 transition shrink-0"
                    >
                        Filter
                    </button>

                    @if ($filters['search'] !== '' || $filters['position_id'] !== null || $filters['employment_type'] !== '' || $filters['status'] !== '')
                        <a
                            href="{{ route('admin.employees.index') }}"
                            class="px-3 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition shrink-0"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Employees Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-6 py-3.5 text-left font-semibold">Karyawan</th>
                            <th class="px-6 py-3.5 text-left font-semibold">Jabatan</th>
                            <th class="px-6 py-3.5 text-left font-semibold">Akun User</th>
                            <th class="px-6 py-3.5 text-center font-semibold">Tipe</th>
                            <th class="px-6 py-3.5 text-center font-semibold">Status</th>
                            <th class="px-6 py-3.5 text-center font-semibold w-52">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($employees as $employee)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900">{{ $employee->name }}</p>
                                    <p class="text-xs text-slate-500">
                                        <span class="font-medium text-indigo-700">{{ $employee->employee_number }}</span>
                                        &middot; {{ $employee->email }}
                                    </p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-slate-900">{{ $employee->position?->name ?? '-' }}</p>
                                    <p class="text-xs text-slate-500">
                                        Rp {{ number_format((float) ($employee->position?->base_salary ?? 0), 0, ',', '.') }}
                                    </p>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($employee->user)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-medium">
                                            {{ $employee->user->email }}
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Belum tertaut</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if ($employee->employment_type === 'permanent')
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-sky-100 text-sky-700">
                                            Tetap
                                        </span>
                                    @else
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">
                                            Kontrak
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if ($employee->status === 'active')
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-200 text-slate-700">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a
                                            href="{{ route('admin.employees.show', $employee) }}"
                                            class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 text-xs font-semibold transition"
                                        >
                                            Detail
                                        </a>
                                        <a
                                            href="{{ route('admin.employees.edit', $employee) }}"
                                            class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 text-xs font-semibold transition"
                                        >
                                            Edit
                                        </a>
                                        <form
                                            action="{{ route('admin.employees.destroy', $employee) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus karyawan {{ $employee->name }}?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 text-xs font-semibold transition"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                                    Tidak ada data karyawan yang sesuai filter/pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($employees->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                    {{ $employees->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
