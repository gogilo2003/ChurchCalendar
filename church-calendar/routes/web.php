<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\CalendarDateController;
use App\Http\Controllers\CalendarDayController;
use App\Http\Controllers\ChurchYearController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\LiturgicalCycleController;
use App\Http\Controllers\PassageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReadingTypeController;
use App\Http\Controllers\SeasonController;
use App\Http\Controllers\TagController;
use App\Models\CalendarDate;
use App\Models\ChurchYear;
use App\Models\Event;
use App\Models\ReadingSet;
use App\Models\Season;
use Carbon\Carbon;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    $today = Carbon::today();
    $currentChurchYear = ChurchYear::where('start_date', '<=', $today)
        ->where('end_date', '>=', $today)
        ->with('cycle')
        ->first() ?? ChurchYear::orderBy('start_date', 'desc')->first();

    // Get today's calendar date with all related data
    $calendarDate = CalendarDate::where('date', $today)
        ->with(['calendarDay', 'calendarDay.season', 'calendarDay.cycle'])
        ->first();

    // Get readings for today
    $readings = [];
    if ($calendarDate?->calendarDay) {
        $readingSets = ReadingSet::where('calendar_day_id', $calendarDate->calendar_day_id)
            ->where('cycle_id', $calendarDate->cycle_id)
            ->with(['readings.readingType', 'readings.passage.book'])
            ->get();

        foreach ($readingSets as $set) {
            foreach ($set->readings as $reading) {
                if ($reading->passage) {
                    $readings[] = [
                        'type' => $reading->readingType?->name ?? 'Reading',
                        'reference' => $reading->passage->reference ?? $reading->passage->book->name.' '.$reading->passage->chapter.':'.$reading->passage->verse,
                    ];
                }
            }
        }
    }

    // Get today's events
    $todayEvents = Event::where('event_date', $today)
        ->orderBy('is_all_day', 'desc')
        ->orderBy('title')
        ->get()
        ->map(fn ($e) => [
            'title' => $e->title,
            'time' => $e->is_all_day ? 'All Day' : ($e->location ?? 'TBD'),
            'type' => $e->calendar_date_id ? 'primary' : 'secondary',
        ]);

    // Get current season
    $currentSeason = null;
    if ($calendarDate?->calendarDay?->season) {
        $season = $calendarDate->calendarDay->season;
        $seasonColor = $season->liturgical_color;
        $currentSeason = [
            'name' => $season->name,
            'color' => match ($seasonColor) {
                'Purple', 'purple' => 'purple',
                'White', 'Gold', 'white', 'gold' => 'white',
                'Green', 'green' => 'green',
                'Red', 'red' => 'red',
                'Purple/Red', 'purple/red' => 'purple',
                default => 'green',
            },
            'liturgicalColor' => $seasonColor,
            'colorClass' => match ($seasonColor) {
                'Purple', 'purple', 'Purple/Red', 'purple/red' => 'bg-purple-500',
                'White', 'Gold', 'white', 'gold' => 'bg-yellow-500',
                'Green', 'green' => 'bg-primary-500',
                'Red', 'red' => 'bg-danger-500',
                default => 'bg-primary-500',
            },
            'gradientFrom' => match ($seasonColor) {
                'Purple', 'purple', 'Purple/Red', 'purple/red' => 'from-purple-600',
                'White', 'Gold', 'white', 'gold' => 'from-yellow-500',
                'Green', 'green' => 'from-primary-500',
                'Red', 'red' => 'from-danger-500',
                default => 'from-primary-500',
            },
            'gradientTo' => match ($seasonColor) {
                'Purple', 'purple', 'Purple/Red', 'purple/red' => 'to-purple-800',
                'White', 'Gold', 'white', 'gold' => 'to-yellow-700',
                'Green', 'green' => 'to-primary-700',
                'Red', 'red' => 'to-danger-700',
                default => 'to-primary-700',
            },
            'textClass' => match ($seasonColor) {
                'Purple', 'purple', 'Purple/Red', 'purple/red' => 'text-purple-600',
                'White', 'Gold', 'white', 'gold' => 'text-yellow-600',
                'Green', 'green' => 'text-primary-600',
                'Red', 'red' => 'text-danger-600',
                default => 'text-primary-600',
            },
            'borderClass' => match ($seasonColor) {
                'Purple', 'purple', 'Purple/Red', 'purple/red' => 'border-purple-200',
                'White', 'Gold', 'white', 'gold' => 'border-yellow-200',
                'Green', 'green' => 'border-primary-200',
                'Red', 'red' => 'border-danger-200',
                default => 'border-primary-200',
            },
            'description' => $season->description ?? 'Liturgical season',
        ];
    } else {
        $currentSeason = [
            'name' => 'Ordinary Time',
            'color' => 'green',
            'liturgicalColor' => 'Green',
            'colorClass' => 'bg-primary-500',
            'gradientFrom' => 'from-primary-500',
            'gradientTo' => 'to-primary-700',
            'textClass' => 'text-primary-600',
            'borderClass' => 'border-primary-200',
            'description' => 'The season between Epiphany and Lent, and after Pentecost',
        ];
    }

    // Calculate days until Easter
    $easterDate = Carbon::create(2026, 4, 5);
    $daysUntilEaster = $today->diffInDays($easterDate, false);
    $daysUntilEaster = $daysUntilEaster > 0 ? $daysUntilEaster : null;

    // Get all seasons for sidebar
    $seasons = Season::orderBy('display_order')->get()
        ->map(fn ($s) => [
            'name' => $s->name,
            'color' => match ($s->liturgical_color) {
                'Purple', 'purple', 'Purple/Red', 'purple/red' => 'purple',
                'White', 'Gold', 'white', 'gold' => 'gold',
                'Green', 'green' => 'green',
                'Red', 'red' => 'danger',
                default => 'green',
            },
            'icon' => match ($s->name) {
                'Advent' => '🕯️',
                'Christmas' => '⭐',
                'Lent' => '✝️',
                'Easter' => '🐰',
                default => '🌿',
            },
        ]);

    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
        'today' => $today->toDateString(),
        'currentSeason' => $currentSeason,
        'liturgicalDay' => [
            'name' => $calendarDate?->calendarDay?->name ?? 'Sunday of Ordinary Time',
            'color' => $currentSeason['color'],
            'colorClass' => $currentSeason['colorClass'],
            'readings' => $readings,
        ],
        'daysUntilEaster' => $daysUntilEaster,
        'readingsCount' => count($readings),
        'todayEvents' => $todayEvents,
        'upcomingEventsCount' => Event::where('event_date', '>', $today)
            ->where('event_date', '<=', $today->copy()->addWeek())
            ->count(),
        'seasons' => $seasons,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Liturgical Cycles
