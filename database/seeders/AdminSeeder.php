<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['nomor_induk' => 'admin001'],
            [
                'name'              => 'Administrator',
                'email'             => 'zikorahmatulakbar@gmail.com',
                'email_verified_at' => now(),
                'school'            => 'System',
                'password'          => Hash::make('User890231'),
                'role'              => 'admin',
            ]
        );
    }
}
