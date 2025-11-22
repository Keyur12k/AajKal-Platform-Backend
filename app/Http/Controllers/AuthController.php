<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Support\Facades\Log;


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
    /**
     * Send password reset link (POST: /api/password/forgot)
     * body: { "email": "user@example.com" }
     */

public function sendResetLink(Request $request)
{
    Log::info('Password reset link requested.', [
        'email' => $request->email
    ]);

    $validator = Validator::make($request->all(), [
        'email' => ['required', 'email', 'exists:users,email'],
    ]);

    if ($validator->fails()) {
        Log::warning('Validation failed for password reset request.', [
            'email' => $request->email,
            'errors' => $validator->errors()
        ]);

        return response()->json([
            'message' => 'Validation failed',
            'status' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $status = Password::sendResetLink(
        $request->only('email'),
        function ($user, $token) {
            Log::info('Generated password reset token.', [
                'email' => $user->email,
                'token' => $token
            ]);

            $user->notify(new ResetPasswordNotification($token));
        }
    );

    Log::info('Password::sendResetLink status.', [
        'status' => $status,
        'email' => $request->email
    ]);

    if ($status == Password::RESET_LINK_SENT) {
        return response()->json([
            'message' => 'Reset link sent to your email',
            'status' => true,
        ], 200);
    }

    Log::error('Failed to send reset link.', [
        'email' => $request->email
    ]);

    return response()->json([
        'message' => 'Unable to send reset link',
        'status' => false,
    ], 500);
}


    /**
     * Reset password (POST: /api/password/reset)
     * body: { "email":"user@example.com", "token":"...", "password":"newpass", "password_confirmation":"newpass" }
     */
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email', 'exists:users,email'],
            'token' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) use ($request) {
                $user->password = Hash::make($password);
                $user->setRememberToken(Str::random(60));
                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status == Password::PASSWORD_RESET) {
            return response()->json([
                'message' => 'Password has been reset',
                'status' => true,
            ], 200);
        }

        return response()->json([
            'message' => 'Invalid token or email',
            'status' => false,
        ], 422);
    }
}
