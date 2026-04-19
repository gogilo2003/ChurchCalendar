<?php

namespace App\Http\Controllers;

use App\Services\ReadingTypeService;
use Illuminate\Http\Request;

class ReadingTypeController extends Controller
{
    public function __construct(
        protected ReadingTypeService $readingTypeService
    ) {}

    public function index(Request $request)
    {
        $readingTypes = $this->readingTypeService->getAll();

        return $this->respond($request, ['reading_types' => $readingTypes], 'ReadingTypes/Index');
    }

    public function show(Request $request, int $id)
    {
        $readingType = $this->readingTypeService->find($id);

        if (! $readingType) {
            return $this->respondError($request, 'Reading type not found', 404);
        }

        return $this->respond($request, ['reading_type' => $readingType], 'ReadingTypes/Show');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:reading_types,name',
            'display_order' => 'required|integer',
        ]);

        $readingType = $this->readingTypeService->create($validated);

        return $this->respondSuccess($request, 'Reading type created', $readingType, 'ReadingTypes/Index');
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:50|unique:reading_types,name,'.$id,
            'display_order' => 'sometimes|integer',
        ]);

        $readingType = $this->readingTypeService->update($id, $validated);

        if (! $readingType) {
            return $this->respondError($request, 'Reading type not found', 404);
        }

        return $this->respondSuccess($request, 'Reading type updated', $readingType);
    }

    public function destroy(Request $request, int $id)
    {
        $deleted = $this->readingTypeService->delete($id);

        if (! $deleted) {
            return $this->respondError($request, 'Reading type not found', 404);
        }

        return $this->respondSuccess($request, 'Reading type deleted');
    }
}
