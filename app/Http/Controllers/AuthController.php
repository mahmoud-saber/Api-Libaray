<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Resources\AuthResorce;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // Validation logic here
        $vaildatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);


        $user = User::create([
            'name' => $vaildatedData['name'],
            'email' => $vaildatedData['email'],
            'password' => Hash::make($vaildatedData['password']),
        ]);
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'success' => true,
            'message' => 'User registered successfully',
            'access_token' => $token,
            'user' => new AuthResorce($user)
        ], 201);

    }

    public function login(Request $request)
    {
        // Authentication logic here
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);
      $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid login details'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'User logged in successfully',
            'access_token' => $token,
            'user' => new AuthResorce($user)
        ], 200);
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid login details'], 401);
        }
        else {
            $token = $user->createToken('auth_token')->plainTextToken;
            return response()->json([
                'message' => 'User logged in successfully',
                'access_token' => $token,
                'user' => new AuthResorce($user)
            ], 200);
        }

    }

    public function user(Request $request)
    {
        return new AuthResorce($request->user());
    }
    public function logout(Request $request)
    {
        // Logout logic here
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'success' => true,
            'message' => 'User logged out successfully'
        ], 200);
    }
}
