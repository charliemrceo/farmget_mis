<?php

namespace App\Http\Controllers;

use App\Models\Produce;
use Illuminate\Http\Request;

class ProduceController extends Controller
{
    public function index()
    {
        return response()->json(['produces' => Produce::all()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'crop' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0',
            'variety' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'price_per_unit' => 'required|numeric|min:0',
        ]);

        $produce = Produce::create($validated);

        return response()->json([
            'message' => 'Produce created successfully',
            'data' => $produce,
        ], 201);
    }

    public function show(Produce $produce)
    {
        return response()->json(['produce' => $produce]);
    }

    public function update(Request $request, Produce $produce)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'crop' => 'sometimes|required|string|max:255',
            'quantity' => 'sometimes|required|numeric|min:0',
            'variety' => 'sometimes|required|string|max:255',
            'unit' => 'sometimes|required|string|max:50',
            'price_per_unit' => 'sometimes|required|numeric|min:0',
        ]);

        $produce->update($validated);

        return response()->json([
            'message' => 'Produce updated successfully',
            'data' => $produce,
        ]);
    }

    public function destroy(Produce $produce)
    {
        $produce->delete();

        return response()->json(['message' => 'Produce deleted successfully']);
    }
}
