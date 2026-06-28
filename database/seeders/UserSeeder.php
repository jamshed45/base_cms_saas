<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use App\Enums\UserStatusEnum;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Manager',
                'email' => 'manager@example.com',
                'status' => UserStatusEnum::Active->value,
                'role' => RoleEnum::Manager->value,
            ],
            [
                'name' => 'Alice Johnson',
                'email' => 'alice@example.com',
                'status' => UserStatusEnum::Active->value,
                'role' => RoleEnum::User->value,
            ],
            [
                'name' => 'Bob Williams',
                'email' => 'bob@example.com',
                'status' => UserStatusEnum::Inactive->value,
                'role' => RoleEnum::User->value,
            ],
            [
                'name' => 'Carol Davis',
                'email' => 'carol@example.com',
                'status' => UserStatusEnum::Active->value,
                'role' => RoleEnum::User->value,
            ],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'status' => $data['status'],
                ]
            );

            $user->syncRoles($data['role']);
        }

        $this->command->info('✓ Sample users seeded.');
    }
}
