<?php

namespace App\Services;

use App\DTO\QueryParams;
use App\Repositories\Contracts\CalendarDayRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class CalendarDayService
{
    public function __construct(
        protected CalendarDayRepositoryInterface $calendarDayRepository
    ) {}

    public function getAll(?QueryParams $params = null): Collection|LengthAwarePaginator
    {
        return $this->calendarDayRepository->all($params);
    }

    public function find(int $id): ?object
    {
        return $this->calendarDayRepository->find($id);
    }

    public function getBySeason(int $seasonId): Collection
    {
        return $this->calendarDayRepository->getBySeason($seasonId);
    }

    public function getByCycle(int $cycleId): Collection
    {
        return $this->calendarDayRepository->getByCycle($cycleId);
    }

    public function getFixedDates(): Collection
    {
        return $this->calendarDayRepository->getFixedDates();
    }

    public function getMajorFeasts(): Collection
    {
        return $this->calendarDayRepository->getMajorFeasts();
    }

    public function create(array $data): object
    {
        return $this->calendarDayRepository->create($data);
    }

    public function update(int $id, array $data): ?object
    {
        return $this->calendarDayRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->calendarDayRepository->delete($id);
    }
}
