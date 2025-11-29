<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Daftar Dokumen</h2>
    </x-slot>

    <div class="p-6">
        Halaman daftar dokumen.
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Daftar Dokumen</h2>
    </x-slot>

    <div class="p-6 bg-white rounded shadow">
        <a href="{{ route('dokumen.create') }}" class="bg-green-600 text-white px-4 py-2 rounded mb-4 inline-block">
            + Upload Dokumen
        </a>

        <table class="w-full border">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Nomor</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>File</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dokumen as $d)
                <tr>
                    <td>{{ $d->judul_dokumen }}</td>
                    <td>{{ $d->nomor_dokumen }}</td>
                    <td>{{ $d->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $d->tanggal_dokumen }}</td>
                    <td>
                        <a href="{{ asset('storage/' . $d->file_path) }}" target="_blank" class="text-blue-600">
                            Lihat File
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>