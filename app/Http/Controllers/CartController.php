<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $keranjang = session()->get('keranjang', []);
        return view('user.keranjang', compact('keranjang'));
    }

    public function add($id)
    {
        $menu = Menu::findOrFail($id);
        $keranjang = session()->get('keranjang', []);

        if(isset($keranjang[$id])) {
            $keranjang[$id]['quantity']++;
        } else {
            $keranjang[$id] = [
                "nama" => $menu->nama_menu,
                "quantity" => 1,
                "harga" => $menu->harga,
            ];
        }

        session()->put('keranjang', $keranjang);
        return redirect()->back()->with('success', 'Menu berhasil ditambahkan!');
    }

    public function remove(Request $request)
    {
        if($request->id) {
            $keranjang = session()->get('keranjang');
            if(isset($keranjang[$request->id])) {
                unset($keranjang[$request->id]);
                session()->put('keranjang', $keranjang);
            }
            return redirect()->back()->with('success', 'Menu dihapus dari keranjang!');
        }
    }

    public function checkout(Request $request)
    {
        $keranjang = session()->get('keranjang');

        if(!$keranjang) {
            return redirect()->back()->with('error', 'Keranjang Anda kosong!');
        }

        $total = 0;
        $rincian = "";
        
        // Gabungkan daftar menu menjadi satu teks string agar mudah disimpan di 1 tabel
        foreach($keranjang as $details) {
            $total += $details['harga'] * $details['quantity'];
            $rincian .= $details['nama'] . " (" . $details['quantity'] . "), ";
        }
        
        // Hapus koma terakhir
        $rincian = rtrim($rincian, ", ");

        // Simpan ke tabel orders
        Order::create([
            'user_id' => auth()->id(),
            'rincian_pesanan' => $rincian,
            'catatan' => $request->catatan,
            'total_harga' => $total,
            'status' => 'pending'
        ]);

        session()->forget('keranjang');

        return redirect('/orders')->with('success', 'Pesanan berhasil dibuat!');
    }
}
