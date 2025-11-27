<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelPenjualan extends Model
{
    protected $table = 'penjualan';
    protected $primaryKey = 'penjualan_id';
    protected $fillable = ['tanggal', 'pelanggan_id', 'total'];

    public function pelanggan()
    {
        return $this->belongsTo(ModelPelanggan::class, 'pelanggan_id');
    }

    public function detailPenjualans()
    {
        return $this->hasMany(ModelDetailPenjualan::class, 'penjualan_id');
    }
}
