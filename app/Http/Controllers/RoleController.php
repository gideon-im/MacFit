<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    // Create Role
    public function saveRole(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|unique:roles,description',
        ]);
        $role = new Role();
        $role->name = $request->name;
        $role->description = $request->description;
        $role->save();

        try {
            $role->save();
            return response()->json($role);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to create a role."
            ], 500);
        }
    }
    
        // Fetch all Roles
        public function readAllRoles()
        {
            try {
                $roles = Role::all();
                return response()->json($roles);

            } catch (\Exception $error) {
                return response()->json([
                    "Error" => "Failed to fetch roles."
                ], 500);
            }
        }

    // Fetch a specific Role
    public function fetchRole ($id)
    {
        try {
            $role = Role::findOrFail($id);
            return response()->json($role);

        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch the role.",
                "Message" => $error->getMessage()
            ], 500);
        }
    }

    //Update Role
    public function updateRole(Request $request, $id){
        $validated = $request->validate([
            'name'=>'required|string|unique:roles,name,'.$id,
            'description'=>'nullable|string|max:1000'
        ]);

        try{ 
        $existingRole = Role::findOrFail($id);
        $existingRole->name = $validated['name'];
        $existingRole->description = $validated['description'] ?? $existingRole->description;
        $existingRole->save();
        return response()->json($existingRole);
        }
        catch(\Exception $error){
            return response()->json([
                "Error" => "Failed to Save role.",
                "Message" => $error->getMessage()
            ], 500);
        }
    }

    // Delete Role
    public function deleteRole($id)
    {
        try {
            $role = Role::findOrFail($id);
            $role->delete();

            return response()->json([
                "Message" => "Role deleted successfully."
            ]);

        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to delete the role.",
                "Message" => $error->getMessage()
            ], 500);
        }
    }
}