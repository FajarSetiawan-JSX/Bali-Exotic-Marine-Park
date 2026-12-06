<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug'])]
class Report extends Model
{
    public function division(): HasMany
    {
        return $this->hasMany(DivisionReport::class, 'report_id');
    }
}
