<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register a new user and send welcome email.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'username'      => 'required|string|unique:users',
            'email'         => 'required|email|unique:users',
            'password'      => 'required|string|min:6',
            'dob'           => 'required|date',
            'gender'        => 'required|in:male,female',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')->store('profile_images', 'public');
            $validated['profile_image'] = $path;
        }

        $validated['password'] = bcrypt($validated['password']);

        $user = User::create($validated);

        // Send welcome email
        Mail::to($user->email)->send(new WelcomeMail($user));

        return response()->json(['message' => 'User registered', 'user' => $user]);
    }

    /**
     * User login returning API token.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json(['token' => $token]);
    }

    /**
     * Update user profile (full update).
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|max:255|unique:users,email,' . $user->id,
            'username'   => 'required|string|max:255|unique:users,username,' . $user->id,
            'dob'        => 'required|date',
            'gender'     => 'required|string',
        ]);

        $user->update($data);

        return response()->json($user);
    }

    /**
     * Partial update for user including profile image upload.
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'first_name'    => 'string|max:255',
            'last_name'     => 'string|max:255',
            'username'      => 'string|max:255|unique:users,username,' . $user->id,
            'email'         => 'email|max:255|unique:users,email,' . $user->id,
            'dob'           => 'date',
            'gender'        => 'string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')->store('profile_images', 'public');
            $data['profile_image'] = $path;
        }

        $user->update($data);

        return response()->json($user);
    }

    /**
     * Upload profile image separately.
     */
    public function uploadProfileImage(Request $request)
    {
        if (!$request->user()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate([
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('profile_image')) {
            $user = $request->user();

            $path = $request->file('profile_image')->store('profile_images', 'public');

            $user->profile_image = $path;
            $user->save();

            return response()->json([
                'message'       => 'Profile image updated successfully',
                'profile_image' => asset('storage/' . $path),
            ]);
        }

        return response()->json(['error' => 'No image uploaded'], 400);
    }
}
