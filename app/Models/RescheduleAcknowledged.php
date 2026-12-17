<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['reschedule_approve_id', 'spv_id', 'acknowledged'])]
class RescheduleAcknowledged extends Model
{
    public function approve(): BelongsTo
    {
        return $this->belongsTo(RescheduleApprove::class, 'reschedule_approve_id');
    }
    public function spv(): BelongsTo
    {
        return $this->belongsTo(AssignSupervisor::class, 'spv_id');
    }
}
