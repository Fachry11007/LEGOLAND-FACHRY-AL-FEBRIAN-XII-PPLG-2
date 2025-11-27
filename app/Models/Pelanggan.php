<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggans';
    protected $primaryKey = 'pelanggan_id';
    protected $fillable = ['nama_pelanggan', 'alamat', 'nomor_telepon'];

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'pelanggan_id', 'pelanggan_id');
    }
}
