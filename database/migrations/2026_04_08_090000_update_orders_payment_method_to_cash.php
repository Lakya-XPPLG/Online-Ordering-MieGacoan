<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE `orders` MODIFY `metode_pembayaran` ENUM('bayar_di_kasir','qris','cash') NOT NULL DEFAULT 'cash';");
        } else {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('metode_pembayaran', 20)->default('cash')->change();
            });
        }

        DB::table('orders')
            ->where('metode_pembayaran', 'bayar_di_kasir')
            ->update(['metode_pembayaran' => 'cash']);

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE `orders` MODIFY `metode_pembayaran` ENUM('cash','qris') NOT NULL DEFAULT 'cash';");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE `orders` MODIFY `metode_pembayaran` ENUM('bayar_di_kasir','qris','cash') NOT NULL DEFAULT 'bayar_di_kasir';");
        } else {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('metode_pembayaran', 20)->default('bayar_di_kasir')->change();
            });
        }

        DB::table('orders')
            ->where('metode_pembayaran', 'cash')
            ->update(['metode_pembayaran' => 'bayar_di_kasir']);

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE `orders` MODIFY `metode_pembayaran` ENUM('bayar_di_kasir','qris') NOT NULL DEFAULT 'bayar_di_kasir';");
        }
    }
};
