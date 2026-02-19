<?php

namespace App\Http\Controllers;

use App\Models\Gym;
use Illuminate\Http\Request;

class GymController extends Controller
{
    public function createGym(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'longitude' => 'required|string',
            'latitude' => 'required|string',
            'description' => 'string|max:1000',
        ]);
        $Gym = new Gym();
        $Gym->name = $validated['name'];
        $Gym->longitude = $validated['longitude'];
        $Gym->latitude = $validated['latitude'];
        $Gym->description = $validated['description'];
       

        try {
            $Gym->save();
            return response()->json($Gym);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to create a Gym."
            ], 500);
        }
    }
    
        // Fetch all Gyms
        public function fetchGyms()
        {
            try {
                $Gyms = Gym::all();
                return response()->json($Gyms);

            } catch (\Exception $error) {
                return response()->json([
                    "Error" => "Failed to fetch Gyms."
                ], 500);
            }
        }

    // Fetch a specific Gym
    public function fetchGym ($id)
    {
        try {
            $Gym = Gym::findOrFail($id);
            return response()->json($Gym);

        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch the Gym.",
                "Message" => $error->getMessage()
            ], 500);
        }
    }

    //Update Gym
    public function updateGym(Request $request, $id){
        $validated = $request->validate([
            'name' => 'required|string',
            'longitude' => 'required|string',
            'latitude' => 'required|string',
            'description' => 'string|max:1000',
        ]);
        try{ 
        $Gym = Gym::findOrFail($id);
        $Gym->name = $validated['name'];
        $Gym->latitude = $validated['latitude']; 
        $Gym->longitude = $validated['longitude']; 
        $Gym->description = $validated['description']; 
        
        return response()->json($Gym);
        }
        catch(\Exception $error){
            return response()->json([
                "Error" => "Failed to Save Gym.",
                "Message" => $error->getMessage()
            ], 500);
        }
    }
}
