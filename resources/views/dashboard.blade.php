@extends('adminlte::page')

@section('title', 'Dashboard Laundry')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h2 class="fw-bold">🧺 ShasClean</h2>
</div>
@stop

@section('content')

<style>
body {
    background: linear-gradient(135deg,#f8f9fa,#e9f2ff);
}

.monitor-card {
    border-radius: 20px;
    background: white;
    border: none;
    transition: 0.3s;
}

.monitor-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
}

.table-modern thead {
    background:#f8f9fa;
}


</style>

<div class="row mb-5">

<style>
.aesthetic-card {
    border-radius: 30px;
    padding: 30px;
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(12px);
    background: rgba(255,255,255,0.6);
    border: 1px solid rgba(255,255,255,0.4);
    transition: all 0.4s ease;
    min-height: 170px;   /* 🔥 INI PENTING */
    display: flex;
    align-items: center;
}

.aesthetic-card:hover {
    transform: translateY(-12px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.12);
}

/* Glow background effect */
.aesthetic-card::before {
    content: "";
    position: absolute;
    width: 150px;
    height: 150px;
    border-radius: 50%;
    top: -40px;
    right: -40px;
    filter: blur(50px);
    opacity: 0.6;
}

.card-customer::before { background: #a18cd1; }
.card-member::before { background: #fbc2eb; }
.card-service::before { background: #f6d365; }
.card-transaksi::before { background: #84fab0; }

.aesthetic-icon {
    width:65px;
    height:65px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:24px;
    background: rgba(255,255,255,0.7);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
.aesthetic-card small {
    font-size: 14px;
    letter-spacing: 1px;
    display: block;
    min-height: 22px;   /*  bikin semua judul punya tinggi sama */
}
</style>

    {{-- Customer --}}
    <div class="col-md-3 mb-4">
        <div class="aesthetic-card card-customer shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Total Customers</small>
                    <h2 class="fw-bold mt-2">{{ $totalCustomers }}</h2>
                </div>
                <div class="aesthetic-icon text-purple">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Member --}}
    <div class="col-md-3 mb-4">
        <div class="aesthetic-card card-member shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Total Members</small>
                    <h2 class="fw-bold mt-2">{{ $totalMembers }}</h2>
                </div>
                <div class="aesthetic-icon text-pink">
                    <i class="fas fa-id-card"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Service --}}
    <div class="col-md-3 mb-4">
        <div class="aesthetic-card card-service shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Total Services</small>
                    <h2 class="fw-bold mt-2">{{ $totalServices }}</h2>
                </div>
                <div class="aesthetic-icon text-warning">
                    <i class="fas fa-concierge-bell"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Transaksi --}}
    <div class="col-md-3 mb-4">
        <div class="aesthetic-card card-transaksi shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Total Transaksi</small>
                    <h2 class="fw-bold mt-2">{{ $totalTransaksi }}</h2>
                </div>
                <div class="aesthetic-icon text-success">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ===================== --}}
{{-- FILTER & SEARCH --}}
{{-- ===================== --}}
<div class="monitor-card p-4 shadow-sm mb-4">
    <div class="row">
        <div class="col-md-6">
            <input type="text" id="searchInput" class="form-control" placeholder="🔍 Cari nama customer...">
        </div>
        <div class="col-md-6 text-end">
            <button class="btn btn-outline-warning btn-sm" onclick="filterStatus('proses')">Proses</button>
            <button class="btn btn-outline-info btn-sm" onclick="filterStatus('diambil')">Diambil</button>
            <button class="btn btn-outline-secondary btn-sm" onclick="filterStatus('all')">Semua</button>
        </div>
    </div>
</div>

{{-- ===================== --}}
{{-- ORDER TABLE --}}
{{-- ===================== --}}
<div class="monitor-card p-4 shadow-sm">
    <h5 class="fw-bold mb-3">📋 Order Aktif</h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle table-modern" id="orderTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ordersPending as $index => $order)

                @php
                    $days = \Carbon\Carbon::parse($order->tanggal)->diffInDays(now());
                @endphp

                <tr class="{{ $days > 3 ? 'urgent-row' : '' }}" data-status="{{ $order->status }}">
                    <td>{{ $index+1 }}</td>
                    <td class="customer-name">{{ $order->customer->cust ?? '-' }}</td>
                    <td>{{ $order->service->nama_service ?? '-' }}</td>
                    <td>
                        @if($order->status == 'proses')
                            <span class="badge bg-warning text-dark">Proses</span>
                        @elseif($order->status == 'diambil')
                            <span class="badge bg-info">Diambil</span>
                        @endif

                    </td>
                    <td>{{ \Carbon\Carbon::parse($order->tanggal)->format('d M Y') }}</td>
                </tr>

                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        🎉 Tidak ada order aktif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ===================== --}}
{{-- SCRIPT SEARCH & FILTER --}}
{{-- ===================== --}}
<script>
function filterStatus(status) {
    const rows = document.querySelectorAll("#orderTable tbody tr");
    rows.forEach(row => {
        if(status === 'all') {
            row.style.display = '';
        } else {
            row.style.display = row.dataset.status === status ? '' : 'none';
        }
    });
}

document.getElementById("searchInput").addEventListener("keyup", function() {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#orderTable tbody tr");

    rows.forEach(row => {
        let name = row.querySelector(".customer-name")?.innerText.toLowerCase();
        row.style.display = name && name.includes(value) ? "" : "none";
    });
});
</script>

@stop