<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RivanisaUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Rivanisa',
            'email' => 'rivanisa488@gmail.com',
            'password' => Hash::make('rivanisa'), // password-nya: rivanisa
        ]);
    }
}
