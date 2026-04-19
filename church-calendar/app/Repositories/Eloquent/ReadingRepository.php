<?php

namespace App\Repositories\Eloquent;

use App\Models\Reading;
use App\Repositories\Contracts\ReadingRepositoryInterface;
use Illuminate\Support\Collection;

class ReadingRepository extends BaseRepository implements ReadingRepositoryInterface
{
    public function __construct(Reading $model)
    {
        parent::__construct($model);
    }

    public function getByReadingSet(int $readingSetId): Collection
    {
        return $this->model->where('reading_set_id', $readingSetId)->orderBy('order_index')->get();
    }

    public function getByReadingType(int $readingTypeId): Collection
    {
        return $this->model->where('reading_type_id', $readingTypeId)->get();
    }
}
