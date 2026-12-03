<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->merge([
            'phone' => trim((string) $request->input('phone')),
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:4|confirmed',
            'phone' => 'required|string|max:15|unique:users,phone',
            'location' => 'nullable|string|max:255',
            'role_id' => 'nullable|integer|exists:roles,id',
        ]);

        $user = User::create([
            ...$validated,
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'Registration successful',
            'user' => $user->load('role'),
        ], 201);
    }

    public function login(Request $request)
    {
        $request->merge([
            'phone' => trim((string) $request->input('phone')),
        ]);

        $validated = $request->validate([
            'phone' => 'required|string|max:15',
            'password' => 'required|string',
        ]);

        $user = User::where('phone', $validated['phone'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json(['message' => 'Invalid phone or password'], 401);
        }

        if (! $user->is_active) {
            return response()->json(['message' => 'Your account is inactive'], 403);
        }

        return response()->json([
            'message' => 'Login successful',
            'token' => $user->createToken('auth_token')->plainTextToken,
            'user' => $user->load('role'),
            'token_type' => 'Bearer',
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }
}
