<?php

namespace App\Services;

use App\Repositories\Contracts\CalendarDateRepositoryInterface;
use App\Repositories\Contracts\CalendarDayRepositoryInterface;
use App\Repositories\Contracts\ChurchYearRepositoryInterface;
use App\Repositories\Contracts\EventRepositoryInterface;
use App\Repositories\Contracts\LiturgicalCycleRepositoryInterface;
use App\Repositories\Contracts\SeasonRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class CalendarService
{
    public function __construct(
        protected LiturgicalCycleRepositoryInterface $cycleRepository,
        protected ChurchYearRepositoryInterface $churchYearRepository,
        protected SeasonRepositoryInterface $seasonRepository,
        protected CalendarDayRepositoryInterface $calendarDayRepository,
        protected CalendarDateRepositoryInterface $calendarDateRepository,
        protected EventRepositoryInterface $eventRepository
    ) {}

    public function getCurrentCycle(): ?object
    {
        return $this->cycleRepository->getCurrentCycle();
    }

    public function getCurrentChurchYear(): ?object
    {
        return $this->churchYearRepository->getCurrentYear();
    }

    public function getSeasons(): Collection
    {
        return $this->seasonRepository->getOrdered();
    }

    public function getCalendarDaysBySeason(int $seasonId): Collection
    {
        return $this->calendarDayRepository->getBySeason($seasonId);
    }

    public function getCalendarDaysByCycle(int $cycleId): Collection
    {
        return $this->calendarDayRepository->getByCycle($cycleId);
    }

    public function getMajorFeasts(): Collection
    {
        return $this->calendarDayRepository->getMajorFeasts();
    }

    public function getFixedDates(): Collection
    {
        return $this->calendarDayRepository->getFixedDates();
    }

    public function getCalendarDatesByDateRange(Carbon $start, Carbon $end): Collection
    {
        return $this->calendarDateRepository->getByDateRange($start, $end);
    }

    public function getCalendarDatesByChurchYear(int $churchYearId): Collection
    {
        return $this->calendarDateRepository->getByChurchYear($churchYearId);
    }

    public function getCalendarDateForDate(Carbon $date): ?object
    {
        return $this->calendarDateRepository->getByDate($date);
    }

    public function getEventsByDateRange(Carbon $start, Carbon $end): Collection
    {
        return $this->eventRepository->getByDateRange($start, $end);
    }

    public function getEventsForDate(Carbon $date): Collection
    {
        return $this->eventRepository->getByDate($date);
    }

    public function generateCalendar(int $churchYearId): Collection
    {
        $churchYear = $this->churchYearRepository->find($churchYearId);

        if (! $churchYear) {
            return collect();
        }

        $start = Carbon::parse($churchYear->start_date);
        $end = Carbon::parse($churchYear->end_date);

        return $this->calendarDateRepository->getByDateRange($start, $end);
    }
}
