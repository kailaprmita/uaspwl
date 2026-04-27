<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;

/*
|--------------------------------------------------------------------------
| Web Routes - Cafe Senja
|--------------------------------------------------------------------------
| Di sini adalah tempat mendaftarkan semua rute website Anda.
*/

// ==========================================
// 1. HALAMAN UMUM 
// ==========================================
Route::get('/', function () {
    $menus = \App\Models\Menu::latest()->take(6)->get();
    return view('user.beranda', compact('menus'));
});

Route::get('/menu', function () {
    $menus = \App\Models\Menu::all();
    return view('user.menu', compact('menus'));
});

// Proses kirim saran dari form di beranda
Route::post('/kirim-saran', function (Illuminate\Http\Request $request) {
    $request->validate([
        'nama' => 'required',
        'email' => 'required|email',
        'pesan' => 'required',
    ]);
    \App\Models\Saran::create($request->all());
    return back()->with('success', 'Saran Anda berhasil dikirim! Terima kasih.');
});


// ==========================================
// 2. AUTHENTICATION (Login & Register)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
    Route::get('/register', function () { return view('auth.register'); });
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');


// ==========================================
// 3. FITUR PELANGGAN (Harus Login)
// ==========================================
Route::middleware('auth')->group(function () {
    
    // Fitur Keranjang Belanja
    Route::get('/keranjang', [CartController::class, 'index']);
    Route::get('/add-to-cart/{id}', [CartController::class, 'add']);
    Route::delete('/remove-from-cart', [CartController::class, 'remove']);
    Route::post('/checkout', [CartController::class, 'checkout']);

    // Daftar Pesanan Saya (History)
    Route::get('/orders', function () {
        $orders = \App\Models\Order::where('user_id', auth()->id())->latest()->get();
        return view('user.orders', compact('orders'));
    });
});


// ==========================================
// 4. HALAMAN ADMIN (Role Admin)
// ==========================================
Route::prefix('admin')->middleware('auth')->group(function () {
    
    // Dashboard & Statistik
    Route::get('/', [AdminController::class, 'dashboard']);
    
    // CRUD Menu Kopi (Tambah, Edit, Hapus)
    Route::resource('menus', MenuController::class);
    
    // Kelola Pesanan Masuk
    Route::get('/orders', [AdminController::class, 'pesanan']);
    Route::post('/orders/konfirmasi/{id}', [AdminController::class, 'konfirmasi']);
    
});