<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-slate-900">Data Jabatan</h1>
            <p class="text-xs text-slate-500 hidden sm:block">Kelola daftar jabatan dan standar gaji pokok</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Toolbar: Search + Add Button -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <form method="GET" action="{{ route('admin.positions.index') }}" class="flex flex-1 flex-wrap items-center gap-2">
                <div class="relative flex-1 min-w-[220px] max-w-md">
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nama atau deskripsi jabatan..."
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>
                <button
                    type="submit"
                    class="inline-flex items-center px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium hover:bg-slate-700 transition"
                >
                    Cari
                </button>
                @if ($search !== '')
                    <a
                        href="{{ route('admin.positions.index') }}"
                        class="inline-flex items-center px-3 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition"
                    >
                        Reset
                    </a>
                @endif
            </form>

            <a
                href="{{ route('admin.positions.create') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 shadow-sm transition shrink-0"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Jabatan</span>
            </a>
        </div>

        <!-- Positions Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-6 py-3.5 text-left font-semibold w-14">No</th>
                            <th class="px-6 py-3.5 text-left font-semibold">Nama Jabatan</th>
                            <th class="px-6 py-3.5 text-left font-semibold">Deskripsi</th>
                            <th class="px-6 py-3.5 text-right font-semibold">Gaji Pokok</th>
                            <th class="px-6 py-3.5 text-center font-semibold">Karyawan</th>
                            <th class="px-6 py-3.5 text-center font-semibold w-44">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($positions as $index => $position)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 text-slate-500">
                                    {{ $positions->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-900">
                                    {{ $position->name }}
                                </td>
                                <td class="px-6 py-4 text-slate-600 max-w-md">
                                    {{ $position->description ?: '-' }}
                                </td>
                                <td class="px-6 py-4 text-right font-semibold text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format((float) $position->base_salary, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $position->employees_count > 0 ? 'bg-indigo-50 text-indigo-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $position->employees_count }} orang
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a
                                            href="{{ route('admin.positions.edit', $position) }}"
                                            class="inline-flex items-center px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 text-xs font-semibold transition"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.positions.destroy', $position) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus jabatan {{ $position->name }}?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="inline-flex items-center px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 text-xs font-semibold transition"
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
                                    @if ($search !== '')
                                        Tidak ada jabatan yang cocok dengan pencarian "{{ $search }}".
                                    @else
                                        Belum ada data jabatan. Klik <strong>Tambah Jabatan</strong> untuk membuat data baru.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($positions->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                    {{ $positions->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
