<?php

namespace App\Http\Controllers;

use App\Services\PassageService;
use Illuminate\Http\Request;

class PassageController extends Controller
{
    public function __construct(
        protected PassageService $passageService
    ) {}

    public function index(Request $request)
    {
        $params = $this->buildQueryParams($request);
        $passages = $this->passageService->getAll($params);

        return $this->respond($request, ['passages' => $passages], 'Passages/Index');
    }

    public function show(Request $request, int $id)
    {
        $passage = $this->passageService->find($id);

        if (! $passage) {
            return $this->respondError($request, 'Passage not found', 404);
        }

        return $this->respond($request, ['passage' => $passage], 'Passages/Show');
    }

    public function byBook(Request $request, int $bookId)
    {
        $passages = $this->passageService->getByBook($bookId);

        return $this->respond($request, ['passages' => $passages], 'Passages/ByBook');
    }

    public function search(Request $request)
    {
        $query = $request->input('q', '');
        $passages = $this->passageService->search($query);

        return $this->respond($request, ['passages' => $passages], 'Passages/Search');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'chapter_start' => 'required|integer|min:1',
            'verse_start' => 'required|integer|min:1',
            'chapter_end' => 'nullable|integer|min:1',
            'verse_end' => 'nullable|integer|min:1',
            'display_text' => 'required|string|max:100',
        ]);

        $passage = $this->passageService->create($validated);

        return $this->respondSuccess($request, 'Passage created', $passage, 'Passages/Index');
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'book_id' => 'sometimes|exists:books,id',
            'chapter_start' => 'sometimes|integer|min:1',
            'verse_start' => 'sometimes|integer|min:1',
            'chapter_end' => 'nullable|integer|min:1',
            'verse_end' => 'nullable|integer|min:1',
            'display_text' => 'sometimes|string|max:100',
        ]);

        $passage = $this->passageService->update($id, $validated);

        if (! $passage) {
            return $this->respondError($request, 'Passage not found', 404);
        }

        return $this->respondSuccess($request, 'Passage updated', $passage);
    }

    public function destroy(Request $request, int $id)
    {
        $deleted = $this->passageService->delete($id);

        if (! $deleted) {
            return $this->respondError($request, 'Passage not found', 404);
        }

        return $this->respondSuccess($request, 'Passage deleted');
    }
}
