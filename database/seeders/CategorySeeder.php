<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    private const CATEGORIES = [
        'Elektronik',
        'Peralatan Gudang',
        'Bahan Kemasan',
        'Perlengkapan Kantor',
        'Suku Cadang',
    ];

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (self::CATEGORIES as $categoryName) {
            Category::firstOrCreate(['category_name' => $categoryName]);
        }
    }
}
