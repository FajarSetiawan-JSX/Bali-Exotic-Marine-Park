<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'price'])]
class Product extends Model
{
    public function sales(): HasMany
    {
        return $this->hasMany(Sales::class, 'product_id');
    }
}
