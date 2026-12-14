<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-slate-900">Dashboard Admin</h1>
            <p class="text-xs text-slate-500 hidden sm:block">Ringkasan data kepegawaian dan penggajian</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Welcome Banner -->
        <div class="bg-gradient-to-r from-indigo-600 to-slate-900 rounded-2xl p-6 text-white shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold">Selamat datang, {{ Auth::user()->name }}!</h2>
                <p class="text-sm text-indigo-100 mt-1">
                    Kelola jabatan, data karyawan, komponen gaji, serta proses penggajian secara terpusat.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a
                    href="{{ route('admin.payrolls.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white text-indigo-700 font-semibold text-sm hover:bg-indigo-50 transition"
                >
                    <span>Proses Penggajian</span>
                </a>
                <a
                    href="{{ route('admin.employees.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-500/30 border border-white/25 text-white font-semibold text-sm hover:bg-indigo-500/50 transition"
                >
                    <span>Kelola Karyawan</span>
                </a>
                <a
                    href="{{ route('admin.positions.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-500/30 border border-white/25 text-white font-semibold text-sm hover:bg-indigo-500/50 transition"
                >
                    <span>Data Jabatan</span>
                </a>
                <a
                    href="{{ route('admin.allowances.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-500/30 border border-white/25 text-white font-semibold text-sm hover:bg-indigo-500/50 transition"
                >
                    <span>Tunjangan & Potongan</span>
                </a>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-500">Total Karyawan</span>
                    <span class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </span>
                </div>
                <p class="text-3xl font-bold text-slate-900 mt-3">{{ $stats['total_employees'] }}</p>
                <p class="text-xs text-emerald-600 mt-1 font-medium">
                    {{ $stats['active_employees'] }} karyawan berstatus aktif
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-500">Data Jabatan</span>
                    <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </span>
                </div>
                <p class="text-3xl font-bold text-slate-900 mt-3">{{ $stats['total_positions'] }}</p>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $stats['active_allowances'] }} tunjangan &middot; {{ $stats['active_deductions'] }} potongan aktif
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-500">Data Penggajian</span>
                    <span class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                    </span>
                </div>
                <p class="text-3xl font-bold text-slate-900 mt-3">{{ $stats['total_payrolls'] }}</p>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $stats['paid_payrolls'] }} dibayar &middot; {{ $stats['draft_payrolls'] }} draft
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-500">Total Gaji ({{ $stats['latest_period'] }})</span>
                    <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-slate-900 mt-3">
                    Rp {{ number_format($stats['latest_period_total'], 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-500 mt-1">Akumulasi gaji bersih periode terbaru</p>
            </div>
        </div>

        <!-- Two-Column Detail Tables -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Recent Payrolls -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="font-semibold text-slate-900">Penggajian Terbaru</h3>
                    <span class="text-xs text-slate-500">5 transaksi terakhir</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold">Karyawan</th>
                                <th class="px-6 py-3 text-left font-semibold">Periode</th>
                                <th class="px-6 py-3 text-right font-semibold">Gaji Bersih</th>
                                <th class="px-6 py-3 text-center font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($recentPayrolls as $payroll)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-3.5">
                                        <p class="font-medium text-slate-900">{{ $payroll->employee?->name ?? '-' }}</p>
                                        <p class="text-xs text-slate-500">{{ $payroll->employee?->position?->name ?? '-' }}</p>
                                    </td>
                                    <td class="px-6 py-3.5 text-slate-600">{{ $payroll->period }}</td>
                                    <td class="px-6 py-3.5 text-right font-semibold text-slate-900">
                                        Rp {{ number_format((float) $payroll->net_salary, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-3.5 text-center">
                                        @if ($payroll->status === 'paid')
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                                Dibayar
                                            </span>
                                        @else
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                                Draft
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-slate-500">
                                        Belum ada data penggajian.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Positions Summary -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="font-semibold text-slate-900">Ringkasan Jabatan</h3>
                    <a href="{{ route('admin.positions.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                        Lihat Semua
                    </a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($positionsSummary as $position)
                        <div class="px-6 py-3.5 flex items-center justify-between gap-3">
                            <div>
                                <p class="font-medium text-slate-900 text-sm">{{ $position->name }}</p>
                                <p class="text-xs text-slate-500">
                                    Gaji Pokok: Rp {{ number_format((float) $position->base_salary, 0, ',', '.') }}
                                </p>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">
                                {{ $position->employees_count }} orang
                            </span>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-sm text-slate-500">
                            Belum ada data jabatan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
