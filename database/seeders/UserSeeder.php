<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
       DB::table('users')->insert([
    [
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
        'avatar' => 'default.png', // <-- default image
        'role' => 'admin',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Chhai',
        'email' => 'chhai@example.com',
        'password' => bcrypt('password'),
        'avatar' => 'default.png',
        'role' => 'editor',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Cherpal',
        'email' => 'cherpal@example.com',
        'password' => bcrypt('password'),
        'avatar' => 'default.png',
        'role' => 'admin',
        'created_at' => now(),
        'updated_at' => now(),
    ]
]);

       
    }
}
