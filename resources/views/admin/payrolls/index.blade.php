<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-slate-900">Data Penggajian</h1>
            <p class="text-xs text-slate-500 hidden sm:block">Kelola proses penggajian karyawan per periode</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Toolbar: Search, Filters + Add Button -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <h2 class="text-sm font-semibold text-slate-700">Filter & Pencarian Penggajian</h2>
                <a
                    href="{{ route('admin.payrolls.create') }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 shadow-sm transition shrink-0"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Buat Penggajian</span>
                </a>
            </div>

            <form method="GET" action="{{ route('admin.payrolls.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="lg:col-span-2">
                    <input
                        type="text"
                        name="search"
                        value="{{ $filters['search'] }}"
                        placeholder="Cari NIP atau nama karyawan..."
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                <div>
                    <input
                        type="text"
                        name="period"
                        value="{{ $filters['period'] }}"
                        placeholder="Periode (YYYY-MM)"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                <div class="flex items-center gap-2">
                    <select
                        name="status"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">Semua Status</option>
                        <option value="draft" @selected($filters['status'] === 'draft')>Draft</option>
                        <option value="paid" @selected($filters['status'] === 'paid')>Dibayar</option>
                    </select>

                    <button
                        type="submit"
                        class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium hover:bg-slate-700 transition shrink-0"
                    >
                        Filter
                    </button>

                    @if ($filters['search'] !== '' || $filters['period'] !== '' || $filters['status'] !== '')
                        <a
                            href="{{ route('admin.payrolls.index') }}"
                            class="px-3 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition shrink-0"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Payrolls Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-6 py-3.5 text-left font-semibold w-12">No</th>
                            <th class="px-6 py-3.5 text-left font-semibold">Karyawan</th>
                            <th class="px-6 py-3.5 text-center font-semibold">Periode</th>
                            <th class="px-6 py-3.5 text-right font-semibold">Gaji Pokok</th>
                            <th class="px-6 py-3.5 text-right font-semibold">Tunjangan</th>
                            <th class="px-6 py-3.5 text-right font-semibold">Potongan</th>
                            <th class="px-6 py-3.5 text-right font-semibold">Gaji Bersih</th>
                            <th class="px-6 py-3.5 text-center font-semibold">Status</th>
                            <th class="px-6 py-3.5 text-center font-semibold w-52">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($payrolls as $index => $payroll)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 text-slate-500">
                                    {{ $payrolls->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900">{{ $payroll->employee->name }}</p>
                                    <p class="text-xs text-slate-500">
                                        <span class="font-medium text-indigo-700">{{ $payroll->employee->employee_number }}</span>
                                        &middot; {{ $payroll->employee->position?->name ?? '-' }}
                                    </p>
                                </td>
                                <td class="px-6 py-4 text-center font-medium text-slate-900">
                                    {{ $payroll->period }}
                                </td>
                                <td class="px-6 py-4 text-right text-slate-600">
                                    Rp {{ number_format((float) $payroll->basic_salary, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right text-emerald-700">
                                    Rp {{ number_format((float) $payroll->total_allowances, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right text-rose-700">
                                    Rp {{ number_format((float) $payroll->total_deductions, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-slate-900">
                                    Rp {{ number_format((float) $payroll->net_salary, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if ($payroll->status === 'paid')
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                            Dibayar
                                        </span>
                                        @if ($payroll->payment_date)
                                            <p class="text-xs text-slate-500 mt-0.5">{{ \Carbon\Carbon::parse($payroll->payment_date)->format('d M Y') }}</p>
                                        @endif
                                    @else
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                            Draft
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a
                                            href="{{ route('admin.payrolls.show', $payroll) }}"
                                            class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 text-xs font-semibold transition"
                                        >
                                            Detail
                                        </a>
                                        @if ($payroll->status === 'draft')
                                            <form
                                                action="{{ route('admin.payrolls.mark-as-paid', $payroll) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menandai penggajian ini sebagai dibayar?')"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="payment_date" value="{{ now()->format('Y-m-d') }}">
                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 text-xs font-semibold transition"
                                                >
                                                    Bayar
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-10 text-center text-slate-500">
                                    @if ($filters['search'] !== '' || $filters['period'] !== '' || $filters['status'] !== '')
                                        Tidak ada data penggajian yang cocok dengan filter/pencarian.
                                    @else
                                        Belum ada data penggajian. Klik <strong>Buat Penggajian</strong> untuk membuat data baru.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($payrolls->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                    {{ $payrolls->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>