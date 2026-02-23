<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class Authcontroller extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:40',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:4|max:15|confirmed',
            'user_image' => 'nullable|image|mimes:jpeg,png,jpg'
        ]);

        $role = Role::where('name', 'User')->first();

        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role_id = $role ? $role->id : null;
        $user->password = Hash::make($validated['password']);

        if($request->hasFile('user_image')){
            $filename = $request->file('user_image')->store('users', 'public');
            }else{
                $filename = null;
            }
            $user->user_image = $filename;
        

        try {
            $user->save();
            return response()->json($user, 201);
        } catch (\Exception $exception) {
            return response()->json([
                'error' => "Authentication Failed!",
                'message' => $exception->getMessage()
            ], 500);
        }
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:4'
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'Error' => 'Invalid Credentials'
            ]);
        }

        $token = $user->createToken("auth-token")->plainTextToken;

        return response()->json([
            'message' => 'Login Successful!',
            'token' => $token,
            'user' => $user,
            'abilities' => $user->abilities(),
        ], 201);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json('Logout Successful.');
    }
}
