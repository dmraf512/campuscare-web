<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriFasilitas extends Model
{
    protected $table = 'kategori_fasilitas';
    protected $fillable = ['nama', 'keterangan'];

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'kategori_fasilitas_id');
    }
}
