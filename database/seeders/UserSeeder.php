<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Primary admin
        User::updateOrCreate(
            ['email' => 'admin@souqelsyarat.test'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Sales team sample
        foreach (range(1,3) as $i) {
            User::factory()->create([
                'role' => 'sales',
            ]);
        }
    }
}
