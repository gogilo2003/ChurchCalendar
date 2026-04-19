<?php

namespace App\Repositories\Contracts;

use Illuminate\Support\Collection;

interface ReadingTypeRepositoryInterface extends RepositoryInterface
{
    public function getOrdered(): Collection;
}
