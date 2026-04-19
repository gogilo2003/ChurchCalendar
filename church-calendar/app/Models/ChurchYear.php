<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChurchYear extends Model
{
    protected $guarded = [];

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(LiturgicalCycle::class);
    }

    public function calendarDates(): HasMany
    {
        return $this->hasMany(CalendarDate::class);
    }
}
