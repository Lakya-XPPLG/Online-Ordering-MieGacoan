<?php

namespace Database\Seeders;

use App\Models\Table;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 10 tables
        for ($i = 1; $i <= 10; $i++) {
            Table::create([
                'table_number' => (string) $i,
                'status' => 'available',
            ]);
        }
    }
}
