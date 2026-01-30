<?php

namespace App\Http\Controllers;

use App\Http\Requests\Event\StoreRequest;
use App\Http\Requests\Event\UpdateRequest;
use App\Http\Resources\EventResource;
use App\Models\Event;
use App\Services\EventService;
use Illuminate\Http\Request;

class EventController extends Controller
{
    protected $eventService;

    public function __construct(EventService $eventService)
    {
        $this->eventService = $eventService;
    }

    public function store(StoreRequest $request)
    {
        $validated = $request->validated();

        $event = $this->eventService->createEvent($validated, $request->user()->id);

        return response()->json([
            'message' => 'Event created successfully',
            'event' => new EventResource($event),
        ], 201);
    }

    public function update(UpdateRequest $request, Event $event)
    {
        $validated = $request->validated();

        if($event->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'You are not authorized to update this event',
            ], 403);
        }
        
        $event = $this->eventService->updateEvent($validated, $event);

        return response()->json([
            'message' => 'Event updated successfully',
            'event' => new EventResource($event),
        ]);
    }

    // index untuk menampilkan event yg hanya dibuat oleh organizer
    public function index(Request $request)
    {
        $user = $request->user()->id;

        $events = $this->eventService->getEventsByUserId($user);

        return response()->json([
            'message' => 'Events retrieved successfully',
            'events' => EventResource::collection($events),
        ]);
    }

    // index menampilkan seluruh event untuk role = attendee
    public function indexAll()
    {
        $events = $this->eventService->getAllEvents();

        return response()->json([
            'message' => 'Events retrieved successfully',
            'events' => EventResource::collection($events),
        ]);
    }
}
