<div class="space-y-6">
    <!-- Toolbar: Search, Filter + Add Button -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="text-sm font-semibold text-slate-700">Filter & Pencarian {{ $title }}</h2>
            <a
                href="{{ route($routePrefix . '.create') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 shadow-sm transition shrink-0"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah {{ $singularTitle }}</span>
            </a>
        </div>

        <form method="GET" action="{{ route($routePrefix . '.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="lg:col-span-2">
                <input
                    type="text"
                    name="search"
                    value="{{ $filters['search'] }}"
                    placeholder="Cari nama atau deskripsi {{ strtolower($singularTitle) }}..."
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                >
            </div>

            <div>
                <select
                    name="type"
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                >
                    <option value="">Semua Jenis</option>
                    <option value="fixed" @selected($filters['type'] === 'fixed')>Nominal Tetap (Fixed)</option>
                    <option value="percentage" @selected($filters['type'] === 'percentage')>Persentase (%)</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <select
                    name="status"
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                >
                    <option value="">Semua Status</option>
                    <option value="1" @selected($filters['status'] === '1')>Aktif</option>
                    <option value="0" @selected($filters['status'] === '0')>Nonaktif</option>
                </select>

                <button
                    type="submit"
                    class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium hover:bg-slate-700 transition shrink-0"
                >
                    Filter
                </button>

                @if ($filters['search'] !== '' || $filters['type'] !== '' || $filters['status'] !== '')
                    <a
                        href="{{ route($routePrefix . '.index') }}"
                        class="px-3 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition shrink-0"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-3.5 text-left font-semibold w-14">No</th>
                        <th class="px-6 py-3.5 text-left font-semibold">Nama {{ $singularTitle }}</th>
                        <th class="px-6 py-3.5 text-left font-semibold">Deskripsi</th>
                        <th class="px-6 py-3.5 text-center font-semibold">Jenis</th>
                        <th class="px-6 py-3.5 text-right font-semibold">Nominal / Nilai</th>
                        <th class="px-6 py-3.5 text-center font-semibold">Status</th>
                        <th class="px-6 py-3.5 text-center font-semibold w-44">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $index => $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 text-slate-500">
                                {{ $items->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-900">
                                {{ $item->name }}
                            </td>
                            <td class="px-6 py-4 text-slate-600 max-w-md">
                                {{ $item->description ?: '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if ($item->type === 'fixed')
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-sky-100 text-sky-700">
                                        Fixed
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-violet-100 text-violet-700">
                                        Percentage
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right font-semibold text-slate-900 whitespace-nowrap">
                                @if ($item->type === 'fixed')
                                    Rp {{ number_format((float) $item->amount, 0, ',', '.') }}
                                @else
                                    {{ rtrim(rtrim(number_format((float) $item->amount, 2, ',', '.'), '0'), ',') }}%
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if ($item->is_active)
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
                                        href="{{ route($routePrefix . '.edit', $item) }}"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 text-xs font-semibold transition"
                                    >
                                        Edit
                                    </a>
                                    <form
                                        action="{{ route($routePrefix . '.destroy', $item) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus {{ strtolower($singularTitle) }} {{ $item->name }}?')"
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
                            <td colspan="7" class="px-6 py-10 text-center text-slate-500">
                                Belum ada data {{ strtolower($singularTitle) }} yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($items->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                {{ $items->links() }}
            </div>
        @endif
    </div>
</div>
