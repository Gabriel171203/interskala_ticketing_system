<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Categories
        $categories = ['Software', 'Hardware', 'Network', 'Account/Access', 'Other'];
        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }

        // Create IT Support User
        User::create([
            'name' => 'IT Support Admin',
            'email' => 'it@example.com',
            'password' => Hash::make('password'),
            'role' => 'it_support',
        ]);

        // Create Employee User
        User::create([
            'name' => 'John Doe',
            'email' => 'employee@example.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
        ]);
    }
}
