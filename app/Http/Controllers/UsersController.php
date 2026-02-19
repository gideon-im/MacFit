<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function createUser(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|string',
            'name' => 'required|string',
            'email' => 'required|string',
            'password' => 'string|max:1000',
            'timestamp' => 'string|max:1000',
            'role_id' => 'integer|exists:roles,id',

        ]);
        $User = new User();
        $User->id = $validated['id'];
        $User->name = $validated['name'];
        $User->email = $validated['email'];
        $User->password = $validated['password'];
        $User->timestamp = $validated['timestamp'];
        $User->role_id = $validated['role_id'];
        $User->save();
        return response()->json($User);

        try {
            $User->save();
            return response()->json($User);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to create a User."
            ], 500);
        }
    }

    // Fetch all Users
    public function fetchUsers()
    {
        try {
            $Users = User::all();
            return response()->json($Users);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch Users."
            ], 500);
        }
    }

    // Fetch a specific User
    public function fetchUser($id)
    {
        try {
            $User = User::findOrFail($id);
            return response()->json($User);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch the User.",
                "Message" => $error->getMessage()
            ], 500);
        }
    }

    //Update User
    public function updateUser(Request $request, $id)
    {
        $validated = $request->validate([
            'id' => 'required|string',
            'name' => 'required|string',
            'email' => 'required|string',
            'password' => 'string|max:1000',
            'timestamp' => 'string|max:1000',
            'role_id' => 'integer|exists:roles,id',


        ]);
        try {
            $User = User::findOrFail($id);
            $User->id = $validated['id'];
            $User->name = $validated['name'];
            $User->email = $validated['email'];
            $User->password = $validated['password'];
            $User->timestamp = $validated['timestamp'];
            $User->role_id = $validated['role_id'];
            $User->save();
            return response()->json($User);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to Save User.",
                "Message" => $error->getMessage()
            ], 500);
        }
    }
}


