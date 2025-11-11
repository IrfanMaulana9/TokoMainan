<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data kategori yang sudah ada
        DB::table('mainans')->update(['kategori' => null]);

        // Daftar kategori yang akan ditambahkan
        $kategori = [
            'Robot',
            'Puzzle',
            'Boneka',
            'Kendaraan',
            'Figure',
            'Lego',
        ];

        // Simpan kategori (hanya untuk referensi, karena kategori disimpan sebagai string di tabel mainans)
        foreach ($kategori as $kat) {
            echo "Kategori: $kat\n";
        }
    }
}
