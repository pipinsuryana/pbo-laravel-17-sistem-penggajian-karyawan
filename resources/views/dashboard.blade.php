<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-slate-900">Dashboard Karyawan</h1>
            <p class="text-xs text-slate-500 hidden sm:block">Ringkasan akun dan informasi kepegawaian Anda</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900">Selamat datang, {{ Auth::user()->name }}!</h2>
            <p class="text-sm text-slate-600 mt-1">
                Anda masuk sebagai <span class="font-semibold text-emerald-700">User / Karyawan</span> ({{ Auth::user()->email }}).
            </p>
        </div>

        @if ($employee)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">NIP / Kode Karyawan</span>
                    <p class="text-xl font-bold text-slate-900 mt-2">{{ $employee->employee_number }}</p>
                    <p class="text-xs text-slate-500 mt-1">Status: {{ ucfirst($employee->status) }}</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Jabatan</span>
                    <p class="text-xl font-bold text-slate-900 mt-2">{{ $employee->position?->name ?? '-' }}</p>
                    <p class="text-xs text-slate-500 mt-1">Tipe: {{ ucfirst($employee->employment_type) }}</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Gaji Pokok Jabatan</span>
                    <p class="text-xl font-bold text-emerald-700 mt-2">
                        Rp {{ number_format((float) ($employee->position?->base_salary ?? 0), 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-slate-500 mt-1">Riwayat slip gaji lengkap akan hadir pada Tahap 4.</p>
                </div>
            </div>
        @else
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6 text-amber-900">
                <h3 class="font-semibold text-base">Akun Belum Tertaut ke Data Karyawan</h3>
                <p class="text-sm text-amber-800 mt-1">
                    Akun login Anda belum dihubungkan ke data karyawan mana pun. Admin dapat menautkan akun ini melalui modul Data Karyawan (Tahap 2).
                </p>
            </div>
        @endif
    </div>
</x-app-layout>
