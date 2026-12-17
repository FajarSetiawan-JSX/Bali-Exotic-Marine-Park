<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['reschedule_id', 'user_division_position_id', 'approve'])]
class RescheduleApprove extends Model
{
    public function reschedule(): BelongsTo
    {
        return $this->belongsTo(Reschedule::class, 'reschedule_id');
    }
    public function userDivisionPosition(): BelongsTo
    {
        return $this->belongsTo(UserDivisionPosition::class, 'user_division_position_id');
    }
    public function acknowledged(): HasOne
    {
        return $this->hasOne(RescheduleAcknowledged::class, 'reschedule_approve_id');
    }
}
