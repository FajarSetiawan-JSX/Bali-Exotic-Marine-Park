<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['absens_approve_id', 'spv_id', 'acknowledged'])]
class AbsenceAcknowledged extends Model
{
    public function approve(): BelongsTo
    {
        return $this->belongsTo(AbsenceApprove::class, 'absens_approve_id');
    }
    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(AssignSupervisor::class, 'spv_id');
    }
}