<?php

namespace App\Services;

use App\Repositories\Contracts\ReadingTypeRepositoryInterface;
use Illuminate\Support\Collection;

class ReadingTypeService
{
    public function __construct(
        protected ReadingTypeRepositoryInterface $readingTypeRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->readingTypeRepository->getOrdered();
    }

    public function find(int $id): ?object
    {
        return $this->readingTypeRepository->find($id);
    }

    public function create(array $data): object
    {
        return $this->readingTypeRepository->create($data);
    }

    public function update(int $id, array $data): ?object
    {
        return $this->readingTypeRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->readingTypeRepository->delete($id);
    }
}
