<?php

namespace App\Services;

use App\Repositories\Contracts\BookRepositoryInterface;
use App\Repositories\Contracts\PassageRepositoryInterface;
use App\Repositories\Contracts\ReadingRepositoryInterface;
use App\Repositories\Contracts\ReadingSetRepositoryInterface;
use App\Repositories\Contracts\ReadingTypeRepositoryInterface;
use Illuminate\Support\Collection;

class ReadingService
{
    public function __construct(
        protected BookRepositoryInterface $bookRepository,
        protected PassageRepositoryInterface $passageRepository,
        protected ReadingTypeRepositoryInterface $readingTypeRepository,
        protected ReadingSetRepositoryInterface $readingSetRepository,
        protected ReadingRepositoryInterface $readingRepository
    ) {}

    public function getAllBooks(): Collection
    {
        return $this->bookRepository->all();
    }

    public function getBooksByTestament(string $testament): Collection
    {
        return $this->bookRepository->getByTestament($testament);
    }

    public function findBookByAbbreviation(string $abbreviation): ?object
    {
        return $this->bookRepository->findByAbbreviation($abbreviation);
    }

    public function getPassagesByBook(int $bookId): Collection
    {
        return $this->passageRepository->getByBook($bookId);
    }

    public function searchPassages(string $query): Collection
    {
        return $this->passageRepository->search($query);
    }

    public function getReadingTypes(): Collection
    {
        return $this->readingTypeRepository->getOrdered();
    }

    public function getReadingSetsForCalendarDay(int $calendarDayId): Collection
    {
        return $this->readingSetRepository->getByCalendarDay($calendarDayId);
    }

    public function getReadingSetsForCycle(int $cycleId): Collection
    {
        return $this->readingSetRepository->getByCycle($cycleId);
    }

    public function getReadingsForReadingSet(int $readingSetId): Collection
    {
        return $this->readingRepository->getByReadingSet($readingSetId);
    }

    public function getReadingsForReadingType(int $readingTypeId): Collection
    {
        return $this->readingRepository->getByReadingType($readingTypeId);
    }
}
