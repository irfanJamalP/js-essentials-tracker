<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user1 = User::firstOrCreate(
            ['email' => 'irfan@example.com'],
            ['name' => 'Irfan Jamal Passalowongi', 'password' => Hash::make('password123')]
        );

        $user2 = User::firstOrCreate(
            ['email' => 'rina@example.com'],
            ['name' => 'Rina Pratama', 'password' => Hash::make('password123')]
        );

        $items = [
            [
                'nama_produk' => 'Mechanical Keyboard 75%',
                'kategori' => 'Keyboard',
                'harga' => 650000,
                'deskripsi' => 'Keyboard wireless hot-swap dengan switch tactile nyaman untuk coding.',
                'stok' => 15,
            ],
            [
                'nama_produk' => 'Wireless Mouse Ergonomic',
                'kategori' => 'Mouse',
                'harga' => 320000,
                'deskripsi' => 'Mouse ringan dual-mode dengan sensor presisi tinggi.',
                'stok' => 25,
            ],
            [
                'nama_produk' => 'Hoodie Developer Heavyweight',
                'kategori' => 'Apparel',
                'harga' => 245000,
                'deskripsi' => 'Bahan katun fleece tebal yang hangat untuk sesi kerja malam.',
                'stok' => 18,
            ],
            [
                'nama_produk' => 'Desk Mat Minimalist XL',
                'kategori' => 'Desk Setup',
                'harga' => 135000,
                'deskripsi' => 'Alas meja anti-slip tahan air untuk keyboard dan mouse.',
                'stok' => 40,
            ],
        ];

        foreach ($items as $item) {
            Product::firstOrCreate(['nama_produk' => $item['nama_produk']], $item);
        }

        $firstProduct = Product::first();
        if ($firstProduct) {
            Order::firstOrCreate(
                ['user_id' => $user1->id, 'product_id' => $firstProduct->id],
                ['quantity' => 1, 'total' => $firstProduct->harga]
            );
        }
    }
}