Route::get('/liturgical-cycles', [LiturgicalCycleController::class, 'index'])->name('liturgical-cycles.index');
Route::get('/liturgical-cycles/current', [LiturgicalCycleController::class, 'current'])->name('liturgical-cycles.current');
Route::get('/liturgical-cycles/{id}', [LiturgicalCycleController::class, 'show'])->name('liturgical-cycles.show');
Route::post('/liturgical-cycles', [LiturgicalCycleController::class, 'store'])->name('liturgical-cycles.store');
Route::put('/liturgical-cycles/{id}', [LiturgicalCycleController::class, 'update'])->name('liturgical-cycles.update');
Route::delete('/liturgical-cycles/{id}', [LiturgicalCycleController::class, 'destroy'])->name('liturgical-cycles.destroy');

// Seasons
Route::get('/seasons', [SeasonController::class, 'index'])->name('seasons.index');
Route::get('/seasons/{id}', [SeasonController::class, 'show'])->name('seasons.show');
Route::post('/seasons', [SeasonController::class, 'store'])->name('seasons.store');
Route::put('/seasons/{id}', [SeasonController::class, 'update'])->name('seasons.update');
Route::delete('/seasons/{id}', [SeasonController::class, 'destroy'])->name('seasons.destroy');

// Church Years
Route::get('/church-years', [ChurchYearController::class, 'index'])->name('church-years.index');
Route::get('/church-years/current', [ChurchYearController::class, 'current'])->name('church-years.current');
Route::get('/church-years/{id}', [ChurchYearController::class, 'show'])->name('church-years.show');
Route::post('/church-years', [ChurchYearController::class, 'store'])->name('church-years.store');
Route::put('/church-years/{id}', [ChurchYearController::class, 'update'])->name('church-years.update');
Route::delete('/church-years/{id}', [ChurchYearController::class, 'destroy'])->name('church-years.destroy');

