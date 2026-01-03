<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            VillageProfileSeeder::class,
            UserSeeder::class,
            LetterTypeSeeder::class,
            ServiceHourSeeder::class,
        ]);
    }
}