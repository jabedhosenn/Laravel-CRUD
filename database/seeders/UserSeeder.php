<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Constants\Roles;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->count(10)->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'roles' => Roles::ADMIN,
        ]);

        User::factory()->count(10)->create([
            'name' => 'Seller',
            'email' => 'seller@gmail.com',
        ]);
    }
}
