<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::query();

        // Apply filters
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        if ($request->filled('author')) {
            $query->where('author', 'like', '%' . $request->author . '%');
        }

        // Sorting
        $sort = $request->input('sort', 'newest');
        $query->orderBy('created_at', $sort === 'oldest' ? 'asc' : 'desc');


        // Pagination
        $perPage = $request->get('per_page', 10); // default 10 per page
        $blogs = $query->paginate($perPage);

        if ($blogs->isEmpty()) {
            return response()->json([
                'message' => 'No blogs found',
                'status' => false
            ], 404);
        }

        return response()->json([
            'message' => 'Blogs fetched successfully',
            'status' => true,
            'data' => $blogs->items(),
            'pagination' => [
                'total' => $blogs->total(),
                'current_page' => $blogs->currentPage(),
                'last_page' => $blogs->lastPage(),
                'per_page' => $blogs->perPage(),
                'next_page_url' => $blogs->nextPageUrl(),
                'prev_page_url' => $blogs->previousPageUrl(),
            ],
        ], 200);
    }



    /**
     * Show the form for creating a new resource.
     */
    public function storeOrUpdate(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'id' => 'nullable|exists:blogs,id',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'required|string',
            'published_date' => 'required|date',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Handle image upload if exists
        $imagePath = null;
        if ($request->has('existing_image')) {
            $imagePath = $request->existing_image;
        }
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blogs', 'public');
        }


        $blog = Blog::updateOrCreate(
            ['id' => $request->id],
            [
                'title' => $request->title,
                'author' => $request->author,
                'description' => $request->description,
                'published_date' => $request->published_date,
                'image' => $imagePath
            ]
        );

        return response()->json([
            'message' => $request->id ? 'Blog updated successfully' : 'Blog created successfully',
            'status' => true,
            'data' => $blog
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $blog = Blog::find($id);
        if (!$blog) {
            return response()->json(['message' => 'Blog not found', 'status' => false], 404);
        }
        if ($blog->image && Storage::disk('public')->exists($blog->image)) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();
        return response()->json(['message' => 'Blog deleted successfully', 'status' => true]);
    }
}
