<?php

namespace App\Http\Controllers;

use App\Services\CalendarDateService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CalendarDateController extends Controller
{
    public function __construct(
        protected CalendarDateService $calendarDateService
    ) {}

    public function index(Request $request)
    {
        $params = $this->buildQueryParams($request);
        $calendarDates = $this->calendarDateService->getAll($params);

        return $this->respond($request, ['calendar_dates' => $calendarDates], 'CalendarDates/Index');
    }

    public function show(Request $request, int $id)
    {
        $calendarDate = $this->calendarDateService->find($id);

        if (! $calendarDate) {
            return $this->respondError($request, 'Calendar date not found', 404);
        }

        return $this->respond($request, ['calendar_date' => $calendarDate], 'CalendarDates/Show');
    }

    public function byDate(Request $request)
    {
        $date = Carbon::parse($request->input('date', now()->toDateString()));
        $calendarDate = $this->calendarDateService->getByDate($date);

        return $this->respond($request, ['calendar_date' => $calendarDate], 'CalendarDates/ByDate');
    }

    public function byRange(Request $request)
    {
        $start = Carbon::parse($request->input('start_date'));
        $end = Carbon::parse($request->input('end_date'));
        $calendarDates = $this->calendarDateService->getByDateRange($start, $end);

        return $this->respond($request, ['calendar_dates' => $calendarDates], 'CalendarDates/ByRange');
    }

    public function byChurchYear(Request $request, int $churchYearId)
    {
        $calendarDates = $this->calendarDateService->getByChurchYear($churchYearId);

        return $this->respond($request, ['calendar_dates' => $calendarDates], 'CalendarDates/ByChurchYear');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'calendar_day_id' => 'required|exists:calendar_days,id',
            'church_year_id' => 'required|exists:church_years,id',
            'cycle_id' => 'required|exists:liturgical_cycles,id',
            'date' => 'required|date',
        ]);

        $calendarDate = $this->calendarDateService->create($validated);

        return $this->respondSuccess($request, 'Calendar date created', $calendarDate, 'CalendarDates/Index');
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'calendar_day_id' => 'sometimes|exists:calendar_days,id',
            'church_year_id' => 'sometimes|exists:church_years,id',
            'cycle_id' => 'sometimes|exists:liturgical_cycles,id',
            'date' => 'sometimes|date',
        ]);

        $calendarDate = $this->calendarDateService->update($id, $validated);

        if (! $calendarDate) {
            return $this->respondError($request, 'Calendar date not found', 404);
        }

        return $this->respondSuccess($request, 'Calendar date updated', $calendarDate);
    }

    public function destroy(Request $request, int $id)
    {
        $deleted = $this->calendarDateService->delete($id);

        if (! $deleted) {
            return $this->respondError($request, 'Calendar date not found', 404);
        }

        return $this->respondSuccess($request, 'Calendar date deleted');
    }
}
