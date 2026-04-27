<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Menu;
use App\Models\Saran;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUser = User::where('role', 'user')->count();
        $totalMenu = Menu::count();
        $totalSaran = Saran::count();
        $totalOrder = Order::count(); // Tambahkan ini

        // Ambil 5 saran terbaru
        $sarans = Saran::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalUser', 'totalMenu', 'totalSaran', 'totalOrder', 'sarans'));
    }

    public function pesanan()
    {
        // Ambil semua pesanan
        $orders = Order::with('user')->latest()->get();
        return view('admin.pesanan', compact('orders'));
    }

    // Fungsi untuk mengubah status pesanan menjadi Selesai
    public function konfirmasi($id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => 'selesai']);

        return redirect()->back()->with('success', 'Pesanan #' . $id . ' telah dikonfirmasi selesai!');
    }
}
