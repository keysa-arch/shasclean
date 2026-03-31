@extends('adminlte::page')

@section('title', 'Tambah Transaksi')

@section('content_header')
<h1 class="mb-3">Tambah Transaksi</h1>
@stop

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title">Form Transaksi</h3>
    </div>

    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf

        <div class="card-body">

            {{-- ================= CUSTOMER SECTION ================= --}}
            <h5 class="text-muted mb-3">Data Customer</h5>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Jenis Input Customer</label>
                        <select id="mode_customer" class="form-control">
                            <option value="lama">Pilih Customer Lama</option>
                            <option value="baru">Tambah Customer Baru</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- CUSTOMER LAMA --}}
            <div id="customer_lama">
                <div class="form-group">
                    <label>Customer</label>
                    <select name="customer_id" class="form-control">
                        <option value="">-- Pilih Customer --</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">
                                {{ $customer->cust }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- CUSTOMER BARU --}}
            <div id="customer_baru" style="display:none;">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Jenis Pelanggan</label>
                            <select name="jenis_pelanggan" class="form-control">
                                <option value="customer">Customer Biasa</option>
                                <option value="member">Member</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="nama" class="form-control"
                                   placeholder="Masukkan nama customer">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>No HP</label>
                            <input type="text" name="telp" class="form-control"
                                   placeholder="08xxxxxxxxxx">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control"
                                      rows="2"
                                      placeholder="Alamat lengkap"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            {{-- ================= TRANSAKSI SECTION ================= --}}
            <h5 class="text-muted mb-3">Detail Transaksi</h5>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Service</label>
                        <select name="service_id" id="service" class="form-control" required>
                            <option value="">-- Pilih Service --</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}"
                                    data-harga="{{ $service->harga }}">
                                    {{ $service->nama_service }} -
                                    Rp {{ number_format($service->harga,0,',','.') }}/{{ $service->satuan }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label>Berat (kg)</label>
                        <input type="number" name="berat" id="berat"
                               class="form-control" step="0.1" required>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label>Total Bayar</label>
                        <input type="text" name="total_bayar"
                               id="total_bayar"
                               class="form-control font-weight-bold text-primary"
                               readonly>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="proses">Proses</option>
                            <option value="selesai">Selesai</option>
                            <option value="diambil">Diambil</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal"
                               value="{{ date('Y-m-d') }}"
                               class="form-control" required>
                    </div>
                </div>
            </div>

        </div>

        <div class="card-footer text-right">
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                Batal
            </a>
            <button type="submit" class="btn btn-primary">
                Simpan Transaksi
            </button>
        </div>
    </form>
</div>
@stop
@section('js')
<script>
document.addEventListener("DOMContentLoaded", function () {

    const modeCustomer = document.getElementById('mode_customer');
    const customerLama = document.getElementById('customer_lama');
    const customerBaru = document.getElementById('customer_baru');

    function toggleCustomer() {
        if (modeCustomer.value === 'baru') {
            customerLama.style.display = 'none';
            customerBaru.style.display = 'block';
        } else {
            customerLama.style.display = 'block';
            customerBaru.style.display = 'none';
        }
    }

    // jalankan saat pertama load
    toggleCustomer();

    // jalankan saat select berubah
    modeCustomer.addEventListener('change', toggleCustomer);

});

// ===== HITUNG TOTAL =====
    let hargaPerKg = 0;

    const serviceSelect = document.getElementById('service');
    const beratInput = document.getElementById('berat');
    const totalBayarInput = document.getElementById('total_bayar');

    serviceSelect.addEventListener('change', function () {
        const option = this.options[this.selectedIndex];
        hargaPerKg = parseFloat(option.dataset.harga) || 0;
        hitungTotal();
    });

    beratInput.addEventListener('input', function () {
        hitungTotal();
    });

    function hitungTotal() {
        const berat = parseFloat(beratInput.value) || 0;
        const total = berat * hargaPerKg;
        totalBayarInput.value = Math.round(total);
    }
</script>
@stop