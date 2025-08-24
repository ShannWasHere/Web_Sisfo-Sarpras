<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans';

    protected $fillable = ['barang_id', 'peminjam', 'jumlah', 'tanggal_pinjam'];

    public function barang()
    {
    return $this->belongsTo(Barang::class, 'barang_id');
    }


    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class);
    }
}
