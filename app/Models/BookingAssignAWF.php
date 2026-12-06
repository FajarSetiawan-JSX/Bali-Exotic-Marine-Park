<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['booking_order_id', 'user_division_position_id'])]
class BookingAssignAWF extends Model
{
    public function order(): BelongsTo
    {
        return $this->belongsTo(BookingOrder::class, 'booking_order_id');
    }
    public function assignby(): BelongsTo
    {
        return $this->belongsTo(UserDivisionPosition::class, 'user_division_position_id');
    }
    public function assignto(): HasOne
    {
        return $this->hasOne(TaskAWF::class, 'booking_assign_awf_id');
    }
    public function assignmm(): HasOne
    {
        return $this->hasOne(BookingAssignMultimedia::class, 'booking_assign_awf_id');
    }
}
