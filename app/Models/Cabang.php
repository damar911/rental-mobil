<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cabang extends Model
{
    protected $table = 'cabang';
    protected $primaryKey = 'id_cabang';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama_cabang',
        'alamat',
        'kota'
    ];

    public function mobil()
    {
        return $this->hasMany(Mobil::class, 'id_cabang', 'id_cabang');
    }
}
