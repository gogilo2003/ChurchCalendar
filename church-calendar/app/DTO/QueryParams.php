<?php

namespace App\DTO;

final class QueryParams
{
    public function __construct(
        public bool $paginate = true,
        public int $perPage = 15,
        public array $relations = [],
        public array $filters = [],
        public ?string $sortBy = null,
        public string $sortOrder = 'asc',
    ) {}
}
