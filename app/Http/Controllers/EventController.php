<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\Event;

class EventController extends Controller
{
    public function getEventList(Request $request)
    {
        $query = Event::query();

        // Filter by title (case-insensitive, partial match)
        if ($request->has('title') && $request->title != '') {
            $query->where('title', 'LIKE', '%' . $request->title . '%');
        }

        // Filter by date (exact match)
        if ($request->has('date') && $request->date != '') {
            $query->whereDate('date', $request->date); // assuming `event_date` is the column
        }

         $query->orderBy('date', 'desc');

        // Pagination
        $perPage = $request->get('per_page', 10);
        $events = $query->paginate($perPage);

        if ($events->isEmpty()) {
            return response()->json([
                'message' => 'No Event Data found',
                'status' => false,
                'data' => [],
            ], 422);
        }

        return response()->json([
            'message' => 'Event list fetched successfully',
            'status' => true,
            'data' => $events->items(),
             'pagination' => [
                'total' => $events->total(),
                'current_page' => $events->currentPage(),
                'last_page' => $events->lastPage(),
                'per_page' => $events->perPage(),
                'next_page_url' => $events->nextPageUrl(),
                'prev_page_url' => $events->previousPageUrl(),
            ],
        ], 200);
    }

    public function eventStoreOrUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'id' => 'nullable|exists:events,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Store existing images if editing
        $imagePaths = [];
        if ($request->has('existing_images') && is_array($request->existing_images)) {
            $imagePaths = array_filter($request->existing_images);
        }

        // Store new uploaded images
        if ($request->hasFile('images')) {
            $folder = 'events/' . $request->date;
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store($folder, 'public');
            }
        }

        $event = Event::updateOrCreate(
            ['id' => $request->id], // if id is passed → update
            [
                'title' => $request->title,
                'description' => $request->description,
                'date' => $request->date,
                'images' => $imagePaths,
            ]
        );

        return response()->json([
            'status' => true,
            'message' => $request->id ? 'Event updated successfully' : 'Event created successfully',
            'data' => $event
        ]);
    }
    public function eventShow($id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json(['status' => false, 'message' => 'Event not found'], 422);
        }

        return response()->json(['status' => true, 'data' => $event]);
    }
    public function eventDelete($id)
    {
        $event = Event::find($id);
        if (!$event) {
            return response()->json(['status' => false, 'message' => 'Event not found'], 422);
        }

        if ($event->images) {
            foreach ($event->images as $path) {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
        }

        $event->delete();

        return response()->json([
            'status' => true,
            'message' => 'Event deleted successfully'
        ]);
    }
}
