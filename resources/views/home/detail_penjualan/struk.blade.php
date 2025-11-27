@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Struk Penjualan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('detail_penjualan.index') }}">Detail Penjualan</a></li>
                        <li class="breadcrumb-item active">Struk</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Struk Penjualan #{{ $penjualan->penjualan_id }}</h3>
                            <div class="card-tools">
                                <button onclick="window.print()" class="btn btn-primary btn-sm">
                                    <i class="fas fa-print"></i> Print
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <h4>TOKO LEGO LAND</h4>
                                <p>Jl. Contoh No. 123, Kota Contoh</p>
                                <p>Telp: (021) 12345678</p>
                                <hr>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6">
                                    <strong>Tanggal:</strong>
                                </div>
                                <div class="col-6 text-right">
                                    {{ \Carbon\Carbon::parse($penjualan->tanggal)->format('d/m/Y H:i') }}
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6">
                                    <strong>Pelanggan:</strong>
                                </div>
                                <div class="col-6 text-right">
                                    {{ $penjualan->pelanggan->nama_pelanggan ?? 'N/A' }}
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6">
                                    <strong>No. Penjualan:</strong>
                                </div>
                                <div class="col-6 text-right">
                                    #{{ $penjualan->penjualan_id }}
                                </div>
                            </div>

                            <hr>

                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-right">Harga</th>
                                        <th class="text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($penjualan->detailPenjualans as $detail)
                                    <tr>
                                        <td>{{ $detail->produk->nama_produk ?? 'N/A' }}</td>
                                        <td class="text-center">{{ $detail->jumlah }}</td>
                                        <td class="text-right">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                        <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <hr>

                            <div class="row">
                                <div class="col-6">
                                    <strong>Total:</strong>
                                </div>
                                <div class="col-6 text-right">
                                    <strong>Rp {{ number_format($penjualan->total, 0, ',', '.') }}</strong>
                                </div>
                            </div>

                            <div class="text-center mt-4">
                                <p>Terima Kasih Atas Kunjungan Anda!</p>
                                <p>Barang yang sudah dibeli tidak dapat dikembalikan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    // Auto print when page loads (optional)
    // window.onload = function() {
    //     window.print();
    // };
</script>
@endsection
