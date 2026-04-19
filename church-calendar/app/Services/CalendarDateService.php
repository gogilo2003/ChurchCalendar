<?php

namespace App\Services;

use App\DTO\QueryParams;
use App\Repositories\Contracts\CalendarDateRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class CalendarDateService
{
    public function __construct(
        protected CalendarDateRepositoryInterface $calendarDateRepository
    ) {}

    public function getAll(?QueryParams $params = null): Collection|LengthAwarePaginator
    {
        return $this->calendarDateRepository->all($params);
    }

    public function find(int $id): ?object
    {
        return $this->calendarDateRepository->find($id);
    }

    public function getByDate(Carbon $date): ?object
    {
        return $this->calendarDateRepository->getByDate($date);
    }

    public function getByDateRange(Carbon $start, Carbon $end): Collection
    {
        return $this->calendarDateRepository->getByDateRange($start, $end);
    }

    public function getByChurchYear(int $churchYearId): Collection
    {
        return $this->calendarDateRepository->getByChurchYear($churchYearId);
    }

    public function getByCalendarDay(int $calendarDayId): Collection
    {
        return $this->calendarDateRepository->getByCalendarDay($calendarDayId);
    }

    public function create(array $data): object
    {
        return $this->calendarDateRepository->create($data);
    }

    public function update(int $id, array $data): ?object
    {
        return $this->calendarDateRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->calendarDateRepository->delete($id);
    }
}
