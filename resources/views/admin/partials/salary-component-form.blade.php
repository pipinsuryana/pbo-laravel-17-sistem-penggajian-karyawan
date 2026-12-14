@php
    $editing = isset($item);
@endphp

<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Nama {{ $singularTitle }} <span class="text-rose-500">*</span>
        </label>
        <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name', $item->name ?? '') }}"
            placeholder="Contoh: {{ $placeholderName }}"
            class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
            required
        >
        @error('name')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="type" class="block text-sm font-semibold text-slate-700 mb-1.5">
                Jenis Perhitungan <span class="text-rose-500">*</span>
            </label>
            <select
                id="type"
                name="type"
                class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                required
            >
                <option value="fixed" @selected(old('type', $item->type ?? 'fixed') === 'fixed')>
                    Nominal Tetap (Fixed - Rp)
                </option>
                <option value="percentage" @selected(old('type', $item->type ?? '') === 'percentage')>
                    Persentase Gaji Pokok (%)
                </option>
            </select>
            @error('type')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="amount" class="block text-sm font-semibold text-slate-700 mb-1.5">
                Nominal / Persentase <span class="text-rose-500">*</span>
            </label>
            <input
                id="amount"
                type="number"
                name="amount"
                value="{{ old('amount', $editing ? (float) $item->amount : '') }}"
                min="0"
                step="0.01"
                placeholder="Contoh: 250000 atau 5"
                class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                required
            >
            <p class="text-xs text-slate-500 mt-1">Isi angka Rupiah untuk Fixed, atau 0–100 untuk Percentage.</p>
            @error('amount')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="description" class="block text-sm font-semibold text-slate-700 mb-1.5">
            Deskripsi
        </label>
        <textarea
            id="description"
            name="description"
            rows="3"
            placeholder="Keterangan singkat komponen {{ strtolower($singularTitle) }}..."
            class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
        >{{ old('description', $item->description ?? '') }}</textarea>
        @error('description')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="pt-1">
        <label class="inline-flex items-center gap-2.5 cursor-pointer">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                @checked((bool) old('is_active', $item->is_active ?? true))
                class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
            >
            <span class="text-sm font-medium text-slate-700">
                Aktif (diikutsertakan dalam proses penggajian otomatis)
            </span>
        </label>
        @error('is_active')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>
