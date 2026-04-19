<?php

namespace App\Services;

use App\DTO\QueryParams;
use App\Repositories\Contracts\PassageRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PassageService
{
    public function __construct(
        protected PassageRepositoryInterface $passageRepository
    ) {}

    public function getAll(?QueryParams $params = null): Collection|LengthAwarePaginator
    {
        return $this->passageRepository->all($params);
    }

    public function find(int $id): ?object
    {
        return $this->passageRepository->find($id);
    }

    public function getByBook(int $bookId): Collection
    {
        return $this->passageRepository->getByBook($bookId);
    }

    public function search(string $query): Collection
    {
        return $this->passageRepository->search($query);
    }

    public function create(array $data): object
    {
        return $this->passageRepository->create($data);
    }

    public function update(int $id, array $data): ?object
    {
        return $this->passageRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->passageRepository->delete($id);
    }
}
