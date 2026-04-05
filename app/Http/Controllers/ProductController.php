<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    /**
     * Display a listing of products.
     * GET /api/products
     */
    public function index(Request $request)
    {
        try {
            $query = Product::with('category');

            // Filter by product name (q)
            if ($request->has('q') && $request->q) {
                $query->where('name', 'like', '%' . $request->q . '%');
            }

            // Filter by category
            if ($request->has('category') && $request->category) {
                $query->where('category_id', $request->category);
            }

            // Filter by date added
            if ($request->has('date_added') && $request->date_added) {
                $query->whereDate('created_at', $request->date_added);
            }

            // Paginate 15 records per page
            $products = $query->paginate(15);

            return response()->json($products, 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified product.
     * GET /api/products/{id}
     */
    public function show($id)
    {
        try {
            $product = Product::with('category')->find($id);

            if (!$product) {
                return response()->json([
                    'message' => 'Product does not exist'
                ], 404);
            }

            return response()->json($product, 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created product.
     * POST /api/products
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'category' => 'required|exists:categories,id',
                'price' => 'required|numeric|min:0'
            ]);

            $product = Product::create([
                'name' => $validated['name'],
                'category_id' => $validated['category'],
                'price' => $validated['price']
            ]);

            return response()->json([
                'message' => 'Product successfully saved',
                'product' => $product
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation errors',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified product.
     * PUT /api/products/{id}
     */
    public function update(Request $request, $id)
    {
        try {
            $product = Product::find($id);

            if (!$product) {
                return response()->json([
                    'message' => 'Product does not exist'
                ], 404);
            }

            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'category' => 'sometimes|required|exists:categories,id',
                'price' => 'sometimes|required|numeric|min:0'
            ]);

            if (isset($validated['name'])) {
                $product->name = $validated['name'];
            }
            if (isset($validated['category'])) {
                $product->category_id = $validated['category'];
            }
            if (isset($validated['price'])) {
                $product->price = $validated['price'];
            }

            $product->save();

            return response()->json([
                'message' => 'Product successfully updated',
                'product' => $product
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation errors',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified product.
     * DELETE /api/products/{id}
     */
    public function destroy($id)
    {
        try {
            $product = Product::find($id);

            if (!$product) {
                return response()->json([
                    'message' => 'Product does not exist'
                ], 404);
            }

            $product->delete();

            return response()->json([
                'message' => 'Product successfully deleted'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}