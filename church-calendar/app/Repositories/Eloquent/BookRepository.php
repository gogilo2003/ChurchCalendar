<?php

namespace App\Repositories\Eloquent;

use App\Models\Book;
use App\Repositories\Contracts\BookRepositoryInterface;
use Illuminate\Support\Collection;

class BookRepository extends BaseRepository implements BookRepositoryInterface
{
    public function __construct(Book $model)
    {
        parent::__construct($model);
    }

    public function getByTestament(string $testament): Collection
    {
        return $this->model->where('testament', $testament)->get();
    }

    public function findByAbbreviation(string $abbreviation): ?Book
    {
        return $this->model->where('abbreviation', $abbreviation)->first();
    }
}
