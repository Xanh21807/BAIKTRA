<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index(Request $request)
    {
        $query = MenuItem::query();

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        // Filter by vegetarian
        if ($request->has('vegetarian_only') && $request->vegetarian_only == 'true') {
            $query->where('is_vegetarian', true);
        }

        // Filter by spicy
        if ($request->has('spicy_only') && $request->spicy_only == 'true') {
            $query->where('is_spicy', true);
        }

        // Filter by available
        if ($request->has('available_only') && $request->available_only == 'true') {
            $query->where('is_available', true);
        }

        $limit = $request->get('limit', 15);
        $menuItems = $query->paginate($limit);

        return response()->json([
            'success' => true,
            'data' => $menuItems,
        ]);
    }

    public function show($id)
    {
        $menuItem = MenuItem::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $menuItem,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:Appetizer,Main Course,Dessert,Beverage,Soup',
            'price' => 'required|numeric|min:0',
            'image_url' => 'nullable|url',
            'preparation_time' => 'required|integer|min:0',
            'is_vegetarian' => 'boolean',
            'is_spicy' => 'boolean',
            'is_available' => 'boolean',
        ]);

        $menuItem = MenuItem::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Menu item created successfully',
            'data' => $menuItem,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $menuItem = MenuItem::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'sometimes|required|in:Appetizer,Main Course,Dessert,Beverage,Soup',
            'price' => 'sometimes|required|numeric|min:0',
            'image_url' => 'nullable|url',
            'preparation_time' => 'sometimes|required|integer|min:0',
            'is_vegetarian' => 'boolean',
            'is_spicy' => 'boolean',
            'is_available' => 'boolean',
        ]);

        $menuItem->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Menu item updated successfully',
            'data' => $menuItem,
        ]);
    }

    public function destroy($id)
    {
        $menuItem = MenuItem::findOrFail($id);

        // Check if item is in any uncompleted reservations
        $hasActiveReservations = $menuItem->reservationItems()
            ->whereHas('reservation', function ($query) {
                $query->whereNotIn('status', ['completed', 'cancelled']);
            })
            ->exists();

        if ($hasActiveReservations) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete menu item: it is part of active reservations',
            ], 400);
        }

        $menuItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Menu item deleted successfully',
        ]);
    }

    public function search(Request $request)
    {
        return $this->index($request);
    }
}
