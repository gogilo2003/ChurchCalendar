<?php

namespace App\Repositories\Eloquent;

use App\DTO\QueryParams;
use App\Repositories\Contracts\RepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

abstract class BaseRepository implements RepositoryInterface
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function all(?QueryParams $params = null): Collection|LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        if ($params) {
            $query = $this->applyQueryParams($query, $params);
        }

        if ($params && $params->paginate) {
            return $query->paginate($params->perPage);
        }

        return $query->get();
    }

    protected function applyQueryParams($query, QueryParams $params): Builder
    {
        if (! empty($params->relations)) {
            $query->with($params->relations);
        }

        if (! empty($params->filters)) {
            foreach ($params->filters as $column => $value) {
                if (is_array($value)) {
                    $query->whereIn($column, $value);
                } else {
                    $query->where($column, $value);
                }
            }
        }

        if ($params->sortBy) {
            $query->orderBy($params->sortBy, $params->sortOrder);
        }

        return $query;
    }

    public function find(int $id): ?Model
    {
        return $this->model->find($id);
    }

    public function findOrFail(int $id): Model
    {
        return $this->model->findOrFail($id);
    }

    public function findBy(string $column, mixed $value): ?Model
    {
        return $this->model->where($column, $value)->first();
    }

    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): ?Model
    {
        $record = $this->find($id);

        if ($record) {
            $record->update($data);

            return $record;
        }

        return null;
    }

    public function delete(int $id): bool
    {
        $record = $this->find($id);

        if ($record) {
            return $record->delete();
        }

        return false;
    }

    protected function getModel(): Model
    {
        return $this->model;
    }
}
