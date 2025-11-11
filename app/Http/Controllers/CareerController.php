<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Career;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CareerController extends Controller
{
    public function storeData(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'             => 'required|string|max:255',
            'qualification'    => 'required|string|max:255',
            'mobile'           => 'required|numeric|digits_between:10,12',
            'email'            => 'required|email|max:255',
            'experience'       => 'nullable|string|max:100',
            'functional_area'  => 'nullable|string|max:100',
            'current_industry' => 'nullable|string|max:100',
            'position'         => 'required|string|max:255',
            'postal_address'   => 'required|string',
            'resume'           => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only([
            'name',
            'qualification',
            'mobile',
            'email',
            'experience',
            'functional_area',
            'current_industry',
            'position',
            'postal_address'
        ]);

        if ($request->hasFile('resume')) {
            $data['resume'] = $request->file('resume')->store('resumes', 'public');
        }

        $application = Career::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Application submitted successfully',
            'data' => $application
        ], 200);
    }
    public function getApplicationList(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $sort = $request->input('sort', 'newest');

        $query = Career::query();

        // Apply filters
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('position')) {
            $query->where('position', 'like', '%' . $request->position . '%');
        }

        if ($request->filled('experience')) {
            $query->where('experience', $request->experience);
        }

        // Sort by created_at
        if ($sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('created_at', 'desc'); // Default to newest
        }

        $applications = $query->paginate($perPage);

        if ($applications->isEmpty()) {
            return response()->json([
                'message' => 'No job applications found',
                'status' => false,
                'data' => [],
            ], 422);
        }

        return response()->json([
            'message' => 'Job applications fetched successfully',
            'status' => true,
            'status_code' => 200,
            'data' => $applications->items(),
            'pagination' => [
                'total' => $applications->total(),
                'current_page' => $applications->currentPage(),
                'last_page' => $applications->lastPage(),
                'per_page' => $applications->perPage(),
                'next_page_url' => $applications->nextPageUrl(),
                'prev_page_url' => $applications->previousPageUrl(),
            ]
        ]);
    }
}
