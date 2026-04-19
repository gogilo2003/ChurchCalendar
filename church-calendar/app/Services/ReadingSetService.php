<?php

namespace App\Services;

use App\DTO\QueryParams;
use App\Repositories\Contracts\ReadingSetRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ReadingSetService
{
    public function __construct(
        protected ReadingSetRepositoryInterface $readingSetRepository
    ) {}

    public function getAll(?QueryParams $params = null): Collection|LengthAwarePaginator
    {
        return $this->readingSetRepository->all($params);
    }

    public function find(int $id): ?object
    {
        return $this->readingSetRepository->find($id);
    }

    public function getByCalendarDay(int $calendarDayId): Collection
    {
        return $this->readingSetRepository->getByCalendarDay($calendarDayId);
    }

    public function getByCycle(int $cycleId): Collection
    {
        return $this->readingSetRepository->getByCycle($cycleId);
    }

    public function create(array $data): object
    {
        return $this->readingSetRepository->create($data);
    }

    public function update(int $id, array $data): ?object
    {
        return $this->readingSetRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->readingSetRepository->delete($id);
    }
}
