<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Lokasi;
use App\Models\KategoriFasilitas;

class Laporan extends Model
{
    protected $table = 'laporan';
    protected $fillable = [
        'user_id',
        'petugas_id',
        'lokasi_id',
        'kategori_fasilitas_id',
        'nama_fasilitas',
        'judul',
        'deskripsi',
        'foto',
        'status',
        'catatan_penanganan',
        'tanggal_selesai',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }
    public function kategori()
    {
        return $this->belongsTo(KategoriFasilitas::class, 'kategori_fasilitas_id');
    }
    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
