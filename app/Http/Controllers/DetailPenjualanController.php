<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ModelDetailPenjualan;

class DetailPenjualanController extends Controller
{
    /**
     * Menampilkan detail penjualan lengkap.
     */
    public function detail($id)
    {
        $detail = \App\Models\ModelDetailPenjualan::with([
            'penjualan.pelanggan',
            'produk'
        ])->findOrFail($id);

        $pelanggan = $detail->penjualan->pelanggan ?? null;
        $produk = $detail->produk ?? null;
        $jumlah = $detail->jumlah;
        $harga = $produk ? $produk->harga : 0;
        $diskon = $detail->diskon ?? 0;
        $subtotal = $detail->subtotal;
        $total = $subtotal - $diskon;

        return view('detail_penjualan', [
            'pelanggan' => $pelanggan,
            'produk' => $produk,
            'jumlah' => $jumlah,
            'harga' => $harga,
            'diskon' => $diskon,
            'total' => $total,
            'detail' => $detail
        ]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $detailPenjualan = \App\Models\ModelDetailPenjualan::with(['produk'])->get();
        return view('home.detail_penjualan.index', compact('detailPenjualan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
