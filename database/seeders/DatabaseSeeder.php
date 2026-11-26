<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            LanguageSeeder::class,
            SettingSeeder::class,
            UiStringSeeder::class,
            ServiceSeeder::class,
            HeroSeeder::class,
            StatSeeder::class,
            MenuSeeder::class,
            ClientSeeder::class,
            PageContentSeeder::class,
        ]);
    }
}
