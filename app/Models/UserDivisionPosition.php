<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'division_position_id'])]
class UserDivisionPosition extends Model
{
    public function divisionPosition(): BelongsTo
    {
        return $this->belongsTo(DivisionPosition::class, 'division_position_id');
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function notification(): HasMany
    {
        return $this->hasMany(Notification::class, 'user_division_position_id');
    }
    public function sheet(): HasMany
    {
        return $this->hasMany(SheetApproval::class, 'user_division_position_id');
    }
    public function workorder(): HasMany
    {
        return $this->hasMany(WorkOrderItemAssign::class, 'user_division_position_id');
    }
    public function assignAWF(): HasMany
    {
        return $this->hasMany(BookingAssignAWF::class, 'user_division_position_id');
    }
    public function taskAWF(): HasMany
    {
        return $this->hasMany(TaskAWF::class, 'user_division_position_id');
    }
    public function assignMM(): HasMany
    {
        return $this->hasMany(BookingAssignMultimedia::class, 'user_division_position_id');
    }
    public function taskMM(): HasMany
    {
        return $this->hasMany(TaskMM::class, 'user_division_position_id');
    }
}
