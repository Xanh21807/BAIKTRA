<?php

namespace Database\Seeders;

use App\Models\RestaurantTable;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tables = [
            ['table_number' => 'T01', 'capacity' => 2, 'is_available' => true],
            ['table_number' => 'T02', 'capacity' => 2, 'is_available' => true],
            ['table_number' => 'T03', 'capacity' => 4, 'is_available' => true],
            ['table_number' => 'T04', 'capacity' => 4, 'is_available' => true],
            ['table_number' => 'T05', 'capacity' => 4, 'is_available' => false],
            ['table_number' => 'T06', 'capacity' => 6, 'is_available' => true],
            ['table_number' => 'T07', 'capacity' => 6, 'is_available' => true],
            ['table_number' => 'T08', 'capacity' => 8, 'is_available' => true],
        ];

        foreach ($tables as $table) {
            RestaurantTable::create($table);
        }
    }
}
