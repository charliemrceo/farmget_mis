<?php

namespace App\Http\Controllers;

use App\Models\Variety;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VarietyController extends Controller
{
    public function index()
    {
        return response()->json(['varieties' => Variety::all()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:varieties,name',
            'description' => 'nullable|string|max:1000',
        ]);

        return response()->json([
            'message' => 'Variety created successfully',
            'variety' => Variety::create($validated),
        ], 201);
    }

    public function show(Variety $variety)
    {
        return response()->json(['variety' => $variety]);
    }

    public function update(Request $request, Variety $variety)
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('varieties', 'name')->ignore($variety)],
            'description' => 'sometimes|nullable|string|max:1000',
        ]);

        $variety->update($validated);

        return response()->json([
            'message' => 'Variety updated successfully',
            'variety' => $variety,
        ]);
    }

    public function destroy(Variety $variety)
    {
        $variety->delete();

        return response()->json(['message' => 'Variety deleted successfully']);
    }
}
