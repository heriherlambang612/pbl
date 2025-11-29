<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Upload Dokumen</h2>
    </x-slot>
    
    <div class="p-6 bg-white rounded shadow">
        <form action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label>Judul Dokumen</label>
                <input type="text" name="judul_dokumen" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label>Nomor Dokumen</label>
                <input type="text" name="nomor_dokumen" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label>Kategori</label>
                <select name="id_kategori" class="w-full border p-2 rounded" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategori as $item)
                        <option value="{{ $item->id_kategori }}">{{ $item->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label>Tanggal Dokumen</label>
                <input type="date" name="tanggal_dokumen" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label>File Dokumen</label>
                <input type="file" name="file" class="w-full border p-2 rounded" required>
            </div>

            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Upload Dokumen
            </button>
        </form>
    </div>
</x-app-layout>