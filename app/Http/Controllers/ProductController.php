<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function getByCategoryId($id)
    {
        $products = Product::where('category_id', $id)->get();

        if ($products->isEmpty()) {
            return response()->json([
                'message' => 'No products found for this category',
                'status' => false,
                'status_code' => 404,
            ], 404);
        }

        return response()->json([
            'message' => 'Products fetched successfully',
            'status' => true,
            'status_code' => 200,
            'data' => $products,
        ]);
    }
    public function getProductList(Request $request)
    {
        $query = Product::query();
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 10);
        $products = $query->paginate($perPage);

        if ($products->isEmpty()) {
            return response()->json([
                'message' => 'No products found',
                'status' => false,
                'data' => [],
            ], 422);
        }

        return response()->json([
            'message' => 'Product list fetched successfully',
            'status' => true,
            'data' => $products->items(),
            'pagination' => [
                'total' => $products->total(),
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'next_page_url' => $products->nextPageUrl(),
                'prev_page_url' => $products->previousPageUrl(),
            ],
        ]);
    }
    public function storeOrUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric',
            'fake_price' => 'nullable|numeric',
            'description' => 'nullable|string',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'use' => 'nullable|string',
            'sizes' => 'nullable|array',
            'sizes.*' => 'required|string',
            'masterbox' => 'nullable|integer', 
            'masterbox_size' => 'nullable|string', 
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'status' => false,
                'status_code' => 422,
                'errors' => $validator->errors()
            ], 422);
        }

        // $category = Category::find($request->category_id);
        $folderName = 'products/' . str_replace(' ', '_', strtolower($request->category_id));

        $imagePaths = [];
        if ($request->has('existing_images') && is_array($request->existing_images)) {
            $imagePaths = array_filter($request->existing_images); // Avoid empty/null values
        }

        // 2. Add new uploaded images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store($folderName, 'public');
            }
        }
        $product = Product::updateOrCreate(
            ['id' => $request->id],
            [
                'name' => $request->name,
                'category_id' => $request->category_id,
                'price' => $request->price,
                'fake_price' => $request->fake_price,
                'description' => $request->description,
                'use' => $request->use,
                'images' => $imagePaths,
                'sizes' => $request->sizes,
                'masterbox' => $request->masterbox,
                'masterbox_size' => $request->masterbox_size,
            ]
        );

        return response()->json([
            'status' => true,
            'message' => $request->id ? 'Product updated successfully' : 'Product created successfully',
            'data' => $product,
        ]);
    }

    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['status' => false, 'message' => 'Product not found'], 422);
        }

        return response()->json([
            'status' => true,
            'data' => $product,
        ]);
    }

    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['status' => false, 'message' => 'Product not found'], 422);
        }

        // Delete images from storage
        if ($product->images) {
            foreach ($product->images as $path) {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
        }

        $product->delete();

        return response()->json([
            'status' => true,
            'message' => 'Product deleted successfully',
        ], 200);
    }
}
