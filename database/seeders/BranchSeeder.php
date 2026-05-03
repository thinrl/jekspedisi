<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            ['name' => 'DExpress Jakarta', 'city' => 'Jakarta', 'address' => 'Jl. Merdeka No. 1', 'phone' => '0215551001'],
            ['name' => 'DExpress Bandung', 'city' => 'Bandung', 'address' => 'Jl. Asia Afrika No. 2', 'phone' => '0225551002'],
            ['name' => 'DExpress Surabaya', 'city' => 'Surabaya', 'address' => 'Jl. Pemuda No. 3', 'phone' => '0315551003'],
        ];

        foreach ($branches as $branch) {
            Branch::updateOrCreate(['city' => $branch['city']], $branch);
        }
    }
}
