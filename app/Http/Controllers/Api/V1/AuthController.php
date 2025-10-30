<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * POST /api/v1/auth/login
     * Body: { "username": "...", "password": "...", "device_id": "..." }
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'username'  => ['required','string','max:191'],
            'password'  => ['required','string','max:191'],
            'device_id' => ['nullable','string','max:255'],
        ]);

        $user = User::where('username', $data['username'])->first();

        // Wrong credentials -> 401 (JSON)
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Invalid username or password'], 401);
        }

        // Inactive account -> 403 (JSON)
        if (! $user->is_active) {
            return response()->json([
                'message' => 'Your account is not activated yet. Please contact the authority.',
            ], 403);
        }

        $tokenName = $data['device_id'] ?? 'mobile-device';
        $plainTextToken = $user->createToken($tokenName)->plainTextToken;

        $role = $user->getRoleNames()->first();
        $redirectTo = match ($role) {
            'super_admin'        => 'super_admin_dashboard',
            'admin'              => 'admin_dashboard',
            'project_admin'      => 'project_admin_dashboard',
            'project_manager'    => 'project_manager_dashboard',
            'supervisor'         => 'supervisor_dashboard',
            'project_supervisor' => 'project_supervisor_dashboard',
            'ministry_admin'     => 'ministry_admin_dashboard',
            'ministry_manager'   => 'ministry_manager_dashboard',
            default              => 'default_dashboard',
        };

        return response()->json([
            'success'     => true,
            'message'     => 'Login successful.',
            'accessToken' => $plainTextToken,
            'tokenType'   => 'Bearer',
            'redirect_to' => $redirectTo,
            'user'        => new UserResource($user),
        ], 200);
    }

    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'user'    => new UserResource($request->user()),
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out from this device.',
        ], 200);
    }

    public function logoutAll(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out from all devices.',
        ], 200);
    }
}
