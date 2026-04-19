<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Season extends Model
{
    protected $guarded = [];

    public function calendarDays(): HasMany
    {
        return $this->hasMany(CalendarDay::class);
    }
}
