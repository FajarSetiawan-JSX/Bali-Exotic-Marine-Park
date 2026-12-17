<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['cbc_approve_id', 'spv_id', 'acknowledged'])]
class CbcAcknowledged extends Model
{
    public function approval(): BelongsTo
    {
        return $this->belongsTo(CbcApproval::class, 'cbc_approve_id');
    }
    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(AssignSupervisor::class, 'spv_id');
    }
}
