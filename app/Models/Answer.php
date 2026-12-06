<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['answer_sheet_id', 'patrol_area_id', 'question_id', 'answer_checklist', 'answer_text', 'answer_img'])]
class Answer extends Model
{
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
    public function area(): BelongsTo
    {
        return $this->belongsTo(PatrolArea::class, 'patrol_area_id');
    }
    public function answersheet(): BelongsTo
    {
        return $this->belongsTo(AnswerSheet::class, 'answer_sheet_id');
    }
}
