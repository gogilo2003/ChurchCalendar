<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    protected $guarded = [];

    public function calendarDate(): BelongsTo
    {
        return $this->belongsTo(CalendarDate::class);
    }
}
