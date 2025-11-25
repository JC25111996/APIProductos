<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Crear 5 usuarios de ejemplo
        User::create(['name' => 'Ricardo', 'email' => 'ricardo@test.com', 'password' => 'password']);
        User::create(['name' => 'Rafael', 'email' => 'rafael@test.com', 'password' => 'password']);
        User::create(['name' => 'Carlos', 'email' => 'carlos@test.com', 'password' => 'password']);
        User::create(['name' => 'Rosa', 'email' => 'rosa@test.com', 'password' => 'password']);
        User::create(['name' => 'Miguel', 'email' => 'miguel@test.com', 'password' => 'password']);
    }
}
