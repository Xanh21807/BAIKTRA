<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::paginate(15);

        return response()->json([
            'success' => true,
            'data' => $customers,
        ]);
    }

    public function show($id)
    {
        $customer = Customer::findOrFail($id);

        // Check if user is admin or the customer themselves
        if (Auth::check() && (Auth::user()->is_admin || Auth::id() == $id)) {
            return response()->json([
                'success' => true,
                'data' => $customer,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Unauthorized',
        ], 403);
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        // Check if user is admin or the customer themselves
        if (!Auth::check() || (!Auth::user()->is_admin && Auth::id() != $id)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $validated = $request->validate([
            'full_name' => 'sometimes|required|string|max:255',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'password' => 'nullable|min:6',
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $customer->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Customer updated successfully',
            'data' => $customer,
        ]);
    }

    public function reservations($id)
    {
        $customer = Customer::findOrFail($id);

        // Check if user is admin or the customer themselves
        if (!Auth::check() || (!Auth::user()->is_admin && Auth::id() != $id)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $query = $customer->reservations()->with('reservationItems.menuItem');

        if (request()->has('status')) {
            $query->where('status', request('status'));
        }

        $reservations = $query->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $reservations,
        ]);
    }
}
