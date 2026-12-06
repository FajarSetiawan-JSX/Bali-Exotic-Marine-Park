<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
#[Fillable(['booking_assign_awf_id', 'user_division_position_id', 'done', 'normal', 'note'])]
class TaskAWF extends Model
{
    public function assignAWF(): BelongsTo
    {
        return $this->belongsTo(BookingAssignAWF::class, 'booking_assign_awf_id');
    }
    public function officer(): BelongsTo
    {
        return $this->belongsTo(UserDivisionPosition::class, 'user_division_position_id');
    }
}
