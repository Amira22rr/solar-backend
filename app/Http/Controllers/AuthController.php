<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    // ✅ REGISTER USER
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'city' => 'nullable|string|max:255',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'city' => $request->city,
            'profile_picture' => null // Default profile picture is null
        ]);

        return response()->json(['message' => 'User registered successfully', 'user' => $this->formatUser($user)], 201);
    }

    // ✅ LOGIN USER
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => "Login successful.",
            'user' => $this->formatUser($user),
            "token" => $token
        ]);
    }

    // ✅ LOGOUT USER
    public function logout()
    {
        Auth::user()->tokens()->delete();
        return response()->json(['message' => 'Logout successful']);
    }

    // ✅ FETCH USER PROFILE
    public function profile(Request $request)
    {
        return response()->json([
            'user' => $this->formatUser(Auth::user())
        ]);
    }

    // ✅ UPDATE USER PROFILE
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'string|max:255|nullable',
            'email' => 'string|email|max:255|nullable|unique:users,email,' . $user->id,
            'location' => 'string|max:255|nullable',
        ]);

        $user->update([
            'name' => $request->name ?? $user->name,
            'email' => $request->email ?? $user->email,
            'city' => $request->location ?? $user->city,
        ]);

        return response()->json([
            'message' => 'Profile updated successfully.',
            'user' => $this->formatUser($user)
        ]);
    }

    // ✅ UPLOAD PROFILE PICTURE (Returns a link)
    public function uploadProfilePicture(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();

        // Delete old picture if exists
        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        // Store new picture
        $path = $request->file('profile_picture')->store('profile_pictures', 'public');
        $user->profile_picture = $path;
        $user->save();

        return response()->json([
            'message' => 'Profile picture updated successfully.',
            'profilePicture' => asset("storage/" . $path),
            'user' => $this->formatUser($user)
        ]);
    }

    // ✅ HELPER FUNCTION TO FORMAT USER DATA
    private function formatUser($user)
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'location' => $user->city,
            'profilePicture' => $user->profile_picture ? asset("storage/" . $user->profile_picture) : null,
        ];
    }
}
