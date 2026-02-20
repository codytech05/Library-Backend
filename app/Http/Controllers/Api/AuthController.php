<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'USERNAME' => 'required',
            'PASSWORD' => 'required',
        ]);

        $user = User::where('USERNAME', $request->USERNAME)
                    ->where('PASSWORD', $request->PASSWORD)
                    ->first();

        if (!$user) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 400);
        }

        $user->tokens()->delete();
        $token = $user->createToken('admin-token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'token'   => $token,
            'user'    => [
                'ID'       => $user->id,
                'USERNAME' => $user->USERNAME
            ]
        ]);
    }
    
}

