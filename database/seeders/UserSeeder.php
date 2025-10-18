<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Tony',
            'email' => 'tony@gmail.com',
            'password' => Hash::make('tony@123'),
        ]);

        User::create([
            'name' => 'Amal',
            'email' => 'amal@gmail.com',
            'password' => Hash::make('amal@123'),
        ]);
    }
}
