<?php

namespace App\Repositories\Contracts;

use App\DTO\QueryParams;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

interface RepositoryInterface
{
    public function all(?QueryParams $params = null): Collection|LengthAwarePaginator;

    public function find(int $id): ?Model;

    public function findBy(string $column, mixed $value): ?Model;

    public function create(array $data): Model;

    public function update(int $id, array $data): ?Model;

    public function delete(int $id): bool;
}
