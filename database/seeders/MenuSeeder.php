<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            // Makanan
            [
                'nama_produk' => 'Mie Gacoan Original',
                'kategori' => 'makanan',
                'harga' => 15000,
                'stok' => 50,
                'is_available' => true,
                'has_spice_levels' => true,
            ],
            [
                'nama_produk' => 'Mie Gacoan Pedas',
                'kategori' => 'makanan',
                'harga' => 17000,
                'stok' => 45,
                'is_available' => true,
                'has_spice_levels' => true,
            ],
            [
                'nama_produk' => 'Mie Gacoan Seafood',
                'kategori' => 'makanan',
                'harga' => 20000,
                'stok' => 30,
                'is_available' => true,
                'has_spice_levels' => true,
            ],
            [
                'nama_produk' => 'Mie Gacoan Ayam',
                'kategori' => 'makanan',
                'harga' => 18000,
                'stok' => 8, // Stok terbatas
                'is_available' => true,
                'has_spice_levels' => true,
            ],

            // Minuman
            [
                'nama_produk' => 'Es Teh Manis',
                'kategori' => 'minuman',
                'harga' => 5000,
                'stok' => 100,
                'is_available' => true,
                'has_spice_levels' => false,
            ],
            [
                'nama_produk' => 'Es Jeruk',
                'kategori' => 'minuman',
                'harga' => 7000,
                'stok' => 80,
                'is_available' => true,
                'has_spice_levels' => false,
            ],
            [
                'nama_produk' => 'Jus Alpukat',
                'kategori' => 'minuman',
                'harga' => 12000,
                'stok' => 25,
                'is_available' => true,
                'has_spice_levels' => false,
            ],
            [
                'nama_produk' => 'Air Mineral',
                'kategori' => 'minuman',
                'harga' => 3000,
                'stok' => 0, // Habis
                'is_available' => false,
                'has_spice_levels' => false,
            ],

            // Snack
            [
                'nama_produk' => 'Kerupuk Udang',
                'kategori' => 'snack',
                'harga' => 8000,
                'stok' => 60,
                'is_available' => true,
                'has_spice_levels' => false,
            ],
            [
                'nama_produk' => 'Tahu Crispy',
                'kategori' => 'snack',
                'harga' => 10000,
                'stok' => 40,
                'is_available' => true,
                'has_spice_levels' => false,
            ],
            [
                'nama_produk' => 'Bakwan Jagung',
                'kategori' => 'snack',
                'harga' => 9000,
                'stok' => 5, // Stok terbatas
                'is_available' => true,
                'has_spice_levels' => false,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
