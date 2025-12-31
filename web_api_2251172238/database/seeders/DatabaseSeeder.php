<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CustomerSeeder::class,
            MenuItemSeeder::class,
            TableSeeder::class,
            ReservationSeeder::class,
            ReservationItemSeeder::class, // Add this line
        ]);
    }
}
