@extends('adminlte::page')

@section('title', 'Struk Laundry')

@section('content')
<div class="d-flex justify-content-center mt-3">

    <div style="width:80mm; font-family: monospace; font-size:12px; padding:5px; border:1px solid #000; box-sizing: border-box;">

        <div class="text-center bold mb-1">
            <strong>SHAS CLEAN</strong><br>
            <small>Struk Transaksi Laundry</small>
        </div>

        <hr style="border-top:1px dashed #000; margin:5px 0;">

        <table style="width:100%; border-collapse: collapse;">
            <tr>
                <td>Customer</td>
                <td style="text-align:right;">{{ $transaksi->customer->nama }}</td>
            </tr>
            <tr>
                <td>Service</td>
                <td style="text-align:right;">{{ $transaksi->service->nama_service }}</td>
            </tr>
            <tr>
                <td>Berat</td>
                <td style="text-align:right;">{{ $transaksi->berat }} Kg</td>
            </tr>
            <tr>
                <td>Status</td>
                <td style="text-align:right;">{{ ucfirst($transaksi->status) }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td style="text-align:right;">{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d-m-Y') }}</td>
            </tr>
        </table>

        <hr style="border-top:1px dashed #000; margin:5px 0;">

        <table style="width:100%; border-collapse: collapse;">
            <tr>
                <td class="bold">Total Bayar</td>
                <td style="text-align:right; font-weight:bold;">Rp {{ number_format($transaksi->total_bayar,0,',','.') }}</td>
            </tr>
        </table>

        <hr style="border-top:1px dashed #000; margin:5px 0;">

        <div class="text-center small mb-1">
            Terima kasih telah menggunakan jasa kami 🙏<br>
            {{ date('d-m-Y') }}
        </div>

        <div class="text-center">
            <button onclick="window.print()" class="btn btn-primary btn-sm">
                <i class="fas fa-print"></i> Cetak
            </button>
        </div>

    </div>

</div>

<style>
@media print {
    body * { visibility: hidden; }
    div[style*="width:80mm"] , div[style*="width:80mm"] * { visibility: visible; }
    div[style*="width:80mm"] { position: absolute; left:0; top:0; }
    button { display:none; }
}
.bold { font-weight:bold; }
</style>
@stop