<?php

namespace App\Repositories\Contracts;

use App\Models\ChurchYear;
use Illuminate\Support\Collection;

interface ChurchYearRepositoryInterface extends RepositoryInterface
{
    public function getByCycle(int $cycleId): Collection;

    public function findByYear(int $year): ?ChurchYear;

    public function getCurrentYear(): ?ChurchYear;
}
