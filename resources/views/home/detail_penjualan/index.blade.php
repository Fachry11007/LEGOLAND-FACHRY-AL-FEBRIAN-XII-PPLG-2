@extends('layouts.master')

@section('content')
<div class="content-wrapper" style="margin-top: 56px;">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Data Detail Penjualan</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Data Detail Penjualan</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Daftar Detail Penjualan</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        {{ session('success') }}
                    </div>
                @endif

                <table id="detailPenjualanTable" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>ID</th>
                    <th>Penjualan ID</th>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                  </tr>
                  </thead>
                  <tbody>
                  @forelse($detailPenjualan as $detail)
                  <tr>
                    <td>{{ $detail->produk_id }}</td>
                    <td>{{ $detail->penjualan_id }}</td>
                    <td>{{ $detail->produk->nama_produk ?? 'N/A' }}</td>
                    <td>{{ $detail->harga }}</td>
                    <td>{{ $detail->jumlah }}</td>
                    <td>Rp {{ number_format($detail->penjualan->total, 0, ',', '.') }}</td>
                    <td>
                      <a href="{{ route('detail_penjualan.struk', $detail->produk_id) }}" class="btn btn-info btn-sm">
                        <i class="fas fa-eye"></i> Lihat Struk
                      </a>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="7" class="text-center">Tidak ada data detail penjualan</td>
                  </tr>
                  @endforelse
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
@endsection

@section('scripts')
<script>
  $(function () {
    $("#detailPenjualanTable").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "searching": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#detailPenjualanTable_wrapper .col-md-6:eq(0)');
  });
</script>
@endsection
