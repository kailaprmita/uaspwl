<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * KETENTUAN 2: Menyediakan fitur CRUD (Create, Read, Update, Delete) untuk Admin.
 * KETENTUAN 6: Menggunakan sistem Validasi untuk memastikan data input aman dan benar.
 */
class MenuController extends Controller
{
    // READ: Menampilkan semua menu
    public function index() {
        $menus = Menu::all();
        return view('admin.kelola-menu', compact('menus'));
    }

    // CREATE: Menyimpan menu baru ke database
    public function store(Request $request) {
        $data = $request->validate([ // PROSES VALIDASI
            'nama_menu' => 'required',
            'harga' => 'required|numeric',
            'deskripsi' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menu-images', 'public');
            $data['image'] = $imagePath;
        }

        Menu::create($data);
        return back()->with('success', 'Menu berhasil ditambah!');
    }

    public function update(Request $request, Menu $menu) {
        $data = $request->validate([
            'nama_menu' => 'required',
            'harga' => 'required|numeric',
            'deskripsi' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $imagePath = $request->file('image')->store('menu-images', 'public');
            $data['image'] = $imagePath;
        }

        $menu->update($data);
        return back()->with('success', 'Menu berhasil diupdate!');
    }

    public function destroy(Menu $menu) {
        // Hapus gambar dari storage jika ada
        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }
        $menu->delete();
        return back()->with('success', 'Menu dihapus!');
    }
}