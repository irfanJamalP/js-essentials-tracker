<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama_produk' => 'Mechanical Keyboard 75%',
                'kategori' => 'Keyboard',
                'harga' => 750000,
                'stok' => 15,
                'deskripsi' => 'Keyboard mekanikal hot-swap dengan keycap PBT dan lampu latar.',
                'gambar' => null,
            ],
            [
                'nama_produk' => 'Keycap PBT Set',
                'kategori' => 'Aksesoris',
                'harga' => 290000,
                'stok' => 25,
                'deskripsi' => 'Set keycap dye-sub tebal untuk layout ANSI dan 75%.',
                'gambar' => null,
            ],
            [
                'nama_produk' => 'Studio Monitor Headset',
                'kategori' => 'Audio',
                'harga' => 620000,
                'stok' => 12,
                'deskripsi' => 'Headset closed-back dengan detail vokal dan bass seimbang.',
                'gambar' => null,
            ],
            [
                'nama_produk' => 'Desk Mat Glass 3D',
                'kategori' => 'Desk Setup',
                'harga' => 185000,
                'stok' => 30,
                'deskripsi' => 'Alas meja halus anti-slip untuk mouse optik maupun laser.',
                'gambar' => null,
            ],
        ];

        foreach ($items as $item) {
            Product::firstOrCreate(
                ['nama_produk' => $item['nama_produk']],
                $item
            );
        }
    }
}