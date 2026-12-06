<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['booking_assign_awf_id', 'user_division_position_id'])]
class BookingAssignMultimedia extends Model
{
    public function assignAWF(): BelongsTo
    {
        return $this->belongsTo(BookingAssignAWF::class, 'booking_assign_awf_id');
    }
    public function assignby(): BelongsTo
    {
        return $this->belongsTo(UserDivisionPosition::class, 'user_division_position_id');
    }
    public function taskMM(): HasOne
    {
        return $this->hasOne(TaskMM::class);
    }
}
