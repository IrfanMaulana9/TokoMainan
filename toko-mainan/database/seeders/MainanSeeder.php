<?php

namespace Database\Seeders;

use App\Models\Mainan;
use Illuminate\Database\Seeder;

class MainanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        
        // Hapus data mainan yang sudah ada
        Mainan::truncate();
        
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        // Data produk mainan per kategori
        $mainans = [
            // Kategori: Robot
            [
                'nama' => 'Robot Transformer Bumblebee',
                'deskripsi' => 'Robot transformer yang dapat berubah menjadi mobil kuning. Dilengkapi dengan senjata dan dapat digerakkan di semua sendi.',
                'harga' => 250000,
                'stok' => 15,
                'kategori' => 'Robot',
                'featured' => true,
                'gambar' => 'mainan/robot-bumblebee.jpg',
            ],
            [
                'nama' => 'Robot Optimus Prime',
                'deskripsi' => 'Robot transformer legendaris yang dapat berubah menjadi truk. Dilengkapi dengan aksesori lengkap dan dapat diposisikan dengan fleksibel.',
                'harga' => 350000,
                'stok' => 10,
                'kategori' => 'Robot',
                'featured' => true,
                'gambar' => 'mainan/robot-optimus.jpg',
            ],
            [
                'nama' => 'Robot Megatron',
                'deskripsi' => 'Robot jahat dari Transformers yang dapat berubah menjadi pistol. Desain detail dengan warna ungu dan hitam yang mencolok.',
                'harga' => 280000,
                'stok' => 8,
                'kategori' => 'Robot',
                'featured' => false,
                'gambar' => 'mainan/robot-megatron.jpg',
            ],

            // Kategori: Puzzle
            [
                'nama' => 'Puzzle 1000 Pieces Landscape',
                'deskripsi' => 'Puzzle dengan 1000 potongan yang menampilkan pemandangan alam yang indah. Cocok untuk mengasah konsentrasi dan kesabaran.',
                'harga' => 120000,
                'stok' => 25,
                'kategori' => 'Puzzle',
                'featured' => true,
                'gambar' => 'mainan/puzzle-landscape.jpg',
            ],
            [
                'nama' => 'Puzzle 3D Gedung Burj Khalifa',
                'deskripsi' => 'Puzzle 3D yang membentuk gedung Burj Khalifa. Terdiri dari 216 potongan dan dilengkapi dengan lampu LED.',
                'harga' => 180000,
                'stok' => 12,
                'kategori' => 'Puzzle',
                'featured' => true,
                'gambar' => 'mainan/puzzle-3d-burj.jpg',
            ],
            [
                'nama' => 'Puzzle 500 Pieces Disney',
                'deskripsi' => 'Puzzle dengan 500 potongan yang menampilkan karakter-karakter Disney favorit. Sempurna untuk anak-anak dan keluarga.',
                'harga' => 85000,
                'stok' => 30,
                'kategori' => 'Puzzle',
                'featured' => false,
                'gambar' => 'mainan/puzzle-disney.jpg',
            ],

            // Kategori: Boneka
            [
                'nama' => 'Boneka Teddy Bear Coklat',
                'deskripsi' => 'Boneka beruang teddy yang lembut dan empuk. Terbuat dari bahan plush berkualitas tinggi, cocok untuk hadiah atau teman tidur.',
                'harga' => 95000,
                'stok' => 40,
                'kategori' => 'Boneka',
                'featured' => true,
                'gambar' => 'mainan/boneka-teddy.jpg',
            ],
            [
                'nama' => 'Boneka Hello Kitty Pink',
                'deskripsi' => 'Boneka Hello Kitty yang menggemaskan dengan warna pink. Dilengkapi dengan pita merah di telinga dan sangat lembut.',
                'harga' => 75000,
                'stok' => 35,
                'kategori' => 'Boneka',
                'featured' => true,
                'gambar' => 'mainan/boneka-hello-kitty.jpg',
            ],
            [
                'nama' => 'Boneka Dinosaurus Hijau',
                'deskripsi' => 'Boneka dinosaurus yang besar dan empuk. Warna hijau cerah dengan detail yang lucu, cocok untuk anak-anak.',
                'harga' => 110000,
                'stok' => 20,
                'kategori' => 'Boneka',
                'featured' => false,
                'gambar' => 'mainan/boneka-dinosaurus.jpg',
            ],

            // Kategori: Kendaraan
            [
                'nama' => 'Mobil Remote Control Ferrari',
                'deskripsi' => 'Mobil RC dengan desain Ferrari yang sporty. Kecepatan tinggi, dapat dikontrol dengan remote, dan dilengkapi dengan baterai.',
                'harga' => 200000,
                'stok' => 18,
                'kategori' => 'Kendaraan',
                'featured' => true,
                'gambar' => 'mainan/mobil-rc-ferrari.jpg',
            ],
            [
                'nama' => 'Mobil Diecast Lamborghini',
                'deskripsi' => 'Mobil diecast skala 1:64 dengan desain Lamborghini yang elegan. Detail sempurna dan dapat dibuka pintu serta bagasi.',
                'harga' => 65000,
                'stok' => 50,
                'kategori' => 'Kendaraan',
                'featured' => false,
                'gambar' => 'mainan/mobil-diecast-lamborghini.jpg',
            ],
            [
                'nama' => 'Helikopter Remote Control',
                'deskripsi' => 'Helikopter RC dengan 4 baling-baling yang dapat terbang stabil. Dilengkapi dengan kamera dan dapat dikendalikan dari jarak jauh.',
                'harga' => 350000,
                'stok' => 8,
                'kategori' => 'Kendaraan',
                'featured' => true,
                'gambar' => 'mainan/helikopter-rc.jpg',
            ],

            // Kategori: Figure
            [
                'nama' => 'Figure One Piece Luffy',
                'deskripsi' => 'Figure Luffy dari anime One Piece dengan detail yang sangat bagus. Dapat diposisikan dengan berbagai pose dan dilengkapi aksesori.',
                'harga' => 150000,
                'stok' => 22,
                'kategori' => 'Figure',
                'featured' => true,
                'gambar' => 'mainan/luffy.jpg',
            ],
            [
                'nama' => 'Figure Dragon Ball Goku',
                'deskripsi' => 'Figure Goku dari Dragon Ball dengan pose pertarungan yang dinamis. Dilengkapi dengan efek energi dan dapat digerakkan di sendi-sendinya.',
                'harga' => 180000,
                'stok' => 16,
                'kategori' => 'Figure',
                'featured' => true,
                'gambar' => 'mainan/goku.jpg',
            ],
            [
                'nama' => 'Figure Naruto Sasuke',
                'deskripsi' => 'Figure Sasuke dari anime Naruto dengan detail wajah yang sempurna. Dilengkapi dengan kunai dan dapat diposisikan dengan fleksibel.',
                'harga' => 140000,
                'stok' => 14,
                'kategori' => 'Figure',
                'featured' => false,
                'gambar' => 'mainan/sasuke.jpg',
            ],

            // Kategori: Lego
            [
                'nama' => 'Lego City Police Station',
                'deskripsi' => 'Set Lego City dengan tema kantor polisi. Terdiri dari 600+ batu bata dan dilengkapi dengan minifigure polisi dan penjahat.',
                'harga' => 450000,
                'stok' => 10,
                'kategori' => 'Lego',
                'featured' => true,
                'gambar' => 'mainan/lego-police-station.jpg',
            ],
            [
                'nama' => 'Lego Star Wars X-Wing Fighter',
                'deskripsi' => 'Set Lego Star Wars dengan model pesawat X-Wing yang detail. Terdiri dari 1000+ batu bata dan dapat digerakkan.',
                'harga' => 550000,
                'stok' => 7,
                'kategori' => 'Lego',
                'featured' => true,
                'gambar' => 'mainan/lego-xwing.jpg',
            ],
            [
                'nama' => 'Lego Creator House',
                'deskripsi' => 'Set Lego Creator dengan tema rumah modern. Terdiri dari 800+ batu bata dan dapat diubah menjadi 3 desain rumah berbeda.',
                'harga' => 380000,
                'stok' => 12,
                'kategori' => 'Lego',
                'featured' => false,
                'gambar' => 'mainan/lego-house.jpg',
            ],
        ];

        // Insert semua data mainan
        foreach ($mainans as $mainan) {
            Mainan::create($mainan);
        }

        $this->command->info('Berhasil menambahkan ' . count($mainans) . ' produk mainan ke database!');
    }
}
