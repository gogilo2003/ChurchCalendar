<?php

namespace App\Http\Controllers;

use App\Services\BookService;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function __construct(
        protected BookService $bookService
    ) {}

    public function index(Request $request)
    {
        $params = $this->buildQueryParams($request);
        $books = $this->bookService->getAll($params);

        return $this->respond($request, ['books' => $books], 'Books/Index');
    }

    public function show(Request $request, int $id)
    {
        $book = $this->bookService->find($id);

        if (! $book) {
            return $this->respondError($request, 'Book not found', 404);
        }

        return $this->respond($request, ['book' => $book], 'Books/Show');
    }

    public function byTestament(Request $request, string $testament)
    {
        $books = $this->bookService->getByTestament($testament);

        return $this->respond($request, ['books' => $books], 'Books/ByTestament');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:books,name',
            'abbreviation' => 'nullable|string|max:10',
            'testament' => 'required|in:OLD,NEW',
        ]);

        $book = $this->bookService->create($validated);

        return $this->respondSuccess($request, 'Book created', $book, 'Books/Index');
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:50|unique:books,name,'.$id,
            'abbreviation' => 'nullable|string|max:10',
            'testament' => 'sometimes|in:OLD,NEW',
        ]);

        $book = $this->bookService->update($id, $validated);

        if (! $book) {
            return $this->respondError($request, 'Book not found', 404);
        }

        return $this->respondSuccess($request, 'Book updated', $book);
    }

    public function destroy(Request $request, int $id)
    {
        $deleted = $this->bookService->delete($id);

        if (! $deleted) {
            return $this->respondError($request, 'Book not found', 404);
        }

        return $this->respondSuccess($request, 'Book deleted');
    }
}
