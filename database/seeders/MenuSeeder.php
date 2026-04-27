<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        Menu::create(['nama_menu' => 'Kopi Senja', 'harga' => 15000, 'deskripsi' => 'Kopi susu gula aren']);
        Menu::create(['nama_menu' => 'Americano', 'harga' => 12000, 'deskripsi' => 'Kopi hitam murni']);
    }
}
