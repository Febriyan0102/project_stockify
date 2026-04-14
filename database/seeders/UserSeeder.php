<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void {
        User::create([
            'name'     => 'Admin Stockify',
            'email'    => 'admin@stockify.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);
        User::create([
            'name'     => 'Manager Stockify',
            'email'    => 'manager@stockify.com',
            'password' => Hash::make('password'),
            'role'     => 'manager',
        ]);
        User::create([
            'name'     => 'Staff Stockify',
            'email'    => 'staff@stockify.com',
            'password' => Hash::make('password'),
            'role'     => 'staff',
        ]);
    }
}