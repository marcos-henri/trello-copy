<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Column extends Model
{
    public function space(): BelongsTo
    {
        return $this->belongsTo(Space::class);
    }
}
