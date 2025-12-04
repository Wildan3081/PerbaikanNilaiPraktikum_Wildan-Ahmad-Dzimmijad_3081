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
            'name' => 'Wildan',
            'email' => 'wildan@gmail.com',
            'password' => 'wildan1234',
        ]);
    }
}