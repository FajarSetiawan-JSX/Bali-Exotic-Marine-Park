<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'involving'])]
class Reason extends Model
{
    public function reschedule(): HasMany
    {
        return $this->hasMany(Reschedule::class, 'reason_id');
    }
    public function absen(): HasMany
    {
        return $this->hasMany(Absen::class, 'reason_id');
    }
}
