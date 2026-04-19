<?php

namespace App\Repositories\Eloquent;

use App\Models\LiturgicalCycle;
use App\Repositories\Contracts\LiturgicalCycleRepositoryInterface;

class LiturgicalCycleRepository extends BaseRepository implements LiturgicalCycleRepositoryInterface
{
    public function __construct(LiturgicalCycle $model)
    {
        parent::__construct($model);
    }

    public function findByName(string $name): ?LiturgicalCycle
    {
        return $this->model->where('name', $name)->first();
    }

    public function getCurrentCycle(): ?LiturgicalCycle
    {
        return $this->model->where('is_current', true)->first();
    }
}
