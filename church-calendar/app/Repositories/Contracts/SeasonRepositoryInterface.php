<?php

namespace App\Repositories\Contracts;

use App\Models\Season;
use Illuminate\Support\Collection;

interface SeasonRepositoryInterface extends RepositoryInterface
{
    public function getOrdered(): Collection;

    public function findByName(string $name): ?Season;
}
