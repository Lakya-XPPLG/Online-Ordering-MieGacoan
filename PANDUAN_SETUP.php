<?php

namespace Database\Seeders;

use App\Models\Table;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Seeder untuk menambah data meja
 * 
 * Gunakan:
 * php artisan db:seed --class=TableSeeder
 * 
 * Atau di DatabaseSeeder.php tambahkan:
 * $this->call(TableSeeder::class);
 * 
 * Kemudian jalankan:
 * php artisan migrate:fresh --seed
 */
class TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // UBAH JUMLAH MEJA SESUAI KEBUTUHAN
        // Misalnya: untuk 20 meja, ubah <= 10 menjadi <= 20
        
        $totalMeja = 10; // Jumlah meja yang akan dibuat
        
        for ($i = 1; $i <= $totalMeja; $i++) {
            Table::create([
                'table_number' => (string) $i,
                'status' => 'available',
            ]);
        }
        
        // Atau jika ingin format custom, gunakan:
        /*
        $tables = ['A1', 'A2', 'A3', 'B1', 'B2', 'B3'];
        foreach ($tables as $tableNumber) {
            Table::create([
                'table_number' => $tableNumber,
                'status' => 'available',
            ]);
        }
        */
    }
}
