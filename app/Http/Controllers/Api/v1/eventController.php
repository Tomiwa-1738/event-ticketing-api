<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\storeEventRequest;
use App\Http\Requests\updateEventRequest;
use App\Models\events;
use Illuminate\Http\Request;

class eventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = events::where('status', 'published')->orderBy('starts_at')->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(storeEventRequest $request)
    {
        $event = $request->user()->events()->create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'event created.',
            'data' => $event
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(events $event)
    {
        return response()->json([
            'success' => true,
            'data' => $event
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(updateEventRequest $request, events $event)
    {
        $this->authorize('update', $event);

        $event->update($request->validated());


        return response()->json([
            'success' => true,
            'message' => 'Event Updated.',
            'data' => $event
        ]);


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(events $event)
    {
        $this-> authorize('delete', $event);
        $event->delete();
        return response()->json([
            'success' => true,
            'message' => 'event deleted'
        ]);
    }
}
