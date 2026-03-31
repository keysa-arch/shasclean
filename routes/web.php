<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanKeuanganController;
use App\Http\Controllers\CustomerPageController;
use Illuminate\Support\Facades\Route;

// =============================================
// PUBLIC — halaman utama
// =============================================
Route::get('/', function () {
    $transaksis = collect();

    if (auth()->check() && auth()->user()->role === 'customer') {
        $customer = \App\Models\Customer::where('user_id', auth()->id())->first();
        if ($customer) {
            $transaksis = $customer->transaksis()
                                   ->with('service')
                                   ->latest()
                                   ->get();
        }
    }

    return view('welcome', compact('transaksis'));
})->name('welcome');

// =============================================
// SUPER ADMIN & ADMIN — akses semua fitur
// =============================================
Route::middleware(['auth', 'role:super_admin,admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('customer', CustomerController::class)->except(['destroy']);
    Route::resource('service', ServiceController::class);
    Route::resource('member', MemberController::class);
    Route::resource('transaksi', TransaksiController::class);

    Route::get('/laporan-keuangan', [LaporanKeuanganController::class, 'index'])->name('laporan');

    Route::get('/cek-member/{customer}', function ($customerId) {
        $customer = \App\Models\Customer::with('member')->find($customerId);

        if (!$customer || !$customer->member) {
            return response()->json(['member' => false, 'diskon' => 0]);
        }

        return response()->json(['member' => true, 'diskon' => $customer->member->diskon]);
    })->name('cek.member');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =============================================
// SUPER ADMIN ONLY — hapus akun customer
// =============================================
Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::delete('customer/{customer}', [CustomerController::class, 'destroy'])->name('customer.destroy');
});

// =============================================
// CUSTOMER — landing page & pemesanan
// =============================================
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/home', [CustomerPageController::class, 'index'])->name('customer.index');
    Route::get('/customer-page/create', [CustomerPageController::class, 'create'])->name('customerpage.create');

    Route::get('/customer/transaksi/create', [TransaksiController::class, 'create'])->name('customer.transaksi.create');
    Route::post('/customer/transaksi', [TransaksiController::class, 'store'])->name('customer.transaksi.store');
});

// =============================================
// ✅ STORE PESANAN — hanya butuh auth, tidak role:customer
// (dipindah ke luar agar tidak diblock middleware role)
// =============================================
Route::post('/customer-page/store', [CustomerPageController::class, 'store'])
    ->name('customerpage.store')
    ->middleware(['auth']);

require __DIR__.'/auth.php';