<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    private const PRODUCTS = [
        ['sku' => 'ELK-001', 'category' => 'Elektronik', 'product_name' => 'Monitor LED 24 Inci', 'uom' => 'unit', 'safety_stock' => 10],
        ['sku' => 'ELK-002', 'category' => 'Elektronik', 'product_name' => 'Keyboard USB', 'uom' => 'pcs', 'safety_stock' => 20],
        ['sku' => 'ELK-003', 'category' => 'Elektronik', 'product_name' => 'Mouse Wireless', 'uom' => 'pcs', 'safety_stock' => 20],
        ['sku' => 'GDG-001', 'category' => 'Peralatan Gudang', 'product_name' => 'Hand Pallet', 'uom' => 'unit', 'safety_stock' => 2],
        ['sku' => 'GDG-002', 'category' => 'Peralatan Gudang', 'product_name' => 'Trolley Barang', 'uom' => 'unit', 'safety_stock' => 3],
        ['sku' => 'KMS-001', 'category' => 'Bahan Kemasan', 'product_name' => 'Kardus Box Medium', 'uom' => 'pcs', 'safety_stock' => 100],
        ['sku' => 'KMS-002', 'category' => 'Bahan Kemasan', 'product_name' => 'Lakban Bening', 'uom' => 'roll', 'safety_stock' => 50],
        ['sku' => 'KNT-001', 'category' => 'Perlengkapan Kantor', 'product_name' => 'Kertas HVS A4', 'uom' => 'rim', 'safety_stock' => 30],
        ['sku' => 'KNT-002', 'category' => 'Perlengkapan Kantor', 'product_name' => 'Pulpen Hitam', 'uom' => 'pcs', 'safety_stock' => 50],
        ['sku' => 'SDK-001', 'category' => 'Suku Cadang', 'product_name' => 'Bearing 6204', 'uom' => 'pcs', 'safety_stock' => 15],
    ];

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (self::PRODUCTS as $product) {
            $category = Category::firstOrCreate(['category_name' => $product['category']]);

            Product::firstOrCreate(
                ['sku' => $product['sku']],
                [
                    'category_id' => $category->category_id,
                    'product_name' => $product['product_name'],
                    'uom' => $product['uom'],
                    'safety_stock' => $product['safety_stock'],
                ],
            );
        }
    }
}
