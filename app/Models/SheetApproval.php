<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['answer_sheet_id', 'user_division_position_id', 'approve', 'revised'])]
class SheetApproval extends Model
{
    public function sheet(): BelongsTo
    {
        return $this->belongsTo(AnswerSheet::class, 'answer_sheet_id');
    }
    public function position(): BelongsTo
    {
        return $this->belongsTo(UserDivisionPosition::class, 'user_division_position_id');
    }
}
