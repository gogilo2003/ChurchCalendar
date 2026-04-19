<?php

namespace App\Repositories\Contracts;

use Illuminate\Support\Collection;

interface CalendarDayRepositoryInterface extends RepositoryInterface
{
    public function getBySeason(int $seasonId): Collection;

    public function getByCycle(int $cycleId): Collection;

    public function getFixedDates(): Collection;

    public function getMajorFeasts(): Collection;
}
