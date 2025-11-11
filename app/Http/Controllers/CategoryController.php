<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    public function storAndUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'id' => 'nullable|integer|exists:categories,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'status' => false,
                'status_code' => 422,
                'errors' => $validator->errors()
            ], 422);
        }
        $category = Category::updateOrCreate(
            ['id' => $request->id],
            ['name' => $request->name]
        );
        
        $message = $request->id ? 'Category updated successfully' : 'Category created successfully';

        return response()->json([
            'message' => $message,
            'data' => $category,
            'status' => true
        ], 200);
    }
    public function getCategories()
    {
        $categories = Category::all();
        if($categories->isEmpty()){
            return response()->json([
            'message' => 'Category Data not found',
            'data' => [],
            'status' => true
        ],200);
        }

        return response()->json([
            'message' => 'Category list fetched successfully',
            'data' => $categories,
            'status' => true
        ],200);
    }

    public function deleteCategory($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'message' => 'Category not found',
                'status' => false
            ], 422);
        }

        $category->delete();

        return response()->json([
            'message' => 'Category deleted successfully',
            'status' => true,
        ], 200);
    }
}
