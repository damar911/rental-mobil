<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sewa extends Model
{
    protected $table = 'sewa';
    protected $primaryKey = 'id_sewa';

    protected $fillable = [
        'id_pelanggan',
        'id_mobil',
        'id_karyawan',
        'tanggal_sewa',
        'tanggal_rencana_kembali',
        'tanggal_aktual_kembali',
        'lama_sewa',
        'total_tagihan',
        'denda',
        'status'
    ];
    

    /* ================= RELATION ================= */

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'id_mobil');
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_sewa');
    }

    /* ================= HELPER ================= */

    public function totalDibayar()
    {
        return $this->pembayaran()->sum('jumlah_bayar');
    }

    public function sisaTagihan()
    {
        return ($this->total_tagihan + $this->denda) - $this->totalDibayar();
    }
}
