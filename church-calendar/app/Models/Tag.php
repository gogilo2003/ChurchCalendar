<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    protected $guarded = [];

    public function calendarDays(): BelongsToMany
    {
        return $this->belongsToMany(CalendarDay::class, 'calendar_day_tags');
    }
}
