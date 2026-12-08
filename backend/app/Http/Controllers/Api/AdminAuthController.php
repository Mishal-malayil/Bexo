<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    // Admin login
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $admin = User::where('email', $validated['email'])
            ->where('role', 'admin')
            ->first();

        if (!$admin || !Hash::check(
            $validated['password'],
            $admin->password
        )) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid admin email or password'
            ], 401);
        }

        // Remove previous tokens for this admin
        $admin->tokens()->delete();

        // Create a new login token
        $token = $admin->createToken('bexo-admin')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Admin login successful',
            'data' => [
                'admin' => $admin,
                'token' => $token,
            ]
        ]);
    }

    // Get logged-in admin profile
    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()
        ]);
    }

    // Admin logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Admin logged out successfully'
        ]);
    }
}
