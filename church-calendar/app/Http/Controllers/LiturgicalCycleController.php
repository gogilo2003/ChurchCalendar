<?php

namespace App\Http\Controllers;

use App\Services\LiturgicalCycleService;
use Illuminate\Http\Request;

class LiturgicalCycleController extends Controller
{
    public function __construct(
        protected LiturgicalCycleService $liturgicalCycleService
    ) {}

    public function index(Request $request)
    {
        $params = $this->buildQueryParams($request);
        $cycles = $this->liturgicalCycleService->getAll($params);

        return $this->respond($request, ['cycles' => $cycles], 'LiturgicalCycles/Index');
    }

    public function show(Request $request, int $id)
    {
        $cycle = $this->liturgicalCycleService->find($id);

        if (! $cycle) {
            return $this->respondError($request, 'Liturgical cycle not found', 404);
        }

        return $this->respond($request, ['cycle' => $cycle], 'LiturgicalCycles/Show');
    }

    public function current(Request $request)
    {
        $cycle = $this->liturgicalCycleService->getCurrent();

        return $this->respond($request, ['cycle' => $cycle], 'LiturgicalCycles/Current');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:10|unique:liturgical_cycles,name',
            'description' => 'nullable|string',
        ]);

        $cycle = $this->liturgicalCycleService->create($validated);

        return $this->respondSuccess($request, 'Liturgical cycle created', $cycle, 'LiturgicalCycles/Index');
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:10|unique:liturgical_cycles,name,'.$id,
            'description' => 'nullable|string',
        ]);

        $cycle = $this->liturgicalCycleService->update($id, $validated);

        if (! $cycle) {
            return $this->respondError($request, 'Liturgical cycle not found', 404);
        }

        return $this->respondSuccess($request, 'Liturgical cycle updated', $cycle);
    }

    public function destroy(Request $request, int $id)
    {
        $deleted = $this->liturgicalCycleService->delete($id);

        if (! $deleted) {
            return $this->respondError($request, 'Liturgical cycle not found', 404);
        }

        return $this->respondSuccess($request, 'Liturgical cycle deleted');
    }
}
