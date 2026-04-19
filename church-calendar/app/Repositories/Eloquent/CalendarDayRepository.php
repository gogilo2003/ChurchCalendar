<?php

namespace App\Repositories\Eloquent;

use App\Models\CalendarDay;
use App\Repositories\Contracts\CalendarDayRepositoryInterface;
use Illuminate\Support\Collection;

class CalendarDayRepository extends BaseRepository implements CalendarDayRepositoryInterface
{
    public function __construct(CalendarDay $model)
    {
        parent::__construct($model);
    }

    public function getBySeason(int $seasonId): Collection
    {
        return $this->model->where('season_id', $seasonId)->get();
    }

    public function getByCycle(int $cycleId): Collection
    {
        return $this->model->where('cycle_id', $cycleId)->get();
    }

    public function getFixedDates(): Collection
    {
        return $this->model->where('is_fixed_date', true)->get();
    }

    public function getMajorFeasts(): Collection
    {
        return $this->model->where('is_major_feast', true)->get();
    }
}
