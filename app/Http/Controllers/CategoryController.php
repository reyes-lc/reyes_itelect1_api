<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of all categories.
     * GET /api/categories
     */
    public function index()
    {
        $categories = Category::all();
        
        return response()->json([
            'categories' => $categories
        ], 200);
    }

    /**
     * Store a new category
     * POST /api/categories
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);
        
        $category = Category::create($validated);
        
        return response()->json($category, 201);
    }
    
    /**
     * Get products under a specific category
     * GET /api/categories/{id}/products
     */
    public function getProducts($id)
    {
        $category = Category::find($id);
        
        if (!$category) {
            return response()->json([
                'message' => 'Category not found'
            ], 404);
        }
        
        $products = $category->products()->paginate(15);
        
        return response()->json([
            'category' => $category->name,
            'products' => $products
        ], 200);
    }

    /**
     * Update the specified category.
     * PUT /api/categories/{id}
     */
    public function update(Request $request, $id)
    {
        $category = Category::find($id);
        
        // Check if category exists
        if (!$category) {
            return response()->json([
                'message' => 'Category does not exist'
            ], 404);
        }
        
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);
        
        // Update the category name
        $category->name = $validated['name'];
        $category->save();
        
        return response()->json([
            'message' => 'Category successfully updated',
            'category' => $category
        ], 200);
    }

    /**
     * Remove the specified category.
     * DELETE /api/categories/{id}
     */
    public function destroy($id)
    {
        $category = Category::find($id);
        
        // Check if category exists
        if (!$category) {
            return response()->json([
                'message' => 'Category does not exist'
            ], 404);
        }
        
        // Check if category has products
        if ($category->products()->count() > 0) {
            return response()->json([
                'message' => 'Cannot delete category with existing products. Delete the products first.'
            ], 400);
        }
        
        $category->delete();
        
        return response()->json([
            'message' => 'Category successfully deleted'
        ], 200);
    }
}