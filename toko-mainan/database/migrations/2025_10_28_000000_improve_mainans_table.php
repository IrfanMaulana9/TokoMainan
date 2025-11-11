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
        Schema::table('mainans', function (Blueprint $table) {
            // Tambah index untuk search dan filter yang lebih cepat
            $table->index('kategori');
            $table->index('featured');
            $table->index('created_at');

            // SQLite tidak mendukung fulltext index
            if (Schema::connection(null)->getConnection()->getDriverName() === 'mysql') {
                $table->fullText(['nama', 'deskripsi']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mainans', function (Blueprint $table) {
            $table->dropIndex(['kategori']);
            $table->dropIndex(['featured']);
            $table->dropIndex(['created_at']);

            if (Schema::connection(null)->getConnection()->getDriverName() === 'mysql') {
                $table->dropFullText(['nama', 'deskripsi']);
            }
        });
    }
};
