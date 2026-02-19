<?php

namespace App\Http\Controllers;

use App\Models\Bundle;
use Illuminate\Http\Request;

class BundleController extends Controller
{
    public function createbundle(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'start_time' => 'required|string',
            'duration' => 'required',
            'description' => 'string|max:1000',
            'category_id' => 'integer|exists:categories,id',
        ]);
        $bundle = new Bundle();
        $bundle->name = $validated['name'];
        $bundle->start_time = $validated['start_time'];
        $bundle->duration = $validated['duration'];
        $bundle->category_id = $validated['category_id'];
        $bundle->description = $validated['description'];
        $bundle->save();
        return response()->json($bundle);

        try {
            $bundle->save();
            return response()->json($bundle);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to create a bundle."
            ], 500);
        }
    }

    // Fetch all bundles
    public function readAllBundles()
    {
        try {
            $bundles = bundle::all();
            return response()->json($bundles);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch bundles."
            ], 500);
        }
    }

    // Fetch a specific bundle
    public function readBundle($id)
    {
        try {
            $bundle = bundle::findOrFail($id);
            return response()->json($bundle);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch the Bundle.",
                "Message" => $error->getMessage()
            ], 500);
        }
    }

    //Update bundle
    public function updatebundle(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'start_time' => 'required|string',
            'duration' => 'required',
            'description' => 'string|max:1000',
            'category_id' => 'integer|exists:categories,id',
        ]);
        try {
            $bundle = bundle::findOrFail($id);
            $bundle->name = $validated['name'];
            $bundle->start_time = $validated['start_time'];
            $bundle->duration = $validated['duration'];
            $bundle->category_id = $validated['category_id'];
            $bundle->description = $validated['description'];
            $bundle->save();
            return response()->json($bundle);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to Save bundle.",
                "Message" => $error->getMessage()
            ], 500);
        }
    }
}
