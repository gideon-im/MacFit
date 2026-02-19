<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller

{
    // Create Category
    public function saveCategory(Request $request)
    {
        $request->validate([
            'id' => 'required|string|max:255',
            'name' => 'required|string',
            'description' => 'string|max:1000',


        ]);
        $Category = new Category();
        $Category->name = $request->name;
        $Category->description = $request->description;
        $Category->save();

        try {
            $Category->save();
            return response()->json($Category);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to create a Category."
            ], 500);
        }
    }

    // Fetch all Categories
    public function fetchCategories()
    {
        try {
            $Categories = Category::all();
            return response()->json($Categories);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch Categories."
            ], 500);
        }
    }

    // Fetch a specific Category
    public function fetchCategory($id)
    {
        try {
            $Category = Category::findOrFail($id);
            return response()->json($Category);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch the Category.",
                "Message" => $error->getMessage()
            ], 500);
        }
    }

    //Update Category
    public function updateCategory(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:Categories,name,' . $id,
            'description' => 'nullable|string|max:1000'
        ]);

        try {
            $existingCategory = Category::findOrFail($id);
            $existingCategory->name = $validated['name'];
            $existingCategory->description = $validated['description'] ?? $existingCategory->description;
            $existingCategory->save();
            return response()->json($existingCategory);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to Save Category.",
                "Message" => $error->getMessage()
            ], 500);
        }
    }

    // Delete Category
    public function deleteCategory($id)
    {
        try {
            $Category = Category::findOrFail($id);
            $Category->delete();

            return response()->json([
                "Message" => "Category deleted successfully."
            ]);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to delete the Category.",
                "Message" => $error->getMessage()
            ], 500);
        }
    }
}
