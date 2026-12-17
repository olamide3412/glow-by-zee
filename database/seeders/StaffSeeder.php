<?php

namespace Database\Seeders;

use App\Enums\RoleEnums;
use App\Enums\StatusEnums;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $staffMembers = [
            [
                'name' => 'GlowByZee Support',
                'username' => 'support',
                'email' => 'support@glowbyzee.example',
                'password' => Hash::make('admin123'),
                'role' => RoleEnums::Staff->value,
                'status' => StatusEnums::Enable->value,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($staffMembers as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                $data
            );
        }
    }
}
