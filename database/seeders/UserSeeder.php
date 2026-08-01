<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder {
    public function run(): void {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'full_name' => 'Administrator',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin@123'),
                'role' => 'Admin',
                'status' => 'Active',
                'last_login' => null
            ]
        );
    }
}
