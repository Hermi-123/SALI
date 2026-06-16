<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        if (!User::where('email', 'admin@sali.local')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@sali.local',
                'password' => Hash::make('password'),
            ]);
        }
    }
}
