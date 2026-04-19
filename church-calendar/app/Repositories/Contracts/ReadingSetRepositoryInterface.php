<?php

namespace App\Repositories\Contracts;

use Illuminate\Support\Collection;

interface ReadingSetRepositoryInterface extends RepositoryInterface
{
    public function getByCalendarDay(int $calendarDayId): Collection;

    public function getByCycle(int $cycleId): Collection;
}
