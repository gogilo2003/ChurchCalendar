<?php

namespace App\Repositories\Eloquent;

use App\Models\Tag;
use App\Repositories\Contracts\TagRepositoryInterface;
use Illuminate\Support\Collection;

class TagRepository extends BaseRepository implements TagRepositoryInterface
{
    public function __construct(Tag $model)
    {
        parent::__construct($model);
    }

    public function findByName(string $name): ?Tag
    {
        return $this->model->where('name', $name)->first();
    }

    public function getByCalendarDay(int $calendarDayId): Collection
    {
        return $this->model->whereHas('calendarDays', function ($query) use ($calendarDayId) {
            $query->where('calendar_days.id', $calendarDayId);
        })->get();
    }
}
