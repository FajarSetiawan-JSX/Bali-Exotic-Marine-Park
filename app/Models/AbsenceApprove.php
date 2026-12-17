<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['absens_id', 'user_division_position_id', 'approve'])]
class AbsenceApprove extends Model
{
    public function absence(): BelongsTo
    {
        return $this->belongsTo(Absen::class, 'absens_id');
    }
    public function userDivisionPosition(): BelongsTo
    {
        return $this->belongsTo(UserDivisionPosition::class, 'user_division_position_id');
    }
    public function acknowledged(): HasOne
    {
        return $this->hasOne(AbsenceAcknowledged::class, 'absens_approve_id');
    }
}
