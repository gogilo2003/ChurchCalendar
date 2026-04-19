<?php

namespace App\Http\Controllers;

use App\Services\TagService;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function __construct(
        protected TagService $tagService
    ) {}

    public function index(Request $request)
    {
        $params = $this->buildQueryParams($request);
        $tags = $this->tagService->getAll($params);

        return $this->respond($request, ['tags' => $tags], 'Tags/Index');
    }

    public function show(Request $request, int $id)
    {
        $tag = $this->tagService->find($id);

        if (! $tag) {
            return $this->respondError($request, 'Tag not found', 404);
        }

        return $this->respond($request, ['tag' => $tag], 'Tags/Show');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:tags,name',
        ]);

        $tag = $this->tagService->create($validated);

        return $this->respondSuccess($request, 'Tag created', $tag, 'Tags/Index');
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:50|unique:tags,name,'.$id,
        ]);

        $tag = $this->tagService->update($id, $validated);

        if (! $tag) {
            return $this->respondError($request, 'Tag not found', 404);
        }

        return $this->respondSuccess($request, 'Tag updated', $tag);
    }

    public function destroy(Request $request, int $id)
    {
        $deleted = $this->tagService->delete($id);

        if (! $deleted) {
            return $this->respondError($request, 'Tag not found', 404);
        }

        return $this->respondSuccess($request, 'Tag deleted');
    }
}
