<?php

namespace App\Services;

use App\DTO\QueryParams;
use App\Repositories\Contracts\LiturgicalCycleRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class LiturgicalCycleService
{
    public function __construct(
        protected LiturgicalCycleRepositoryInterface $cycleRepository
    ) {}

    public function getAll(?QueryParams $params = null): Collection|LengthAwarePaginator
    {
        return $this->cycleRepository->all($params);
    }

    public function find(int $id): ?object
    {
        return $this->cycleRepository->find($id);
    }

    public function findByName(string $name): ?object
    {
        return $this->cycleRepository->findByName($name);
    }

    public function getCurrent(): ?object
    {
        return $this->cycleRepository->getCurrentCycle();
    }

    public function create(array $data): object
    {
        return $this->cycleRepository->create($data);
    }

    public function update(int $id, array $data): ?object
    {
        return $this->cycleRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->cycleRepository->delete($id);
    }
}
