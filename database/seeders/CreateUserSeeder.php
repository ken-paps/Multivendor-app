<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use function Symfony\Component\Clock\now;

class CreateUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = ['admin', 'vendor', 'user'];

        $admin = User::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('12345678'),
        ])->assignRole($roles[0]);

        Vendor::create([
            'id' => $admin->id,
            'status' => 'approved',
            'store_name' => 'admin store',
            'store_address' => fake()->address
        ]);

        $vendor = User::create([
            'name' => 'vendor',
            'email' => 'vendor@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('12345678'),
        ])->assignRole($roles[1]);

        Vendor::create([
            'id' => $vendor->id,
            'status' => 'approved',
            'store_name' => 'vendor store',
            'store_address' => fake()->address
        ]);

        User::create([
            'name' => 'user',
            'email' => 'user@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('12345678'),
        ])->assignRole($roles[2]);
    }
}
