<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['booking_assign_multimedia_id', 'user_division_position_id', 'done'])]
class TaskMM extends Model
{
    public function bookingAssignMultimedia(): BelongsTo
    {
        return $this->belongsTo(BookingAssignMultimedia::class, 'booking_assign_multimedia_id');
    }
    public function officer(): BelongsTo
    {
        return $this->belongsTo(UserDivisionPosition::class, 'user_division_position_id');
    }
    public function sales(): HasMany
    {
        return $this->hasMany(Sales::class, 'task_mm_id');
    }
}
