<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@merch.test'],
            ['name' => 'Admin Merch', 'password' => 'password', 'is_admin' => true],
        );

        User::updateOrCreate(
            ['email' => 'staf@merch.test'],
            ['name' => 'Staf Merch', 'password' => 'password', 'is_admin' => false],
        );

        $this->call(ProductSeeder::class);
    }
}