<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::first();
        $password = Hash::make('password');

        $users = [
            ['name' => 'Admin DExpress', 'email' => 'admin@ekspedisi.com', 'role' => 'admin', 'branch_id' => $branch?->id],
            ['name' => 'Customer DExpress', 'email' => 'customer@ekspedisi.com', 'role' => 'customer', 'branch_id' => null],
            ['name' => 'Kurir DExpress', 'email' => 'courier@ekspedisi.com', 'role' => 'courier', 'branch_id' => $branch?->id],
            ['name' => 'Manager DExpress', 'email' => 'manager@ekspedisi.com', 'role' => 'manager', 'branch_id' => $branch?->id],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['email' => $user['email']], array_merge($user, [
                'password' => $password,
            ]));
        }

        Customer::updateOrCreate(['email' => 'customer@ekspedisi.com'], [
            'name' => 'Customer DExpress',
            'password' => $password,
            'address' => 'Jl. Pelanggan No. 10',
            'city' => $branch?->city ?? 'Jakarta',
            'phone' => '081234567890',
        ]);
    }
}
