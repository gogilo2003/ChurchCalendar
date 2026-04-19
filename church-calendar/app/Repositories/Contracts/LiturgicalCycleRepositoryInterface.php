<?php

namespace App\Repositories\Contracts;

use App\Models\LiturgicalCycle;
use App\Repositories\Contracts\RepositoryInterface;

interface LiturgicalCycleRepositoryInterface extends RepositoryInterface
{
    public function findByName(string $name): ?LiturgicalCycle;

    public function getCurrentCycle(): ?LiturgicalCycle;
}
