<?php

namespace App\Repositories\Eloquent;

use App\Models\ChurchYear;
use App\Repositories\Contracts\ChurchYearRepositoryInterface;
use Illuminate\Support\Collection;

class ChurchYearRepository extends BaseRepository implements ChurchYearRepositoryInterface
{
    public function __construct(ChurchYear $model)
    {
        parent::__construct($model);
    }

    public function getByCycle(int $cycleId): Collection
    {
        return $this->model->where('cycle_id', $cycleId)->get();
    }

    public function findByYear(int $year): ?ChurchYear
    {
        return $this->model
            ->whereRaw('YEAR(start_date) <= ? AND YEAR(end_date) >= ?', [$year, $year])
            ->first();
    }

    public function getCurrentYear(): ?ChurchYear
    {
        $today = now()->toDateString();

        return $this->model
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->first();
    }
}
