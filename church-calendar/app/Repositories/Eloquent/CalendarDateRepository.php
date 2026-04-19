<?php

namespace App\Repositories\Eloquent;

use App\Models\CalendarDate;
use App\Repositories\Contracts\CalendarDateRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class CalendarDateRepository extends BaseRepository implements CalendarDateRepositoryInterface
{
    public function __construct(CalendarDate $model)
    {
        parent::__construct($model);
    }

    public function getByDate(Carbon $date): ?CalendarDate
    {
        return $this->model->where('date', $date->toDateString())->first();
    }

    public function getByDateRange(Carbon $start, Carbon $end): Collection
    {
        return $this->model
            ->where('date', '>=', $start->toDateString())
            ->where('date', '<=', $end->toDateString())
            ->orderBy('date')
            ->get();
    }

    public function getByChurchYear(int $churchYearId): Collection
    {
        return $this->model->where('church_year_id', $churchYearId)->orderBy('date')->get();
    }

    public function getByCalendarDay(int $calendarDayId): Collection
    {
        return $this->model->where('calendar_day_id', $calendarDayId)->get();
    }
}
