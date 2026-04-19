<?php

namespace App\Services;

use App\DTO\QueryParams;
use App\Repositories\Contracts\TagRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class TagService
{
    public function __construct(
        protected TagRepositoryInterface $tagRepository
    ) {}

    public function getAll(?QueryParams $params = null): Collection|LengthAwarePaginator
    {
        return $this->tagRepository->all($params);
    }

    public function find(int $id): ?object
    {
        return $this->tagRepository->find($id);
    }

    public function findByName(string $name): ?object
    {
        return $this->tagRepository->findByName($name);
    }

    public function create(array $data): object
    {
        return $this->tagRepository->create($data);
    }

    public function update(int $id, array $data): ?object
    {
        return $this->tagRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->tagRepository->delete($id);
    }

    public function getByCalendarDay(int $calendarDayId): Collection
    {
        return $this->tagRepository->getByCalendarDay($calendarDayId);
    }
}
