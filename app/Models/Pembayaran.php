<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_sewa',
        'tanggal_bayar',
        'jumlah_bayar',
        'metode_pembayaran',
        'jenis_pembayaran',
        'status_pembayaran'
    ];

    public function sewa()
    {
        return $this->belongsTo(Sewa::class, 'id_sewa');
    }
}
