<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\KategoriDokumen;
use Illuminate\Http\Request;

class DokumenController extends Controller
{
    public function create()
    {
        $kategori = KategoriDokumen::all();
        return view('dokumen.create', compact('kategori'));
    }

    public function index()
    {
        $dokumen = Dokumen::with('kategori')->latest()->get();
        return view('dokumen.index', compact('dokumen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_dokumen'   => 'required|string|max:255',
            'nomor_dokumen'   => 'required|string|max:100',
            'id_kategori'     => 'required',
            'tanggal_dokumen' => 'required|date',
            'file'            => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120'
        ]);

        $file = $request->file('file');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('dokumen', $namaFile, 'public');

        Dokumen::create([
            'judul_dokumen'   => $request->judul_dokumen,
            'nomor_dokumen'   => $request->nomor_dokumen,
            'id_kategori'     => $request->id_kategori,
            'id_user'         => auth()->user()->id_user,
            'tanggal_dokumen' => $request->tanggal_dokumen,
            'file_path'       => $path,
            'status'          => 'aktif'
        ]);

        return redirect()->route('dokumen.index')->with('success', 'Dokumen berhasil diupload');
    }
}