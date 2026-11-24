<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Register, log in and get a Sanctum token.
 */
#[Group('Authentication', weight: 0)]
class AuthController extends Controller
{
    /**
     * Register a new user.
     *
     * Creates an account and returns a Bearer token you can use right away.
     *
     * @unauthenticated
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create($request->validated());

        $token = $user->createToken('register')->plainTextToken;

        return response()->json([
            'message' => 'Registered successfully.',
            /** @example 1|aBcD3fGhIjKlMnOpQrStUvWxYz0123456789 */
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => new UserResource($user),
        ], 201);
    }

    /**
     * Log in.
     *
     * Send e-mail and password. Copy the returned `token`,
     * then click **Authorize** (or the lock icon) and paste it.
     *
     * @unauthenticated
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->validated('email'))->first();

        // Wrong e-mail or wrong password -> 401.
        if (! $user || ! Hash::check($request->validated('password'), $user->password)) {
            return response()->json([
                'message' => 'Invalid e-mail or password.',
            ], 401);
        }

        $token = $user->createToken($request->validated('device_name') ?? 'api')->plainTextToken;

        return response()->json([
            'message' => 'Logged in successfully.',
            /** @example 1|aBcD3fGhIjKlMnOpQrStUvWxYz0123456789 */
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => new UserResource($user),
        ]);
    }

    /**
     * Get the logged-in user.
     */
    public function user(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    /**
     * Log out.
     *
     * Deletes the token that was used for this request.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }
}
