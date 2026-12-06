<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['task_mm_id', 'product_id', 'quantity'])]
class Sales extends Model
{
    public function taskMM(): BelongsTo
    {
        return $this->belongsTo(TaskMM::class, 'task_mm_id');
    }
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
