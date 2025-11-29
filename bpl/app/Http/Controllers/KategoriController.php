<?php

namespace App\Http\Controllers;

use App\Models\KategoriDokumen;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Menampilkan semua kategori.
     */
    public function index()
    {
        $kategori = KategoriDokumen::orderBy('id_kategori', 'DESC')->get();

        return view('kategori.index', compact('kategori'));
    }

    /**
     * Form untuk membuat kategori baru.
     */
    public function create()
    {
        return view('kategori.create');
    }

    /**
     * Menyimpan kategori baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'namaKategori' => 'required|string|max:255|unique:kategori_dokumen,nama_kategori',
            'deskripsiKategori' => 'nullable|string|max:500',
        ]);

        KategoriDokumen::create([
            'nama_kategori'     => $request->namaKategori,
            'deskripsi_kategori'=> $request->deskripsiKategori,
        ]);

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Form edit kategori.
     */
    public function edit($id)
    {
        $kategori = KategoriDokumen::findOrFail($id);

        return view('kategori.edit', compact('kategori'));
    }

    /**
     * Update kategori.
     */
    public function update(Request $request, $id)
    {
        $kategori = KategoriDokumen::findOrFail($id);

        $request->validate([
            'namaKategori' => 'required|string|max:255|unique:kategori_dokumen,nama_kategori,' . $id . ',id_kategori',
            'deskripsiKategori' => 'nullable|string|max:500',
        ]);

        $kategori->update([
            'nama_kategori'     => $request->namaKategori,
            'deskripsi_kategori'=> $request->deskripsiKategori,
        ]);

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Menghapus kategori.
     */
    public function destroy($id)
    {
        $kategori = KategoriDokumen::findOrFail($id);
        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
