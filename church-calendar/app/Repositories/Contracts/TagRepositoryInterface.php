<?php

namespace App\Repositories\Contracts;

use App\Models\Tag;
use Illuminate\Support\Collection;

interface TagRepositoryInterface extends RepositoryInterface
{
    public function findByName(string $name): ?Tag;

    public function getByCalendarDay(int $calendarDayId): Collection;
}
