<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();
        $userRole  = Role::where('name', 'user')->first();

        User::firstOrCreate([
            'email' => 'admin@example.com'
        ], [
            'name' => 'Admin User',
            'password' => 'pass@1234',
            'role_id' => $adminRole->id,
            'provider' => '-',
            'provider_id' => '-',
        ]);

        User::firstOrCreate([
            'email' => 'user@example.com'
        ], [
            'name' => 'Normal User',
            'password' => 'pass@1234',
            'role_id' => $userRole->id,
            'provider' => '-',
            'provider_id' => '-',
        ]);
    }
}
