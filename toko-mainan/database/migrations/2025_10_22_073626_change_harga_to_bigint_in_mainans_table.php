<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_change_harga_to_bigint_in_mainans_table.php
    public function up(): void
    {
    Schema::table('mainans', function (Blueprint $table) {
        // Perintah untuk mengubah tipe data kolom 'harga' menjadi BIGINT
        $table->bigInteger('harga')->change();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mainans', function (Blueprint $table) {
            //
        });
    }
};
