<?php

namespace App\Services;

use App\DTO\QueryParams;
use App\Repositories\Contracts\ChurchYearRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ChurchYearService
{
    public function __construct(
        protected ChurchYearRepositoryInterface $churchYearRepository
    ) {}

    public function getAll(?QueryParams $params = null): Collection|LengthAwarePaginator
    {
        return $this->churchYearRepository->all($params);
    }

    public function find(int $id): ?object
    {
        return $this->churchYearRepository->find($id);
    }

    public function getByCycle(int $cycleId): Collection
    {
        return $this->churchYearRepository->getByCycle($cycleId);
    }

    public function findByYear(int $year): ?object
    {
        return $this->churchYearRepository->findByYear($year);
    }

    public function getCurrent(): ?object
    {
        return $this->churchYearRepository->getCurrentYear();
    }

    public function create(array $data): object
    {
        return $this->churchYearRepository->create($data);
    }

    public function update(int $id, array $data): ?object
    {
        return $this->churchYearRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->churchYearRepository->delete($id);
    }
}
