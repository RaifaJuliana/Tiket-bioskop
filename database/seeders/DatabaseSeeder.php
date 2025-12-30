<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Hash;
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
        // User::factory(10)->create();

        // Seed pengguna admin
        Pengguna::create([
            'nama' => 'Admin Raifa',
            'email' => 'raifajuliana@gmail.com',
            'password' => Hash::make('adminraifa'),
        ]);
    }
}
