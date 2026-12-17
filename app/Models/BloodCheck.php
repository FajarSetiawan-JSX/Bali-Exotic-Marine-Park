<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug'])]
class BloodCheck extends Model
{
    public function cbc(): HasMany
    {
        return $this->hasMany(Cbc::class, 'blood_check_id');
    }
    public function chimestry(): HasMany
    {
        return $this->hasMany(Chimestry::class, 'blood_check_id');
    }
}
