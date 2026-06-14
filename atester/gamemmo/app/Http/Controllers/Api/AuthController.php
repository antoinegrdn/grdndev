<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Character;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email',
            'password'       => 'required|string|min:6|confirmed',
            'character_name' => 'required|string|max:50|unique:characters,name|alpha_dash',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Spawn au centre de la carte (30km × 30km)
        $character = Character::create([
            'user_id' => $user->id,
            'name'    => $data['character_name'],
            'pos_x'   => 15000 + rand(-200, 200),
            'pos_y'   => 15000 + rand(-200, 200),
            'speed'   => 143, // 1 km en 7 min
        ]);

        $token = $user->createToken('game')->plainTextToken;

        return response()->json([
            'token'     => $token,
            'user'      => $user->only('id', 'name', 'email'),
            'character' => $character->only('id', 'name', 'pos_x', 'pos_y'),
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => 'Identifiants incorrects.']);
        }

        $user->tokens()->delete();
        $token = $user->createToken('game')->plainTextToken;

        $character = Character::where('user_id', $user->id)->first();

        return response()->json([
            'token'     => $token,
            'user'      => $user->only('id', 'name', 'email'),
            'character' => $character?->only('id', 'name', 'pos_x', 'pos_y'),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Déconnecté.']);
    }
}
