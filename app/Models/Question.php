<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['area_id', 'division_report_id', 'reference_question_id', 'question', 'type', 'case', 'required_answer'])]
class Question extends Model
{
    public function answer(): HasMany
    {
        return $this->hasMany(Answer::class, 'question_id');
    }
    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'area_id');
    }
    public function report(): BelongsTo
    {
        return $this->belongsTo(DivisionReport::class, 'division_report_id');
    }
    public function child(): HasOne
    {
        return $this->hasOne(Question::class, 'reference_question_id');
    }
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'reference_question_id');
    }
}
