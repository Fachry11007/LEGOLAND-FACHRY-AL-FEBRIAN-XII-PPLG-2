<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ModelPelanggan;
use App\Models\ModelProduk;
use App\Models\ModelPenjualan;
use App\Models\Penjualan;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penjualans = ModelPenjualan::with('pelanggan')->get();
        return view('home.penjualan.index', compact('penjualans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pelanggans = ModelPelanggan::all();
        $produks = ModelProduk::where('stok', '>', 0)->get();
        return view('home.penjualan.create', compact('pelanggans', 'produks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'pelanggan_id' => 'required|exists:pelanggans,pelanggan_id',
            'produk_id' => 'required|array',
            'produk_id.*' => 'required|exists:produks,produk_id',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer|min:1',
            'harga' => 'required|array',
            'harga.*' => 'required|numeric|min:0',
        ], [
            'harga.*.required' => 'Harga produk wajib diisi. Silakan pilih produk dengan benar.',
            'harga.*.numeric' => 'Harga produk harus berupa angka.',
            'jumlah.*.required' => 'Jumlah produk wajib diisi.',
            'jumlah.*.integer' => 'Jumlah produk harus berupa angka.',
            'produk_id.*.required' => 'Produk wajib dipilih.',
        ]);

        // Check stock availability
        foreach ($request->produk_id as $index => $produkId) {
            $produk = \App\Models\ModelProduk::find($produkId);
            if ($produk->stok < $request->jumlah[$index]) {
                return back()->withErrors(['produk' => 'Stok produk ' . $produk->nama_produk . ' tidak cukup.'])->withInput();
            }
        }

        $penjualan = Penjualan::create([
            'tanggal' => $request->tanggal,
            'pelanggan_id' => $request->pelanggan_id,
            'total' => 0,
        ]);

        $total = 0;
        foreach ($request->produk_id as $index => $produkId) {
            $subtotal = $request->jumlah[$index] * $request->harga[$index];
            $total += $subtotal;
            $penjualan->detailPenjualans()->create([
                'produk_id' => $produkId,
                'jumlah' => $request->jumlah[$index],
                'harga' => $request->harga[$index],

            ]);

            // Kurangi stok produk
            ModelProduk::where('produk_id', $produkId)->decrement('stok', $request->jumlah[$index]);
        }

        if ($total >= 500000) {
            $total *= 0.7;
        }

        $penjualan->update(['total' => $total]);

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $penjualan = ModelPenjualan::with('pelanggan')->findOrFail($id);
        return view('home.penjualan.show', compact('penjualan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $penjualan = ModelPenjualan::findOrFail($id);
        $pelanggans = ModelPelanggan::all();
        return view('home.penjualan.edit', compact('penjualan', 'pelanggans'));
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
        $penjualan = Penjualan::findOrFail($id);
        $penjualan->delete();

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus.');
    }
}
