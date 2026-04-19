<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\CalendarDateController;
use App\Http\Controllers\CalendarDayController;
use App\Http\Controllers\ChurchYearController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\LiturgicalCycleController;
use App\Http\Controllers\PassageController;
use App\Http\Controllers\ReadingTypeController;
use App\Http\Controllers\SeasonController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

// Liturgical Cycles
Route::get('/liturgical-cycles', [LiturgicalCycleController::class, 'index']);
Route::get('/liturgical-cycles/current', [LiturgicalCycleController::class, 'current']);
Route::get('/liturgical-cycles/{id}', [LiturgicalCycleController::class, 'show']);
Route::post('/liturgical-cycles', [LiturgicalCycleController::class, 'store']);
Route::put('/liturgical-cycles/{id}', [LiturgicalCycleController::class, 'update']);
Route::delete('/liturgical-cycles/{id}', [LiturgicalCycleController::class, 'destroy']);

// Seasons
Route::get('/seasons', [SeasonController::class, 'index']);
Route::get('/seasons/{id}', [SeasonController::class, 'show']);
Route::post('/seasons', [SeasonController::class, 'store']);
Route::put('/seasons/{id}', [SeasonController::class, 'update']);
Route::delete('/seasons/{id}', [SeasonController::class, 'destroy']);

// Church Years
Route::get('/church-years', [ChurchYearController::class, 'index']);
Route::get('/church-years/current', [ChurchYearController::class, 'current']);
Route::get('/church-years/{id}', [ChurchYearController::class, 'show']);
Route::post('/church-years', [ChurchYearController::class, 'store']);
Route::put('/church-years/{id}', [ChurchYearController::class, 'update']);
Route::delete('/church-years/{id}', [ChurchYearController::class, 'destroy']);

// Calendar Days
Route::get('/calendar-days', [CalendarDayController::class, 'index']);
Route::get('/calendar-days/{id}', [CalendarDayController::class, 'show']);
Route::get('/calendar-days/season/{seasonId}', [CalendarDayController::class, 'bySeason']);
Route::get('/calendar-days/major-feasts', [CalendarDayController::class, 'majorFeasts']);
Route::get('/calendar-days/fixed-dates', [CalendarDayController::class, 'fixedDates']);
Route::post('/calendar-days', [CalendarDayController::class, 'store']);
Route::put('/calendar-days/{id}', [CalendarDayController::class, 'update']);
Route::delete('/calendar-days/{id}', [CalendarDayController::class, 'destroy']);

// Calendar Dates
Route::get('/calendar-dates', [CalendarDateController::class, 'index']);
Route::get('/calendar-dates/{id}', [CalendarDateController::class, 'show']);
Route::get('/calendar-dates/by-date', [CalendarDateController::class, 'byDate']);
Route::get('/calendar-dates/by-range', [CalendarDateController::class, 'byRange']);
Route::get('/calendar-dates/church-year/{churchYearId}', [CalendarDateController::class, 'byChurchYear']);
Route::post('/calendar-dates', [CalendarDateController::class, 'store']);
Route::put('/calendar-dates/{id}', [CalendarDateController::class, 'update']);
Route::delete('/calendar-dates/{id}', [CalendarDateController::class, 'destroy']);

// Reading Types
Route::get('/reading-types', [ReadingTypeController::class, 'index']);
Route::get('/reading-types/{id}', [ReadingTypeController::class, 'show']);
Route::post('/reading-types', [ReadingTypeController::class, 'store']);
Route::put('/reading-types/{id}', [ReadingTypeController::class, 'update']);
Route::delete('/reading-types/{id}', [ReadingTypeController::class, 'destroy']);

// Books
Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{id}', [BookController::class, 'show']);
Route::get('/books/testament/{testament}', [BookController::class, 'byTestament']);
Route::post('/books', [BookController::class, 'store']);
Route::put('/books/{id}', [BookController::class, 'update']);
Route::delete('/books/{id}', [BookController::class, 'destroy']);

// Passages
Route::get('/passages', [PassageController::class, 'index']);
Route::get('/passages/{id}', [PassageController::class, 'show']);
Route::get('/passages/book/{bookId}', [PassageController::class, 'byBook']);
Route::get('/passages/search', [PassageController::class, 'search']);
Route::post('/passages', [PassageController::class, 'store']);
Route::put('/passages/{id}', [PassageController::class, 'update']);
Route::delete('/passages/{id}', [PassageController::class, 'destroy']);

// Events
Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{id}', [EventController::class, 'show']);
Route::get('/events/by-date', [EventController::class, 'byDate']);
Route::get('/events/by-range', [EventController::class, 'byRange']);
Route::post('/events', [EventController::class, 'store']);
Route::put('/events/{id}', [EventController::class, 'update']);
Route::delete('/events/{id}', [EventController::class, 'destroy']);

// Tags
Route::get('/tags', [TagController::class, 'index']);
Route::get('/tags/{id}', [TagController::class, 'show']);
Route::post('/tags', [TagController::class, 'store']);
Route::put('/tags/{id}', [TagController::class, 'update']);
Route::delete('/tags/{id}', [TagController::class, 'destroy']);
