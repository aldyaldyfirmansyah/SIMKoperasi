<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'superadmin@sistem.com'],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('password123'),
                'role' => 'superadmin',
            ]
        );

        $categories = array_unique(['Inventaris', 'Bahan Pokok', 'Buah', 'Sayur', 'Minuman']);
        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }
    }
}