<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@nexus3d.local'],
            [
                'name' => 'Admin NEXUS 3D',
                'password' => Hash::make('AdminPass123!'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'irfan@example.com'],
            [
                'name' => 'Irfan Jamal',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);
    }
}