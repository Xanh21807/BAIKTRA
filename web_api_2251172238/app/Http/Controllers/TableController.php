<?php

namespace App\Http\Controllers;

use App\Models\RestaurantTable;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index(Request $request)
    {
        $query = RestaurantTable::query();

        if ($request->has('available_only') && $request->available_only == 'true') {
            $query->where('is_available', true);
        }

        $tables = $query->get();

        return response()->json([
            'success' => true,
            'data' => $tables,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_number' => 'required|string|unique:tables,table_number',
            'capacity' => 'required|integer|min:1',
        ]);

        $table = RestaurantTable::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Table created successfully',
            'data' => $table,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $table = RestaurantTable::findOrFail($id);

        $validated = $request->validate([
            'table_number' => 'sometimes|required|string|unique:tables,table_number,' . $id,
            'capacity' => 'sometimes|required|integer|min:1',
            'is_available' => 'boolean',
        ]);

        $table->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Table updated successfully',
            'data' => $table,
        ]);
    }

    public function destroy($id)
    {
        $table = RestaurantTable::findOrFail($id);

        if (!$table->is_available) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete table: it is currently in use',
            ], 400);
        }

        $table->delete();

        return response()->json([
            'success' => true,
            'message' => 'Table deleted successfully',
        ]);
    }
}
