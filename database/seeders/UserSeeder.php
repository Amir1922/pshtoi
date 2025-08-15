<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // You can use the factory to create users or manually insert them
        // Example using factory (assuming you have a UserFactory set up):

        // Or manually inserting a user
        \App\Models\User::create([
            'foto' => null,
            'name' => 'superadmin',
            'username' => 'superadmin',
            'email' => 'superadmin@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('default123'), // Use a secure password
            'role_id' => 1, // Assuming 1 is the role ID for admin
        ]);
    }
}
