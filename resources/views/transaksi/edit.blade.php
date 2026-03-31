@extends('adminlte::page')

@section('title', 'Edit Transaksi')

@section('content_header')
<h1>Edit Transaksi</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- CUSTOMER --}}
            <div class="form-group">
                <label>Customer</label>
                <select name="customer_id" class="form-control" required>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}"
                            {{ $transaksi->customer_id == $customer->id ? 'selected' : '' }}>
                            {{ $customer->cust }}
                        </option>
                    @endforeach
                </select>

                {{-- STATUS MEMBER --}}
                <small class="mt-2 d-block">
                    @if($transaksi->customer->member)
                        <span class="badge badge-success">
                            Member (Diskon 10%)
                        </span>
                    @else
                        <span class="badge badge-secondary">
                            Non Member
                        </span>
                    @endif
                </small>
            </div>

            {{-- SERVICE --}}
            <div class="form-group">
                <label>Service</label>
                <select name="service_id" id="service" class="form-control" required>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}"
                            data-harga="{{ $service->harga }}"
                            {{ $transaksi->service_id == $service->id ? 'selected' : '' }}>
                            {{ $service->nama_service }} - {{ $service->harga }}/{{ $service->satuan }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- BERAT --}}
            <div class="form-group">
                <label>Berat (kg)</label>
                <input type="number" name="berat" id="berat"
                       value="{{ $transaksi->berat }}"
                       class="form-control" step="0.1" required>
            </div>

            {{-- TOTAL --}}
            <div class="form-group">
                <label>Total Bayar</label>
                <input type="number" name="total_bayar" id="total_bayar"
                       value="{{ $transaksi->total_bayar }}"
                       class="form-control" step="0.01" required>
            </div>

            {{-- STATUS --}}
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="baru" {{ $transaksi->status=='baru' ? 'selected' : '' }}>Baru</option>
                    <option value="proses" {{ $transaksi->status=='proses' ? 'selected' : '' }}>Proses</option>
                    <option value="selesai" {{ $transaksi->status=='selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="diambil" {{ $transaksi->status=='diambil' ? 'selected' : '' }}>Diambil</option>
                </select>
            </div>

            {{-- TANGGAL --}}
            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal"
                       value="{{ $transaksi->tanggal }}"
                       class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection

@section('js')
<script>
    const serviceSelect = document.getElementById('service');
    const beratInput = document.getElementById('berat');
    const totalInput = document.getElementById('total_bayar');

    function hitungTotal() {
        const harga = parseFloat(
            serviceSelect.options[serviceSelect.selectedIndex].dataset.harga
        ) || 0;

        const berat = parseFloat(beratInput.value) || 0;
        totalInput.value = Math.round(harga * berat);
    }

    serviceSelect.addEventListener('change', hitungTotal);
    beratInput.addEventListener('input', hitungTotal);
    document.addEventListener('DOMContentLoaded', hitungTotal);
</script>
@endsection
