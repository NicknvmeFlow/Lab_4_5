<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Администратор',
                'username' => 'admin',
                'password' => 'password',
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Иван Пользователь',
                'username' => 'user',
                'password' => 'password',
                'is_admin' => false,
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'anna@example.com'],
            [
                'name' => 'Анна Смирнова',
                'username' => 'anna',
                'password' => 'password',
                'is_admin' => false,
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'olga@example.com'],
            [
                'name' => 'Ольга Петрова',
                'username' => 'olga',
                'password' => 'password',
                'is_admin' => false,
                'email_verified_at' => now(),
            ]
        );
    }
}
