<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactUsController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|string',
            'phone'        => 'nullable|numeric|digits_between:10,13',
            'inquiry_type' => 'required|in:Bulk Order,Distributorship',
            'address'      => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        $data = ContactUs::create([
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
            'phone' => $request->phone,
            'inquiry_type' => $request->inquiry_type,
            'address' => $request->address
        ]);

        return response()->json([
            'message' => 'Message submitted successfully',
            'status' => true
        ], 200);
    }

    public function index(Request $request)
    {
        $query = ContactUs::query();

        // Search by name only
        if ($request->filled('search')) {
            $query->where('name', 'like', "%" . $request->search . "%");
        }

        // Filter by inquiry type
        if ($request->filled('inquiry_type')) {
            $query->where('inquiry_type', $request->inquiry_type);
        }

        // Sorting
        $sort = $request->input('sort', 'newest');
        $query->orderBy('created_at', $sort === 'oldest' ? 'asc' : 'desc');

        // Pagination
        $perPage = $request->input('per_page', 10);
        $contacts = $query->paginate($perPage);

        if ($contacts->isEmpty()) {
            return response()->json([
                'message' => 'No records found',
                'status' => false,
                'data' => [],
            ], 422);
        }

        return response()->json([
            'status' => true,
            'message' => 'Contact list fetched successfully',
            'data' => $contacts->items(),
            'pagination' => [
                'total' => $contacts->total(),
                'current_page' => $contacts->currentPage(),
                'last_page' => $contacts->lastPage(),
                'per_page' => $contacts->perPage(),
                'next_page_url' => $contacts->nextPageUrl(),
                'prev_page_url' => $contacts->previousPageUrl(),
            ],
        ], 200);
    }
}
