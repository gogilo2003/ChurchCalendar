<?php

namespace App\Repositories\Eloquent;

use App\Models\Event;
use App\Repositories\Contracts\EventRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class EventRepository extends BaseRepository implements EventRepositoryInterface
{
    public function __construct(Event $model)
    {
        parent::__construct($model);
    }

    public function getByDate(Carbon $date): Collection
    {
        return $this->model->where('event_date', $date->toDateString())->get();
    }

    public function getByDateRange(Carbon $start, Carbon $end): Collection
    {
        return $this->model
            ->where('event_date', '>=', $start->toDateString())
            ->where('event_date', '<=', $end->toDateString())
            ->orderBy('event_date')
            ->get();
    }

    public function getByCalendarDate(int $calendarDateId): Collection
    {
        return $this->model->where('calendar_date_id', $calendarDateId)->get();
    }
}
