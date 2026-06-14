<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema; // ← Ditambahkan untuk mengontrol proteksi database

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin Utama Syfa (Otomatis dibuat/diperbarui dengan role admin)
        User::updateOrCreate(
            ['email' => 'syfaa3832@gmail.com'],
            [
                'name' => 'Syfa Admin',
                'password' => bcrypt('Syfa.030904'),
                'role' => 'admin',
            ]
        );

        // 2. Matikan proteksi foreign key sementara agar terhindar dari error SQLSTATE[42000]
        Schema::disableForeignKeyConstraints();
        Product::truncate();
        Schema::enableForeignKeyConstraints(); // Hidupkan kembali proteksi jaminan integritas data

        // 3. Suntikkan 6 Data Produk Baru Lengkap dengan Kolom Gambar (image_url)
        $products = [
            [
                'name' => 'Laptop Manufacturing Pro X1',
                'description' => 'Laptop spesifikasi tinggi khusus untuk rendering CAD, CAM, dan simulasi industri manufaktur berat.',
                'price' => 18500000.00,
                'image_url' => 'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=500&auto=format&fit=crop&q=60',
            ],
            [
                'name' => 'Smart CNC Controller Module',
                'description' => 'Modul kontroler mesin CNC otomatis berbasis IoT dengan akurasi mikro untuk lini produksi pabrik.',
                'price' => 7250000.00,
                'image_url' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=500&auto=format&fit=crop&q=60',
            ],
            [
                'name' => 'Industrial Router Secure Firewall',
                'description' => 'Router jaringan kelas industri dengan enkripsi hardware untuk melindungi mesin pabrik dari intrusi luar.',
                'price' => 4200000.00,
                'image_url' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=500&auto=format&fit=crop&q=60',
            ],
            [
                'name' => 'Mesin 3D Printer Delta High-Speed',
                'description' => 'Printer 3D kecepatan tinggi untuk pembuatan prototipe komponen mekanik manufaktur secara presisi.',
                'price' => 9500000.00,
                'image_url' => 'https://images.unsplash.com/photo-1615811361523-6bd03d7748e7?w=500&auto=format&fit=crop&q=60',
            ],
            [
                'name' => 'Sensor Autopilot Otomasi Pabrik',
                'description' => 'Sensor proximity dan pemindai laser untuk lengan robotik otomatis pada conveyor belt produksi.',
                'price' => 2100000.00,
                'image_url' => 'https://images.unsplash.com/photo-1616401784845-180882ba9ba8?w=500&auto=format&fit=crop&q=60',
            ],
            [
                'name' => 'Server Rack Lab Cyber Security',
                'description' => 'Server storage 1U terintegrasi untuk menampung log deteksi serangan siber dan arsitektur simulasi web.',
                'price' => 24000000.00,
                'image_url' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=500&auto=format&fit=crop&q=60',
            ],
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }
    }
}