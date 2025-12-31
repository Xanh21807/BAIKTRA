<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reservation;
use App\Models\Customer;
use App\Models\RestaurantTable;
use Carbon\Carbon;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = Customer::all();
        $tables = RestaurantTable::all();

        if ($customers->isEmpty() || $tables->isEmpty()) {
            $this->command->warn('No customers or tables found. Skipping reservation seeding.');
            return;
        }

        $statuses = ['pending', 'confirmed', 'seated', 'completed', 'cancelled'];

        for ($i = 1; $i <= 20; $i++) {
            $status = $statuses[array_rand($statuses)];
            $reservationDate = Carbon::now()->addDays(rand(-10, 30))->setTime(rand(10, 21), 0);

            Reservation::create([
                'reservation_number' => 'RES' . date('Ymd') . str_pad($i, 4, '0', STR_PAD_LEFT),
                'customer_id' => $customers->random()->id,
                'reservation_date' => $reservationDate,
                'number_of_guests' => rand(1, 8),
                'status' => $status,
                'table_number' => $status != 'pending' ? $tables->random()->table_number : null,
                'special_requests' => rand(0, 1) ? ['Bàn gần cửa sổ', 'Không hành', 'Ít cay', null][rand(0, 3)] : null,
                'subtotal' => $status == 'completed' ? rand(100000, 500000) : 0,
                'service_charge' => $status == 'completed' ? rand(10000, 50000) : 0,
                'discount' => $status == 'completed' ? rand(0, 50000) : 0,
                'total' => $status == 'completed' ? rand(100000, 500000) : 0,
                'payment_method' => $status == 'completed' ? ['cash', 'card', 'online'][rand(0, 2)] : null,
                'payment_status' => $status == 'completed' ? 'paid' : 'pending', // Changed from 'unpaid' to 'pending'
            ]);
        }

        $this->command->info('Created 20 reservations');
    }
}
