<?php

namespace Database\Seeders;

use App\Models\Rate;
use Illuminate\Database\Seeder;

class RateSeeder extends Seeder
{
    public function run(): void
    {
        $rates = [
            ['origin_city' => 'Jakarta', 'destination_city' => 'Bandung', 'price_per_kg' => 12000, 'estimated_days' => 2],
            ['origin_city' => 'Bandung', 'destination_city' => 'Jakarta', 'price_per_kg' => 12000, 'estimated_days' => 2],
            ['origin_city' => 'Jakarta', 'destination_city' => 'Surabaya', 'price_per_kg' => 22000, 'estimated_days' => 3],
            ['origin_city' => 'Surabaya', 'destination_city' => 'Jakarta', 'price_per_kg' => 22000, 'estimated_days' => 3],
            ['origin_city' => 'Bandung', 'destination_city' => 'Surabaya', 'price_per_kg' => 24000, 'estimated_days' => 4],
            ['origin_city' => 'Surabaya', 'destination_city' => 'Bandung', 'price_per_kg' => 24000, 'estimated_days' => 4],
        ];

        foreach ($rates as $rate) {
            Rate::updateOrCreate([
                'origin_city' => $rate['origin_city'],
                'destination_city' => $rate['destination_city'],
            ], $rate);
        }
    }
}
