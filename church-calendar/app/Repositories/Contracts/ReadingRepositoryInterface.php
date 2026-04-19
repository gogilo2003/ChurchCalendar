<?php

namespace App\Repositories\Contracts;

use Illuminate\Support\Collection;

interface ReadingRepositoryInterface extends RepositoryInterface
{
    public function getByReadingSet(int $readingSetId): Collection;

    public function getByReadingType(int $readingTypeId): Collection;
}
