<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    /**
     * Register a new user (data from both steps).
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = User::create([
            'first_name'  => $data['first_name'],
            'middle_name' => $data['middle_name'] ?? null,
            'surname'     => $data['surname'],
            'email'       => $data['email'],
            'mobile'      => $data['mobile'],
            'username'    => strtolower($data['username']),
            'password'    => Hash::make($data['password']),
        ]);

        return response()->json([
            'message' => 'Successfully signed up',
            'user_id' => $user->id,
        ], 201);
    }

    /**
     * Attempt login using username OR email + password.
     */
    public function login(LoginRequest $request)
    {
        $login = $request->input('login');
        $password = $request->input('password');

        // Check if login matches email or username
        $user = User::where('email', $login)
                ->orWhere('username', $login)
                ->first();

        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        $credentials = [
            'email' => $login->email ?? $login,
            'password' => $password
        ];

        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => JWTAuth::factory()->getTTL() * 60,
            'user' => auth()->user(),
        ]);
    }

    /**
     * Current authenticated user (requires auth:sanctum)
     */
    public function me(Request $request): JsonResponse
    {
        return response()->json($request->user());
    }

    /**
     * Logout and invalidate session.
     */
    public function logout(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Logged out']);
    }
}
