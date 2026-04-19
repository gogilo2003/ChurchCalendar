<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReadingSet extends Model
{
    protected $guarded = [];

    public function calendarDay(): BelongsTo
    {
        return $this->belongsTo(CalendarDay::class);
    }

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(LiturgicalCycle::class);
    }

    public function readings(): HasMany
    {
        return $this->hasMany(Reading::class);
    }
}
