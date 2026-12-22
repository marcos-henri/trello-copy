<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'status', 'color', 'user_id'])]
class Space extends Model
{
    public function columns(): HasMany
    {
        return $this->hasMany(Column::class);
    }
}