<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelProduk extends Model
{
    protected $table = 'produks';
    protected $primaryKey = 'produk_id';
    protected $fillable = ['nama_produk', 'harga', 'stok', 'gambar'];
}
