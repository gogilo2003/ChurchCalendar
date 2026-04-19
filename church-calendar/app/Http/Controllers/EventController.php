<?php

namespace App\Http\Controllers;

use App\Services\EventService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function __construct(
        protected EventService $eventService
    ) {}

    public function index(Request $request)
    {
        $params = $this->buildQueryParams($request);
        $events = $this->eventService->getAll($params);

        return $this->respond($request, ['events' => $events], 'Events/Index');
    }

    public function show(Request $request, int $id)
    {
        $event = $this->eventService->find($id);

        if (! $event) {
            return $this->respondError($request, 'Event not found', 404);
        }

        return $this->respond($request, ['event' => $event], 'Events/Show');
    }

    public function byDate(Request $request)
    {
        $date = Carbon::parse($request->input('date', now()->toDateString()));
        $events = $this->eventService->getByDate($date);

        return $this->respond($request, ['events' => $events], 'Events/ByDate');
    }

    public function byRange(Request $request)
    {
        $start = Carbon::parse($request->input('start_date'));
        $end = Carbon::parse($request->input('end_date'));
        $events = $this->eventService->getByDateRange($start, $end);

        return $this->respond($request, ['events' => $events], 'Events/ByRange');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'calendar_date_id' => 'nullable|exists:calendar_dates,id',
            'location' => 'nullable|string|max:150',
            'is_all_day' => 'boolean',
        ]);

        $event = $this->eventService->create($validated);

        return $this->respondSuccess($request, 'Event created', $event, 'Events/Index');
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:150',
            'description' => 'nullable|string',
            'event_date' => 'sometimes|date',
            'calendar_date_id' => 'nullable|exists:calendar_dates,id',
            'location' => 'nullable|string|max:150',
            'is_all_day' => 'boolean',
        ]);

        $event = $this->eventService->update($id, $validated);

        if (! $event) {
            return $this->respondError($request, 'Event not found', 404);
        }

        return $this->respondSuccess($request, 'Event updated', $event);
    }

    public function destroy(Request $request, int $id)
    {
        $deleted = $this->eventService->delete($id);

        if (! $deleted) {
            return $this->respondError($request, 'Event not found', 404);
        }

        return $this->respondSuccess($request, 'Event deleted');
    }
}
