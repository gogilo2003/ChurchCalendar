<?php

namespace App\Services;

use App\DTO\QueryParams;
use App\Repositories\Contracts\EventRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class EventService
{
    public function __construct(
        protected EventRepositoryInterface $eventRepository
    ) {}

    public function getAll(?QueryParams $params = null): Collection|LengthAwarePaginator
    {
        return $this->eventRepository->all($params);
    }

    public function find(int $id): ?object
    {
        return $this->eventRepository->find($id);
    }

    public function getByDate(Carbon $date): Collection
    {
        return $this->eventRepository->getByDate($date);
    }

    public function getByDateRange(Carbon $start, Carbon $end): Collection
    {
        return $this->eventRepository->getByDateRange($start, $end);
    }

    public function getByCalendarDate(int $calendarDateId): Collection
    {
        return $this->eventRepository->getByCalendarDate($calendarDateId);
    }

    public function create(array $data): object
    {
        return $this->eventRepository->create($data);
    }

    public function update(int $id, array $data): ?object
    {
        return $this->eventRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->eventRepository->delete($id);
    }
}
