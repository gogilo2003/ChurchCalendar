<?php

namespace App\Repositories\Contracts;

use App\Models\Book;
use Illuminate\Support\Collection;

interface BookRepositoryInterface extends RepositoryInterface
{
    public function getByTestament(string $testament): Collection;

    public function findByAbbreviation(string $abbreviation): ?Book;
}
