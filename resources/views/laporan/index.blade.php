@extends('adminlte::page')

@section('title', 'Laporan Keuangan')

@section('content')

<style>
body {
    background: linear-gradient(135deg, #f8fafc, #eef2ff);
}

.soft-card {
    background: white;
    border-radius: 25px;
    padding: 30px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.05);
    transition: 0.3s ease;
}

.soft-card:hover {
    transform: translateY(-6px);
}

.metric-title {
    font-size: 14px;
    color: #64748b;
}

.metric-value {
    font-size: 30px;
    font-weight: bold;
}

.badge-soft {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
}

.badge-up {
    background: #dcfce7;
    color: #16a34a;
}

.badge-down {
    background: #fee2e2;
    color: #dc2626;
}

.insight-box {
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: white;
    border-radius: 25px;
    padding: 25px;
}
</style>

<h2 class="fw-bold mb-4 text-dark">
    💰 Financial Overview
</h2>

 

{{-- INSIGHT SECTION --}}
<div class="insight-box mb-4">
    <h5 class="fw-bold">📊 Insight Keuangan</h5>
    <p>
        @if($totalKeuntungan > 0)
            Keuntungan bisnis kamu sehat dan stabil 💎 
            Pertahankan performa layanan dan promo untuk meningkatkan transaksi.
        @else
            Keuntungan masih rendah. Coba optimalkan harga atau promo member.
        @endif
    </p>
</div>

{{-- CHART --}}
<div class="soft-card">
    <h5 class="fw-bold mb-3">Trend Pendapatan</h5>
    <canvas id="trendChart" height="100"></canvas>
</div>

@stop


@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// 🔥 Animated Counter
const counters = document.querySelectorAll('.counter');

counters.forEach(counter => {
    const updateCount = () => {
        const target = +counter.getAttribute('data-target');
        const count = +counter.innerText;
        const increment = target / 100;

        if(count < target) {
            counter.innerText = Math.ceil(count + increment);
            setTimeout(updateCount, 15);
        } else {
            counter.innerText = target.toLocaleString();
        }
    };
    updateCount();
});

// 🔥 Chart Modern Gradient
var ctx = document.getElementById('trendChart').getContext('2d');

var gradient = ctx.createLinearGradient(0, 0, 0, 400);
gradient.addColorStop(0, 'rgba(99,102,241,0.4)');
gradient.addColorStop(1, 'rgba(99,102,241,0.05)');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($bulanLabels ?? ['Jan','Feb','Mar','Apr']) !!},
        datasets: [{
            label: 'Pendapatan',
            data: {!! json_encode($dataPendapatan ?? [0,0,0,0]) !!},
            borderColor: '#6366f1',
            backgroundColor: gradient,
            fill: true,
            tension: 0.4,
            pointRadius: 5
        }]
    },
    options: {
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>
@stop