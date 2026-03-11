<?php

namespace Database\Seeders;

use App\Models\User;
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

        User::factory()->create([
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'nama_lengkap' => 'Administrator',
            'alamat' => 'Kantor Pusat',
            'role' => 'admin',
        ]);
        
        // Example user
        User::factory()->create([
             'username' => 'user',
             'email' => 'user@example.com',
             'password' => Hash::make('user123'),
             'nama_lengkap' => 'Pengguna Biasa',
             'alamat' => 'Jl. Mawar',
             'role' => 'user',
        ]);
    }
}
