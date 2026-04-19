<?php

namespace App\Http\Controllers;

use App\Services\SeasonService;
use Illuminate\Http\Request;

class SeasonController extends Controller
{
    public function __construct(
        protected SeasonService $seasonService
    ) {}

    public function index(Request $request)
    {
        $params = $this->buildQueryParams($request);
        $seasons = $this->seasonService->getAll($params);

        return $this->respond($request, ['seasons' => $seasons], 'Seasons/Index');
    }

    public function show(Request $request, int $id)
    {
        $season = $this->seasonService->find($id);

        if (! $season) {
            return $this->respondError($request, 'Season not found', 404);
        }

        return $this->respond($request, ['season' => $season], 'Seasons/Show');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:seasons,name',
            'display_order' => 'required|integer',
            'liturgical_color' => 'nullable|string|max:20',
        ]);

        $season = $this->seasonService->create($validated);

        return $this->respondSuccess($request, 'Season created', $season, 'Seasons/Index');
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:50|unique:seasons,name,'.$id,
            'display_order' => 'sometimes|integer',
            'liturgical_color' => 'nullable|string|max:20',
        ]);

        $season = $this->seasonService->update($id, $validated);

        if (! $season) {
            return $this->respondError($request, 'Season not found', 404);
        }

        return $this->respondSuccess($request, 'Season updated', $season);
    }

    public function destroy(Request $request, int $id)
    {
        $deleted = $this->seasonService->delete($id);

        if (! $deleted) {
            return $this->respondError($request, 'Season not found', 404);
        }

        return $this->respondSuccess($request, 'Season deleted');
    }
}
