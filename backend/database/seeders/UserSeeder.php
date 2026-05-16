<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'agent1@example.com'],
            [
                'name' => 'Agent One',
                'password' => Hash::make('password'),
                'role' => User::ROLE_AGENT,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'agent2@example.com'],
            [
                'name' => 'Agent Two',
                'password' => Hash::make('password'),
                'role' => User::ROLE_AGENT,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'client1@example.com'],
            [
                'name' => 'Client One',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CLIENT,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'client2@example.com'],
            [
                'name' => 'Client Two',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CLIENT,
            ]
        );
    }
}
