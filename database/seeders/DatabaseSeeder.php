<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

       DB::table('users')->insert([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => Hash::make('your_password_here'),  // Jangan lewatkan password
    'created_at' => now(),
    'updated_at' => now(),
]);
    }
}
