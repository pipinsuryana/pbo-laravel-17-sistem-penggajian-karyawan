<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-slate-900">Buat Penggajian Baru</h1>
            <p class="text-xs text-slate-500 hidden sm:block">Pilih karyawan dan periode untuk memproses penggajian</p>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <form action="{{ route('admin.payrolls.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="employee_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Pilih Karyawan <span class="text-rose-500">*</span>
                        </label>
                        <select
                            id="employee_id"
                            name="employee_id"
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required
                        >
                            <option value="">-- Pilih Karyawan --</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}">
                                    {{ $employee->name }} ({{ $employee->employee_number }}) - {{ $employee->position?->name }} - Rp {{ number_format((float) $employee->position->base_salary, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        @error('employee_id')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="period" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Periode Penggajian <span class="text-rose-500">*</span>
                        </label>
                        <input
                            id="period"
                            type="month"
                            name="period"
                            value="{{ old('period', now()->format('Y-m')) }}"
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required
                        >
                        @error('period')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-slate-500 mt-1">Format: YYYY-MM (contoh: 2026-12)</p>
                    </div>
                </div>

                <div class="bg-slate-50 rounded-xl p-4 border border-slate-200">
                    <h3 class="text-sm font-semibold text-slate-700 mb-3">Informasi Perhitungan Otomatis</h3>
                    <ul class="text-sm text-slate-600 space-y-1">
                        <li><strong>Gaji Pokok:</strong> Diambil otomatis dari jabatan karyawan</li>
                        <li><strong>Tunjangan:</strong> Semua tunjangan aktif dihitung (fixed + persentase dari gaji pokok)</li>
                        <li><strong>Potongan:</strong> Semua potongan aktif dihitung (fixed + persentase dari gaji pokok)</li>
                        <li><strong>Gaji Bersih:</strong> Gaji Pokok + Total Tunjangan - Total Potongan</li>
                        <li><strong>Status Awal:</strong> Selalu <span class="font-semibold text-amber-700">Draft</span> (dapat diubah ke Dibayar nanti)</li>
                    </ul>
                </div>

                <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                    <button
                        type="submit"
                        class="inline-flex items-center px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 shadow-sm transition"
                    >
                        Proses Penggajian
                    </button>

                    <a
                        href="{{ route('admin.payrolls.index') }}"
                        class="inline-flex items-center px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition"
                    >
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>