<?php

namespace App\Services;

use App\DTO\QueryParams;
use App\Repositories\Contracts\SeasonRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class SeasonService
{
    public function __construct(
        protected SeasonRepositoryInterface $seasonRepository
    ) {}

    public function getAll(?QueryParams $params = null): Collection|LengthAwarePaginator
    {
        return $this->seasonRepository->all($params);
    }

    public function getOrdered(): Collection
    {
        return $this->seasonRepository->getOrdered();
    }

    public function find(int $id): ?object
    {
        return $this->seasonRepository->find($id);
    }

    public function findByName(string $name): ?object
    {
        return $this->seasonRepository->findByName($name);
    }

    public function create(array $data): object
    {
        return $this->seasonRepository->create($data);
    }

    public function update(int $id, array $data): ?object
    {
        return $this->seasonRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->seasonRepository->delete($id);
    }
}
