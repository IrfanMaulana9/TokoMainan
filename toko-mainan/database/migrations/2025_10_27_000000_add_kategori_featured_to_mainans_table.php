<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mainans', function (Blueprint $table) {
            $table->string('kategori')->default('Lainnya')->after('gambar');
            $table->boolean('featured')->default(false)->after('kategori');
        });
    }

    public function down(): void
    {
        Schema::table('mainans', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'featured']);
        });
    }
};
