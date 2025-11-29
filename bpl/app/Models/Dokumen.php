<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    protected $table = 'dokumen';
    protected $primaryKey = 'id_dokumen';

    protected $fillable = [
        'judul_dokumen',
        'nomor_dokumen',
        'id_kategori',
        'id_user',
        'tanggal_dokumen',
        'file_path',
        'status',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriDokumen::class, 'id_kategori', 'id_kategori');
    }
}
