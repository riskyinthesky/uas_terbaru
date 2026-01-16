<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Admin::create([
            'name' => 'adminWP123',
            'email' => 'adminwp@gmail.com',
            'password' => Hash::make('adminwp123'),
        ]);
    }
}
