<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_core_routes_and_seeders_work(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertOk();
        $this->get('/products')->assertOk();
        $this->get('/cart')->assertOk();
        $this->get('/checkout')->assertOk();

        $this->assertDatabaseHas('categories', ['name' => 'Keyboard']);
        $this->assertDatabaseHas('products', ['nama_produk' => 'Mechanical Keyboard 75%']);
    }
}