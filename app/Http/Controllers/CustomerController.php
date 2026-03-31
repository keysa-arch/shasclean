<?php

namespace App\Http\Controllers;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
	    //Filter search
        $customers = Customer::query()
            ->when($request->search, function ($query, $search) {
                $query->where('cust', 'like', "%{$search}%");
            })
            ->paginate(10); 

        return view('customer.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi sekaligus simpan hasilnya ke variabel $data
        $data = $request->validate([
            'cust'        => 'required|string|max:255',
            'telp'        => 'required|string|unique:customers|max:20',
            'alamat'      => 'required|string|max:255',
        ]);

        // Simpan data langsung (tanpa perlu definisikan satu-satu)
        Customer::create($data);

        return redirect()->route('customer.index')->with('success', 'Data Customer berhasil ditambahkan.');
    }
    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        return view('customer.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        return view('customer.edit',compact('customer'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        // Validasi data
        $data = $request->validate([
            'cust'        => 'required|string|max:255',
            'telp'        => 'required|string|max:20|unique:customers,telp,'.$customer->id, 
            'alamat'      => 'required|string|max:255',
        ]);

        // Update data langsung
        $customer->update($data);

        return redirect()->route('customer.index')->with('success', 'Data customer berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {

        $customer->delete();

        return redirect()->route('customer.index')->with('success', 'Data customer berhasil dihapus.');
    }
}
