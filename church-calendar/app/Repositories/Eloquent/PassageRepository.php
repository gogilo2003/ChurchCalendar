<?php

namespace App\Repositories\Eloquent;

use App\Models\Passage;
use App\Repositories\Contracts\PassageRepositoryInterface;
use Illuminate\Support\Collection;

class PassageRepository extends BaseRepository implements PassageRepositoryInterface
{
    public function __construct(Passage $model)
    {
        parent::__construct($model);
    }

    public function getByBook(int $bookId): Collection
    {
        return $this->model->where('book_id', $bookId)->get();
    }

    public function search(string $query): Collection
    {
        return $this->model->where('display_text', 'like', "%{$query}%")->get();
    }
}
