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
        // Aquí registramos el seeder que acabamos de crear
        $this->call([
            MenuItemSeeder::class,
        ]);
    }
}