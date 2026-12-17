<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['from_schedule_id', 'to_schedule_id', 'reason_id', 'note', 'img'])]
class Reschedule extends Model
{
    public function reason(): BelongsTo
    {
        return $this->belongsTo(Reason::class, 'reason_id');
    }
    public function from(): BelongsTo
    {
        return $this->belongsTo(Schedule::class, 'from_schedule_id');
    }
    public function to(): BelongsTo
    {
        return $this->belongsTo(Schedule::class, 'to_schedule_id');
    }
    public function approve(): HasOne
    {
        return $this->hasOne(RescheduleApprove::class, 'reschedule_id');
    }
}