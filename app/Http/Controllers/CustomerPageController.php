<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Transaksi;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;

class CustomerPageController extends Controller
{
    public function index()
    {
        return view('customer-page.index');
    }

    public function create()
    {
        $services = Service::all();
        return view('customer-page.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id'     => 'required|exists:services,id',
            'berat'          => 'required|numeric|min:1',
            'total_bayar'    => 'required|numeric|min:0',
            'tanggal_jemput' => 'required|date|after:today',
            'alamat_jemput'  => 'required|string',
            'catatan'        => 'nullable|string',
        ]);

        $customer = Customer::where('user_id', Auth::id())->firstOrFail();

        Transaksi::create([
            'customer_id' => $customer->id,
            'service_id'  => $request->service_id,
            'berat'       => $request->berat,
            'total_bayar' => $request->total_bayar,
            'tanggal'     => $request->tanggal_jemput,
            'status'      => 'proses',
        ]);

        // ✅ Redirect pakai URL langsung, bukan route name
        return redirect('/')->with('success', 'Pesanan berhasil dikirim!');
    }
}