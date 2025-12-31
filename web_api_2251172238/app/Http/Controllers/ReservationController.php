<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\MenuItem;
use App\Models\RestaurantTable;
use App\Models\ReservationItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reservation_date' => 'required|date|after:now',
            'number_of_guests' => 'required|integer|min:1',
            'special_requests' => 'nullable|string',
        ]);

        $reservation = Reservation::create([
            'customer_id' => Auth::id(),
            'reservation_date' => $validated['reservation_date'],
            'number_of_guests' => $validated['number_of_guests'],
            'special_requests' => $validated['special_requests'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reservation created successfully',
            'data' => $reservation,
        ], 201);
    }

    public function show($id)
    {
        $reservation = Reservation::with(['reservationItems.menuItem', 'customer'])
            ->findOrFail($id);

        // Check if user is admin or the customer who made the reservation
        if (!Auth::user()->is_admin && $reservation->customer_id != Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $reservation,
        ]);
    }

    public function addItems(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);

        // Check if user owns this reservation
        if ($reservation->customer_id != (Auth::check() && (Auth::user()->is_admin || Auth::id() == $id))) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $validated = $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $menuItem = MenuItem::findOrFail($validated['menu_item_id']);

        if (!$menuItem->is_available) {
            return response()->json([
                'success' => false,
                'message' => 'Menu item is not available',
            ], 400);
        }

        // Check if item already exists in reservation
        $existingItem = ReservationItem::where('reservation_id', $id)
            ->where('menu_item_id', $validated['menu_item_id'])
            ->first();

        if ($existingItem) {
            $existingItem->quantity += $validated['quantity'];
            $existingItem->save();
            $reservationItem = $existingItem;
        } else {
            $reservationItem = ReservationItem::create([
                'reservation_id' => $id,
                'menu_item_id' => $validated['menu_item_id'],
                'quantity' => $validated['quantity'],
                'price' => $menuItem->price,
            ]);
        }

        // Recalculate totals
        $this->recalculateTotals($reservation);

        return response()->json([
            'success' => true,
            'message' => 'Item added to reservation',
            'data' => [
                'reservation_item' => $reservationItem->load('menuItem'),
                'reservation' => $reservation->fresh(),
            ],
        ]);
    }

    public function confirm(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);

        $validated = $request->validate([
            'table_number' => 'required|string|exists:tables,table_number',
        ]);

        $table = RestaurantTable::where('table_number', $validated['table_number'])->first();

        if (!$table->is_available) {
            return response()->json([
                'success' => false,
                'message' => 'Table is not available',
            ], 400);
        }

        if ($table->capacity < $reservation->number_of_guests) {
            return response()->json([
                'success' => false,
                'message' => 'Table capacity is insufficient',
            ], 400);
        }

        $reservation->update([
            'status' => 'confirmed',
            'table_number' => $validated['table_number'],
        ]);

        $table->update(['is_available' => false]);

        return response()->json([
            'success' => true,
            'message' => 'Reservation confirmed',
            'data' => $reservation,
        ]);
    }

    public function pay(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);

        if ($reservation->status != 'seated') {
            return response()->json([
                'success' => false,
                'message' => 'Reservation must be seated before payment',
            ], 400);
        }

        $validated = $request->validate([
            'payment_method' => 'required|in:cash,card,online',
            'use_loyalty_points' => 'boolean',
            'loyalty_points_to_use' => 'nullable|integer|min:0',
        ]);

        DB::beginTransaction();

        try {
            $customer = $reservation->customer;
            $discount = 0;

            // Calculate discount from loyalty points
            if ($validated['use_loyalty_points'] ?? false) {
                $pointsToUse = min(
                    $validated['loyalty_points_to_use'] ?? 0,
                    $customer->loyalty_points
                );

                // 1 point = 1000đ, max 50% of total
                $maxDiscount = $reservation->total * 0.5;
                $discount = min($pointsToUse * 1000, $maxDiscount);

                // Update customer loyalty points
                $customer->loyalty_points -= $pointsToUse;
            }

            // Calculate new total
            $newTotal = $reservation->total - $discount;

            // Add loyalty points (1% of total)
            $earnedPoints = floor($newTotal * 0.01);
            $customer->loyalty_points += $earnedPoints;
            $customer->save();

            // Update reservation
            $reservation->update([
                'discount' => $discount,
                'total' => $newTotal,
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'paid',
                'status' => 'completed',
            ]);

            // Free up the table
            if ($reservation->table_number) {
                RestaurantTable::where('table_number', $reservation->table_number)
                    ->update(['is_available' => true]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Payment processed successfully',
                'data' => [
                    'reservation' => $reservation,
                    'earned_points' => $earnedPoints,
                    'remaining_points' => $customer->loyalty_points,
                ],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Payment failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);

        // Check permissions
        if (!Auth::user()->is_admin) {
            if ($reservation->customer_id != Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }

            if (!in_array($reservation->status, ['pending', 'confirmed'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot cancel reservation with status: ' . $reservation->status,
                ], 400);
            }
        }

        // Free up table if confirmed
        if ($reservation->status == 'confirmed' && $reservation->table_number) {
            RestaurantTable::where('table_number', $reservation->table_number)
                ->update(['is_available' => true]);
        }

        $reservation->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'message' => 'Reservation cancelled successfully',
        ]);
    }

    private function recalculateTotals($reservation)
    {
        $subtotal = $reservation->reservationItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        $serviceCharge = $subtotal * 0.1; // 10% service charge
        $discount = $reservation->discount ?? 0;
        $total = $subtotal + $serviceCharge - $discount;

        $reservation->update([
            'subtotal' => $subtotal,
            'service_charge' => $serviceCharge,
            'total' => $total,
        ]);
    }
}
