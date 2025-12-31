<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reservation;
use App\Models\MenuItem;
use App\Models\ReservationItem;

class ReservationItemSeeder extends Seeder
{
    public function run()
    {
        $reservations = Reservation::whereIn('status', ['confirmed', 'seated', 'completed'])->get();
        $menuItems = MenuItem::where('is_available', true)->get();

        if ($reservations->isEmpty() || $menuItems->isEmpty()) {
            $this->command->warn('No reservations or menu items found. Skipping reservation items seeding.');
            return;
        }

        foreach ($reservations as $reservation) {
            // Mỗi reservation có 1-5 món
            $numberOfItems = rand(1, 5);
            $selectedMenuItems = $menuItems->random($numberOfItems);

            foreach ($selectedMenuItems as $menuItem) {
                ReservationItem::create([
                    'reservation_id' => $reservation->id,
                    'menu_item_id' => $menuItem->id,
                    'quantity' => rand(1, 3),
                    'price' => $menuItem->price,
                ]);
            }

            // Tính lại tổng tiền cho reservation
            $subtotal = $reservation->reservationItems->sum(function ($item) {
                return $item->price * $item->quantity;
            });

            $serviceCharge = $subtotal * 0.1;
            $discount = $reservation->discount ?? 0;
            $total = $subtotal + $serviceCharge - $discount;

            $reservation->update([
                'subtotal' => $subtotal,
                'service_charge' => $serviceCharge,
                'total' => $total,
            ]);
        }

        $this->command->info('Created reservation items and updated totals');
    }
}