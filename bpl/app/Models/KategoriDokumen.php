<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriDokumen extends Model
{
    protected $table = 'kategori_dokumen';
    protected $primaryKey = 'id_kategori';
    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    public function dokumen()
    {
        return $this->hasMany(Dokumen::class, 'id_kategori', 'id_kategori');
    }
}
