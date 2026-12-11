<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    private const LOCATIONS = [
        ['bin_code' => 'A-01-01', 'zone' => 'A', 'max_capacity' => 500],
        ['bin_code' => 'A-01-02', 'zone' => 'A', 'max_capacity' => 500],
        ['bin_code' => 'A-02-01', 'zone' => 'A', 'max_capacity' => 300],
        ['bin_code' => 'B-01-01', 'zone' => 'B', 'max_capacity' => 1000],
        ['bin_code' => 'B-01-02', 'zone' => 'B', 'max_capacity' => 1000],
        ['bin_code' => 'C-01-01', 'zone' => 'C', 'max_capacity' => 200],
    ];

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (self::LOCATIONS as $location) {
            Location::firstOrCreate(
                ['bin_code' => $location['bin_code']],
                [
                    'zone' => $location['zone'],
                    'max_capacity' => $location['max_capacity'],
                ],
            );
        }
    }
}
