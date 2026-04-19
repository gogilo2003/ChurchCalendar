<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CalendarDate extends Model
{
    protected $guarded = [];

    public function calendarDay(): BelongsTo
    {
        return $this->belongsTo(CalendarDay::class);
    }

    public function churchYear(): BelongsTo
    {
        return $this->belongsTo(ChurchYear::class);
    }

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(LiturgicalCycle::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }
}
