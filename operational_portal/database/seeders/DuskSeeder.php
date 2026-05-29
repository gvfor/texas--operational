<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DuskSeeder extends Seeder
{
    public function run()
    {
        User::unguard();

        User::updateOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Test Admin',
                'password' => Hash::make('password'),
                'user_type' => 'Operations',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::reguard();

        echo "DuskSeeder: Test admin created successfully.\n";
    }
}
