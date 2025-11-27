@extends('layouts.master')

@section('content')
<div class="content-wrapper" style="margin-top: 56px;">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Tambah Penjualan</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('penjualan.index') }}">Penjualan</a></li>
              <li class="breadcrumb-item active">Tambah</li>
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
                <h3 class="card-title">Form Tambah Penjualan</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form action="{{ route('penjualan.store') }}" method="POST">
                            @if($errors->any())
                            <div class="alert alert-danger">
                              <ul>
                                @foreach($errors->all() as $error)
                                  <li>{{ $error }}</li>
                                @endforeach
                              </ul>
                            </div>
                            @endif
                  @csrf
                  <div class="form-group">
                    <label for="pelanggan_id">Pelanggan</label>
                    <select name="pelanggan_id" id="pelanggan_id" class="form-control" required>
                      <option value="">-- Pilih Pelanggan --</option>
                      @foreach($pelanggans as $pelanggan)
                        <option value="{{ $pelanggan->pelanggan_id }}">{{ $pelanggan->nama_pelanggan }}</option>
                      @endforeach
                    </select>
                  </div>

                  <div class="form-group">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" class="form-control" required>
                  </div>

                  <div class="form-group">
                    <label>Produk</label>
                    <div id="produk-container">
                      <div class="produk-item row">
                        <div class="col-md-4">
                          <select name="produk_id[]" class="form-control produk-select" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($produks as $produk)
                              <option value="{{ $produk->produk_id }}" data-harga="{{ $produk->harga }}" data-stok="{{ $produk->stok }}">{{ $produk->nama_produk }}</option>
                            @endforeach
                          </select>
                          <small>Stok: <span class="stok-value">0</span></small>
                        </div>
                        <div class="col-md-3">
                          <input type="number" name="jumlah[]" class="form-control jumlah-input" placeholder="Jumlah" min="1" required>
                          <div class="error-msg text-danger" style="display:none;">Jumlah melebihi stok!</div>
                        </div>
                        <div class="col-md-3">
                          <input type="hidden" name="harga[]" class="harga-input">
                          <button type="button" class="btn btn-danger remove-produk">Hapus</button>
                        </div>
                      </div>
                    </div>
                    <button type="button" id="add-produk" class="btn btn-primary mt-2">Tambah Produk</button>
                  </div>

                  <div class="form-group">
                    <label for="total">Total</label>
                    <input type="text" name="total" id="total" class="form-control" readonly>
                    <small class="form-text text-info">Diskon 30% jika total pembelian >= Rp 500.000</small>
                  </div>

                  <button type="submit" class="btn btn-success">Simpan</button>
                  <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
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
$(document).ready(function() {
    let submitBtn = $('button[type="submit"]');

    function checkValidity() {
        let allValid = true;
        $('.produk-item').each(function() {
            const stok = parseInt($(this).find('.stok-value').text()) || 0;
            const jumlah = parseInt($(this).find('.jumlah-input').val()) || 0;
            const errorMsg = $(this).find('.error-msg');
            if (jumlah > stok && stok > 0) {
                errorMsg.show();
                allValid = false;
            } else {
                errorMsg.hide();
            }
        });
        submitBtn.prop('disabled', !allValid);
        return allValid;
    }

    function updateTotal() {
        if (checkValidity()) {
            let total = 0;
            $('.produk-item').each(function() {
                const jumlah = parseInt($(this).find('.jumlah-input').val()) || 0;
                const harga = parseFloat($(this).find('.harga-input').val()) || 0;
                total += jumlah * harga;
            });
            if (total >= 500000) {
                total *= 0.7;
            }
            $('#total').val('Rp ' + total.toLocaleString('id-ID'));
        } else {
            $('#total').val('');
        }
    }

    $(document).on('change', '.produk-select', function() {
        const selectedOption = $(this).find('option:selected');
        const harga = selectedOption.data('harga') || 0;
        const stok = selectedOption.data('stok') || 0;
        $(this).closest('.produk-item').find('.harga-input').val(harga);
        $(this).closest('.produk-item').find('.stok-value').text(stok);
        $(this).closest('.produk-item').find('.jumlah-input').attr('max', stok);
        updateTotal();
    });

    $(document).on('input', '.jumlah-input', updateTotal);

    $('#add-produk').click(function() {
        const newItem = $('.produk-item').first().clone();
        newItem.find('select').val('');
        newItem.find('input').val('');
        newItem.find('.stok-value').text('0');
        newItem.find('.error-msg').hide();
        newItem.find('.remove-produk').show();
        $('#produk-container').append(newItem);
    });

    $(document).on('click', '.remove-produk', function() {
        $(this).closest('.produk-item').remove();
        updateTotal();
    });

    $('.remove-produk').first().hide();
});
</script>
@endsection
