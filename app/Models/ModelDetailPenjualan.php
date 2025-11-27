<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelDetailPenjualan extends Model
{
    protected $table = 'detail_penjualans';
    protected $primaryKey = 'detail_id';
    public $timestamps = true;

    protected $fillable = [
        'penjualan_id',
        'produk_id',
        'jumlah',
        'subtotal',
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'penjualan_id');
    }

    public function produk()
    {
        return $this->belongsTo(ModelProduk::class, 'produk_id');
    }
}
