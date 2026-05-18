<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@service.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password_admin'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'email@service.com'],
            [
                'name' => 'Naufal Andrianto Nugraha',
                'password' => bcrypt('naufal123456'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@service.com'],
            [
                'name' => 'Customer',
                'password' => bcrypt('password_customer'),
                'role' => 'customer',
            ]
        );
    }
}
