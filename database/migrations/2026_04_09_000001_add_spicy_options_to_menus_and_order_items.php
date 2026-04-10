<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->boolean('has_spice_levels')->default(false)->after('is_available');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->unsignedTinyInteger('spice_level')->nullable()->after('jumlah');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('spice_level');
        });

        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn('has_spice_levels');
        });
    }
};
