<?php

namespace App\Http\Controllers;

use App\Services\CalendarDayService;
use Illuminate\Http\Request;

class CalendarDayController extends Controller
{
    public function __construct(
        protected CalendarDayService $calendarDayService
    ) {}

    public function index(Request $request)
    {
        $params = $this->buildQueryParams($request);
        $calendarDays = $this->calendarDayService->getAll($params);

        return $this->respond($request, ['calendar_days' => $calendarDays], 'CalendarDays/Index');
    }

    public function show(Request $request, int $id)
    {
        $calendarDay = $this->calendarDayService->find($id);

        if (! $calendarDay) {
            return $this->respondError($request, 'Calendar day not found', 404);
        }

        return $this->respond($request, ['calendar_day' => $calendarDay], 'CalendarDays/Show');
    }

    public function bySeason(Request $request, int $seasonId)
    {
        $calendarDays = $this->calendarDayService->getBySeason($seasonId);

        return $this->respond($request, ['calendar_days' => $calendarDays], 'CalendarDays/BySeason');
    }

    public function majorFeasts(Request $request)
    {
        $calendarDays = $this->calendarDayService->getMajorFeasts();

        return $this->respond($request, ['calendar_days' => $calendarDays], 'CalendarDays/MajorFeasts');
    }

    public function fixedDates(Request $request)
    {
        $calendarDays = $this->calendarDayService->getFixedDates();

        return $this->respond($request, ['calendar_days' => $calendarDays], 'CalendarDays/FixedDates');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'season_id' => 'required|exists:seasons,id',
            'cycle_id' => 'nullable|exists:liturgical_cycles,id',
            'week_number' => 'nullable|integer',
            'weekday' => 'nullable|integer|min:0|max:6',
            'relative_to' => 'nullable|string|max:50',
            'offset_days' => 'nullable|integer',
            'is_fixed_date' => 'boolean',
            'fixed_month' => 'nullable|integer|min:1|max:12',
            'fixed_day' => 'nullable|integer|min:1|max:31',
            'precedence_rank' => 'integer',
            'is_major_feast' => 'boolean',
            'is_observable' => 'boolean',
        ]);

        $calendarDay = $this->calendarDayService->create($validated);

        return $this->respondSuccess($request, 'Calendar day created', $calendarDay, 'CalendarDays/Index');
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:100',
            'season_id' => 'sometimes|exists:seasons,id',
            'cycle_id' => 'nullable|exists:liturgical_cycles,id',
            'week_number' => 'nullable|integer',
            'weekday' => 'nullable|integer|min:0|max:6',
            'relative_to' => 'nullable|string|max:50',
            'offset_days' => 'nullable|integer',
            'is_fixed_date' => 'boolean',
            'fixed_month' => 'nullable|integer|min:1|max:12',
            'fixed_day' => 'nullable|integer|min:1|max:31',
            'precedence_rank' => 'integer',
            'is_major_feast' => 'boolean',
            'is_observable' => 'boolean',
        ]);

        $calendarDay = $this->calendarDayService->update($id, $validated);

        if (! $calendarDay) {
            return $this->respondError($request, 'Calendar day not found', 404);
        }

        return $this->respondSuccess($request, 'Calendar day updated', $calendarDay);
    }

    public function destroy(Request $request, int $id)
    {
        $deleted = $this->calendarDayService->delete($id);

        if (! $deleted) {
            return $this->respondError($request, 'Calendar day not found', 404);
        }

        return $this->respondSuccess($request, 'Calendar day deleted');
    }
}
