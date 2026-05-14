<?php

namespace Database\Seeders;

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
        // Buat Admin Default
        User::create([
            'name' => 'Admin IMAMA',
            'email' => 'admin@imama.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        $this->call([
            CategorySeeder::class,
            DivisionSeeder::class,
            // Tambahkan seeder lain di sini
            // PostSeeder::class, // Contoh: jika ingin data dummy post
        ]);
    }
}