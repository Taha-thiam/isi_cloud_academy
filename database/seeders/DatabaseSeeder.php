<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            TopicSeeder::class,
            AdminSeeder::class,
            QuestionSeeder::class,
        ]);
    }
}
