<?php

namespace App\Services;

use App\DTO\QueryParams;
use App\Repositories\Contracts\BookRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class BookService
{
    public function __construct(
        protected BookRepositoryInterface $bookRepository
    ) {}

    public function getAll(?QueryParams $params = null): Collection|LengthAwarePaginator
    {
        return $this->bookRepository->all($params);
    }

    public function find(int $id): ?object
    {
        return $this->bookRepository->find($id);
    }

    public function findByAbbreviation(string $abbreviation): ?object
    {
        return $this->bookRepository->findByAbbreviation($abbreviation);
    }

    public function getByTestament(string $testament): Collection
    {
        return $this->bookRepository->getByTestament($testament);
    }

    public function create(array $data): object
    {
        return $this->bookRepository->create($data);
    }

    public function update(int $id, array $data): ?object
    {
        return $this->bookRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->bookRepository->delete($id);
    }
}
