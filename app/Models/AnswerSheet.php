<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['basic_information_id', 'approved'])]
class AnswerSheet extends Model
{
    public function basicinformation(): BelongsTo
    {
        return $this->belongsTo(BasicInformation::class, 'basic_information_id');
    }
    public function answer(): HasMany
    {
        return $this->hasMany(Answer::class, 'answer_sheet_id');
    }
    public function patrolarea(): HasMany
    {
        return $this->hasMany(PatrolArea::class, 'answer_sheet_id');
    }
    public function approval(): HasMany
    {
        return $this->hasMany(SheetApproval::class, 'answer_sheet_id');
    }
    public function latestApproval(): HasOne
    {
        return $this->hasOne(SheetApproval::class, 'answer_sheet_id')->latestOfMany();
    }
}
