<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@texasconnect.site'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Admin@123'),
            ]
        );
    }
}
