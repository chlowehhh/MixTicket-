<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@eventhub.test',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Mico Carandang',
            'email'    => 'mico@eventhub.test',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        User::create([
            'name'     => 'Jane Dela Cruz',
            'email'    => 'jane@eventhub.test',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);
    }
}