<?php
namespace Database\Seeders;
    use Illuminate\Database\Seeder;
    use App\Models\User;
    use Illuminate\Support\Facades\Hash;

    class UserSeeder extends Seeder
    {
        public function run()
        {
            User::create([
                'name' => 'Admin BMKG',
                'email' => 'admin@bmkg.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'no_hp' => '08123456789',
            ]);
            User::create([
                'name' => 'User  Biasa',
                'email' => 'user@bmkg.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'no_hp' => '08987654321',
            ]);
        }
    }
    