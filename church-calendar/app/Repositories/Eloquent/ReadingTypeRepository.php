<?php

namespace App\Repositories\Eloquent;

use App\Models\ReadingType;
use App\Repositories\Contracts\ReadingTypeRepositoryInterface;
use Illuminate\Support\Collection;

class ReadingTypeRepository extends BaseRepository implements ReadingTypeRepositoryInterface
{
    public function __construct(ReadingType $model)
    {
        parent::__construct($model);
    }

    public function getOrdered(): Collection
    {
        return $this->model->orderBy('display_order')->get();
    }
}
