<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = Role::where('name', 'super_admin')->first();
        $sales = Role::where('name', 'sales')->first();

        // Primary super admin
        User::updateOrCreate(
            ['email' => 'admin@souqelsyarat.test'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role_id' => $superAdmin?->id,
            ]
        );

        // Sales team sample
        foreach (range(1, 3) as $i) {
            User::factory()->create([
                'role_id' => $sales?->id,
            ]);
        }
    }
}
