<?php

namespace App\Http\Controllers;
use App\Models\Transaksi;
use App\Models\Customer;
use App\Models\Member;
use App\Models\Service;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $transaksis = Transaksi::with(['customer.member', 'service'])

        ->when($request->search, function ($query, $search) {
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('cust', 'like', "%{$search}%");
            })
            ->orWhereHas('service', function ($q) use ($search) {
                $q->where('nama_service', 'like', "%{$search}%");
            });
        })

        ->when($request->tipe, function ($query, $tipe) {
            if ($tipe == 'member') {
                $query->whereHas('customer.member');
            } elseif ($tipe == 'nonmember') {
                $query->whereDoesntHave('customer.member');
            }
        })

        ->orderBy('created_at', 'desc')
        ->paginate(10);

    return view('transaksi.index', compact('transaksis'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::all();
        $services  = Service::all();
        return view('transaksi.create', compact('customers', 'services'));
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $request->validate([
        'service_id' => 'required|exists:services,id',
        'berat'      => 'required|numeric',
        'status'     => 'required|in:proses,selesai,diambil',
        'tanggal'    => 'required|date',
        'telp'       => 'nullable|string'
    ]);

    // =========================
    // CEK CUSTOMER BARU / LAMA
    // =========================

    if ($request->filled('nama')) {

        $customer = Customer::create([
            'cust'   => $request->nama,
            'telp'   => $request->telp,
            'alamat' => $request->alamat,
        ]);

        if ($request->jenis_pelanggan == 'member') {
            Member::create([
            'customer_id' => $customer->id,
            'kode_member' => 'MBR-' . str_pad(Member::count() + 1, 4, '0', STR_PAD_LEFT)
            ]);
        }

    } else {

        $request->validate([
            'customer_id' => 'required|exists:customers,id'
        ]);

        $customer = Customer::with('member')
                    ->findOrFail($request->customer_id);
    }

    // =========================
    // HITUNG TOTAL
    // =========================

    $service = Service::findOrFail($request->service_id);
    $total = $service->harga * $request->berat;

    if ($customer->member) {
        $total *= 0.9;
    }

    Transaksi::create([
        'customer_id' => $customer->id,
        'service_id'  => $service->id,
        'berat'       => $request->berat,
        'total_bayar' => $total,
        'status'      => $request->status,
        'tanggal'     => $request->tanggal,
    ]);

    return redirect()
        ->route('transaksi.index')
        ->with('success', 'Transaksi berhasil ditambahkan');
}
    /**
     * Display the specified resource.
     */
    public function show(Transaksi $transaksi)
    {
        return view('transaksi.show', compact('transaksi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaksi $transaksi)
    {
        $customers = Customer::all();
        $services  = Service::all();
        return view('transaksi.edit', compact('transaksi', 'customers', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaksi $transaksi)
{
    $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'service_id'  => 'required|exists:services,id',
        'berat'       => 'required|numeric',
        'status'      => 'required|in:proses,selesai,diambil',
        'tanggal'     => 'required|date',
    ]);

    // Ambil customer + relasi member
    $customer = Customer::with('member')
                ->findOrFail($request->customer_id);

    // Ambil service
    $service = Service::findOrFail($request->service_id);

    // Hitung ulang total
    $total = $service->harga * $request->berat;

    // Jika member → diskon 10%
    if ($customer->member) {
        $total *= 0.9;
    }

    // Update transaksi
    $transaksi->update([
        'customer_id' => $customer->id,
        'service_id'  => $service->id,
        'berat'       => $request->berat,
        'total_bayar' => $total,
        'status'      => $request->status,
        'tanggal'     => $request->tanggal,
    ]);

    return redirect()
        ->route('transaksi.index')
        ->with('success', 'Transaksi berhasil diperbarui.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
