<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'Login successful',
                'status' => true,
                'user' => $user,
                'token' => $token
            ], 200);
        }
        return response()->json([
            'message' => 'Invalid email or password',
            'status' => false,
        ], 422);
    }
    public function storeUser(Request $request)
    {
        // Validate request inputs
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,user', // Assuming roles are admin or user
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'status'  => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Create user with hashed password
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return response()->json([
            'message' => 'User created successfully',
            'status'  => true,
            'user'    => $user,
        ], 201);
    }
    public function logout(Request $request)
    {
        $user = auth('sanctum')->user();
        $token = $user->currentAccessToken();

        if (!$token) {
            return response()->json([
                'message' => 'No active token found',
                'status' => false
            ], 422);
        }

        // Delete the token
        $token->delete();

        return response()->json([
            'message' => 'Logout successful',
            'status' => true,
        ], 200);
    }
}
