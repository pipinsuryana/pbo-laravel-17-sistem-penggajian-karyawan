<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-slate-900">Tambah Karyawan</h1>
            <p class="text-xs text-slate-500 hidden sm:block">Daftarkan data karyawan baru dan tautkan akun user bila tersedia</p>
        </div>
    </x-slot>

    <div class="max-w-4xl">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <form action="{{ route('admin.employees.store') }}" method="POST" class="space-y-6">
                @csrf

                @include('admin.employees._form')

                <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                    <button
                        type="submit"
                        class="inline-flex items-center px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 shadow-sm transition"
                    >
                        Simpan Karyawan
                    </button>

                    <a
                        href="{{ route('admin.employees.index') }}"
                        class="inline-flex items-center px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition"
                    >
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
