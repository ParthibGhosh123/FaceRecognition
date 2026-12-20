<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Organisation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Organisation banai
        $org = Organisation::firstOrCreate([
            'name' => 'ABC College'
        ]);

        // 2. Admin banai - Eta diyei login korbe
        User::updateOrCreate(
            ['email' => 'admin@abccollege.com'],
            [
                'name' => 'ABC Admin',
                'password' => Hash::make('12345678'), // Login Password
                'role' => 'organisation_admin',
                'organisation_id' => $org->id,
            ]
        );

        // 3. Super Admin - Sudhu Super Admin er jonno
        User::updateOrCreate(
            ['email' => 'super@admin.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('super123'),
                'role' => 'super_admin',
                'organisation_id' => null,
            ]
        );
    }
}