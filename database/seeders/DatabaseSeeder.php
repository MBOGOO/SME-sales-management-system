<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'phone' => '0700000000',
            'is_active' => 1,
        ]);

        // Optional test user
        User::create([
            'name' => 'Cashier User',
            'email' => 'cashier@example.com',
            'password' => bcrypt('password123'),
            'role' => 'cashier',
            'phone' => '0711111111',
            'is_active' => 1,
        ]);

        // Run permission seeder
        $this->call([
            PermissionSeeder::class,
        ]);
    }
}
