<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LiturgicalCycle extends Model
{
    protected $guarded = [];

    public function churchYears(): HasMany
    {
        return $this->hasMany(ChurchYear::class);
    }

    public function calendarDays(): HasMany
    {
        return $this->hasMany(CalendarDay::class);
    }

    public function calendarDates(): HasMany
    {
        return $this->hasMany(CalendarDate::class);
    }

    public function readingSets(): HasMany
    {
        return $this->hasMany(ReadingSet::class);
    }
}
