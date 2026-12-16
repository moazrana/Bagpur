<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        $key = 'admin-login:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 8)) {
            throw ValidationException::withMessages(['email' => 'Too many attempts. Try again in a minute.']);
        }
        $user = User::where('email', strtolower($data['email']))->first();
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages(['email' => 'Email or password is wrong.']);
        }
        RateLimiter::clear($key);

        return response()->json(['token' => $user->createToken('admin')->plainTextToken, 'user' => $user->only('id', 'name', 'email')]);
    }

    public function me(Request $request)
    {
        return response()->json($request->user()->only('id', 'name', 'email'));
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['ok' => true]);
    }

    public function password(Request $request)
    {
        $data = $request->validate(['current' => 'required|string', 'password' => 'required|string|min:8|confirmed']);
        $user = $request->user();
        if (! Hash::check($data['current'], $user->password)) {
            throw ValidationException::withMessages(['current' => 'Current password is wrong.']);
        }
        $user->update(['password' => $data['password']]);

        return response()->json(['ok' => true]);
    }
}
