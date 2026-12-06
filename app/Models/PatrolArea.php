<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['answer_sheet_id', 'area_id', 'check'])]
class PatrolArea extends Model
{
    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'area_id');
    }
    public function answersheet(): BelongsTo
    {
        return $this->belongsTo(AnswerSheet::class, 'answer_sheet_id');
    }
    public function answer(): HasMany
    {
        return $this->hasMany(Answer::class, 'patrol_area_id');
    }
}
