<?php

namespace App\Repositories\Eloquent;

use App\Models\ReadingSet;
use App\Repositories\Contracts\ReadingSetRepositoryInterface;
use Illuminate\Support\Collection;

class ReadingSetRepository extends BaseRepository implements ReadingSetRepositoryInterface
{
    public function __construct(ReadingSet $model)
    {
        parent::__construct($model);
    }

    public function getByCalendarDay(int $calendarDayId): Collection
    {
        return $this->model->where('calendar_day_id', $calendarDayId)->get();
    }

    public function getByCycle(int $cycleId): Collection
    {
        return $this->model->where('cycle_id', $cycleId)->get();
    }
}
