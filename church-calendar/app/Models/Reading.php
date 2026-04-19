<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reading extends Model
{
    protected $guarded = [];

    public function readingSet(): BelongsTo
    {
        return $this->belongsTo(ReadingSet::class);
    }

    public function readingType(): BelongsTo
    {
        return $this->belongsTo(ReadingType::class);
    }

    public function passage(): BelongsTo
    {
        return $this->belongsTo(Passage::class);
    }
}
