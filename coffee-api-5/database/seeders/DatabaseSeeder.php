<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::query()->create([
            'first_name' => 'Pavel',
            'last_name' => 'Morozov',
            'email' => 'pavel@mail.ru',
            'login' => 'admin',
            'password' => Hash::make('kofeman'),
            'role_id' => 1,
        ]);

        User::query()->create([
            'first_name' => 'Dmitrii',
            'last_name' => 'Nesterov',
            'email' => 'smitrii@mail.ru',
            'login' => 'manager1',
            'password' => Hash::make('manager2026'),
            'role_id' => 2,
        ]);

        User::query()->create([
            'first_name' => 'Oksana',
            'last_name' => 'Petrova',
            'email' => 'oksana@mail.ru',
            'login' => 'manager2',
            'password' => Hash::make('manager20262'),
            'role_id' => 2,
        ]);
    }
}
