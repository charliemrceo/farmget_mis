<?php

namespace App\Http\Controllers;

use App\Models\Crop;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CropController extends Controller
{
    public function index()
    {
        return response()->json(['crops' => Crop::all()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:crops,name',
            'description' => 'nullable|string|max:1000',
        ]);

        return response()->json([
            'message' => 'Crop created successfully',
            'crop' => Crop::create($validated),
        ], 201);
    }

    public function show(Crop $crop)
    {
        return response()->json(['crop' => $crop]);
    }

    public function update(Request $request, Crop $crop)
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('crops', 'name')->ignore($crop)],
            'description' => 'sometimes|nullable|string|max:1000',
        ]);

        $crop->update($validated);

        return response()->json([
            'message' => 'Crop updated successfully',
            'crop' => $crop,
        ]);
    }

    public function destroy(Crop $crop)
    {
        $crop->delete();

        return response()->json(['message' => 'Crop deleted successfully']);
    }
}
