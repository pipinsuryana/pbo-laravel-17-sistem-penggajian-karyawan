<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-slate-900">Detail Karyawan</h1>
            <p class="text-xs text-slate-500 hidden sm:block">Informasi lengkap {{ $employee->name }} ({{ $employee->employee_number }})</p>
        </div>
    </x-slot>

    <div class="space-y-6 max-w-5xl">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-slate-100">
                <div>
                    <div class="flex items-center gap-3">
                        <h2 class="text-xl font-bold text-slate-900">{{ $employee->name }}</h2>
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $employee->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700' }}">
                            {{ $employee->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-500 mt-1">
                        {{ $employee->employee_number }} &middot; {{ $employee->position?->name ?? '-' }}
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <a
                        href="{{ route('admin.employees.edit', $employee) }}"
                        class="inline-flex items-center px-4 py-2 rounded-lg bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 text-sm font-semibold transition"
                    >
                        Edit Data
                    </a>
                    <a
                        href="{{ route('admin.employees.index') }}"
                        class="inline-flex items-center px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition"
                    >
                        Kembali
                    </a>
                </div>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 pt-6 text-sm">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Email</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $employee->email }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Telepon</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $employee->phone ?: '-' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Akun User Tertaut</dt>
                    <dd class="mt-1 font-medium text-slate-900">
                        @if ($employee->user)
                            <span class="inline-flex px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-semibold">
                                {{ $employee->user->name }} ({{ $employee->user->email }})
                            </span>
                        @else
                            <span class="text-slate-400 italic">Belum ditautkan</span>
                        @endif
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tipe Kepegawaian</dt>
                    <dd class="mt-1 font-medium text-slate-900">
                        {{ $employee->employment_type === 'permanent' ? 'Karyawan Tetap' : 'Karyawan Kontrak' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tanggal Masuk</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $employee->hire_date?->format('d M Y') ?? '-' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Gaji Pokok Jabatan</dt>
                    <dd class="mt-1 font-bold text-emerald-700">
                        Rp {{ number_format((float) ($employee->position?->base_salary ?? 0), 0, ',', '.') }}
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Rekening Bank</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $employee->bank_account ?: '-' }}</dd>
                </div>

                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Alamat</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $employee->address ?: '-' }}</dd>
                </div>
            </dl>
        </div>

        <!-- Recent Payrolls for this Employee -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-semibold text-slate-900">Riwayat Penggajian Terakhir</h3>
                <span class="text-xs text-slate-500">Maksimal 5 periode terbaru</span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold">Periode</th>
                            <th class="px-6 py-3 text-right font-semibold">Gaji Pokok</th>
                            <th class="px-6 py-3 text-right font-semibold">Tunjangan</th>
                            <th class="px-6 py-3 text-right font-semibold">Potongan</th>
                            <th class="px-6 py-3 text-right font-semibold">Gaji Bersih</th>
                            <th class="px-6 py-3 text-center font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($employee->payrolls as $payroll)
                            <tr>
                                <td class="px-6 py-3.5 font-medium text-slate-900">{{ $payroll->period }}</td>
                                <td class="px-6 py-3.5 text-right text-slate-600">
                                    Rp {{ number_format((float) $payroll->basic_salary, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-3.5 text-right text-emerald-700">
                                    Rp {{ number_format((float) $payroll->total_allowances, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-3.5 text-right text-rose-700">
                                    Rp {{ number_format((float) $payroll->total_deductions, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-3.5 text-right font-semibold text-slate-900">
                                    Rp {{ number_format((float) $payroll->net_salary, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-3.5 text-center">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $payroll->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ $payroll->status === 'paid' ? 'Dibayar' : 'Draft' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                    Belum ada riwayat penggajian untuk karyawan ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
