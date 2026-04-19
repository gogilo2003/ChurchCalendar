<?php

namespace App\Repositories\Eloquent;

use App\Models\Season;
use App\Repositories\Contracts\SeasonRepositoryInterface;
use Illuminate\Support\Collection;

class SeasonRepository extends BaseRepository implements SeasonRepositoryInterface
{
    public function __construct(Season $model)
    {
        parent::__construct($model);
    }

    public function getOrdered(): Collection
    {
        return $this->model->orderBy('display_order')->get();
    }

    public function findByName(string $name): ?Season
    {
        return $this->model->where('name', $name)->first();
    }
}
