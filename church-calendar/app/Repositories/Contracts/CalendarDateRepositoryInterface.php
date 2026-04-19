<?php

namespace App\Repositories\Contracts;

use App\Models\CalendarDate;
use Carbon\Carbon;
use Illuminate\Support\Collection;

interface CalendarDateRepositoryInterface extends RepositoryInterface
{
    public function getByDate(Carbon $date): ?CalendarDate;

    public function getByDateRange(Carbon $start, Carbon $end): Collection;

    public function getByChurchYear(int $churchYearId): Collection;

    public function getByCalendarDay(int $calendarDayId): Collection;
}
