<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use Illuminate\Http\Request;

class FarmerController extends Controller
{
    public function index()
    {
        return response()->json(['farmers' => Farmer::with('role')->get()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'variety' => 'nullable|string|max:255',
            'unit' => 'required|string|max:30',
            'phone' => 'required|string|max:10',
            'location' => 'nullable|string|max:255',
            'quantity' => 'required|numeric|min:0',
            'role_id' => 'nullable|integer|exists:roles,id',
        ]);

        $farmer = Farmer::create($validated);

        return response()->json([
            'message' => 'Farmer created successfully',
            'farmer' => $farmer->load('role'),
        ], 201);
    }

    public function show(Farmer $farmer)
    {
        return response()->json(['farmer' => $farmer->load('role')]);
    }

    public function update(Request $request, Farmer $farmer)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'variety' => 'sometimes|nullable|string|max:255',
            'unit' => 'sometimes|required|string|max:30',
            'phone' => 'sometimes|required|string|max:10',
            'location' => 'sometimes|nullable|string|max:255',
            'quantity' => 'sometimes|required|numeric|min:0',
            'role_id' => 'sometimes|nullable|integer|exists:roles,id',
        ]);

        $farmer->update($validated);

        return response()->json([
            'message' => 'Farmer updated successfully',
            'farmer' => $farmer->load('role'),
        ]);
    }

    public function destroy(Farmer $farmer)
    {
        $farmer->delete();

        return response()->json(['message' => 'Farmer deleted successfully']);
    }
}
