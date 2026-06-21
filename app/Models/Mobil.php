<?php


namespace App\Models;

use App\Models\Sewa;
use App\Models\Cabang;
use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    protected $table = 'mobil';
    protected $primaryKey = 'id_mobil';

    protected $fillable = [
        'id_cabang',
        'no_plat',
        'merek',
        'model',
        'transmisi',
        'tahun',
        'warna',
        'harga_sewa_per_hari',
        'status',
        'foto'
    ];

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang', 'id_cabang');
    }

    public function sewa()
    {
        // Sesuaikan 'id_mobil' dengan nama kolom primary key di tabel mobil Anda
        return $this->hasMany(Sewa::class, 'id_mobil', 'id_mobil');
    }
}
