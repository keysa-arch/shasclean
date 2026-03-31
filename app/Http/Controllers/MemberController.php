<?php

namespace App\Http\Controllers;
use App\Models\Member;
use App\Models\Customer;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $members = Member::with('customer')
        ->when($request->search, function ($query, $search) {
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('cust', 'like', "%{$search}%");
            });
        })
        ->paginate(10);

    return view('member.index', compact('members'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $customers = Customer::doesntHave('member')->get();
         return view('member.create', compact('customers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $data = $request->validate([
        'customer_id' => 'required|unique:members,customer_id',
    ]);

    // Ambil jumlah member terakhir
    $last = Member::count() + 1;

    // Buat format kode: MBR-0001
    $kode = 'MBR-' . str_pad($last, 4, '0', STR_PAD_LEFT);

    Member::create([
        'customer_id' => $data['customer_id'],
        'kode_member' => $kode,
    ]);

    return redirect()->route('member.index')
                     ->with('success', 'Customer berhasil menjadi member');
}
    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
        return view('member.show', compact('member'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Member $member)
    {
        return view('member.edit',compact('member'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Member $member)
    {
        // Validasi data
        $data = $request->validate([
            'customer_id'        => 'required|exists:customers,id',
        ]);

        // Update data langsung
        $member->update($data);

        return redirect()->route('member.index')->with('success', 'Data customer berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Member $member)
    {

        $member->delete();

        return redirect()->route('member.index')->with('success', 'Data customer berhasil dihapus.');
    }
}
