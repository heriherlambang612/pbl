<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- CARD WELCOME --}}
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="text-lg font-semibold text-gray-800">
                    Selamat datang, {{ Auth::user()->nama ?? Auth::user()->username }}
                </h3>
                <p class="text-gray-600 mt-1">
                    {{Auth::user()->role ?? 'user'}}
                </p>
            </div>

            {{-- GRID MENU --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                {{-- Card List Dokumen --}}
                <a href="{{ route('dokumen.index') }}"
                   class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition block">
                    <h4 class="text-xl font-semibold text-gray-800">Daftar Dokumen</h4>
                    <p class="text-gray-600 mt-2 text-sm">
                        Lihat semua file yang diunggah.
                    </p>
                </a>

                {{-- Card Upload Dokumen --}}
                <a href="{{ route('dokumen.create') }}"
                   class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition block">
                    <h4 class="text-xl font-semibold text-gray-800">Upload Dokumen</h4>
                    <p class="text-gray-600 mt-2 text-sm">
                        Unggah dokumen baru.
                    </p>
                </a>
                
                {{-- Card Klasifikasi Arsip --}}
                {{-- <a href="{{ route('kategori.index') }}"
                   class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition block">
                    <h4 class="text-xl font-semibold text-gray-800">Kategori Arsip</h4>
                    <p class="text-gray-600 mt-2 text-sm">
                        Kelola kategori dokumen.
                    </p>
                </a> --}}

                {{-- Card Log Aktivitas --}}
                {{-- <a href="{{ route('log.index') }}"
                   class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition block">
                    <h4 class="text-xl font-semibold text-gray-800">Log Aktivitas</h4>
                    <p class="text-gray-600 mt-2 text-sm">
                        Riwayat aktivitas pengguna.
                    </p>
                </a>

                {{-- Card Profil Pengguna --}}
                {{-- <a href="{{ route('profile.edit') }}"
                   class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition block">
                    <h4 class="text-xl font-semibold text-gray-800">Profil</h4>
                    <p class="text-gray-600 mt-2 text-sm">
                        Atur informasi akun Anda.
                    </p>
                </a> --}}

            </div>

        </div>
    </div>
</x-app-layout>