// Calendar Days
Route::get('/calendar-days', [CalendarDayController::class, 'index'])->name('calendar-days.index');
Route::get('/calendar-days/{id}', [CalendarDayController::class, 'show'])->name('calendar-days.show');
Route::get('/calendar-days/season/{seasonId}', [CalendarDayController::class, 'bySeason'])->name('calendar-days.by-season');
Route::get('/calendar-days/major-feasts', [CalendarDayController::class, 'majorFeasts'])->name('calendar-days.major-feasts');
Route::get('/calendar-days/fixed-dates', [CalendarDayController::class, 'fixedDates'])->name('calendar-days.fixed-dates');
Route::post('/calendar-days', [CalendarDayController::class, 'store'])->name('calendar-days.store');
Route::put('/calendar-days/{id}', [CalendarDayController::class, 'update'])->name('calendar-days.update');
Route::delete('/calendar-days/{id}', [CalendarDayController::class, 'destroy'])->name('calendar-days.destroy');

// Calendar Dates
Route::get('/calendar-dates', [CalendarDateController::class, 'index'])->name('calendar-dates.index');
Route::get('/calendar-dates/{id}', [CalendarDateController::class, 'show'])->name('calendar-dates.show');
Route::get('/calendar-dates/by-date', [CalendarDateController::class, 'byDate'])->name('calendar-dates.by-date');
Route::get('/calendar-dates/by-range', [CalendarDateController::class, 'byRange'])->name('calendar-dates.by-range');
Route::get('/calendar-dates/church-year/{churchYearId}', [CalendarDateController::class, 'byChurchYear'])->name('calendar-dates.by-church-year');
Route::post('/calendar-dates', [CalendarDateController::class, 'store'])->name('calendar-dates.store');
Route::put('/calendar-dates/{id}', [CalendarDateController::class, 'update'])->name('calendar-dates.update');
Route::delete('/calendar-dates/{id}', [CalendarDateController::class, 'destroy'])->name('calendar-dates.destroy');

// Reading Types
Route::get('/reading-types', [ReadingTypeController::class, 'index'])->name('reading-types.index');
Route::get('/reading-types/{id}', [ReadingTypeController::class, 'show'])->name('reading-types.show');
Route::post('/reading-types', [ReadingTypeController::class, 'store'])->name('reading-types.store');
Route::put('/reading-types/{id}', [ReadingTypeController::class, 'update'])->name('reading-types.update');
Route::delete('/reading-types/{id}', [ReadingTypeController::class, 'destroy'])->name('reading-types.destroy');

// Books
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/{id}', [BookController::class, 'show'])->name('books.show');
Route::get('/books/testament/{testament}', [BookController::class, 'byTestament'])->name('books.by-testament');
Route::post('/books', [BookController::class, 'store'])->name('books.store');
Route::put('/books/{id}', [BookController::class, 'update'])->name('books.update');
Route::delete('/books/{id}', [BookController::class, 'destroy'])->name('books.destroy');

// Passages
Route::get('/passages', [PassageController::class, 'index'])->name('passages.index');
Route::get('/passages/{id}', [PassageController::class, 'show'])->name('passages.show');
Route::get('/passages/book/{bookId}', [PassageController::class, 'byBook'])->name('passages.by-book');
Route::get('/passages/search', [PassageController::class, 'search'])->name('passages.search');
Route::post('/passages', [PassageController::class, 'store'])->name('passages.store');
Route::put('/passages/{id}', [PassageController::class, 'update'])->name('passages.update');
Route::delete('/passages/{id}', [PassageController::class, 'destroy'])->name('passages.destroy');

// Events
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');
Route::get('/events/by-date', [EventController::class, 'byDate'])->name('events.by-date');
Route::get('/events/by-range', [EventController::class, 'byRange'])->name('events.by-range');
Route::post('/events', [EventController::class, 'store'])->name('events.store');
Route::put('/events/{id}', [EventController::class, 'update'])->name('events.update');
Route::delete('/events/{id}', [EventController::class, 'destroy'])->name('events.destroy');

// Tags
Route::get('/tags', [TagController::class, 'index'])->name('tags.index');
Route::get('/tags/{id}', [TagController::class, 'show'])->name('tags.show');
Route::post('/tags', [TagController::class, 'store'])->name('tags.store');
Route::put('/tags/{id}', [TagController::class, 'update'])->name('tags.update');
Route::delete('/tags/{id}', [TagController::class, 'destroy'])->name('tags.destroy');

require __DIR__.'/auth.php';
