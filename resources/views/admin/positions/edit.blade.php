<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-slate-900">Edit Jabatan</h1>
            <p class="text-xs text-slate-500 hidden sm:block">Perbarui informasi jabatan {{ $position->name }}</p>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <form action="{{ route('admin.positions.update', $position) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Nama Jabatan <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $position->name) }}"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        required
                    >
                    @error('name')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="base_salary" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Gaji Pokok (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="base_salary"
                        type="number"
                        name="base_salary"
                        value="{{ old('base_salary', (int) $position->base_salary) }}"
                        min="0"
                        step="1000"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        required
                    >
                    @error('base_salary')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Deskripsi
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >{{ old('description', $position->description) }}</textarea>
                    @error('description')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button
                        type="submit"
                        class="inline-flex items-center px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 shadow-sm transition"
                    >
                        Simpan Perubahan
                    </button>

                    <a
                        href="{{ route('admin.positions.index') }}"
                        class="inline-flex items-center px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition"
                    >
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
