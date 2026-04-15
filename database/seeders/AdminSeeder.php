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
            ['login' => 'admin'],
            [
                'password' => Hash::make('isi2024'),
                'firstname' => 'Admin',
                'lastname' => 'ISI',
                'niveau' => 'admin',
                'role' => 'admin',
                'classe' => 'Administration',
                'xp' => 0,
                'level' => 1,
                'active' => true,
            ]
        );

        $this->command->info('Admin créé avec succès !');
    }
}
