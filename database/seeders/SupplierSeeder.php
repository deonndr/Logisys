<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    private const SUPPLIERS = [
        [
            'supplier_name' => 'PT Sinar Elektronik',
            'contact' => '0811-2000-101',
            'address' => 'Jl. Raya Elektronik No. 12, Sidoarjo',
        ],
        [
            'supplier_name' => 'CV Gudang Sejahtera',
            'contact' => '0812-3000-202',
            'address' => 'Jl. Industri No. 45, Surabaya',
        ],
        [
            'supplier_name' => 'PT Kemasan Nusantara',
            'contact' => '0813-4000-303',
            'address' => 'Jl. Kemasan No. 8, Gresik',
        ],
        [
            'supplier_name' => 'CV Suku Cadang Jaya',
            'contact' => '0814-5000-404',
            'address' => 'Jl. Mesin No. 21, Sidoarjo',
        ],
    ];

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (self::SUPPLIERS as $supplier) {
            Supplier::firstOrCreate(
                ['supplier_name' => $supplier['supplier_name']],
                [
                    'contact' => $supplier['contact'],
                    'address' => $supplier['address'],
                ],
            );
        }
    }
}
