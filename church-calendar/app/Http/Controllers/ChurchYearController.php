<?php

namespace App\Http\Controllers;

use App\Services\ChurchYearService;
use Illuminate\Http\Request;

class ChurchYearController extends Controller
{
    public function __construct(
        protected ChurchYearService $churchYearService
    ) {}

    public function index(Request $request)
    {
        $params = $this->buildQueryParams($request);
        $churchYears = $this->churchYearService->getAll($params);

        return $this->respond($request, ['church_years' => $churchYears], 'ChurchYears/Index');
    }

    public function show(Request $request, int $id)
    {
        $churchYear = $this->churchYearService->find($id);

        if (! $churchYear) {
            return $this->respondError($request, 'Church year not found', 404);
        }

        return $this->respond($request, ['church_year' => $churchYear], 'ChurchYears/Show');
    }

    public function current(Request $request)
    {
        $churchYear = $this->churchYearService->getCurrent();

        return $this->respond($request, ['church_year' => $churchYear], 'ChurchYears/Current');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:20',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'cycle_id' => 'required|exists:liturgical_cycles,id',
        ]);

        $churchYear = $this->churchYearService->create($validated);

        return $this->respondSuccess($request, 'Church year created', $churchYear, 'ChurchYears/Index');
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:20',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after:start_date',
            'cycle_id' => 'sometimes|exists:liturgical_cycles,id',
        ]);

        $churchYear = $this->churchYearService->update($id, $validated);

        if (! $churchYear) {
            return $this->respondError($request, 'Church year not found', 404);
        }

        return $this->respondSuccess($request, 'Church year updated', $churchYear);
    }

    public function destroy(Request $request, int $id)
    {
        $deleted = $this->churchYearService->delete($id);

        if (! $deleted) {
            return $this->respondError($request, 'Church year not found', 404);
        }

        return $this->respondSuccess($request, 'Church year deleted');
    }
}
