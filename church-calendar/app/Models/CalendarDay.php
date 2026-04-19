<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CalendarDay extends Model
{
    protected $guarded = [];

    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
    }

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(LiturgicalCycle::class);
    }

    public function calendarDates(): HasMany
    {
        return $this->hasMany(CalendarDate::class);
    }

    public function readingSets(): HasMany
    {
        return $this->hasMany(ReadingSet::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'calendar_day_tags');
    }
}
