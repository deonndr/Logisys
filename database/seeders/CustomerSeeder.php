<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    private const CUSTOMERS = [
        [
            'customer_name' => 'PT Retail Maju',
            'contact' => '0815-6000-505',
            'address' => 'Jl. Perdagangan No. 10, Surabaya',
        ],
        [
            'customer_name' => 'CV Toko Sentosa',
            'contact' => '0816-7000-606',
            'address' => 'Jl. Pasar Baru No. 3, Sidoarjo',
        ],
        [
            'customer_name' => 'PT Distribusi Andalan',
            'contact' => '0817-8000-707',
            'address' => 'Jl. Logistik No. 17, Gresik',
        ],
        [
            'customer_name' => 'CV Mitra Usaha',
            'contact' => '0818-9000-808',
            'address' => 'Jl. Niaga No. 29, Surabaya',
        ],
    ];

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (self::CUSTOMERS as $customer) {
            Customer::firstOrCreate(
                ['customer_name' => $customer['customer_name']],
                [
                    'contact' => $customer['contact'],
                    'address' => $customer['address'],
                ],
            );
        }
    }
}
