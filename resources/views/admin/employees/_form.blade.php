@php
    $editing = isset($employee);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label for="employee_number" class="block text-sm font-semibold text-slate-700 mb-1.5">
            NIP / Nomor Karyawan <span class="text-rose-500">*</span>
        </label>
        <input
            id="employee_number"
            type="text"
            name="employee_number"
            value="{{ old('employee_number', $employee->employee_number ?? '') }}"
            placeholder="Contoh: EMP004"
            class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
            required
        >
        @error('employee_number')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Nama Lengkap <span class="text-rose-500">*</span>
        </label>
        <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name', $employee->name ?? '') }}"
            placeholder="Nama lengkap karyawan"
            class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
            required
        >
        @error('name')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Email Karyawan <span class="text-rose-500">*</span>
        </label>
        <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email', $employee->email ?? '') }}"
            placeholder="email@perusahaan.com"
            class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
            required
        >
        @error('email')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="phone" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Nomor Telepon
        </label>
        <input
            id="phone"
            type="text"
            name="phone"
            value="{{ old('phone', $employee->phone ?? '') }}"
            placeholder="08xxxxxxxxxx"
            class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
        @error('phone')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="position_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Jabatan <span class="text-rose-500">*</span>
        </label>
        <select
            id="position_id"
            name="position_id"
            class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
            required
        >
            <option value="">-- Pilih Jabatan --</option>
            @foreach ($positions as $position)
                <option value="{{ $position->id }}" @selected((int) old('position_id', $employee->position_id ?? 0) === $position->id)>
                    {{ $position->name }} (Rp {{ number_format((float) $position->base_salary, 0, ',', '.') }})
                </option>
            @endforeach
        </select>
        @error('position_id')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="user_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Tautkan Akun User (Opsional)
        </label>
        <select
            id="user_id"
            name="user_id"
            class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
            <option value="">-- Tidak ditautkan ke akun user --</option>
            @foreach ($availableUsers as $userAccount)
                <option value="{{ $userAccount->id }}" @selected((int) old('user_id', $employee->user_id ?? 0) === $userAccount->id)>
                    {{ $userAccount->name }} ({{ $userAccount->email }})
                </option>
            @endforeach
        </select>
        <p class="text-xs text-slate-500 mt-1">Satu akun User hanya dapat ditautkan ke satu karyawan.</p>
        @error('user_id')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="employment_type" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Tipe Kepegawaian <span class="text-rose-500">*</span>
        </label>
        <select
            id="employment_type"
            name="employment_type"
            class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
            required
        >
            <option value="permanent" @selected(old('employment_type', $employee->employment_type ?? 'permanent') === 'permanent')>
                Karyawan Tetap (Permanent)
            </option>
            <option value="contract" @selected(old('employment_type', $employee->employment_type ?? '') === 'contract')>
                Karyawan Kontrak (Contract)
            </option>
        </select>
        @error('employment_type')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Status Karyawan <span class="text-rose-500">*</span>
        </label>
        <select
            id="status"
            name="status"
            class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
            required
        >
            <option value="active" @selected(old('status', $employee->status ?? 'active') === 'active')>Aktif</option>
            <option value="inactive" @selected(old('status', $employee->status ?? '') === 'inactive')>Nonaktif</option>
        </select>
        @error('status')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="hire_date" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Tanggal Masuk <span class="text-rose-500">*</span>
        </label>
        <input
            id="hire_date"
            type="date"
            name="hire_date"
            value="{{ old('hire_date', $editing && $employee->hire_date ? $employee->hire_date->format('Y-m-d') : '') }}"
            class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
            required
        >
        @error('hire_date')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="bank_account" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Nomor Rekening Bank
        </label>
        <input
            id="bank_account"
            type="text"
            name="bank_account"
            value="{{ old('bank_account', $employee->bank_account ?? '') }}"
            placeholder="Nomor rekening payroll"
            class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
        @error('bank_account')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="address" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Alamat
        </label>
        <textarea
            id="address"
            name="address"
            rows="3"
            placeholder="Alamat domisili karyawan..."
            class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
        >{{ old('address', $employee->address ?? '') }}</textarea>
        @error('address')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>
