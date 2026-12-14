<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-lg sm:text-xl font-bold text-slate-900">Laporan Gaji</h1>
                <p class="text-xs text-slate-500 hidden sm:block">Laporan rincian dan ringkasan penggajian karyawan</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button
                    onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 shadow-sm transition print-hidden"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Laporan</span>
                </button>
                <a
                    href="{{ route('admin.payroll-reports.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition print-hidden"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span>Reset Filter</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Filter Form -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm print-hidden">
            <form method="GET" action="{{ route('admin.payroll-reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <div>
                    <label for="period" class="block text-xs font-semibold text-slate-600 mb-1.5">Periode (Bulan)</label>
                    <input
                        type="month"
                        id="period"
                        name="period"
                        value="{{ $filters['period'] }}"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                <div>
                    <label for="year" class="block text-xs font-semibold text-slate-600 mb-1.5">Tahun</label>
                    <select
                        id="year"
                        name="year"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">Semua Tahun</option>
                        @foreach ($years as $y)
                            <option value="{{ $y }}" @selected($filters['year'] == $y)>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="employee_id" class="block text-xs font-semibold text-slate-600 mb-1.5">Karyawan</label>
                    <select
                        id="employee_id"
                        name="employee_id"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">Semua Karyawan</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}" @selected($filters['employee_id'] == $employee->id)>
                                {{ $employee->name }} ({{ $employee->employee_number }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-xs font-semibold text-slate-600 mb-1.5">Status Pembayaran</label>
                    <select
                        id="status"
                        name="status"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">Semua Status</option>
                        <option value="paid" @selected($filters['status'] === 'paid')>Dibayar</option>
                        <option value="draft" @selected($filters['status'] === 'draft')>Draft</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button
                        type="submit"
                        class="w-full px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition"
                    >
                        Terapkan Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-6 gap-4 print:grid-cols-6 print:gap-2">
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm print:border print:border-slate-300 print:shadow-none">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Karyawan Digaji</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $summary['total_employees'] }}</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm print:border print:border-slate-300 print:shadow-none">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Gaji Pokok</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">Rp {{ number_format($summary['total_basic'], 0, ',', '.') }}</p>
            </div>

            <div class="bg-white rounded-2xl border border-emerald-200 p-4 shadow-sm print:border print:border-emerald-300 print:shadow-none">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Total Tunjangan</p>
                <p class="text-2xl font-bold text-emerald-700 mt-1">Rp {{ number_format($summary['total_allowances'], 0, ',', '.') }}</p>
            </div>

            <div class="bg-white rounded-2xl border border-rose-200 p-4 shadow-sm print:border print:border-rose-300 print:shadow-none">
                <p class="text-xs font-semibold uppercase tracking-wider text-rose-400">Total Potongan</p>
                <p class="text-2xl font-bold text-rose-700 mt-1">Rp {{ number_format($summary['total_deductions'], 0, ',', '.') }}</p>
            </div>

            <div class="bg-white rounded-2xl border border-indigo-200 p-4 shadow-sm print:border print:border-indigo-300 print:shadow-none">
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-400">Total Gaji Bersih</p>
                <p class="text-2xl font-bold text-indigo-700 mt-1">Rp {{ number_format($summary['total_net'], 0, ',', '.') }}</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm print:border print:border-slate-300 print:shadow-none">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Status</p>
                <div class="flex items-center gap-4 mt-1 text-sm">
                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-emerald-50 text-emerald-700 font-semibold">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        {{ $summary['paid_count'] }} Dibayar
                    </span>
                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-amber-50 text-amber-700 font-semibold">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        {{ $summary['draft_count'] }} Draft
                    </span>
                </div>
            </div>
        </div>

        <!-- Report Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden print:border print:border-slate-300 print:shadow-none">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-slate-600 print:bg-white print:text-slate-800">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold w-10 print:w-8">No</th>
                            <th class="px-4 py-3 text-left font-semibold">Nama Karyawan</th>
                            <th class="px-4 py-3 text-left font-semibold">NIP</th>
                            <th class="px-4 py-3 text-left font-semibold">Jabatan</th>
                            <th class="px-4 py-3 text-center font-semibold">Periode</th>
                            <th class="px-4 py-3 text-right font-semibold">Gaji Pokok</th>
                            <th class="px-4 py-3 text-right font-semibold">Tunjangan</th>
                            <th class="px-4 py-3 text-right font-semibold">Potongan</th>
                            <th class="px-4 py-3 text-right font-semibold">Gaji Bersih</th>
                            <th class="px-4 py-3 text-center font-semibold">Status</th>
                            <th class="px-4 py-3 text-center font-semibold">Tgl Bayar</th>
                            <th class="px-4 py-3 text-center font-semibold w-24 print:w-20 print:hidden">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 print:divide-slate-200">
                        @forelse ($payrolls as $index => $payroll)
                            <tr class="hover:bg-slate-50 print:hover:bg-transparent transition">
                                <td class="px-4 py-3.5 text-slate-500 print:text-slate-700">
                                    {{ $payrolls->firstItem() + $index }}
                                </td>
                                <td class="px-4 py-3.5 font-medium text-slate-900 print:text-slate-800">
                                    {{ $payroll->employee->name }}
                                </td>
                                <td class="px-4 py-3.5 text-slate-600 font-mono print:text-slate-700">
                                    {{ $payroll->employee->employee_number }}
                                </td>
                                <td class="px-4 py-3.5 text-slate-600 print:text-slate-700">
                                    {{ $payroll->employee->position?->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3.5 text-center font-medium text-slate-900 print:text-slate-800">
                                    {{ $payroll->period }}
                                </td>
                                <td class="px-4 py-3.5 text-right text-slate-600 print:text-slate-700">
                                    Rp {{ number_format((float) $payroll->basic_salary, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 text-right text-emerald-700 print:text-emerald-800">
                                    Rp {{ number_format((float) $payroll->total_allowances, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 text-right text-rose-700 print:text-rose-800">
                                    Rp {{ number_format((float) $payroll->total_deductions, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 text-right font-bold text-slate-900 print:text-slate-800">
                                    Rp {{ number_format((float) $payroll->net_salary, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    @if ($payroll->status === 'paid')
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 print:bg-emerald-200 print:text-emerald-900">
                                            Dibayar
                                        </span>
                                    @else
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700 print:bg-amber-200 print:text-amber-900">
                                            Draft
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-center text-slate-600 print:text-slate-700">
                                    @if ($payroll->payment_date)
                                        {{ \Carbon\Carbon::parse($payroll->payment_date)->format('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-center print:hidden">
                                    <a
                                        href="{{ route('admin.payrolls.show', $payroll) }}"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 text-xs font-semibold transition print:hidden"
                                    >
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="px-4 py-10 text-center text-slate-500">
                                    Tidak ada data penggajian yang sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($payrolls->hasPages())
                <div class="px-4 py-3 border-t border-slate-200 bg-slate-50 print:hidden">
                    {{ $payrolls->links() }}
                </div>
            @endif
        </div>

        <!-- Print Footer Info -->
        <div class="print-only mt-6 text-center text-xs text-slate-500 border-t border-slate-300 pt-4">
            <p>Dicetak pada: {{ now()->format('d F Y H:i') }}</p>
            <p>Sistem PayRoll Pro - Laporan Gaji Karyawan</p>
        </div>
    </div>
</x-app-layout>