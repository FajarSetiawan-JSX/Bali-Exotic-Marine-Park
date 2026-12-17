<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['chimestry_approval_id', 'spv_id', 'acknowledged'])]
class ChimestryAcknowledged extends Model
{
    public function approval(): BelongsTo
    {
        return $this->belongsTo(ChimestryApproval::class, 'chimestry_approval_id');
    }
    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(AssignSupervisor::class, 'spv_id');
    }
}
