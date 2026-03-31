<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class LaporanKeuanganController extends Controller
{
    public function index(Request $request)
{
    $query = Transaksi::where('status', 'diambil');

    // FILTER TANGGAL
    if ($request->dari && $request->sampai) {
        $query->whereBetween('created_at', [
            $request->dari . ' 00:00:00',
            $request->sampai . ' 23:59:59'
        ]);
    }

    // CLONE QUERY supaya tidak bentrok
    $queryTotal = clone $query;
    $queryTrend = clone $query;

    // TOTAL
    $totalTransaksi  = $queryTotal->count();
    $totalPendapatan = $queryTotal->sum('total_bayar') ?? 0;
    $totalModal      = $queryTotal->sum('harga_modal') ?? 0;
    $totalKeuntungan = $totalPendapatan - $totalModal;

    // 🔥 TREND PER BULAN (ikut filter tanggal juga)
    $trend = $queryTrend
        ->select(
            DB::raw('YEAR(created_at) as tahun'),
            DB::raw('MONTH(created_at) as bulan'),
            DB::raw('SUM(total_bayar) as total')
        )
        ->groupBy('tahun', 'bulan')
        ->orderBy('tahun')
        ->orderBy('bulan')
        ->get();

    $bulanLabels = [];
    $dataPendapatan = [];

    foreach ($trend as $item) {
        $bulanLabels[] = date('M Y', mktime(0, 0, 0, $item->bulan, 1, $item->tahun));
        $dataPendapatan[] = $item->total;
    }

    $transaksi = $query->latest()->get();

    return view('laporan.index', compact(
        'totalTransaksi',
        'totalPendapatan',
        'totalModal',
        'totalKeuntungan',
        'transaksi',
        'bulanLabels',
        'dataPendapatan'
    ));
}
}