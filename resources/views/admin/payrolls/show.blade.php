<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-slate-900">Detail Penggajian</h1>
            <p class="text-xs text-slate-500 hidden sm:block">
                {{ $payroll->employee->name }} ({{ $payroll->employee->employee_number }}) - Periode {{ $payroll->period }}
            </p>
        </div>
    </x-slot>

    <div class="space-y-6 max-w-5xl">
        <!-- Header Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-slate-100">
                <div>
                    <div class="flex items-center gap-3 flex-wrap">
                        <h2 class="text-xl font-bold text-slate-900">{{ $payroll->employee->name }}</h2>
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $payroll->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $payroll->status === 'paid' ? 'Dibayar' : 'Draft' }}
                        </span>
                        @if ($payroll->status === 'paid' && $payroll->payment_date)
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-sky-100 text-sky-700">
                                Bayar: {{ \Carbon\Carbon::parse($payroll->payment_date)->format('d M Y') }}
                            </span>
                        @endif
                    </div>
                    <p class="text-sm text-slate-500 mt-1">
                        {{ $payroll->employee->employee_number }} &middot; {{ $payroll->employee->position?->name ?? '-' }} &middot; Periode {{ $payroll->period }}
                    </p>
                </div>

                <div class="flex items-center gap-2 flex-wrap">
                    @if ($payroll->status === 'draft')
                        <form
                            action="{{ route('admin.payrolls.mark-as-paid', $payroll) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menandai penggajian ini sebagai dibayar? Tanggal pembayaran akan diisi otomatis dengan hari ini.')"
                        >
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="payment_date" value="{{ now()->format('Y-m-d') }}">
                            <button
                                type="submit"
                                class="inline-flex items-center px-4 py-2 rounded-lg bg-emerald-600 text-white border border-emerald-700 hover:bg-emerald-700 text-sm font-semibold transition"
                            >
                                <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Tandai Dibayar
                            </button>
                        </form>
                    @endif
                    <a
                        href="{{ route('admin.payrolls.index') }}"
                        class="inline-flex items-center px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition"
                    >
                        Kembali
                    </a>
                </div>
            </div>

            <!-- Salary Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 pt-6">
                <div class="bg-slate-50 rounded-xl p-4 border border-slate-200">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Gaji Pokok</p>
                    <p class="text-2xl font-bold text-slate-900 mt-1">
                        Rp {{ number_format((float) $payroll->basic_salary, 0, ',', '.') }}
                    </p>
                </div>

                <div class="bg-emerald-50 rounded-xl p-4 border border-emerald-200">
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Total Tunjangan</p>
                    <p class="text-2xl font-bold text-emerald-700 mt-1">
                        + Rp {{ number_format((float) $payroll->total_allowances, 0, ',', '.') }}
                    </p>
                </div>

                <div class="bg-rose-50 rounded-xl p-4 border border-rose-200">
                    <p class="text-xs font-semibold uppercase tracking-wider text-rose-400">Total Potongan</p>
                    <p class="text-2xl font-bold text-rose-700 mt-1">
                        - Rp {{ number_format((float) $payroll->total_deductions, 0, ',', '.') }}
                    </p>
                </div>

                <div class="bg-indigo-50 rounded-xl p-4 border border-indigo-200">
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-400">Gaji Bersih</p>
                    <p class="text-2xl font-bold text-indigo-700 mt-1">
                        Rp {{ number_format((float) $payroll->net_salary, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Employee Info -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Informasi Karyawan</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 text-sm">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Nama</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $payroll->employee->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">NIP</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $payroll->employee->employee_number }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Email</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $payroll->employee->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Jabatan</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $payroll->employee->position?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tipe Kepegawaian</dt>
                    <dd class="mt-1 font-medium text-slate-900">
                        {{ $payroll->employee->employment_type === 'permanent' ? 'Karyawan Tetap' : 'Karyawan Kontrak' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tanggal Masuk</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $payroll->employee->hire_date?->format('d M Y') ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Rekening Bank</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $payroll->employee->bank_account ?: '-' }}</dd>
                </div>
                <div class="lg:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Alamat</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $payroll->employee->address ?: '-' }}</dd>
                </div>
            </dl>
        </div>

        <!-- Allowances Detail -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-semibold text-slate-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Rincian Tunjangan
                </h3>
                <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full">
                    + Rp {{ number_format((float) $payroll->total_allowances, 0, ',', '.') }}
                </span>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($payroll->details->where('component_type', 'allowance') as $detail)
                    <div class="px-6 py-3.5 flex items-center justify-between gap-3 hover:bg-slate-50 transition">
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-slate-900 truncate">{{ $detail->component_name }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $detail->description ?: '-' }}</p>
                        </div>
                        <span class="font-semibold text-emerald-700 whitespace-nowrap">
                            + Rp {{ number_format((float) $detail->amount, 0, ',', '.') }}
                        </span>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-slate-500 text-sm">
                        Tidak ada tunjangan untuk periode ini.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Deductions Detail -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-semibold text-slate-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4M10 18a2 2 0 100-4 2 2 0 000 4zM6 18a2 2 0 100-4 2 2 0 000 4zM14 18a2 2 0 100-4 2 2 0 000 4z" />
                    </svg>
                    Rincian Potongan
                </h3>
                <span class="text-xs font-semibold text-rose-700 bg-rose-50 px-2.5 py-0.5 rounded-full">
                    - Rp {{ number_format((float) $payroll->total_deductions, 0, ',', '.') }}
                </span>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($payroll->details->where('component_type', 'deduction') as $detail)
                    <div class="px-6 py-3.5 flex items-center justify-between gap-3 hover:bg-slate-50 transition">
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-slate-900 truncate">{{ $detail->component_name }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $detail->description ?: '-' }}</p>
                        </div>
                        <span class="font-semibold text-rose-700 whitespace-nowrap">
                            - Rp {{ number_format((float) $detail->amount, 0, ',', '.') }}
                        </span>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-slate-500 text-sm">
                        Tidak ada potongan untuk periode ini.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Calculation Summary -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Ringkasan Perhitungan</h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between items-center py-2 border-b border-slate-100">
                    <dt class="text-slate-600">Gaji Pokok</dt>
                    <dd class="font-semibold text-slate-900">Rp {{ number_format((float) $payroll->basic_salary, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-100">
                    <dt class="text-emerald-700">+ Total Tunjangan</dt>
                    <dd class="font-semibold text-emerald-700">Rp {{ number_format((float) $payroll->total_allowances, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-100">
                    <dt class="text-rose-700">- Total Potongan</dt>
                    <dd class="font-semibold text-rose-700">Rp {{ number_format((float) $payroll->total_deductions, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between items-center py-2 pt-4 border-t-2 border-slate-200">
                    <dt class="text-lg font-bold text-indigo-700">= Gaji Bersih</dt>
                    <dd class="text-lg font-bold text-indigo-700">Rp {{ number_format((float) $payroll->net_salary, 0, ',', '.') }}</dd>
                </div>
            </dl>
        </div>
    </div>
</x-app-layout>