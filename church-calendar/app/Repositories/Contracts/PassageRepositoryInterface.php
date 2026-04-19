<?php

namespace App\Repositories\Contracts;

use Illuminate\Support\Collection;

interface PassageRepositoryInterface extends RepositoryInterface
{
    public function getByBook(int $bookId): Collection;

    public function search(string $query): Collection;
}
