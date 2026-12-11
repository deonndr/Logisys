<?php

namespace Tests\Feature\Models;

use Database\Seeders\CategorySeeder;
use Database\Seeders\CustomerSeeder;
use Database\Seeders\LocationSeeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\SupplierSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_master_data_seeders_are_idempotent(): void
    {
        $seeders = [
            CategorySeeder::class,
            SupplierSeeder::class,
            ProductSeeder::class,
            LocationSeeder::class,
            CustomerSeeder::class,
        ];

        $this->seed($seeders);

        $this->assertDatabaseCount('categories', 5);
        $this->assertDatabaseCount('suppliers', 4);
        $this->assertDatabaseCount('products', 10);
        $this->assertDatabaseCount('locations', 6);
        $this->assertDatabaseCount('customers', 4);

        $this->seed($seeders);

        $this->assertDatabaseCount('categories', 5);
        $this->assertDatabaseCount('suppliers', 4);
        $this->assertDatabaseCount('products', 10);
        $this->assertDatabaseCount('locations', 6);
        $this->assertDatabaseCount('customers', 4);
    }
}
