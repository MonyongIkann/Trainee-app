<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@trainee.app',
            'username' => 'admin',
            'password' => Hash::make('Admin123456'),
            'role' => 'admin',
        ]);
        
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@trainee.app',
            'username' => 'budi',
            'password' => Hash::make('Budi123456'),
            'role' => 'user',
        ]);

        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@trainee.app',
            'username' => 'siti',
            'password' => Hash::make('Siti123456'),
            'role' => 'user',
        ]);

        User::create([
            'name' => 'Ahmad Wijaya',
            'email' => 'ahmad@trainee.app',
            'username' => 'ahmad',
            'password' => Hash::make('Ahmad123456'),
            'role' => 'user',
        ]);
    }
}
