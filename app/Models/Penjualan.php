<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($penjualan) {
            $penjualan->detailPenjualans()->delete();
        });
    }
    protected $table = 'penjualan';
    protected $primaryKey = 'penjualan_id';
    protected $fillable = ['pelanggan_id', 'tanggal', 'total'];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id', 'pelanggan_id');
    }

    public function detailPenjualans()
    {
        return $this->hasMany(\App\Models\ModelDetailPenjualan::class, 'penjualan_id', 'penjualan_id');
    }
}
