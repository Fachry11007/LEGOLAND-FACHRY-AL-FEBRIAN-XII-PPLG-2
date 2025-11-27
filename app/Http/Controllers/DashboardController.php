<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ModelPelanggan;
use App\Models\Penjualan;


class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $totalPelanggan = ModelPelanggan::count();
        $totalPenjualan = Penjualan::count();
        $totalPendapatan = Penjualan::sum('total');


        return view('home.dashboard', compact('totalPelanggan', 'totalPenjualan', 'totalPendapatan'));
    }

}
