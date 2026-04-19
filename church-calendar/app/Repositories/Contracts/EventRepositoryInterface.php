<?php

namespace App\Repositories\Contracts;

use Carbon\Carbon;
use Illuminate\Support\Collection;

interface EventRepositoryInterface extends RepositoryInterface
{
    public function getByDate(Carbon $date): Collection;

    public function getByDateRange(Carbon $start, Carbon $end): Collection;

    public function getByCalendarDate(int $calendarDateId): Collection;
}
