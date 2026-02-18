<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create(); 
        $this->call(RoleSeeder::class);
       
         User::create([
        'name' => 'Super Admin',
        'email' => 'superadmin@gmail.com',
        'password' => Hash::make('password'),
        'role_id' => 1
        ]);

         // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role_id' => 2
        ]);

        // Employee
        User::create([
            'name' => 'Employee User',
            'email' => 'employee@gmail.com',
            'password' => Hash::make('password'),
            'role_id' => 3
        ]);
    }

    
}
