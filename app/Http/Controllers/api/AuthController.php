<?php

namespace App\Http\Controllers\api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function auth(Request $request)
    {
        $request->validate([
            'phone' => 'required|string'
        ]);
        $user = User::where('phone', $request->phone)->first();

        if ($user) {
            Auth::login($user);

            $token = $user->createToken('api-token')->plainTextToken;

            return response()->json([
                'status' => 'login',
                'user' => $user,
                'token' => $token
            ], 200);
        }

        $user = User::create([
            'phone' => $request->phone,
        ]);

        Auth::login($user);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'status' => 'registered',
            'user' => $user,
            'token' => $token
        ], 200);
    }

    // fcm token
    public function fcm_token(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        $admin = Auth::user();

        $admin->update([
            'fcm_token' => $request->fcm_token,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'FCM token saved successfully',
        ]);
    }
}
